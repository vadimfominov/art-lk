<?php

add_action('rest_api_init', function () {
	register_rest_route('get/all', '/posts/(?P<secure_id>\d+)', [
		'methods' => 'GET',
		'callback' => 'get_all_posts',
		'permission_callback' => '__return_true',
	]);
});

function get_all_posts($request)
{
	$secure_id = (int) $request->get_param('secure_id');

	$query = $request->get_query_params();
	$user_club = sanitize_text_field($query['user_club'] ?? '');
	$sales = sanitize_text_field($query['sales'] ?? 'sales');

	// Конфигурация: какой blog_id какие типы записей и фильтры должен обрабатывать
	$sites_config = [
		1 => [ // Сайт 1, главный домен ООО
			['post_type' => 'art-community',    'filter' => 'camp'],
			// ['post_type' => 'travel-by-city',   'filter' => 'camp'],
			// ['post_type' => 'skills-courses',   'filter' => 'cources'],
		],
		2 => [ // Сайт 2 msk мск
			['post_type' => 'career-camp',      'filter' => 'camp'],
		],
		3 => [ // Сайт 3 kids ИП
			['post_type' => 'career-camp',      'filter' => 'camp'],
			['post_type' => 'skills-academy',   'filter' => 'camp'],
			// ['post_type' => 'parent-wednesdays', 'filter' => 'cources'],
		]
	];

	$all_cards = [];

	foreach ($sites_config as $blog_id => $configs) {
		switch_to_blog($blog_id);

		foreach ($configs as $config) {
			$site_posts = fetch_custom_posts_data($config['post_type'], $config['filter'], $user_club, $sales);

			// Добавляем метку сайта в каждую карточку (чтобы на фронте знать, откуда она)
			foreach ($site_posts as &$post) {
				$post['blog_id'] = $blog_id;
			}

			// Склеиваем результаты
			$all_cards = array_merge($all_cards, $site_posts);
		}

		restore_current_blog();
	}

	if ($secure_id !== 0) {

		$all_cards = array_filter($all_cards, function ($item) use ($secure_id) {
			return isset($item['id']) && $item['id'] == $secure_id;
		});

		$foundItem = array_values($all_cards);

		return rest_ensure_response($foundItem);
	} else {
		return rest_ensure_response($all_cards);
	}
}

function fetch_custom_posts_data($post_type, $filter, $user_club, $sales)
{
	$args = array(
		'post_type'      => $post_type,
		'posts_per_page' => -1, // -1 означает "получить все" (если карточек много, лучше поставить 100 или 200)
		'post_status'    => 'publish',
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
	);

	$posts = get_posts($args);
	$result = [];

	foreach ($posts as $post) {
		$post_id = $post->ID;
		$blocks = parse_blocks($post->post_content);
		$card_block = '';

		// Ищем нужный блок в зависимости от filter
		if ($filter === 'cources') {
			$card_block = array_filter(
				$blocks,
				fn($block) => $block['blockName'] === 'fv/item-card-skills'
			);
		} elseif ($filter === 'camp') {
			$card_block = array_filter(
				$blocks,
				fn($block) => $block['blockName'] === 'fv/item-card'
			);
		}

		if (empty($card_block)) {
			continue;
		}

		// Блок с ценой (включено в стоимость)
		$included_in_price = array_filter(
			$blocks,
			fn($block) => $block['blockName'] === 'fv/included-in-price'
		);

		$attrs = current($card_block)['attrs'];
		$moscowNow = new DateTimeImmutable('now', new DateTimeZone('Europe/Moscow'));
		$oldStartDate = new DateTimeImmutable('2027-01-22 20:00:00', new DateTimeZone('Europe/Moscow'));

		$inActive = !empty($attrs['inActive'])
			? $attrs['inActive']
			: (
				($sales === 'access2027' || $sales === 'friend')
				|| (
					$user_club === 'club-members'
					&& $sales === 'sales'
					&& !empty($attrs['inActiveOld'])
					&& $moscowNow >= $oldStartDate
				)
			);

		if (!$inActive) {
			continue;
		}

		$update_selected_place = [];

		if ($filter === 'cources') {
			$update_selected_place = formatSchedule($attrs['selectedShift'] ?? '', $attrs['selectedTime'] ?? '');
		} else if ($filter === 'camp') {
			$update_selected_place = ($attrs['place'] ?? null) ?: 'Не указан PLACE';
		}

		$inMask = isset($attrs['inMask']) ? $attrs['inMask'] : false;

		$data = [
			'id' => $post_id,
			'content' => [
				'postTypeName' => $inMask ? 'Сообщество подростков' : ($attrs['postTypeName'] ?? ''),
				'dateRange' => $filter === 'cources'
					? 'Старт — ' . formatDateRange($attrs['startDate'] ?? '')
					: ($attrs['dateRange'] ?? ''),
				'selectedAges' => formatAgeRange($attrs['selectedAges'] ?? []),
				'daysCount' => $attrs['daysCount'] ?? '',
				'price' => !empty($attrs['price']) ? clearText($attrs['price']) : '',
				'rendered_card' => current($card_block)['innerHTML'],
				'rendered_price' => current($included_in_price)['innerHTML'] ?? '',
			],
			'title' => !empty($attrs['newTitle']) ? clearText($attrs['newTitle']) : clearText($attrs['title'] ?? ''),
			'search' => clearText($attrs['title'] ?? '') . ' ' . clearText($attrs['postTypeName'] ?? ''),
			'inPlace' => $attrs['inPlace'] ?? false,
			'inCard' => $filter === 'cources' && ($attrs['postTypeName'] ?? '') === 'Курсы навыков',
			'placeTitle' => $attrs['placeTitle'] ?? '',
			'type' => $inMask ? 'art-community' : $post->post_type,
			'selected_ages' => $attrs['selectedAges'] ?? [],
			'selected_city' => $attrs['city'] ?? [],
			'selected_place' => $update_selected_place,
			'selected_season' => $filter === 'camp' ? get_season_from_date($attrs['startDate'] ?? '') : '',
			'selected_days' => $filter === 'camp'
				? diffDays($attrs['startDate'] ?? '', $attrs['endDate'] ?? '')
				: (!empty($attrs['teacherDateTitle']) ? $attrs['teacherDateTitle'] : ''),
			'selected_shift' => $filter === 'camp'
				? ($attrs['selectedShift'] ?? '')
				: (!empty($attrs['newDescription']) ? clearText($attrs['newDescription']) : ''),
			'selected_certificate' => $filter === 'camp' ? (isset($attrs['inSertific']) ? 'Да' : 'Нет') : '',
			'titleCount' => $attrs['titleCount'] ?? '',
			'filter' => $filter,
			'bgImage' => '',
			'inMask' => $inMask,
		];

		$result[] = $data;
	}

	return $result;
}

/**
 * Определяет сезон по дате с учётом местных правил начала сезонов
 *
 * @since 1.0.0
 * @param string $date Дата в формате Y-m-d
 * @return string Название сезона (Зима, Весна, Лето, Осень)
 */
function get_season_from_date($date)
{
	// Преобразуем входную дату в timestamp
	$timestamp = strtotime($date);

	// Получаем год для корректного определения сезонов
	$year = date('Y', $timestamp);

	// Определяем даты начала сезонов
	$winter_start = strtotime("{$year}-12-01") - 3 * 24 * 60 * 60; // Зима начинается 1 декабря
	$spring_start = strtotime("{$year}-03-01") - 3 * 24 * 60 * 60; // Весна начинается 1 марта
	$summer_start = strtotime("{$year}-06-01") - 3 * 24 * 60 * 60; // Лето начинается 1 июня
	$autumn_start = strtotime("{$year}-09-01") - 3 * 24 * 60 * 60; // Осень начинается 1 сентября

	// Если дата раньше 1 марта текущего года или после 1 декабря предыдущего года
	if ($timestamp >= $winter_start || $timestamp < $spring_start) {
		return 'Зима';
	}

	// Если дата между 1 марта и 1 июня
	if ($timestamp >= $spring_start && $timestamp < $summer_start) {
		return 'Весна';
	}

	// Если дата между 1 июня и 1 сентября
	if ($timestamp >= $summer_start && $timestamp < $autumn_start) {
		return 'Лето';
	}

	// Остальное время — это осень
	return 'Осень';
}

/**
 * Вычисляет разницу между датами и возвращает категорию длительности
 * 
 * @since 1.0.0
 * @param string $start Начальная дата в формате Y-m-d
 * @param string $end   Конечная дата в формате Y-m-d
 * @return string|false Категория длительности ('7<', '7-14', '>14') или false в случае ошибки
 */
function diffDays($start, $end)
{
	try {
		$startDay = new DateTime($start);
		$endDay = new DateTime($end);

		$diff = $startDay->diff($endDay);
		$days = $diff->days + 1;

		// Определяем период
		if ($days < 7) {
			return '7<';
		} elseif ($days <= 14) {
			return '7-14';
		} else {
			return '>14';
		}
	} catch (Exception $e) {
		return false; // или другая обработка ошибки
	}
}

/**
 * Форматирует диапазон возрастов в читаемый вид
 * 
 * @since 1.0.0
 * @param array $ages Массив возрастов
 * @return string Отформатированная строка возрастов (например, "7 - 14 лет")
 */
function formatAgeRange($ages)
{
	if (empty($ages)) {
		return '';
	}
	sort($ages);
	$min = min($ages);
	$max = max($ages);
	return "{$min} - {$max} лет";
}

function formatDateRange($date)
{
	if (!$date) {
		return ""; // Если дата не передана, возвращаем пустую строку
	}

	// Массив с названиями месяцев на русском
	$months = [
		"января",
		"февраля",
		"марта",
		"апреля",
		"мая",
		"июня",
		"июля",
		"августа",
		"сентября",
		"октября",
		"ноября",
		"декабря"
	];

	// Преобразуем строку даты в объект DateTime
	$selectedDate = new DateTime($date);

	// Получаем день и месяц
	$day = $selectedDate->format('j'); // День без ведущего нуля
	$month = $months[$selectedDate->format('n') - 1]; // Месяцы в массиве начинаются с 0

	// Формируем результат в формате "18 января"
	return "$day $month";
}

function formatSchedule($selectedShift, $selectedTime)
{
	if (!$selectedShift || !$selectedTime) {
		return ""; // Если данные не переданы, возвращаем пустую строку
	}

	// Маппинг дней недели
	$dayMapping = [
		"Понедельник" => "понедельникам",
		"Вторник" => "вторникам",
		"Среда" => "средам",
		"Четверг" => "четвергам",
		"Пятница" => "пятницам",
		"Суббота" => "субботам",
		"Воскресенье" => "воскресеньям"
	];

	// Получаем день в нужном формате
	$day = $dayMapping[$selectedShift] ?? ""; // Используем оператор null coalescing для безопасности
	$time = $selectedTime;

	// Формируем результат
	return "по $day в $time";
}

function clearText($text)
{
	// Удаляем все теги, кроме разрешённых вариантов <br>
	$cleanTitle = preg_replace('/<(?!br\s*\/?|br>)[^>]+>/i', '', $text);
	$cleanTitle = trim($cleanTitle);

	return $cleanTitle;
}
