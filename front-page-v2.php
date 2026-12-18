<?php

get_header();

if (is_user_logged_in()):

	$user_id = get_current_user_id();
	$bitrix_user_id = !empty(get_user_meta($user_id, 'bitrix_user_id', true)) ? get_user_meta($user_id, 'bitrix_user_id', true) : '';
	$parent_info = !empty($bitrix_user_id) ? get_bitrix_parents_info($bitrix_user_id) : '';
	$children_ids = $parent_info['UF_CRM_1671641737'] ?? [];
	$children_info = !empty($children_ids) ? get_bitrix_children_info($children_ids) : [];
	$parentName = !empty($parent_info) ? ', ' . $parent_info['NAME'] . ' ' . $parent_info['SECOND_NAME'] . '!' : '';
	$childCount = count($children_ids);

	// 1. Получаем все сделки для всех детей. Это нужно чтоб достать смены детей
	$deals_info = get_bitrix_deals_by_contacts($children_ids);

	$existing_reservations = get_field('reserv_camp', 'user_' . $user_id) ?: [];

	// 1. Инициализируем пустой массив
	$children_forms_data = [];

	// 2. Проверяем, что данные получены
	if (!empty($parent_info) && is_array($parent_info) && !empty($children_info) && is_array($children_info)) {

		// 3. Проходимся циклом по каждому ребенку
		foreach ($children_info as $child) {

			// Формируем объект (в PHP это ассоциативный массив) для одного ребенка
			$child_data = [
				// Данные РОДИТЕЛЯ (повторяются для каждого ребенка)
				'UF_CRM_1673956965'    => $parent_info['LAST_NAME'] ?? '',   // Фамилия родителя
				'UF_CRM_1673956997'    => $parent_info['NAME'] ?? '',        // Имя родителя
				'UF_CRM_1706543635268' => $parent_info['SECOND_NAME'] ?? '', // Отчество родителя
				'UF_CRM_1673957028'    => $parent_info['EMAIL'][0]['VALUE'] ?? '', // Email родителя
				'UF_CRM_1673957059'    => $parent_info['PHONE'][0]['VALUE'] ?? '', // Телефон родителя

				// Данные РЕБЕНКА
				'LAST_NAME'            => $child['LAST_NAME'] ?? '',         // Фамилия ребенка
				'NAME'                 => $child['NAME'] ?? '',              // Имя ребенка
				'SECOND_NAME'          => $child['SECOND_NAME'] ?? '',       // Отчество ребенка
				'BIRTHDATE' 			  => !empty($child['BIRTHDATE']) ? date('d.m.Y', strtotime($child['BIRTHDATE'])) : '',         // Дата рождения
				'gender' 				  => $child['UF_CRM_1671636366201'] ?? '', // 50 – Мальчик, 52 – Девочка

				// ID ребенка (полезно для дальнейшей работы)
				'child_id'             => $child['ID'] ?? null,
			];

			// 4. Добавляем данные ребенка в общий массив
			$children_forms_data[] = $child_data;
		}
	}

?>

	<script>
		const childrenFormsData = <?php echo wp_json_encode($children_forms_data); ?>;
		localStorage.setItem('childrenForms', JSON.stringify(childrenFormsData));
	</script>

	<div class="container-lk">

		<div class="wrapper first-page ">
			<h1 class="title-page">Здравствуйте<?php echo $parentName; ?></h1>
			<p class="more-club">Вы состоите в Клубе артличных родителей. <a href="#">Подробнее</a></p>
			<p class="child-page-title">Ваши дети · <?php echo $childCount; ?></p>

			<div class="container-child">
				<?php

				$all_programs = [];

				if (!empty($children_info)) {
					foreach ($children_info as $child) {

						$name = esc_html($child['NAME'] . ' ' . $child['LAST_NAME']);

						$icon = $child['UF_CRM_1671636366201'] === '50' ? userBoy() : userGirl();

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
									<div class="icon"><?php echo $icon; ?></div>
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

									<?php if (!empty($existing_reservations)) {

										$target_child_id = $child['ID'];

										$filtered = array_filter($existing_reservations, function ($item) use ($target_child_id) {
											return isset($item['child_id']) && $item['child_id'] == $target_child_id;
										});

										if (!empty($filtered)) {
											// array_values сбрасывает ключи (чтобы был индекс 0)
											$foundItem = array_values($filtered)[0];

									?>

											<div class="item-camp">
												<div class="item-top-camp">
													<div class="title-camp"><?php echo $foundItem['title'] ?></div>
													<span class="date-camp"><?php echo $foundItem['date_range'] ?></span>
												</div>
												<div class="item-bottom-camp">
													<p class="bottom">Заявка принята. Менеджер свяжется с вами для подтверждения бронирования.</p>
												</div>
											</div>
										<?php

										}

										?>

									<?php } ?>

								</div>
							<?php else: ?>
								<!-- Вывод заглушки, если смен нет -->
								<div class="no-active-programm">
									<p>Нет активных программ</p>
									<a href="<?php echo home_url('/catalog/?child_id=' . $child['ID']); ?>">Забронировать программу</a>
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

		<div class="wrapper second-page active">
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

			<!-- locked-block – для блокировки блока до первой оплаты -->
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

				<!-- ОПЛАТА формурцется при помощи js кода -->
				<div class="item-list item-list-click payment-item-list active"></div>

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
										<div class="title-item-doc">СНИЛС</div>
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
										<div class="title-item-doc">Полис ОМС — лицевая сторона</div>
										<div class="description-item-doc">JPEG или PDF, до 10 МБ</div>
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
										<div class="title-item-doc">Полис ОМС — оборотная сторона</div>
										<div class="description-item-doc">JPEG или PDF, до 10 МБ</div>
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
						<div class="item-doc item-doc-steps ">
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
							<div class="container-toggle-doc container-toggle-steps">
								<div class="step-block step-start active">
									<h3 class="title-step-block">Заполните документы для поездки</h3>
									<button type="button" class="green-btn enter-details">Заполнить данные</button>
								</div>
								<div class="step-block step-1">
									<p>Проверьте и при необходимости исправьте данные. Поля, заполненные из CRM, уже подставлены.</p>
									<div class="anketa-form">
										<!-- Подзаголовок: Ребенок -->
										<h3 class="title-section-form">Ребёнок</h3>

										<!-- ФИО -->
										<div class="form-group">
											<label for="child_fio">ФИО</label>
											<input type="text" name="child_fio" id="child_fio" value="Пупкин Василий Петрович" placeholder="Иванов Иван Иванович" required>
										</div>

										<!-- Дата рождения -->
										<div class="form-group">
											<label for="child_birthdate">Дата рождения</label>
											<input type="text" name="child_birthdate" id="child_birthdate" value="12.03.2014" placeholder="ДД.ММ.ГГГГ" required>
										</div>

										<!-- Адрес регистрации -->
										<div class="form-group">
											<label for="child_address">Адрес регистрации</label>
											<input type="text" name="child_address" id="child_address" placeholder="Полный адрес регистрации">
										</div>

										<!-- Чекбокс -->
										<div class="form-group checkbox-group">
											<label class="checkbox-label">
												<input type="checkbox" name="same_address" value="yes">
												<span class="checkbox-text">Совпадает с регистрацией законного представителя</span>
											</label>
										</div>

										<!-- Серия свидетельства -->
										<div class="form-group">
											<label for="birth_cert_series">Серия свидетельства о рождении</label>
											<input type="text" name="birth_cert_series" id="birth_cert_series" placeholder="Например: III-AK">
										</div>

										<!-- Номер свидетельства -->
										<div class="form-group">
											<label for="birth_cert_number">Номер свидетельства о рождении</label>
											<input type="text" name="birth_cert_number" id="birth_cert_number" placeholder="Номер свидетельства">
										</div>

										<!-- Кем выдано -->
										<div class="form-group">
											<label for="birth_cert_issued_by">Кем выдано</label>
											<input type="text" name="birth_cert_issued_by" id="birth_cert_issued_by" placeholder="Кем выдано свидетельство">
										</div>

										<!-- Дата выдачи -->
										<div class="form-group">
											<label for="birth_cert_issue_date">Дата выдачи</label>
											<input type="text" name="birth_cert_issue_date" id="birth_cert_issue_date" placeholder="Дата выдачи свидетельства">
										</div>

										<!-- Подвал формы (Пагинация и кнопка) -->
										<div class="form-footer">
											<div class="step-indicator">Шаг: 1/3</div>
											<button type="button" class="green-btn next-step-btn">Следующий шаг</button>
										</div>
									</div>
								</div>
								<div class="step-block step-2">
									<p>Проверьте и при необходимости исправьте данные. Поля, заполненные из CRM, уже подставлены.</p>
									<div class="anketa-form">
										<!-- Подзаголовок: Родитель -->
										<h3 class="title-section-form">Родитель</h3>

										<!-- ФИО -->
										<div class="form-group">
											<label for="parent_fio">ФИО</label>
											<input type="text" name="parent_fio" id="parent_fio" value="Иванова Мария Ивановна" placeholder="Иванов Иван Иванович" required>
										</div>

										<!-- Серия паспорта -->
										<div class="form-group">
											<label for="passport_series">Серия паспорта</label>
											<input type="text" name="passport_series" id="passport_series" placeholder="Серия из четырёх цифр" required>
										</div>

										<!-- Номер паспорта -->
										<div class="form-group">
											<label for="passport_number">Номер паспорта</label>
											<input type="text" name="passport_number" id="passport_number" placeholder="Номер из шести цифр" required>
										</div>

										<!-- Кем выдан -->
										<div class="form-group">
											<label for="passport_issued_by">Кем выдан</label>
											<input type="text" name="passport_issued_by" id="passport_issued_by" placeholder="Орган, выдавший паспорт, как в документе" required>
										</div>

										<!-- Дата выдачи -->
										<div class="form-group">
											<label for="passport_issue_date">Дата выдачи</label>
											<input type="text" name="passport_issue_date" id="passport_issue_date" placeholder="Дата выдачи паспорта" required>
										</div>

										<!-- Код подразделения -->
										<div class="form-group">
											<label for="passport_department_code">Код подразделения</label>
											<input type="text" name="passport_department_code" id="passport_department_code" placeholder="Код подразделения" required>
										</div>

										<!-- Адрес регистрации -->
										<div class="form-group">
											<label for="parent_address">Адрес регистрации</label>
											<input type="text" name="parent_address" id="parent_address" placeholder="Полный адрес регистрации" required>
										</div>

										<!-- E-mail -->
										<div class="form-group">
											<label for="parent_email">E-mail</label>
											<input type="email" name="parent_email" id="parent_email" placeholder="name@mail.ru" required>
										</div>

										<!-- Телефон -->
										<div class="form-group">
											<label for="parent_phone">Телефон</label>
											<input type="tel" name="parent_phone" id="parent_phone" placeholder="+7 (921) 000-00-00" required>
										</div>

										<!-- Кем приходитесь ребёнку -->
										<div class="form-group">
											<label for="parent_relationship">Кем приходитесь ребёнку</label>
											<input type="text" name="parent_relationship" id="parent_relationship" placeholder="Мама, папа, опекун" required>
										</div>

										<!-- Подвал формы (Пагинация и кнопки) -->
										<div class="form-footer">
											<div class="step-indicator">Шаг: 2/3</div>
											<div class="actions-row">
												<!-- Кнопка "Назад" -->
												<button type="button" class="back-btn white-btn" aria-label="Назад">
													<svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
														<path d="M19 12H5" stroke="#535353" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
														<path d="M12 19L5 12L12 5" stroke="#535353" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
													</svg>
												</button>
												<!-- Кнопка "Следующий шаг" -->
												<button type="button" class="green-btn next-step-btn">Следующий шаг</button>
											</div>
										</div>
									</div>
								</div>
								<div class="step-block step-3">
									<div class="anketa-form">
										<!-- Блок: Второй родитель -->
										<h3 class="title-section-form">Второй родитель</h3>

										<!-- Кастомный чекбокс (зеленый с галочкой) -->
										<div class="form-group checkbox-group">
											<label class="checkbox-label">
												<!-- По умолчанию галочка стоит, значит поля скрыты -->
												<input type="checkbox" name="no_second_parent" value="yes" checked id="no_second_parent">
												<span class="checkbox-text">Не указывать второго родителя</span>
											</label>
										</div>

										<!-- Поля второго родителя (их будет скрывать/показывать JS) -->
										<div class="second-parent-fields" id="second-parent-fields">
											<div class="form-group">
												<label for="parent2_fio">ФИО</label>
												<input type="text" name="parent2_fio" id="parent2_fio" placeholder="Иванов Иван Иванович">
											</div>
											<div class="form-group">
												<label for="parent2_email">E-mail</label>
												<input type="email" name="parent2_email" id="parent2_email" placeholder="name@mail.ru">
											</div>
											<div class="form-group">
												<label for="parent2_phone">Телефон</label>
												<input type="tel" name="parent2_phone" id="parent2_phone" placeholder="+7 (921) 000-00-00">
											</div>
										</div>

										<!-- Анкета. Мой ребёнок -->
										<h3 class="title-section-form">Анкета. Мой ребёнок</h3>

										<!-- Опыт пребывания -->
										<div class="form-group group-radio-label">
											<label class="group-label"><b>Опыт пребывания без родителей</b></label>

											<label class="checkbox-label radio-label">
												<input type="radio" name="experience" value="first_time" checked>
												<span class="circle"></span>
												<span class="checkbox-text">Ребёнок впервые самостоятельно выезжает без родителей</span>
											</label>

											<label class="checkbox-label radio-label">
												<input type="radio" name="experience" value="has_experience">
												<span class="circle"></span>
												<span class="checkbox-text">У ребёнка есть опыт поездок с организованной группой</span>
											</label>
										</div>

										<!-- Особенности питания -->
										<div class="form-group">
											<label for="nutrition_features"><b>Особенности питания</b> (по мед. показаниям)</label>
											<textarea name="nutrition_features" id="nutrition_features" rows="3" placeholder="Запрет на определенные пищевые продукты, диета, ограничения по рекомендации врача"></textarea>
										</div>

										<!-- Особенности здоровья -->
										<div class="form-group">
											<label for="health_features"><b>Особенности здоровья,</b> о которых нам важно знать</label>
											<textarea name="health_features" id="health_features" rows="3" placeholder="Особенности здоровья, физические ограничения по мед. показаниям"></textarea>
										</div>

										<!-- Особенности поведения -->
										<div class="form-group">
											<label for="behavior_features"><b>Особенности поведения</b> (если они есть)</label>
											<textarea name="behavior_features" id="behavior_features" rows="3" placeholder="Взаимодействие со сверстниками, взаимодействие со взрослыми"></textarea>
										</div>

										<!-- Дополнительный контакт -->
										<div class="form-group">
											<label for="additional_contact">Дополнительный контакт для связи</label>
											<p class="field-description" style="font-size: 12px; color: #888; margin-bottom: 8px; line-height: 1.4;">
												Сведения о лице, которому в соответствии с п.5 ч.5 ст. 19 Федерального закона от 21.11.2011 г. № 323-ФЗ «Об основах охраны здоровья граждан в РФ» может быть передана информация о состоянии здоровья ребёнка, в случае невозможности связаться с вами
											</p>
											<textarea name="additional_contact" id="additional_contact" rows="3" placeholder="ФИО, номер телефона, кому приходится ребёнку"></textarea>
										</div>

										<!-- Подвал формы (Пагинация и кнопки) -->
										<div class="form-footer">
											<div class="step-indicator">Шаг: 3/3</div>
											<div class="actions-row">
												<!-- Кнопка "Назад" -->
												<button type="button" class="back-btn white-btn" aria-label="Назад">
													<svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
														<path d="M19 12H5" stroke="#535353" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
														<path d="M12 19L5 12L12 5" stroke="#535353" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
													</svg>
												</button>
												<!-- Кнопка "Отправить" -->
												<button type="submit" class="green-btn submit-btn">Отправить</button>
											</div>
										</div>
									</div>
								</div>
								<div class="step-block step-end">
									<div class="green-container">
										<h3 class="title-step-block">Документы были отправлены на электронную почту</h3>
										<div class="ok-block">
											<svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
												<rect width="14" height="14" rx="3" fill="white" />
												<path d="M9.79227 5.19727L6.18936 8.80378L4.20776 6.45828" stroke-linecap="round" stroke-linejoin="round" stroke="#30A933" />
											</svg>
											<p>Документы подписаны эл. подписью</p>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="item-doc active">
							<div class="click-toggle-doc">
								<div class="status-block">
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
								</div>
							</div>
							<div class="container-toggle-doc content-doc">
								<div class="item-compensation">
									<div class="i-compensation first-block active">
										<div class="left">
											<span>Лицензии лагеря (архив)</span>
										</div>
										<a href="#" class="white-btn">Скачать</a>
									</div>
									<div class="i-compensation second-block active">
										<div class="title-second-block">На кого оформить договор?</div>

										<div class="parents-checkbox">
											<label class="checkbox">
												<input type="radio" name="parent" value="Иванова Мария Ивановна" aria-label="Иванова Мария Ивановна" checked>
												<span class="circle"></span>
												<span class="title">Иванова Мария Ивановна</span>
												<span class="descr">Родитель, на чьё имя договор</span>
											</label>
											<label class="checkbox">
												<input type="radio" name="parent" value="Иванов Пётр Сергеевич" aria-label="Иванов Пётр Сергеевич">
												<span class="circle"></span>
												<span class="title">Иванов Пётр Сергеевич</span>
												<span class="descr">Родитель 2</span>
											</label>
										</div>

										<p>Договор подписан лагерем и готов к скачиванию. Подпишите со своей стороны и передайте работодателю.</p>

										<button type="button" class="green-btn next-block">Проверить и подтвердить данные</button>
									</div>
									<div class="i-compensation third-block container-block ">
										<div class="text-block">
											<p class="text-compensation">Договор оформляется на Иванову Марию Ивановну. Проверьте данные — они попадут в договор.</p>
											<p class="download-class">скачать до 01.06.2026</p>
										</div>

										<form class="compensation-form">
											<!-- ФИО -->
											<div class="form-group">
												<label for="username">ФИО</label>
												<input type="text" name="username" id="username" autocomplete="off" placeholder="Иванова Мария Ивановна" required>
											</div>

											<!-- Серия паспорта -->
											<div class="form-group">
												<label for="passport_series">Серия паспорта</label>
												<input type="text" name="passport_series" id="passport_series" autocomplete="off" placeholder="1234" required>
											</div>

											<!-- Номер паспорта -->
											<div class="form-group">
												<label for="passport_number">Номер паспорта</label>
												<input type="text" name="passport_number" id="passport_number" autocomplete="off" placeholder="567890" required>
											</div>

											<!-- Кем выдан -->
											<div class="form-group">
												<label for="passport_issued_by">Кем выдан</label>
												<input type="text" name="passport_issued_by" id="passport_issued_by" autocomplete="off" placeholder="отделом УФМС России" required>
											</div>

											<!-- Дата выдачи -->
											<div class="form-group">
												<label for="passport_issue_date">Дата выдачи</label>
												<input type="text" name="passport_issue_date" id="passport_issue_date" autocomplete="off" placeholder="14.06.2010" required>
											</div>

											<!-- Телефон -->
											<div class="form-group">
												<label for="phone">Телефон</label>
												<input type="tel" name="phone" id="phone" autocomplete="off" placeholder="+7 (921) 000-00-00" required>
											</div>

											<!-- Адрес регистрации -->
											<div class="form-group">
												<label for="address">Адрес регистрации</label>
												<input type="text" name="address" id="address" autocomplete="off" placeholder="г. Санкт-Петербург, ул." required>
											</div>

											<!-- E-mail -->
											<div class="form-group">
												<label for="email">E-mail</label>
												<input type="email" name="email" id="email" autocomplete="off" placeholder="name@mail.ru" required>
											</div>

											<!-- Кнопки -->
											<div class="form-actions">
												<button type="submit" class="green-btn">Сформировать договор</button>
												<button type="button" class="white-btn prev-block">Выбрать другого родителя</button>
											</div>
										</form>
									</div>
									<div class="i-compensation fourth-block active">
										<div class="left">
											<span>Договор для компенсации · Иванова М. И.</span>
											<p>Договор подписан лагерем и готов к скачиванию. Подпишите со своей стороны и передайте работодателю.</p>
										</div>
										<a href="#" class="white-btn">Скачать</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- ТРАНСФЕР -->
				<div class="item-list item-list-click transfer-item-list">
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
							Трансфер
						</div>
						<div class="description-camp first-description-camp">доступно после предоплаты</div>
						<div class="description-camp second-description-camp">Не заполнено</div>
						<div class="description-camp third-description-camp">Каждое направление бронируется и оплачивается отдельно.</div>
						<div class="description-camp fourth-description-camp">Ознакомиться с условиями <a href="#">договора-оферты</a></div>
					</div>
					<div class="container-toggle-block container-items-transfer">

						<!-- all-pay-transfer – для container-items-transfer. оба трансфера оплачены или один оплачен а второй отказ -->
						<!-- base-transfer – трансфер не требуется -->
						<!-- no-transfer – трансфер не требуется -->
						<!-- load-transfer – оформили трансфер -->
						<!-- pay-transfer – трансфер оплачен -->
						<!-- load-pay-transfer – оплата после отправки пожелания -->
						 
						<div class="item-transfer pay-transfer">
							<div class="title-block">
								<div class="title-transfer">Из города · СПб → Золотая долина</div>
								<div class="description-transfer">01.06.2026, 09:00, м. Московская · 1 200 ₽</div>
							</div>
							<div class="status-block-transfer status-no-transfer">
								<svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M9 3L3 9" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
									<path d="M3 3L9 9" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
								</svg>
								Трансфер не требуется
							</div>
							<div class="status-block-transfer status-load-transfer">
								<svg width="9" height="9" viewBox="0 0 9 9" fill="none" xmlns="http://www.w3.org/2000/svg">
									<g clip-path="url(#clip0_2442_3897)">
										<path d="M8.625 1.5V3.75H6.375" stroke-width="0.75" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
										<path d="M0.375 7.5V5.25H2.625" stroke-width="0.75" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
										<path d="M1.31625 3.37411C1.50644 2.83666 1.82967 2.35614 2.2558 1.97739C2.68193 1.59865 3.19705 1.33402 3.75311 1.20821C4.30917 1.08239 4.88803 1.09949 5.4357 1.2579C5.98336 1.41632 6.48197 1.71088 6.885 2.11411L8.625 3.74911M0.375 5.24911L2.115 6.88411C2.51803 7.28735 3.01664 7.58191 3.5643 7.74032C4.11197 7.89874 4.69083 7.91583 5.24689 7.79002C5.80295 7.6642 6.31807 7.39957 6.7442 7.02083C7.17033 6.64209 7.49356 6.16157 7.68375 5.62411" stroke-width="0.75" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
									</g>
									<defs>
										<clipPath id="clip0_2442_3897">
											<rect width="9" height="9" fill="white" />
										</clipPath>
									</defs>
								</svg>
								Обрабатываем пожелания
							</div>
							<div class="btns-block">
								<div class="subtitle-transfer">до 15.03.2026</div>
								<button type="submit" class="gray-btn">Не требуется</button>
								<button type="submit" class="green-btn">Оформить</button>
							</div>
							<div class="list-bus-block">
								<div class="status-block-transfer status-ok-transfer">
									<svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M7.0493 0.5L2.82394 4.72958L0.5 1.97887" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
									</svg>
									Оплачено
								</div>
								<button type="submit" class="gray-btn toogle-list-bus">Список автобуса</button>
							</div>
							<div class="container-list-bus">
								<div class="title-list-bus">01.06.2026, 09:00 · 12 детей</div>
								<div class="subtitle-list-bus">Кто едет этим автобусом</div>
								<ul class="list-bus">
									<li class="view active">Вася Пупкин (ваш ребёнок)</li>
									<li class="view active">Маша Пупкина (ваш ребёнок)</li>
									<li class="view">Артём К.</li>
									<li class="view">София Л.</li>
									<li class="view">Даниил М.</li>
									<li>Даниил М.</li>
									<li>Даниил М.</li>
									<li>Даниил М.</li>
									<li>Даниил М.</li>
									<li>Даниил М.</li>
									<li>Даниил М.</li>
									<li>Даниил М.</li>
									<li class="view last-item">Ещё 7...</li>
								</ul>
							</div>
							<div class="load-pay">
								<div class="subtitle-transfer">до 15.03.2026</div>
								<button type="submit" class="green-btn">Оплатить 1 200 ₽</button>
								<p>Оплачивая, вы соглашаетесь с условиями <a href="#">договора-оферты</a></p>
							</div>
						</div>
						<div class="item-transfer pay-transfer">
							<div class="title-block">
								<div class="title-transfer">В город · Золотая долина → СПб</div>
								<div class="description-transfer">14.06.2026, 16:00, м. Московская · 1 200 ₽</div>
							</div>
							<div class="status-block-transfer status-no-transfer">
								<svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M9 3L3 9" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
									<path d="M3 3L9 9" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
								</svg>
								Трансфер не требуется
							</div>
							<div class="status-block-transfer status-load-transfer">
								<svg width="9" height="9" viewBox="0 0 9 9" fill="none" xmlns="http://www.w3.org/2000/svg">
									<g clip-path="url(#clip0_2442_3897)">
										<path d="M8.625 1.5V3.75H6.375" stroke-width="0.75" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
										<path d="M0.375 7.5V5.25H2.625" stroke-width="0.75" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
										<path d="M1.31625 3.37411C1.50644 2.83666 1.82967 2.35614 2.2558 1.97739C2.68193 1.59865 3.19705 1.33402 3.75311 1.20821C4.30917 1.08239 4.88803 1.09949 5.4357 1.2579C5.98336 1.41632 6.48197 1.71088 6.885 2.11411L8.625 3.74911M0.375 5.24911L2.115 6.88411C2.51803 7.28735 3.01664 7.58191 3.5643 7.74032C4.11197 7.89874 4.69083 7.91583 5.24689 7.79002C5.80295 7.6642 6.31807 7.39957 6.7442 7.02083C7.17033 6.64209 7.49356 6.16157 7.68375 5.62411" stroke-width="0.75" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
									</g>
									<defs>
										<clipPath id="clip0_2442_3897">
											<rect width="9" height="9" fill="white" />
										</clipPath>
									</defs>
								</svg>
								Обрабатываем пожелания
							</div>
							<div class="btns-block">
								<div class="subtitle-transfer">до 15.03.2026</div>
								<button type="submit" class="gray-btn">Не требуется</button>
								<button type="submit" class="green-btn">Оформить</button>
							</div>
							<div class="list-bus-block">
								<div class="status-block-transfer status-ok-transfer">
									<svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M7.0493 0.5L2.82394 4.72958L0.5 1.97887" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
									</svg>
									Оплачено
								</div>
								<button type="submit" class="gray-btn toogle-list-bus">Список автобуса</button>
							</div>
							<div class="container-list-bus">
								<div class="title-list-bus">01.06.2026, 09:00 · 12 детей</div>
								<div class="subtitle-list-bus">Кто едет этим автобусом</div>
								<ul class="list-bus">
									<li class="view active">Вася Пупкин (ваш ребёнок)</li>
									<li class="view active">Маша Пупкина (ваш ребёнок)</li>
									<li class="view">Артём К.</li>
									<li class="view">София Л.</li>
									<li class="view">Даниил М.</li>
									<li>Даниил М.</li>
									<li>Даниил М.</li>
									<li>Даниил М.</li>
									<li>Даниил М.</li>
									<li>Даниил М.</li>
									<li>Даниил М.</li>
									<li>Даниил М.</li>
									<li class="view last-item">Ещё 7...</li>
								</ul>
							</div>
							<div class="load-pay">
								<div class="subtitle-transfer">до 15.03.2026</div>
								<button type="submit" class="green-btn">Оплатить 1 200 ₽</button>
								<p>Оплачивая, вы соглашаетесь с условиями <a href="#">договора-оферты</a></p>
							</div>
						</div>
					</div>

				</div>

				<!-- ПОЖЕЛАНИЯ ПО РАССЕЛЕНИЮ -->
				<div class="item-list item-list-click wishes-item-list  ">
					<!-- load-wishes – для wishes-item-list. пожелание отправили -->

					<div class="click-toggle-block item-title-block">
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

						<div class="description-camp third-description-camp">С кем ребёнок хотел бы жить в одной комнате, особенности, которые важно учесть при расселении.</div>
					</div>

					<div class="wishes-btn-block">
						<div class="subtitle-wishes">до 20.05.2026</div>
						<button type="submit" class="green-btn open-wishes">Оставить пожелание</button>
					</div>

					<div class="container-wishes">
						<div class="left-block">
							<h2>Ваше пожелание</h2>
							<p>Поселить с Артёмом К. из 3-го отряда; аллергия на кошек.</p>
						</div>
						<div class="status-block-wishes">
							<svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M7.0493 0.5L2.82394 4.72958L0.5 1.97887" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
							</svg>
							Отправлено
						</div>
						<p class="info-text">Пожелание принято. Изменить его через кабинет нельзя — позвоните в офис: +7 812 000-00-00.</p>
					</div>



				</div>
			</div>
		</div>

	</div>

	<!-- Модальное окно трансфера -->
	<div class="modal transfer-modal ">
		<div class="modal-content">

			<button type="button" class="close-modal">
				<svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M10.5 3.5L3.5 10.5" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
					<path d="M3.5 3.5L10.5 10.5" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
				</svg>
			</button>

			<div class="transfer-header">
				<h2 class="transfer-title">Трансфер в лагерь (01.06.2026, 09:00)</h2>
				<p class="transfer-subtitle">
					Есть ли пожелания по трансферу? Например, посадить вместе братьев, сестёр или друзей, которые едут этим же автобусом.
				</p>
			</div>

			<div class="transfer-body">

				<label class="group-label">На кого оформить договор?</label>

				<form class="transfer-form group-radio-label">
					<!-- Радио 1: Пожеланий нет -->
					<label class="transfer-radio-card radio-label">
						<input type="radio" name="transfer_option" value="no_wishes" checked>
						<span class="circle"></span>
						<span class="radio-text">Пожеланий нет — сразу к оплате</span>
					</label>

					<!-- Радио 2: Оставить пожелание -->
					<label class="transfer-radio-card radio-label">
						<input type="radio" name="transfer_option" value="has_wishes" id="has_wishes">
						<span class="circle"></span>
						<span class="radio-text">Оставить пожелание</span>

						<!-- Блок с комментарием (скрыт по умолчанию) -->
						<div class="transfer-comment-block" id="transfer-comment-block">
							<label for="transfer_comment" class="comment-label">Комментарий</label>
							<textarea id="transfer_comment" name="transfer_comment" rows="4" placeholder="...например: посадить в один автобус с Иваном Ивановым (брат), едет в другое время"></textarea>
						</div>
					</label>

					<!-- Кнопки -->
					<div class="transfer-actions">
						<!-- Кнопка меняет текст в зависимости от выбора (через JS) -->
						<button type="button" class="green-btn submit-btn" id="transfer-submit-btn">
							Оставить заявку на трансфер
						</button>
						<button type="button" class="white-btn cancel-btn">Отмена</button>
					</div>

					<!-- Текст согласия (появляется только для оплаты) -->
					<div class="transfer-agreement" id="transfer-agreement" style="display: none;">
						Оплачивая, вы соглашаетесь с условиями <a href="#">договора-оферты</a>
					</div>
				</form>

			</div>
		</div>
	</div>

	<div class="modal wishes-modal">
		<div class="modal-content">

			<button type="button" class="close-modal">
				<svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M10.5 3.5L3.5 10.5" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
					<path d="M3.5 3.5L10.5 10.5" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
				</svg>
			</button>

			<h2 class="wishes-title">Пожелания по расселению</h2>

			<form class="wishes-form">
				<!-- Блок с комментарием (скрыт по умолчанию) -->
				<div class="wishes-comment-block" id="wishes-comment-block">
					<label for="wishes_comment" class="wishes-label">Пожелание</label>
					<textarea id="wishes_comment" name="wishes_comment" rows="4" placeholder="…например: поселить с Артёмом К. из 3-го отряда; аллергия на кошек"></textarea>
					<p class="transfer-subtitle">Пожелание можно отправить один раз. Чтобы изменить — позвоните в офис.</p>
				</div>

				<!-- Кнопки -->
				<div class="wishes-actions">
					<!-- Кнопка меняет текст в зависимости от выбора (через JS) -->
					<button type="button" class="green-btn submit-btn" id="wishes-submit-btn">Отправить</button>
					<button type="button" class="white-btn cancel-btn">Отмена</button>
				</div>

			</form>
		</div>
	</div>

<?php

endif;

get_footer();

?>