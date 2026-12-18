// ==========================================
// АТОМЫ (Мелкие элементы без логики)
// ==========================================
const Atoms = {
	// Иконки
	iconOk: () => `<svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
			<rect width="15" height="15" rx="7.5" fill="white"/>
			<path d="M10.7746 5.38525L6.54929 9.61483L4.22534 6.86413" stroke-linecap="round" stroke-linejoin="round" stroke="#30A933"/>
		</svg>`,
	iconError: () => `<svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
			<rect width="15" height="15" rx="7.5" fill="white"/>
			<path d="M7.04653 9.348L6.83053 3.6H8.18653L7.95853 9.348H7.04653ZM7.51453 12.072C7.29053 12.072 7.10253 11.996 6.95053 11.844C6.79853 11.692 6.72253 11.512 6.72253 11.304C6.72253 11.08 6.79853 10.896 6.95053 10.752C7.10253 10.608 7.29053 10.536 7.51453 10.536C7.73853 10.536 7.92253 10.608 8.06653 10.752C8.21053 10.896 8.28253 11.08 8.28253 11.304C8.28253 11.512 8.21053 11.692 8.06653 11.844C7.92253 11.996 7.73853 12.072 7.51453 12.072Z" fill="#E94E4E"/>
		</svg>`,
	iconLoad: () => `<svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
			<rect width="15" height="15" rx="7.5" fill="white"/>
			<path d="M11.625 4.5V6.75H9.375" stroke-width="0.75" stroke-linecap="round" stroke-linejoin="round" stroke="#7B8BFF"/>
			<path d="M3.375 10.5V8.25H5.625" stroke-width="0.75" stroke-linecap="round" stroke-linejoin="round" stroke="#7B8BFF"/>
			<path d="M4.31625 6.37509C4.50644 5.83763 4.82967 5.35712 5.2558 4.97837C5.68193 4.59963 6.19705 4.335 6.75311 4.20919C7.30917 4.08337 7.88803 4.10047 8.4357 4.25888C8.98336 4.41729 9.48197 4.71186 9.885 5.11509L11.625 6.75009M3.375 8.25009L5.115 9.88509C5.51803 10.2883 6.01664 10.5829 6.5643 10.7413C7.11197 10.8997 7.69083 10.9168 8.24689 10.791C8.80295 10.6652 9.31807 10.4006 9.7442 10.0218C10.1703 9.64306 10.4936 9.16254 10.6838 8.62509" stroke-width="0.75" stroke-linecap="round" stroke-linejoin="round" stroke="#7B8BFF"/>
		</svg>`,
	iconLock: () => `<svg class="lock" width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M2.91667 6.41699H11.0833C11.7277 6.41699 12.25 6.93933 12.25 7.58366V11.667C12.25 12.3113 11.7277 12.8337 11.0833 12.8337H2.91667C2.27233 12.8337 1.75 12.3113 1.75 11.667V7.58366C1.75 6.93933 2.27233 6.41699 2.91667 6.41699Z" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
			<path d="M4.08325 6.41699V4.08366C4.08325 3.31011 4.39054 2.56825 4.93752 2.02126C5.48451 1.47428 6.22637 1.16699 6.99992 1.16699C7.77347 1.16699 8.51533 1.47428 9.06231 2.02126C9.60929 2.56825 9.91659 3.31011 9.91659 4.08366V6.41699" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
		</svg>`,

	iconAccordion: (lock = false) => {

		const lockIcon = `<svg class="lock" width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M2.91667 6.41699H11.0833C11.7277 6.41699 12.25 6.93933 12.25 7.58366V11.667C12.25 12.3113 11.7277 12.8337 11.0833 12.8337H2.91667C2.27233 12.8337 1.75 12.3113 1.75 11.667V7.58366C1.75 6.93933 2.27233 6.41699 2.91667 6.41699Z" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
			<path d="M4.08325 6.41699V4.08366C4.08325 3.31011 4.39054 2.56825 4.93752 2.02126C5.48451 1.47428 6.22637 1.16699 6.99992 1.16699C7.77347 1.16699 8.51533 1.47428 9.06231 2.02126C9.60929 2.56825 9.91659 3.31011 9.91659 4.08366V6.41699" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
		</svg>`;

		return `
			<span class="item-icon">
			${lock ? lockIcon : ''}
			<svg class="plus" width="8" height="5" viewBox="0 0 8 5" fill="none" xmlns="http://www.w3.org/2000/svg">
				<path d="M0 0.75L3.25 4L6.5 0.75" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#535353"/>
			</svg>
			<svg class="minus" width="8" height="5" viewBox="0 0 8 5" fill="none" xmlns="http://www.w3.org/2000/svg">
				<path d="M0 0.75L3.25 4L6.5 0.75" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#535353"/>
			</svg>
		</span>`
	},

	iconCheckSmall: () => `<svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M7.0493 0.5L2.82394 4.72958L0.5 1.97887" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
		</svg>`,

	iconLoadSmall: () => `<svg width="9" height="9" viewBox="0 0 9 9" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M8.625 1.5V3.75H6.375" stroke-width="0.75" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
										<path d="M0.375 7.5V5.25H2.625" stroke-width="0.75" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
										<path d="M1.31625 3.37411C1.50644 2.83666 1.82967 2.35614 2.2558 1.97739C2.68193 1.59865 3.19705 1.33402 3.75311 1.20821C4.30917 1.08239 4.88803 1.09949 5.4357 1.2579C5.98336 1.41632 6.48197 1.71088 6.885 2.11411L8.625 3.74911M0.375 5.24911L2.115 6.88411C2.51803 7.28735 3.01664 7.58191 3.5643 7.74032C4.11197 7.89874 4.69083 7.91583 5.24689 7.79002C5.80295 7.6642 6.31807 7.39957 6.7442 7.02083C7.17033 6.64209 7.49356 6.16157 7.68375 5.62411" stroke-width="0.75" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
									</svg>`,

	// Статусы (Бейджи)
	status: (type, text, icon = '') => {
		return `<div class="status ${type}">
			${icon}
			${text}
		</div>`;
	},

	// ГОТОВ
	statusBlock: (status, title, description = '') => {

		let icon;
		if (status === 'ok') {
			icon = `${Atoms.iconOk()}`;
		} else if (status === 'load') {
			icon = `${Atoms.iconLoad()}`;
		} else if (status === 'error') {
			icon = `${Atoms.iconError()}`;
		} else {
			icon = ``;
		}

		return `<div class="status-block">
						<div class="status ${status}">
						${icon}${title}
						</div>
						${!!description ? `<div class="description-doc">${description}</div>` : ''}
					</div>`;
	},

	// ГОТОВ paymentStep
	statusLabel: (status, text) => {
		const icon = status === 'ok' ? `${Atoms.iconCheckSmall()}` : '';
		return `<div class="light-status ${status}">${icon} ${text}</div>`;
	},

	// ГОТОВ paymentStep
	payBlock: (link, politic, text) => {

		let update_title, update_link, update_disabled, isPreparing;
		if (link === '!!#') {
			update_title = 'Оплата просрочена';
			update_link = '!#';
			update_disabled = 'disabled'
		} else {
			const payUrl = /^https?:\/\//i.test(link) ? link : `https://${link}`;
			isPreparing = !link;
			update_title = isPreparing || link === '!#' ? 'Готовим ссылку...' : 'Оплатить';
			update_link = isPreparing || link === '!#' ? 'javascript:void(0)' : payUrl;
			update_disabled = '';
		}

		// SVG-счётчик с круговой шкалой
		const loaderHtml = isPreparing && link !== '!#'
			? `<span class="btn-timer" data-seconds="30">
				<svg viewBox="0 0 24 24">
					<circle class="btn-timer__bg" cx="12" cy="12" r="10"></circle>
					<circle class="btn-timer__progress" cx="12" cy="12" r="10"></circle>
				</svg>
				<span class="btn-timer__num">30</span>
		   </span>`
			: '';

		return `<div class="pay-block">
						<span>${text}</span>
						<a href="${update_link}" class="green-btn pay-first-step" ${update_disabled}>
							<span>${update_title}</span>
							${loaderHtml}
						</a>
						${politic ? `<p>Внося предоплату, вы соглашаетесь с условиями <a href="${politic}">договора-оферты</a></p>` : ''}
					</div>`;

	},

	// ГОТОВ paymentStep
	donePayment: (price) => `<div class="done-payment">
								<div class="label-done-payment">Выполнено</div>
								<div class="title">Оплачено всего: ${price} ₽ · этап «Путёвка полностью оплачена»</div>
							</div>`,

	// ГОТОВ secondItemDoc
	labelBtnBlock: (status = '', error, doc_id, child_id) => {

		// В обработке load iconLoadSmall()
		// Загружено success iconCheckSmall()

		console.log(status);

		const disabled_class = error ? 'disabled' : '';

		return `${error ? `<div class="error-span">${error}</div>` : ''}
				<div class="label-btn-block">
						${status !== ''
				? `<div class="label-block">
											${(status === 'load') ? `${Atoms.iconLoadSmall()}` : `${Atoms.iconCheckSmall()}`}
											${(status === 'load') ? `В обработке` : `Загружено`}
										</div>`
				: `<input type="file" class="hidden-file-input" data-child-id="${child_id}" data-doc-id="${doc_id}" accept=".jpg,.jpeg,.pdf" style="display: none;">
					<button type="button" class="green-btn loading-document label-trigger" data-child-id="${child_id}" data-doc-id="${doc_id}" ${disabled_class}>Загрузить</button>`
			}
					</div>`;
	},

	iconNotTransfer: () => {
		return `<svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M9 3L3 9" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
						<path d="M3 3L9 9" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
					</svg>`;
	},

	iconPayTransfer: () => {
		return `<svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M7.0493 0.5L2.82394 4.72958L0.5 1.97887" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
				</svg>`;
	},

	iconLoadTransfer: () => {
		return `<svg width="9" height="9" viewBox="0 0 9 9" fill="none" xmlns="http://www.w3.org/2000/svg">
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
					</svg>`;
	},

	// ГОТОВ
	labelTransfer: (status) => {

		console.log(status);


		let icon, text;

		if (status === 'no') {
			icon = `${Atoms.iconNotTransfer()}`;
			text = 'Трансфер не требуется'
		} else if (status === 'pay') {
			icon = `${Atoms.iconPayTransfer()}`;
			text = 'Оплачено';
		} else if (status === 'with_wish') {
			icon = `${Atoms.iconLoadTransfer()}`;
			text = 'Обрабатываем пожелания';
		} else {
			icon = `${Atoms.iconError()}`;
			text = 'Ошибка в трансфере'
		}

		return `<div class="status-block-transfer">
						${icon}
						${text}
					</div>`;
	},

};

// ==========================================
// МОЛЕКУЛЫ (Комбинации атомов с легкой логикой)
// ==========================================
const Molecules = {

	// ГОТОВ paymentBlock
	paymentStep: (data) => {

		const { title, descr, payDescr, showPayButton, statusLabel, className, sertif, deadline_sertif, second_price, second_deadline, link, politic, final_prace } = data;

		const wordsToFind = ['second', 'third'];
		const found = wordsToFind.some(word => className.includes(word));

		const link_to_politic = !found ? politic : null;

		const paid = showPayButton ? `${Atoms.payBlock(link, link_to_politic, payDescr)}` : ``;
		const status_label = statusLabel ? `${Atoms.statusLabel('ok', 'Оплачено')}` : ``;

		const label = statusLabel ? 'succes-label' : 'error-label';

		return `
            <div class="${className}">
					<div class="top-info-block ${label}">
						<div class="left-block">
							<div class="title">${title}</div>
							<div class="descr">${descr}</div>
						</div>
						<div class="right-block">
							${status_label}
							${paid}
						</div>
					</div>
					${Molecules.sertifBlock(sertif, deadline_sertif, second_price, second_deadline)}
					${final_prace ? Atoms.donePayment(final_prace) : ''}
				</div>
        `;
	},

	// ГОТОВ paymentStep
	sertifBlock: (status = 'base', daedline = '20.05.2099', second_price = '', second_deadline = '') => {

		let result = '';
		if (status === 'base') {
			result = `<div class="sertif-block first-sertif-block">
					<div class="title">Будете ли вы использовать сертификат для оплаты части путёвки?</div>
					<div class="descr">Это влияет на сумму второй части оплаты.</div>
					<div class="container-btn-block">
						<button type="button" class="green-btn click-sertif" data-slug="464" data-daedline="${daedline}" data-second-price="${second_price}" data-second-deadline="${second_deadline}">Да, будет сертификат</button>
						<button type="button" class="white-btn click-sertif" data-slug="654">Нет, без сертификата</button>
					</div>
					<div class="ather-website"> 
					<p>Условия получения сертификата: <a href="https://coo-molod.ru/" target="_blank">сайт ЦО "Молодежный</a></p>
					</div>
				</div>`;
		} else if (status === 'load') {
			result = `<div class="sertif-block second-sertif-block error-label">
					<div class="label-block error label-sertif">Не предоставлен</div>
					<div class="title">Сертификат</div>
					<div class="descr"><b>Оригинал Сертификата необходимо предоставить в офис <span>до ${daedline}.</span> После этой даты будет выставлена ссылка на доплату</b></div>
					<div class="ather-website"> 
					<p>Условия получения сертификата: <a href="https://coo-molod.ru/" target="_blank">сайт ЦО "Молодежный</a></p>
					</div>
				</div>`;
		} else if (status === 'ok') {
			result = `<div class="sertif-block third-sertif-block">
					<div class="label-block label-sertif">
						<svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M7.0493 0.5L2.82394 4.72958L0.5 1.97887" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
						</svg>
						Предоставлен
					</div>
					<div class="title">Сертификат</div>
					<div class="descr">Оригинал Сертификата предоставлен</div>
				</div>`;
		} else if (status === 'end') {
			result = `<div class="sertif-block third-sertif-block deadline-has">
								<div class="label-block error label-sertif">Не предоставлен</div>
								<div class="title">Сертификат</div>
								<div class="descr">Срок предоставления оригинала Сертификата прошёл. Менеджер выставил ссылку на доплату за путёвку</div>
							</div>`
		} else {
			result = '';
		}

		return result;
	},

	// ГОТОВ documentsBlock
	firstItemDoc: ({ description }) => {

		// <div class="ttl">Договор-оферта</div>

		return `<div class="item-doc">
						<div class="click-toggle-doc">
							<div class="status-block"></div>
							<div class="top-block-doc">
								<div class="title-doc toggle-title-doc">
									${Atoms.iconAccordion()}
									Договор-оферта
								</div>
							</div>
						</div>
						<div class="container-toggle-doc content-doc">
							<div class="dscr">${description}</div>
						</div>
					</div>`;
	},

	// ГОТОВ documentsBlock
	secondItemDoc: ({ deadline, documents }) => {

		const documentsList = documents.map((doc) => {
			// Если есть ошибка, выводим блок с ошибкой
			return `
            <div class="item-list-doc">
					<div class="item-block-doc">
						<div class="title-item-doc">${doc.title}</div>
						<div class="description-item-doc">${doc.description}</div>
					</div>
					${Atoms.labelBtnBlock(doc.status, doc.error, doc.id, doc.child_id)}
            </div>
			`;
		}).join('');

		const success = documents.filter(el => el.status !== 'success').length;
		const error_label = !!success ? 'error-label' : 'success-label';

		return `<div class="item-doc ${error_label}">

						<div class="click-toggle-doc">
							${!!success
				? `${Atoms.statusBlock('error', 'Незавершённое действие', deadline)}`
				: `${Atoms.statusBlock('ok', 'Выполнено')}`}
							<div class="top-block-doc">
								<div class="title-doc toggle-title-doc">
									${Atoms.iconAccordion()}
									Документы ребёнка
								</div>
								<p class="info-text">Нужна помощь? Если возникли сложности с добавлением файлов, просим вас прислать их на электронную почту <a href="mailto:info@art-lichnost.ru">info@art-lichnost.ru</a></p>
								${!!success ? `<div class="description-doc">${deadline}</div>` : ''}
							</div>
						</div>

						<div class="container-toggle-doc container-list-doc">
							${documentsList}
						</div>
					</div>`;
	},

	// ГОТОВ documentsBlock
	thirdItemDoc: ({ firstStep, secondStep, thirdStep, status, deadline, deal_id }) => {

		let content;

		if (status === 'base') {
			content = `${Molecules.startStep(firstStep)}
							${Molecules.firstStep(firstStep)}
							${Molecules.secondStep(secondStep)}
							${Molecules.thirdStep(thirdStep)}`;
		} else if (status === 'load') {
			content = `<div class="open-contract-block active" >
								<button type="button" class="green-btn open-contract is-preparing" disabled>
									<span>Подготавливаем документы...</span>
								</button>
							</div>`;
		} else if (status === 'link') {
			content = `<div class="open-contract-block active" >
							<button type="button" class="green-btn open-contract" data-deal-id="${deal_id}">Подписать договор</button>
						</div>`;
		} else if (status === 'error') {
			content = `<div class="open-contract-block error active" >
								<p class="error-class">${Atoms.iconError()} Документ не удалось создать. Обратитесь в офис по телефону: <a href="tel:+78127010919">+7 812 701 09 19</a></p>
							</div>`;
		} else if (status === 'pre-final') {
			content = `<div class="open-contract-block error active" >
								<p class="error-class">${Atoms.iconError()} Документ не удалось отправить на почту. Обратитесь в офис по телефону: <a href="tel:+78127010919">+7 812 701 09 19</a></p>
							</div>`;
		} else if (status === 'final') {
			content = `${Molecules.endStep()}`;
		} else {
			content = ``;
		}

		const error_label = status !== 'final' ? 'error-label' : '';

		return `<div class="item-doc item-doc-steps ${error_label}">
							<div class="click-toggle-doc">
								${status !== 'final'
				? `${Atoms.statusBlock('error', 'В разработке', deadline)}`
				: `${Atoms.statusBlock('ok', 'Выполнено')}`}
								<div class="top-block-doc">
									<div class="title-doc toggle-title-doc">
										${Atoms.iconAccordion()}
										Анкеты и согласия
									</div>
									<p class="info-text">Нужна помощь? Если у вас возникли сложности с внесением информации, обратитесь в офис по телефону <a href="tel:+78127010919">+7 812 701 09 19</a></p>
									${status !== 'final' ? `<div class="description-doc">${deadline}</div>` : ''}
								</div>
							</div>
							<div class="container-toggle-doc container-toggle-steps" data-deal-id="${deal_id}">
								${content}
							</div>
						</div>`;
	},

	// ГОТОВ thirdItemDoc
	firstStep: (firstStep) => {

		const {
			child_fio,
			child_birthdate,
			child_address_city,
			child_address_st,
			child_address_home,
			birth_cert_series,
			birth_cert_number,
			birth_cert_issued_by,
			birth_cert_issue_date,
			same_address
		} = firstStep;

		return `<div class="step-block step-1">
                    <p>Проверьте и при необходимости исправьте данные. Поля, заполненные из CRM, уже подставлены.</p>
                    <div class="anketa-form">
                        <!-- Подзаголовок: Ребенок -->
                        <h3 class="title-section-form">Ребёнок</h3>

                        <!-- ФИО -->
                        <div class="form-group">
                            <label for="child_fio">ФИО</label>
                            <input type="text" name="child_fio" id="child_fio" value="${child_fio || ''}" placeholder="Иванов Иван Иванович" disabled required>
                        </div>

                        <!-- Дата рождения -->
                        <div class="form-group">
                            <label for="child_birthdate">Дата рождения</label>
                            <input type="date" name="child_birthdate" id="child_birthdate" value="${child_birthdate || ''}" placeholder="дд.мм.гггг" disabled required>
                        </div>

                        <!-- Адрес регистрации (город) -->
                        <div class="form-group">
                            <label for="child_address_city">Адрес регистрации <br>(город)</label>
                            <input type="text" name="child_address_city" id="child_address_city" value="${child_address_city || ''}" placeholder="Город">
                        </div>

                        <!-- Адрес регистрации (улица, дом) -->
                        <div class="form-group">
                            <label for="child_address_st">Адрес регистрации <br>(улица, дом)</label>
                            <input type="text" name="child_address_st" id="child_address_st" value="${child_address_st || ''}" placeholder="Улица, дом">
                        </div>

                        <!-- Адрес регистрации (квартира) -->
                        <div class="form-group">
                            <label for="child_address_home">Адрес регистрации <br>(квартира)</label>
                            <input type="text" name="child_address_home" id="child_address_home" value="${child_address_home || ''}" placeholder="Квартира">
                        </div>

                        <!-- Чекбокс -->
                        <div class="form-group checkbox-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="same_address" ${same_address ? 'checked' : ''}>
                                <span class="checkbox-text">Адрес совпадает с регистрацией законного представителя</span>
                            </label>
                        </div>

                        <!-- Серия свидетельства -->
                        <div class="form-group">
                            <label for="birth_cert_series">Серия свидетельства о рождении</label>
                            <input type="text" name="birth_cert_series" id="birth_cert_series" value="${birth_cert_series || ''}" placeholder="Например: III-AK">
                        </div>

                        <!-- Номер свидетельства -->
                        <div class="form-group">
                            <label for="birth_cert_number">Номер свидетельства о рождении</label>
                            <input type="text" name="birth_cert_number" id="birth_cert_number" value="${birth_cert_number || ''}" placeholder="Номер свидетельства">
                        </div>

                        <!-- Кем выдано -->
                        <div class="form-group">
                            <label for="birth_cert_issued_by">Кем выдано</label>
                            <input type="text" name="birth_cert_issued_by" id="birth_cert_issued_by" value="${birth_cert_issued_by || ''}" placeholder="Кем выдано свидетельство">
                        </div>

                        <!-- Дата выдачи -->
                        <div class="form-group">
                            <label for="birth_cert_issue_date">Дата выдачи</label>
                            <input type="date" name="birth_cert_issue_date" id="birth_cert_issue_date" value="${birth_cert_issue_date || ''}" placeholder="Дата выдачи свидетельства">
                        </div>

                        <!-- Подвал формы (Пагинация и кнопка) -->
                        <div class="form-footer">
                            <div class="step-indicator">Шаг: 1/3</div>
                            <button type="button" class="green-btn next-step-btn">Следующий шаг</button>
                        </div>
                    </div>
                </div>`;
	},

	// ГОТОВ thirdItemDoc
	secondStep: (secondStep) => {

		const {
			parent_fio,
			passport_series,
			passport_number,
			passport_issued_by,
			passport_issue_date,
			passport_department_code,
			address_city,
			address_st,
			address_home,
			email,
			phone,
			birthdate,
			parent_relationship
		} = secondStep;

		return `<div class="step-block step-2">
                    <p>Проверьте и при необходимости исправьте данные. Поля, заполненные из CRM, уже подставлены.</p>
                    <div class="anketa-form">
                        <!-- Подзаголовок: Родитель -->
                        <h3 class="title-section-form">Родитель</h3>

                        <!-- ФИО -->
                        <div class="form-group">
                            <label for="parent_fio">ФИО</label>
                            <input type="text" name="parent_fio" id="parent_fio" value="${parent_fio || ''}" placeholder="Иванов Иван Иванович" disabled required>
                        </div>

                        <!-- Серия паспорта -->
                        <div class="form-group">
                            <label for="passport_series">Серия паспорта</label>
                            <input type="text" name="passport_series" id="passport_series" value="${passport_series || ''}" placeholder="Серия из четырёх цифр" required>
                        </div>

                        <!-- Номер паспорта -->
                        <div class="form-group">
                            <label for="passport_number">Номер паспорта</label>
                            <input type="text" name="passport_number" id="passport_number" value="${passport_number || ''}" placeholder="Номер из шести цифр" required>
                        </div>

                        <!-- Кем выдан -->
                        <div class="form-group">
                            <label for="passport_issued_by">Кем выдан</label>
                            <input type="text" name="passport_issued_by" id="passport_issued_by" value="${passport_issued_by || ''}" placeholder="Орган, выдавший паспорт, как в документе" required>
                        </div>

                        <!-- Дата выдачи -->
                        <div class="form-group">
                            <label for="passport_issue_date">Дата выдачи</label>
                            <input type="date" name="passport_issue_date" id="passport_issue_date" value="${passport_issue_date || ''}" placeholder="Дата выдачи паспорта" required>
                        </div>

                        <!-- Код подразделения -->
                        <div class="form-group">
                            <label for="passport_department_code">Код подразделения</label>
                            <input type="text" name="passport_department_code" id="passport_department_code" value="${passport_department_code || ''}" placeholder="Код подразделения" required>
                        </div>

                       <!-- Адрес регистрации (город) -->
                        <div class="form-group">
                            <label for="address_city">Адрес регистрации (город)</label>
                            <input type="text" name="address_city" id="address_city" value="${address_city || ''}" placeholder="Город">
                        </div>

								<!-- E-mail -->
                        <div class="form-group">
                            <label for="email">E-mail</label>
                            <input type="email" name="email" id="email" value="${email || ''}" placeholder="name@mail.ru" disabled required>
                        </div>

								<!-- Адрес регистрации (улица, дом) -->
                        <div class="form-group">
                            <label for="address_st">Адрес регистрации (улица, дом)</label>
                            <input type="text" name="address_st" id="address_st" value="${address_st || ''}" placeholder="Улица, дом">
                        </div>

                        <!-- Телефон -->
                        <div class="form-group">
                            <label for="phone">Телефон</label>
                            <input type="tel" name="phone" id="phone" value="${phone || ''}" placeholder="+7 (921) 000-00-00" disabled required>
                        </div>

								<!-- Адрес регистрации (квартира) -->
                        <div class="form-group">
                            <label for="address_home">Адрес регистрации (квартира)</label>
                            <input type="text" name="address_home" id="address_home" value="${address_home || ''}" placeholder="Квартира">
                        </div>

                        <!-- Дата рождения -->
                        <div class="form-group">
                            <label for="birthdate">Дата рождения</label>
                            <input type="date" name="birthdate" id="birthdate" value="${birthdate || ''}" placeholder="" disabled required>
                        </div>

                        <!-- Кем приходитесь ребёнку -->
                        <div class="form-group last-form-group">
                            <label for="parent_relationship">Кем приходитесь ребёнку</label>
                            <input type="text" name="parent_relationship" id="parent_relationship" value="${parent_relationship || ''}" placeholder="Мама, папа, опекун" required>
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
                </div>`;
	},

	// ГОТОВ thirdItemDoc
	thirdStep: (thirdStep) => {

		const {
			parent2_id,
			no_second_parent,
			parent2_fio,
			parent2_email,
			parent2_phone,
			experience,
			nutrition_features,
			health_features,
			behavior_features,
			additional_contact,
			chronic_diseases = '',
			past_surgeries_injuries = '',
			infectious_diseases = '',
			prohibited_medications = '',
			special_medications = '',
			allergies = '',
			physical_activity_restrictions = '',
			special_needs_features = '',
			motion_sickness = '',
			deal_id,
			type,
			place
		} = thirdStep;


		const parent2_fio_disabled = parent2_fio ? 'disabled' : '';
		const parent2_email_disabled = parent2_email ? 'disabled' : '';
		const parent2_phone_disabled = parent2_phone ? 'disabled' : '';

		const experience_block = false
			? `<div class="form-group group-radio-label">
					<label class="group-label"><b>Опыт пребывания без родителей</b></label>
					<label class="checkbox-label radio-label">
						<input type="radio" name="experience" value="first_time" ${experience === 'first_time' ? 'checked' : ''}>
						<span class="circle"></span>
						<span class="checkbox-text">Ребёнок впервые самостоятельно выезжает без родителей</span>
					</label>
					<label class="checkbox-label radio-label">
						<input type="radio" name="experience" value="has_experience" ${experience === 'has_experience' ? 'checked' : ''}>
						<span class="circle"></span>
						<span class="checkbox-text">У ребёнка есть опыт поездок с организованной группой</span>
					</label>
				</div>`
			: '';

		// type 816 ИП или 814 ООО
		// place 914 Сверхновая или 912 Золотая долина 
		const health_features_select = (type == 816 && place == 914)
			? `
				<div class="form-group">
					<label for="chronic_diseases"><b>Хронические заболевания</b> Вашего ребенка</label>
					<textarea name="chronic_diseases" id="chronic_diseases" rows="2" placeholder="Укажите хронические заболевания, если есть">${chronic_diseases || ''}</textarea>
				</div>
				<div class="form-group">
					<label for="past_surgeries_injuries"><b>Перенесенные операции, травмы</b> (и когда)</label>
					<textarea name="past_surgeries_injuries" id="past_surgeries_injuries" rows="2" placeholder="Например: аппендэктомия в 2022 г., перелом руки в 2023 г.">${past_surgeries_injuries || ''}</textarea>
				</div>
				<div class="form-group">
					<label for="infectious_diseases"><b>Перенесенные инфекционные заболевания</b> (ветрянка, корь, краснуха, скарлатина и т.д.)</label>
					<textarea name="infectious_diseases" id="infectious_diseases" rows="2" placeholder="Перечислите перенесенные инфекции и примерный год">${infectious_diseases || ''}</textarea>
				</div>
				<div class="form-group">
					<label for="prohibited_medications"><b>Лекарства, недопустимые для лечения</b> Вашего ребенка</label>
					<textarea name="prohibited_medications" id="prohibited_medications" rows="2" placeholder="Препараты, вызывающие непереносимость или противопоказанные ребенку">${prohibited_medications || ''}</textarea>
				</div>
				<div class="form-group">
					<label for="special_medications"><b>Употребляет ли Ваш ребенок лекарственные спец. препараты</b> (указать какие и приложить рекомендации лечащего врача)</label>
					<textarea name="special_medications" id="special_medications" rows="2" placeholder="Название препарата, дозировка, режим приема">${special_medications || ''}</textarea>
				</div>
				<div class="form-group">
					<label for="allergies"><b>Аллергия</b> (на пищу, лекарства, растения, насекомых)</label>
					<textarea name="allergies" id="allergies" rows="2" placeholder="Укажите аллергены и характер реакции">${allergies || ''}</textarea>
				</div>
				<div class="form-group">
					<label for="motion_sickness"><b>Укачивает ли в транспорте</b>(что принимаете)</label>
					<textarea name="motion_sickness" id="motion_sickness" rows="2" placeholder="Например: укачивает в автобусе, принимает Драмину">${motion_sickness || ''}</textarea>
				</div>
				<div class="form-group">
					<label for="special_needs_features"><b>Любые физические, психологические или умственные особенности Вашего ребенка,</b> которые требуют особого внимания</label>
					<textarea name="special_needs_features" id="special_needs_features" rows="2" placeholder="Особенности развития, поведения или адаптации">${special_needs_features || ''}</textarea>
				</div>
				<div class="form-group">
					<label for="physical_activity_restrictions"><b>Освобождение от физических нагрузок</b> (указать, от каких именно)</label>
					<textarea name="physical_activity_restrictions" id="physical_activity_restrictions" rows="2" placeholder="Например: освобождение от бега, плавания, прыжков">${physical_activity_restrictions || ''}</textarea>
				</div>
			` : `
				<div class="form-group">
					<label for="health_features"><b>Особенности здоровья,</b> о которых нам важно знать</label>
					<textarea name="health_features" id="health_features" rows="3" placeholder="Особенности здоровья, физические ограничения по мед. показаниям">${health_features || ''}</textarea>
				</div>
			`;

		return `<div class="step-block step-3">
                    <div class="anketa-form">
                        <!-- Блок: Второй родитель -->
                        <h3 class="title-section-form">Второй родитель</h3>

                        <!-- Кастомный чекбокс (зеленый с галочкой) -->
                        <div class="form-group checkbox-group">
                            <label class="checkbox-label">
                                <!-- Ставим checked, если no_second_parent === true -->
                                <input type="checkbox" name="no_second_parent" value="yes" ${no_second_parent ? 'checked' : ''} id="no_second_parent">
                                <span class="checkbox-text">Не указывать второго родителя</span>
                            </label>
                        </div>

                        <!-- Поля второго родителя (их будет скрывать/показывать JS) -->
                        <!-- Если чекбокс отмечен, поля нужно скрыть сразу при рендере через style="display: none;" -->
                        <div class="second-parent-fields" id="second-parent-fields" style="display: ${no_second_parent ? 'none' : 'flex'};">
                            <div class="form-group">
                                <label for="parent2_fio">ФИО</label>
                                <input type="text" name="parent2_fio" id="parent2_fio" value="${parent2_fio || ''}" placeholder="Иванов Иван Иванович" ${parent2_fio_disabled}>
                            </div>
                            <div class="form-group">
                                <label for="parent2_email">E-mail</label>
                                <input type="email" name="parent2_email" id="parent2_email" value="${parent2_email || ''}" placeholder="name@mail.ru" ${parent2_email_disabled}>
                            </div>
                            <div class="form-group">
                                <label for="parent2_phone">Телефон</label>
                                <input type="tel" name="parent2_phone" id="parent2_phone" value="${parent2_phone || ''}" placeholder="+7 (921) 000-00-00" ${parent2_phone_disabled}>
                            </div>
                        </div>

                        <!-- Анкета. Мой ребёнок -->
                        <h3 class="title-section-form">Анкета. Мой ребёнок</h3>

                        <!-- Опыт пребывания -->
                        ${experience_block}

                        <!-- Особенности питания -->
                        <div class="form-group">
                            <label for="nutrition_features"><b>Особенности питания</b> (по мед. показаниям)</label>
                            <textarea name="nutrition_features" id="nutrition_features" rows="2" placeholder="Запрет на определенные пищевые продукты, диета, ограничения по рекомендации врача">${nutrition_features || ''}</textarea>
                        </div>

                        <!-- Особенности здоровья -->
                        ${health_features_select}

                        <!-- Особенности поведения -->
                        <div class="form-group">
                            <label for="behavior_features"><b>Особенности поведения</b> (если они есть)</label>
                            <textarea name="behavior_features" id="behavior_features" rows="3" placeholder="Взаимодействие со сверстниками, взаимодействие со взрослыми">${behavior_features || ''}</textarea>
                        </div>

                        <!-- Дополнительный контакт -->
                        <div class="form-group">
                            <label for="additional_contact">Дополнительный контакт для связи</label>
                            <p class="field-description" style="font-size: 12px; color: #888; margin-bottom: 8px; line-height: 1.4;">
                                Сведения о лице, которому в соответствии с п.5 ч.5 ст. 19 Федерального закона от 21.11.2011 г. № 323-ФЗ «Об основах охраны здоровья граждан в РФ» может быть передана информация о состоянии здоровья ребёнка, в случае невозможности связаться с вами
                            </p>
                            <textarea name="additional_contact" id="additional_contact" rows="3" placeholder="ФИО, номер телефона, кому приходится ребёнку">${additional_contact || ''}</textarea>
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
												<input type="hidden" name="deal_id" id="deal_id" value="${deal_id || ''}">
												<input type="hidden" name="type" id="type" value="${type || ''}">
												<input type="hidden" name="place" id="place" value="${place || ''}">
												<input type="hidden" name="parent2_id" id="parent2_id" value="${parent2_id || 0}">

												<input type="hidden" name="parent2_update_phone" id="parent2_update_phone" value="${!parent2_phone}">
												<input type="hidden" name="parent2_update_mail" id="parent2_update_email" value="${!parent2_email}">
                                <!-- Кнопка "Отправить" -->
                                <!--<button type="submit" class="green-btn submit-btn">Отправить</button> -->
                            </div>
                        </div>
                    </div>
                </div>`;
	},

	// ГОТОВ thirdItemDoc
	endStep: () => {
		return `
			<div class="step-block step-end active">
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
		`;
	},

	// ГОТОВ thirdItemDoc
	startStep: () => {
		// <h3 class="title-step-block">Заполните документы для поездки</h3>
		return `<div class="step-block step-start active">
						<div class="container-btn">
							<button type="button" class="green-btn enter-details">Заполнить данные</button>
						</div>
					</div>`;
	},

	// ГОТОВ documentsBlock
	fourthItemDoc: ({ archive, contract, parents }) => {
		// ${Molecules.fourthItemBlock('first-block', archive.title, archive.description, archive.link)}
		// first-block или fourth-block
		return `<div class="item-doc">
					<div class="click-toggle-doc">
						<div class="status-block">
						</div>
						<div class="top-block-doc">
							<div class="title-doc toggle-title-doc">
								${Atoms.iconAccordion()}
								Документы для компенсации
							</div>
							<p class="info-text">Нужна помощь? Если у вас возникли сложности с внесением информации или дополнительные вопросы, обратитесь в офис по телефону <a href="+78127010919">+7 812 701 09 19</a></p>
						</div>
					</div>
					<div class="container-toggle-doc content-doc">
						<div class="item-compensation">
							${Molecules.fourthArciveBlock('first-block', archive.title, archive.description, archive.link)}
							${!contract ? `${Molecules.selectParents(parents)} ${Molecules.infoParent(parents)}`
				: `${Molecules.fourthItemBlock('fourth-block', contract.title, contract.description, contract.link)}`}
						</div>
					</div>
				</div>`;
	},

	// ГОТОВ fourthItemDoc
	fourthItemBlock: (class_name, title, description, link) => {

		const isPreparing = !link;
		const update_title = isPreparing || link === '!#' ? 'Готовим ссылку...' : 'Скачать';
		const update_dwnld = isPreparing || link === '!#' ? '' : 'download';
		const update_link = isPreparing || link === '!#' ? 'javascript:void(0)' : link;
		const error_class = link === '!#' ? 'error-class' : '';

		// SVG-счётчик с круговой шкалой (длина окружности для r=10 равна ~62.83)
		const loaderHtml = isPreparing && link !== '!#'
			? `<span class="btn-timer" data-seconds="30">
				<svg viewBox="0 0 24 24">
					<circle class="btn-timer__bg" cx="12" cy="12" r="10"></circle>
					<circle class="btn-timer__progress" cx="12" cy="12" r="10"></circle>
				</svg>
				<span class="btn-timer__num">30</span>
		   </span>`
			: '';

		return `<div class="i-compensation ${class_name} active">
				<div class="left">
					<span>${title}</span>
					${description ? `<p class="${error_class}">${description}</p>` : ''}
				</div>
				${link !== '!#' ? `<a href="${update_link}" ${update_dwnld} class="white-btn ${isPreparing ? 'is-preparing' : ''}">
					<span>${update_title}</span>
					${loaderHtml}
				</a>` : ``}
			</div>`;
	},

	fourthArciveBlock: (class_name, title, description, link) => {

		const isPreparing = !link;
		const update_title = isPreparing || link === '!#' ? 'Готовим ссылку...' : 'Скачать';
		const update_dwnld = isPreparing || link === '!#' ? '' : 'download';
		const update_link = isPreparing || link === '!#' ? 'javascript:void(0)' : link;
		const error_class = link === '!#' ? 'error-class' : '';

		return `<div class="i-compensation ${class_name} active">
				<div class="left">
					<span>${title}</span>
					${description ? `<p class="${error_class}">${description}</p>` : ''}
				</div>
				<a href="${update_link}" ${update_dwnld} class="white-btn ${isPreparing ? 'is-preparing' : ''}">
					<span>${update_title}</span>
				</a>
			</div>`;
	},


	// ГОТОВ fourthItemDoc
	selectParents: (parents) => {

		// Генерируем радиокнопки динамически
		const radiosHTML = Array.isArray(parents) && parents.length > 0
			? parents
				.filter((parent) => parent && parent.id && parent.parent_fio)
				.map((parent, index) => `
					<label class="checkbox">
						<input type="radio" name="parent" value="${parent.id}" aria-label="${parent.parent_fio}" ${index === 0 ? 'checked' : ''}>
						<span class="circle"></span>
						<span class="title">${parent.parent_fio}</span>
						<!-- <span class="descr">${index === 0 ? 'Родитель, на чьё имя договор' : 'Родитель 2'}</span> -->
					</label>
				`).join('')
			: '';


		return `<div class="i-compensation second-block active">
                <div class="title-second-block">На кого оформить договор?</div>

                <div class="parents-checkbox">
                    ${radiosHTML}
                </div>

                <p>Второго родителя нет в списке? Свяжитесь, пожалуйста, с офисом: <a href="+78127010919">+7 812 701 09 19</a></p>
                <p style="display:none;">Договор подписан и готов для скачивания.</p>

                <button type="button" class="green-btn next-block">Проверить и подтвердить данные</button>
            </div>`;
	},

	// ГОТОВ fourthItemDoc
	infoParent: (parents) => {
		// Вспомогательная функция: генерирует строку с data-атрибутами для конкретного поля
		const getDataAttrs = (fieldName) => {
			return parents.map(parent => {
				const value = parent[fieldName] || '';
				// Экранируем кавычки, чтобы не сломать HTML
				const safeValue = String(value).replace(/"/g, '&quot;');
				return `data-${fieldName}-${parent.id}="${safeValue}"`;
			}).join(' ');
		};

		// Значения по умолчанию (первый родитель) для отображения при первой загрузке
		const defaultParent = parents[0] || {};

		return `<div class="i-compensation third-block container-block">
                <div class="text-block">
                    <p class="text-compensation">Договор будет оформлен на ${defaultParent.parent_fio}. Проверьте, пожалуйста, правильность вносимых данных.</p>
                    <p class="download-class">скачать до 01.06.2026</p>
                </div>

                <form class="compensation-form">

							<input type="hidden" name="program_id" id="program_id" autocomplete="off" 
                               value="${defaultParent.program_id || ''}" 
										 disabled
                               ${getDataAttrs('program_id')}
                               >
							<input type="hidden" name="parent_id" id="parent_id" autocomplete="off" 
                               value="${defaultParent.parent_id || ''}" 
										 disabled
                               ${getDataAttrs('parent_id')}
                               >
							<input type="hidden" name="phone_id" id="phone_id" autocomplete="off" 
                               value="${defaultParent.phone_id || ''}" 
										 disabled
                               ${getDataAttrs('phone_id')}
                               >
							<input type="hidden" name="phone_type" id="phone_type" autocomplete="off" 
                               value="${defaultParent.phone_type || ''}" 
										 disabled
                               ${getDataAttrs('phone_type')}
                               >

							<input type="hidden" name="requisite_id" id="requisite_id" autocomplete="off" 
                               value="${defaultParent.requisite_id || ''}" 
										 disabled
                               ${getDataAttrs('requisite_id')}
                               >

                    <!-- ФИО -->
                    <div class="form-group">
                        <label for="parent_fio">ФИО</label>
                        <input type="text" name="parent_fio" id="parent_fio" autocomplete="off" 
                               value="${defaultParent.parent_fio || ''}" 
										 disabled
                               ${getDataAttrs('parent_fio')}
                               placeholder="Иванова Мария Ивановна" required>
                    </div>

                    <!-- Серия паспорта -->
                    <div class="form-group">
                        <label for="passport_series">Серия паспорта</label>
                        <input type="text" name="passport_series" id="passport_series" autocomplete="off" 
                               value="${defaultParent.passport_series || ''}"
                               ${getDataAttrs('passport_series')}
                               placeholder="1234" required>
                    </div>

                    <!-- Номер паспорта -->
                    <div class="form-group">
                        <label for="passport_number">Номер паспорта</label>
                        <input type="text" name="passport_number" id="passport_number" autocomplete="off" 
                               value="${defaultParent.passport_number || ''}"
                               ${getDataAttrs('passport_number')}
                               placeholder="567890" required>
                    </div>

                    <!-- Кем выдан -->
                    <div class="form-group">
                        <label for="passport_issued_by">Кем выдан</label>
                        <input type="text" name="passport_issued_by" id="passport_issued_by" autocomplete="off" 
                               value="${defaultParent.passport_issued_by || ''}"
                               ${getDataAttrs('passport_issued_by')}
                               placeholder="отделом УФМС России" required>
                    </div>

                    <!-- Дата выдачи -->
                    <div class="form-group">
                        <label for="passport_issue_date">Дата выдачи</label>
                        <input type="date" name="passport_issue_date" id="passport_issue_date" autocomplete="off" 
                               value="${defaultParent.passport_issue_date || ''}"
                               ${getDataAttrs('passport_issue_date')}
                               placeholder="14.06.2010" required>
                    </div>

                    <!-- Телефон -->
                    <div class="form-group">
                        <label for="phone">Телефон</label>
                        <input type="tel" name="phone" id="phone" autocomplete="off" 
                               value="${defaultParent.phone || ''}"
                               ${getDataAttrs('phone')}
                               placeholder="+7 (921) 000-00-00" required>
                    </div>

                    <!-- Адрес регистрации -->
                    <div class="form-group">
                        <label for="address_city">Адрес регистрации (город)</label>
                        <input type="text" name="address_city" id="address_city" autocomplete="off" 
                               value="${defaultParent.address_city || ''}"
                               ${getDataAttrs('address_city')}
                               placeholder="г. Санкт-Петербург" required>
                    </div>

							<!-- E-mail -->
                    <div class="form-group">
                        <label for="email">E-mail</label>
                        <input type="email" name="email" id="email" autocomplete="off" 
                               value="${defaultParent.email || ''}"
										 disabled
                               ${getDataAttrs('email')}
                               placeholder="name@mail.ru" required>
                    </div>

                    <!-- Адрес регистрации -->
                    <div class="form-group">
                        <label for="address_st">Адрес регистрации (улица, дом)</label>
                        <input type="text" name="address_st" id="address_st" autocomplete="off" 
                               value="${defaultParent.address_st || ''}"
                               ${getDataAttrs('address_st')}
                               placeholder="ул." required>
                    </div>

						   <!-- Дата рождения -->
                    <div class="form-group">
                        <label for="birthdate">Дата рождения</label>
                        <input type="date" name="birthdate" id="birthdate" autocomplete="off" 
                               value="${defaultParent.birthdate || ''}"
										 disabled
                               ${getDataAttrs('birthdate')}
                               placeholder="12.03.2014" required>
                    </div>

						   <!-- Адрес регистрации -->
                    <div class="form-group">
                        <label for="address_home">Адрес регистрации (квартира)</label>
                        <input type="text" name="address_home" id="address_home" autocomplete="off" 
                               value="${defaultParent.address_home || ''}"
                               ${getDataAttrs('address_home')}
                               placeholder="г. Санкт-Петербург, ул." required>
                    </div>

                    <!-- Кнопки -->
                    <div class="form-actions">
                        <button type="submit" class="green-btn send-info-document">Сформировать договор</button>
                        <button type="button" class="white-btn prev-block">Выбрать другого родителя</button>
                    </div>
                </form>
            </div>`;
	},

	// ГОТОВ  transferBlock
	transferCityBlock: ({ bus_id, direction, title, transfer_price, titlemodal, description, paylink, status, deadline, list_children, link_to_oferta, transfer_deal_id }) => {

		const parts = description.split(',');
		const dateTime = parts.slice(0, 2).join(',').trim();
		const dont_create_link = (status === 'error') ? 'dont-create-link' : '';

		const payUrl = /^https?:\/\//i.test(paylink) ? paylink : `https://${paylink}`;

		let resultHTML;

		if (status === 'base') {
			resultHTML = `<div class="btns-block">
					<div class="subtitle-transfer">до ${deadline}</div>
					<button type="submit" class="gray-btn transfer-submit" data-action-type="no" data-direction="${direction}" data-value-id="924">Не требуется</button>
					<button type="submit" class="green-btn open-modal-transfer" data-titlemodal="${titlemodal}" data-action-type="load" data-direction="${direction}" data-paylink="${paylink}" data-transfer-deal-id="${transfer_deal_id}" data-bus-id="${bus_id}">Оформить</button>
				</div>`;
		} else if (status === 'no' || status === 'with_wish') {
			resultHTML = `${Atoms.labelTransfer(status)}`;
		} else if (status === 'pay' || status === 'no-pay') {

			const visibleLimit = 5;
			const total = list_children.length;

			function getChildrenText(number) {
				const total = Math.abs(number) % 100;
				const total1 = total % 10;

				if (total > 10 && total < 20) {
					return `${number} детей`;
				}
				if (total1 > 1 && total1 < 5) {
					return `${number} ребёнка`;
				}
				if (total1 === 1) {
					return `${number} ребёнок`;
				}
				return `${number} детей`;
			}

			const liHTML = list_children.map((child, index) => {

				const classes = ['view'];

				// Формируем ФИО (Фамилия Имя)
				// Если отчество тоже нужно, добавь SECOND_NAME
				const fullName = `${child.LAST_NAME || ''} ${child.NAME || ''}`.trim();

				// Проверяем, является ли этот ребенок ребенком текущего родителя
				// children_ids — это глобальная переменная с массивом ID
				const isMyChild = typeof children_ids !== 'undefined' && children_ids.includes(String(child.ID));

				// Добавляем пометку "(ваш ребёнок)", если это ребенок родителя
				const displayName = isMyChild ? `${fullName}` : fullName;

				// Скрываем элементы после 5-го
				if (index >= visibleLimit) {
					classes.push('hidden-by-limit');
				}

				// Если это ребенок родителя, добавляем класс active (для подсветки)
				if (isMyChild) {
					classes.push('active');
				}

				return `<li class="${classes.join(' ')}">${displayName}</li>`;
			}).join('');

			const hiddenCount = total - visibleLimit;
			const lastItemHTML = hiddenCount > 0
				? `<li class="view last-item">Ещё ${hiddenCount}...</li>`
				: '';

			resultHTML = `
				<div class="list-bus-block">
					${status === 'pay' ? Atoms.labelTransfer(status) : ''}
					<button type="submit" class="gray-btn toogle-list-bus">Список на трансфер</button>
				</div>
				<div class="container-list-bus">
					<div class="title-list-bus">${dateTime} · ${getChildrenText(total)}</div>
					<div class="subtitle-list-bus">Кто едет этим автобусом</div>
					<ul class="list-bus">
							${liHTML}
							${lastItemHTML}
					</ul>
				</div>
			`;
		} else if (status === 'load-pay') {
			resultHTML = `<div class="load-pay">
					<div class="subtitle-transfer">до ${deadline}</div>
					<a href="${payUrl}" class="green-btn">Оплатить ${transfer_price} ₽</a>
					<p>Оплачивая, вы соглашаетесь с условиями <a href="${link_to_oferta}" target="_blank">договора-оферты</a></p>
				</div>`;
		} else if (status === 'error') {
			resultHTML = `<div class="load-pay">
					<p class="error-class">${Atoms.iconError()} Ссылку на оплату не удалось сформировать. Обратитесь в офис по телефону: <a href="tel:+78127010919">+7 812 701 09 19</a></p>
				</div>`;
		} else {
			resultHTML = ``;
		}

		const error_label = status === 'pay' || status === 'no-pay' || status === 'no' ? '' : 'error-label';
		// no-pay pay  no

		return `
			<div class="item-transfer ${status}-transfer ${dont_create_link} ${error_label}" data-direction="${direction}">
				<div class="title-block">
					<div class="title-transfer">${title}</div>
					<div class="description-transfer">${description}</div>
				</div>
				${resultHTML}
			</div>
		`;
	},

	infoItem: (title, status, className) => {
		return `<li>
						<span class="title-${className}-info">${title}</span>
						<span class="result-${className}-info">${status}</span>
					</li>`;
	},

};

// ==========================================
// ОРГАНИЗМЫ (Крупные блоки ЛК)
// ==========================================
const Organisms = {

	// 1. Шапка с информацией о смене
	headerBlock: ({ title, description, status_pay, status_sertif, status_document, status_label, text_label }) => {

		return `
			<div class="first-item-block">

				<div class="right-block-camp">

					${Atoms.statusBlock(status_label, text_label)}

					<div class="container-menu chat-block-menu">
						<button type="button" class="chat-bot-btn toggle-menu">
							Чат-бот выезда
							<svg width="8" height="5" viewBox="0 0 8 5" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M0 0.75L3.25 4L6.5 0.75" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
							</svg>
						</button>
						<ul class="menu-block">
							<li>
								<a href="https://t.me/artlichnost2026_bot" target="_blank">
									<svg width="13" height="11" viewBox="0 0 13 11" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M0.893679 4.73539C4.3833 3.18309 6.7103 2.15969 7.8746 1.66519C11.199 0.253387 11.8897 0.00818707 12.34 8.70738e-05C12.439 -0.00170293 12.6604 0.0233874 12.8038 0.142187C12.9249 0.242487 12.9583 0.378087 12.9742 0.473187C12.9901 0.568287 13.01 0.784987 12.9942 0.954287C12.8141 2.88699 12.0346 7.57689 11.638 9.74149C11.4702 10.6574 11.1398 10.9645 10.8199 10.9945C10.1248 11.0599 9.5969 10.5255 8.9236 10.0749C7.8701 9.36969 7.2749 8.93079 6.2522 8.24269C5.0703 7.44749 5.8365 7.01039 6.51 6.29609C6.6863 6.10919 9.7492 3.26469 9.8084 3.00669C9.8159 2.97439 9.8227 2.85409 9.7527 2.79059C9.6828 2.72709 9.5794 2.74879 9.5049 2.76609C9.3992 2.79059 7.7162 3.92639 4.4557 6.17359C3.9779 6.50849 3.5452 6.67169 3.1575 6.66319C2.7301 6.65379 1.90793 6.41639 1.29673 6.21359C0.547079 5.96479 -0.0487308 5.83319 0.00314917 5.41069C0.0301692 5.19059 0.327019 4.96549 0.893679 4.73539Z" fill-rule="evenodd" clip-rule="evenodd" fill="#535353" />
									</svg>
									<span>Telegram</span>
								</a>
							</li>
							<li>
								<a href="https://max.ru/id7801512645_bot" target="_blank">
									<svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M5.7918 0.00846624C2.2172 0.195886 -0.142401 3.009 0.00667872 6.5563C0.0717987 8.109 0.693829 9.445 0.841199 10.9186C0.878899 11.3004 0.769229 11.7715 1.2079 11.9383C1.7477 12.1429 2.5754 11.799 3.0278 11.4844C3.182 11.3795 3.3294 11.2574 3.4425 11.1061C3.9103 11.4173 4.3541 11.7182 4.911 11.8523C7.3632 12.4421 10.0501 11.0923 11.2445 8.924C13.4893 4.8506 10.4545 -0.235704 5.7918 0.00846624ZM4.4038 8.5096C4.2102 8.661 4.0234 8.8673 3.8092 8.9859C3.499 9.1527 3.403 8.9791 3.2865 8.7039C2.9198 7.8287 2.8753 6.3379 3.0895 5.4214C3.3773 4.1748 4.3387 3.0778 5.6599 2.9608C6.9965 2.8422 8.2371 3.5231 8.7975 4.7525C10.0381 7.4883 6.8628 10.1896 4.4038 8.5114V8.5096Z" fill="#535353" />
									</svg>
									<span>Max</span>
								</a>
							</li>
						</ul>
					</div>
				</div>

				<div class="top-block-camp">
					<div class="title-camp">${title}</div>
					<div class="description-camp">${description}</div>
				</div>
			</div>

			<ul class="more-info-list">
				<li>
					<span class="title-more-info">Оплата</span>
					<span class="result-more-info">${status_pay}</span>
				</li>
				<li>
					<span class="title-more-info">Сертификат</span>
					<span class="result-more-info">${status_sertif}</span>
				</li>
				<li>
					<span class="title-more-info">Документы</span>
					<span class="result-more-info">${status_document}</span>
				</li>
			</ul>
		`;
	},

	// 2. Блок Оплата ГОТОВ
	paymentBlock: ({ final_prace, firstStep, secondStep, thirdStep }) => {

		return `
				<div class="click-toggle-block item-title-block">
					${!final_prace ? Atoms.statusBlock('error', 'Незавершённое действие') : Atoms.statusBlock('ok', 'Оплачено полностью')}
					<div class="item-title-camp">
						${Atoms.iconAccordion()}
						Оплата
					</div>
					${!firstStep.statusLabel ? `<div class="description-camp">Чтобы открыть документы, трансфер и пожелания, внесите предоплату.</div>` : ''}
				</div>
				<div class="container-toggle-block payment-step-list">

					${Molecules.paymentStep(firstStep)}

					${Molecules.paymentStep(secondStep)}

					${(secondStep.sertif === 'end') ? Molecules.paymentStep(thirdStep) : ''}

				</div>
		`;
	},

	// 3. Блок Документы
	documentsBlock: ({ lock, firstData, secondData, thirdData, fourthData }) => {

		const locked_block = !lock ? 'locked-block' : '';

		return `<div class="click-toggle-block item-title-block ${locked_block}">
						${Atoms.statusBlock('error', 'Незавершённое действие')}
						<div class="item-title-camp">
							${Atoms.iconAccordion(!lock)}
							Документы
						</div>
						<div class="description-camp first-description-camp">доступно после предоплаты</div>
						<!-- <div class="description-camp second-description-camp">${Atoms.statusBlock('error', 'Незавершённое действие')}</div> -->
					</div>
					<div class="container-toggle-block container-document">
						${Molecules.firstItemDoc(firstData)}
						${Molecules.secondItemDoc(secondData)}
						${Molecules.thirdItemDoc(thirdData)}
						${Molecules.fourthItemDoc(fourthData)}
					</div>`;
	},

	// 4. Блок Трансфер
	transferBlock: ({ lock, link_to_oferta, from_camp, to_camp }) => {

		const all_pay = (from_camp.status === 'pay' && to_camp.status === 'pay')
			|| (from_camp.status == 'no' && to_camp.status === 'pay')
			|| (from_camp.status == 'pay' && to_camp.status === 'no')
			|| (from_camp.status == 'no' && to_camp.status === 'no')
			? 'all-pay-transfer' : '';

		const locked_block = !lock ? 'locked-block' : '';

		return `
				<div class="click-toggle-block item-title-block ${locked_block}">
					${all_pay ? `${Atoms.statusBlock('ok', 'Выполнено')}` : `${Atoms.statusBlock('error', 'Незавершённое действие')}`}
					<div class="item-title-camp">
						${Atoms.iconAccordion(!lock)}
						Трансфер
					</div>
					<div class="description-camp first-description-camp">доступно после предоплаты</div>
					<div class="description-camp second-description-camp">${all_pay ? `${Atoms.statusBlock('ok', 'Выполнено')}` : `${Atoms.statusBlock('error', 'Незавершённое действие')}`}</div>
					<div class="description-camp third-description-camp">Каждое направление бронируется и оплачивается отдельно.</div>
					<div class="description-camp fourth-description-camp">
					Ознакомиться с условиями <a href="${link_to_oferta}" target="_blank">договора-оферты</a>
					<p><b>Внимание!</b> Данный договор-оферта после акцепта (совершения оплаты) считается заключённым и не требует подписания.</p>
					</div>

				</div>
				<div class="container-toggle-block container-items-transfer ${all_pay}">

					${Molecules.transferCityBlock(to_camp)}

					${Molecules.transferCityBlock(from_camp)}

				</div>
		`;
	},

	// 5. Блок с пожеланиями по расселению
	wishesBlock: ({ lock, status, text, deadline, list_children }) => {

		const locked_block = !lock ? 'locked-block' : '';
		const visibleLimit = 5;
		const total = list_children.length;

		const hiddenCount = total - visibleLimit;

		const myIds = typeof children_ids !== 'undefined' ? children_ids.map(String) : [];

		const sortedChildren = [...list_children].sort((a, b) => {
			const aIsMine = myIds.includes(String(a.ID));
			const bIsMine = myIds.includes(String(b.ID));

			// 1. Сначала свои дети, потом остальные
			if (aIsMine !== bIsMine) {
				return aIsMine ? -1 : 1;
			}

			// 2. Своих детей оставляем в исходном порядке (или можно убрать этот if, чтобы сортировать и их)
			if (aIsMine && bIsMine) {
				return 0;
			}

			// 3. Остальных детей сортируем по алфавиту (по имени, а при совпадении имен — по фамилии)
			const nameA = `${a.NAME || ''} ${a.LAST_NAME || ''}`.trim();
			const nameB = `${b.NAME || ''} ${b.LAST_NAME || ''}`.trim();
			return nameA.localeCompare(nameB, 'ru', { sensitivity: 'base' });
		});

		const liHTML = sortedChildren.map((child, index) => {
			const classes = [];
			const firstName = (child.NAME || '').trim();
			const lastName = (child.LAST_NAME || '').trim();
			const isMyChild = myIds.includes(String(child.ID));

			let fullName = firstName;
			if (lastName) {
				fullName = isMyChild
					? `${firstName} ${lastName}`
					: `${firstName} ${lastName.charAt(0).toUpperCase()}.`;
			}

			if (index >= visibleLimit) {
				classes.push('hidden-by-limit');
			} else {
				classes.push('view');
			}

			if (isMyChild) {
				classes.push('active');
			}

			return `<li class="${classes.join(' ')}">${fullName}</li>`;
		}).join('');


		const lastItemHTML = hiddenCount > 0
			? `<li class="view last-item">Ещё ${hiddenCount}...</li>`
			: '';

		const itemHTML = status ? `<div class="container-wishes">
					<div class="left-block">
						<h2>Ваше пожелание</h2>
						<p>${text}</p>
					</div>
					<div class="status-block-wishes">
						<svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M7.0493 0.5L2.82394 4.72958L0.5 1.97887" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
						</svg>
						Отправлено
					</div>
					<div class="list-bus-block">
						<button type="submit" class="gray-btn toogle-list-wish">Кто ещё едет</button>
					</div>
					<div class="container-list-bus-block">
						<div class="container-list-bus">
							<div class="subtitle-list-bus">Кто ещё едет</div>
							<ul class="list-bus">
									${liHTML}
									${lastItemHTML}
							</ul>
						</div>
					</div>
					<p class="info-text">Пожелание принято. Для внесения изменений свяжитесь, пожалуйста, с офисом: <a href="+78127010919">+7 812 701 09 19</a></p>
				</div>`
			: `<div class="wishes-btn-block">
					<div class="subtitle-wishes">до ${deadline}</div>
					<button type="submit" class="green-btn open-wishes">Оставить пожелание</button>
					<div class="list-bus-block">
						<button type="submit" class="gray-btn toogle-list-wish">Кто ещё едет</button>
					</div>
				</div>
				<div class="container-list-bus-block">
					<div class="container-list-bus">
						<div class="subtitle-list-bus">Кто ещё едет</div>
						<ul class="list-bus">
								${liHTML}
								${lastItemHTML}
						</ul>
					</div>
				</div>`;

		const load_wishes = status ? `load-wishes` : ``;

		return `
			<div class="container-block-wishes ${load_wishes}">
				<div class="click-toggle-block item-title-block ${locked_block}">
					<div class="item-title-camp">
						${Atoms.iconAccordion(!lock)}
						Пожелания по расселению
					</div>
					<div class="description-camp first-description-camp">доступно после предоплаты</div>
					<div class="description-camp second-description-camp">${status ? `<div class="status-block-wishes">
						<svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M7.0493 0.5L2.82394 4.72958L0.5 1.97887" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
						</svg>
						Отправлено
					</div>` : `Не заполнено`}</div>
					<div class="description-camp third-description-camp">С кем ребёнок хотел бы жить в одной комнате, особенности, которые важно учесть при расселении.</div>
				</div>
				${itemHTML}
			</div>
		`;
	}

};