<?php

if (file_exists(get_template_directory() . '/vendor/autoload.php')) {
	require_once get_template_directory() . '/vendor/autoload.php';
}

use setasign\Fpdi\Tcpdf\Fpdi;

// ---- ЛК: запросы контактов и главной страницы --------------------------------

function lk_bx_current_contact_id(): int
{
	$user_id = get_current_user_id();
	return $user_id ? lk_bx_id(get_user_meta($user_id, 'bitrix_user_id', true)) : 0;
}

/** Шапка и front-page открываются в разных областях видимости. Один запрос на обе. */
function lk_bx_current_parent(): array
{
	static $loaded = [];
	$id = lk_bx_current_contact_id();
	if (!$id) {
		return [];
	}
	$key = get_current_user_id() . ':' . $id;
	if (!isset($loaded[$key])) {
		$loaded[$key] = get_bitrix_parents_info($id) ?? [];
	}
	return $loaded[$key]; // только в памяти текущего PHP-запроса
}

function get_bitrix_parents_info(int $contact_id): ?array
{
	if ($contact_id < 1) {
		return null;
	}
	$contact = bitrix_api_call('crm.contact.get', ['id' => $contact_id])['result'] ?? null;
	return is_array($contact) && lk_bx_id($contact['ID'] ?? null) === $contact_id ? $contact : null;
}

function get_bitrix_child_info(int $child_id): array
{
	return get_bitrix_parents_info($child_id) ?? [];
}

function lk_bx_child_fields(): array
{
	return ['ID', 'NAME', 'LAST_NAME', 'SECOND_NAME', 'BIRTHDATE', 'UF_CRM_1671636366201'];
}

function lk_bx_children_query(array $ids): array
{
	return ['crm.contact.list', [
		'filter' => ['@ID' => $ids],
		'select' => lk_bx_child_fields(),
		'order'  => ['ID' => 'ASC'],
	]];
}

/** Отбрасываем лишние поля и чужие ID, даже если CRM проигнорировала фильтр. */
function lk_bx_children_by_id(array $rows, array $ids): array
{
	$allowed = array_flip($ids);
	$fields = array_flip(lk_bx_child_fields());
	$children = [];
	foreach ($rows as $row) {
		$id = lk_bx_id($row['ID'] ?? null);
		if (isset($allowed[$id])) {
			$children[$id] = array_intersect_key($row, $fields);
		}
	}
	return $children;
}

/** Общая выборка для двух автобусов; один контакт нужен только один раз. */
function lk_bx_children_rows(array $ids): ?array
{
	$queries = [];
	foreach (array_chunk(lk_bx_ids($ids), 50) as $i => $chunk) {
		$queries['children_' . $i] = lk_bx_children_query($chunk);
	}
	$result = lk_bx_read($queries);
	if (in_array(null, $result, true)) {
		return null;
	}
	return $result ? array_merge(...array_values($result)) : [];
}

function get_bitrix_children_info(array $contact_ids): array
{
	$ids = lk_bx_ids($contact_ids);
	return array_values(lk_bx_children_by_id(lk_bx_children_rows($ids) ?? [], $ids));
}

function lk_bx_deals_query(array $ids, bool $cards_only = false): array
{
	$fields = [
		'ID',
		'CONTACT_ID',
		'STAGE_ID',
		'UF_CRM_1671636868',
		'UF_CRM_DEPARTUR_NEW',
		'UF_CRM_DATE_RETURN',
		'UF_CRM_1697212684038',
		'UF_CRM_TRANSFER_TO_STATUS',
		'UF_CRM_TRANSFER_FROM_STATUS',
		'UF_CRM_DOCS_STATUS',
		'UF_CRM_CHILD_DOCS',
	];
	if (!$cards_only) {
		$fields = array_merge($fields, [
			'TITLE',
			'LEAD_ID',
			'UF_CRM_LK_LINK_PREPAY',
			'CATEGORY_ID',
			'UF_CRM_TRANSFER_TO_DEAL',
			'UF_CRM_TRANSFER_FROM_DEAL',
		]);
	}
	return ['crm.deal.list', [
		'order' => ['UF_CRM_DATE_RETURN' => 'ASC', 'ID' => 'ASC'],
		'filter' => [
			'CATEGORY_ID' => 0,
			'CONTACT_ID' => $ids,
			'STAGE_ID' => ['EXECUTING', 'UC_VFEJW7', 'FINAL_INVOICE', 'UC_2P517O', 'UC_XAJJ9L', 'UC_LKCERT', 'UC_LKCERTPAY', 'WON'],
			'!UF_CRM_1671636868' => false,
			'>UF_CRM_DATE_RETURN' => wp_date('Y-m-d'),
		],
		'select' => $fields,
	]];
}

/** Совместимость со сторонними шаблонами: выборка сделок больше не меняет ACF. */
function get_bitrix_deals_by_contacts(array $contact_ids): array
{
	$ids = lk_bx_ids($contact_ids);
	return $ids ? (lk_bx_read(['deals' => lk_bx_deals_query($ids)])['deals'] ?? []) : [];
}

function lk_bx_lead_queries(array $ids): array
{
	$queries = [];
	foreach (array_chunk(lk_bx_ids($ids), 50) as $i => $chunk) {
		$queries['leads_' . $i] = ['crm.lead.list', [
			'filter' => ['@ID' => $chunk, 'STATUS_ID' => 'NEW'],
			'select' => ['ID'],
			'order'  => ['DATE_CREATE' => 'DESC', 'ID' => 'DESC'],
		]];
	}
	return $queries;
}

/** null — проверка не удалась, [] — проверка удалась и новых лидов нет. */
function lk_bx_lead_rows(array $queries, array $result): ?array
{
	$leads = [];
	foreach ($queries as $key => $query) {
		if (!isset($result[$key])) {
			return null;
		}
		foreach ($result[$key] as $row) {
			$id = lk_bx_id($row['ID'] ?? null);
			if (!$id || !in_array($id, $query[1]['filter']['@ID'], true) || isset($leads[$id])) {
				return null;
			}
			$leads[$id] = $row;
		}
	}
	return array_values($leads);
}

function get_bitrix_leads_by_ids(array $lead_ids): ?array
{
	$queries = lk_bx_lead_queries($lead_ids);
	return lk_bx_lead_rows($queries, lk_bx_read($queries));
}

/** После чтения родителя IDs детей уже известны: три списка — один batch. */
function lk_bx_front_data(array $child_ids, array $reservations): array
{
	$ids = lk_bx_ids($child_ids);
	if (!$ids) {
		return [[], [], $reservations, false];
	}
	$leads = lk_bx_lead_queries(array_column($reservations, 'lead_id'));
	$data = lk_bx_read([
		'children' => lk_bx_children_query($ids),
		'deals'    => lk_bx_deals_query($ids, true),
	] + $leads);
	$children = lk_bx_children_by_id($data['children'] ?? [], $ids);
	$deals = [];
	foreach ($data['deals'] ?? [] as $deal) {
		if (isset($children[lk_bx_id($deal['CONTACT_ID'] ?? null)])) {
			$deals[] = $deal;
		}
	}

	// GET не удаляет строки ACF: отсутствие лида в выдаче может быть следствием прав.
	// При любой ошибке проверки или старой записи без lead_id бронь сохраняется.
	$live = lk_bx_lead_rows($leads, $data);
	if ($live !== null && $leads) {
		$keep = array_flip(lk_bx_ids(array_column($live, 'ID')));
		$reservations = array_values(array_filter($reservations, static function ($row) use ($keep) {
			$id = lk_bx_id($row['lead_id'] ?? null);
			return !$id || isset($keep[$id]);
		}));
	}
	$partial = $data['children'] === null || $data['deals'] === null || $live === null
		|| count($children) !== count($ids);
	return [array_values($children), $deals, $reservations, $partial];
}

/** Для главной нужны только заголовок и четыре составляющие цены. */
function lk_bx_front_dashboards(array $deals): array
{
	$fields = [
		'id',
		'ufCrm6_1673461013558',
		'ufCrm6LkProductPrepay',
		'ufCrm6LkProductWithcert',
		'ufCrm6LkProductNocert',
		'ufCrm6LkProductCert'
	];
	$cache = [];
	$missing = [];
	// Отдельный ключ: сокращённый набор полей не заменяет полную карточку программы.
	$prefix = 'lk_bx_dash_v2_';
	foreach (lk_bx_ids(array_column($deals, 'UF_CRM_1671636868')) as $id) {
		$cached = get_transient($prefix . $id);
		if (is_array($cached) && lk_bx_id($cached['id'] ?? null) === $id && !empty($cached['ufCrm6_1673461013558'])) {
			$cache[$id] = $cached;
		} else {
			$missing[$id] = $id;
		}
	}
	$queries = [];
	foreach (array_chunk($missing, 50) as $i => $chunk) {
		$queries['dash_' . $i] = ['crm.item.list', [
			'entityTypeId' => 191,
			'filter' => ['@id' => $chunk],
			'select' => $fields,
			'order'  => ['id' => 'ASC'],
		]];
	}
	foreach (lk_bx_read($queries) as $rows) {
		foreach ($rows ?? [] as $item) {
			$id = lk_bx_id($item['id'] ?? null);
			if (!isset($missing[$id]) || empty($item['ufCrm6_1673461013558'])) {
				continue;
			}
			$cache[$id] = array_intersect_key($item, array_flip($fields));
			set_transient($prefix . $id, $cache[$id], 5 * MINUTE_IN_SECONDS);
		}
	}
	return $cache;
}

/** Только эти значения дают именно pay или no. Пожелание, стадия и ссылка влияют
 * на другие статусы (922/932), но НЕ на отметку готовности на главной. */
function lk_bx_front_transfer_done(array $deal): bool
{
	return in_array((string) ($deal['UF_CRM_TRANSFER_TO_STATUS'] ?? ''), ['924', '926'], true)
		&& in_array((string) ($deal['UF_CRM_TRANSFER_FROM_STATUS'] ?? ''), ['934', '936'], true);
}

function updateUserPassword(WP_REST_Request $request)
{
	$data = $request->get_json_params()['data'] ?? [];
	$user_id = get_current_user_id();

	// Проверка аутентификации
	if (!$user_id) {
		return new WP_REST_Response([
			'success' => false,
			'message' => 'Требуется авторизация'
		], 401);
	}

	$old_password = $data['old_password'] ?? '';
	$new_password = $data['new_password'] ?? '';
	$repeat_password = $data['repeat_password'] ?? '';

	// Проверка старого пароля
	$user = get_user_by('ID', $user_id);
	if (!wp_check_password($old_password, $user->user_pass, $user_id)) {
		return new WP_REST_Response([
			'success' => false,
			'message' => 'Неверный текущий пароль'
		], 200);
	}

	// Проверка совпадения новых паролей
	if ($new_password !== $repeat_password) {
		return new WP_REST_Response([
			'success' => false,
			'message' => 'Пароли не совпадают'
		], 200);
	}

	// Проверка сложности пароля
	$errors = [];
	if (strlen($new_password) < 8) $errors[] = 'Минимум 8 символов';
	if (!preg_match('/[a-z]/', $new_password)) $errors[] = 'Хотя бы одна строчная буква';
	if (!preg_match('/[A-Z]/', $new_password)) $errors[] = 'Хотя бы одна заглавная буква';
	if (!preg_match('/\d/', $new_password)) $errors[] = 'Хотя бы одна цифра';
	if (!preg_match('/[\W_]/', $new_password)) $errors[] = 'Хотя бы один спецсимвол';

	if (!empty($errors)) {
		return new WP_REST_Response([
			'success' => false,
			'message' => 'Ненадежный пароль: ' . implode(', ', $errors)
		], 200);
	}

	// Обновление пароля
	wp_set_password($new_password, $user_id);

	// Автоматический релогин
	wp_clear_auth_cookie();
	wp_set_current_user($user_id);
	wp_set_auth_cookie($user_id);

	return new WP_REST_Response([
		'success' => true,
		'message' => 'Пароль успешно обновлён',
	], 200);
}

// ---- Карточка программы ----------------------------------------------------

function lk_bx_parent_ids(array $child): array
{
	return lk_bx_ids([$child['UF_CRM_1671636564'] ?? null, $child['UF_CRM_1671636575'] ?? null]);
}

/** Не доверяем связи «пользователь — ребёнок — сделка», присланной браузером. */
function lk_bx_family_matches(array $deal, array $child, int $deal_id, int $user_contact): bool
{
	$child_id = lk_bx_id($child['ID'] ?? null);
	return $child_id > 0 && $user_contact > 0 && $deal_id > 0
		&& lk_bx_id($deal['ID'] ?? null) === $deal_id
		&& (string) ($deal['CATEGORY_ID'] ?? '') === '0'
		&& lk_bx_id($deal['CONTACT_ID'] ?? null) === $child_id
		&& in_array($user_contact, lk_bx_parent_ids($child), true);
}

function getProgram(WP_REST_Request $request)
{
	$data = $request->get_json_params() ?? [];
	$dashboard_id = lk_bx_id($data['dashboard_id'] ?? null);
	$deal_id = lk_bx_id($data['program_id'] ?? null);
	$child_id = lk_bx_id($data['child_id'] ?? null);
	if (!get_current_user_id()) {
		return new WP_REST_Response(['success' => false, 'message' => 'Требуется авторизация.'], 401);
	}
	if (!$dashboard_id || !$deal_id || !$child_id) {
		return new WP_REST_Response(['success' => false, 'message' => 'Не передан ID программы, сделки или ребёнка.'], 400);
	}
	if (!defined('BITRIX_WEBHOOK_URL')) {
		return new WP_REST_Response(['success' => false, 'message' => 'Не настроена связь с Битрикс24.'], 500);
	}
	$forbidden = new WP_REST_Response(['success' => false, 'message' => 'Нет доступа к этой программе.'], 403);
	$unavailable = new WP_REST_Response(['success' => false, 'message' => 'Не удалось загрузить данные программы. Попробуйте позже.'], 502);
	$user_contact = lk_bx_current_contact_id();
	if (!$user_contact) {
		return $forbidden;
	}

	// 1. Три независимых чтения за один HTTP-запрос. Полная карточка всегда свежая.
	$base = lk_bx_read([
		'dashboard' => ['crm.item.get', ['entityTypeId' => 191, 'id' => $dashboard_id]],
		'deal'      => ['crm.deal.get', ['id' => $deal_id]],
		'child'     => ['crm.contact.get', ['id' => $child_id]],
	]);
	if (in_array(null, $base, true)) {
		return $unavailable;
	}
	$dashboard = $base['dashboard'];
	$deal = $base['deal'];
	$child = $base['child'];
	if (
		!lk_bx_family_matches($deal, $child, $deal_id, $user_contact)
		|| lk_bx_id($child['ID'] ?? null) !== $child_id
		|| lk_bx_id($dashboard['id'] ?? null) !== $dashboard_id
		|| lk_bx_id($deal['UF_CRM_1671636868'] ?? null) !== $dashboard_id
	) {
		return $forbidden;
	}

	$details = lk_bx_program_details($child, $deal, $dashboard);
	if ($details === null) {
		return $unavailable;
	}
	// Дальше — сборка ответа без обращений в Битрикс24.
	$transfer = getTransferData($deal, $dashboard, $details);
	return new WP_REST_Response([
		'success' => true,
		'message' => 'Данные программы получены.',
		'data'    => [
			'headerData'    => getHeaderData($deal, $dashboard),
			'paymentData'   => getPaymentData($deal, $dashboard),
			'documentsData' => getDocumentData($deal, $dashboard, $child_id, $details),
			'transferData'  => $transfer,
			'wishesData'    => getWishesData($deal, $transfer['to_camp']),
		],
	], 200);
}

function bitrixGetDashboardData($dashboard_id)
{
	$id = lk_bx_id($dashboard_id);
	return $id ? (bitrix_api_call('crm.item.get', ['entityTypeId' => 191, 'id' => $id])['result']['item'] ?? []) : [];
}

function bitrixGetDealData($deal_id)
{
	$id = lk_bx_id($deal_id);
	return $id ? (bitrix_api_call('crm.deal.get', ['id' => $id])['result'] ?? []) : [];
}

function lk_bx_requisites_query(array $ids): array
{
	return ['crm.requisite.list', [
		'filter' => ['ENTITY_TYPE_ID' => 3, '@ENTITY_ID' => $ids],
		'order' => ['ID' => 'ASC'],
		'select' => [
			'ID',
			'ENTITY_ID',
			'ENTITY_TYPE_ID',
			'PRESET_ID',
			'RQ_FIRST_NAME',
			'RQ_LAST_NAME',
			'RQ_SECOND_NAME',
			'RQ_IDENT_DOC',
			'RQ_IDENT_DOC_SER',
			'RQ_IDENT_DOC_NUM',
			'RQ_IDENT_DOC_PERS_NUM',
			'RQ_IDENT_DOC_DATE',
			'RQ_IDENT_DOC_ISSUED_BY',
			'RQ_IDENT_DOC_DEP_CODE',
		],
	]];
}

function get_bitrix_contact_passport(int $contact_id): ?array
{
	if ($contact_id <= 0) {
		return null;
	}
	$rows = lk_bx_read(['req' => lk_bx_requisites_query([$contact_id])]);
	return $rows['req'][0] ?? null;
}

function get_bitrix_registration_address(int $requisite_id): ?array
{
	if ($requisite_id <= 0) {
		return null;
	}
	$result = bitrix_api_call('crm.address.list', [
		'filter' => ['TYPE_ID' => 4, 'ENTITY_TYPE_ID' => 8, 'ENTITY_ID' => $requisite_id],
	]);
	return $result['result'][0] ?? null;
}

function lk_bx_bus_id($value): int
{
	return is_string($value) ? lk_bx_id(preg_replace('/^T416_/', '', $value)) : lk_bx_id($value);
}

function lk_bx_passengers_query(int $bus_id, string $direction): array
{
	$field = $direction === 'FROM' ? 'UF_CRM_TR_BUS_FROM' : 'UF_CRM_TR_BUS_TO';
	return ['crm.deal.list', [
		'filter' => ['CATEGORY_ID' => 14, 'STAGE_ID' => 'C14:WON', $field => 'T416_' . $bus_id],
		'select' => ['ID', 'CONTACT_ID', $field],
		'order' => ['ID' => 'ASC'],
	]];
}

function lk_bx_passenger_ids(array $rows, int $bus_id, string $direction): array
{
	$ids = [];
	foreach ($rows as $row) {
		if ($bus_id && lk_bx_bus_id($row['UF_CRM_TR_BUS_' . $direction] ?? null) === $bus_id) {
			$ids[] = $row['CONTACT_ID'] ?? null;
		}
	}
	return lk_bx_ids($ids);
}

function get_bus_children_list_ids($bus_id, $direction = 'TO')
{
	$id = lk_bx_bus_id($bus_id);
	if (!$id || !in_array($direction, ['TO', 'FROM'], true)) {
		return [];
	}
	$data = lk_bx_read(['bus' => lk_bx_passengers_query($id, $direction)]);
	return lk_bx_passenger_ids($data['bus'] ?? [], $id, $direction);
}

/**
 * Распределяем реквизиты по контактам, а не по позиции в выдаче. Для родителей
 * приоритет у физлица (PRESET_ID=5), как в sendInfoDocument. У ребёнка шаблон
 * может быть другим. Внутри одной группы берём первый по ID, остальные не удаляем.
 */
function lk_bx_family_requisites(array $rows, array $family, array $parent_ids): array
{
	$by_contact = [];
	foreach ($rows as $row) {
		$contact = lk_bx_id($row['ENTITY_ID'] ?? null);
		if (!in_array($contact, $family, true) || (int) ($row['ENTITY_TYPE_ID'] ?? 0) !== 3 || !lk_bx_id($row['ID'] ?? null)) {
			continue;
		}
		if (!isset($by_contact[$contact]) || (
			in_array($contact, $parent_ids, true) && (int) ($row['PRESET_ID'] ?? 0) === 5
			&& (int) ($by_contact[$contact]['PRESET_ID'] ?? 0) !== 5
		)) {
			$by_contact[$contact] = $row;
		}
	}
	return $by_contact;
}

/**
 * Только на время формирования одного ответа. Не кешируем паспорта, телефоны,
 * ссылки оплаты или списки детей в transients. Пустой блок не порождает запросов.
 */
function lk_bx_program_details(array $child, array $deal = [], array $dashboard = []): ?array
{
	$child_id = lk_bx_id($child['ID'] ?? null);
	$parent_ids = lk_bx_parent_ids($child);
	$family = lk_bx_ids(array_merge([$child_id], $parent_ids));
	$transfer_ids = [
		'TO'   => lk_bx_id($deal['UF_CRM_TRANSFER_TO_DEAL'] ?? null),
		'FROM' => lk_bx_id($deal['UF_CRM_TRANSFER_FROM_DEAL'] ?? null),
	];
	// Эти автобусы нужны для цены и расписания. Они могут отличаться от выбранных в сделке.
	$bus_ids = [
		'TO'   => lk_bx_bus_id($dashboard['ufCrm6BusTo'] ?? null),
		'FROM' => lk_bx_bus_id($dashboard['ufCrm6BusFrom'] ?? null),
	];

	// 2. По одному списочному методу на каждый тип сущности вместо отдельных .get.
	$queries = [];
	if ($parent_ids) {
		$queries['parents'] = ['crm.contact.list', [
			'filter' => ['@ID' => $parent_ids],
			'select' => ['ID', 'LAST_NAME', 'NAME', 'SECOND_NAME', 'BIRTHDATE', 'EMAIL', 'PHONE'],
		]];
	}
	if ($family) {
		$queries['req'] = lk_bx_requisites_query($family);
	}
	if (array_filter($transfer_ids)) {
		$queries['transfers'] = ['crm.deal.list', [
			'filter' => ['CATEGORY_ID' => 14, '@ID' => lk_bx_ids($transfer_ids)],
			'select' => [
				'ID',
				'STAGE_ID',
				'UF_CRM_TR_LINK',
				'UF_CRM_TR_PAY_DEADLINE',
				'UF_CRM_TR_WISH',
				'UF_CRM_TR_BUS_TO',
				'UF_CRM_TR_BUS_FROM'
			],
		]];
	}
	if (array_filter($bus_ids)) {
		$queries['buses'] = ['crm.item.list', [
			'entityTypeId' => 1046,
			'filter' => ['@id' => lk_bx_ids($bus_ids)],
			'select' => [
				'id',
				'ufCrm16City',
				'ufCrm16Camp',
				'ufCrm16Depart',
				'ufCrm16Price',
				'ufCrm16Place',
				'ufCrm16PayDeadline'
			],
		]];
	}
	$related = lk_bx_read($queries);
	if (in_array(null, $related, true)) {
		return null;
	}
	$parents = array_column($related['parents'] ?? [], null, 'ID');
	if (array_diff($parent_ids, array_keys($parents))) {
		return null; // неполный ответ не должен превратиться в пустую анкету
	}
	$requisites = lk_bx_family_requisites($related['req'] ?? [], $family, $parent_ids);
	$transfers = array_column($related['transfers'] ?? [], null, 'ID');
	$buses = array_column($related['buses'] ?? [], null, 'id');

	// 3. Без ID реквизита не отправляем crm.address.list. Для пассажиров берём
	// ТОЛЬКО фактически назначенный автобус из сделки и фильтр своего направления.
	$queries = [];
	$req_ids = lk_bx_ids(array_column($requisites, 'ID'));
	if ($req_ids) {
		$queries['addresses'] = ['crm.address.list', [
			'filter' => ['TYPE_ID' => 4, 'ENTITY_TYPE_ID' => 8, '@ENTITY_ID' => $req_ids],
			'select' => ['TYPE_ID', 'ENTITY_TYPE_ID', 'ENTITY_ID', 'CITY', 'ADDRESS_1', 'ADDRESS_2'],
		]];
	}
	$actual_buses = [];
	foreach ($transfer_ids as $dir => $id) {
		$actual_buses[$dir] = lk_bx_bus_id($transfers[$id]['UF_CRM_TR_BUS_' . $dir] ?? null);
		if ($actual_buses[$dir]) {
			$queries[$dir] = lk_bx_passengers_query($actual_buses[$dir], $dir);
		}
	}
	$lists = lk_bx_read($queries);
	if (in_array(null, $lists, true)) {
		return null;
	}
	$addresses = [];
	foreach ($lists['addresses'] ?? [] as $address) {
		$id = lk_bx_id($address['ENTITY_ID'] ?? null);
		if (in_array($id, $req_ids, true) && (int) ($address['TYPE_ID'] ?? 0) === 4 && (int) ($address['ENTITY_TYPE_ID'] ?? 0) === 8) {
			$addresses[$id] = $address;
		}
	}

	// 4. Одна общая выборка уникальных пассажиров. Данные текущего ребёнка уже есть.
	$passengers = [];
	foreach ($actual_buses as $dir => $id) {
		$passengers[$dir] = lk_bx_passenger_ids($lists[$dir] ?? [], $id, $dir);
	}
	$ids = lk_bx_ids(array_merge($passengers['TO'], $passengers['FROM']));
	$rows = lk_bx_children_rows(array_diff($ids, [$child_id]));
	if ($rows === null) {
		return null;
	}
	if ($child_id && in_array($child_id, $ids, true)) {
		$rows[] = $child;
	}
	$people = lk_bx_children_by_id($rows, $ids);
	ksort($people, SORT_NUMERIC);
	$routes = [];
	foreach ($transfer_ids as $dir => $id) {
		$selected = array_intersect_key($people, array_flip($passengers[$dir]));
		$routes[$dir] = [
			'deal' => $id && isset($transfers[$id]) ? lk_bx_transfer_view($transfers[$id], array_values($selected)) : [],
			'bus'  => isset($buses[$bus_ids[$dir]]) ? lk_bx_bus_view($buses[$bus_ids[$dir]], $dir) : [],
		];
	}
	return compact('child', 'parents', 'requisites', 'addresses', 'routes');
}

function getHeaderData($deal, $dashboard_data)
{

	$STAGE_ID = $deal['STAGE_ID'] ?? '';

	[$status, $text] = getStatusPayFirstPage($STAGE_ID ?? '');

	// deal UF_CRM_DOCS_STATUS должен быть 898
	// deal UF_CRM_CHILD_DOCS должен быть 920

	$DOCS_STATUS = $deal['UF_CRM_DOCS_STATUS'] ?? '';
	$CHILD_DOCS = $deal['UF_CRM_CHILD_DOCS'] ?? '';

	$headerData = [
		'title' => ($dashboard_data['ufCrm6_1673461013558'] ?? '') . ' · ' . ($dashboard_data['ufCrm6_1706683592307'] ?? ''),
		'description' => curentDescription($dashboard_data['ufCrm6Place'] ?? ''),
		'status_pay' => curentStatusPay($STAGE_ID),
		'status_sertif' => curentStatusSertif($deal['UF_CRM_1697212684038'] ?? ''),
		'status_document' => statusDocuments($DOCS_STATUS, $CHILD_DOCS),
		'status_label' => $status,
		'text_label' => $text,
	];
	return $headerData;
}

function statusDocuments($DOCS_STATUS, $CHILD_DOCS)
{
	if ($DOCS_STATUS == '898' && $CHILD_DOCS == '920') {
		return 'Предоставлены';
	} else if ($DOCS_STATUS != '898' && $CHILD_DOCS == '920') {
		return 'Не предоставлены анкеты и согласия';
	} else if ($DOCS_STATUS == '898' && $CHILD_DOCS != '920') {
		return 'Не предоставлены документы ребёнка';
	} else {
		return 'Не предоставлены';
	}
}

function getPaymentData($deal, $dashboard_data)
{

	$STAGE_ID = $deal['STAGE_ID'] ?? '';
	// FINAL_INVOICE

	$status_sertif = $deal['UF_CRM_1697212684038'] ?? '';

	// no – по умолчанию, блока с сертификатом нет, до первой оплаты
	// base - предлогает нужен или нет сертификат
	// load – нажал да 
	// '' – нажал нет
	// ok – сертификат проверили в офисе
	// end – прошёл срок подачи сертификата

	$sertif = statusSertificat($STAGE_ID, $status_sertif);

	// ufCrm6LkProductWithcert – доплата (2я часть когда выбрал ДА СЕРТИФИКАТ)
	// ufCrm6LkProductCert 		– сертификат (3я часть когда просрочил подачу СЕРТИФИКАТА)
	// ufCrm6LkProductNocert 	– доплата без сертификата (использовал для БЕЗ СЕРТИФИКАТА)

	// all step pay block

	$type = $dashboard_data['ufCrm6_1756976892172'] ?? '0';
	$place = $dashboard_data['ufCrm6Place'] ?? '0';
	$list_documents = get_field('list_documents', 'option') ?: [];

	$filtered = array_filter($list_documents, function ($item) use ($type, $place) {
		return $item['bool_type'] == $type && $item['place'] == $place;
	});

	$link_to_oferta = !empty($filtered) ? current($filtered)['link_to_doc'] : '#';

	$first_deadline_pay = lk_bx_date($deal['UF_CRM_1727469547746'] ?? '');
	$second_deadline_pay = lk_bx_date($deal['UF_CRM_1727469891221'] ?? '');

	// firstStep
	$firstStepPay = !empty($deal['UF_CRM_LK_PAYDATE_PREPAY']);
	$firstSertif = '';
	$firstPayDescr = 'до ' . $first_deadline_pay;
	$firstTitle = '1. Предоплата';
	$firstDescription = 'Сумма: ' . ($dashboard_data['ufCrm6LkProductPrepay'] ?? '') . ' ₽ <span>· Оплатить до ' . $first_deadline_pay . '</span>';
	$firstLink = '';
	$deadline_sertif = lk_bx_date($deal['UF_CRM_LK_CERT_DEADLINE'] ?? '');

	$secondStepPay = !empty($deal['UF_CRM_LK_PAYDATE_SECOND']);

	$secondSertif = '';
	$secondPayDescr = '';
	$secondTitle = '';
	$secondDescription = '';
	$secondClassName = '';
	$secondLink = '';

	// thirdStep
	$thirdStepPay = !empty($deal['UF_CRM_LK_PAYDATE_CERT']);
	$thirdPayDescr = '';
	$thirdTitle = '';
	$thirdDescription = '';
	$thirdClassName = '';
	$thirdLink = '';

	if ($sertif === 'no') {

		$firstSertif = $firstStepPay ? $sertif : null;

		$firstLink = ($STAGE_ID === 'UC_VFEJW7') ? '!!#' : (!empty($deal['UF_CRM_LK_LINK_PREPAY']) ? $deal['UF_CRM_LK_LINK_PREPAY'] : '!#');

		$secondTitle = '2. Вторая часть оплаты';
		$secondPayDescr = '';
		$secondDescription = 'Доступно после внесения предоплаты';
		$secondClassName = 'second-step-payment last-step-payment hidden';
	} else if ($sertif === 'base') {

		$firstSertif = $firstStepPay ? $sertif : null;

		$secondSertif = null;
		$secondTitle = '2. Вторая часть оплаты';
		$secondPayDescr = '';
		$secondDescription = 'Доступно после внесения предоплаты';
		$secondClassName = 'second-step-payment last-step-payment hidden';
	} else if ($sertif === 'load') {

		// НАЖАЛ С СЕРТИФИКАТОМ
		$firstSertif = $status_sertif === '466' ? 'ok' : 'load';

		$secondTitle = '2. Вторая часть оплаты (с сертификатом)';
		$secondPayDescr = 'до ' . $second_deadline_pay;
		$secondDescription = 'Сумма: ' . ($dashboard_data['ufCrm6LkProductWithcert'] ?? '') . ' ₽ <span>· Оплатить до ' . $second_deadline_pay . '</span>';
		$secondClassName = 'second-step-payment last-step-payment';
		$secondLink = ($STAGE_ID === 'UC_XAJJ9L') ? '!!#' : (!empty($deal['UF_CRM_LK_LINK_WITHCERT']) ? $deal['UF_CRM_LK_LINK_WITHCERT'] : '!#');
	} else if ($sertif === '') {

		// НАЖАЛ БЕЗ СЕРИТИКАТА
		$firstSertif = $sertif;

		$secondSertif = '';
		$secondTitle = '2. Финальная оплата';
		$secondPayDescr = 'до ' . $second_deadline_pay;
		$secondDescription = 'Сумма: ' . ($dashboard_data['ufCrm6LkProductNocert'] ?? '') . ' ₽ <span>· Оплатить до ' . $second_deadline_pay . '</span>';
		$secondClassName = 'second-step-payment last-step-payment';
		$secondLink = ($STAGE_ID === 'UC_XAJJ9L') ? '!!#' : (!empty($deal['UF_CRM_LK_LINK_NOCERT']) ? $deal['UF_CRM_LK_LINK_NOCERT'] : '!#');
	} else if ($sertif === 'ok') {

		// СЕРТИФИКАТ ПРИНЯЛИ
		$firstSertif = $sertif;

		$secondTitle = '2. Вторая часть оплаты (с сертификатом)';
		$secondPayDescr = 'до ' . $second_deadline_pay;
		$secondDescription = 'Сумма: ' . ($dashboard_data['ufCrm6LkProductWithcert'] ?? '') . ' ₽ <span>· Оплатить до ' . $second_deadline_pay . '</span>';
		$secondClassName = 'second-step-payment last-step-payment';
		$secondLink = ($STAGE_ID === 'UC_XAJJ9L') ? '!!#' : (!empty($deal['UF_CRM_LK_LINK_WITHCERT']) ? $deal['UF_CRM_LK_LINK_WITHCERT'] : '!#');
	} else if ($sertif === 'end') {

		if ($status_sertif === '466') {
			$firstSertif = $status_sertif === '466' ? 'ok' : 'load';

			$secondTitle = '2. Вторая часть оплаты (с сертификатом)';
			$secondPayDescr = 'до ' . $second_deadline_pay;
			$secondDescription = 'Сумма:' . ($dashboard_data['ufCrm6LkProductWithcert'] ?? '') . ' ₽  <span>· Оплатить до ' . $second_deadline_pay . '</span>';
			$secondClassName = 'second-step-payment last-step-payment';
			$secondLink = ($STAGE_ID === 'UC_XAJJ9L') ? '!!#' : (!empty($deal['UF_CRM_LK_LINK_WITHCERT']) ? $deal['UF_CRM_LK_LINK_WITHCERT'] : '!#');
		} else {
			$firstSertif = null;

			$secondSertif = $sertif;
			$secondTitle = '2. Вторая часть оплаты (с сертификатом)';
			$secondPayDescr = 'до ' . $second_deadline_pay;
			$secondDescription = 'Сумма: ' . ($dashboard_data['ufCrm6LkProductWithcert'] ?? '') . ' ₽  <span>· Оплатить до ' . $second_deadline_pay . '</span>';
			$secondClassName = 'second-step-payment';
			$secondLink = ($STAGE_ID === 'UC_XAJJ9L') ? '!!#' : (!empty($deal['UF_CRM_LK_LINK_WITHCERT']) ? $deal['UF_CRM_LK_LINK_WITHCERT'] : '!#');

			$thirdTitle = '3. Доплата вместо сертификата';
			$thirdPayDescr = '';
			$thirdDescription = 'Сумма: ' . ($dashboard_data['ufCrm6LkProductCert'] ?? '') . ' ₽';
			$secondClassName = 'second-step-payment';
			$thirdClassName = 'third-step-payment last-step-payment';
			$thirdLink = !empty($deal['UF_CRM_LK_LINK_CERT']) ? $deal['UF_CRM_LK_LINK_CERT'] : '!#';
		}
	}

	$finalPrace = finalPrace($STAGE_ID, $dashboard_data, $sertif, $status_sertif);

	$paymentData = [
		'final_prace' => $finalPrace,
		'firstStep' => [
			'title'         => $firstTitle,
			'descr'         => $firstDescription,
			'payDescr'      => $firstPayDescr,
			'showPayButton' => !$firstStepPay,
			'statusLabel'   => $firstStepPay,
			'className'     => 'first-step-payment',
			'sertif'        => $firstSertif,
			'deadline_sertif' => $deadline_sertif,
			'second_price' 	=> $dashboard_data['ufCrm6LkProductWithcert'] ?? '',
			'second_deadline' => $second_deadline_pay,
			'sert_deadline' => 'UF_CRM_LK_CERT_DEADLINE', // не нужно менять. Работает через js
			'link'          => $firstLink,
			'politic'       => $link_to_oferta,
			'final_prace'	 => null
		],
		'secondStep' => [
			'title'         => $secondTitle,
			'descr'         => $secondDescription,
			'payDescr'      => $secondPayDescr,
			'showPayButton' => ($secondSertif === '') && ($firstStepPay && !$secondStepPay),
			'statusLabel'   => ($firstStepPay && $secondStepPay),
			'className'     => $secondClassName,
			'sertif'        => $secondSertif,
			'deadline_sertif' => $deadline_sertif,
			'link'          => $secondLink,
			'politic'       => $link_to_oferta,
			'final_prace'	 => $sertif !== 'end' ? $finalPrace : ''
		],
		'thirdStep' => [
			'title'         => $thirdTitle,
			'descr'         => $thirdDescription,
			'payDescr'      => $thirdPayDescr,
			'showPayButton' => !$thirdStepPay,
			'statusLabel'   => $thirdStepPay,
			'className'     => $thirdClassName,
			'sertif'        => null,
			'deadline_sertif' => $deadline_sertif,
			'link'          => $thirdLink,
			'politic'       => $link_to_oferta,
			'final_prace'	 => $sertif === 'end' ? $finalPrace : ''
		],
	];

	return $paymentData;
}

function finalPrace($STAGE_ID, $dashboard_data, $sertif, $status_sertif)
{

	if ($STAGE_ID === 'WON') {
		$prepay   = (int)($dashboard_data['ufCrm6LkProductPrepay'] ?? 0); 	// предоплата
		$withcert = (int)($dashboard_data['ufCrm6LkProductWithcert'] ?? 0);	// доплата (2я часть когда выбрал ДА СЕРТИФИКАТ)
		$nocert   = (int)($dashboard_data['ufCrm6LkProductNocert'] ?? 0);		// доплата без сертификата (использовал для БЕЗ СЕРТИФИКАТА)
		$cert     = (int)($dashboard_data['ufCrm6LkProductCert'] ?? 0);		// сертификат (3я часть когда просрочил подачу СЕРТИФИКАТА)

		if ($sertif === '') {
			// Без сертификата: предоплата + финальная оплата без сертификата
			$finalPrace = $prepay + $nocert;
		} elseif ($sertif === 'end' && $status_sertif !== '466') {
			// Сертификат не приняли: предоплата + вторая часть + доплата вместо сертификата
			$finalPrace = $prepay + $withcert + $cert;
		} elseif (
			in_array($sertif, ['no', 'base', 'load', 'ok'], true)
			|| ($sertif === 'end' && $status_sertif === '466')
		) {
			// С сертификатом: предоплата + вторая часть с сертификатом
			$finalPrace = $prepay + $withcert;
		} else {
			// Неизвестный сценарий — не считаем
			$finalPrace = null;
		}
	} else {
		$finalPrace = null;
	}

	return $finalPrace;
}

function statusSertificat($STAGE_ID, $status_sertif)
{

	$sertif = 'no';

	if ($STAGE_ID === 'FINAL_INVOICE') {
		if ($status_sertif == '466') {
			$sertif = 'ok';
		} else if ($status_sertif == '654') {
			$sertif = '';
		} else if ($status_sertif == '464') {
			$sertif = 'load';
		} else {
			$sertif = 'base';
		}
	} else if ($STAGE_ID === 'UC_2P517O') {
		if ($status_sertif == '654') {
			$sertif = '';
		} else if ($status_sertif == '466') {
			$sertif = 'ok';
		} else if ($status_sertif == '464') {
			$sertif = 'load';
		} else if ($status_sertif == '676') {
			$sertif = '';
		}
	} else if ($STAGE_ID === 'WON') {
		if ($status_sertif == '466') {
			$sertif = 'ok';
		} else if ($status_sertif == '464') {
			$sertif = 'end';
		} else {
			$sertif = '';
		}
	} else if ($STAGE_ID === 'UC_LKCERT') {
		$sertif = 'load';
	} else if ($STAGE_ID === 'UC_LKCERTPAY') {
		$sertif = 'end';
	} else {
		$sertif = 'no';
	}

	return $sertif;
}

/** Даты Б24 могут быть пустыми, в формате ДД.ММ.ГГГГ или ISO с часовым поясом. */
function lk_bx_date($value, string $format = 'd.m.Y'): string
{
	if (!is_string($value) || trim($value) === '') {
		return '';
	}
	try {
		$date = new DateTimeImmutable(trim($value));
		$errors = DateTimeImmutable::getLastErrors();
		return empty($errors['warning_count']) && empty($errors['error_count']) ? $date->format($format) : '';
	} catch (Exception $e) {
		return '';
	}
}

function lk_bx_parent_form(int $id, array $details, $deal_id, bool $primary): array
{
	if (!$id || !isset($details['parents'][$id])) {
		return [];
	}
	$contact = $details['parents'][$id];
	$req = $details['requisites'][$id] ?? [];
	$address = $details['addresses'][$req['ID'] ?? 0] ?? [];
	$name = trim(($contact['LAST_NAME'] ?? '') . ' ' . ($contact['NAME'] ?? '') . ' ' . ($contact['SECOND_NAME'] ?? ''));
	$phone = $contact['PHONE'][0] ?? [];
	$data = [
		'id'                  => (string) $id,
		'parent_id'           => (string) $id,
		'parent_fio'          => $name !== '' ? $name : 'ФИО не заполнено',
		'passport_series'     => $req['RQ_IDENT_DOC_SER'] ?? '',
		'passport_number'     => $req['RQ_IDENT_DOC_NUM'] ?? '',
		'passport_issued_by'  => $req['RQ_IDENT_DOC_ISSUED_BY'] ?? '',
		'passport_issue_date' => $req['RQ_IDENT_DOC_DATE'] ?? '',
		'address_city'        => $address['CITY'] ?? '',
		'address_st'          => $address['ADDRESS_1'] ?? '',
		'address_home'        => $address['ADDRESS_2'] ?? '',
		'email'               => $contact['EMAIL'][0]['VALUE'] ?? '',
		'birthdate'           => substr((string) ($contact['BIRTHDATE'] ?? ''), 0, 10),
		'phone'               => $phone['VALUE'] ?? '',
		'phone_id'            => $phone['ID'] ?? '',
		'phone_type'          => $phone['VALUE_TYPE'] ?? '',
		'requisite_id'        => $req['ID'] ?? '',
		'program_id'          => $deal_id,
	];
	if ($primary) {
		$data['passport_department_code'] = $req['RQ_IDENT_DOC_DEP_CODE'] ?? '';
		$data['parent_relationship'] = '';
	}
	return $data;
}

function getDocumentData($deal, $dashboard_data, $child_id, ?array $details = null)
{
	$firstStepPay = !empty($deal['UF_CRM_LK_PAYDATE_PREPAY']);
	$child_info = $details['child'] ?? get_bitrix_child_info((int) $child_id);
	$parent_ids = lk_bx_parent_ids($child_info);
	$current = lk_bx_current_contact_id();
	if (!$current || !in_array($current, $parent_ids, true) || lk_bx_id($child_info['ID'] ?? null) !== (int) $child_id) {
		return [];
	}
	// Старые вызовы с тремя аргументами также поддерживаются.
	$details = $details ?? lk_bx_program_details($child_info);
	if (!$details) {
		return [];
	}
	$others = array_values(array_diff($parent_ids, [$current]));
	$parent_data_current = lk_bx_parent_form($current, $details, $deal['ID'], true);
	$parent_data_other = lk_bx_parent_form($others[0] ?? 0, $details, $deal['ID'], false);
	$parent2_data = [];
	if ($parent_data_other) {
		$parent2_data = [
			'parent2_id'    => $parent_data_other['parent_id'],
			'parent2_fio'   => $parent_data_other['parent_fio'],
			'parent2_email' => $parent_data_other['email'],
			'parent2_phone' => $parent_data_other['phone'],
		];
	}

	$parent2_data['no_second_parent'] = true; // true Не указывать второго родителя
	$parent2_data['deal_id'] = $deal['ID'];
	$parent2_data['type'] = ($dashboard_data['ufCrm6_1756976892172'] ?? ''); 	// 816 ИП или 814 ООО
	$parent2_data['place'] = ($dashboard_data['ufCrm6Place'] ?? '');				// 912 Золотая долина или 914 Сверхновая

	$user_id = get_current_user_id();
	$contract_file = $deal['UF_CRM_COMP_CONTRACT_FILE'] ?? null;
	$acf_user_key  = 'user_' . $user_id;

	// Достаём все договоры из повторителя
	$contracts_list = get_field('contracts_list', $acf_user_key);
	if (!is_array($contracts_list)) {
		$contracts_list = [];
	}

	// Ищем строку, привязанную к текущей сделке
	$contract_row = null;
	foreach ($contracts_list as $row) {
		if ((int)($row['contract_id_deal'] ?? 0) === (int)$deal['ID']) {
			$contract_row = $row;
			break;
		}
	}

	// Собираем результат
	$contract = null;
	if (!empty($contract_file) && $contract_row) {
		$title = !empty($contract_row['contract_title'])
			? $contract_row['contract_title']
			: 'Договор для компенсации';

		// contract_link может быть ID, массивом или URL — приводим к URL
		$link = null;
		$raw_link = $contract_row['contract_link'] ?? null;
		if (is_array($raw_link)) {
			$link = $raw_link['url'] ?? null;
		} elseif (is_numeric($raw_link)) {
			$link = wp_get_attachment_url((int)$raw_link) ?: null;
		} elseif (is_string($raw_link) && $raw_link !== '') {
			$link = $raw_link;
		}

		$contract = [
			'title'       => $title,
			'description' => 'Договор подписан и готов для скачивания.',
			'link'        => $link,
		];
	} else if (!empty($deal['UF_CRM_LK_COMP_CONTACT']) && !$contract_file) {
		$contract = [
			'title'       => 'Документы для компенсации',
			'description' => iconError() . 'Файл не удалось создать. Обратитесь в офис по телефону: <a href="tel:+78127010919">+7 812 701 09 19</a>',
			'link'        => '!#',
		];
	}

	$deadline_docs = lk_bx_date($deal['UF_CRM_LK_DOCS_DEADLINE'] ?? '');

	$error = null;
	$deadline_raw = trim((string)($deal['UF_CRM_LK_DOCS_DEADLINE'] ?? ''));

	if ($deadline_raw !== '') {
		try {
			$deadline_dt = (new DateTimeImmutable($deadline_raw))->setTime(23, 59, 59);
			$now_dt      = new DateTimeImmutable('now', $deadline_dt->getTimezone());

			if ($now_dt > $deadline_dt) {
				$error = 'Срок предоставления документов истёк (' . $deadline_dt->format('d.m.Y') . ').';
			}
		} catch (Exception $e) {
			$error = null;
		}
	}

	$type = $dashboard_data['ufCrm6_1756976892172'] ?? '0';
	$place = $dashboard_data['ufCrm6Place'] ?? '0';
	$list_documents = get_field('list_documents', 'option') ?: [];

	$filtered = array_filter($list_documents, function ($item) use ($type, $place) {
		return $item['bool_type'] == $type && $item['place'] == $place;
	});

	$link_to_oferta = !empty($filtered) ? current($filtered)['link_to_doc'] : '#';

	$child_1 = $details['requisites'][$child_id] ?? [];
	$child_registration_address = $details['addresses'][$child_1['ID'] ?? 0] ?? [];
	$child_fio = trim(($child_info['LAST_NAME'] ?? '') . ' ' . ($child_info['NAME'] ?? '') . ' ' . ($child_info['SECOND_NAME'] ?? ''));

	$child_data = [
		'child_fio' => !empty(trim($child_fio)) ? $child_fio : 'ФИО не заполнено',
		'child_birthdate' => substr((string) ($child_info['BIRTHDATE'] ?? ''), 0, 10),
		'child_address_city' => $child_registration_address['CITY'] ?? '',
		'child_address_st' => $child_registration_address['ADDRESS_1'] ?? '',
		'child_address_home' => $child_registration_address['ADDRESS_2'] ?? '',
		'birth_cert_series' => $child_1['RQ_IDENT_DOC_SER'] ?? '',
		'birth_cert_number' => $child_1['RQ_IDENT_DOC_NUM'] ?? '',
		'birth_cert_issued_by' => $child_1['RQ_IDENT_DOC_ISSUED_BY'] ?? '',
		'birth_cert_issue_date' => lk_bx_date($child_1['RQ_IDENT_DOC_DATE'] ?? '', 'Y-m-d'),
		'same_address' => false, // Совпадает с регистрацией законного представителя
	];

	// 'UF_CRM_DOCS_STATUS'  => 898 предоставлен,
	$status_doc = $deal['UF_CRM_DOCS_STATUS'] ?? 0;
	$document_id = $deal['UF_CRM_DOCS_FILE_LK'][0]['id'] ?? null;

	$consents_list = get_field('consents_list', $acf_user_key);
	if (!is_array($consents_list)) {
		$consents_list = [];
	}

	// Ищем строку, привязанную к текущей сделке
	$consents_row = null;
	foreach ($consents_list as $row) {
		if ((int)($row['contract_id_deal'] ?? 0) === (int)$deal['ID']) {
			$consents_row = $row;
			break;
		}
	}

	// Собираем результат
	$link = null;
	$raw_link = $consents_row['contract_link'] ?? null;
	if (is_array($raw_link)) {
		$link = $raw_link['url'] ?? null;
	} elseif (is_numeric($raw_link)) {
		$link = wp_get_attachment_url((int)$raw_link) ?: null;
	} elseif (is_string($raw_link) && $raw_link !== '') {
		$link = $raw_link;
	}

	$third_status = statusContract((int)$status_doc, (int)$document_id, (string)$link);
	$list_documents_archive = get_field('list_documents_archive', 'option') ?: [];

	$filtered_archive = array_filter($list_documents_archive, function ($item) use ($type, $place) {
		return $item['bool_type'] == $type && $item['place'] == $place;
	});

	$archive_link = null;
	$archive_doc = !empty($filtered_archive) ? current($filtered_archive)['link_to_doc'] : null;
	if (is_array($archive_doc)) {
		$archive_link = $archive_doc['url'] ?? null;
	} elseif (is_numeric($archive_doc)) {
		$archive_link = wp_get_attachment_url((int)$archive_doc) ?: null;
	} elseif (is_string($archive_doc) && $archive_doc !== '') {
		$archive_link = $archive_doc;
	}

	// status: '', load или success 
	$documentsData = [
		'lock' => $firstStepPay,
		'firstData' => [
			'description' => '<p>Ознакомиться с договором-офертой можно <a href="' . $link_to_oferta . '" target="_blank">по ссылке</a>.</p> 
				<p><b>Внимание!</b> Данный договор-оферта после акцепта (совершения предоплаты) считается заключённым и не требует подписания.</p>',
		],
		'secondData' => [
			'deadline' => "предоставить до {$deadline_docs}",
			'documents' => [
				[
					'id'	=> '1731436961250',
					'child_id' => $child_id,
					'title' => 'Свидетельство о рождении',
					'description' => 'JPEG или PDF, до 10 МБ',
					'status' => statusDocument($child_info['UF_CRM_1731436961250'] ?? [], $child_info['UF_CRM_1671989334561'] ?? null),
					'error' => $error,
				],
				[
					'id'	=> '1747302183396',
					'child_id' => $child_id,
					'title' => 'СНИЛС',
					'description' => 'JPEG или PDF, до 10 МБ',
					'status' => statusDocument($child_info['UF_CRM_1747302183396'] ?? [], $child_info['UF_CRM_1771582515208'] ?? null),
					'error' => $error,
				],
				[
					'id'	=> '1731436945824',
					'child_id' => $child_id,
					'title' => 'Полис ОМС — лицевая сторона',
					'description' => 'JPEG или PDF, до 10 МБ',
					'status' => statusDocument($child_info['UF_CRM_1731436945824'] ?? [], $child_info['UF_CRM_1671989382164'] ?? null),
					'error' => $error,
				],
				[
					'id'	=> 'DOC_OMS_BACK_FILE',
					'child_id' => $child_id,
					'title' => 'Полис ОМС — оборотная сторона',
					'description' => 'JPEG или PDF, до 10 МБ',
					'status' => statusDocument($child_info['UF_CRM_DOC_OMS_BACK_FILE'] ?? [], $child_info['UF_CRM_1696879652697'] ?? null),
					'error' => $error,
				],
			],
		],
		// Статусы Анкета и согласия
		// base - по умалчанию, открыто 3 шага ''
		// load – Нажал кнопку отправить, отправили данные в битрикс, Кнопка "Подготавливаем документы..." без таймера 894
		// link –  документ есть в ЛК, показываем кнопку Подписать договор (проверить док в ЛК)
		// error – что-то пошло не так и файла в ЛК нет 
		// pre-final - документ подписан, есть в ЛК и отправлен в битрикс
		// final - документ отправлен на почту 898

		'thirdData' => [
			'status' => $third_status,
			'deadline' => "предоставить до {$deadline_docs}",
			'firstStep' => $child_data,
			'secondStep' => $parent_data_current,
			'thirdStep' => $parent2_data,
			'deal_id' => $deal['ID']
		],
		'fourthData' => [
			'archive' => [
				'title' => 'Лицензии / Уведомления',
				'description' => '',
				'link' => $archive_link,
			],
			'contract' => $contract, // null или документ
			'parents' => [$parent_data_current, $parent_data_other],
		],
	];

	return $documentsData;
}

function statusContract($status, $document_id, $link)
{
	// Статусы Анкета и согласия
	// base - по умалчанию, открыто 3 шага ''
	// load – Нажал кнопку отправить, отправили данные в битрикс, Кнопка "Подготавливаем документы..." без таймера 896
	// link –  документ есть в ЛК, показываем кнопку Подписать договор (проверим наличие документа в ЛК)
	// error – что-то пошло не так и файла в ЛК нет 
	// pre-final - документ подписан, есть в ЛК и отправлен в битрикс
	// final - документ отправлен на почту 898

	if ($status === 0 && empty($link) && $document_id === 0) {
		return 'base';
	} else if ($status === 896 && empty($link) && $document_id === 0) {
		return 'load';
	} else if ($status === 896 && !empty($link) && $document_id === 0) {
		return 'link';
	} else if ($status === 898 && !empty($link) && $document_id !== 0) {
		return 'final';
	} else {
		return 'error';
	}
}

function lk_bx_transfer_view(array $row, array $children): array
{
	return [
		'ID'               => $row['ID'],
		'transfer_deal_id' => $row['ID'],
		'paylink'          => $row['UF_CRM_TR_LINK'] ?? '',
		'deadline'         => lk_bx_date($row['UF_CRM_TR_PAY_DEADLINE'] ?? ''),
		'wish'             => $row['UF_CRM_TR_WISH'] ?? '',
		'list_children'    => $children,
		'STAGE_ID'         => $row['STAGE_ID'] ?? '',
	];
}

/** Совместимость для других шаблонов, запрашивающих один трансфер. */
function transferDealData($transfer_deal_id, $direction)
{
	$id = lk_bx_id($transfer_deal_id);
	if (!$id || !in_array($direction, ['TO', 'FROM'], true)) {
		return [];
	}
	$data = lk_bx_program_details([], ['UF_CRM_TRANSFER_' . $direction . '_DEAL' => $id]);
	$transfer = $data['routes'][$direction]['deal'] ?? [];
	if ($transfer) {
		$transfer['transfer_deal_id'] = $transfer_deal_id;
	}
	return $transfer;
}

function lk_bx_bus_view(array $bus, string $direction): array
{
	$to = $direction === 'TO';
	$city = $bus['ufCrm16City'] ?? '';
	$camp = $bus['ufCrm16Camp'] ?? '';
	$date = lk_bx_date($bus['ufCrm16Depart'] ?? '', 'd.m.Y, H:i');
	$place = $bus['ufCrm16Place'] ?? '';
	$price = $bus['ufCrm16Price'] ?? '0';
	return [
		'title'          => $to ? "Из города · {$city} → {$camp}" : "В город · {$camp} → {$city}",
		'transfer_price' => $price,
		'titlemodal'     => ($to ? 'Трансфер из города ' : 'Трансфер в город ') . "({$date})",
		'description'    => "{$date}, {$place} · {$price} ₽",
		'deadline'       => lk_bx_date($bus['ufCrm16PayDeadline'] ?? ''),
	];
}

function infoBus($bus_id, $direction)
{
	$id = lk_bx_bus_id($bus_id);
	if (!$id) {
		return [];
	}
	$result = bitrix_api_call('crm.item.get', ['entityTypeId' => 1046, 'id' => $id]);
	$bus = $result['result']['item'] ?? null;
	return is_array($bus) ? lk_bx_bus_view($bus, $direction) : [];
}

function lk_bx_transfer_expired(string $deadline): bool
{
	if ($deadline === '') {
		return false;
	}
	$tz = function_exists('wp_timezone') ? wp_timezone() : new DateTimeZone('Europe/Minsk');
	$date = DateTimeImmutable::createFromFormat('!d.m.Y', $deadline, $tz);
	return $date && new DateTimeImmutable('now', $tz) > $date->setTime(23, 59, 59);
}

function getTransferData($deal, $dashboard_data, ?array $details = null)
{
	$details = $details ?? lk_bx_program_details([], $deal, $dashboard_data);
	$firstStepPay = !empty($deal['UF_CRM_LK_PAYDATE_PREPAY']);
	$TRANSFER_TO_DEAL_ID = $deal['UF_CRM_TRANSFER_TO_DEAL'] ?? null;
	$TRANSFER_FROM_DEAL_ID = $deal['UF_CRM_TRANSFER_FROM_DEAL'] ?? null;
	$TO_DEAL_DATA = $details['routes']['TO']['deal'] ?? [];
	$FROM_DEAL_DATA = $details['routes']['FROM']['deal'] ?? [];
	$dataBusTo = $details['routes']['TO']['bus'] ?? [];
	$dataBusFrom = $details['routes']['FROM']['bus'] ?? [];
	$bus_id_to = (string) (lk_bx_bus_id($dashboard_data['ufCrm6BusTo'] ?? null) ?: '');
	$bus_id_from = (string) (lk_bx_bus_id($dashboard_data['ufCrm6BusFrom'] ?? null) ?: '');
	$status_transfer_to = statusTransferTo(
		$deal['UF_CRM_TRANSFER_TO_STATUS'] ?? '',
		$TO_DEAL_DATA['wish'] ?? '',
		$TO_DEAL_DATA['STAGE_ID'] ?? '',
		$TO_DEAL_DATA['paylink'] ?? ''
	);
	$status_transfer_from = statusTransferFrom(
		$deal['UF_CRM_TRANSFER_FROM_STATUS'] ?? '',
		$FROM_DEAL_DATA['wish'] ?? '',
		$FROM_DEAL_DATA['STAGE_ID'] ?? '',
		$FROM_DEAL_DATA['paylink'] ?? ''
	);
	$link_to_oferta = get_field('transfer_link_to_dog', 'option') ?? '#';
	$is_expired_to = lk_bx_transfer_expired($dataBusTo['deadline'] ?? '');
	$is_expired_from = lk_bx_transfer_expired($dataBusFrom['deadline'] ?? '');

	$transferData = [
		'lock' => $firstStepPay,
		'link_to_oferta' => $link_to_oferta,
		'to_camp' => [
			'bus_id' => $bus_id_to,
			'direction'	=> 'TO',
			'title' => $dataBusTo['title'] ?? '',
			'transfer_price' => $dataBusTo['transfer_price'] ?? '0',
			'titlemodal' => $dataBusTo['titlemodal'] ?? '',
			'description' => $dataBusTo['description'] ?? '',
			'paylink' => $TO_DEAL_DATA['paylink'] ?? '',
			'status' => $is_expired_to ? 'no' : $status_transfer_to,
			'deadline' => $dataBusTo['deadline'] ?? '',
			'list_children' => $TO_DEAL_DATA['list_children'] ?? '',
			'link_to_oferta' => $link_to_oferta,
			'transfer_deal_id' => $TRANSFER_TO_DEAL_ID
		],
		'from_camp' => [
			'bus_id' => $bus_id_from,
			'direction'	=> 'FROM',
			'title' => $dataBusFrom['title'] ?? '',
			'transfer_price' => $dataBusFrom['transfer_price'] ?? '0',
			'titlemodal' => $dataBusFrom['titlemodal'] ?? '',
			'description' => $dataBusFrom['description'] ?? '',
			'paylink' => $FROM_DEAL_DATA['paylink'] ?? '',
			'status' => $is_expired_from ? 'no' : $status_transfer_from,
			'deadline' => $dataBusFrom['deadline'] ?? '',
			'list_children' => $FROM_DEAL_DATA['list_children'] ?? '',
			'link_to_oferta' => $link_to_oferta,
			'transfer_deal_id' => $TRANSFER_FROM_DEAL_ID
		]
	];

	return $transferData;
}

function getWishesData($deal, ?array $to_camp = null)
{
	$children = '';
	$dashboard_id = lk_bx_id($deal['UF_CRM_1671636868'] ?? null);

	if ($dashboard_id) {
		// Берём те же стадии, которые используются для отображения
		// активных программ в личном кабинете.
		$allowed_stages = [
			'EXECUTING',
			'UC_VFEJW7',
			'FINAL_INVOICE',
			'UC_2P517O',
			'UC_XAJJ9L',
			'UC_LKCERT',
			'UC_LKCERTPAY',
			'WON',
		];

		$result = lk_bx_read([
			'deals' => [
				'crm.deal.list',
				[
					'filter' => [
						'CATEGORY_ID' => 0,
						'UF_CRM_1671636868' => $dashboard_id,
						'STAGE_ID' => $allowed_stages,
					],
					'select' => [
						'ID',
						'CONTACT_ID',
						'CATEGORY_ID',
						'STAGE_ID',
						'UF_CRM_1671636868',
					],
					'order' => [
						'ID' => 'ASC',
					],
				],
			],
		]);

		$deals = $result['deals'] ?? null;

		if (is_array($deals)) {
			$child_ids = [];

			foreach ($deals as $program_deal) {
				// Дополнительно проверяем ответ, чтобы не показать
				// детей из другой смены при некорректном ответе CRM.
				if (
					lk_bx_id($program_deal['UF_CRM_1671636868'] ?? null) !== $dashboard_id
					|| (int) ($program_deal['CATEGORY_ID'] ?? -1) !== 0
					|| !in_array($program_deal['STAGE_ID'] ?? '', $allowed_stages, true)
				) {
					continue;
				}

				$child_id = lk_bx_id($program_deal['CONTACT_ID'] ?? null);

				if ($child_id) {
					// Если у ребёнка несколько сделок, добавляем его один раз.
					$child_ids[$child_id] = $child_id;
				}
			}

			if (!$child_ids) {
				$children = [];
			} else {
				$ids = array_values($child_ids);
				$rows = lk_bx_children_rows($ids);

				if ($rows !== null) {
					// Сохраняем формат списка, использовавшийся для автобуса.
					$children = array_values(
						lk_bx_children_by_id($rows, $ids)
					);
				} else {
					error_log('getWishesData: не удалось получить контакты детей смены.');
				}
			}
		} else {
			error_log('getWishesData: не удалось получить сделки смены.');
		}
	}

	return [
		'lock' => !empty($deal['UF_CRM_LK_PAYDATE_PREPAY']),
		'status' => !empty($deal['UF_CRM_1671635865471']),
		'text' => $deal['UF_CRM_1671635865471'] ?? '',
		'deadline' => lk_bx_date($deal['UF_CRM_LK_WISH_DEADLINE'] ?? ''),
		'list_children' => $children,
	];
}

function statusDocument($doc, $status)
{
	if (!empty($doc) && empty($status)) {
		return 'load';
	} else if (!empty($status)) {
		return 'success';
	} else {
		return '';
	}
}

function curentStatusPay($STAGE_ID)
{
	if ($STAGE_ID == 'EXECUTING') {
		return 'Ожидает предоплату';
	} else if ($STAGE_ID == 'UC_VFEJW7') {
		return 'Предоплата просрочена';
	} else if ($STAGE_ID == 'FINAL_INVOICE') {
		return 'Внесена предоплата';
	} else if ($STAGE_ID == 'UC_2P517O') {
		return 'Ожидает постоплаты';
	} else if ($STAGE_ID == 'UC_XAJJ9L') {
		return 'Постоплата просрочена';
	} else if ($STAGE_ID == 'UC_LKCERT') {
		return 'Внесена вторая часть оплаты';
	} else if ($STAGE_ID == 'UC_LKCERTPAY') {
		return 'Ожидает оплаты третьей части';
	} else if ($STAGE_ID == 'WON') {
		return 'Внесена полная оплата';
	} else {
		return '-';
	}
}

function statusTransferTo($key, $wish, $STAGE_ID, $paylink)
{

	if ($key == '922' && empty($wish) && ($STAGE_ID === 'C14:NEW')) {
		// Сделка Трансфера создана, но дальше не выбрали radio
		return 'base';
	} else if ($key == '922' && !empty($wish) && ($STAGE_ID === 'C14:NEW')) {
		// Трансфер заказан. есть пожелание, но не одобрили
		return 'with_wish';
	} else if ($key == '922' && ($STAGE_ID === 'C14:PREPARATION') && !empty($paylink)) {
		// Трансфер заказан. Если есть пожедание, то оно одобрено
		return 'load-pay';
	} else if ($key == '922' && ($STAGE_ID === 'C14:PREPARATION') && empty($paylink)) {
		// Трансфер оформлен, но нет ссылки на оплату
		return 'error';
	} else if ($key == '924') {
		// Трансфер не требуется
		return 'no';
	} else if ($key == '926') {
		// Трансфер оплачен
		return 'pay';
	} else if ($key == '928') {
		// Родитель не внес оплату
		return '';
	} else if ($key == '930') {
		// Трансфер включен в стоимость
		return 'no-pay';
	} else {
		return 'base';
	}
}

function statusTransferFrom($key, $wish, $STAGE_ID, $paylink)
{

	if ($key == '932' && empty($wish) && ($STAGE_ID === 'C14:NEW')) {
		// Сделка Трансфера создана, но дальше не выбрали radio
		return 'base';
	} else if ($key == '932' && !empty($wish) && ($STAGE_ID === 'C14:NEW')) {
		// Трансфер заказан. есть пожелание, но не одобрили
		return 'with_wish';
	} else if ($key == '932' && ($STAGE_ID === 'C14:PREPARATION') && !empty($paylink)) {
		// Трансфер заказан. Если есть пожедание, то оно одобрено
		return 'load-pay';
	} else if ($key == '932' && ($STAGE_ID === 'C14:PREPARATION') && empty($paylink)) {
		// Трансфер оформлен, но нет ссылки аёна оплату
		return 'error';
	} else if ($key == '934') {
		// Трансфер не требуется
		return 'no';
	} else if ($key == '936') {
		// Трансфер оплачен
		return 'pay';
	} else if ($key == '938') {
		// Родитель не внес оплату
		return '';
	} else if ($key == '940') {
		// Трансфер включен в стоимость
		return 'no-pay';
	} else {
		return 'base';
	}
}

function curentDescription($id)
{

	if ($id == '912') {
		return 'Золотая Долина, Санкт-Петербург';
	} else if ($id == '914') {
		return 'Сверхновая, Санкт-Петербург';
	} else if ($id == '916') {
		return 'Площадка 916 не задана';
	} else {
		return '';
	}
}

function curentStatusSertif($id)
{

	if ($id == '464') {
		return 'Не предоставлен';
	} else if ($id == '466') {
		return 'Предоставлен';
	} else if ($id == '654') {
		return 'Без сертификата';
	} else if ($id == '676') {
		return 'Не требуется';
	} else {
		return '–';
	}
}

function createReserv(WP_REST_Request $request)
{
	$params = $request->get_json_params()['data'] ?? [];

	// Проверка и санитизация данных
	$city = sanitize_text_field(!empty($params['city']) ? '(' . $params['city'] . ')' : '');

	$childName1 = sanitize_text_field($params['LAST_NAME'] ?? '');
	$childName2 = sanitize_text_field($params['NAME'] ?? '');
	$childName3 = sanitize_text_field($params['SECOND_NAME'] ?? '');
	$birthdate = sanitize_text_field($params['BIRTHDATE'] ?? '');

	$parentName1 = sanitize_text_field($params['UF_CRM_1673956965'] ?? '');
	$parentName2 = sanitize_text_field($params['UF_CRM_1673956997'] ?? '');
	$parentName3 = sanitize_text_field($params['UF_CRM_1706543635268'] ?? '');
	$parentEmail = sanitize_email($params['UF_CRM_1673957028'] ?? '');
	$parentPhone = sanitize_text_field($params['UF_CRM_1673957059'] ?? '');

	$titleForm = sanitize_text_field($params['title_form'] ?? '');
	$titleProduct = sanitize_text_field($params['title_product'] ?? '');
	$referer = sanitize_text_field($params['referer'] ?? '');
	$dataStart = sanitize_text_field($params['data_start'] ?? '');

	$type_communication = sanitize_text_field($params['type_communication'] ?? '');
	$telegramUsername = sanitize_text_field($params['telegramUsername'] ?? '');

	$TVOITELEGRAM = '';

	if ($type_communication === 'Telegram') {
		if ($telegramUsername !== '') {
			// убираем лишние символы и приводим к виду @username
			$telegramUsername = '@' . ltrim($telegramUsername, '@');
			$TVOITELEGRAM = $telegramUsername;
		} else {
			$TVOITELEGRAM = 'Username не указали';
		}
	}

	$decodedData = [
		'Имя ребенка' => $childName2,
		'Фамилия ребенка' => $childName1,
		'Отчество ребенка' => $childName3,
		'Дата рождения' => $birthdate,
		'Имя родителя' => $parentName2,
		'Фамилия родителя' => $parentName1,
		'Отчество родителя' => $parentName3,
		'Email' => $parentEmail,
		'Телефон' => $parentPhone,
		'Способ связи' => $type_communication,

		'Заявка' => $titleForm,
		'Смена' => $titleProduct . ' ' . $city,
		'Ссылка' => $referer,
		'Дата старта' => $dataStart,
	];
	if (!empty($telegramUsername)) {
		$decodedData['Username в Telegram'] = $telegramUsername;
	}

	// ДЛЯ ТЕЛЕГРАМ
	send_to_telegram($decodedData, 'deposited');

	// Один лид — один прямой запрос. Не записываем бронь без подтверждённого ID.
	$result = bitrix_api_call(
		'crm.lead.add',
		array(
			"fields" => [
				"TITLE" => $titleForm,	// Заголовок формы. Пример: Академия навыков: Название карточки товара

				"UF_CRM_1673956965" 	=> $parentName1,	// Фамилия родителя
				"UF_CRM_1673956997" 	=> $parentName2,	// Имя родителя
				"UF_CRM_1706543635268" => $parentName3,	// Отчество родителя
				"LAST_NAME" 			=> $childName1,		// Фамилия ребёнка
				"NAME" 					=> $childName2,		// Имя ребенка
				"SECOND_NAME" 			=> $childName3,		// Отчество ребенка
				"BIRTHDATE" 			=> $birthdate,				// ДР ребёнка
				"UF_CRM_1673957028"	=> $parentEmail,					// Email 
				"UF_CRM_1673957059" 	=> $parentPhone,					// Phone
				"UF_CRM_PREDPOCHTITEL" 	=> $type_communication,					// Тип связи
				"UF_CRM_TVOITELEGRAM" 	=> $TVOITELEGRAM,					// ТГ 

				"UF_CRM_1673959882" 	=> $referer,				// Ссылка на страницу откуда пришла заявка
				"UF_CRM_1673959898" 	=> $titleProduct . ' ' . $city,			// Название карточки товара
				"UF_CRM_1730884015214" 	=> $dataStart,		// Дата старта смены
			],
			'params' => array("REGISTER_SONET_EVENT" => "Y")	// Y = произвести регистрацию события добавления лида в живой ленте. Дополнительно будет отправлено уведомление ответственному за лид.	
		)
	);

	if (!lk_bx_id($result['result'] ?? null)) {
		return new WP_REST_Response([
			'success' => false,
			'message' => 'Не удалось подтвердить создание заявки в Битрикс24.',
		], 200);
	} else {

		$lead_id = $result['result']; // Получаем ID созданного лида

		// 1. Получаем текущего пользователя
		$user_id = get_current_user_id();

		if ($user_id) {
			// Если лид создается для родителя, чей ID передан с фронта, используйте:
			$child_id = $params['child_id'] ?? '';
			$date_range = $params['date_range'] ?? '';

			// 2. Получаем существующие записи из репитера
			$existing_reservations = get_field('reserv_camp', 'user_' . $user_id) ?: [];

			// 3. Формируем новую запись
			$new_reservation = [
				'title'   		=> $titleProduct, // Или $titleForm, смотря что хотите видеть в заголовке
				'date_range'   => $date_range,    // Дата старта смены
				'lead_id' 		=> (string) $lead_id, // Приводим к строке, так как поле типа text
				'child_id' 		=> (string) $child_id, // Приводим к строке, так как поле типа text
			];

			// 4. Добавляем новую запись к существующим
			$existing_reservations[] = $new_reservation;

			// 5. Сохраняем обновленный массив обратно в ACF
			update_field('reserv_camp', $existing_reservations, 'user_' . $user_id);
		}

		// Если всё успешно, $result содержит ID созданного лида (например, ['result' => 12345])
		return new WP_REST_Response([
			'success' => true,
			'message' => 'Заявка отправлена!',
		], 200);
	}
}

function send_to_telegram($data, $status)
{
	$bot_token = BOT_TOCEN;

	$subscribers = [ADMIN_ID, SLAVYANA_ID];
	$url = "https://api.telegram.org/bot{$bot_token}/sendMessage";
	$message = format_message_for_telegram($data, $status);

	foreach ($subscribers as $chat_id) {
		wp_remote_post($url, [
			'body' => [
				'chat_id' => $chat_id,
				'text' => $message,
				'parse_mode' => 'HTML'
			],
			'timeout' => 5,
			'blocking' => true
		]);
	}
}

function format_message_for_telegram($data, $status)
{

	if ($status === 'deposited') {
		$message = "📩 <b>Новая заявка:</b>\n\n";
		foreach ($data as $key => $value) {
			$message .= "<b>{$key}:</b> " . esc_html($value) . "\n";
		}
	} else {
		$message = "⛔️ <b>Неизвестная ошибка.</b>\n";
		$message .= "🤷 Статус не существует \n";
	}

	return $message;
}

// 1. Функция генерации ссылки
function generate_secure_link($id)
{
	// Используем AES-256-CBC для простоты
	$key = SECRET_LINK_KEY;
	$iv_length = openssl_cipher_iv_length('aes-256-cbc');
	$iv = openssl_random_pseudo_bytes($iv_length);

	// Шифруем ID
	$encrypted = openssl_encrypt((string)$id, 'aes-256-cbc', $key, 0, $iv);

	// Кодируем в URL-safe Base64 (заменяем символы)
	$payload = base64_encode($iv . $encrypted);
	$url_safe_payload = rtrim(strtr($payload, '+/', '-_'), '=');

	return home_url('/catalog/?secure_id=' . $url_safe_payload);
}

// 2. Функция расшифровки
function decrypt_secure_link($url_safe_payload)
{
	// Восстанавливаем Base64
	$payload = strtr($url_safe_payload, '-_', '+/');
	$decoded = base64_decode($payload);

	if (!$decoded) return false;

	$key = SECRET_LINK_KEY;
	$iv_length = openssl_cipher_iv_length('aes-256-cbc');

	// Отделяем IV от зашифрованного текста
	$iv = substr($decoded, 0, $iv_length);
	$encrypted = substr($decoded, $iv_length);

	// Расшифровываем
	$decrypted = openssl_decrypt($encrypted, 'aes-256-cbc', $key, 0, $iv);

	return $decrypted !== false ? (int)$decrypted : false;
}

function generateLink(WP_REST_Request $request)
{
	$id = $request->get_param('id');

	if (!$id) {
		return new WP_REST_Response(['success' => false, 'message' => 'ID не передан'], 400);
	}

	$secure_link = generate_secure_link($id);

	return new WP_REST_Response([
		'success' => true,
		'link'    => $secure_link
	], 200);
}

function updateSertif(WP_REST_Request $request)
{
	$enum_value_id = $request->get_param('slug');
	$program_id    = lk_bx_id($request->get_param('program_id'));

	if (!$enum_value_id || !$program_id) {
		return new WP_REST_Response(['success' => false, 'message' => 'slug или program_id не передан'], 400);
	}

	$result = bitrix_api_call('crm.deal.update', [
		'id' => $program_id,
		'fields' => ['UF_CRM_1697212684038' => (int) $enum_value_id],
	]);
	if (empty($result['result'])) {
		return new WP_REST_Response(['success' => false, 'message' => 'Ошибка запроса к Bitrix24'], 500);
	}

	// Успех
	$isCertificate = ((string)$enum_value_id === '654');
	$sertif = $isCertificate ? '' : 'load';

	// Формируем второй шаг
	$secondClassName = 'second-step-payment last-step-payment';

	if ($isCertificate) {
		$secondTitle       = '2. Финальная оплата';
		$secondDescription = 'Сумма: 35 000 ₽';
	} else {
		$secondTitle       = '2. Вторая часть оплаты (с сертификатом)';
		$secondDescription = 'Сумма: 20 000 ₽';
	}

	// payDescr
	// secondDescription

	$secondStep = [
		'title'         => $secondTitle,
		'descr'         => $secondDescription,
		'payDescr'      => 'до 15.03.2026',
		'showPayButton' => true,
		'statusLabel'   => false,
		'className'     => $secondClassName,
		'sertif'        => '',
		'link'          => null,
		'politic'       => '#'
	];

	return new WP_REST_Response([
		'success'    => true,
		'message'    => 'ok',
		'sertif'     => $sertif,
		'secondStep' => $secondStep
	], 200);
}

function linkCheck(WP_REST_Request $request)
{
	$program_id = $request->get_param('program_id');
	$slug = $request->get_param('slug');

	if (!$program_id) {
		return new WP_REST_Response([
			'success' => false,
			'message' => 'program_id не передан',
		], 400);
	}

	$linkFieldCode = '';

	if ($slug == '464') {
		$linkFieldCode = 'UF_CRM_LK_LINK_WITHCERT';
	} else if ($slug == '654') {
		$linkFieldCode = 'UF_CRM_LK_LINK_NOCERT';
	} else {
		$linkFieldCode = '#';
	}

	$deal = bitrixGetDealData($program_id);
	if (!$deal) {
		return new WP_REST_Response(['success' => false, 'message' => 'Ошибка запроса к Bitrix24'], 502);
	}
	$linkValue = $deal[$linkFieldCode] ?? null;

	// Возвращаем только ссылку (или null, если ещё не готова)
	return new WP_REST_Response([
		'success' => true,
		'link'    => !empty($linkValue) ? $linkValue : null,
	], 200);
}

function linkTransferCheck(WP_REST_Request $request)
{
	$transfer_deal_id = $request->get_param('transfer_deal_id');

	if (!$transfer_deal_id) {
		return new WP_REST_Response([
			'success' => false,
			'message' => 'transfer_deal_id не передан',
		], 400);
	}

	$deal = bitrixGetDealData($transfer_deal_id);
	if (!$deal) {
		return new WP_REST_Response(['success' => false, 'message' => 'Ошибка запроса к Bitrix24'], 502);
	}
	$linkTransferPay = $deal['UF_CRM_TR_LINK'] ?? null;
	$rawPayDeadline = trim((string) ($deal['UF_CRM_TR_PAY_DEADLINE'] ?? ''));
	$timestamp      = $rawPayDeadline !== '' ? strtotime($rawPayDeadline) : false;

	$pay_deadline    = ($timestamp !== false) ? date('d.m.Y', $timestamp) : $rawPayDeadline;

	$link_to_oferta = get_field('transfer_link_to_dog', 'option') ?? '#';

	// Возвращаем только ссылку (или null, если ещё не готова)
	return new WP_REST_Response([
		'success' => true,
		'pay_link'    => !empty($linkTransferPay) ? $linkTransferPay : null,
		'pay_deadline' => $pay_deadline,
		'link_to_oferta' => $link_to_oferta
	], 200);
}

function loadingDocument(WP_REST_Request $request)
{
	$doc_id = $request->get_param('doc_id');
	$child_id = lk_bx_id($request->get_param('child_id'));

	if (!$doc_id || !$child_id) {
		return new WP_REST_Response(['success' => false, 'message' => 'doc_id или child_id не передан'], 400);
	}

	// Только четыре поля, которые выдаёт getDocumentData().
	if (!is_scalar($doc_id) || !in_array((string) $doc_id, ['1731436961250', '1747302183396', '1731436945824', 'DOC_OMS_BACK_FILE'], true)) {
		return new WP_REST_Response(['success' => false, 'message' => 'Неизвестный тип документа'], 400);
	}
	// 1. Проверяем, что файл действительно загружен
	$files = $request->get_file_params();
	if (empty($files['file'])) {
		return new WP_REST_Response(['success' => false, 'message' => 'Файл не был загружен'], 400);
	}

	$file = $files['file'];

	// Сохраняем прежний серверный лимит в 1 МБ.
	$max_size = 1024 * 1024;

	if (!empty($file['error']) && $file['error'] !== UPLOAD_ERR_OK) {
		return new WP_REST_Response([
			'success' => false,
			'message' => 'Ошибка загрузки файла (код ' . $file['error'] . ')'
		], 400);
	}

	if ($file['size'] > $max_size) {
		return new WP_REST_Response([
			'success' => false,
			'message' => 'Файл слишком большой. Максимальный размер — 1 МБ.'
		], 400);
	}

	if ($file['size'] === 0) {
		return new WP_REST_Response([
			'success' => false,
			'message' => 'Файл пустой.'
		], 400);
	}

	// MIME-тип из формы не является проверкой содержимого файла.
	$allowed_mimes = ['image/jpeg', 'image/png', 'application/pdf'];
	if (empty($file['tmp_name']) || !is_readable($file['tmp_name'])) {
		return new WP_REST_Response(['success' => false, 'message' => 'Не удалось прочитать файл'], 400);
	}
	$mime = function_exists('mime_content_type') ? mime_content_type($file['tmp_name']) : false;
	if (!in_array($mime, $allowed_mimes, true)) {
		return new WP_REST_Response(['success' => false, 'message' => 'Недопустимый формат файла'], 400);
	}

	// 4. Читаем файл и кодируем в Base64
	$file_content = file_get_contents($file['tmp_name']);
	if ($file_content === false || $file_content === '' || strlen($file_content) > $max_size) {
		return new WP_REST_Response(['success' => false, 'message' => 'Некорректный файл'], 400);
	}
	$file_base64 = base64_encode($file_content);

	// 4. Формируем имя поля в Битриксе (например, UF_CRM_1731436945824)
	$field_key = 'UF_CRM_' . $doc_id;

	// Для СНИЛС — одиночное файловое поле.
	$file_data = [
		'fileData' => [
			sanitize_file_name($file['name']),
			$file_base64,
		],
	];

	$field_value = (string) $doc_id === '1747302183396'
		? $file_data
		: [$file_data];

	$result = bitrix_api_call('crm.contact.update', [
		'id' => $child_id,
		'fields' => [
			$field_key => $field_value,
		],
	]);

	if (empty($result['result'])) {
		$error_msg = 'Ошибка API Битрикс24';
		return new WP_REST_Response([
			'success' => false,
			'message' => 'Не удалось загрузить файл в CRM.',
			'error_doc' => $error_msg
		], 200);
	}

	return new WP_REST_Response([
		'success'   => true,
		'message'   => 'Документ успешно загружен!',
		'error_doc' => null
	], 200);
}

function updateWishes(WP_REST_Request $request)
{
	$wishes_comment = $request->get_param('wishes_comment'); // pay или no

	if (!$wishes_comment) {
		return new WP_REST_Response(['success' => false, 'message' => 'wishes_comment не передан'], 400);
	}

	$program_id = lk_bx_id($request->get_param('program_id'));
	if (!$program_id) {
		return new WP_REST_Response(['success' => false, 'message' => 'program_id не передан'], 400);
	}
	$update = bitrix_api_call('crm.deal.update', [
		'id' => $program_id,
		'fields' => ['UF_CRM_1671635865471' => $wishes_comment],
	]);
	if (empty($update['result'])) {
		return new WP_REST_Response(['success' => false, 'message' => 'Ошибка запроса к Bitrix24'], 500);
	}

	return new WP_REST_Response([
		'success' 	=> true,
		'text'   => $wishes_comment,
		'status' => true // false – пожелание не отправляли, true – пожелание отправили
	], 200);
}
// // XXX
function handleTransferAction(WP_REST_Request $request)
{

	// action_type direction main_deal_id
	//  child_id parent_id bus_id
	$action           = trim((string)$request->get_param('action_type')); // 'no' | 'with_wish' | 'no_wish'
	$direction        = strtoupper(trim((string)$request->get_param('direction') ?: 'TO')); // 'TO' | 'FROM'
	$main_deal_id     = lk_bx_id($request->get_param('main_deal_id'));

	if (!in_array($direction, ['TO', 'FROM'], true) || !in_array($action, ['no', 'with_wish', 'no_wish'], true)) {
		return new WP_REST_Response(['success' => false, 'message' => 'Некорректный тип действия'], 400);
	}

	// ===== ВАРИАНТ 1: ТРАНСФЕР НЕ НУЖЕН =====
	if ($action === 'no') {
		if (!$main_deal_id) {
			return new WP_REST_Response(['success' => false, 'message' => 'Не переданы main_deal_id'], 400);
		}

		$status_field = ($direction === 'FROM') ? 'UF_CRM_TRANSFER_FROM_STATUS' : 'UF_CRM_TRANSFER_TO_STATUS';
		$enum_value_id = ($direction === 'FROM') ? 934 : 924;

		$res = bitrix_api_call('crm.deal.update', [
			'id'     => $main_deal_id,
			'fields' => [
				$status_field => $enum_value_id, // Трансфер не требуется 924 TO или 934 FROM
			],
		]);

		if (empty($res) || !empty($res['error'])) {
			return new WP_REST_Response([
				'success' => false,
				'message' => $res['error_description'] ?? 'Ошибка обновления сделки в Bitrix24',
			], 500);
		}

		return new WP_REST_Response([
			'success'   => true,
			'message'   => 'Трансфер не требуется',
			'action'    => $action,
			'direction' => $direction,
		], 200);
	}

	// ===== ВАРИАНТЫ 2 И 3: ТРАНСФЕР НУЖЕН (С ПОЖЕЛАНИЕМ ИЛИ БЕЗ) =====
	if (!$main_deal_id) {
		return new WP_REST_Response(['success' => false, 'message' => 'main_deal_id не передан'], 400);
	}

	$wish      = ($action === 'with_wish') ? trim((string)$request->get_param('wish')) : '';
	$child_id  = (int)$request->get_param('child_id');
	$parent_id = (int)$request->get_param('parent_id');
	$bus_id    = trim((string)$request->get_param('bus_id'));
	$bus_field = ($direction === 'FROM') ? 'UF_CRM_TR_BUS_FROM' : 'UF_CRM_TR_BUS_TO';

	// 1. Всегда создаём сделку сначала на стартовой стадии C14:NEW
	$cmd = [
		'add_deal' => lk_bx_cmd('crm.deal.add', [
			'fields' => [
				'CATEGORY_ID'         => 14,
				'UF_CRM_TR_MAIN_DEAL' => $main_deal_id,
				$bus_field            => $bus_id,
				'UF_CRM_TR_WISH'      => $wish,
				'STAGE_ID'            => 'C14:NEW',
			],
			'params' => ['REGISTER_SONET_EVENT' => 'Y'],
		]),
	];

	// 2. Привязываем контакты ребёнка и родителя к только что созданной сделке ($result[add_deal])
	if ($child_id > 0 && $parent_id > 0) {
		$cmd['set_contacts'] = lk_bx_cmd('crm.deal.contact.items.set', [
			'items' => [['CONTACT_ID' => $child_id], ['CONTACT_ID' => $parent_id]],
		]) . '&id=$result[add_deal]';
	}

	// 3. Если пожеланий нет — переводим в C14:PREPARATION ПОСЛЕ добавления контактов (чтобы сработали роботы)
	if ($action === 'no_wish') {
		$cmd['set_stage'] = lk_bx_cmd('crm.deal.update', [
			'fields' => ['STAGE_ID' => 'C14:PREPARATION'],
		]) . '&id=$result[add_deal]';
	}

	$batch = lk_bx_write_batch($cmd, $failed);
	$new_deal_id = lk_bx_id($batch['add_deal'] ?? null);
	if (!$new_deal_id) {
		return new WP_REST_Response([
			'success' => false,
			'message' => 'Не удалось подтвердить создание трансфера. Проверьте карточку программы.',
			'error'   => $failed ?? 'batch',
		], 500);
	}

	return new WP_REST_Response([
		'success'          => true,
		'message'          => ($action === 'with_wish') ? 'Трансфер создан с пожеланиями' : 'Трансфер создан без пожеланий',
		'transfer_deal_id' => $new_deal_id,
		'direction'        => $direction,
		'action'           => $action,
	], 200);
}

/** Сначала только читаем. В одном пакете нельзя условно выбрать add или update. */
function sendInfoDocument(WP_REST_Request $request)
{
	$data = $request->get_json_params() ?? [];
	$parent_id = lk_bx_id($data['parent_id'] ?? null);
	$program_id = lk_bx_id($data['program_id'] ?? null);
	$requested_id = lk_bx_id($data['requisite_id'] ?? null);
	$phone_id = lk_bx_id($data['phone_id'] ?? null);
	$fail = static function (string $message, int $step, int $status = 500) {
		return new WP_REST_Response([
			'success' => false,
			'message' => $message,
			'step'    => $step,
			'error'   => $message,
		], $status);
	};
	if (!get_current_user_id()) {
		return $fail('Требуется авторизация.', 0, 401);
	}
	if (!$parent_id || !$program_id) {
		return $fail('Не передан ID родителя или сделки.', 0, 400);
	}
	$user_contact = lk_bx_current_contact_id();
	if (!$user_contact) {
		return $fail('Нет доступа к этой программе.', 0, 403);
	}

	// Не затираем данные в CRM, если с клиента пришли только идентификаторы.
	$address = [
		'CITY'      => sanitize_text_field($data['address_city'] ?? ''),
		'ADDRESS_1' => sanitize_text_field($data['address_st'] ?? ''),
		'ADDRESS_2' => sanitize_text_field($data['address_home'] ?? ''),
	];
	if (implode('', $address) === '') {
		return $fail('Укажите адрес регистрации.', 3, 400);
	}
	$date = sanitize_text_field($data['passport_issue_date'] ?? '');
	if ($date !== '') {
		$date = lk_bx_date($date, 'Y-m-d');
		if ($date === '') {
			return $fail('Укажите корректную дату выдачи паспорта.', 2, 400);
		}
	}

	// Пакет 1: получаем ребёнка по основному контакту сделки. У адреса ANCHOR_ID —
	// ID контакта, ENTITY_ID — ID реквизита. Поэтому адреса читаются сразу, без
	// подстановки потенциально отсутствующего $result[req][0][ID] в фильтр.
	$read = lk_bx_read([
		'deal' => ['crm.deal.get', ['id' => $program_id]],
		'child' => 'crm.contact.get?id=$result[deal][CONTACT_ID]',
		'req' => ['crm.requisite.list', [
			'filter' => ['ENTITY_TYPE_ID' => 3, 'ENTITY_ID' => $parent_id, 'PRESET_ID' => 5],
			'select' => ['ID', 'ENTITY_TYPE_ID', 'ENTITY_ID', 'PRESET_ID'],
			'order'  => ['ID' => 'ASC'],
		]],
		'addr' => ['crm.address.list', [
			'filter' => ['TYPE_ID' => 4, 'ENTITY_TYPE_ID' => 8, 'ANCHOR_TYPE_ID' => 3, 'ANCHOR_ID' => $parent_id],
			'select' => ['TYPE_ID', 'ENTITY_TYPE_ID', 'ENTITY_ID', 'ANCHOR_TYPE_ID', 'ANCHOR_ID'],
		]],
	]);
	if ($read['deal'] === null || $read['child'] === null) {
		return $fail('Не удалось проверить данные программы. Изменения не отправлены.', 0, 502);
	}
	if (
		!lk_bx_family_matches($read['deal'], $read['child'], $program_id, $user_contact)
		|| !in_array($parent_id, lk_bx_parent_ids($read['child']), true)
	) {
		return $fail('Нет доступа к этой программе или контакту.', 0, 403);
	}
	if ($read['req'] === null || $read['addr'] === null) {
		return $fail('Не удалось проверить реквизиты и адрес. Изменения не отправлены.', $read['req'] === null ? 2 : 3, 502);
	}

	$requisites = [];
	foreach ($read['req'] as $row) {
		$id = lk_bx_id($row['ID'] ?? null);
		if (
			!$id || lk_bx_id($row['ENTITY_ID'] ?? null) !== $parent_id
			|| (int) ($row['ENTITY_TYPE_ID'] ?? 0) !== 3 || (int) ($row['PRESET_ID'] ?? 0) !== 5
		) {
			return $fail('Некорректный ответ при проверке реквизитов.', 2, 502);
		}
		$requisites[$id] = true;
	}
	if ($requested_id && !isset($requisites[$requested_id])) {
		return $fail('Реквизит изменился или недоступен. Обновите карточку программы.', 2, 409);
	}
	// Не удаляем остальные записи: совпадение шаблона не доказывает дубликат.
	$requisite_id = $requested_id ?: (int) array_key_first($requisites);
	$has_address = false;
	foreach ($read['addr'] as $row) {
		$id = lk_bx_id($row['ENTITY_ID'] ?? null);
		if (
			!$id || (int) ($row['TYPE_ID'] ?? 0) !== 4 || (int) ($row['ENTITY_TYPE_ID'] ?? 0) !== 8
			|| (int) ($row['ANCHOR_TYPE_ID'] ?? 0) !== 3 || lk_bx_id($row['ANCHOR_ID'] ?? null) !== $parent_id
		) {
			return $fail('Не удалось проверить принадлежность адреса.', 3, 502);
		}
		if ($id === $requisite_id) {
			$has_address = true;
		}
	}

	// Пакет 2: телефон (если есть) → реквизит → адрес → обновление сделки для роботов.
	$cmd = [];
	$phone = sanitize_text_field($data['phone'] ?? '');
	if ($phone !== '') {
		$number = [
			'VALUE'      => $phone,
			'VALUE_TYPE' => sanitize_text_field($data['phone_type'] ?? '') ?: 'WORK',
		];
		if ($phone_id) {
			$number['ID'] = $phone_id;
		}
		$cmd['phone'] = lk_bx_cmd('crm.contact.update', ['id' => $parent_id, 'fields' => ['PHONE' => [$number]]]);
	}

	$username = sanitize_text_field($data['parent_fio'] ?? '');
	$fields = [
		'ADDRESS_ONLY'           => 'N',
		'PRESET_ID'              => 5,
		'RQ_IDENT_DOC'           => 'Паспорт',
		'RQ_IDENT_DOC_SER'       => sanitize_text_field($data['passport_series'] ?? ''),
		'RQ_IDENT_DOC_NUM'       => sanitize_text_field($data['passport_number'] ?? ''),
		'RQ_IDENT_DOC_ISSUED_BY' => sanitize_text_field($data['passport_issued_by'] ?? ''),
		'RQ_IDENT_DOC_DATE'      => $date,
	];
	if ($username !== '') {
		$parts = preg_split('/\s+/u', $username, 3);
		$fields['NAME'] = $username;
		$fields['RQ_LAST_NAME'] = $parts[0] ?? '';
		$fields['RQ_FIRST_NAME'] = $parts[1] ?? '';
		$fields['RQ_SECOND_NAME'] = $parts[2] ?? '';
	}
	if ($requisite_id) {
		// Не передаём отсутствующие поля формы как пустые строки при обновлении.
		foreach (['RQ_IDENT_DOC_SER', 'RQ_IDENT_DOC_NUM', 'RQ_IDENT_DOC_ISSUED_BY', 'RQ_IDENT_DOC_DATE'] as $field) {
			if ($fields[$field] === '') {
				unset($fields[$field]);
			}
		}
		$cmd['requisite'] = lk_bx_cmd('crm.requisite.update', ['id' => $requisite_id, 'fields' => $fields]);
	} else {
		$fields += ['ENTITY_TYPE_ID' => 3, 'ENTITY_ID' => $parent_id, 'NAME' => 'Физ. лицо'];
		$cmd['requisite'] = lk_bx_cmd('crm.requisite.add', ['fields' => $fields]);
	}
	if ($has_address) {
		foreach (['address_city' => 'CITY', 'address_st' => 'ADDRESS_1', 'address_home' => 'ADDRESS_2'] as $param => $field) {
			if (!isset($data[$param])) {
				unset($address[$field]);
			}
		}
	}
	$address += ['TYPE_ID' => 4, 'ENTITY_TYPE_ID' => 8];
	if ($requisite_id) {
		$address['ENTITY_ID'] = $requisite_id;
	}
	$cmd['address'] = lk_bx_cmd($has_address ? 'crm.address.update' : 'crm.address.add', ['fields' => $address]);
	if (!$requisite_id) {
		// Ссылка — только на ID из crm.requisite.add (update возвращает true).
		$cmd['address'] .= '&fields%5BENTITY_ID%5D=$result[requisite]';
	}
	$cmd['deal'] = lk_bx_cmd('crm.deal.update', [
		'id' => $program_id,
		'fields' => ['UF_CRM_LK_COMP_CONTACT' => $parent_id],
	]);

	$written = lk_bx_write_batch($cmd, $failed);
	if ($written === null) {
		$steps = ['phone' => 1, 'requisite' => 2, 'address' => 3, 'deal' => 4];
		return $fail('Не удалось подтвердить сохранение всех данных. Проверьте карточку перед повторной отправкой.', $steps[$failed] ?? 0, 502);
	}
	if (!$requisite_id && !lk_bx_id($written['requisite'])) {
		return $fail('Не получен номер созданного реквизита. Проверьте карточку.', 2, 502);
	}

	$document = [
		'title'       => 'Договор для компенсации · ' . formatShortName($username),
		'description' => 'Договор подписан и готов для скачивания.',
		'link'        => null,
	];

	return new WP_REST_Response([
		'success'    => true,
		'message'    => 'Данные успешно сохранены в Битрикс24',
		'document'   => $document,
		'program_id' => $program_id,
	], 200);
}

function formatShortName(string $fullName): string
{
	// Убираем лишние пробелы по краям и разбиваем по одному или нескольким пробелам
	$parts = preg_split('/\s+/u', trim($fullName), -1, PREG_SPLIT_NO_EMPTY);

	if (empty($parts)) {
		return '';
	}

	// Фамилия (с заглавной буквы на всякий случай)
	$result = mb_strtoupper(mb_substr($parts[0], 0, 1, 'UTF-8'), 'UTF-8')
		. mb_substr($parts[0], 1, null, 'UTF-8');

	// Имя -> " С."
	if (!empty($parts[1])) {
		$result .= ' ' . mb_strtoupper(mb_substr($parts[1], 0, 1, 'UTF-8'), 'UTF-8') . '.';
	}

	// Отчество -> " П."
	if (!empty($parts[2])) {
		$result .= ' ' . mb_strtoupper(mb_substr($parts[2], 0, 1, 'UTF-8'), 'UTF-8') . '.';
	}

	return $result;
}

function get_bitrix_deal_file_info(int $deal_id, string $field_name = 'ufCrmCompContractFile'): ?array
{
	// UF_CRM_COMP_CONTRACT_FILE 
	$result = bitrix_api_call('crm.item.get', [
		'entityTypeId' => 2, // 2 — это сущность "Сделка"
		'id'           => $deal_id,
		'select'       => ['id', $field_name],
	]);

	$file_data = $result['result']['item'][$field_name] ?? null;

	if (empty($file_data)) {
		return null;
	}

	// Если поле множественное, берем первый элемент
	if (isset($file_data[0])) {
		$file_data = $file_data[0];
	}

	if (empty($file_data['urlMachine'])) {
		return null;
	}

	return [
		'id'           => $file_data['id'] ?? 0,
		'download_url' => $file_data['urlMachine'],
	];
}

function linkDocumentCheck(WP_REST_Request $request)
{
	$user_id = get_current_user_id();
	if (!$user_id) {
		return new WP_REST_Response(['success' => false, 'message' => 'Пользователь не авторизован'], 401);
	}

	$data    = $request->get_json_params();
	$deal_id = intval($data['program_id'] ?? 0);
	$username = $data['parent_fio'] ?? 'ФИО не записали';

	if (!$deal_id) {
		return new WP_REST_Response(['success' => false, 'message' => 'Не передан ID программы (сделки)'], 400);
	}

	// 1. Получаем готовую ссылку urlMachine из сделки
	$file_info = get_bitrix_deal_file_info($deal_id, 'ufCrmCompContractFile');

	if (!$file_info) {
		return new WP_REST_Response([
			'success' => false,
			'message' => 'Договор еще не сформирован в CRM',
		], 200);
	}

	// 2. Скачиваем файл по urlMachine на сервер WordPress
	$response = wp_safe_remote_get($file_info['download_url'], ['timeout' => 30]);

	if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) {
		return new WP_REST_Response(['success' => false, 'message' => 'Ошибка при скачивании файла из CRM'], 500);
	}

	$file_content = wp_remote_retrieve_body($response);

	// 3. Достаем оригинальное имя файла из HTTP-заголовка Content-Disposition
	$raw_file_name = 'Договор_' . $deal_id . '.pdf';
	$content_disposition = wp_remote_retrieve_header($response, 'content-disposition');
	if ($content_disposition) {
		if (preg_match('/filename\*=UTF-8\'\'([^;]+)/i', $content_disposition, $matches)) {
			$raw_file_name = rawurldecode($matches[1]);
		} elseif (preg_match('/filename="([^"]+)"/i', $content_disposition, $matches)) {
			$raw_file_name = $matches[1];
		}
	}

	$safe_file_name = sanitize_file_name($raw_file_name);

	// 4. Загружаем файл в папку uploads WordPress
	$upload = wp_upload_bits($safe_file_name, null, $file_content);
	if (!empty($upload['error'])) {
		return new WP_REST_Response(['success' => false, 'message' => 'Ошибка сохранения файла: ' . $upload['error']], 500);
	}

	// 5. Регистрируем файл в Медиабиблиотеке WordPress (для ACF-поля типа "Файл")
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';

	$wp_filetype = wp_check_filetype($upload['file'], null);
	$attachment = [
		'post_mime_type' => $wp_filetype['type'] ?: 'application/pdf',
		'post_title'     => pathinfo($raw_file_name, PATHINFO_FILENAME),
		'post_content'   => '',
		'post_status'    => 'inherit',
	];

	$attach_id = wp_insert_attachment($attachment, $upload['file']);
	if (is_wp_error($attach_id) || !$attach_id) {
		return new WP_REST_Response(['success' => false, 'message' => 'Не удалось зарегистрировать файл в медиабиблиотеке'], 500);
	}

	$attach_data = wp_generate_attachment_metadata($attach_id, $upload['file']);
	wp_update_attachment_metadata($attach_id, $attach_data);

	// 6. Записываем данные в ACF-повторитель contracts_list профиля пользователя
	$acf_user_key   = 'user_' . $user_id;
	$contract_title = 'Договор для компенсации · ' . formatShortName($username);

	// Получаем текущее значение повторителя
	$contracts_list = get_field('contracts_list', $acf_user_key);
	if (!is_array($contracts_list)) {
		$contracts_list = [];
	}

	// Ищем существующую запись по ID сделки
	$found_index = null;
	foreach ($contracts_list as $index => $row) {
		if ((int)($row['contract_id_deal'] ?? 0) === $deal_id) {
			$found_index = $index;
			break;
		}
	}

	// Запоминаем старый attachment, чтобы удалить его ПОСЛЕ сохранения
	$old_attach_id = 0;
	if ($found_index !== null) {
		$old_attach_id = (int)($contracts_list[$found_index]['contract_link'] ?? 0);
	}

	if ($found_index !== null) {
		// Запись уже есть — мутируем её поля, НЕ пересоздавая строку
		$contracts_list[$found_index]['contract_title']   = $contract_title;
		$contracts_list[$found_index]['contract_link']    = (int)$attach_id;
		$contracts_list[$found_index]['contract_id_deal'] = $deal_id;
	} else {
		// Записи нет — добавляем новую
		$contracts_list[] = [
			'contract_title'   => $contract_title,
			'contract_link'    => (int)$attach_id,
			'contract_id_deal' => $deal_id,
		];
	}

	// Сохраняем весь повторитель
	update_field('contracts_list', $contracts_list, $acf_user_key);

	// Удаляем старый attachment ТОЛЬКО после успешного сохранения
	if ($old_attach_id && $old_attach_id !== (int)$attach_id) {
		wp_delete_attachment($old_attach_id, true);
	}

	$document = [
		'title' => $contract_title,
		'description' => 'Договор подписан и готов для скачивания.',
		'link' => $upload['url']
	];

	return new WP_REST_Response([
		'success'        => true,
		'message'        => 'Договор успешно загружен в профиль!',
		'document' 		  => $document,
	], 200);
}

// 1. Отправил запрос на создание документа
function createDocument(WP_REST_Request $request)
{

	$user_id = get_current_user_id();
	if (!$user_id) {
		return new WP_REST_Response(['success' => false, 'message' => 'Пользователь не авторизован'], 401);
	}

	$data     = $request->get_json_params();
	$formData = $data['formData'] ?? [];
	$deal_id  = intval($formData['deal_id'] ?? 0);
	$type     = intval($formData['type'] ?? 0);
	$place    = intval($formData['place'] ?? 0);
	$parent2_id    = intval($formData['parent2_id'] ?? 0); // ID контакта родителя
	$parent2_phone = trim((string)($formData['parent2_phone'] ?? ''));
	$parent2_email = trim((string)($formData['parent2_email'] ?? ''));
	$need_update_p2_phone = filter_var($formData['parent2_update_phone'] ?? false, FILTER_VALIDATE_BOOLEAN);
	$need_update_p2_email = filter_var($formData['parent2_update_mail'] ?? false, FILTER_VALIDATE_BOOLEAN);

	if (!$deal_id) {
		return new WP_REST_Response([
			'success' => false,
			'message' => 'Не передан deal_id',
		], 400);
	}
	$templateId   = 158;


	// 1. Готовим данные для шаблона и полей сделки
	$contractData = prepareContractData($formData, $deal_id);

	if ($type === 816 && $place === 914) {
		$healthFieldsMap = [
			'chronic_diseases'               => 'Хронические заболевания',
			'past_surgeries_injuries'        => 'Перенесенные операции и травмы',
			'infectious_diseases'            => 'Перенесенные инфекционные заболевания',
			'prohibited_medications'         => 'Недопустимые лекарства',
			'special_medications'            => 'Принимаемые спец. препараты',
			'allergies'                      => 'Аллергия',
			'physical_activity_restrictions' => 'Освобождение от физических нагрузок',
			'special_needs_features'         => 'Особые физические/психологические особенности',
			'motion_sickness'                => 'Укачивание в транспорте',
		];

		$healthLines = [];
		foreach ($healthFieldsMap as $key => $label) {
			$val = trim((string)($formData[$key] ?? ''));
			$val = $val !== '' ? $val : 'не указано';
			$healthLines[] = "{$label}: {$val}";
		}

		$HEALTH = implode("\n", $healthLines);
	} else {
		$HEALTH = trim((string)($formData['health_features'] ?? ''));
	}

	$BEHAVIOR = trim((string)($formData['behavior_features'] ?? ''));
	$FOOD     = trim((string)($formData['nutrition_features'] ?? ''));

	$cmd = [];

	// 1. Обновляем контакт второго родителя только по тем полям, где стоит флаг true
	if ($parent2_id > 0 && ($need_update_p2_phone || $need_update_p2_email)) {
		$contactFields = [];

		if ($need_update_p2_phone && $parent2_phone !== '') {
			$contactFields['PHONE'] = [
				[
					'VALUE'      => $parent2_phone,
					'VALUE_TYPE' => 'MOBILE',
				],
			];
		}

		if ($need_update_p2_email && $parent2_email !== '') {
			$contactFields['EMAIL'] = [
				[
					'VALUE'      => $parent2_email,
					'VALUE_TYPE' => 'HOME',
				],
			];
		}

		if (!empty($contactFields)) {
			$cmd['update_contact'] = lk_bx_cmd('crm.contact.update', [
				'id'     => $parent2_id,
				'fields' => $contactFields,
			]);
		}
	}

	// 2. Обновляем сделку
	$cmd['update_deal'] = lk_bx_cmd('crm.deal.update', [
		'id'     => $deal_id,
		'fields' => [
			'UF_CRM_LK_BEHAVIOR' => $BEHAVIOR,
			'UF_CRM_LK_HEALTH'   => $HEALTH,
			'UF_CRM_LK_FOOD'     => $FOOD,
			'UF_CRM_DOCS_STATUS'	=> 896
		],
	]);

	// 3. Генерируем договор
	$cmd['create_doc'] = lk_bx_cmd('crm.documentgenerator.document.add', [
		'templateId'    => $templateId,
		'entityTypeId'  => 2,
		'entityId'      => $deal_id,
		'values'        => $contractData,
		'stampsEnabled' => 1,
	]);

	$written = lk_bx_write_batch($cmd, $failed);
	$created = $written['create_doc'] ?? [];
	$doc = $created['document'] ?? $created;
	$document_id = lk_bx_id($doc['id'] ?? $doc['ID'] ?? null);
	if (!$document_id) {
		return new WP_REST_Response([
			'success' => false,
			'message' => 'Не удалось подтвердить формирование договора в CRM. Проверьте карточку программы.',
			'error' => $failed ?? 'create_doc',
		], 500);
	}
	return new WP_REST_Response([
		'success'     => true,
		'message'     => 'Договор успешно создан!',
		'document_id' => $document_id,
		'deal_id'     => $deal_id,
	], 200);
}


// 2. Через 30 сек повторный запрос за PDF 
function linkPdfDocumentCheck(WP_REST_Request $request)
{

	$data     = $request->get_json_params();
	$doc_id  = intval($data['doc_id'] ?? 0);
	$deal_id  = intval($data['deal_id'] ?? 0);

	$pdfUrl = '';
	// ЗАПРОС В БИТРИКС ЗА PDF ДОКУМЕНТОМ
	if ($doc_id > 0) {
		$docInfo = bitrix_api_call('crm.documentgenerator.document.get', ['id' => $doc_id]);
		$doc     = $docInfo['result']['document'] ?? [];

		$pdfUrl  = $doc['pdfUrlMachine'] ?? '';
	}

	if (!$pdfUrl) {
		return new WP_REST_Response([
			'success' => false,
			'message' => 'Договор еще не сформирован в CRM',
		], 200);
	}

	// 2. Скачиваем файл по urlMachine на сервер WordPress
	$response = wp_safe_remote_get($pdfUrl, ['timeout' => 30]);

	if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) {
		return new WP_REST_Response(['success' => false, 'message' => 'Ошибка при скачивании файла из CRM'], 500);
	}

	$file_content = wp_remote_retrieve_body($response);

	// 3. Достаем оригинальное имя файла из HTTP-заголовка Content-Disposition
	$raw_file_name = 'Анкеты_и_Согласия_' . $deal_id . '.pdf';
	$content_disposition = wp_remote_retrieve_header($response, 'content-disposition');
	if ($content_disposition) {
		if (preg_match('/filename\*=UTF-8\'\'([^;]+)/i', $content_disposition, $matches)) {
			$raw_file_name = rawurldecode($matches[1]);
		} elseif (preg_match('/filename="([^"]+)"/i', $content_disposition, $matches)) {
			$raw_file_name = $matches[1];
		}
	}

	$safe_file_name = sanitize_file_name($raw_file_name);

	// 4. Загружаем файл в папку uploads WordPress
	$upload = wp_upload_bits($safe_file_name, null, $file_content);
	if (!empty($upload['error'])) {
		return new WP_REST_Response(['success' => false, 'message' => 'Ошибка сохранения файла: ' . $upload['error']], 500);
	}

	// 5. Регистрируем файл в Медиабиблиотеке WordPress (для ACF-поля типа "Файл")
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';

	$wp_filetype = wp_check_filetype($upload['file'], null);
	$attachment = [
		'post_mime_type' => $wp_filetype['type'] ?: 'application/pdf',
		'post_title'     => pathinfo($raw_file_name, PATHINFO_FILENAME),
		'post_content'   => '',
		'post_status'    => 'inherit',
	];

	$attach_id = wp_insert_attachment($attachment, $upload['file']);
	if (is_wp_error($attach_id) || !$attach_id) {
		return new WP_REST_Response(['success' => false, 'message' => 'Не удалось зарегистрировать файл в медиабиблиотеке'], 500);
	}

	$attach_data = wp_generate_attachment_metadata($attach_id, $upload['file']);
	wp_update_attachment_metadata($attach_id, $attach_data);

	// 6. Записываем данные в ACF-повторитель consents_list профиля пользователя
	$user_id = get_current_user_id();
	$acf_user_key   = 'user_' . $user_id;

	// Получаем текущее значение повторителя
	$consents_list = get_field('consents_list', $acf_user_key);
	if (!is_array($consents_list)) {
		$consents_list = [];
	}

	// Ищем существующую запись по ID сделки
	$found_index = null;
	foreach ($consents_list as $index => $row) {
		if ((int)($row['contract_id_deal'] ?? 0) === $deal_id) {
			$found_index = $index;
			break;
		}
	}

	// Запоминаем старый attachment, чтобы удалить его ПОСЛЕ сохранения
	$old_attach_id = 0;
	if ($found_index !== null) {
		$old_attach_id = (int)($consents_list[$found_index]['contract_link'] ?? 0);
	}

	if ($found_index !== null) {
		// Запись уже есть — мутируем её поля, НЕ пересоздавая строку
		$consents_list[$found_index]['contract_link']    = (int)$attach_id;
		$consents_list[$found_index]['contract_doc_id'] = $doc_id;
		$consents_list[$found_index]['contract_id_deal'] = $deal_id;
		$consents_list[$found_index]['contract_signed'] = null;
	} else {
		// Записи нет — добавляем новую
		$consents_list[] = [
			'contract_link'    => (int)$attach_id,
			'contract_doc_id' => $doc_id,
			'contract_id_deal' => $deal_id,
			'contract_signed' => null,
		];
	}

	// Сохраняем весь повторитель
	update_field('consents_list', $consents_list, $acf_user_key);

	// Удаляем старый attachment ТОЛЬКО после успешного сохранения
	if ($old_attach_id && $old_attach_id !== (int)$attach_id) {
		wp_delete_attachment($old_attach_id, true);
	}

	return new WP_REST_Response([
		'success'	=> true,
		'message'	=> 'Договор успешно создан!',
		'link'		=> $upload['url']
	], 200);
}

function prepareContractData(array $f, int $deal_id): array
{
	// Если адрес ребёнка совпадает с адресом родителя — берём родительский
	$child_city = $f['child_address_city'] ?? '';
	$child_st   = $f['child_address_st']   ?? '';
	$child_home = $f['child_address_home'] ?? '';

	$child_address = empty($f['same_address']) ? trim("{$child_city}, {$child_st}, {$child_home}", ', ') : '________________________________________________________________________';

	// Второй родитель — только если чекбокс не отмечен
	$has_second_parent = empty($f['no_second_parent']);

	return [
		'contract_number'   => 'Д-' . date('Y') . '/' . $deal_id,
		'contract_date'     => date('d.m.Y'),
		'contract_city'     => 'Пермь',

		// Ребёнок
		'child_fio'             => $f['child_fio'] ?? '',
		'child_birthdate'       => formatDate($f['child_birthdate'] ?? ''),
		'child_address'         => $child_address,
		'birth_cert_series'     => $f['birth_cert_series'] ?? '',
		'birth_cert_number'     => $f['birth_cert_number'] ?? '',
		'birth_cert_issued_by'  => $f['birth_cert_issued_by'] ?? '',
		'birth_cert_issue_date' => $f['birth_cert_issue_date'] ?? '',

		// Родитель
		'parent_fio'               => $f['parent_fio'] ?? '',
		'parent_birthdate'         => formatDate($f['birthdate'] ?? ''),
		'passport_series'          => $f['passport_series'] ?? '',
		'passport_number'          => $f['passport_number'] ?? '',
		'passport_issued_by'       => $f['passport_issued_by'] ?? '',
		'passport_issue_date'      => formatDate($f['passport_issue_date'] ?? ''),
		'passport_department_code' => $f['passport_department_code'] ?? '',
		'parent_address'           => trim(implode(', ', [$f['address_city'] ?? '', $f['address_st'] ?? '', $f['address_home'] ?? '']), ', '),
		'parent_relationship'      => $f['parent_relationship'] ?? '',
		'email'             			=> $f['email'] ?? '',
		'phone'             			=> $f['phone'] ?? '',

		// Второй родитель
		'parent2_fio'   => $has_second_parent ? ($f['parent2_fio'] ?? '') : '-',
		'parent2_email' => $has_second_parent ? ($f['parent2_email'] ?? '') : '-',
		'parent2_phone' => $has_second_parent ? ($f['parent2_phone'] ?? '') : '-',

		// Анкета
		'experience'                     => $f['experience'] ?? '',
		'nutrition_features'             => $f['nutrition_features'] ?? '',
		'health_features'                => $f['health_features'] ?? '',
		'behavior_features'              => $f['behavior_features'] ?? '',
		'additional_contact'             => $f['additional_contact'] ?? '',
		'chronic_diseases'               => $f['chronic_diseases'] ?? '',
		'past_surgeries_injuries'        => $f['past_surgeries_injuries'] ?? '',
		'infectious_diseases'            => $f['infectious_diseases'] ?? '',
		'prohibited_medications'         => $f['prohibited_medications'] ?? '',
		'special_medications'            => $f['special_medications'] ?? '',
		'allergies'                      => $f['allergies'] ?? '',
		'physical_activity_restrictions' => $f['physical_activity_restrictions'] ?? '',
		'special_needs_features'         => $f['special_needs_features'] ?? '',
		'motion_sickness'                => $f['motion_sickness'] ?? '',
	];
}

function formatDate(string $date): string
{
	if (!$date) return '';
	$ts = strtotime($date);
	return $ts ? date('d.m.Y', $ts) : $date;
}

function getStatusPayFirstPage(string $STAGE_ID): array
{
	$stages = [
		'EXECUTING'     => ['load',  	'Место не забронировано'],
		'UC_VFEJW7'     => ['load',  	'Место не забронировано'],
		'FINAL_INVOICE' => ['ok',    	'Внесена предоплата'],
		'UC_2P517O'     => ['ok',  	'Внесена предоплата'],
		'UC_XAJJ9L'     => ['error', 	'Постоплата просрочена'],
		'UC_LKCERT'     => ['ok',    'Внесена постоплата'],
		'UC_LKCERTPAY'  => ['load',  'Ожидает оплаты третьей части'],
		'WON'           => ['ok',    'Место оплачено'],
	];

	// Если стадия не найдена в списке — возвращаем дефолтные пустые значения
	if (!isset($stages[$STAGE_ID])) {
		return ['', '-', ''];
	}

	[$status, $text] = $stages[$STAGE_ID];

	return [$status, $text];
}

function resolve_local_upload_path(string $fileUrl): ?string
{
	$uploadDir = wp_get_upload_dir();
	$baseUrl   = set_url_scheme($uploadDir['baseurl']);
	$normUrl   = set_url_scheme(strtok($fileUrl, '#?'));

	if (strpos($normUrl, $baseUrl) !== 0) {
		return null;
	}

	$relativePath = substr($normUrl, strlen($baseUrl));
	$fullPath     = wp_normalize_path($uploadDir['basedir'] . $relativePath);

	// Защита от выхода за пределы папки uploads (Directory Traversal)
	$realBase = realpath($uploadDir['basedir']);
	$realFile = realpath($fullPath);

	if (!$realBase || !$realFile || strpos($realFile, $realBase) !== 0 || !is_file($realFile)) {
		return null;
	}

	return $realFile;
}
// ZZZ
function sendSignCode(WP_REST_Request $request)
{
	$data       = $request->get_json_params();
	$deal_id = (int)($data['deal_id'] ?? 0);
	$pdf_url    = esc_url_raw(trim((string)($data['pdf_url'] ?? '')));

	if ($deal_id <= 0 || empty($pdf_url)) {
		return new WP_REST_Response([
			'success' => false,
			'message' => 'Не передан ID сделки или ссылка на документ',
		], 400);
	}

	// Проверяем, что PDF физически существует в uploads и считаем его SHA-256 слепок
	$local_pdf_path = resolve_local_upload_path($pdf_url);
	if (!$local_pdf_path) {
		return new WP_REST_Response([
			'success' => false,
			'message' => 'Файл договора не найден на сервере',
		], 404);
	}

	$pdf_hash = hash_file('sha256', $local_pdf_path);
	if (!$pdf_hash) {
		return new WP_REST_Response([
			'success' => false,
			'message' => 'Не удалось проверить целостность файла договора',
		], 500);
	}

	$user_id       = get_current_user_id();
	$transient_key = "contract_sign_{$user_id}_{$deal_id}";
	$existing      = get_transient($transient_key);

	// Защита от частой повторной отправки (не чаще раза в 55 секунд)
	if (is_array($existing) && !empty($existing['sent_at'])) {
		$elapsed = time() - (int)$existing['sent_at'];
		if ($elapsed < 55) {
			$wait = 55 - $elapsed;
			return new WP_REST_Response([
				'success' => false,
				'message' => "Повторная отправка будет доступна через {$wait} сек.",
			], 429);
		}
	}

	// Всегда запрашиваем актуальные данные контакта из Битрикс24
	$bitrix_user_id    = trim((string)get_user_meta($user_id, 'bitrix_user_id', true));
	$bitrix_user_phone = '';
	$bitrix_user_fio   = '';

	if ($bitrix_user_id !== '') {
		$contact_res  = bitrix_api_call('crm.contact.get', [
			'id' => (int)$bitrix_user_id,
		]);
		$contact_data = $contact_res['result'] ?? [];

		if (!empty($contact_data)) {
			$bitrix_user_phone = trim((string)($contact_data['PHONE'][0]['VALUE'] ?? ''));

			$fio_parts = array_filter([
				trim((string)($contact_data['LAST_NAME'] ?? '')),
				trim((string)($contact_data['NAME'] ?? '')),
				trim((string)($contact_data['SECOND_NAME'] ?? '')),
			]);
			$bitrix_user_fio = implode(' ', $fio_parts);
		}
	}

	$clean_phone = preg_replace('/[^\d+]/', '', $bitrix_user_phone);

	// Финальная проверка номера перед отправкой СМС
	if (strlen(preg_replace('/\D/', '', $clean_phone)) < 10) {
		return new WP_REST_Response([
			'success' => false,
			'message' => 'В вашем профиле не найден корректный номер телефона для отправки СМС. Обратитесь в офис по телефону: <a href="tel:+78127010919">+7 812 701 09 19</a>',
		], 400);
	}

	// Генерируем 4-значный код (для теста на локалке можно временно зафиксировать '1111')
	$code = (string)random_int(1000, 9999);

	// Сохраняем данные сессии подписания на 10 минут (600 сек)
	$site_label = parse_url(home_url(), PHP_URL_HOST) ?: 'ЛК';
	$sms_text   = "Код подтверждения для подписания договора ({$site_label}): {$code}";
	$sms_result = send_custom_sms($clean_phone, $sms_text);
	$doc_title = 'Договор № 1047 от 05.12.2026';

	if (empty($sms_result['success'])) {
		return new WP_REST_Response([
			'success' => false,
			'message' => $sms_result['message'] ?? 'Ошибка отправки SMS',
		], 500);
	}

	// Сохраняем в транзиент $sign_session вместе с sms_id и code_sent_at для «Листа подписания»
	$sign_session = [
		'code_hash'    => wp_hash_password($code),
		'phone'        => $clean_phone,
		'client_fio'   => $bitrix_user_fio,
		'pdf_path'     => $local_pdf_path,
		'pdf_hash'     => $pdf_hash,
		'sent_at'      => time(),
		'doc_title'    => $doc_title,
		'sms_id'       => $sms_result['sms_id'],   // Попадёт в строку «ID SMS у провайдера»
		'code_sent_at' => $sms_result['sent_at'],  // Попадёт в строку «Код отправлен / введён»
		'attempts'     => 0,
	];
	set_transient("contract_sign_{$user_id}_{$deal_id}", $sign_session, 10 * MINUTE_IN_SECONDS);

	// Маскируем номер для красивого вывода пользователю (например, +7 *** ***-12-34)
	$masked_phone = preg_replace('/(\d{1,3})\d+(\d{2})(\d{2})$/', '$1 *** ***-$2-$3', $clean_phone);

	return new WP_REST_Response([
		'success' => true,
		'message' => "Код отправлен на номер {$masked_phone}",
	], 200);
}
// ZZZ
function verifySignCode(WP_REST_Request $request)
{
	$data       = $request->get_json_params();
	$deal_id    = (int)($data['deal_id'] ?? 0);
	$input_code = preg_replace('/\D/', '', (string)($data['code'] ?? ''));

	if ($deal_id <= 0 || strlen($input_code) < 4) {
		return new WP_REST_Response([
			'success' => false,
			'message' => 'Введите корректный код из СМС',
		], 400);
	}

	$user_id       = get_current_user_id();
	$transient_key = "contract_sign_{$user_id}_{$deal_id}";
	$sign_session  = get_transient($transient_key);

	if (!is_array($sign_session) || empty($sign_session['code_hash'])) {
		return new WP_REST_Response([
			'success' => false,
			'message' => 'Срок действия кода истёк. Запросите новый код.',
		], 400);
	}

	$attempts = (int)($sign_session['attempts'] ?? 0) + 1;
	if ($attempts > 5) {
		delete_transient($transient_key);
		return new WP_REST_Response([
			'success' => false,
			'message' => 'Превышено количество попыток. Запросите новый код.',
		], 429);
	}

	$sign_session['attempts'] = $attempts;
	set_transient($transient_key, $sign_session, 10 * MINUTE_IN_SECONDS);

	if (!wp_check_password($input_code, $sign_session['code_hash'])) {
		$left = 5 - $attempts;
		return new WP_REST_Response([
			'success' => false,
			'message' => "Неверный код подтверждения. Осталось попыток: {$left}",
		], 400);
	}

	$current_pdf_hash = is_file($sign_session['pdf_path'])
		? hash_file('sha256', $sign_session['pdf_path'])
		: '';

	if (empty($current_pdf_hash) || !hash_equals($sign_session['pdf_hash'], $current_pdf_hash)) {
		delete_transient($transient_key);
		return new WP_REST_Response([
			'success' => false,
			'message' => 'Файл документа был изменён. Обновите страницу и повторите подписание.',
		], 409);
	}

	delete_transient($transient_key);

	$signed_at    = wp_date('d.m.Y H:i:s (P)');
	$client_ip    = sanitize_text_field($_SERVER['REMOTE_ADDR'] ?? 'unknown');
	$user_agent   = sanitize_text_field($_SERVER['HTTP_USER_AGENT'] ?? 'unknown');
	$phone        = (string)($sign_session['phone'] ?? '');
	$pdf_hash     = (string)$sign_session['pdf_hash'];
	$source_path  = (string)$sign_session['pdf_path'];
	$operation_id = 'SIG-' . strtoupper(substr(hash('sha256', $pdf_hash . $signed_at . $user_id), 0, 8));

	$signed_path = preg_replace('/\.pdf$/i', '_' . $operation_id . '.pdf', $source_path);
	$upload_dir  = wp_upload_dir();
	$signed_url  = str_replace($upload_dir['basedir'], $upload_dir['baseurl'], $signed_path);

	$user_info   = get_userdata($user_id);
	$client_fio  = trim($sign_session['client_fio'] ?? 'Заказчик');
	$maskedPhone = preg_replace('/(\+7\s?\(?\d{3}\)?)\s?\d{3}[-\s]?\d{2}[-\s]?(\d{2})/', '$1 ***-**-$2', $phone);

	$docListTitle = "Пакет документов к договору № {$deal_id}:\n"
		. "1. Информированное добровольное согласие на медицинское вмешательство (стр. 1–2)\n"
		. "2. Согласие на обработку персональных данных (стр. 3 - 4)\n"
		. "3. Согласие на обработку персональных данных (стр. 5)\n"
		. "4. Анкета ребёнка (стр. 6 - 7)";

	$parts = preg_split('/\s+/u', trim((string)$client_fio), -1, PREG_SPLIT_NO_EMPTY);
	$client_name_short = $parts[0] ?? '';

	if (!empty($parts[1])) {
		$client_name_short .= ' ' . mb_strtoupper(mb_substr($parts[1], 0, 1, 'UTF-8'), 'UTF-8') . '.';
	}

	if (!empty($parts[2])) {
		$client_name_short .= ' ' . mb_strtoupper(mb_substr($parts[2], 0, 1, 'UTF-8'), 'UTF-8') . '.';
	}


	// Только данные документа и подписанта (без владельца компании)
	$signData = [
		'operation_id'      => $operation_id,
		'verify_url'        => home_url('/verify'),
		'doc_title'         => $docListTitle ?? "Договор № {$deal_id}",
		'basis'             => $sign_session['pep_basis'] ?? 'Правила электронного документооборота и оферта, принятые в личном кабинете',
		'client_company'    => 'Заказчик (физическое лицо)',
		'client_name'       => $sign_session['client_fio'],
		'client_name_short' => $client_name_short,
		'client_role'       => 'Заказчик',
		'client_authority'  => 'Личный кабинет пользователя (законный представитель)',
		'client_time'       => $signed_at,
		'client_auth'       => "Одноразовый код в SMS на номер {$maskedPhone}, вход в личный кабинет",
		'client_sms_time'   => ($sign_session['code_sent_at'] ?? '') . ' → ' . $signed_at,
		'client_sms_id'     => $sign_session['sms_id'] ?? '—',
		'client_ip_ua'      => "{$client_ip} · {$user_agent}",
		'generated_at'      => wp_date('d.m.Y H:i:s (P)'),
		'stamps' => [
			['page' => 2, 'x' => 113, 'y' => 250], // Штамп в конце 1-го документа (на 2-й стр.)
			['page' => 4, 'x' => 113, 'y' => 250], // Штамп в конце 2-го документа (на 4-й стр.)
			['page' => 5, 'x' => 113, 'y' => 250], // Штамп в конце 3-го документа (на 5-й стр.)
			['page' => 7, 'x' => 113, 'y' => 250], // Штамп в конце 3-го документа (на 7-й стр.)
		],

	];

	$is_generated = append_signing_sheet($source_path, $signed_path, $signData);
	if (!$is_generated) {
		return new WP_REST_Response([
			'success' => false,
			'message' => 'Код подтверждён, но не удалось сформировать подписанный PDF.',
		], 500);
	}

	// Регистрируем подписанный PDF в медиабиблиотеке и обновляем ACF-повторитель
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$file_type  = wp_check_filetype(basename($signed_path), null);
	$attachment = [
		'guid'           => $signed_url,
		'post_mime_type' => $file_type['type'] ?: 'application/pdf',
		'post_title'     => sanitize_file_name(pathinfo($signed_path, PATHINFO_FILENAME)),
		'post_content'   => '',
		'post_status'    => 'inherit',
	];

	$attach_id = wp_insert_attachment($attachment, $signed_path);
	if (!is_wp_error($attach_id) && $attach_id > 0) {
		$attach_data = wp_generate_attachment_metadata($attach_id, $signed_path);
		wp_update_attachment_metadata($attach_id, $attach_data);

		$acf_user_key  = 'user_' . $user_id;
		$consents_list = get_field('consents_list', $acf_user_key) ?: [];

		$found_index          = null;
		$old_signed_attach_id = 0;

		foreach ($consents_list as $index => $row) {
			if ((int)($row['contract_id_deal'] ?? 0) === $deal_id) {
				$found_index = $index;
				$raw_old     = $row['contract_signed'] ?? 0;
				$old_signed_attach_id = is_array($raw_old) ? (int)($raw_old['ID'] ?? 0) : (int)$raw_old;
				break;
			}
		}

		if ($found_index !== null) {
			update_sub_field(['consents_list', $found_index + 1, 'contract_signed'], $attach_id, $acf_user_key);
		} else {
			add_row('consents_list', [
				'contract_id_deal' => $deal_id,
				'contract_signed'  => $attach_id,
			], $acf_user_key);
		}

		if ($old_signed_attach_id > 0 && $old_signed_attach_id !== (int)$attach_id) {
			wp_delete_attachment($old_signed_attach_id, true);
		}
	}

	// Отправляем подписанный PDF в сделку Битрикс24
	$file_content = file_get_contents($signed_path);
	$file_base64  = base64_encode($file_content);
	$file_name    = basename($signed_path);

	$result = bitrix_api_call('crm.deal.update', [
		'id'     => $deal_id,
		'fields' => [
			'UF_CRM_DOCS_FILE_LK' => [
				'fileData' => [
					$file_name,
					$file_base64,
				],
			],
			'UF_CRM_DOCS_STATUS'  => 898,
		],
	]);

	if (empty($result) || !empty($result['error'])) {
		$error_msg = $result['error_description'] ?? $result['error'] ?? 'Ошибка API Битрикс24';
		error_log('Bitrix24 crm.deal.update (UF_CRM_DOCS_FILE_LK) error: ' . $error_msg);
		return new WP_REST_Response([
			'success'   => false,
			'message'   => 'Договор подписан, но не удалось загрузить файл в CRM.',
			'error_doc' => $error_msg,
		], 500);
	}

	// Сохраняем протокол для ЛК, страницы проверки /verify и Журнала ПЭП
	$signed_pdf_hash = is_file($signed_path) ? hash_file('sha256', $signed_path) : '';
	$protocol_record = [
		'operation_id'    => $operation_id,
		'deal_id'         => $deal_id,
		'user_id'         => $user_id,
		'doc_title'       => $signData['doc_title'],
		'client_name'     => $client_fio,
		'phone_masked'    => $maskedPhone,
		'signed_at'       => $signed_at,
		'source_pdf_hash' => $pdf_hash,
		'signed_pdf_hash' => $signed_pdf_hash,
		'ip'              => $client_ip,
		'signed_url'      => $signed_url,
	];

	update_user_meta($user_id, "signed_contract_{$deal_id}", array_merge($protocol_record, [
		'signed_path' => $signed_path,
		'phone'       => $phone,
	]));

	update_option("pep_verify_{$operation_id}", $protocol_record, false);
	update_option("pep_hash_{$pdf_hash}", $operation_id, false);
	if ($signed_pdf_hash !== '') {
		update_option("pep_hash_{$signed_pdf_hash}", $operation_id, false);
	}

	return new WP_REST_Response([
		'success'      => true,
		'message'      => 'Договор успешно подписан простой электронной подписью!',
		'operation_id' => $operation_id,
		'signed_at'    => $signed_at,
		'pdf_hash'     => $pdf_hash,
		'signed_url'   => $signed_url,
	], 200);
}

function append_signing_sheet(string $sourcePdfPath, string $outputPdfPath, array $signData): bool
{
	if (!file_exists($sourcePdfPath)) {
		return false;
	}

	$sha256    = hash_file('sha256', $sourcePdfPath);
	$shortHash = substr($sha256, 0, 8) . '…' . substr($sha256, -8);
	$fileSize  = number_format(filesize($sourcePdfPath), 0, '', ' ');
	$opId      = $signData['operation_id'] ?? 'SIG-00000000';
	$verifyUrl = $signData['verify_url'] ?? 'https://example.ru';

	/** @var \setasign\Fpdi\Tcpdf\Fpdi&\TCPDF $pdf */
	$pdf = new \setasign\Fpdi\Tcpdf\Fpdi('P', 'mm', 'A4', true, 'UTF-8', false);

	$pdf->setPrintHeader(false);
	$pdf->setPrintFooter(false);
	$pdf->SetAutoPageBreak(false);

	$pageCount           = $pdf->setSourceFile($sourcePdfPath);
	$totalPagesWithSheet = $pageCount + 1;

	for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
		$tplId = $pdf->importPage($pageNo);
		$size  = $pdf->getTemplateSize($tplId);

		$pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
		$pdf->useTemplate($tplId);

		// На последней странице самого договора ставим ТОЛЬКО правый штамп ПЭП Заказчика
		// Отрисовываем все штампы ПЭП, назначенные на текущую страницу $pageNo
		$stampsList = !empty($signData['stamps']) && is_array($signData['stamps'])
			? $signData['stamps']
			: [['page' => $pageCount]]; // По умолчанию ставим на последнюю страницу документа

		$stampW = 82;
		$stampH = 25;

		foreach ($stampsList as $st) {
			if ((int)($st['page'] ?? 0) !== $pageNo) {
				continue;
			}

			$posX = (float)($st['x'] ?? ($size['width'] - 15 - $stampW));
			$posY = (float)($st['y'] ?? ($size['height'] - 50));

			draw_pep_stamp($pdf, $posX, $posY, $stampW, $stampH, [
				'person'       => $signData['client_name_short'] ?? $signData['client_name'] ?? '',
				'role'         => $signData['client_role'] ?? 'Заказчик',
				'time'         => $signData['client_time'] ?? '',
				'operation_id' => $opId,
			]);
		}

		$pdf->SetFont('dejavusans', '', 7);
		$pdf->SetTextColor(120, 130, 145);
		$pdf->SetXY(15, $size['height'] - 12);
		$pdf->Cell(
			$size['width'] - 45,
			4,
			"Документ подписан простой электронной подписью · Операция {$opId} · SHA-256 {$shortHash}",
			0,
			0,
			'L'
		);
		$pdf->Cell(15, 4, "стр. {$pageNo}", 0, 1, 'R');
		$pdf->SetX(15);
		$pdf->Cell(0, 4, "Проверка подлинности: {$verifyUrl} · Сведения о подписании — на последней странице", 0, 0, 'L');
	}

	// Добавляем последнюю страницу — «ЛИСТ ПОДПИСАНИЯ»
	$pdf->AddPage('P', 'A4');
	$pdf->SetMargins(15, 16, 15);
	$pdf->SetTextColor(25, 35, 50);

	$pdf->write2DBarcode($verifyUrl . '?op=' . urlencode($opId), 'QRCODE,M', 168, 15, 26, 26);

	$html = '
		<style>
			h1 { font-size: 16pt; color: #1a2b49; margin: 0; line-height: 1.25; }
			.sub { font-size: 9pt; color: #5a687c; line-height: 1.4; }
			.status { font-size: 9.5pt; color: #157347; font-weight: bold; line-height: 1.4; }
			h2 { font-size: 10.5pt; color: #1a2b49; border-bottom: 1px solid #d0d7e2; padding-bottom: 4px; line-height: 1.3; }
			table { width: 100%; border-collapse: collapse; font-size: 8.5pt; }
			td { border-bottom: 1px solid #eef1f5; vertical-align: top; line-height: 1.45; }
			td.lbl { width: 34%; color: #637084; }
			td.val { width: 66%; color: #172943; }
			.note { font-size: 8pt; color: #5a687c; line-height: 1.5; }
			.meta-foot { font-size: 7.5pt; color: #637084; line-height: 1.45; }
		</style>

		<h1>ЛИСТ ПОДПИСАНИЯ</h1>
		<div class="sub">электронного документа простой электронной подписью</div><br>
		<div class="status">Статус: ✓ Подписан Заказчиком (ПЭП)</div><br><br>

		<h2>Документ</h2>
		<table cellpadding="5">
			<tr><td class="lbl">Наименование и состав</td><td class="val">' . nl2br(htmlspecialchars($signData['doc_title'])) . '</td></tr>
			<tr><td class="lbl">Файл</td><td class="val">' . htmlspecialchars(basename($sourcePdfPath)) . ' · ' . $pageCount . ' стр. (без листа подписания) · ' . $fileSize . ' байт</td></tr>
			<tr><td class="lbl">Хеш SHA-256 исходного файла</td><td class="val" style="font-size: 7.5pt;">' . $sha256 . '</td></tr>
			<tr><td class="lbl">ID операции подписания</td><td class="val">' . htmlspecialchars($opId) . '</td></tr>
			<tr><td class="lbl">Основание ПЭП</td><td class="val">' . htmlspecialchars($signData['basis']) . '</td></tr>
		</table><br><br>

		<h2>Сведения о подписании (Заказчик)</h2>
		<table cellpadding="5">
			<tr><td class="lbl">Сторона</td><td class="val">' . htmlspecialchars($signData['client_company'] ?? 'Заказчик') . '</td></tr>
			<tr><td class="lbl">Подписант</td><td class="val">' . htmlspecialchars($signData['client_name']) . '</td></tr>
			<tr><td class="lbl">Полномочия</td><td class="val">' . htmlspecialchars($signData['client_authority'] ?? 'Личный кабинет пользователя') . '</td></tr>
			<tr><td class="lbl">Способ идентификации</td><td class="val">' . htmlspecialchars($signData['client_auth']) . '</td></tr>
			<tr><td class="lbl">Код отправлен / введён</td><td class="val">' . htmlspecialchars($signData['client_sms_time']) . '</td></tr>
			<tr><td class="lbl">ID SMS у провайдера</td><td class="val">' . htmlspecialchars($signData['client_sms_id']) . '</td></tr>
			<tr><td class="lbl">IP-адрес / устройство</td><td class="val">' . htmlspecialchars($signData['client_ip_ua']) . '</td></tr>
		</table><br><br>

		<h2>Проверка подлинности</h2>
		<div class="note">
			Документ подписан простой электронной подписью в соответствии с ч. 2 ст. 6 Федерального закона № 63-ФЗ.
			Любое изменение исходного файла после подписания меняет его криптографический хеш SHA-256. Чтобы проверить документ,
			отсканируйте QR-код или откройте <b>' . htmlspecialchars($verifyUrl) . '</b> и сверьте сведения по операции <b>' . htmlspecialchars($opId) . '</b>.
		</div><br>
		<div class="meta-foot">
			Лист подписания сформирован автоматически ' . htmlspecialchars($signData['generated_at'] ?? '') . ' и является неотъемлемой частью документа.
		</div>';

	$pdf->writeHTML($html, true, false, true, false, '');

	$pdf->SetFont('dejavusans', '', 7);
	$pdf->SetTextColor(120, 130, 145);
	$pdf->SetXY(15, 283);
	$pdf->Cell(165, 4, "Документ подписан простой электронной подписью · Операция {$opId} · SHA-256 {$shortHash}", 0, 0, 'L');
	$pdf->Cell(15, 4, "стр. {$totalPagesWithSheet}", 0, 0, 'R');
	$pdf->SetXY(15, 287);
	$pdf->Cell(0, 4, "Проверка подлинности: {$verifyUrl} · Сведения о подписании — на последней странице", 0, 0, 'L');

	$pdf->Output($outputPdfPath, 'F');
	return file_exists($outputPdfPath);
}

/**
 * @param \setasign\Fpdi\Tcpdf\Fpdi&\TCPDF $pdf
 */
function draw_pep_stamp($pdf, float $x, float $y, float $w, float $h, array $stamp): void
{
	// Белая подложка + зелёная рамка штампа
	$pdf->SetFillColor(255, 255, 255);
	$pdf->SetDrawColor(21, 115, 71);
	$pdf->SetLineWidth(0.35);
	$pdf->RoundedRect($x, $y, $w, $h, 1.5, '1111', 'DF');

	// Заголовок "✓ ПОДПИСАНО ПЭП"
	$pdf->SetFont('dejavusans', 'B', 7.5);
	$pdf->SetTextColor(21, 115, 71);
	$pdf->SetXY($x + 3.5, $y + 2.5);
	$pdf->Cell($w - 7, 4.2, '✓ ПОДПИСАНО ПЭП', 0, 1, 'L');

	// ФИО подписанта
	$pdf->SetFont('dejavusans', '', 7.5);
	$pdf->SetTextColor(23, 41, 67);
	$pdf->SetX($x + 3.5);
	$pdf->Cell($w - 7, 4.2, (string)($stamp['person'] ?? ''), 0, 1, 'L');

	// Должность / роль
	if (!empty($stamp['role'])) {
		$pdf->SetFont('dejavusans', '', 7);
		$pdf->SetTextColor(70, 88, 114);
		$pdf->SetX($x + 3.5);
		$pdf->Cell($w - 7, 4.0, (string)$stamp['role'], 0, 1, 'L');
	}

	// Дата и время подписания
	$pdf->SetFont('dejavusans', '', 7);
	$pdf->SetTextColor(70, 88, 114);
	$pdf->SetX($x + 3.5);
	$pdf->Cell($w - 7, 4.0, (string)($stamp['time'] ?? ''), 0, 1, 'L');

	// Номер операции
	$pdf->SetFont('dejavusans', '', 6.5);
	$pdf->SetTextColor(99, 112, 132);
	$pdf->SetX($x + 3.5);
	$pdf->Cell($w - 7, 3.8, 'Операция ' . (string)($stamp['operation_id'] ?? ''), 0, 1, 'L');
}

/**
 * Отправка SMS через API 2.0 SMS Aero
 *
 * @param string $phone Номер телефона в любом формате (+7..., 8999..., 7999...)
 * @param string $text  Текст сообщения (с указанием источника/сайта)
 * @return array{success: bool, sms_id: string, sent_at: string, message: string}
 */
function send_custom_sms(string $phone, string $text): array
{
	// 1. Очищаем номер и приводим к формату 79990000000
	$digits = preg_replace('/\D/', '', $phone);
	if (strlen($digits) === 11 && $digits[0] === '8') {
		$digits = '7' . substr($digits, 1);
	}

	if (strlen($digits) < 10) {
		return [
			'success' => false,
			'sms_id'  => '',
			'sent_at' => '',
			'message' => 'Некорректный формат номера телефона',
		];
	}

	// В тестовом режиме тоже не пишем номер и код в общий журнал.
	if (defined('SMSAERO_TEST_MODE') && SMSAERO_TEST_MODE === true) {
		return [
			'success' => true,
			'sms_id'  => 'test-' . wp_rand(100000, 999999),
			'sent_at' => wp_date('d.m.Y H:i:s (P)'),
			'message' => 'SMS отправлено (тестовый режим)',
		];
	}

	// 2. Формируем POST-запрос на https://smsaero.ru
	$url  = 'https://smsaero.ru';
	$auth = base64_encode(SMSAERO_EMAIL . ':' . SMSAERO_API_KEY);

	$response = wp_remote_post($url, [
		'timeout' => 15,
		'headers' => [
			'Authorization' => 'Basic ' . $auth,
			'Accept'        => 'application/json',
		],
		'body'    => [
			'number' => $digits,
			'text'   => $text,
			'sign'   => SMSAERO_SIGN,
		],
	]);

	if (is_wp_error($response)) {
		error_log('Ошибка соединения с SMS-шлюзом.');
		return [
			'success' => false,
			'sms_id'  => '',
			'sent_at' => '',
			'message' => 'Ошибка соединения с SMS-шлюзом: ' . $response->get_error_message(),
		];
	}

	$http_code = wp_remote_retrieve_response_code($response);
	$body_raw  = wp_remote_retrieve_body($response);
	$body      = json_decode($body_raw, true);

	if ($http_code !== 200 || empty($body['success'])) {
		$err = $body['message'] ?? ('HTTP ' . $http_code);
		error_log('Ошибка SMS-шлюза. HTTP ' . $http_code);
		return [
			'success' => false,
			'sms_id'  => '',
			'sent_at' => '',
			'message' => 'Не удалось отправить SMS: ' . $err,
		];
	}

	// 3. Извлекаем ID сообщения и время создания из ответа SMS Aero
	// Ответ data может быть массивом объектов (data[0]['id']) или объектом (data['id'])
	$first_item = isset($body['data'][0]) && is_array($body['data'][0])
		? $body['data'][0]
		: (is_array($body['data'] ?? null) ? $body['data'] : []);

	$sms_id  = (string)($first_item['id'] ?? '—');
	$sent_at = wp_date('d.m.Y H:i:s (P)');

	return [
		'success' => true,
		'sms_id'  => $sms_id,
		'sent_at' => $sent_at,
		'message' => 'SMS успешно отправлено',
	];
}
