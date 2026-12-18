<?php

function dump($item)
{
	echo '<pre>';
	print_r($item);
	echo '</pre>';
}

function dump_log($data, string $label = 'Debug')
{
	if (WP_DEBUG === true) {
		// Путь к файлу лога
		$log_file = WP_CONTENT_DIR . '/debug.log';

		// Форматируем строку
		$output = "\n--- [$label] " . date('Y-m-d H:i:s') . " ---\n";

		if (is_array($data) || is_object($data)) {
			$output .= print_r($data, true);
		} else {
			$output .= $data;
		}

		// Добавляем в конец файла
		error_log($output, 3, $log_file);
	}
}

/**
 * Единый транспорт для входящего вебхука Битрикс24 (классический REST).
 * Сохраняем контракт старой функции: весь ответ либо null. Не повторяем POST:
 * таймаут не означает, что CRM не успела создать сделку или документ.
 */
function bitrix_api_call(string $method, array $params = []): ?array
{
	$base = defined('BITRIX_WEBHOOK_URL') ? trim((string) BITRIX_WEBHOOK_URL) : '';
	if (stripos($base, 'https://') !== 0 || !preg_match('/^[a-z0-9_.]+$/iD', $method)) {
		return null;
	}

	$body = http_build_query($params, '', '&', PHP_QUERY_RFC3986);
	$response = wp_safe_remote_post(rtrim($base, '/') . '/' . $method . '.json', [
		'timeout'     => ($method === 'batch' || strlen($body) > 512 * 1024) ? 30 : 15,
		'redirection' => 0,
		'sslverify'   => true,
		'headers'     => ['Content-Type' => 'application/x-www-form-urlencoded', 'Accept' => 'application/json'],
		'body'        => $body,
	]);

	// Не пишем в лог URL вебхука, параметры, документы или текст ответа CRM.
	$http = is_wp_error($response) ? 0 : (int) wp_remote_retrieve_response_code($response);
	if ($http !== 200) {
		error_log("[ЛК] Bitrix24 {$method}: HTTP {$http}");
		return null;
	}
	$data = json_decode(wp_remote_retrieve_body($response), true);
	if (!is_array($data) || array_key_exists('error', $data) || !isset($data['result']) || $data['result'] === false) {
		error_log("[ЛК] Bitrix24 {$method}: ошибка API или некорректный ответ");
		return null;
	}
	return $data;
}

/** Внутренний уровень кодирования cmd. Внешний — в bitrix_api_call(). */
function lk_bx_cmd(string $method, array $params): string
{
	return $method . '?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986);
}

/** Ссылки $result[...] действуют только внутри одного пакета, не делим его произвольно. */
function lk_bx_batch(array $cmd, bool $halt): ?array
{
	if (!$cmd || count($cmd) > 50) {
		return null;
	}
	$response = bitrix_api_call('batch', ['halt' => (int) $halt, 'cmd' => $cmd]);
	$batch = $response['result'] ?? null;
	if (!is_array($batch['result'] ?? null) || !is_array($batch['result_error'] ?? null)) {
		return null;
	}
	foreach (['result_next', 'result_total'] as $key) {
		if (isset($batch[$key]) && !is_array($batch[$key])) {
			return null;
		}
	}
	return $batch;
}

/** Запись с остановкой на ошибке. halt=1 НЕ откатывает уже выполненные команды. */
function lk_bx_write_batch(array $cmd, ?string &$failed = null): ?array
{
	$failed = null;
	$batch = lk_bx_batch($cmd, true);
	if ($batch === null) {
		return null; // исход неизвестен: не повторяем и не пытаемся «дописать» хвост
	}
	foreach ($cmd as $name => $command) {
		if (array_key_exists($name, $batch['result_error']) || empty($batch['result'][$name])) {
			$failed = $name;
			return null;
		}
	}
	return $batch['result_error'] ? null : $batch['result'];
}

/**
 * Одна страница: возвращаем обычные конверты result / next / total по имени команды.
 * Одиночное чтение выполняем без batch. Строкой задаётся только фиксированная
 * команда .get со ссылкой на другой результат; значения форм всегда идут массивом.
 */
function lk_bx_read_page(array $queries): array
{
	if (count($queries) === 1) {
		$key = array_key_first($queries);
		[$method, $params] = $queries[$key];
		return [$key => bitrix_api_call($method, $params)];
	}

	$cmd = [];
	foreach ($queries as $key => $query) {
		$cmd[$key] = is_string($query) ? $query : lk_bx_cmd($query[0], $query[1]);
	}
	$batch = lk_bx_batch($cmd, false);
	if ($batch === null || array_diff_key($batch['result_error'], $cmd)) {
		return [];
	}
	$pages = [];
	foreach ($cmd as $key => $command) {
		if (array_key_exists($key, $batch['result_error']) || !isset($batch['result'][$key])) {
			continue;
		}
		$pages[$key] = [
			'result' => $batch['result'][$key],
			'next'   => $batch['result_next'][$key] ?? null,
			'total'  => $batch['result_total'][$key] ?? null,
		];
	}
	return $pages;
}

/**
 * Чтение: ['deals' => ['crm.deal.list', $params], 'child' => ['crm.contact.get', ...]].
 * Ответ: имя => объект .get / массив строк .list / null при ошибке данной команды.
 * Для crm.item.get и crm.item.list снимаем обёртки item / items. Ошибка на
 * странице N обнуляет ВЕСЬ список, а не превращает первые N-1 страниц в полный ответ.
 */
function lk_bx_read(array $queries): array
{
	$out = array_fill_keys(array_keys($queries), null);
	// В автоматические части можно разбивать только независимые запросы.
	if (array_filter($queries, 'is_string') && (count($queries) > 50 || count($queries) === 1)) {
		return $out;
	}
	foreach (array_chunk($queries, 50, true) as $pending) {
		$totals = [];
		$rows = [];
		// Ограничитель от зацикливания при некорректном next. В ЛК обычно 1 страница.
		for ($page = 0; $pending && $page < 100; ++$page) {
			$pages = lk_bx_read_page($pending);
			if (!$pages) {
				return $out;
			}
			$more = [];
			foreach ($pending as $key => $query) {
				$envelope = $pages[$key] ?? null;
				$value = $envelope['result'] ?? null;
				if (!is_array($value)) {
					continue;
				}
				$method = is_string($query) ? 'reference.get' : $query[0];
				if (substr($method, -5) !== '.list') {
					$object = $method === 'crm.item.get' ? ($value['item'] ?? null) : $value;
					$out[$key] = is_array($object) && $object ? $object : null;
					continue;
				}

				$items = $method === 'crm.item.list' ? ($value['items'] ?? null) : $value;
				if (!is_array($items) || array_values($items) !== $items || count(array_filter($items, 'is_array')) !== count($items)) {
					continue;
				}
				if (isset($envelope['total'])) {
					$total = filter_var($envelope['total'], FILTER_VALIDATE_INT);
					if ($total === false || $total < 0 || (isset($totals[$key]) && $totals[$key] !== $total)) {
						continue;
					}
					$totals[$key] = $total;
				}
				$rows[$key] = $rows[$key] ?? [];
				foreach ($items as $item) {
					$rows[$key][] = $item;
				}
				if (isset($envelope['next'])) {
					$next = filter_var($envelope['next'], FILTER_VALIDATE_INT);
					if (!$items || $next === false || $next <= ($query[1]['start'] ?? 0)) {
						continue;
					}
					$query[1]['start'] = $next;
					$more[$key] = $query;
				} elseif (!isset($totals[$key]) || count($rows[$key]) === $totals[$key]) {
					$out[$key] = $rows[$key];
				}
			}
			$pending = $more;
		}
	}
	return $out;
}

/** Не превращаем мусор, массивы или отрицательные значения в ID чужой записи. */
function lk_bx_id($value): int
{
	if (!is_string($value) && !is_int($value)) {
		return 0;
	}
	return (int) filter_var(trim((string) $value), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
}

function lk_bx_ids($values): array
{
	$ids = [];
	foreach ((array) $values as $value) {
		$id = lk_bx_id($value);
		if ($id) {
			$ids[$id] = $id;
		}
	}
	return array_values($ids);
}
