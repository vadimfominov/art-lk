<?php

// Авторизация
function customLogin(WP_REST_Request $request)
{
	// Настройки безопасности
	$max_attempts = 3; // Максимальное количество попыток
	$base_block_time = MINUTE_IN_SECONDS; // Базовое время блокировки (1 минута)

	// Проверка количества попыток
	$ip = $_SERVER['REMOTE_ADDR'];
	$transient = 'login_attempts_' . $ip;
	$attempts = get_transient($transient) ?: 0;

	// Прогрессивная блокировка: 2, 4, 8, 16, 32 минуты
	$block_time = $base_block_time * pow(2, min($attempts, 5));

	if ($attempts >= $max_attempts) {
		error_log("Превышены попытки входа для IP: $ip");
		return new WP_REST_Response([
			'success' => false,
			'message' => 'Слишком много попыток. Попробуйте через ' . ceil($block_time / 60) . ' минут.',
			'type' => 'rate_limit',
			'time_left' => $block_time
		], 200);
	}

	// Проверка nonce
	if (!wp_verify_nonce($request['security'], 'custom-login-nonce')) {
		set_transient($transient, $attempts + 1, $block_time);
		return new WP_REST_Response([
			'success' => false,
			'message' => 'Ошибка безопасности сессии',
			'type' => 'security'
		], 200);
	}

	// Обработка входа
	$credentials = [
		'user_login'    => sanitize_user($request['username']),
		'user_password' => $request['password'],
		'remember'      => true,
	];

	$user = wp_signon($credentials, false);

	if (is_wp_error($user)) {
		set_transient($transient, $attempts + 1, $block_time);

		return new WP_REST_Response([
			'success' => false,
			'message' => 'Неправильно указали логин или пароль',
			'type' => 'auth'
		], 200);
	}

	// Успешный вход - сброс счетчика
	delete_transient($transient);

	return new WP_REST_Response([
		'success' => true,
		'redirect' => $request['redirect_to']
	], 200);
}

// Регистрация
function customRegister(WP_REST_Request $request)
{
	// 1. Проверка nonce
	$nonce = $request['security'] ?? '';
	if (!wp_verify_nonce($nonce, 'custom-register-nonce')) {
		return new WP_REST_Response([
			'success' => false,
			'message' => 'Ошибка безопасности сессии'
		], 200);
	}

	// 2. Получение данных
	$email           = sanitize_email((string) ($request['email'] ?? ''));
	$password        = (string) ($request['password'] ?? '');
	$password_repeat = (string) ($request['password_repeat'] ?? '');

	// 3. Валидация email
	if ($email === '') {
		return new WP_REST_Response([
			'success' => false,
			'message' => 'Email обязателен для заполнения'
		], 200);
	}

	if (!is_email($email)) {
		return new WP_REST_Response([
			'success' => false,
			'message' => 'Некорректный email'
		], 200);
	}

	// 4. Валидация пароля (Сбор всех ошибок в один массив)
	$password_errors = [];

	if ($password === '' || $password_repeat === '') {
		$password_errors[] = 'Пароль обязателен для заполнения';
	} else {
		// Проверяем остальные условия только если пароли вообще введены
		if ($password !== $password_repeat) {
			$password_errors[] = 'Пароли не совпадают';
		}
		if (mb_strlen($password, 'UTF-8') < 8) {
			$password_errors[] = 'минимум 8 символов';
		}
		if (!preg_match('/[a-z]/', $password)) {
			$password_errors[] = 'хотя бы одну маленькую букву';
		}
		if (!preg_match('/[A-Z]/', $password)) {
			$password_errors[] = 'хотя бы одну большую букву';
		}
		if (!preg_match('/\d/', $password)) {
			$password_errors[] = 'хотя бы одну цифру';
		}
		if (!preg_match('/[\W_]/', $password)) {
			$password_errors[] = 'хотя бы один спецсимвол';
		}
	}

	// Если есть хотя бы одна ошибка в пароле — формируем общее сообщение
	if (!empty($password_errors)) {
		// Склеиваем массив через перенос строки и тире
		$error_string = implode('<br>– ', $password_errors);

		return new WP_REST_Response([
			'success' => false,
			'message' => 'Пароль должен содержать:<br>– ' . $error_string . '.'
		], 200);
	}

	// 5. Уже зарегистрирован в WP?
	if (get_user_by('email', $email)) {
		return new WP_REST_Response([
			'success' => false,
			'message' => 'Этот email уже зарегистрирован'
		], 200);
	}

	// 6. Есть ли клиент в Б24? Регистрация разрешена только им.
	$bitrix_check = custom_check_email_in_bitrix($email);

	if ($bitrix_check['status'] === false) {
		return new WP_REST_Response([
			'success' => false,
			'message' => 'Регистрация не удалась, обратитесь в поддержку +7(812)701-09-19'
		], 200);
	}

	$bitrix_contact_id = $bitrix_check['contact_id'];
	$bitrix_phone = $bitrix_check['phone'];
	$fioParts = array_filter([
		trim((string)($bitrix_check['LAST_NAME'] ?? '')),
		trim((string)($bitrix_check['NAME'] ?? '')),
		trim((string)($bitrix_check['SECOND_NAME'] ?? '')),
	]);

	$bitrix_fio = implode(' ', $fioParts);


	// 7. Создание пользователя
	$user_id = wp_create_user($email, $password, $email);

	if (!is_wp_error($user_id)) {

		// Сохраняем ID клиента из Битрикса в мета-поле пользователя WordPress
		update_field('bitrix_user_id', $bitrix_contact_id, 'user_' . $user_id);
		update_field('bitrix_user_phone', $bitrix_phone, 'user_' . $user_id);
		update_field('bitrix_user_fio', $bitrix_fio, 'user_' . $user_id);

		// автологин после регистрации
		wp_set_current_user($user_id);
		wp_set_auth_cookie($user_id);

		return new WP_REST_Response([
			'success'  => true,
			'message'  => 'Аккаунт успешно создан, перенаправление...',
			'redirect' => home_url('/')
		], 200);
	} else {
		return new WP_REST_Response([
			'success' => false,
			'message' => $user_id->get_error_message()
		], 200);
	}
}

// Отправить ссылку на смену пароля
function passwordResetRequest(WP_REST_Request $request)
{
	if (!wp_verify_nonce($request['security'], 'password-reset-nonce')) {
		return [
			'status' => 'error',
			'message' => 'Ошибка безопасности'
		];
	}

	$email = sanitize_email($request['email']);
	$user = get_user_by('email', $email);

	if (!$user) {
		return [
			'status' => 'error',
			'message' => 'Пользователь не найден'
		];
	}

	// Подключаем PHPMailer
	if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
		require_once ABSPATH . WPINC . '/PHPMailer/PHPMailer.php';
		require_once ABSPATH . WPINC . '/PHPMailer/SMTP.php';
		require_once ABSPATH . WPINC . '/PHPMailer/Exception.php';
	}

	$mail = new PHPMailer\PHPMailer\PHPMailer(true);

	// Генерация уникального ключа
	$reset_key = wp_generate_password(20, false);
	update_user_meta($user->ID, 'password_reset_key', $reset_key);
	update_user_meta($user->ID, 'password_reset_expires', time() + 3600); // 1 час

	try {
		// Настройки SMTP
		$mail->isSMTP();
		$mail->Host = FV_SMTP_HOST;
		$mail->SMTPAuth = FV_SMTP_AUTH;
		$mail->Username = FV_SMTP_USERNAME;
		$mail->Password = FV_SMTP_PASSWORD;
		$mail->SMTPSecure = FV_SMTP_SECURE;
		$mail->Port = FV_SMTP_PORT;
		$mail->CharSet = FV_SMTP_CHARSET;
		$mail->FromName = FV_SMTP_FROM_NAME;

		// Отправитель и получатель
		$mail->setFrom(FV_SMTP_USERNAME, FV_SMTP_FROM_NAME);
		$mail->addAddress($email);

		// Содержание письма в HTML
		$reset_link = home_url("?reset_key=$reset_key&reset_user=$user->ID");
		$mail->Subject = 'Восстановление аккаунта';

		// HTML-содержимое письма
		$mail->isHTML(true);
		$mail->Body = '
		<html>
		<head>
			<style type="text/css">
				body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
				.container { max-width: 600px; margin: 0 auto; padding: 20px; }
				.header { color: #444; border-bottom: 1px solid #eee; padding-bottom: 10px; }
				.content { padding: 20px 0; }
				.button {
					display: inline-block;
					padding: 10px 20px;
					background-color: #0073aa;
					color: #ffffff !important;
					text-decoration: none;
					border-radius: 3px;
					margin: 15px 0;
				}
				.footer { margin-top: 20px; font-size: 12px; color: #777; }
			</style>
		</head>
		<body>
			<div class="container">
				<div class="header">
						<h2>Восстановление аккаунта</h2>
				</div>
				<div class="content">
					<p>Здравствуйте!</p>
					<p>Мы получили запрос на сброс пароля для вашего аккаунта.</p>
					<p>Для установки нового пароля нажмите на кнопку ниже:</p>
					<p><a href="' . $reset_link . '" class="button">Обновить пароль</a></p>
					<p>Если вы не отправляли запрос на сброс пароля, просто проигнорируйте это письмо.</p>
					<p>Ссылка действительна в течение 1 часа.</p>
				</div>
				<div class="footer">
						<p>С уважением,<br>Команда ' . get_bloginfo('name') . '</p>
				</div>
			</div>
		</body>
		</html>';

		// Альтернативное текстовое содержимое для почтовых клиентов, не поддерживающих HTML
		$mail->AltBody = "
			Здравствуйте!
			\n\nМы получили запрос на сброс пароля для вашего аккаунта.
			\n\nДля установки нового пароля перейдите по ссылке: $reset_link
			\n\nЕсли вы не отправляли запрос на сброс пароля, просто проигнорируйте это письмо.
			\n\nСсылка действительна в течение 1 часа.
		";

		// Отправка
		$mail->send();

		return [
			'status' => 'success',
			'message' => 'Ссылка для сброса отправлена на email'
		];
	} catch (Exception $e) {
		// Логируем ошибку
		error_log('Mailer Error: ' . $mail->ErrorInfo);

		return [
			'status' => 'error',
			'message' => 'Не удалось отправить письмо. Попробуйте позже.',
		];
	}
}

// Смена пароля
function passwordResetConfirm(WP_REST_Request $request)
{

	if (!wp_verify_nonce($request['security'], 'password-reset-nonce')) {
		return new WP_REST_Response([
			'status' => 'error',
			'message' => 'Ошибка безопасности'
		], 200);
	}

	$user_id = intval($request['user_id']);
	$reset_key = sanitize_text_field($request['reset_key']);
	$password = $request['new_password'];
	$password_repeat = $request['repeat_password'];

	// Проверка ключа
	$stored_key = get_user_meta($user_id, 'password_reset_key', true);
	$expires = get_user_meta($user_id, 'password_reset_expires', true);

	if (!$stored_key || $stored_key !== $reset_key || time() > $expires) {
		return new WP_REST_Response([
			'status' => 'error',
			'message' => 'Недействительная ссылка'
		], 200);
	}

	$password_errors = [];

	if ($password === '' || $password_repeat === '') {
		$password_errors[] = 'Пароль обязателен для заполнения';
	} else {
		// Проверяем остальные условия только если пароли вообще введены
		if ($password !== $password_repeat) {
			$password_errors[] = 'Пароли не совпадают';
		}
		if (mb_strlen($password, 'UTF-8') < 8) {
			$password_errors[] = 'минимум 8 символов';
		}
		if (!preg_match('/[a-z]/', $password)) {
			$password_errors[] = 'хотя бы одну маленькую букву';
		}
		if (!preg_match('/[A-Z]/', $password)) {
			$password_errors[] = 'хотя бы одну большую букву';
		}
		if (!preg_match('/\d/', $password)) {
			$password_errors[] = 'хотя бы одну цифру';
		}
		if (!preg_match('/[\W_]/', $password)) {
			$password_errors[] = 'хотя бы один спецсимвол';
		}
	}

	// Если есть хотя бы одна ошибка в пароле — формируем общее сообщение
	if (!empty($password_errors)) {
		// Склеиваем массив через перенос строки и тире
		$error_string = implode('<br>– ', $password_errors);

		return new WP_REST_Response([
			'success' => false,
			'message' => 'Пароль должен содержать:<br>– ' . $error_string . '.'
		], 200);
	}

	// Смена пароля
	wp_set_password($password, $user_id);

	// Очистка ключей
	delete_user_meta($user_id, 'password_reset_key');
	delete_user_meta($user_id, 'password_reset_expires');

	return new WP_REST_Response([
		'status' => 'success',
		'message' => 'Пароль успешно изменен'
	], 200);
}

function custom_check_email_in_bitrix(string $email): array
{
	$email       = strtolower(trim($email));

	dump_log($email, '$email');

	$emptyResult = [
		'status'     => false,
		'contact_id' => null,
		'phone'      => '',
	];

	if ($email === '') {
		return $emptyResult;
	}

	$rows = lk_bx_read(['contacts' => ['crm.contact.list', [
		'filter' => [
			'EMAIL'   => $email,
			'TYPE_ID' => 'SUPPLIER',
		],
		'select' => [
			'ID',
			'LAST_NAME',
			'NAME',
			'SECOND_NAME',
			'EMAIL',
			'PHONE',
		],
	]]]);

	dump_log($rows, '$rows');

	foreach ($rows['contacts'] ?? [] as $contact) {
		if (!lk_bx_id($contact['ID'] ?? null)) {
			continue;
		}
		foreach ($contact['EMAIL'] ?? [] as $emailItem) {
			if (strtolower(trim((string)($emailItem['VALUE'] ?? ''))) === $email) {
				return [
					'status'     => true,
					'contact_id' => (int)$contact['ID'],
					'phone'      => trim((string)($contact['PHONE'][0]['VALUE'] ?? '')),
					'LAST_NAME'  => $contact['LAST_NAME'] ?? '',
					'NAME'       => $contact['NAME'] ?? '',
					'SECOND_NAME' => $contact['SECOND_NAME'] ?? '',
				];
			}
		}
	}

		dump_log($emptyResult, '$emptyResult');

	return $emptyResult;
}
