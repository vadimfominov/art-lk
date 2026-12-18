<?php

$sales = isset($_GET['sales']) ? sanitize_text_field($_GET['sales']) : '';

if (is_user_logged_in() || $sales === 'access2027') { ?>

	<footer>
		<div class="wrapper">
			<div class="footer-container">
				<div class="wrapper-container">
					<div class="logo-block">
						<a href="https://art-lichnost.ru/" class="logo-box">
							<img class="logo-header" src="<?php echo get_template_directory_uri() . '/assets/img/logo.png'; ?>" alt="">
						</a>
					</div>
					<div class="ofis-block">
						<div class="title">Связь с офисом</div>
						<ul class="ofis-list-block">
							<li class="first-child">Мессенджеры</li>
							<li>
								<ul class="soc-block">
									<li>
										<a href="https://t.me/artlichnostoffice" target="_blank">
											<svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
												<g clip-path="url(#clip0_2926_380)">
													<path data-figma-bg-blur-radius="5.33333" d="M20 40C31.0457 40 40 31.0457 40 20C40 8.95431 31.0457 0 20 0C8.95431 0 0 8.95431 0 20C0 31.0457 8.95431 40 20 40Z" fill="#F5F5F7" />
													<path d="M11.8584 19.6469C16.5112 17.5771 19.6139 16.2126 21.1663 15.5533C25.5988 13.6709 26.5197 13.3439 27.1201 13.3331C27.2521 13.3307 27.5473 13.3642 27.7385 13.5226C27.9 13.6563 27.9445 13.8371 27.9657 13.9639C27.9869 14.0907 28.0135 14.3797 27.9924 14.6054C27.7523 17.1823 26.7129 23.4355 26.1841 26.3217C25.9604 27.5429 25.5199 27.9523 25.0933 27.9923C24.1665 28.0795 23.4627 27.367 22.5649 26.7662C21.1603 25.8259 20.3667 25.2407 19.0031 24.3233C17.4272 23.263 18.4488 22.6802 19.3468 21.7278C19.5819 21.4786 23.6657 17.6859 23.7447 17.3419C23.7547 17.2989 23.7637 17.1385 23.6704 17.0538C23.5772 16.9691 23.4393 16.9981 23.34 17.0211C23.1991 17.0538 20.9551 18.5682 16.6077 21.5645C15.9707 22.011 15.3937 22.2286 14.8768 22.2173C14.3069 22.2047 13.2107 21.8882 12.3958 21.6178C11.3962 21.2861 10.6018 21.1106 10.671 20.5473C10.707 20.2538 11.1028 19.9537 11.8584 19.6469Z" fill-rule="evenodd" clip-rule="evenodd" fill="#30A933" />
												</g>
												<defs>
													<clipPath id="bgblur_1_2926_380_clip_path" transform="translate(5.33333 5.33333)">
														<path d="M20 40C31.0457 40 40 31.0457 40 20C40 8.95431 31.0457 0 20 0C8.95431 0 0 8.95431 0 20C0 31.0457 8.95431 40 20 40Z" />
													</clipPath>
													<clipPath id="clip0_2926_380">
														<rect width="40" height="40" fill="white" />
													</clipPath>
												</defs>
											</svg>
										</a>
									</li>
									<li>
										<a href="https://max.ru/u/f9LHodD0cOKOdPFr_eXTS0xVjTJ6fN4a-nOu8KMN1Lv-2lbPB9h6MqmF0H8" target="_blank">
											<svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
												<g clip-path="url(#clip0_2926_383)">
													<path data-figma-bg-blur-radius="5.33333" d="M20 40C31.0457 40 40 31.0457 40 20C40 8.95431 31.0457 0 20 0C8.95431 0 0 8.95431 0 20C0 31.0457 8.95431 40 20 40Z" fill="#F5F5F7" />
													<path d="M19.7224 12.0113C14.9563 12.2612 11.8101 16.012 12.0089 20.7417C12.0957 22.812 12.9251 24.5933 13.1216 26.5581C13.1719 27.0672 13.0256 27.6953 13.6105 27.9177C14.3303 28.1905 15.4339 27.732 16.0371 27.3125C16.2427 27.1727 16.4392 27.0099 16.59 26.8081C17.2137 27.2231 17.8055 27.6243 18.548 27.8031C21.8176 28.5895 25.4001 26.7897 26.9927 23.8987C29.9857 18.4675 25.9393 11.6857 19.7224 12.0113ZM17.8717 23.3461C17.6136 23.548 17.3645 23.8231 17.0789 23.9812C16.6653 24.2036 16.5373 23.9721 16.382 23.6052C15.8931 22.4383 15.8337 20.4505 16.1193 19.2285C16.5031 17.5664 17.7849 16.1037 19.5465 15.9477C21.3287 15.7896 22.9828 16.6975 23.73 18.3367C25.3841 21.9844 21.1504 25.5861 17.8717 23.3485V23.3461Z" fill="#30A933" />
												</g>
												<defs>
													<clipPath id="bgblur_1_2926_383_clip_path" transform="translate(5.33333 5.33333)">
														<path d="M20 40C31.0457 40 40 31.0457 40 20C40 8.95431 31.0457 0 20 0C8.95431 0 0 8.95431 0 20C0 31.0457 8.95431 40 20 40Z" />
													</clipPath>
													<clipPath id="clip0_2926_383">
														<rect width="40" height="40" fill="white" />
													</clipPath>
												</defs>
											</svg>
										</a>
									</li>
								</ul>
							</li>
							<li class="mail"><a href="mailto:info@art-lichnost.ru">info@art-lichnost.ru</a></li>
							<li class="phone"><a href="tel:+78127010919">+7 (812) 701-09-19</a></li>
							<li class="call"><a href="mailto:zabolotskaya_ol@mail.ru">Связь с директором компании</a></li>
						</ul>
					</div>
					<div class="preparation-block">
						<div class="title">Подготовка к выезду</div>
						<ul>
							<li class="open-answer-popup" data-id="13"><a href="!#">Справки</a></li>
							<li class="no-link"><a href="#!">Чат-бот выезда смены</a></li>
							<li class="soc"><a href="https://t.me/artlichnost2026_bot" target="_blank">Telegram</a></li>
							<li class="soc"><a href="https://max.ru/id7801512645_bot" target="_blank">Max</a></li>
						</ul>
					</div>
					<div class="reviews-block">
						<div class="title">Оставить отзыв</div>
						<ul>
							<li><a href="https://feed.myreviews.ru/firm/26987/preview?from=short-link" target="_blank">Яндекс</a></li>
							<li><a href="https://feed.myreviews.ru/firm/26987/preview?from=short-link" target="_blank">2GIS</a></li>
						</ul>
					</div>
				</div>
				<div class="wrapper-container">
					<p>Некорректные данные? Позвоните нам для внесения изменений</p>
					<div class="no-content"></div>
					<!-- <a href="#">Политика конфиденциальности</a> -->
					<div class="no-content"></div>
				</div>
			</div>
		</div>
	</footer>

	<div class="modal reset-password-modal">
		<form class="modal-content">

			<button type="button" class="close-modal">
				<svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M10.5 3.5L3.5 10.5" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
					<path d="M3.5 3.5L10.5 10.5" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
				</svg>
			</button>

			<div class="title-modal">Смена пароля</div>

			<div class="form-group">
				<label for="old_password">Старый пароль *</label>
				<input type="password" name="old_password" id="old_password" autocomplete="off" placeholder="введите пароль" required minlength="8">
				<span class="show-hide-password"><?php echo svgEye1(); ?></span>
			</div>

			<div class="form-group">
				<label for="new_password">Новый пароль *</label>
				<input
					type="password"
					name="new_password"
					id="new_password"
					autocomplete="new-password"
					placeholder="введите пароль"
					required
					minlength="8"
					title="Пароль должен содержать минимум 8 символов, включая заглавные и строчные буквы, цифры и спецсимволы">
				<span class="show-hide-password"><?php echo svgEye1(); ?></span>
			</div>

			<div class="form-group last-form-group">
				<label for="repeat_password">Повторите новый пароль *</label>
				<input type="password" name="repeat_password" id="repeat_password" autocomplete="off" placeholder="введите пароль" required>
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

			<button type="button" id="update-user-password" class="green-btn">Сохранить пароль</button>

		</form>
	</div>
<?php } ?>

<?php wp_footer(); ?>

</body>

</html>