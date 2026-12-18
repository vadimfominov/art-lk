<!doctype html>
<html lang="ru-RU">

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="max-image-preview:large, max-snippet:-1, max-video-preview:-1">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100..900&display=swap" rel="stylesheet">

	<title><?= wp_get_document_title(); ?></title>
	<?php wp_head(); ?>

	<?php
	// 1. Получаем параметры из GET-запроса
	$child_id     = isset($_GET['child']) ? sanitize_text_field($_GET['child']) : '';
	$program_id   = isset($_GET['deal']) ? sanitize_text_field($_GET['deal']) : '';
	$dashboard_id = isset($_GET['dashboard']) ? sanitize_text_field($_GET['dashboard']) : '';

	// 2. Проверяем, что все три параметра присутствуют
	$has_all_params = (!empty($child_id) && !empty($program_id) && !empty($dashboard_id));

	// 3. Определяем классы для страниц
	$second_page_class = $has_all_params ? 'active' : '';
	?>

</head>

<body <?php body_class($second_page_class); ?>>
	<div class="mask"></div>

	<?php

	$decrypted_id = 0;
	$sales = isset($_GET['sales']) ? sanitize_text_field($_GET['sales']) : '';

	if (is_page('catalog')) {
		$secure_id = isset($_GET['secure_id']) ? sanitize_text_field($_GET['secure_id']) : '';
		// 2. Если параметр есть — расшифровываем
		if (!empty($secure_id) && function_exists('decrypt_secure_link')) {
			$decrypted_id = decrypt_secure_link($secure_id);

			// Если расшифровка не удалась (подделали ссылку)
			if ($decrypted_id === false) {
				echo '<div class="error-message">Ссылка недействительна или устарела.</div>';
				get_footer();
				exit;
			}
		}

		if ($decrypted_id > 0) {

	?>
			<div id="filtered-posts-container">
				<div class="result-content-filter"></div>
			</div>

			<?php
			get_template_part(
				'template-parts/modals/reserv-modal-steps',
				null,
				['preselected_card_id' => (int) $decrypted_id]
			);
			?>

		<?php
		}
	}

	if ($decrypted_id === 0) {

		?>
		<?php if (!is_user_logged_in() && $sales !== 'access2027' && $sales !== 'friend') {
			get_template_part('templates/auth');
		} else {

			$parent_info = lk_bx_current_parent();
			$active_club = (string) ($parent_info['UF_CRM_1768305187791'] ?? '') === '822';
			// $link_to_club = $active_club ? home_url('club-members/') : home_url('club-join/');
			$link_to_club = '!#';
			$user_club = !$active_club ? 'club-members' : 'club-join'
		?>
			<script>
				// Передаем ID из PHP в JS, чтобы при загрузке сразу отфильтровать нужную карточку
				window.CLUB = {
					user_club: '<?php echo $user_club; ?>'
				};
			</script>
			<div class="header">
				<a href="https://art-lichnost.ru/" class="logo-box">
					<img class="logo-header" src="<?php echo get_template_directory_uri() . '/assets/img/logo.png'; ?>" alt="">
				</a>
				<div class="website-menu">
					<ul class="laptop-menu container-menu">

						<li class="first-element">
							<?php if (!is_front_page()) { ?>
								<a href="<?php echo home_url('/'); ?>" class="menu-link menu-link-home">
									<svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M2.375 7.12467L9.5 1.58301L16.625 7.12467V15.833C16.625 16.2529 16.4582 16.6557 16.1613 16.9526C15.8643 17.2495 15.4616 17.4163 15.0417 17.4163H3.95833C3.53841 17.4163 3.13568 17.2495 2.83875 16.9526C2.54181 16.6557 2.375 16.2529 2.375 15.833V7.12467Z" stroke-width="1.33" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
										<path d="M7.125 17.4167V9.5H11.875V17.4167" stroke-width="1.33" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
									</svg>
								</a>
							<?php } else { ?>
								<button type="button" class="menu-link menu-link-home">
									<svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M2.375 7.12467L9.5 1.58301L16.625 7.12467V15.833C16.625 16.2529 16.4582 16.6557 16.1613 16.9526C15.8643 17.2495 15.4616 17.4163 15.0417 17.4163H3.95833C3.53841 17.4163 3.13568 17.2495 2.83875 16.9526C2.54181 16.6557 2.375 16.2529 2.375 15.833V7.12467Z" stroke-width="1.33" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
										<path d="M7.125 17.4167V9.5H11.875V17.4167" stroke-width="1.33" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
									</svg>
								</button>
							<?php } ?>

						</li>
						<li class="ofice">
							<a href="#" class="menu-link toggle-menu menu-link-support">
								<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="22" height="22">
									<path d="M 5.5 11 V 10 A 6.5 6.5 0 0 1 18.5 10 V 11" fill="none" stroke="#4A4A4A" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" />
									<rect x="3.5" y="11" width="3.5" height="6" rx="1.5" fill="none" stroke="#4A4A4A" stroke-width="1" />
									<rect x="17" y="11" width="3.5" height="6" rx="1.5" fill="none" stroke="#4A4A4A" stroke-width="1" />
									<path d="M 18.75 17.5 V 18 A 3 3 0 0 1 15.75 21 H 11.5" fill="none" stroke="#4A4A4A" stroke-width="1" stroke-linecap="round" />
									<rect x="10" y="19" width="4.5" height="3.2" rx="1.6" fill="#4A4A4A" />
								</svg>
								<span>Связь с офисом</span>
								<svg width="8" height="5" viewBox="0 0 8 5" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M0.541672 0.541992L3.79167 3.79199L7.04167 0.541992" stroke-width="1.08333" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
								</svg>
							</a>
						</li>
						<li class="ofice-menu">
							<div class="menu-block header-block-ofice">
								<span class="header-title">Связь с офисом</span>
								<p class="header-description">Пн-Пт с 11:00 до 20:00</p>
								<ul class="header-soc">
									<li>
										<a href="https://t.me/artlichnostoffice" target="_blank">
											<svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
												<g clip-path="url(#clip0_2937_2783)">
													<path d="M15 30C23.2843 30 30 23.2843 30 15C30 6.71573 23.2843 0 15 0C6.71573 0 0 6.71573 0 15C0 23.2843 6.71573 30 15 30Z" fill="#F5F5F7" />
													<path d="M8.89392 14.7354C12.3835 13.1831 14.7105 12.1597 15.8748 11.6652C19.1992 10.2534 19.8899 10.0082 20.3402 10.0001C20.4392 9.9983 20.6606 10.0234 20.804 10.1422C20.9251 10.2425 20.9585 10.3781 20.9744 10.4732C20.9903 10.5683 21.0102 10.785 20.9944 10.9543C20.8143 12.887 20.0348 17.5769 19.6382 19.7415C19.4704 20.6574 19.14 20.9645 18.8201 20.9945C18.125 21.0599 17.5971 20.5255 16.9238 20.0749C15.8703 19.3697 15.2751 18.9308 14.2524 18.2427C13.0705 17.4475 13.8367 17.0104 14.5102 16.2961C14.6865 16.1092 17.7494 13.2647 17.8086 13.0067C17.8161 12.9744 17.8229 12.8541 17.7529 12.7906C17.683 12.7271 17.5796 12.7488 17.5051 12.7661C17.3994 12.7906 15.7164 13.9264 12.4559 16.1736C11.9781 16.5085 11.5454 16.6717 11.1577 16.6632C10.7303 16.6538 9.90817 16.4164 9.29697 16.2136C8.54732 15.9648 7.95151 15.8332 8.00339 15.4107C8.03041 15.1906 8.32726 14.9655 8.89392 14.7354Z" fill-rule="evenodd" clip-rule="evenodd" fill="#30A933" />
												</g>
												<defs>
													<clipPath id="clip0_2937_2783">
														<rect width="30" height="30" fill="white" />
													</clipPath>
												</defs>
											</svg>
											<span>Telegram</span>
										</a>
									</li>
									<li>
										<a href="https://max.ru/u/f9LHodD0cOKOdPFr_eXTS0xVjTJ6fN4a-nOu8KMN1Lv-2lbPB9h6MqmF0H8" target="_blank">
											<svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
												<g clip-path="url(#clip0_2937_2786)">
													<path d="M15 30C23.2843 30 30 23.2843 30 15C30 6.71573 23.2843 0 15 0C6.71573 0 0 6.71573 0 15C0 23.2843 6.71573 30 15 30Z" fill="#F5F5F7" />
													<path d="M14.7918 9.00847C11.2172 9.19589 8.8576 12.009 9.00668 15.5563C9.0718 17.109 9.69383 18.445 9.8412 19.9186C9.8789 20.3004 9.76923 20.7715 10.2079 20.9383C10.7477 21.1429 11.5754 20.799 12.0278 20.4844C12.182 20.3795 12.3294 20.2574 12.4425 20.1061C12.9103 20.4173 13.3541 20.7182 13.911 20.8523C16.3632 21.4421 19.0501 20.0923 20.2445 17.924C22.4893 13.8506 19.4545 8.7643 14.7918 9.00847ZM13.4038 17.5096C13.2102 17.661 13.0234 17.8673 12.8092 17.9859C12.499 18.1527 12.403 17.9791 12.2865 17.7039C11.9198 16.8287 11.8753 15.3379 12.0895 14.4214C12.3773 13.1748 13.3387 12.0778 14.6599 11.9608C15.9965 11.8422 17.2371 12.5231 17.7975 13.7525C19.0381 16.4883 15.8628 19.1896 13.4038 17.5114V17.5096Z" fill="#30A933" />
												</g>
												<defs>
													<clipPath id="clip0_2937_2786">
														<rect width="30" height="30" fill="white" />
													</clipPath>
												</defs>
											</svg>
											<span>Max</span>
										</a>
									</li>
								</ul>
								<a href="mailto:info@art-lichnost.ru" class="header-mail">info@art-lichnost.ru</a>
								<a href="tel:+78127010919" class="header-phone">+7 (812) 701-09-19</a>
							</div>
						</li>
						<!-- alert-open -->
						<li class="club"><a href="<?php echo esc_url($link_to_club); ?>" class="menu-link ">Клуб артличных родителей</a></li>
						<!-- <li><a href="#" class="menu-link menu-link-news">Лента <span class="count-news">(3)</span></a></li> -->
					</ul>
					<a href="<?php echo home_url('/catalog/'); ?>" class="select-program">Выбрать программу</a>
					<?php if (is_user_logged_in()) { ?>
						<div class="container-menu profile-btn">
							<button type="button" class="toggle-menu">
								<svg width="37" height="37" viewBox="0 0 37 37" fill="none" xmlns="http://www.w3.org/2000/svg">
									<rect width="37" height="37" rx="18.5" fill="white" />
									<path d="M22.3205 14.4085C22.3205 16.5186 20.6099 18.2292 18.4999 18.2292C16.3898 18.2292 14.6792 16.5186 14.6792 14.4085C14.6792 12.2985 16.3898 10.5879 18.4999 10.5879C20.6099 10.5879 22.3205 12.2985 22.3205 14.4085Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
									<path d="M10.8589 27.1441C10.8589 23.3235 14.2975 20.9355 18.5002 20.9355C22.7029 20.9355 26.1415 23.3235 26.1415 27.1441" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
								</svg>
								<span>Личный кабинет</span>
							</button>
							<ul class="menu-block">
								<li><button type="button" class="open-reset-password">Сменить пароль</button></li>
								<li>
									<a href="<?php echo esc_url(wp_logout_url(home_url('/'))); ?>" class="logout-link">
										Выйти
										<svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M4.875 11.375H2.70833C2.42102 11.375 2.14547 11.2609 1.9423 11.0577C1.73914 10.8545 1.625 10.579 1.625 10.2917V2.70833C1.625 2.42102 1.73914 2.14547 1.9423 1.9423C2.14547 1.73914 2.42102 1.625 2.70833 1.625H4.875" stroke-width="0.928571" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
											<path d="M8.66675 9.20866L11.3751 6.50033L8.66675 3.79199" stroke-width="0.928571" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
											<path d="M11.375 6.5H4.875" stroke-width="0.928571" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
										</svg>
									</a>
								</li>
							</ul>
						</div>
					<?php } ?>
					<div class="container-menu menu-btn">
						<button type="button" class="toggle-menu">
							<svg width="37" height="37" viewBox="0 0 37 37" fill="none" xmlns="http://www.w3.org/2000/svg">
								<rect width="37" height="37" rx="8" fill="#30A933" />
								<path d="M10 14H27" stroke-width="1.5" stroke-linecap="round" stroke="white" />
								<path d="M13 19L27 19" stroke-width="1.5" stroke-linecap="round" stroke="white" />
								<path d="M10 24L27 24" stroke-width="1.5" stroke-linecap="round" stroke="white" />
							</svg>
						</button>
						<ul class="menu-block">
							<a href="<?php echo home_url('/catalog/'); ?>" class="menu-link menu-link-program">Выбрать программу</a>
							<!-- <li><a href="#" class="menu-link menu-link-news">Лента <span class="count-news">(3)</span></a></li> -->
							<li><a href="<?php echo esc_url($link_to_club); ?>" class="menu-link">Клуб артличных <br>родителей</a></li>
						</ul>
					</div>
				</div>
			</div>
	<?php
		}
	}
	?>