// Обработка ответов от сервера
window.addEventListener('load', function () {

	const svgOk = `<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
		<path d="M8.6 14.6L15.65 7.55L14.25 6.15L8.6 11.8L5.75 8.95L4.35 10.35L8.6 14.6ZM10 20C8.61667 20 7.31667 19.7375 6.1 19.2125C4.88333 18.6875 3.825 17.975 2.925 17.075C2.025 16.175 1.3125 15.1167 0.7875 13.9C0.2625 12.6833 0 11.3833 0 10C0 8.61667 0.2625 7.31667 0.7875 6.1C1.3125 4.88333 2.025 3.825 2.925 2.925C3.825 2.025 4.88333 1.3125 6.1 0.7875C7.31667 0.2625 8.61667 0 10 0C11.3833 0 12.6833 0.2625 13.9 0.7875C15.1167 1.3125 16.175 2.025 17.075 2.925C17.975 3.825 18.6875 4.88333 19.2125 6.1C19.7375 7.31667 20 8.61667 20 10C20 11.3833 19.7375 12.6833 19.2125 13.9C18.6875 15.1167 17.975 16.175 17.075 17.075C16.175 17.975 15.1167 18.6875 13.9 19.2125C12.6833 19.7375 11.3833 20 10 20Z" fill="#62C546"/>
	</svg>`;
	const svgError = `<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
		<path d="M6.4 15L10 11.4L13.6 15L15 13.6L11.4 10L15 6.4L13.6 5L10 8.6L6.4 5L5 6.4L8.6 10L5 13.6L6.4 15ZM10 20C8.61667 20 7.31667 19.7375 6.1 19.2125C4.88333 18.6875 3.825 17.975 2.925 17.075C2.025 16.175 1.3125 15.1167 0.7875 13.9C0.2625 12.6833 0 11.3833 0 10C0 8.61667 0.2625 7.31667 0.7875 6.1C1.3125 4.88333 2.025 3.825 2.925 2.925C3.825 2.025 4.88333 1.3125 6.1 0.7875C7.31667 0.2625 8.61667 0 10 0C11.3833 0 12.6833 0.2625 13.9 0.7875C15.1167 1.3125 16.175 2.025 17.075 2.925C17.975 3.825 18.6875 4.88333 19.2125 6.1C19.7375 7.31667 20 8.61667 20 10C20 11.3833 19.7375 12.6833 19.2125 13.9C18.6875 15.1167 17.975 16.175 17.075 17.075C16.175 17.975 15.1167 18.6875 13.9 19.2125C12.6833 19.7375 11.3833 20 10 20Z" fill="#FD5E3E"/>
	</svg>`;
	const iconEye = `<svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
		<g opacity="0.7">
		<path d="M0.875 7.00008C2.21667 4.37508 4.43333 2.91675 7 2.91675C9.56667 2.91675 11.7833 4.37508 13.125 7.00008C11.7833 9.62508 9.56667 11.0834 7 11.0834C4.43333 11.0834 2.21667 9.62508 0.875 7.00008Z" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353"/>
		<path d="M8.86663 6.99997C8.86663 8.0309 8.0309 8.86663 6.99997 8.86663C5.96904 8.86663 5.1333 8.0309 5.1333 6.99997C5.1333 5.96904 5.96904 5.1333 6.99997 5.1333C8.0309 5.1333 8.86663 5.96904 8.86663 6.99997Z" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353"/>
		</g>
		</svg>`;
	const iconEyeCloce = `<svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
		<g opacity="0.7">
		<path d="M0.875 7.00008C2.21667 4.37508 4.43333 2.91675 7 2.91675C9.56667 2.91675 11.7833 4.37508 13.125 7.00008C11.7833 9.62508 9.56667 11.0834 7 11.0834C4.43333 11.0834 2.21667 9.62508 0.875 7.00008Z" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353"/>
		<path d="M8.86663 6.99997C8.86663 8.0309 8.0309 8.86663 6.99997 8.86663C5.96904 8.86663 5.1333 8.0309 5.1333 6.99997C5.1333 5.96904 5.96904 5.1333 6.99997 5.1333C8.0309 5.1333 8.86663 5.96904 8.86663 6.99997Z" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353"/>
		<path d="M2.04163 2.04175L11.9583 11.9584" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353"/>
		</g>
		</svg>`;
	const checkmarkSVG = `<svg width="14" height="11" viewBox="0 0 14 11" fill="none" xmlns="http://www.w3.org/2000/svg">
		<path d="M4.75 10.0208L0 5.27083L1.1875 4.08333L4.75 7.64583L12.3958 0L13.5833 1.1875L4.75 10.0208Z" fill="#2D66E4"/>
	</svg>`;

	const AUTH_TEXT_MODAL = 'Личный кабинет родителя';

	const REST_API = customVars.rest_api;
	const LOGIN_FORM = document.getElementById('custom-login-form');
	const REGISTER_FORM = document.getElementById('custom-register-form');
	const RESET_FORM = document.getElementById('password-reset-request');
	const RESET_PASSWORD_FORM = document.getElementById('password-reset-form');
	const SHOW_HIDE_PASSWORD = document.querySelectorAll('.show-hide-password');

	const passwordRequest = LOGIN_FORM?.querySelector('.reset-password-request');
	const passwordLogin = REGISTER_FORM?.querySelector('.reset-password-login');
	const passwordLoginReset = RESET_FORM?.querySelector('.reset-password-login');

	// const closeMessageModal = document.querySelector('.close-message-modal');
	// const modalUser = document.querySelector('.modal-user');
	const firstModal = document.querySelector('.first-modal');
	const tabs = firstModal?.querySelectorAll('.tabs-list li');

	SHOW_HIDE_PASSWORD?.forEach(btn => {
		btn.addEventListener('click', (e) => {
			const _this = e.currentTarget;
			_this.classList.toggle('active');
			const input = _this.previousElementSibling;

			if (_this.classList.contains('active')) {
				input.type = 'text';
				_this.innerHTML = iconEyeCloce;
			} else {
				input.type = 'password';
				_this.innerHTML = iconEye;
			}

		})
	});

	// Инициализация - показываем только активную форму
	REGISTER_FORM && (REGISTER_FORM.style.display = 'none');
	RESET_FORM && (RESET_FORM.style.display = 'none');

	LOGIN_FORM?.addEventListener('submit', async function (e) {
		e.preventDefault();

		const _this = e.target;
		const submitBtnLogin = _this.querySelector('button[type="submit"]');

		submitBtnLogin.disabled = false;


		// Валидация
		const username = _this.username.value.trim();
		const password = _this.password.value.trim();

		if (!username || !password) {
			console.log('Пожалуйста, заполните все поля', 'error');
			return;
		}

		// Подготовка данных
		const data = {
			username: username,
			password: password,
			security: _this.security.value,
			redirect_to: _this.redirect_to.value,
		};

		console.log(data);

		if (!submitBtnLogin.classList.contains('loading')) {
			try {
				submitBtnLogin.classList.add('loading');
				submitBtnLogin.disabled = true;
				submitBtnLogin.textContent = 'Вход...';

				const response = await fetch(REST_API + `custom-login`, {
					method: 'POST',
					headers: {
						'Content-Type': 'application/json',
						'X-WP-Nonce': customVars.rest_nonce
					},
					body: JSON.stringify(data)
				});

				if (!response.ok) throw new Error(`HTTP error ${response.status}`);

				const result = await response.json();

				console.log(result);

				if (result.success) {
					// window.location.href = result.redirect;
					location.reload();
				} else {
					showLoginMessage(result.message, submitBtnLogin);
				}
			} catch (error) {
				console.error('Network error:', error);
			} finally {
				submitBtnLogin.classList.remove('loading');
				submitBtnLogin.disabled = false;
				submitBtnLogin.textContent = 'Войти';
			}
		}
	});

	REGISTER_FORM?.addEventListener('submit', async function (e) {
		e.preventDefault();

		console.log('click');

		const _this = e.target;
		const submitBtn = _this.querySelector('button[type="submit"]');

		// Получаем значения полей
		const formData = {
			email: _this.email.value.trim(),
			password: _this.password.value.trim(),
			password_repeat: _this.password_repeat.value.trim(),
			security: _this.security.value,
		};

		// Валидация
		if (!formData.email || !formData.password || !formData.password_repeat) {
			console.log('Пожалуйста, заполните все обязательные поля', 'error');
			showLoginMessage('Пожалуйста, заполните все обязательные поля', submitBtn);
			return;
		}

		if (formData.password !== formData.password_repeat) {
			console.log('Пароли не совпадают', 'error');
			showLoginMessage('Пароли не совпадают', submitBtn);
			return;
		}

		// if (formData.password.length < 8) {
		// 	console.log('Пароль должен содержать минимум 8 символов', 'error');
		// 	showLoginMessage('Пароль должен содержать минимум 8 символов', submitBtn);
		// 	return;
		// }

		// Подготовка данных для отправки
		const data = new FormData();
		for (const key in formData) {
			data.append(key, formData[key]);
		}

		if (!submitBtn.classList.contains('loading')) {
			try {
				submitBtn.classList.add('loading');
				submitBtn.disabled = true;
				submitBtn.textContent = 'Регистрация...';

				const response = await fetch(REST_API + 'custom-register', {
					method: 'POST',
					headers: { 'X-WP-Nonce': customVars.rest_nonce },
					body: data
				});

				const result = await response.json();

				if (result.success) {
					showLoginMessage(result.message, submitBtn, 'success');
					_this.reset();
					setTimeout(() => {
						// window.location.href = result.redirect;
						location.reload();
					}, 1500);
				} else {
					showLoginMessage(result.message, submitBtn);
				}
			} catch (error) {
				console.log('Ошибка соединения с сервером', 'error');
				console.error('Registration error:', error);
			} finally {
				submitBtn.classList.remove('loading');
				submitBtn.disabled = false;
				submitBtn.textContent = 'Зарегистрироваться';
			}
		}
	});

	RESET_FORM?.addEventListener('submit', async function (e) {
		e.preventDefault();

		const _this = e.target;
		const submitBtnReset = _this.querySelector('button[type="submit"]');
		const email = _this.email.value.trim();

		if (!email) {
			console.log('Введите email', 'error');
			return;
		}

		if (!submitBtnReset.classList.contains('loading')) {
			try {
				submitBtnReset.classList.add('loading');
				submitBtnReset.disabled = true;
				submitBtnReset.textContent = 'Отправка...';

				const response = await fetch(REST_API + 'password-reset/request', {
					method: 'POST',
					headers: {
						'Content-Type': 'application/json',
						'X-WP-Nonce': customVars.rest_nonce
					},
					body: JSON.stringify({
						email,
						security: _this.security.value,
					})
				});

				const data = await response.json();
				const { message, status } = data;

				showLoginMessage(message, submitBtnReset, status);

				_this.reset();
			} catch (error) {
				console.log('Ошибка соединения', 'error');
			} finally {
				submitBtnReset.classList.remove('loading');
				submitBtnReset.disabled = false;
				submitBtnReset.textContent = 'Отправить ссылку';
			}
		}
	});

	RESET_PASSWORD_FORM?.addEventListener('submit', async function (e) {
		e.preventDefault();

		const _this = e.target;
		const submitBtnConfirm = _this.querySelector('button[type="submit"]');
		const formData = {
			new_password: this.new_password.value.trim(),
			repeat_password: this.repeat_password.value.trim(),
			reset_key: this.reset_key.value,
			user_id: this.user_id.value,
			security: this.security.value,
			// secure_comment: this.secure_comment.value.trim()
		};

		if (!formData.new_password || !formData.repeat_password) {
			console.log('Заполните все поля', 'error');
			return;
		}

		if (formData.new_password !== formData.repeat_password) {
			console.log('Пароли не совпадают', 'error');
			return;
		}
		if (!submitBtnConfirm.classList.contains('loading')) {
			try {
				submitBtnConfirm.classList.add('loading');
				submitBtnConfirm.disabled = true;
				submitBtnConfirm.textContent = 'Сохранение...';

				const response = await fetch(REST_API + 'password-reset/confirm', {
					method: 'POST',
					headers: {
						'Content-Type': 'application/json',
						'X-WP-Nonce': customVars.rest_nonce
					},
					body: JSON.stringify(formData)
				});

				const data = await response.json();
				const { message, status } = data;
				console.log(message, status);

				if (status === 'success') {
					setTimeout(() => {
						window.location.href = customVars.site_url;
					}, 1000);
				}
			} catch (error) {
				console.error(error);
				console.log('Ошибка соединения', 'error');
			} finally {
				submitBtnConfirm.classList.remove('loading');
				submitBtnConfirm.disabled = false;
				submitBtnConfirm.textContent = 'Сохранить пароль';
			}
		}
	});

	// Обработчик кликов по табам
	tabs?.forEach(tab => {
		tab.addEventListener('click', function () {
			// Удаляем active у всех табов
			tabs.forEach(t => t.classList.remove('active'));
			this.classList.add('active');

			const modalContent = this.closest('.modal-content');
			const modalTitle = modalContent.querySelector('.title-modal');
			modalContent.classList.remove('reset');
			modalTitle.textContent = AUTH_TEXT_MODAL;

			if (this.textContent === 'Вход') {
				LOGIN_FORM && (LOGIN_FORM.style.display = 'flex');
				REGISTER_FORM && (REGISTER_FORM.style.display = 'none');
				RESET_FORM && (RESET_FORM.style.display = 'none');
			} else if (this.textContent === 'Регистрация') {
				LOGIN_FORM && (LOGIN_FORM.style.display = 'none');
				REGISTER_FORM && (REGISTER_FORM.style.display = 'flex');
				RESET_FORM && (RESET_FORM.style.display = 'none');
			}
		});
	});

	passwordRequest?.addEventListener('click', function () {

		const modalContent = this.closest('.modal-content');
		const modalTitle = modalContent.querySelector('.title-modal');
		modalContent.classList.add('reset');
		modalTitle.textContent = 'Восстановление пароля';

		tabs?.forEach(t => t.classList.remove('active'));

		tabs?.forEach(tab => {
			tab.style.display = 'none';
		});

		LOGIN_FORM && (LOGIN_FORM.style.display = 'none');
		REGISTER_FORM && (REGISTER_FORM.style.display = 'none');
		RESET_FORM && (RESET_FORM.style.display = 'flex');
	});

	passwordLogin?.addEventListener('click', function () {

		tabs?.forEach(t => t.classList.remove('active'));
		const modalContent = this.closest('.modal-content');
		const modalTitle = modalContent.querySelector('.title-modal');
		modalContent.classList.remove('reset');
		modalTitle.textContent = AUTH_TEXT_MODAL;

		tabs?.forEach(tab => {
			if (tab.textContent === 'Вход') {
				tab.style.display = 'flex';
				tab.classList.add('active');
			} else if (tab.textContent === 'Регистрация') {
				tab.style.display = 'flex';
			} else {
				tab.style.display = 'none';
			}
		});

		LOGIN_FORM && (LOGIN_FORM.style.display = 'flex');
		REGISTER_FORM && (REGISTER_FORM.style.display = 'none');
		RESET_FORM && (RESET_FORM.style.display = 'none');
	});

	passwordLoginReset?.addEventListener('click', function () {

		tabs?.forEach(t => t.classList.remove('active'));

		const modalContent = this.closest('.modal-content');
		const modalTitle = modalContent.querySelector('.title-modal');
		modalContent.classList.remove('reset');
		modalTitle.textContent = AUTH_TEXT_MODAL;

		tabs?.forEach(tab => {
			if (tab.textContent === 'Вход') {
				tab.style.display = 'flex';
				tab.classList.add('active');
			} else if (tab.textContent === 'Регистрация') {
				tab.style.display = 'flex';
			} else {
				tab.style.display = 'none';
			}
		});

		LOGIN_FORM && (LOGIN_FORM.style.display = 'flex');
		REGISTER_FORM && (REGISTER_FORM.style.display = 'none');
		RESET_FORM && (RESET_FORM.style.display = 'none');
	});

	// Обработка регистрации
	window.handleRegistrationResponse = function (response) {
		if (response.success === false && response.message === 'email_not_confirmed') {
			showEmailConfirmModal(response.user_id);
		}
	};

	// Обработка авторизации
	const loginForm = document.querySelector('form[action*="wp-login.php"]');
	if (loginForm) {
		loginForm.addEventListener('submit', function (e) {
			const formData = new FormData(this);
		});
	}

	// Показ модалки
	window.showEmailConfirmModal = function (userId) {
		const modal = document.querySelector('.modal-email-confirm');
		const resendBtn = modal.querySelector('.resend-confirmation-btn');

		resendBtn.setAttribute('data-user-id', userId);
		modal.classList.add('active');

		// Обработчики закрытия
		modal.querySelector('.close-modal')?.addEventListener('click', closeModal);
		modal.addEventListener('click', function (e) {
			if (e.target === modal) closeModal();
		});

		// Обработчик повторной отправки
		resendBtn.onclick = function () {
			sendConfirmationRequest(userId);
		};
	};

	function closeModal() {
		document.querySelector('.modal-email-confirm').classList.remove('active');
	}

	async function sendConfirmationRequest(user_id) {
		const button = document.querySelector('.resend-confirmation-btn');
		const statusDiv = document.querySelector('.resend-status');

		if (button.classList.contains('loading')) return;

		try {
			button.classList.add('loading');
			button.textContent = 'Отправка...';

			const response = await fetch(REST_API + 'resend-confirmation/', {
				method: 'POST',
				headers: {
					'Content-Type': 'application/json'
				},
				body: JSON.stringify({ user_id, security: button.dataset.security })
			});

			const data = await response.json();

			statusDiv.style.display = 'flex';
			statusDiv.textContent = data.message;
			statusDiv.className = 'resend-status ' + (data.success ? 'success' : 'error');

			if (data.success) {
				setTimeout(closeModal, 5000);
			}

		} catch (error) {
			statusDiv.style.display = 'flex';
			statusDiv.className = 'resend-status error';
			statusDiv.textContent = 'Ошибка отправки';
		} finally {
			button.classList.remove('loading');
			button.textContent = 'Отправить ссылку ещё раз';
		}
	}

	function showLoginMessage(message, beforeEl = submitBtnLogin, type = 'error') {
		// Удаляем предыдущее сообщение, если оно уже есть
		const existing = beforeEl.parentNode.querySelector('.login-message');
		if (existing) {
			existing.remove();
		}

		const span = document.createElement('span');
		span.className = `login-message ${type}`;
		span.innerHTML = message;

		beforeEl.parentNode.insertBefore(span, beforeEl);
	}

});