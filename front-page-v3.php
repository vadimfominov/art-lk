<?php

get_header();

if (is_user_logged_in()):

	prof_start('ALL_PAGE');

	$user_id = get_current_user_id();

	$bitrix_user_id = !empty(get_user_meta($user_id, 'bitrix_user_id', true)) ? get_user_meta($user_id, 'bitrix_user_id', true) : '';
	$parent_info = !empty($bitrix_user_id) ? get_bitrix_parents_info($bitrix_user_id) : '';
	$children_ids = $parent_info['UF_CRM_1671641737'] ?? [];

	$children_info = !empty($children_ids) ? get_bitrix_children_info($children_ids) : [];

	$parentName = !empty($parent_info) ? ', ' . $parent_info['NAME'] . ' ' . $parent_info['SECOND_NAME'] . '!' : '';
	$childCount = count($children_ids);

	$parent_id = $parent_info['ID'];

	$active_club = (string)($parent_info['UF_CRM_1768305187791'] ?? '') === '822';

	$existing_reservations = get_field('reserv_camp', 'user_' . $user_id) ?: [];

	// 1. Получаем все сделки для всех детей. Это нужно чтоб достать смены детей
	$deals_info = get_bitrix_deals_by_contacts($children_ids);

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
		var children_ids = <?php echo wp_json_encode($children_ids); ?>;
	</script>

	<?php
	// 1. Получаем параметры из GET-запроса
	$child_id     = isset($_GET['child']) ? sanitize_text_field($_GET['child']) : '';
	$program_id   = isset($_GET['deal']) ? sanitize_text_field($_GET['deal']) : '';
	$dashboard_id = isset($_GET['dashboard']) ? sanitize_text_field($_GET['dashboard']) : '';

	// 2. Проверяем, что все три параметра присутствуют
	$has_all_params = (!empty($child_id) && !empty($program_id) && !empty($dashboard_id));

	// 3. Определяем классы для страниц
	$first_page_class  = $has_all_params ? '' : 'active';
	$second_page_class = $has_all_params ? 'active' : '';
	?>

	<?php if ($has_all_params): ?>
		<script>
			// Передаем ID из PHP в JS, чтобы при загрузке сразу отфильтровать нужную карточку
			window.PRESELECTED_DATA = {
				child_id: <?php echo json_encode($child_id); ?>,
				program_id: <?php echo json_encode($program_id); ?>,
				dashboard_id: <?php echo json_encode($dashboard_id); ?>
			};
		</script>
	<?php endif; ?>

	<div class="container-lk">
		<div class="spinner"></div>

		<div class="wrapper first-page <?php echo $first_page_class; ?>">
			<div class="container-block">
				<div class="left-block">
					<h1 class="title-page">Здравствуйте<?php echo $parentName; ?></h1>
					<?php if ($active_club) { ?>
						<p class="more-club">Вы состоите в Клубе артличных родителей. <a href="#" class="alert-open">Подробнее</a></p>
					<?php } ?>

					<p class="child-page-title">Ваши дети · <?php echo $childCount; ?></p>
					<!-- <p class="bottom">Выберите смену, чтобы перейти к оплате, документам и трансферу</p> -->
					<!-- <p class="bottom">Персональные данные в личном кабинете не редактируются</p> -->
				</div>
				<div class="right-block">
					<?php

					$seasons = [];
					$all = get_fields('option') ?: [];
					for ($i = 1; $i <= 4; $i++) {
						$seasons[$i] = [
							'on'           => $all["on_off_{$i}"] ?? false,
							'link'         => $all["link_{$i}"] ?? '',
							'image'        => $all["image_{$i}"] ?? null,
							'image_season' => $all["image_seson_{$i}"] ?? null,
							'title'        => $all["title_{$i}"] ?? '',
							'description'  => $all["description_{$i}"] ?? '',
							'season_class' => "season_{$i}",
						];
					}

					// 2. Рендерим только включённые
					foreach ($seasons as $i => $s) :
						if (empty($s['on'])) continue;

						$img_url        = is_array($s['image']) && !empty($s['image']['url']) ? $s['image']['url'] : '';
						$img_season_url = is_array($s['image_season']) && !empty($s['image_season']['url']) ? $s['image_season']['url'] : '';
						$alt            = is_array($s['image']) && !empty($s['image']['alt']) ? $s['image']['alt'] : '';
					?>
						<a href="<?php echo esc_url($s['link']); ?>" class="<?php echo $s['season_class']; ?> banner-block">
							<?php if ($img_url) : ?>
								<div class="child-image">
									<img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($alt); ?>">
								</div>
							<?php endif; ?>
							<?php if ($img_season_url) : ?>
								<img src="<?php echo esc_url($img_season_url); ?>" alt="" class="season-image">
							<?php endif; ?>

							<div class="title-banner"><?php echo esc_html($s['title']); ?></div>
							<div class="description-banner"><?php echo $s['description']; ?></div>
						</a>
					<?php endforeach; ?>

					<p class="center">Персональные данные в личном кабинете не редактируются</p>

				</div>
			</div>

			<div class="container-child">
				<?php

				prof_start('1_parent_and_children');

				$all_programs = [];

				if (!empty($children_info)) {
					foreach ($children_info as $child) {

						$child_id = $child['ID'];

						$name = esc_html($child['NAME'] . ' ' . $child['LAST_NAME']);

						$icon = $child['UF_CRM_1671636366201'] === '50' ? userBoy() : userGirl();

						// формат "Фамилия Имя"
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

								// $title = bitrixGetDashboardData($deal['UF_CRM_1671636868'])['ufCrm6_1673461013558'];

								$title = '';
								$dashboard_id = (int)($deal['UF_CRM_1671636868'] ?? 0);

								if ($dashboard_id > 0) {
									$dashboard_data = bitrixGetDashboardData($dashboard_id);

									if (is_array($dashboard_data) && !empty($dashboard_data['ufCrm6_1673461013558'])) {
										$title = (string)$dashboard_data['ufCrm6_1673461013558'];
									}
								}

								if (empty($title)) {
									continue;
								}

								$update_title = trim(preg_replace(
									['/^.*?:\s*/u', '/\s*\d{1,2}\s*[-–—]\s*\d{1,2}\s*лет\s*$/u'],
									'',
									$title
								));

								$begin_date = $deal['UF_CRM_DEPARTUR_NEW'] ?? '';
								$close_date = $deal['UF_CRM_DATE_RETURN'] ?? '';

								$formatted_dates = '';
								$formatted_date = '';

								if ($begin_date && $close_date) {
									$begin = new DateTime($begin_date);
									$close = new DateTime($close_date);

									$formatted_dates = $begin->format('d.m') . ' – ' . $close->format('d.m.Y');
									$formatted_date = $begin->format('d.m') . ' – ' . $close->format('d.m');
								}

								$status_pay = false;
								$status_doc = false;
								$status_transfer = false;

								if ($dashboard_id > 0) {

									// ОПРЕДЕЛЯЮ СТАТУС ОПЛАТЫ
									$STAGE_ID = $deal['STAGE_ID'] ?? 0;
									$status_sertif = $deal['UF_CRM_1697212684038'] ?? '';
									$sertif = statusSertificat($STAGE_ID, $status_sertif);

									$status_pay = !!finalPrace($STAGE_ID, $dashboard_data, $sertif, $status_sertif); // true or false

									// ОПРЕДЕЛЯЮ СТАТУС ТРАНСФЕРА
									$TRANSFER_TO_DEAL_ID = $deal['UF_CRM_TRANSFER_TO_DEAL'];
									$TRANSFER_FROM_DEAL_ID = $deal['UF_CRM_TRANSFER_FROM_DEAL'];

									$raw_to = !empty($TRANSFER_TO_DEAL_ID) ? transferDealData($TRANSFER_TO_DEAL_ID, 'TO') : [];
									$raw_from = !empty($TRANSFER_FROM_DEAL_ID) ? transferDealData($TRANSFER_FROM_DEAL_ID, 'FROM') : [];

									// Если transferDealData вернула WP_REST_Response (например, при ошибке 404/500) — превращаем в пустой массив
									$TO_DEAL_DATA = ($raw_to instanceof WP_REST_Response || !is_array($raw_to)) ? [] : $raw_to;
									$FROM_DEAL_DATA = ($raw_from instanceof WP_REST_Response || !is_array($raw_from)) ? [] : $raw_from;

									$wish_to = $TO_DEAL_DATA['wish'] ?? '';
									$wish_from = $FROM_DEAL_DATA['wish'] ?? '';

									$status_transfer_to = statusTransferTo($deal['UF_CRM_TRANSFER_TO_STATUS'], $wish_to, $TO_DEAL_DATA['STAGE_ID'] ?? '', $TO_DEAL_DATA['paylink'] ?? '');
									$status_transfer_from = statusTransferFrom($deal['UF_CRM_TRANSFER_FROM_STATUS'], $wish_from, $FROM_DEAL_DATA['STAGE_ID'] ?? '', $FROM_DEAL_DATA['paylink'] ?? '');

									$valid_statuses = ['pay', 'no'];
									$status_transfer = in_array($status_transfer_to, $valid_statuses, true) && in_array($status_transfer_from, $valid_statuses, true);

									// ОПРЕДЕЛЯЮ СТАТУС ДОКУМЕНТОВ
									$DOCS_STATUS = $deal['UF_CRM_DOCS_STATUS'] ?? '';
									$CHILD_DOCS = $deal['UF_CRM_CHILD_DOCS'] ?? '';
									$status_doc = (string)$DOCS_STATUS === '898' && (string)$CHILD_DOCS === '920';
								}

								$status_action = $status_pay && $status_doc && $status_transfer;

								if ($child_id === $deal['CONTACT_ID']) {
									// Добавляем смену в массив для этого ребенка
									$child_shifts[] = [
										'child_id'	  	=> $deal['CONTACT_ID'],
										'program_id'	=> $deal['ID'],
										'dashboard_id' => $deal['UF_CRM_1671636868'],
										'title' 			=> $title,
										'dates' 			=> $formatted_dates,
										'stage' 			=> $deal['STAGE_ID'] ?? '',
										'status_action'	=> $status_action
									];
								}

								$all_programs[$key] = [
									'program_id'	=> $deal['ID'],
									'child_id'	  	=> $deal['CONTACT_ID'],
									'dashboard_id' => $deal['UF_CRM_1671636868'],
									'title' 			=> $update_title,
									'formatted_date' => $formatted_date,
									'stage' 			=> $deal['STAGE_ID'] ?? ''
								];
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

							</div>
							<?php
							if (!empty($child_shifts)): ?>
								<div class="list-camp">
									<?php
									foreach ($child_shifts as $shift): ?>
										<?php

										// Вызываем вашу функцию itemCamp
										// 4-й параметр 'load' передаем по умолчанию
										echo itemCamp(
											esc_html($shift['title']),
											esc_html($shift['dates']),
											$shift['stage'],
											$shift['status_action'],
											esc_html($shift['child_id']),
											esc_html($shift['program_id']),
											esc_html($shift['dashboard_id'])
										);
										?>
									<?php endforeach; ?>

									<?php

									if (!empty($existing_reservations)) {

										$target_child_id = $child['ID'];

										$filtered = array_filter($existing_reservations, function ($item) use ($target_child_id) {
											return isset($item['child_id']) && $item['child_id'] == $target_child_id;
										});

										if (!empty($filtered)) {
											$foundItems = array_values($filtered);

											foreach ($foundItems as $foundItem) { ?>

												<div class="item-camp">
													<div class="item-top-camp">
														<div class="title-camp"><?php echo $foundItem['title'] ?></div>
														<span class="date-camp"><?php echo $foundItem['date_range'] ?></span>
													</div>
													<div class="item-bottom-camp">
														<p class="bottom">Заявка принята. Менеджер свяжется с вами для подтверждения бронирования.</p>
													</div>
												</div>

											<?php }
											?>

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

				prof_end('1_parent_and_children');

				?>
			</div>
			<!-- <div class="item-lk bottom-info-text">
				<p>Некорректные данные? Позвоните нам — поправим в базе.</p>
				<a href="tel:+7 (812) 000-00-00">+7 (812) 000-00-00</a>
			</div> -->
		</div>

		<div class="wrapper second-page <?php echo $second_page_class; ?>">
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

					<div class="dropdown-selected" data-placeholder="">
						<span class="selected-text"></span>
						<span class="dropdown-arrow" style="transform: rotate(0deg);">
							<svg width="7" height="5" viewBox="0 0 7 5" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M3.46411 4.5L8.97647e-06 -1.75695e-07L6.92821 4.29987e-07L3.46411 4.5Z" fill="#535353" />
							</svg>
						</span>
					</div>

					<input type="hidden" value="">
				</div>

				<div class="custom-dropdown custom-dropdown-tab">
					<div class="dropdown-title">Программа:</div>
					<div class="dropdown-options">
						<div class="dropdown-option load-program tab-item" data-value="" data-child-id="" data-dashboard-id="" data-program-id="">
							<span class="title-element"></span>
						</div>
						<?php

						foreach ($all_programs as $program) { ?>
							<div
								class="dropdown-option load-program tab-item active"
								data-value="<?php echo $program['title']; ?>"
								data-child-id="<?php echo $program['child_id']; ?>"
								data-parent-id="<?php echo $parent_id; ?>"
								data-dashboard-id="<?php echo $program['dashboard_id']; ?>"
								data-program-id="<?php echo $program['program_id']; ?>">
								<span class="title-element"><?php echo $program['title']; ?> · <?php echo $program['formatted_date']; ?></span>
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

				<div class="item-list first-item-list header-item-list"></div>

				<!-- ОПЛАТА формурцется при помощи js кода -->
				<div class="item-list item-list-click payment-item-list active"></div>

				<!-- ДОКУМЕНТЫ -->
				<div class="item-list item-list-click document-item-list">

				</div>

				<!-- ТРАНСФЕР -->
				<div class="item-list item-list-click transfer-item-list"></div>

				<!-- ПОЖЕЛАНИЯ ПО РАССЕЛЕНИЮ -->
				<div class="item-list item-list-click wishes-item-list"></div>

				<!-- ПОДГОТОВКА К ВЫЕЗДУ -->
				<div class="item-list preparing-item-list active">
					<div class="item-title-block">
						<div class="item-title-camp">
							Подготовка к выезду
						</div>
					</div>
					<div class="container-preparing">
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
				<p class="transfer-subtitle">Ваши пожелания по посадке в один автобус (братья/сёстры, друзья, которые уезжают в одно время) можно оставить здесь</p>
			</div>

			<div class="transfer-body">
				<form class="transfer-form group-radio-label">
					<!-- Радио 1: Пожеланий нет -->
					<label class="transfer-radio-card radio-label">
						<input type="radio" name="transfer_option" value="no_wishes" checked>
						<span class="circle"></span>
						<span class="radio-text">Пожеланий нет - перейти к оплате</span>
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
						<button type="button" class="green-btn submit-btn transfer-submit" id="transfer-submit-btn" data-active_transfer="load">Оставить заявку на трансфер</button>
						<button type="button" class="white-btn cancel-btn">Отмена</button>
					</div>

					<!-- Текст согласия (появляется только для оплаты) -->
					<div class="transfer-agreement" id="transfer-agreement" style="display: none;">
						<p>Оплачивая, вы соглашаетесь с условиями <a href="<?php echo get_field('transfer_link_to_dog', 'option'); ?>" target="blank"> договора-оферты</a></p>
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
					<textarea id="wishes_comment" name="wishes_comment" rows="4" placeholder="... например: поселить с Артёмом К., Никитой Л., Сашей В."></textarea>
					<p class="transfer-subtitle">Чтобы скорректировать пожелание, обратитесь, пожалуйста, в офис.</p>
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

prof_end('ALL_PAGE');

endif;

get_footer();

?>