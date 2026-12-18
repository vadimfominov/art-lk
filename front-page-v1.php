<?php

get_header();

if (is_user_logged_in()):

	$user_id = get_current_user_id();
	$bitrix_user_id = !empty(get_user_meta($user_id, 'bitrix_user_id', true)) ? get_user_meta($user_id, 'bitrix_user_id', true) : '';

	$parent_info = !empty($bitrix_user_id) ? get_bitrix_parents_info($bitrix_user_id) : '';
	$children_ids = $parent_info['UF_CRM_1671641737'] ?? [];

	$children_info = !empty($children_ids) ? get_bitrix_children_info($children_ids) : [];

	// dump_log($parent_info);
	// dump_log($children_info);

	$parentName = !empty($parent_info) ? ', ' . $parent_info['NAME'] . ' ' . $parent_info['SECOND_NAME'] . '!' : '';
	$childCount = count($children_ids);

?>

	<div class="container-lk">

		<!-- ЭТУ ЧАСТЬ КОДА УДАЛИЛ START -->
		<div class="wrapper first-page active">
			<h1 class="title-page">Здравствуйте<?php echo $parentName; ?></h1>
			<p class="more-club">Вы состоите в Клубе артличных родителей. <a href="#">Подробнее</a></p>
			<p class="child-page-title">Ваши дети · <?php echo $childCount; ?></p>

			<div class="container-child">
				<?php
				// 1. Получаем все сделки для всех детей (делаем это ОДИН раз до цикла, чтобы не нагружать сервер)
				$deals_info = get_bitrix_deals_by_contacts($children_ids);
				$all_programs = [];

				if (!empty($children_info)) {
					foreach ($children_info as $child) {

						$name = esc_html($child['NAME'] . ' ' . $child['LAST_NAME']);

						// Для поиска в TITLE используем формат "Фамилия Имя", как вы указали
						$search_name = trim($child['LAST_NAME'] . ' ' . $child['NAME']);

						$birthdate_raw = $child['BIRTHDATE'] ?? '';
						$birthdate_formatted = 'Не указана';

						if (!empty($birthdate_raw)) {
							$date = new DateTime($birthdate_raw);
							$birthdate_formatted = $date->format('d.m.Y');
						}

						// 2. Ищем сделки конкретно для этого ребенка
						$child_shifts = [];

						if (!empty($deals_info)) {
							foreach ($deals_info as $key => $deal) {
								$title = $deal['TITLE'] ?? '';
								// Проверяем, есть ли ФИО ребенка в названии сделки
								if (strpos($title, $search_name) !== false) {
									// Извлекаем название смены, удаляя имя ребенка из TITLE
									$shift_name = trim(str_replace($search_name, '', $title));

									// Если после удаления имени ничего не осталось, значит это не сделка на смену
									if (empty($shift_name)) {
										continue;
									}

									// 3. Форматируем даты
									$begin_date = $deal['BEGINDATE'] ?? '';
									$close_date = $deal['CLOSEDATE'] ?? '';
									$formatted_dates = '';

									if ($begin_date && $close_date) {
										$begin = new DateTime($begin_date);
										$close = new DateTime($close_date);

										// Если год начала и конца совпадают, второй год можно не писать (по желанию)
										// Но судя по вашему примеру "01.06 – 14.06.2026", год пишется в конце.
										$formatted_dates = $begin->format('d.m') . ' – ' . $close->format('d.m.Y');
									}

									// Добавляем смену в массив для этого ребенка
									$child_shifts[] = [
										'child_id'	  	=> $child['ID'],
										'program_id'	=> $deal['ID'],
										'dashboard_id' => $deal['UF_CRM_1671636868'],
										'title' 			=> $shift_name,
										'dates' 			=> $formatted_dates,
										'stage' 			=> $deal['STAGE_ID'] ?? ''
									];

									$all_programs[$key] = [
										'program_id'	=> $deal['ID'],
										'child_id'	  	=> $child['ID'],
										'dashboard_id' => $deal['UF_CRM_1671636868'],
										'title' 			=> $shift_name
									];
								}
							}
						}



				?>
						<div class="item-lk item-child">
							<div class="top-section">
								<div class="top">
									<div class="icon"><?php echo userBoy(); ?></div>
									<div class="info">
										<p><?php echo $name; ?></p>
										<span>дата рождения <?php echo $birthdate_formatted; ?></span>
									</div>
								</div>
								<p class="center">Персональные данные в личном кабинете не редактируются</p>
							</div>
							<?php
							if (!empty($child_shifts)): ?>
								<p class="bottom">Выберите смену, чтобы перейти к оплате, документам и трансферу</p>
								<div class="list-camp">

									<?php

									foreach ($child_shifts as $shift): ?>
										<?php

										// Вызываем вашу функцию itemCamp
										// 4-й параметр 'load' передаем по умолчанию
										echo itemCamp(
											esc_html($shift['title']),
											esc_html($shift['dates']),
											'ok',
											'load',
											esc_html($shift['child_id']),
											esc_html($shift['program_id']),
											esc_html($shift['dashboard_id'])
										);
										?>
									<?php endforeach; ?>

								</div>
							<?php else: ?>
								<!-- Вывод заглушки, если смен нет -->
								<div class="no-active-programm">
									<p>Нет активных программ</p>
									<a href="<?php echo home_url('/catalog/'); ?>">Забронировать программу</a>
								</div>
							<?php endif; ?>
						</div>
				<?php
					}
				}

				$all_programs = array_values($all_programs);

				?>
			</div>
			<div class="item-lk bottom-info-text">
				<p>Некорректные данные? Позвоните нам — поправим в базе.</p>
				<a href="tel:+7 (812) 000-00-00">+7 (812) 000-00-00</a>
			</div>
		</div>
		<!-- ЭТУ ЧАСТЬ КОДА УДАЛИЛ END -->

		<div class="wrapper second-page">
			<div class="custom-dropdown-box">
				<div class="custom-dropdown custom-dropdown-tab">
					<div class="dropdown-title">Ребёнок:</div>
					<div class="dropdown-options">
						<?php
						if (!empty($children_info)) {
							foreach ($children_info as $child) {
								$name = esc_html($child['NAME'] . ' ' . $child['LAST_NAME']);
						?>
								<div class="dropdown-option tab-item" data-value="<?php echo $name ?>" data-child-id="<?php echo $child['ID']; ?>">
									<span class="title-element"><?php echo $name ?></span>
								</div>
						<?php }
						} ?>
					</div>

					<div class="dropdown-selected" data-placeholder="child 1">
						<span class="selected-text">child 1</span>
						<span class="dropdown-arrow" style="transform: rotate(0deg);">
							<svg width="7" height="5" viewBox="0 0 7 5" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M3.46411 4.5L8.97647e-06 -1.75695e-07L6.92821 4.29987e-07L3.46411 4.5Z" fill="#535353" />
							</svg>
						</span>
					</div>

					<input type="hidden" value="child 1">
				</div>

				<div class="custom-dropdown custom-dropdown-tab">
					<div class="dropdown-title">Программа:</div>
					<div class="dropdown-options">
						<div class="dropdown-option load-program tab-item" data-value="Тест для чат-бота 2" data-child-id="32470" data-dashboard-id="742" data-program-id="39809">
							<span class="title-element">Тест для чат-бота 2</span>
						</div>
						<?php

						foreach ($all_programs as $program) { ?>
							<div
								class="dropdown-option load-program tab-item active"
								data-value="<?php echo $program['title']; ?>"
								data-child-id="<?php echo $program['child_id']; ?>"
								data-dashboard-id="<?php echo $program['dashboard_id']; ?>"
								data-program-id="<?php echo $program['program_id']; ?>">
								<span class="title-element"><?php echo $program['title']; ?></span>
							</div>
						<?php } ?>


					</div>

					<div class="dropdown-selected" data-placeholder="Летняя смена I · 01.06–14.06">
						<span class="selected-text">Летняя смена I · 01.06–14.06</span>
						<span class="dropdown-arrow" style="transform: rotate(0deg);">
							<svg width="7" height="5" viewBox="0 0 7 5" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M3.46411 4.5L8.97647e-06 -1.75695e-07L6.92821 4.29987e-07L3.46411 4.5Z" fill="#535353" />
							</svg>
						</span>
					</div>

					<input type="hidden" value="Летняя смена I · 01.06–14.06">

				</div>
			</div>

			<div id="root" class="container-list">

				<div class="item-list first-item-list">

					<div class="first-item-block">
						<div class="status-block">
							<div class="status ok">
								<?php echo iconOk(); ?>
								Путёвка забронирована
							</div>
						</div>
						<div class="top-block-camp">
							<div class="title-camp">Профессия: спецназ · Летняя смена I</div>
							<div class="description-camp">Золотая долина, Санкт-Петербург</div>
						</div>
					</div>

					<ul class="list-info">
						<li>
							<span class="title-list-info">Заезд</span>
							<span class="result-list-info">01.06.2026</span>
						</li>
						<li>
							<span class="title-list-info">Выезд</span>
							<span class="result-list-info">14.06.2026</span>
						</li>
						<li>
							<span class="title-list-info">Смена</span>
							<span class="result-list-info">Летняя смена I</span>
						</li>
						<li>
							<span class="title-list-info">Ребёнок</span>
							<span class="result-list-info">Пупкин Вася, 12 лет</span>
						</li>
					</ul>
					<ul class="more-info-list">
						<li>
							<span class="title-more-info">Оплата</span>
							<span class="result-more-info">Ожидает предоплату</span>
						</li>
						<li>
							<span class="title-more-info">Сертификат</span>
							<span class="result-more-info">—</span>
						</li>
						<li>
							<span class="title-more-info">Документы</span>
							<span class="result-more-info">—</span>
						</li>
					</ul>

				</div>

				<!-- ОПЛАТА -->
				<div class="item-list item-list-click payment-item-list active">
					<div class="click-toggle-block item-title-block">
						<div class="status-block">
							<div class="status error">
								<?php echo iconError(); ?>
								Незавершённое действие
							</div>
						</div>
						<div class="item-title-camp">
							<span class="item-icon">
								<svg class="plus" width="7" height="7" viewBox="0 0 7 7" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M2.47809 6.2998V-0.00019598H3.97609V6.2998H2.47809ZM8.79765e-05 3.8498V2.4498H6.45409V3.8498H8.79765e-05Z" fill="#535353" />
								</svg>
								<svg class="minus" width="8" height="2" viewBox="0 0 8 2" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M0.75 0.75H7.25" stroke-width="1.5" stroke-linecap="round" stroke="#535353" />
								</svg>
							</span>
							Оплата
						</div>
						<div class="description-camp">Чтобы открыть документы, трансфер и пожелания, внесите предоплату.</div>
					</div>
					<div class="container-toggle-block payment-step-list">
						<div class="first-step-payment">
							<div class="top-info-block">
								<div class="left-block">
									<div class="title">1. Предоплата</div>
									<div class="descr">Сумма: 15 000 ₽ · Оплатить до 15.03.2026</div>
								</div>
								<div class="right-block">
									<div class="light-status load">Не оплачено</div>
									<div class="light-status ok">
										<svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M7.0493 0.5L2.82394 4.72958L0.5 1.97887" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
										</svg>
										Оплачено
									</div>
									<div class="pay-block">
										<button type="button" class="green-btn pay-first-step ">Оплатить</button>
										<p>Внося предоплату, вы соглашаетесь с условиями <a href="#">договора оферты</a></p>
									</div>
								</div>
							</div>
							<div class="sertif-block first-sertif-block">
								<div class="title">Будете ли вы использовать сертификат для оплаты части путёвки?</div>
								<div class="descr">От ответа зависит сумма второй части оплаты. Ответ сохраняется в сделке.</div>
								<div class="container-btn-block">
									<button type="button" class="green-btn on-sertif">Да, будет сертификат</button>
									<button type="button" class="white-btn off-sertif">Нет, без сертификата</button>
								</div>
							</div>
							<div class="sertif-block second-sertif-block">
								<div class="label-block error label-sertif">Не предоставлен</div>
								<div class="title">Сертификат</div>
								<div class="descr"><b>Предоставьте сертификат в офис <span>до 20.05.2026.</span></b> Иначе будет выставлена доплата вместо сертификата.</div>
							</div>
							<div class="sertif-block third-sertif-block">
								<div class="label-block label-sertif">
									<svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M7.0493 0.5L2.82394 4.72958L0.5 1.97887" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
									</svg>
									Предоставлен
								</div>
								<div class="title">Сертификат</div>
								<div class="descr">Сертификат принят в офисе. Доплата не требуется.</div>
							</div>

						</div>
						<div class="second-step-payment">
							<div class="top-info-block">
								<div class="left-block">
									<div class="title">2. Вторая часть оплаты</div>
									<div class="descr">Появится после предыдущей оплаты</div>
									<div class="descr">Сумма: 35 000 ₽ · Оплатить до 15.03.2026</div>
								</div>
								<div class="right-block">
									<div class="light-status load">Не оплачено</div>
									<div class="light-status ok">
										<svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M7.0493 0.5L2.82394 4.72958L0.5 1.97887" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
										</svg>
										Оплачено
									</div>
									<div class="pay-block">
										<button type="button" class="green-btn pay-first-step ">Оплатить</button>
										<p>Внося предоплату, вы соглашаетесь с условиями <a href="#">договора оферты</a></p>
									</div>
								</div>
							</div>

							<div class="sertif-block third-sertif-block deadline-has">
								<div class="label-block error label-sertif">Не предоставлен</div>
								<div class="title">Сертификат</div>
								<div class="descr">Срок подачи сертификата (20.05.2026) прошёл. Менеджер выставил доплату вместо сертификата — см. часть 3.</div>
							</div>
							<div class="done-payment">
								<div class="label-done-payment">Выполнено</div>
								<div class="title">Оплачено всего: 35 000 ₽ · этап «Путёвка полностью оплачена»</div>
							</div>
						</div>
						<div class="third-step-payment last-step-payment ">
							<div class="top-info-block">
								<div class="left-block">
									<div class="title">3. Доплата вместо сертификата</div>
									<div class="descr">Появится после предыдущей оплаты</div>
									<div class="descr">Сумма: 15 000 ₽ · Оплатить до 15.03.2026</div>
								</div>
								<div class="right-block">
									<div class="light-status load">Не оплачено</div>
									<div class="light-status ok">
										<svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M7.0493 0.5L2.82394 4.72958L0.5 1.97887" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
										</svg>
										Оплачено
									</div>
									<div class="pay-block">
										<button type="button" class="green-btn pay-first-step ">Оплатить</button>
										<p>Внося предоплату, вы соглашаетесь с условиями <a href="#">договора оферты</a></p>
									</div>
								</div>
							</div>

							<div class="done-payment">
								<div class="label-done-payment">Выполнено</div>
								<div class="title">Оплачено всего: 35 000 ₽ · этап «Путёвка полностью оплачена»</div>
							</div>
						</div>
					</div>
				</div>

				<!-- locked-block класс для того, чтоб показать заблокированные блок -->
				<!-- ДОКУМЕНТЫ -->
				<div class="item-list item-list-click document-item-list">
					<div class="click-toggle-block item-title-block">
						<div class="status-block">
							<div class="status error">
								<?php echo iconError(); ?>
								Незавершённое действие
							</div>
						</div>
						<div class="item-title-camp">
							<span class="item-icon">
								<svg class="lock" width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M2.91667 6.41699H11.0833C11.7277 6.41699 12.25 6.93933 12.25 7.58366V11.667C12.25 12.3113 11.7277 12.8337 11.0833 12.8337H2.91667C2.27233 12.8337 1.75 12.3113 1.75 11.667V7.58366C1.75 6.93933 2.27233 6.41699 2.91667 6.41699Z" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
									<path d="M4.08325 6.41699V4.08366C4.08325 3.31011 4.39054 2.56825 4.93752 2.02126C5.48451 1.47428 6.22637 1.16699 6.99992 1.16699C7.77347 1.16699 8.51533 1.47428 9.06231 2.02126C9.60929 2.56825 9.91659 3.31011 9.91659 4.08366V6.41699" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
								</svg>
								<svg class="plus" width="7" height="7" viewBox="0 0 7 7" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M2.47809 6.2998V-0.00019598H3.97609V6.2998H2.47809ZM8.79765e-05 3.8498V2.4498H6.45409V3.8498H8.79765e-05Z" fill="#535353" />
								</svg>
								<svg class="minus" width="8" height="2" viewBox="0 0 8 2" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M0.75 0.75H7.25" stroke-width="1.5" stroke-linecap="round" stroke="#535353" />
								</svg>
							</span>
							Документы
						</div>
						<div class="description-camp first-description-camp">доступно после предоплаты</div>
						<div class="description-camp second-description-camp">Не заполнено</div>
					</div>
					<div class="container-toggle-block container-document">
						<div class="item-doc ">
							<div class="click-toggle-doc">
								<div class="status-block"></div>
								<div class="top-block-doc">
									<div class="title-doc toggle-title-doc">
										<span class="item-icon">
											<svg class="plus" width="7" height="7" viewBox="0 0 7 7" fill="none" xmlns="http://www.w3.org/2000/svg">
												<path d="M2.47809 6.2998V-0.00019598H3.97609V6.2998H2.47809ZM8.79765e-05 3.8498V2.4498H6.45409V3.8498H8.79765e-05Z" fill="#535353" />
											</svg>
											<svg class="minus" width="8" height="2" viewBox="0 0 8 2" fill="none" xmlns="http://www.w3.org/2000/svg">
												<path d="M0.75 0.75H7.25" stroke-width="1.5" stroke-linecap="round" stroke="#535353" />
											</svg>
										</span>
										Договор-оферта
									</div>
								</div>
							</div>
							<div class="container-toggle-doc content-doc">
								<div class="ttl">Договор-оферта</div>
								<div class="dscr">Ссылка на сайт, акцепт — оплатой предоплаты</div>
								<a href="#" target="_blank" class="lnk">Открыть</a>
							</div>
						</div>
						<div class="item-doc ">
							<div class="click-toggle-doc">
								<div class="status-block">
									<div class="status error">
										<?php echo iconError(); ?>
										Незавершённое действие
									</div>
									<div class="description-doc">предоставить до 20.05.2026</div>
								</div>
								<div class="top-block-doc">
									<div class="title-doc toggle-title-doc">
										<span class="item-icon">
											<svg class="plus" width="7" height="7" viewBox="0 0 7 7" fill="none" xmlns="http://www.w3.org/2000/svg">
												<path d="M2.47809 6.2998V-0.00019598H3.97609V6.2998H2.47809ZM8.79765e-05 3.8498V2.4498H6.45409V3.8498H8.79765e-05Z" fill="#535353" />
											</svg>
											<svg class="minus" width="8" height="2" viewBox="0 0 8 2" fill="none" xmlns="http://www.w3.org/2000/svg">
												<path d="M0.75 0.75H7.25" stroke-width="1.5" stroke-linecap="round" stroke="#535353" />
											</svg>
										</span>
										Документы ребёнка
									</div>
									<div class="description-doc">предоставить до 20.05.2026</div>
								</div>
							</div>
							<div class="container-toggle-doc container-list-doc">
								<div class="item-list-doc">
									<div class="item-block-doc">
										<div class="title-item-doc">Свидетельство о рождении</div>
										<div class="description-item-doc">JPEG или PDF, до 10 МБ</div>
									</div>
									<div class="error-span">Файл «свидетельство.docx» не загружен: принимаем только JPEG и PDF.</div>
									<div class="label-btn-block">
										<div class="label-block">
											<svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
												<path d="M7.0493 0.5L2.82394 4.72958L0.5 1.97887" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
											</svg>
											Подтверждено
										</div>
										<button type="button" class="green-btn">Загрузить</button>
									</div>
								</div>
								<div class="item-list-doc">
									<div class="item-block-doc">
										<div class="title-item-doc">Полис ОМС — 1 сторона</div>
										<div class="description-item-doc">Подтверждён 13.05.2026</div>
									</div>
									<div class="label-btn-block">
										<div class="label-block">
											<svg width="9" height="9" viewBox="0 0 9 9" fill="none" xmlns="http://www.w3.org/2000/svg">
												<path d="M8.625 1.5V3.75H6.375" stroke-width="0.75" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
												<path d="M0.375 7.5V5.25H2.625" stroke-width="0.75" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
												<path d="M1.31625 3.37411C1.50644 2.83666 1.82967 2.35614 2.2558 1.97739C2.68193 1.59865 3.19705 1.33402 3.75311 1.20821C4.30917 1.08239 4.88803 1.09949 5.4357 1.2579C5.98336 1.41632 6.48197 1.71088 6.885 2.11411L8.625 3.74911M0.375 5.24911L2.115 6.88411C2.51803 7.28735 3.01664 7.58191 3.5643 7.74032C4.11197 7.89874 4.69083 7.91583 5.24689 7.79002C5.80295 7.6642 6.31807 7.39957 6.7442 7.02083C7.17033 6.64209 7.49356 6.16157 7.68375 5.62411" stroke-width="0.75" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
											</svg>
											В обработке
										</div>
										<!-- <button type="button" class="green-btn">Загрузить</button> -->
									</div>
								</div>
								<div class="item-list-doc">
									<div class="item-block-doc">
										<div class="title-item-doc">Полис ОМС —2 сторона</div>
										<div class="description-item-doc">Нечитаемый скан. Загрузите снова</div>
									</div>
									<div class="label-btn-block">
										<div class="label-block">
											<svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
												<path d="M7.0493 0.5L2.82394 4.72958L0.5 1.97887" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
											</svg>
											Подтверждено
										</div>
										<button type="button" class="green-btn">Загрузить</button>
									</div>
								</div>
							</div>
						</div>
						<div class="item-doc">
							<div class="click-toggle-doc">
								<div class="status-block">
									<div class="status load">
										<?php echo iconLoad(); ?>
										В обработке
									</div>
									<div class="description-doc">предоставить до 20.05.2026</div>
								</div>
								<div class="top-block-doc">
									<div class="title-doc toggle-title-doc">
										<span class="item-icon">
											<svg class="plus" width="7" height="7" viewBox="0 0 7 7" fill="none" xmlns="http://www.w3.org/2000/svg">
												<path d="M2.47809 6.2998V-0.00019598H3.97609V6.2998H2.47809ZM8.79765e-05 3.8498V2.4498H6.45409V3.8498H8.79765e-05Z" fill="#535353" />
											</svg>
											<svg class="minus" width="8" height="2" viewBox="0 0 8 2" fill="none" xmlns="http://www.w3.org/2000/svg">
												<path d="M0.75 0.75H7.25" stroke-width="1.5" stroke-linecap="round" stroke="#535353" />
											</svg>
										</span>
										Анкеты и согласия
									</div>
									<div class="description-doc">предоставить до 20.05.2026</div>
								</div>
							</div>
							<div class="container-toggle-doc">
								<button type="button" class="green-btn enter-details">Заполнить данные</button>
							</div>
						</div>
						<div class="item-doc ">
							<div class="click-toggle-doc">
								<div class="status-block">
									<!-- <div class="status error">
										<?php echo iconError(); ?>
										Незавершённое действие
									</div> -->
									<div class="description-doc">скачать до 01.06.2026</div>
								</div>
								<div class="top-block-doc">
									<div class="title-doc toggle-title-doc">
										<span class="item-icon">
											<svg class="plus" width="7" height="7" viewBox="0 0 7 7" fill="none" xmlns="http://www.w3.org/2000/svg">
												<path d="M2.47809 6.2998V-0.00019598H3.97609V6.2998H2.47809ZM8.79765e-05 3.8498V2.4498H6.45409V3.8498H8.79765e-05Z" fill="#535353" />
											</svg>
											<svg class="minus" width="8" height="2" viewBox="0 0 8 2" fill="none" xmlns="http://www.w3.org/2000/svg">
												<path d="M0.75 0.75H7.25" stroke-width="1.5" stroke-linecap="round" stroke="#535353" />
											</svg>
										</span>
										Документы для компенсации
									</div>
									<div class="description-doc">скачать до 01.06.2026</div>
								</div>
							</div>
							<div class="container-toggle-doc content-doc">
								<div class="dscr">Для компенсации от работодателя: лицензии лагеря и договор, подписанный двумя сторонами.</div>
								<div class="container-link">
									<a href="#" target="_blank" class="lnk">Скачать лицензии</a>
									<a href="#" target="_blank" class="lnk">Оформить договор для компенсации</a>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- ТРАНСФЕР -->
				<div class="item-list item-list-click transfer-item-list locked-block">
					<div class="item-title-block">
						<div class="item-title-camp">
							<span class="item-icon">
								<svg class="lock" width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M2.91667 6.41699H11.0833C11.7277 6.41699 12.25 6.93933 12.25 7.58366V11.667C12.25 12.3113 11.7277 12.8337 11.0833 12.8337H2.91667C2.27233 12.8337 1.75 12.3113 1.75 11.667V7.58366C1.75 6.93933 2.27233 6.41699 2.91667 6.41699Z" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
									<path d="M4.08325 6.41699V4.08366C4.08325 3.31011 4.39054 2.56825 4.93752 2.02126C5.48451 1.47428 6.22637 1.16699 6.99992 1.16699C7.77347 1.16699 8.51533 1.47428 9.06231 2.02126C9.60929 2.56825 9.91659 3.31011 9.91659 4.08366V6.41699" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
								</svg>
								<svg class="plus" width="7" height="7" viewBox="0 0 7 7" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M2.47809 6.2998V-0.00019598H3.97609V6.2998H2.47809ZM8.79765e-05 3.8498V2.4498H6.45409V3.8498H8.79765e-05Z" fill="#535353" />
								</svg>
								<svg class="minus" width="8" height="2" viewBox="0 0 8 2" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M0.75 0.75H7.25" stroke-width="1.5" stroke-linecap="round" stroke="#535353" />
								</svg>
							</span>
							Трансфер
						</div>
						<div class="description-camp first-description-camp">доступно после предоплаты</div>
						<div class="description-camp second-description-camp">Не заполнено</div>
					</div>
				</div>

				<!-- ПОЖЕЛАНИЯ ПО РАССЕЛЕНИЮ -->
				<div class="item-list item-list-click wishes-item-list locked-block">
					<div class="item-title-block">
						<div class="item-title-camp">
							<span class="item-icon">
								<svg class="lock" width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M2.91667 6.41699H11.0833C11.7277 6.41699 12.25 6.93933 12.25 7.58366V11.667C12.25 12.3113 11.7277 12.8337 11.0833 12.8337H2.91667C2.27233 12.8337 1.75 12.3113 1.75 11.667V7.58366C1.75 6.93933 2.27233 6.41699 2.91667 6.41699Z" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
									<path d="M4.08325 6.41699V4.08366C4.08325 3.31011 4.39054 2.56825 4.93752 2.02126C5.48451 1.47428 6.22637 1.16699 6.99992 1.16699C7.77347 1.16699 8.51533 1.47428 9.06231 2.02126C9.60929 2.56825 9.91659 3.31011 9.91659 4.08366V6.41699" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
								</svg>
								<svg class="plus" width="7" height="7" viewBox="0 0 7 7" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M2.47809 6.2998V-0.00019598H3.97609V6.2998H2.47809ZM8.79765e-05 3.8498V2.4498H6.45409V3.8498H8.79765e-05Z" fill="#535353" />
								</svg>
								<svg class="minus" width="8" height="2" viewBox="0 0 8 2" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M0.75 0.75H7.25" stroke-width="1.5" stroke-linecap="round" stroke="#535353" />
								</svg>
							</span>
							Пожелания по расселению
						</div>
						<div class="description-camp first-description-camp">доступно после предоплаты</div>
						<div class="description-camp second-description-camp">Не заполнено</div>
					</div>
				</div>

			</div>

		</div>

	</div>

<?php

endif;

get_footer();

?>