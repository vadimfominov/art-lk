<?php

get_header();

$sales = isset($_GET['sales']) ? sanitize_text_field($_GET['sales']) : '';

$has_secure_id = isset($_GET['secure_id']) && sanitize_text_field(wp_unslash($_GET['secure_id'])) !== '';

if (!$has_secure_id && (is_user_logged_in() || $sales === 'access2027')):

?>

	<div class="wp-block-fv-filter-section" id="ВАШ_ANCHOR">
		<div class="wrapper">
			<h2>Все программы в одном месте</h2>
			<p>Выбирайте возраст, город и нужное направление.</p>
			<div class="container-filter" data-slug="career-camp">
				<div class="filter-section">
					<div class="btn-filter-wrapper filter-wrapper">
						<button aria-label="Фильтры" class="filter-title-btn">
							Фильтры
							<svg width="10" height="15" viewBox="0 0 10 15" fill="none" xmlns="http://www.w3.org/2000/svg">
								<g clip-path="url(#clip0_477_1427)">
									<path d="M1.91899 3.35701V0H1.08101V3.35701C0.769142 3.45545 0.495194 3.6607 0.300279 3.94196C0.105365 4.22321 0 4.5653 0 4.91687C0 5.26844 0.105365 5.61052 0.300279 5.89178C0.495194 6.17303 0.769142 6.37828 1.08101 6.47672V15H1.91899V6.47672C2.23086 6.37828 2.50481 6.17303 2.69972 5.89178C2.89464 5.61052 3 5.26844 3 4.91687C3 4.5653 2.89464 4.22321 2.69972 3.94196C2.50481 3.6607 2.23086 3.45545 1.91899 3.35701Z" fill="#848484" />
									<path d="M10 10.0831C9.99991 9.73137 9.89439 9.38914 9.6993 9.10786C9.50421 8.82658 9.23008 8.62144 8.9181 8.52328V0H8.0805V8.52328C7.76878 8.62172 7.49496 8.82697 7.30014 9.10822C7.10532 9.38948 7 9.73156 7 10.0831C7 10.4347 7.10532 10.7768 7.30014 11.058C7.49496 11.3393 7.76878 11.5445 8.0805 11.643V15H8.9181V11.643C9.23008 11.5448 9.50421 11.3397 9.6993 11.0584C9.89439 10.7771 9.99991 10.4349 10 10.0831Z" fill="#848484" />
								</g>
								<defs>
									<clipPath id="clip0_477_1427">
										<rect width="10" height="15" fill="white" />
									</clipPath>
								</defs>
							</svg>
						</button>
					</div>

					<div class="container-filter-items">
						<div class="title-filter">Фильтр</div>
						<!-- Направление -->
						<div class="programs-filter-wrapper filter-wrapper">
							<div class="filter-title">Направление</div>
							<div class="filter-items filter-items-no-group">
								<div class="program-filter-item filter-item">
									<label class="checkbox">
										<input type="checkbox" name="program" data-program="career-camp" checked />
										<span class="title">Лагерь профессий</span>
									</label>
								</div>
								<div class="program-filter-item filter-item">
									<label class="checkbox">
										<input type="checkbox" name="program" data-program="art-community" checked />
										<span class="title">Сообщество подростков</span>
									</label>
								</div>
								<div class="program-filter-item filter-item">
									<label class="checkbox">
										<input type="checkbox" name="program" data-program="skills-academy" checked />
										<span class="title">Академия навыков</span>
									</label>
								</div>

								<!-- <div class="program-filter-item filter-item">
									<label class="checkbox">
										<input type="checkbox" name="program" data-program="travel-by-city" />
										<span class="title">Узнать город</span>
									</label>
								</div>
								
								<div class="program-filter-item filter-item">
									<label class="checkbox">
										<input type="checkbox" name="program" data-program="skills-courses" />
										<span class="title">Курсы навыков</span>
									</label>
								</div>
								<div class="program-filter-item filter-item">
									<label class="checkbox">
										<input type="checkbox" name="program" data-program="parent-wednesdays" />
										<span class="title">Родительские среды</span>
									</label>
								</div> -->
							</div>
						</div>

						<!-- Выбор города -->
						<div class="city-filter-wrapper filter-wrapper">
							<div class="filter-title">Выбор города</div>
							<div class="filter-items filter-items-group">
								<div class="city-filter-item filter-item">
									<label class="checkbox">
										<input type="checkbox" name="city" data-city="all" checked />
										<span class="title">Все города</span>
									</label>
								</div>
								<div class="city-filter-item filter-item">
									<label class="checkbox">
										<input type="checkbox" name="city" data-city="Москва" />
										<span class="title">Москва</span>
									</label>
								</div>
								<div class="city-filter-item filter-item">
									<label class="checkbox">
										<input type="checkbox" name="city" data-city="Санкт-Петербург" />
										<span class="title">Санкт-Петербург</span>
									</label>
								</div>
							</div>
						</div>

						<!-- Возраст ребенка -->
						<div class="age-filter-wrapper filter-wrapper">
							<div class="filter-title">Возраст ребенка</div>
							<div class="filter-items filter-items-group">
								<div class="age-filter-item filter-item">
									<label class="checkbox">
										<input type="checkbox" name="age" data-age="all" checked />
										<span class="title">Любой возраст</span>
									</label>
								</div>
								<div class="age-filter-item filter-item">
									<label class="checkbox">
										<input type="checkbox" name="age" data-age="7,8" />
										<span class="title">7-8 лет</span>
									</label>
								</div>
								<div class="age-filter-item filter-item">
									<label class="checkbox">
										<input type="checkbox" name="age" data-age="8,9,10" />
										<span class="title">8-10 лет</span>
									</label>
								</div>
								<div class="age-filter-item filter-item">
									<label class="checkbox">
										<input type="checkbox" name="age" data-age="11,12,13" />
										<span class="title">11-13 лет</span>
									</label>
								</div>
								<div class="age-filter-item filter-item">
									<label class="checkbox">
										<input type="checkbox" name="age" data-age="14,15,16" />
										<span class="title">14-16 лет</span>
									</label>
								</div>
							</div>
						</div>

						<!-- Сезон -->
						<div class="season-filter-wrapper filter-wrapper">
							<div class="filter-title">Сезон</div>
							<div class="filter-items filter-items-group">
								<div class="season-filter-item filter-item">
									<label class="checkbox">
										<input type="checkbox" name="season" data-season="all" checked />
										<span class="title">Все сезоны</span>
									</label>
								</div>
								<div class="season-filter-item filter-item">
									<label class="checkbox">
										<input type="checkbox" name="season" data-season="Весна" />
										<span class="title">Весна</span>
									</label>
								</div>
								<div class="season-filter-item filter-item">
									<label class="checkbox">
										<input type="checkbox" name="season" data-season="Лето" />
										<span class="title">Лето</span>
									</label>
								</div>
								<div class="season-filter-item filter-item">
									<label class="checkbox">
										<input type="checkbox" name="season" data-season="Осень" />
										<span class="title">Осень</span>
									</label>
								</div>
								<div class="season-filter-item filter-item">
									<label class="checkbox">
										<input type="checkbox" name="season" data-season="Зима" />
										<span class="title">Зима</span>
									</label>
								</div>
							</div>
						</div>

						<!-- Смена -->
						<div class="shift-filter-wrapper filter-wrapper disabled">
							<div class="filter-title">Смена</div>
							<div class="filter-items filter-items-group">
								<div class="shift-filter-item filter-item">
									<label class="checkbox">
										<input type="checkbox" name="shift" data-shift="all" checked />
										<span class="title">Все смены</span>
									</label>
								</div>
								<div class="shift-filter-item filter-item">
									<label class="checkbox">
										<input type="checkbox" name="shift" data-shift="1 смена" />
										<span class="title">1 смена</span>
									</label>
								</div>
								<div class="shift-filter-item filter-item">
									<label class="checkbox">
										<input type="checkbox" name="shift" data-shift="2 смена" />
										<span class="title">2 смена</span>
									</label>
								</div>
								<div class="shift-filter-item filter-item">
									<label class="checkbox">
										<input type="checkbox" name="shift" data-shift="3 смена" />
										<span class="title">3 смена</span>
									</label>
								</div>
								<div class="shift-filter-item filter-item">
									<label class="checkbox">
										<input type="checkbox" name="shift" data-shift="4 смена" />
										<span class="title">4 смена</span>
									</label>
								</div>
							</div>
						</div>

					</div>
				</div>
				<div class="result-content-filter">
					<div id="filtered-posts-container"></div>
					<div id="pagination"></div>
				</div>
			</div>
		</div>
	</div>

	<?php if (is_user_logged_in()) : ?>
		<div class="modal reserv-modal">
			<form class="modal-content">

				<button type="button" class="close-modal">
					<svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M10.5 3.5L3.5 10.5" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
						<path d="M3.5 3.5L10.5 10.5" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
					</svg>
				</button>

				<div class="title-modal">Выберите ребёнка</div>

				<div id="childrens" class="list-childrens"></div>
				<div class="city-checkbox">
					<label class="checkbox">
						<input type="radio" name="city" value="Москва" aria-label="Москва" checked>
						<span class="title">Москва</span>
					</label>
					<label class="checkbox">
						<input type="radio" name="city" value="Санкт-Петербург" aria-label="Санкт-Петербург">
						<span class="title">Санкт-Петербург</span>
					</label>
				</div>

				<div class="group-btn">
					<span class="title">Как вам удобнее, чтобы мы с вами связались?</span>
					<div class="city-checkbox">
						<label class="checkbox">
							<input type="radio" name="type_communication" value="Телефон" aria-label="Телефон" checked>
							<span class="title">Телефон</span>
						</label>
						<label class="checkbox">
							<input type="radio" name="type_communication" value="Telegram" aria-label="Telegram">
							<span class="title">Telegram</span>
						</label>
						<label class="checkbox">
							<input type="radio" name="type_communication" value="MAX" aria-label="MAX">
							<span class="title">MAX</span>
						</label>
						<label class="checkbox">
							<input type="radio" name="type_communication" value="Почта" aria-label="Почта">
							<span class="title">Почта</span>
						</label>
					</div>
					<div class="telegram-field">
						<input
							type="text"
							name="telegramUsername"
							aria-label="Username в Telegram"
							placeholder="Ваш username в Telegram (@username)">
					</div>
				</div>


				<?php
				$child_id = !empty($_GET['child_id']) ? $_GET['child_id'] : '';
				?>
				<button type="button" id="create-reserv" class="green-btn" data-child-id="<?php echo $child_id; ?>">Отправить заявку</button>

			</form>
		</div>

	<?php else : ?>
		<?php get_template_part('template-parts/modals/reserv-modal-steps'); ?>
	<?php endif; ?>
	<style>
		.group-btn {
			display: flex;
			flex-direction: column;
			gap: 10px;
			margin-bottom: 10px;
		}

		.group-btn .city-checkbox .checkbox {
			margin-bottom: 0;
		}

		.telegram-field {
			display: none;
		}

		.telegram-field.active {
			display: block;
		}

		.telegram-field input[type=text] {
			width: 100%;
		}

		.group-btn .city-checkbox .title {
			height: auto;
		}
	</style>

	<script>
		document.addEventListener('change', function(e) {
			if (!e.target.matches('input[name="type_communication"]')) return;

			const form = e.target.closest('form');
			const field = form.querySelector('.telegram-field');
			if (!field) return;

			const input = field.querySelector('input');
			const isTelegram = e.target.value === 'Telegram';

			field.classList.toggle('active', isTelegram);
			input.required = isTelegram; // обязательное только когда видно
			if (!isTelegram) input.value = ''; // очищаем, если выбрали другой способ
		});
	</script>

<?php

endif;

get_footer();

?>