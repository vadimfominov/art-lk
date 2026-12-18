<?php
$args = wp_parse_args($args ?? [], ['preselected_card_id' => 0]);
?>
<div class="modal reserv-modal" data-reservation-mode="steps" data-preselected-card-id="<?php echo esc_attr((int) $args['preselected_card_id']); ?>">
	<form class="modal-content">
		<span class="close-modal"></span>

		<div class="title-modal">
			<span>
				<mark style="background-color:rgba(0, 0, 0, 0);color:#30a933" class="has-inline-color">
					Оставьте заявку
				</mark>
				в&nbsp;2 шага и&nbsp;дождитесь звонка администратора
			</span>
		</div>

		<div class="container-step">
			<!-- ================= ШАГ 1 ================= -->
			<div class="step step-1 fronted">
				<span class="subtitle-step">Шаг 1</span>
				<span class="title-step">Информация о&nbsp;ребенке</span>

				<input required="" type="text" name="childName1" aria-label="Фамилия ребенка" placeholder="Фамилия ребенка">
				<input required="" type="text" name="childName2" aria-label="Имя ребенка" placeholder="Имя ребенка">
				<input required="" type="text" name="childName3" aria-label="Отчество ребенка" placeholder="Отчество ребенка">
				<input required="" type="text" name="birthdate" aria-label="Дата рождения" placeholder="дд.мм.гггг">

				<div class="city-checkbox">
					<label class="checkbox">
						<input type="radio" name="city" value="Москва" aria-label="Москва">
						<span class="title">Москва</span>
					</label>
					<label class="checkbox">
						<input type="radio" name="city" value="Санкт-Петербург" aria-label="Санкт-Петербург">
						<span class="title">Санкт-Петербург</span>
					</label>
				</div>

				<div class="btn-block">
					<div class="back disabled">
						<svg width="14" height="6" viewBox="0 0 14 6" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M10.58 5.5C10.78 5.07333 10.9733 4.7 11.16 4.38C11.36 4.06 11.5533 3.79333 11.74 3.58H0.0800003V2.74H11.74C11.5533 2.51333 11.36 2.24 11.16 1.92C10.9733 1.6 10.78 1.23333 10.58 0.82H11.28C12.12 1.79333 13 2.51333 13.92 2.98V3.34C13 3.79333 12.12 4.51333 11.28 5.5H10.58Z" fill="#30A933"></path>
						</svg>
					</div>
					<button type="button" class="next next-step" disabled="">
						Следующий шаг
						<span>
							<svg width="14" height="6" viewBox="0 0 14 6" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M10.58 5.5C10.78 5.07333 10.9733 4.7 11.16 4.38C11.36 4.06 11.5533 3.79333 11.74 3.58H0.0800003V2.74H11.74C11.5533 2.51333 11.36 2.24 11.16 1.92C10.9733 1.6 10.78 1.23333 10.58 0.82H11.28C12.12 1.79333 13 2.51333 13.92 2.98V3.34C13 3.79333 12.12 4.51333 11.28 5.5H10.58Z" fill="#30A933"></path>
							</svg>
						</span>
					</button>
				</div>
			</div>

			<!-- ================= ШАГ 2 ================= -->
			<div class="step step-2 backend">
				<span class="subtitle-step">Шаг 2</span>
				<span class="title-step">Информация о&nbsp;родителе</span>

				<input required="" type="text" name="parentName1" aria-label="Фамилия родителя" placeholder="Фамилия родителя">
				<input required="" type="text" name="parentName2" aria-label="Имя родителя" placeholder="Имя родителя">
				<input required="" type="text" name="parentName3" aria-label="Отчество родителя" placeholder="Отчество родителя">
				<input required="" type="email" name="parentEmail" aria-label="Email" placeholder="Email">
				<input required="" type="tel" name="parentPhone" aria-label="+7 (999) 999-99-99" placeholder="+7 (999) 999-99-99">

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

				<label class="checkbox">
					<input required="" type="checkbox" name="agree" aria-label="Согласие">
					<span class="title">
						Я даю
						<a target="_blank" aria-label="согласие" id="rew1" href="">согласие</a>
						на&nbsp;обработку персональных данных. Условия обработки персональных данных указаны в&nbsp;
						<a target="_blank" aria-label="Политике конфиденциальности" id="rew2" href="">Политике конфиденциальности</a>
					</span>
				</label>

				<div class="btn-block">
					<div class="back back-step">
						<svg width="14" height="6" viewBox="0 0 14 6" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M10.58 5.5C10.78 5.07333 10.9733 4.7 11.16 4.38C11.36 4.06 11.5533 3.79333 11.74 3.58H0.0800003V2.74H11.74C11.5533 2.51333 11.36 2.24 11.16 1.92C10.9733 1.6 10.78 1.23333 10.58 0.82H11.28C12.12 1.79333 13 2.51333 13.92 2.98V3.34C13 3.79333 12.12 4.51333 11.28 5.5H10.58Z" fill="#30A933"></path>
						</svg>
					</div>
					<button type="submit" class="next send-btn" disabled="">
						Оставить заявку
						<span>
							<svg width="14" height="6" viewBox="0 0 14 6" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M10.58 5.5C10.78 5.07333 10.9733 4.7 11.16 4.38C11.36 4.06 11.5533 3.79333 11.74 3.58H0.0800003V2.74H11.74C11.5533 2.51333 11.36 2.24 11.16 1.92C10.9733 1.6 10.78 1.23333 10.58 0.82H11.28C12.12 1.79333 13 2.51333 13.92 2.98V3.34C13 3.79333 12.12 4.51333 11.28 5.5H10.58Z" fill="#30A933"></path>
							</svg>
						</span>
					</button>
				</div>
			</div>
		</div>

		<!-- Скрытые поля формы -->
		<input type="hidden" name="titleForm" value="">
		<input type="hidden" name="titleProduct" value="">
		<input type="hidden" name="referer" value="">
		<input type="hidden" name="dataStart" value="">
	</form>
</div>