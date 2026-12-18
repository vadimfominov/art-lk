<div class="container-auth">
	<picture>
		<!-- Для мобильных устройств (до 766px) -->
		<source
			srcset="<?php echo get_template_directory_uri() . '/assets/img/img-bg-mobile.jpg'; ?>"
			media="(max-width: 766px)" />
		<!-- Для планшетов (от 767px до 1024px) -->
		<source
			srcset="<?php echo get_template_directory_uri() . '/assets/img/img-bg-tablet.jpg'; ?>"
			media="(min-width: 767px) and (max-width: 1024px)" />
		<!-- Для десктопов (от 1025px и выше) -->
		<source
			srcset="<?php echo get_template_directory_uri() . '/assets/img/img-bg-laptop.jpg'; ?>"
			media="(min-width: 1025px)" />
		<!-- Фолбек для браузеров, которые не поддерживают <picture> -->
		<img
			srcset="<?php echo get_template_directory_uri() . '/assets/img/img-bg-laptop.jpg'; ?>"
			alt="Фон"
			class="bg-image-important" />
	</picture>

	<?php if (esc_attr($_GET['reset_key'] ?? '')) { ?>

		<div class="modal active">
			<div class="modal-content">

				<div class="title-modal">Восстановление аккаунта</div>

				<!-- Форма обновления пароля  -->
				<form id="password-reset-form">

					<input type="hidden" name="security" value="<?php echo wp_create_nonce('password-reset-nonce'); ?>">
					<input type="hidden" name="reset_key" value="<?php echo esc_attr($_GET['reset_key'] ?? ''); ?>">
					<input type="hidden" name="user_id" value="<?php echo esc_attr($_GET['reset_user'] ?? ''); ?>">

					<div class="form-group">
						<label for="new_password">Новый пароль</label>
						<input type="password" name="new_password" id="new_password" autocomplete="off" required minlength="8">
						<span class="show-hide-password"><?php echo svgEye1(); ?></span>
					</div>

					<div class="form-group">
						<label for="repeat_password">Повторите пароль</label>
						<input type="password" name="repeat_password" id="repeat_password" autocomplete="off" required>
						<span class="show-hide-password"><?php echo svgEye1(); ?></span>
					</div>

					<div class="password-hint">
						<p class="password-hint__title">Пароль должен содержать:</p>
						<ul class="password-hint__list">
							<li>– минимум 8 символов</li>
							<li>– заглавную и строчную латинские буквы (A–Z, a–z)</li>
							<li>– хотя бы одну цифру (0–9)</li>
							<li>– спецсимвол (например: ! @ # $ % & *)</li>
						</ul>
					</div>

					<button type="submit" class="green-btn">Установить пароль</button>

				</form>

			</div>
		</div>

	<?php } else { ?>

		<div class="modal first-modal active">
			<div class="modal-content">

				<img class="logo-modal" src="<?php echo get_template_directory_uri() . '/assets/img/logo.png'; ?>" alt="">

				<div class="title-modal">Личный кабинет родителя</div>

				<ul class="tabs-list">
					<li class="active">Вход</li>
					<li>Регистрация</li>
					<!-- <li>Забыли пароль?</li> -->
				</ul>

				<!-- Форма входа  -->
				<form id="custom-login-form">
					<input type="hidden" name="redirect_to" value="<?php echo esc_url($_SERVER['REQUEST_URI']); ?>">
					<input type="hidden" name="security" value="<?php echo wp_create_nonce('custom-login-nonce'); ?>">

					<div class="form-group">
						<label for="username">Электронная почта</label>
						<input type="text" name="username" id="username" autocomplete="off" placeholder="parent@example.ru" required>
					</div>

					<div class="form-group">
						<label for="password">Пароль</label>
						<input type="password" name="password" id="password" autocomplete="off" placeholder="введите пароль" required>
						<span class="show-hide-password"><?php echo svgEye1(); ?></span>
					</div>

					<button type="submit" class="green-btn">Войти</button>
					<div class="subtitle-text reset-password-request">Забыли пароль?</div>
				</form>

				<!-- Форма регистрации  -->
				<form id="custom-register-form" style="display: none;">
					<input type="hidden" name="security" value="<?php echo wp_create_nonce('custom-register-nonce'); ?>">

					<div class="form-group">
						<label for="email">Электронная почта</label>
						<input type="email" name="email" id="email" autocomplete="off" placeholder="parent@example.ru" required>
					</div>

					<div class="form-group">
						<label for="register_password">Пароль</label>
						<input type="password" name="password" id="register_password" autocomplete="off" placeholder="введите пароль" required minlength="8">
						<span class="show-hide-password"><?php echo svgEye1(); ?></span>
					</div>

					<div class="form-group">
						<label for="register_password_repeat">Повторите пароль</label>
						<input type="password" name="password_repeat" id="register_password_repeat" placeholder="введите пароль" autocomplete="off" required>
						<span class="show-hide-password"><?php echo svgEye1(); ?></span>
					</div>

					<div class="password-hint">
						<p class="password-hint__title">Пароль должен содержать:</p>
						<ul class="password-hint__list">
							<li>– минимум 8 символов</li>
							<li>– заглавную и строчную латинские буквы (A–Z, a–z)</li>
							<li>– хотя бы одну цифру (0–9)</li>
							<li>– спецсимвол (например: ! @ # $ % & *)</li>
						</ul>
					</div>

					<button type="submit" class="green-btn">Зарегистрироваться</button>

					<div class="subtitle-text reset-password-login">Есть аккаунт? <span>Войти</span></div>
				</form>

				<!-- Форма восстановления пароля  -->
				<form id="password-reset-request" style="display: none;">
					<input type="hidden" name="security" value="<?php echo wp_create_nonce('password-reset-nonce'); ?>">

					<span class="subtitle-text subtitle-text-top">Укажите электронную почту, чтобы получить ссылку <br>для восстановления пароля</span>

					<div class="form-group">
						<label for="reset_email">Электронная почта</label>
						<input type="email" name="email" id="reset_email" autocomplete="off" placeholder="parent@example.ru" required>
					</div>

					<button type="submit" class="green-btn">Отправить ссылку</button>

					<div class="subtitle-text reset-password-login">Вернуться ко входу</div>

				</form>

			</div>
		</div>

	<?php } ?>

</div>