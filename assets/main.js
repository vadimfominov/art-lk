window.addEventListener('load', function () {

	const REST_API = customVars.rest_api;
	const ROOT = document.getElementById('root');
	const UPDATE_USER_PASSWORD = document.getElementById('update-user-password');
	const RESET_PASSWORD_MODAL = document.querySelector('.reset-password-modal');
	const MODAL = document.querySelectorAll('.modal');
	const CONTAINER_LK = document.querySelector('.container-lk');
	const TRANSFER_MODAL = document.querySelector('.transfer-modal');
	const submitBtn = document.getElementById('transfer-submit-btn');

	const open_reset_password = document.querySelector('.open-reset-password');
	const close_modal = document.querySelectorAll('.close-modal, .cancel-btn');
	const dropdowns = document.querySelectorAll('.custom-dropdown');
	const documentItemList = document.querySelector('.document-item-list');
	const dropdownsTab = document.querySelectorAll('.custom-dropdown-tab');
	const childDropdown = dropdownsTab[0]; // Первый список (Дети)
	const programDropdown = dropdownsTab[1]; // Второй список (Программы)

	const childOptions = childDropdown?.querySelectorAll('.dropdown-option');
	const programOptions = programDropdown?.querySelectorAll('.dropdown-option');
	const load_program = document.querySelectorAll('.load-program');
	const wishes_submit_btn = document.getElementById('wishes-submit-btn');
	const menu_link_home = document.querySelector('.menu-link-home');

	const duble_open_camp = document.querySelectorAll('.duble-open-camp');
	const open_error_all = document.querySelectorAll('.open-error-all');
	const open_camp = document.querySelectorAll('.open-camp');

	const MODAL_SELECTOR = '.answer-modal';
	const BODY_CLASS = 'modal-open';


	if (typeof window.PRESELECTED_DATA !== 'undefined' && window.PRESELECTED_DATA) {
		const { child_id, program_id, dashboard_id } = window.PRESELECTED_DATA;

		// Вызываем ваши функции
		if (typeof filterChildById === 'function') {
			filterChildById(child_id);
		}

		if (typeof filterProgramsByChild === 'function') {
			filterProgramsByChild(child_id, program_id, dashboard_id);
		}

		// Скролл вверх
		window.scrollTo({ top: 0, behavior: 'smooth' });
	}

	function showLoginMessage(message, beforeEl, type = 'error') {
		// Удаляем предыдущее сообщение, если оно уже есть
		const existing = beforeEl.parentNode.querySelector('.login-message');
		if (existing) {
			existing.remove();
		}

		const span = document.createElement('span');
		span.className = `login-message ${type}`;
		span.textContent = message;

		beforeEl.parentNode.insertBefore(span, beforeEl);
	}

	document.addEventListener('click', function (e) {
		// Ищем ближайшую кнопку .toggle-menu
		const alertOpen = e.target.closest('.alert-open');
		// Если клик был не по кнопке, выходим

		if (!alertOpen) return;
		e.stopPropagation();

		alert('В разработке, будет доступно позже');

	});

	document.addEventListener('click', function (e) {
		// Ищем ближайшую кнопку .toggle-menu
		const openTransfer = e.target.closest('.open-transfer');
		// Если клик был не по кнопке, выходим

		if (!openTransfer) return;
		e.stopPropagation();

		const answerModal = openTransfer.closest('.answer-modal');
		answerModal.classList.remove('active');
		answerModal.classList.remove('is-open');

		const transfer_list = ROOT?.querySelector('.transfer-item-list');

		transfer_list.classList.add('active');

	});

	document.addEventListener('click', (e) => {
		const statusBlock = e.target.closest('.status-block');
		if (!statusBlock) return;

		const itemList = statusBlock.closest('.item-list');
		if (!itemList) return;

		// Останавливаем всплытие, чтобы не сработал общий аккордеон по .click-toggle-block и не закрыл блок обратно
		e.stopPropagation();

		// Если у родителя нет класса active — открываем его
		if (!itemList.classList.contains('active')) {
			itemList.classList.add('active');
		}

		// Находим все .error-label внутри текущего .item-list и вешаем active-error на 3 секунды
		const errorLabels = itemList.querySelectorAll('.error-label');
		errorLabels.forEach((label) => {
			label.classList.add('active-error');

			// Сбрасываем прошлый таймер на этом элементе при повторном клике
			if (label._errorTimer) {
				clearTimeout(label._errorTimer);
			}

			label._errorTimer = setTimeout(() => {
				label.classList.remove('active-error');
				delete label._errorTimer;
			}, 1000);
		});
	});



	// 1. Обработчик для кнопки открытия/закрытия
	document.addEventListener('click', function (e) {
		// Ищем ближайшую кнопку .toggle-menu
		const toggleBtn = e.target.closest('.toggle-menu');

		// Если клик был не по кнопке, выходим
		if (!toggleBtn) return;

		e.stopPropagation(); // Чтобы клик не дошел до обработчика ниже

		// Находим контейнер текущего меню
		const currentContainer = toggleBtn.closest('.container-menu');
		if (!currentContainer) return;

		// Закрываем все ДРУГИЕ открытые меню
		document.querySelectorAll('.container-menu.active').forEach(otherContainer => {
			if (otherContainer !== currentContainer) {
				otherContainer.classList.remove('active');
			}
		});

		// Переключаем класс active у текущего
		currentContainer.classList.toggle('active');
	});

	// 2. Глобальный обработчик для закрытия при клике вне меню
	document.addEventListener('click', function (e) {
		// Ищем все открытые меню на странице
		document.querySelectorAll('.container-menu.active').forEach(container => {
			// Если клик был вне этого контейнера
			if (!container.contains(e.target)) {
				container.classList.remove('active');
			}
		});
	});


	open_reset_password?.addEventListener('click', function () {
		RESET_PASSWORD_MODAL.classList.add('active');
	});

	// 1. Закрытие по кнопке .close-modal
	close_modal?.forEach(btn => {
		btn.addEventListener('click', function (e) {
			const modal = this.closest('.modal');
			// e.stopPropagation() не обязателен, но помогает избежать конфликтов
			modal.classList.remove('active');
		});
	});

	// 2. Закрытие по клику вне .modal-content (на фон)
	MODAL.forEach(modal => {
		modal.addEventListener('click', function (e) {
			// e.target — это элемент, по которому кликнули.
			// Если кликнули именно по подложке (RESET_PASSWORD_MODAL), а не по внутреннему контенту — закрываем.
			if (e.target === modal) {
				modal.classList.remove('active');
			}
		});
	});

	UPDATE_USER_PASSWORD?.addEventListener('click', async function () {
		const _this = this;

		const modalContent = _this.closest('.modal-content');
		const inputs = modalContent.querySelectorAll('input');
		let hasError = false;
		const formData = {};

		// Находим все элементы input на странице
		inputs.forEach(input => {
			const formGroup = input.closest('.form-group');
			// Проверяем, виден ли formGroup
			const isVisible = window.getComputedStyle(formGroup).display !== 'none';
			if (!isVisible) return;

			const name = input.name || input.id;

			if (!input.value.trim() && input.type !== 'file') {
				formGroup.classList.add('error');
				hasError = true;
			} else {
				formGroup.classList.remove('error');
				formData[name] = input.value.trim();
			}
		});

		if (formData.new_password === formData.old_password) {
			showLoginMessage('Новый пароль должен отличаться от старого', _this);
			return;
		}

		if (!hasError) {
			if (!_this.classList.contains('loading')) {
				try {
					_this.classList.add('loading');

					const response = await fetch(REST_API + `update-user-password/`, {
						method: 'POST',
						headers: {
							'Content-Type': 'application/json',
							'X-WP-Nonce': customVars.rest_nonce,
							'X-Requested-With': 'XMLHttpRequest' // Защита от CSRF
						},
						body: JSON.stringify({ data: formData }),
					});

					if (!response.ok) {
						const errorData = await response.json();
						throw new Error(errorData.message || `Ошибка: ${response.status}`);
					}

					const { message, success } = await response.json();

					if (success) {
						modalContent.reset();
						showLoginMessage(message, _this, 'success');
					} else {
						showLoginMessage(message, _this);
					}

				} catch (error) {
					console.error(error);
				} finally {
					_this.classList.remove('loading')
				}
			}

		} else {
			showLoginMessage('Заполните все поля со звёздочкой *', _this);
		}

	});

	// JS ДЛЯ ВТОРОЙ СТРАНИЦЫ
	dropdowns?.forEach(dropdown => {
		const selected = dropdown.querySelector('.dropdown-selected');
		const options = dropdown.querySelector('.dropdown-options');
		const hiddenInput = dropdown.querySelector('input[type="hidden"]');

		// Открытие/закрытие списка
		selected.addEventListener('click', function (e) {
			e.stopPropagation();
			const isActive = options.classList.contains('show');

			// Закрываем все другие дропдауны
			document.querySelectorAll('.dropdown-options.show').forEach(opt => {
				opt.classList.remove('show');
			});

			if (!isActive) {
				options.classList.add('show');
				dropdown.querySelector('.dropdown-arrow').style.transform = 'rotate(180deg)';
			}
		});

		// Выбор опции
		options.querySelectorAll('.dropdown-option').forEach(option => {
			option.addEventListener('click', function () {
				const value = this.dataset.value;
				const text = this.innerHTML;

				// Обновляем выбранное значение
				dropdown.querySelector('.selected-text').innerHTML = text;
				hiddenInput.value = value;

				// Обновляем состояние опций
				options.querySelectorAll('.dropdown-option').forEach(opt => {
					opt.classList.remove('active');
				});
				this.classList.add('active');

				// Закрываем список
				options.classList.remove('show');
				dropdown.querySelector('.dropdown-arrow').style.transform = '';

				// Валидация
				hiddenInput.dispatchEvent(new Event('change'));
			});
		});

		// Закрытие при клике вне списка
		document.addEventListener('click', function () {
			options.classList.remove('show');
			dropdown.querySelector('.dropdown-arrow').style.transform = '';
		});
	});

	// Делегирование для раскрытия документов (аккордеон внутри документов)
	document.addEventListener('click', function (e) {
		// Ищем ближайший элемент с классом .click-toggle-doc
		const toggleDocBtn = e.target.closest('.click-toggle-doc');
		const statusBlock = e.target.closest('.status-block');

		if (statusBlock) return;

		// Если кликнули именно по нему (или его содержимому)
		if (toggleDocBtn) {
			// Находим родительский .item-doc и переключаем класс
			toggleDocBtn.closest('.item-doc')?.classList.toggle('active');
		}
	});

	// Делегирование для раскрытия крупных блоков (Оплата, Документы, Трансфер)
	document.addEventListener('click', function (e) {
		// Ищем ближайший элемент с классом .click-toggle-block
		const toggleBlockBtn = e.target.closest('.click-toggle-block');

		if (!toggleBlockBtn) return;

		// Если клик пришёлся по ссылке или по .status-block (или по их содержимому) — не переключаем
		if (e.target.closest('a, .status-block')) return;

		// Находим родительский .item-list и переключаем класс
		toggleBlockBtn.closest('.item-list')?.classList.toggle('active');
	});



	// Находим все нужные элементы внутри контейнера .item-compensation
	if (documentItemList) {
		// 1. ДЕЛЕГИРОВАНИЕ КЛИКА: открываем диалог выбора файла при клике на кнопку
		documentItemList.addEventListener('click', function (e) {
			// Если кликнули по кнопке-лейблу внутри блока загрузки
			const labelBtn = e.target.closest('.label-trigger');
			if (labelBtn) {
				const block = labelBtn.closest('.label-btn-block');
				const fileInput = block.querySelector('.hidden-file-input');
				if (fileInput) {
					fileInput.click(); // Программно вызываем клик по скрытому инпуту
				}
			}
		});

		// 2. ДЕЛЕГИРОВАНИЕ ИЗМЕНЕНИЯ (CHANGE): когда пользователь выбрал файл
		documentItemList.addEventListener('change', async function (e) {
			// Проверяем, что изменился именно наш инпут для файла
			if (!e.target.classList.contains('hidden-file-input')) return;

			const fileInput = e.target;
			const doc_id = fileInput.getAttribute('data-doc-id');
			const child_id = fileInput.getAttribute('data-child-id');
			const file = fileInput.files[0];

			if (!file) return; // Если файл не выбран, ничего не делаем

			const block = fileInput.closest('.label-btn-block');
			const labelBtn = block.querySelector('.label-trigger');

			if (!labelBtn.classList.contains('loading')) {

				// Блокируем инпут и кнопку, показываем статус загрузки
				fileInput.disabled = true;

				labelBtn.disabled = true;
				labelBtn.textContent = 'Загружается...';
				labelBtn.classList.add('loading');

				try {

					// Формируем данные для отправки (файл + doc_id)
					const formData = new FormData();
					formData.append('file', file);
					formData.append('doc_id', doc_id);
					formData.append('child_id', child_id);

					const response = await fetch(REST_API + `loading-document/`, {
						method: 'POST',
						headers: {
							'X-WP-Nonce': customVars.rest_nonce,
							'X-Requested-With': 'XMLHttpRequest'
						},
						body: formData,
					});

					if (!response.ok) {
						const errorData = await response.json();
						throw new Error(errorData.message || `Ошибка: ${response.status}`);
					}

					const result = await response.json();
					const { success, message, error_doc } = result;

					if (success) {
						const parent = block.parentElement; // родитель label-btn-block
						const oldError = parent.querySelector('.error-span'); // ищем старую ошибку
						if (oldError) oldError.remove(); // удаляем её
						// Успех: заменяем кнопку на статус "Загружено"
						block.outerHTML = `${Atoms.labelBtnBlock('load', null, doc_id)}`;
					} else {
						// Ошибка от сервера: заменяем на кнопку с ошибкой
						block.outerHTML = `${Atoms.labelBtnBlock('', error_doc, doc_id)}`;
					}

				} catch (error) {
					console.error(error);
					// Если произошла ошибка сети или сервера, возвращаем кнопку в исходное состояние
					fileInput.disabled = false;
					fileInput.value = ''; // Очищаем инпут, чтобы можно было выбрать тот же файл снова
					console.log(`Ошибка загрузки: ${error.message}`);
				} finally {
					labelBtn.disabled = false;
					labelBtn.textContent = 'Загрузить';
					labelBtn.classList.remove('loading');
				}
			}

		});
	}

	function initLinkTimers(container = document) {

		const timers = container.querySelectorAll('.btn-timer:not([data-initialized])');

		timers.forEach((timer) => {
			timer.setAttribute('data-initialized', 'true');

			const totalSeconds = parseInt(timer.dataset.seconds, 10) || 30;
			const numEl = timer.querySelector('.btn-timer__num');
			const progressEl = timer.querySelector('.btn-timer__progress');

			const radius = 10;
			const circumference = 2 * Math.PI * radius; // ~62.83

			progressEl.style.strokeDasharray = `${circumference}`;
			progressEl.style.strokeDashoffset = '0';

			let remaining = totalSeconds;

			const interval = setInterval(() => {
				remaining -= 1;

				if (remaining <= 0) {
					clearInterval(interval);
					if (numEl) numEl.textContent = '0';
					progressEl.style.strokeDashoffset = `${circumference}`;
					return;
				}

				if (numEl) numEl.textContent = remaining;

				// Уменьшаем окружность каждую секунду пропорционально оставшемуся времени
				const offset = circumference * (1 - remaining / totalSeconds);
				progressEl.style.strokeDashoffset = `${offset}`;
			}, 1000);
		});
	}


	if (documentItemList) {
		// Делегирование кликов
		documentItemList.addEventListener('click', async function (e) {
			const container = e.target.closest('.item-compensation');
			if (!container) return;

			// Кнопка "Проверить и подтвердить данные"
			const nextBtn = e.target.closest('.next-block');
			if (nextBtn) {
				const firstBlock = container.querySelector('.first-block');
				const secondBlock = container.querySelector('.second-block');
				const thirdBlock = container.querySelector('.third-block');
				const fourthBlock = container.querySelector('.fourth-block');

				if (firstBlock) firstBlock.classList.remove('active');
				if (secondBlock) secondBlock.classList.remove('active');
				if (fourthBlock) fourthBlock.classList.remove('active');

				if (thirdBlock) thirdBlock.classList.add('active');

				// Обновляем данные при переходе
				updateCompensationForm(container);
				return;
			}

			// Кнопка "Выбрать другого родителя"
			const prevBtn = e.target.closest('.prev-block');
			if (prevBtn) {
				const firstBlock = container.querySelector('.first-block');
				const secondBlock = container.querySelector('.second-block');
				const thirdBlock = container.querySelector('.third-block');
				const fourthBlock = container.querySelector('.fourth-block');

				if (thirdBlock) thirdBlock.classList.remove('active');
				if (fourthBlock) fourthBlock.classList.remove('active');

				if (firstBlock) firstBlock.classList.add('active');
				if (secondBlock) secondBlock.classList.add('active');
				return;
			}

			// Отправка формы
			const submitBtn = e.target.closest('.compensation-form button[type="submit"]');
			if (submitBtn) {
				e.preventDefault();

				const form = container.querySelector('.compensation-form');
				const _this = submitBtn;

				// 1. Валидация — до всего остального
				if (!validateCompensationForm(form)) {
					return;   // не отправляем
				}

				// const parent_id = secondBlock.querySelector('input[name="parent"]:checked').value;

				if (!_this.classList.contains('loading')) {
					try {
						_this.classList.add('loading');
						_this.textContent = 'Загрузка...';

						// 2. Сбор данных
						const payload = {};
						Array.from(form.elements).forEach((el) => {
							if (!el.name) return;

							if (el.type === 'checkbox') {
								payload[el.name] = el.checked;
								return;
							}
							if (el.type === 'radio') {
								if (el.checked) payload[el.name] = el.value;
								return;
							}
							payload[el.name] = el.value.trim();
						});

						const response = await fetch(REST_API + `send-info-document/`, {
							method: 'POST',
							headers: {
								'Content-Type': 'application/json',
								'X-WP-Nonce': customVars.rest_nonce,
								'X-Requested-With': 'XMLHttpRequest'
							},
							body: JSON.stringify(payload),
						});

						if (!response.ok) {
							const errorData = await response.json();
							throw new Error(errorData.message || `Ошибка: ${response.status}`);
						}

						const result = await response.json();
						const { success, message, document, program_id } = result;

						if (success) {
							const newHtmlString = `${Molecules.fourthItemBlock('first-block', document.title, document.description, document.link)}`;
							container.innerHTML = newHtmlString;

							initLinkTimers(container);

							if (!document.link) {
								startPollingForDocumentLink(program_id, container, payload.parent_fio);
							}
						} else {
							showLoginMessage(message, _this);
						}

					} catch (error) {
						console.error(error);
					} finally {
						_this.classList.remove('loading');
						_this.textContent = 'Сформировать договор';
					}
				}

				return;
			}
		});

		document.addEventListener('input', (e) => {
			if (e.target.classList.contains('input-error') && e.target.value.trim()) {
				e.target.classList.remove('input-error');
			}
		});

		document.addEventListener('change', (e) => {
			if (e.target.type === 'radio' && e.target.checked) {
				// снимаем ошибку со всех radio этой группы
				const group = document.querySelectorAll(`input[type="radio"][name="${e.target.name}"]`);
				group.forEach(r => r.classList.remove('input-error'));
			}
		});

		function validateCompensationForm(form) {
			// Сначала убираем старые ошибки
			form.querySelectorAll('.input-error').forEach(el => {
				el.classList.remove('input-error');
			});

			let firstInvalid = null;
			let hasErrors = false;

			// Все поля, которые нужно проверять
			const fields = form.querySelectorAll('input, textarea, select');

			fields.forEach(el => {
				if (!el.name) return;
				if (el.type === 'hidden') return;
				if (el.disabled) return;
				if (el.type === 'submit' || el.type === 'button') return;
				if (el.type === 'radio') return;   // radio проверяем отдельно (ниже)
				if (el.type === 'checkbox') return; // если чекбоксы не обязательны — пропускаем

				const value = el.value.trim();

				// textarea/input обязательны, если у них нет атрибута data-optional
				if (el.hasAttribute('data-optional')) return;

				if (!value) {
					el.classList.add('input-error');
					hasErrors = true;
					if (!firstInvalid) firstInvalid = el;
				}
			});

			// Проверка radio-групп: хотя бы один выбран в каждой группе
			const radioNames = new Set();
			form.querySelectorAll('input[type="radio"][name]').forEach(el => {
				radioNames.add(el.name);
			});

			radioNames.forEach(name => {
				const checked = form.querySelector(`input[type="radio"][name="${name}"]:checked`);
				if (!checked) {
					const radios = form.querySelectorAll(`input[type="radio"][name="${name}"]`);
					radios.forEach(r => r.classList.add('input-error'));
					hasErrors = true;
					if (!firstInvalid && radios[0]) firstInvalid = radios[0];
				}
			});

			// Прокрутка к первой ошибке
			if (firstInvalid) {
				firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
				// Фокус — только если поле фокусируемое (radio фокусируется на первом)
				if (typeof firstInvalid.focus === 'function') {
					firstInvalid.focus({ preventScroll: true });
				}
			}

			return !hasErrors;
		}

		// ПЕРЕПИСАТЬ НА ЗАПРОС ЗА ДОКУМЕНТАМИ
		function startPollingForDocumentLink(program_id, container, parent_fio) {
			const POLL_DELAY = 30000; // 30 секунд

			setTimeout(async () => {
				try {
					const response = await fetch(REST_API + `link-document-check/`, {
						method: 'POST',
						headers: {
							'Content-Type': 'application/json',
							'X-WP-Nonce': customVars.rest_nonce,
							'X-Requested-With': 'XMLHttpRequest',
						},
						body: JSON.stringify({ program_id, parent_fio }),
					});

					if (!response.ok) {
						const errorData = await response.json().catch(() => ({}));
						throw new Error(errorData.message || `Ошибка: ${response.status}`);
					}

					const result = await response.json();
					const { success, message, document } = result;

					if (success && document && document.link) {
						// Документ готов — показываем
						container.innerHTML = `${Molecules.fourthItemBlock(
							'first-block',
							document.title,
							document.description,
							document.link
						)}`;
					} else {
						container.innerHTML = `${Molecules.fourthItemBlock(
							'first-block',
							'Документы для компенсации',
							`${Atoms.iconError()} Файл не удалось создать. Обратитесь в офис по телефону: <a href="tel:+78127010919">+7 812 701 09 19</a>`,
							'!#'
						)}`;
					}

				} catch (error) {
					console.error('link-check error:', error);
				}
			}, POLL_DELAY);
		}

		// Делегирование изменения радиокнопок
		documentItemList.addEventListener('change', function (e) {
			if (e.target && e.target.name === 'parent') {
				const container = e.target.closest('.item-compensation');
				if (container) {
					updateCompensationForm(container);
				}
			}
		});

		// Функция для обновления формы на основе выбранного родителя
		function updateCompensationForm(container) {
			const selectedRadio = container.querySelector('input[name="parent"]:checked');
			if (!selectedRadio) return;

			const parentId = selectedRadio.value; // Получаем ID выбранного родителя

			// Получаем имя выбранного родителя из радиокнопки (для текста)
			const parentName = selectedRadio.getAttribute('aria-label') || selectedRadio.value;

			// 1. Обновляем текст
			const textElement = container.querySelector('.text-compensation');
			if (textElement) {
				textElement.textContent = `Договор будет оформлен на ${parentName}. Проверьте правильность вносимых данных.`;
			}

			// 2. Обновляем поля формы
			const form = container.querySelector('.compensation-form');
			if (!form) return;

			// Список полей, которые нужно обновить (совпадает с name и data-атрибутами)
			const fields = [
				'parent_fio',
				'passport_series',
				'passport_number',
				'passport_issued_by',
				'passport_issue_date',
				'phone',
				'address_city',
				'address_st',
				'address_home',
				'email',
				'birthdate',
				'program_id',
				'parent_id',
				'phone_id',
				'phone_type',
				'requisite_id'
			];

			fields.forEach(fieldName => {
				const input = form.querySelector(`[name="${fieldName}"]`);
				if (input) {
					// Формируем имя дата-атрибута: data-username-1, data-username-2 и т.д.
					const dataAttrName = `data-${fieldName}-${parentId}`;
					const newValue = input.getAttribute(dataAttrName) || '';
					input.value = newValue;
				}
			});
		}
	}

	if (documentItemList) {
		// Функция переключения шага
		function goToStep(stepName) {
			// Ищем контейнер шагов внутри обёртки
			const container = documentItemList.querySelector('.container-toggle-steps');
			if (!container) return;

			const steps = {
				start: container.querySelector('.step-start'),
				step1: container.querySelector('.step-1'),
				step2: container.querySelector('.step-2'),
				step3: container.querySelector('.step-3'),
				end: container.querySelector('.step-end')
			};

			// Скрываем все шаги
			Object.values(steps).forEach(step => {
				if (step) step.classList.remove('active');
			});

			// Показываем нужный
			if (steps[stepName]) {
				steps[stepName].classList.add('active');
			}
		}

		// ДЕЛЕГИРОВАНИЕ КЛИКОВ НА ОБЁРТКУ
		documentItemList.addEventListener('click', async function (e) {

			// 1. Кнопка "Заполнить данные" (старт -> шаг 1)
			const startBtn = e.target.closest('.step-start .enter-details');
			if (startBtn) {
				goToStep('step1');
				return;
			}

			// 2. Кнопка "Следующий шаг" (шаг 1 -> шаг 2, шаг 2 -> шаг 3)
			const nextBtn = e.target.closest('.next-step-btn');
			if (nextBtn) {
				const currentStep = nextBtn.closest('.step-block');
				if (currentStep) {
					if (currentStep.classList.contains('step-1')) goToStep('step2');
					if (currentStep.classList.contains('step-2')) goToStep('step3');
				}
				return;
			}

			// 3. Кнопка "Назад" (шаг 2 -> шаг 1, шаг 3 -> шаг 2)
			const backBtn = e.target.closest('.back-btn');
			if (backBtn) {
				const currentStep = backBtn.closest('.step-block');
				if (currentStep) {
					if (currentStep.classList.contains('step-2')) goToStep('step1');
					if (currentStep.classList.contains('step-3')) goToStep('step2');
				}
				return;
			}

			// 1. Анкеты и согласия
			const submitBtn = e.target.closest('.step-3 .submit-btn');
			if (submitBtn) {
				e.preventDefault();

				const _this = submitBtn;
				_this.disabled = true;
				_this.textContent = 'Загрузка...';

				const container = _this.closest('.container-toggle-steps');

				const formData = collectAllStepsData();

				if (!_this.classList.contains('loading')) {
					try {
						_this.classList.add('loading');

						const response = await fetch(REST_API + `create-document/`, {
							method: 'POST',
							headers: {
								'Content-Type': 'application/json',
								'X-WP-Nonce': customVars.rest_nonce,
								'X-Requested-With': 'XMLHttpRequest' // Защита от CSRF
							},
							body: JSON.stringify({ formData }),
						});

						if (!response.ok) {
							const errorData = await response.json();
							throw new Error(errorData.message || `Ошибка: ${response.status}`);
						}

						const result = await response.json();

						if (result.success) {

							// ОТПРАВИТЬ ЗАПРОС ЗА ДОКУМЕНТОМ ЧЕРЕЗ 30 СЕК
							const doc_id = result.document_id;
							const deal_id = result.deal_id;

							startPollingForPdfDocumentLink(doc_id, deal_id, container);

						}

					} catch (error) {
						console.error(error);
					} finally {
						_this.textContent = 'Отправить';
						_this.disabled = false;
						_this.classList.remove('loading');
					}
				}
			}

		});

		// 2. Анкеты и согласия
		const PDF_POLL_STORAGE_PREFIX = 'pdf_poll_';
		const PDF_POLL_DURATION_MS = 30000; // 30 секунд

		function startPollingForPdfDocumentLink(doc_id, deal_id, container, customRemainingMs = null) {
			if (!doc_id || !deal_id || !container) {
				console.warn('[PDF Poll] Прервано: не хватает обязательных параметров', {
					doc_id,
					deal_id,
					container,
				});
				return;
			}

			const storageKey = `${PDF_POLL_STORAGE_PREFIX}${deal_id}`;
			const remainingMs = customRemainingMs !== null ? Math.max(0, customRemainingMs) : PDF_POLL_DURATION_MS;
			const expiresAt = Date.now() + remainingMs;

			// Сохраняем состояние в localStorage, чтобы выжить после перезагрузки страницы
			localStorage.setItem(storageKey, JSON.stringify({
				doc_id,
				deal_id,
				expiresAt,
			}));

			const remainingSec = Math.ceil(remainingMs / 1000);

			// Если ещё осталось время — рисуем кнопку с таймером на оставшиеся секунды
			if (remainingSec > 0) {
				container.innerHTML = `<div class="open-contract-block active">
					<button type="button" class="green-btn open-contract is-preparing" disabled>
						<span>Подготавливаем документы...</span>
						<span class="btn-timer" data-seconds="${remainingSec}">
							<svg viewBox="0 0 24 24">
								<circle class="btn-timer__bg" cx="12" cy="12" r="10"></circle>
								<circle class="btn-timer__progress" cx="12" cy="12" r="10"></circle>
							</svg>
							<span class="btn-timer__num">${remainingSec}</span>
						</span>
					</button>
				</div>`;

				if (typeof initLinkTimers === 'function') {
					initLinkTimers(container);
				} else {
					console.warn('[PDF Poll] Функция initLinkTimers не найдена!');
				}
			} else {
				console.log('[PDF Poll] Время уже вышло (remainingSec = 0), делаем запрос сразу.');
			}

			// Запускаем запрос ровно через оставшееся время (или сразу, если remainingMs === 0)
			setTimeout(async () => {
				try {
					const response = await fetch(REST_API + `link-pdf-document-check/`, {
						method: 'POST',
						headers: {
							'Content-Type': 'application/json',
							'X-WP-Nonce': customVars.rest_nonce,
							'X-Requested-With': 'XMLHttpRequest',
						},
						body: JSON.stringify({ doc_id, deal_id }),
					});

					if (!response.ok) {
						const errorData = await response.json().catch(() => ({}));
						throw new Error(errorData.message || `Ошибка: ${response.status}`);
					}

					const result = await response.json();

					// Удаляем запись из localStorage, так как проверка завершена
					localStorage.removeItem(storageKey);

					if (result.link) {
						container.innerHTML = `<div class="open-contract-block active">
							<button type="button" class="green-btn open-contract" data-deal-id="${deal_id}">Подписать договор</button>
						</div>`;
					} else {
						console.warn('[PDF Poll] Ссылка не пришла (result.link пустой), показываем ошибку');
						container.innerHTML = `<div class="open-contract-block error active">
					<p class="error-class">${Atoms.iconError()} Документ не удалось создать. Обратитесь в офис по телефону: <a href="tel:+78127010919">+7 812 701 09 19</a></p>
				</div>`;
					}
				} catch (error) {
					console.error('[PDF Poll] Ошибка в fetch link-pdf-document-check:', error);
					localStorage.removeItem(storageKey);
					container.innerHTML = `<div class="open-contract-block error active">
				<p class="error-class">${Atoms.iconError()} Ошибка проверки документа. Обновите страницу или обратитесь в офис: <a href="tel:+78127010919">+7 812 701 09 19</a></p>
			</div>`;
				}
			}, remainingMs);
		}

		function restorePendingPdfPolls() {
			const allKeys = Object.keys(localStorage).filter((k) => k.startsWith(PDF_POLL_STORAGE_PREFIX));

			allKeys.forEach((key) => {
				try {
					const raw = localStorage.getItem(key);

					const saved = JSON.parse(raw || '{}');
					const { doc_id, deal_id, expiresAt } = saved;

					if (!doc_id || !deal_id || !expiresAt) {
						console.warn(`[PDF Poll Restore] Невалидные данные в ${key}, удаляем.`);
						localStorage.removeItem(key);
						return;
					}

					const container = ROOT.querySelector(`.container-toggle-steps[data-deal-id="${deal_id}"]`)
						|| document.querySelector(`[data-deal-id="${deal_id}"]`)?.closest('.container-toggle-steps');

					if (!container) {
						console.warn(`[PDF Poll Restore] Контейнер .container-toggle-steps для deal_id=${deal_id} НЕ НАЙДЕН в DOM в момент вызова!`);
						return;
					}

					const remainingMs = Math.max(0, expiresAt - Date.now());
					startPollingForPdfDocumentLink(doc_id, deal_id, container, remainingMs);
				} catch (e) {
					console.error(`[PDF Poll Restore] Ошибка парсинга ${key}:`, e);
					localStorage.removeItem(key);
				}
			});
		}

		// 3. Анкеты и согласия
		documentItemList.addEventListener('click', function (e) {
			const openContract = e.target.closest('.open-contract');

			if (openContract) {
				const deal_id = openContract.getAttribute('data-deal-id');

				if (openContract.classList.contains('is-loading')) return;
				openContract.classList.add('is-loading');

				// По клику на подписать договор нужно показать модалку с PDF документом и форма подписания

				const skeletonModalHtml = `
						<div class="modal contract-modal active is-loading-modal">
							<div class="modal-content">
								<button type="button" class="close-modal">
									<svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M10.5 3.5L3.5 10.5" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
										<path d="M3.5 3.5L10.5 10.5" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
									</svg>
								</button>
								<div class="container-contract-block modal-loader-wrap" data-deal-id="${deal_id}">
									<div class="modal-spinner" aria-label="Загрузка..."></div>
								</div>
							</div>
						</div>
					`;

				openModal(skeletonModalHtml);

				const data = new FormData();
				data.append('action', 'get_contract_iframe');
				data.append('deal_id', deal_id);
				data.append('nonce', customVars.rest_nonce);

				fetch(customVars.ajax_url, {
					method: 'POST',
					credentials: 'same-origin',
					body: data,
				})
					.then((res) => {
						if (!res.ok) {
							throw new Error(`HTTP error: ${res.status}`);
						}
						return res.json();
					})
					.then((json) => {
						if (!json || !json.success || !json.data || !json.data.html) {
							throw new Error('Нет данных');
						}

						// Проверяем, не закрыл ли пользователь модалку, пока шёл запрос
						const currentModal = document.querySelector('.contract-modal.is-loading-modal');
						if (!currentModal) return;

						const currentContent = currentModal.querySelector('.container-contract-block');
						currentContent.classList.add('load')
						currentContent.innerHTML = json.data.html.trim();

					})
					.catch((err) => {
						console.error(err);
						const currentModal = document.querySelector('.contract-modal.is-loading-modal');
						if (currentModal) {
							currentModal.classList.remove('is-loading-modal');

							const textBlock = currentModal.querySelector('.container-contract-block');
							if (textBlock) {
								textBlock.classList.remove('modal-loader-wrap');
								textBlock.innerHTML = `<p class="modal-error">Не удалось загрузить материал. Попробуйте позже.</p>`;
							}
						}
					})
					.finally(() => {
						openContract.classList.remove('is-loading');
					});

			}
		});

		// ДЕЛЕГИРОВАНИЕ СОБЫТИЙ ДЛЯ ЧЕКБОКСА (change)
		documentItemList.addEventListener('change', function (e) {
			if (e.target && e.target.id === 'no_second_parent') {
				const secondParentFields = documentItemList.querySelector('#second-parent-fields');
				if (secondParentFields) {
					secondParentFields.style.display = e.target.checked ? 'none' : 'flex';
				}
			}
		});

		// Первоначальная проверка чекбокса (когда HTML уже вставлен)
		// Наблюдаем за изменениями внутри обёртки, чтобы поймать момент появления чекбокса
		const observer = new MutationObserver(() => {
			const checkbox = documentItemList.querySelector('#no_second_parent');
			const fields = documentItemList.querySelector('#second-parent-fields');
			if (checkbox && fields) {
				fields.style.display = checkbox.checked ? 'none' : 'flex';
				observer.disconnect(); // Отключаем после инициализации
			}
		});
		observer.observe(documentItemList, { childList: true, subtree: true });
	}

	function collectAllStepsData() {
		const container = document.querySelector('.container-toggle-steps');
		if (!container) return {};

		const data = {};

		container.querySelectorAll('input, textarea, select').forEach(el => {
			if (!el.name) return;

			if (el.type === 'checkbox') {
				data[el.name] = el.checked;
			} else if (el.type === 'radio') {
				// Записываем только выбранный radio
				if (el.checked) data[el.name] = el.value;
			} else {
				data[el.name] = el.value.trim();
			}
		});

		return data;
	}

	if (submitBtn) {
		const radioWishes = document.getElementById('with_wish');
		const radioNoWishes = document.querySelector('input[value="no_wish"]');
		const agreementText = document.getElementById('transfer-agreement');
		function updateUI() {
			if (radioNoWishes?.checked) {
				// Если пожеланий нет (первый пункт)
				submitBtn.textContent = 'Оплатить';
				agreementText.style.display = 'flex';
			} else {
				// Если выбрано "Оставить пожелание" (второй пункт)
				submitBtn.textContent = 'Оставить заявку на трансфер';
				agreementText.style.display = 'none';
			}
		}

		// Слушаем изменения на обеих радио-кнопках
		if (radioWishes) radioWishes.addEventListener('change', updateUI);
		if (radioNoWishes) radioNoWishes.addEventListener('change', updateUI);

		// Проверяем при загрузке
		updateUI();

	}

	// Делегированный обработчик клика — навешиваем ОДИН раз
	document.addEventListener('click', function (e) {
		const button = e.target.closest('.list-bus .last-item');
		if (!button) return;

		const list_bus = button.closest('.list-bus');
		const allNames = list_bus.querySelectorAll('li');
		if (!allNames) return;

		// const { allNames, visibleLimit, hiddenCount } = state;

		const isExpanded = list_bus.classList.toggle('is-expanded');

		const hiddenCount = +allNames.length - 6;

		if (isExpanded) {
			// РАЗВЕРНУТЬ ВСЕ
			allNames.forEach(item => item.classList.add('view'));
			button.textContent = 'Свернуть';
		} else {
			// СВЕРНУТЬ
			allNames.forEach((item, index) => {
				if (index >= 5) item.classList.remove('view');
			});
			button.classList.add('view')
			button.textContent = `Ещё ${hiddenCount}...`;
			button.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
		}
	});

	// Инициализация — вызывать после динамической вставки HTML
	function initListBus(root = document) {
		const container_list_bus = root.querySelector('.container-items-transfer');
		if (!container_list_bus) return;

		container_list_bus.querySelectorAll('.list-bus').forEach(list_bus => {
			// защита от повторной инициализации
			if (list_bus.dataset.listBusInit === '1') return;
			list_bus.dataset.listBusInit = '1';

			const items = list_bus.querySelectorAll('li');
			const visibleLimit = 5;

			// Все имена без учёта кнопки "Ещё"
			const allNames = Array.from(items).filter(
				item => !item.classList.contains('last-item')
			);
			const hiddenCount = allNames.length - visibleLimit;

			let button = list_bus.querySelector('.last-item');

			// Если скрывать нечего — прячем кнопку "Ещё"
			if (hiddenCount <= 0) {
				if (button) button.style.display = 'none';
				return;
			}

			// Создаём кнопку, если её нет
			if (!button) {
				button = document.createElement('li');
				button.className = 'view last-item';
				list_bus.appendChild(button);
			}
			button.textContent = `Ещё ${hiddenCount}...`;

			// Скрываем лишние элементы
			allNames.forEach((item, index) => {
				if (index >= visibleLimit) item.classList.remove('view');
			});

			// Сохраняем состояние на самом списке
			list_bus._listBusState = { allNames, visibleLimit, hiddenCount };
		});
	}

	document.addEventListener('click', function (e) {
		const btn = e.target.closest('.toogle-list-bus');
		if (!btn) return;

		const item_transfer = btn.closest('.item-transfer');
		const container_list_bus = item_transfer.querySelector('.container-list-bus');

		btn.textContent = !container_list_bus.classList.contains('active')
			? 'Свернуть список'
			: 'Список на трансфер';

		container_list_bus.classList.toggle('active');
	});

	document.addEventListener('click', function (e) {
		const btn = e.target.closest('.toogle-list-wish');
		if (!btn) return;

		const wishes_item_list = btn.closest('.wishes-item-list');
		const container_list_bus = wishes_item_list.querySelector('.container-list-bus');

		btn.textContent = !container_list_bus.classList.contains('active')
			? 'Кто ещё едет'
			: 'Кто ещё едет';

		container_list_bus.classList.toggle('active');
	});

	document.addEventListener('click', function (e) {
		const openBtn = e.target.closest('.open-wishes');
		if (!openBtn) return;

		// ищем модалку в момент клика — она уже точно в DOM
		const wishes_modal = document.querySelector('.wishes-modal');
		wishes_modal?.classList.add('active');
	});

	// ДЛЯ РАБОТЫ ВКЛАДОК ДЕТЕЙ И СМЕН
	function filterProgramsByChild(childId, targetProgramId = null, dashboardId = null) {
		let firstVisibleOption = null;
		let visibleCount = 0;

		// 1. Фильтруем видимость
		programOptions.forEach(option => {
			if (option.getAttribute('data-child-id') === String(childId)) {
				option.style.display = 'flex';
				visibleCount++;
				if (!firstVisibleOption) firstVisibleOption = option;
			} else {
				option.style.display = 'none';
				option.classList.remove('active');
			}
		});

		if (visibleCount === 0) {

			programDropdown.querySelector('.selected-text').textContent = 'Нет доступных смен';
			programDropdown.querySelector('input[type="hidden"]').value = '';

			const item_list = ROOT.querySelectorAll('.item-list:not(.preparing-item-list)');
			const container_preparing = ROOT.querySelector('.container-preparing');
			item_list.forEach(container => container.innerHTML = '');
			container_preparing.innerHTML = '';

			ROOT.querySelector('.header-item-list').innerHTML = `<p>Нет доступных смен</p>`;
			return null;
		}

		// 2. Определяем, какую опцию нужно выбрать
		let optionToSelect = null;

		// Если передан конкретный ID, ищем его
		if (targetProgramId) {
			optionToSelect = Array.from(programOptions).find(option => {
				return option.getAttribute('data-program-id') === String(targetProgramId) ||
					option.dataset.value === String(targetProgramId);
			});
		}

		// Если конкретная не найдена (или ID не передан), берем текущую активную (если она видима) или первую попавшуюся
		if (!optionToSelect) {
			const currentActive = programDropdown.querySelector('.dropdown-option.active');
			if (currentActive && currentActive.style.display !== 'none' && !targetProgramId) {
				optionToSelect = currentActive;
			} else {
				optionToSelect = firstVisibleOption;
			}
		}

		// 3. Применяем визуальные изменения
		if (optionToSelect) {
			programOptions.forEach(opt => opt.classList.remove('active'));
			optionToSelect.classList.add('active');

			const programSelectedText = programDropdown.querySelector('.selected-text');
			const programHiddenInput = programDropdown.querySelector('input[type="hidden"]');

			programSelectedText.innerHTML = optionToSelect.innerHTML;
			const newValue = optionToSelect.dataset.value || optionToSelect.getAttribute('data-program-id');
			programHiddenInput.value = newValue;

			// Вызываем событие (полезно, если на инпут завязаны другие скрипты)
			programHiddenInput.dispatchEvent(new Event('change'));
		}

		const dashboard_id = dashboardId ? dashboardId : optionToSelect.getAttribute('data-dashboard-id');
		const program_id = optionToSelect.getAttribute('data-program-id');
		const child_id = optionToSelect.getAttribute('data-child-id');

		if (dashboard_id) {
			fetchProgramDetails(dashboard_id, program_id, child_id, optionToSelect);
		}
	}

	async function fetchProgramDetails(dashboard_id, program_id, child_id, _this) {
		if (!dashboard_id) return;

		if (!_this.classList.contains('loading')) {
			try {
				_this.classList.add('loading');
				CONTAINER_LK.classList.add('loading-block');

				const response = await fetch(REST_API + `get-program/`, {
					method: 'POST',
					headers: {
						'Content-Type': 'application/json',
						'X-WP-Nonce': customVars.rest_nonce,
						'X-Requested-With': 'XMLHttpRequest' // Защита от CSRF
					},
					body: JSON.stringify({ dashboard_id, program_id, child_id }),
				});

				if (!response.ok) {
					const errorData = await response.json();
					throw new Error(errorData.message || `Ошибка: ${response.status}`);
				}

				const result = await response.json();

				const { headerData, paymentData, documentsData, transferData, wishesData } = result.data;

				const header_list = ROOT?.querySelector('.header-item-list');
				const payment_list = ROOT?.querySelector('.payment-item-list');
				const document_list = ROOT?.querySelector('.document-item-list');
				const transfer_list = ROOT?.querySelector('.transfer-item-list');
				const wishes_list = ROOT?.querySelector('.wishes-item-list');

				header_list && (header_list.innerHTML = `${Organisms.headerBlock(headerData)}`);
				payment_list && (payment_list.innerHTML = `${Organisms.paymentBlock(paymentData)}`);
				document_list && (document_list.innerHTML = `${Organisms.documentsBlock(documentsData)}`);
				transfer_list && (transfer_list.innerHTML = `${Organisms.transferBlock(transferData)}`);
				wishes_list && (wishes_list.innerHTML = `${Organisms.wishesBlock(wishesData)}`);

				initListBus(ROOT);

				const url = new URL(window.location.href);
				// Обновляем или добавляем параметр 'child'
				url.searchParams.set('child', child_id);
				url.searchParams.set('deal', program_id);
				url.searchParams.set('dashboard', dashboard_id);
				// Меняем URL без перезагрузки страницы
				window.history.pushState({}, '', url);

				// Запускаем проверку при загрузке DOM
				restorePendingPdfPolls();

			} catch (error) {
				console.error(error);
			} finally {
				_this.classList.remove('loading');
				CONTAINER_LK.classList.remove('loading-block');
			}
		}

		const container_preparing = document.querySelector('.container-preparing');

		if (container_preparing) {

			// Лоадер
			container_preparing.classList.add('is-loading');
			container_preparing.innerHTML = '<p class="preparing-loading">Загрузка…</p>';

			const value = _this.getAttribute('data-value');

			const data = new FormData();
			data.append('action', 'get_preparing_by_tag');
			data.append('value', value);
			data.append('nonce', customVars.rest_nonce);

			fetch(customVars.ajax_url, {
				method: 'POST',
				credentials: 'same-origin',
				body: data,
			})
				.then((res) => res.json())
				.then((json) => {
					if (!json || !json.success || !json.data || !json.data.html) {
						throw new Error('Нет данных');
					}
					container_preparing.innerHTML = json.data.html;
					container_preparing.classList.remove('is-loading');

				})
				.catch((err) => {
					console.error(err);
					container_preparing.classList.remove('is-loading');
					container_preparing.innerHTML = '<p class="preparing-error">Не удалось загрузить материалы.</p>';
				});

		}

	}

	function filterChildById(childId) {
		if (!childDropdown) return;

		let foundOption = null;

		// Проходим по всем опциям детей
		childOptions.forEach(option => {
			if (option.getAttribute('data-child-id') === String(childId)) {
				option.classList.add('active'); // Подсвечиваем нужного
				foundOption = option;
			} else {
				option.classList.remove('active'); // Убираем подсветку у остальных
			}
		});

		// Если ребенок найден, обновляем визуальную часть (текст и скрытый инпут)
		if (foundOption) {
			const childSelectedText = childDropdown.querySelector('.selected-text');
			const childHiddenInput = childDropdown.querySelector('input[type="hidden"]');

			// Берем текст из найденной опции (обычно это span .title-element)
			const newText = foundOption.innerHTML;

			childSelectedText.innerHTML = newText;
			childHiddenInput.value = childId;

			// Если у вас есть другие скрипты, слушающие change на этом инпуте:
			childHiddenInput.dispatchEvent(new Event('change'));
		}
	}

	// Вешаем обработчик на клик по опциям первого списка
	childOptions?.forEach(option => {
		option.addEventListener('click', function () {
			const childId = this.getAttribute('data-child-id');
			if (childId) {
				filterProgramsByChild(childId);
			}
		});
	});

	duble_open_camp?.forEach(btn => {
		btn.addEventListener('click', function () {
			const item_camp = this.closest('.item-camp');
			const open_camp = item_camp.querySelector('.open-camp');
			open_camp?.click();
		})
	});

	open_error_all?.forEach(btn => {
		btn.addEventListener('click', function () {
			const item_camp = this.closest('.item-camp');
			const open_camp = item_camp.querySelector('.open-camp');
			open_camp?.click();
		})
	});

	open_camp?.forEach(btn => {
		btn.addEventListener('click', function () {
			const container = this.closest('.container-lk');
			const first_page = container.querySelector('.first-page');
			const second_page = container.querySelector('.second-page');

			const child_id = this.getAttribute('data-child-id');
			const program_id = this.getAttribute('data-program-id');
			const dashboard_id = this.getAttribute('data-dashboard-id');

			// Добавляем или обновляем GET-параметр program_id в URL без перезагрузки
			if (program_id) {
				const url = new URL(window.location.href);
				url.searchParams.set('child', child_id);
				url.searchParams.set('deal', program_id);
				url.searchParams.set('dashboard', dashboard_id);
				window.history.pushState({}, '', url);
			}

			// 1. Подсвечиваем ребенка
			if (child_id) {
				filterChildById(child_id);
			}

			// 2. Фильтруем и выбираем программу
			if (child_id) {
				filterProgramsByChild(child_id, program_id, dashboard_id);
			}

			first_page.classList.remove('active');
			second_page.classList.add('active');

			if (second_page.classList.contains('active')) {
				document.querySelector('body').classList.add('active');
			} else {
				document.querySelector('body').classList.remove('active');
			}

			// 3. Скролл вверх после переключения
			window.scrollTo({
				top: 0,
				behavior: 'smooth'
			});
		});
	});

	load_program?.forEach(btn => {
		btn.addEventListener('click', function () {

			const dashboard_id = this.getAttribute('data-dashboard-id');
			const program_id = this.getAttribute('data-program-id');
			const child_id = this.getAttribute('data-child-id');

			if (dashboard_id) {
				fetchProgramDetails(dashboard_id, program_id, child_id, this);
			}

		});
	});

	document.addEventListener('click', async function (e) {
		const clickSertif = e.target.closest('.click-sertif');

		if (!clickSertif) return;

		const _this = clickSertif;
		const text = _this.textContent;
		const slug = _this.getAttribute('data-slug');

		const second_page = _this.closest('.second-page');
		if (!second_page) return;

		const program = second_page.querySelector('.load-program.active');
		if (!program) return;

		const program_id = program.getAttribute('data-program-id');

		if (_this.classList.contains('loading')) return;

		try {
			_this.classList.add('loading');
			_this.textContent = 'Загрузка...';

			const response = await fetch(REST_API + `update-sertif/`, {
				method: 'POST',
				headers: {
					'Content-Type': 'application/json',
					'X-WP-Nonce': customVars.rest_nonce,
					'X-Requested-With': 'XMLHttpRequest',
				},
				body: JSON.stringify({ slug, program_id }),
			});

			if (!response.ok) {
				const errorData = await response.json();
				throw new Error(errorData.message || `Ошибка: ${response.status}`);
			}

			const result = await response.json();

			if (!result.success) return;

			// Обновляем блоки сертификата и шага оплаты
			const payment_step_list = _this.closest('.payment-step-list');
			const second_step_payment = payment_step_list?.querySelector('.second-step-payment');
			const sertif_block = _this.closest('.sertif-block');

			if (sertif_block) {
				const deadline = _this.getAttribute('data-daedline');
				sertif_block.outerHTML = Molecules.sertifBlock(result.sertif, deadline);
			}
			if (second_step_payment) {
				const price_descr = _this.getAttribute('data-second-price');
				const date_paydescr = _this.getAttribute('data-second-deadline');

				result.secondStep['descr'] = `Сумма: ${price_descr} ₽`;
				result.secondStep['payDescr'] = `до ${date_paydescr}`;

				const parentContainer = second_step_payment.parentElement;
				second_step_payment.outerHTML = Molecules.paymentStep(result.secondStep);
				initLinkTimers(parentContainer);

			}

			// Если ссылки нет — запускаем polling
			if (!result.secondStep.link) {
				startPollingForLink(slug, program_id, result.secondStep);
			}

		} catch (error) {
			console.error(error);
		} finally {
			_this.classList.remove('loading');
			_this.textContent = text;
		}
	});

	function startPollingForLink(slug, program_id, secondStep) {
		const POLL_DELAY = 30000; // 30 секунд

		setTimeout(async () => {
			// Если пользователь переключил программу или ушёл со страницы — ничего не обновляем
			if (!document.body.contains(document.querySelector(`.load-program.active[data-program-id="${program_id}"]`))) {
				return;
			}

			try {
				const response = await fetch(REST_API + `link-check/`, {
					method: 'POST',
					headers: {
						'Content-Type': 'application/json',
						'X-WP-Nonce': customVars.rest_nonce,
						'X-Requested-With': 'XMLHttpRequest',
					},
					body: JSON.stringify({ program_id, slug }),
				});

				if (!response.ok) {
					const errorData = await response.json().catch(() => ({}));
					throw new Error(errorData.message || `Ошибка: ${response.status}`);
				}

				const result = await response.json();

				const second_page = document.querySelector('.second-page');
				const payment_step_list = second_page?.querySelector('.payment-step-list');
				const second_step_payment = payment_step_list?.querySelector('.second-step-payment');

				if (!second_step_payment) {
					return;
				}

				if (result.success && result.link) {
					// Ссылка появилась — обновляем блок оплаты
					secondStep['link'] = result.link;
					second_step_payment.outerHTML = Molecules.paymentStep(secondStep);
				} else {
					// Ссылка не сформировалась — показываем сообщение с телефоном офиса
					second_step_payment.innerHTML = `<p>${Atoms.iconError()} Ссылку на оплату не удалось сформировать. Обратитесь в офис по телефону: <a href="tel:+78127010919">+7 812 701 09 19</a></p>`;
				}

			} catch (error) {
				console.error('link-check error:', error);

				const second_page = document.querySelector('.second-page');
				const payment_step_list = second_page?.querySelector('.payment-step-list');
				const second_step_payment = payment_step_list?.querySelector('.second-step-payment');

				if (second_step_payment) {
					second_step_payment.innerHTML = `<p>${Atoms.iconError()} Ссылку на оплату не удалось сформировать. Обратитесь в офис по телефону: <a href="tel:+78127010919">+7 812 701 09 19</a></p>`;
				}
			}
		}, POLL_DELAY);
	}

	function startPollingForTransferLink(transfer_deal_id, item_ransfer) {
		const POLL_DELAY = 15000; // 30 секунд

		setTimeout(async () => {
			try {
				const response = await fetch(REST_API + `link-transfer-check/`, {
					method: 'POST',
					headers: {
						'Content-Type': 'application/json',
						'X-WP-Nonce': customVars.rest_nonce,
						'X-Requested-With': 'XMLHttpRequest',
					},
					body: JSON.stringify({ transfer_deal_id }),
				});

				if (!response.ok) {
					const errorData = await response.json().catch(() => ({}));
					throw new Error(errorData.message || `Ошибка: ${response.status}`);
				}

				const result = await response.json();

				if (!item_ransfer) {
					return;
				}

				const oldLoadPay = item_ransfer.querySelector('.load-pay');
				if (oldLoadPay) {
					oldLoadPay.remove();
				}

				if (result.success && result.pay_link) {
					// Защита от двойного https://, если бэкенд вернёт полный URL
					const payUrl = /^https?:\/\//i.test(result.pay_link)
						? result.pay_link
						: `https://${result.pay_link}`;

					const updateHTML = `<div class="load-pay">
							<div class="subtitle-transfer">до ${result.pay_deadline}</div>
							<a href="${payUrl}" class="green-btn">Оплатить</a>
							<p>Оплачивая, вы соглашаетесь с условиями <a href="${result.link_to_oferta}" target="_blank">договора-оферты</a></p>
						</div>`;

					item_ransfer.insertAdjacentHTML('beforeend', updateHTML);
				} else {

					item_ransfer.classList.remove('load-pay-transfer');
					item_ransfer.classList.add('error-transfer');
					item_ransfer.classList.add('dont-create-link');
					const errorHTML = `<div class="load-pay">
					<p>${Atoms.iconError()} Ссылку на оплату не удалось сформировать. Обратитесь в офис по телефону: <a href="tel:+78127010919">+7 812 701 09 19</a></p>
				</div>`;

					item_ransfer.insertAdjacentHTML('beforeend', errorHTML);
				}

			} catch (error) {
				console.error('link-transfer-check error:', error);

				if (item_ransfer) {
					const oldLoadPay = item_ransfer.querySelector('.load-pay');
					if (oldLoadPay) {
						oldLoadPay.remove();
					}

					const errorHTML = `<div class="load-pay">
					<p>${Atoms.iconError()} Ссылку на оплату не удалось сформировать. Обратитесь в офис по телефону: <a href="tel:+78127010919">+7 812 701 09 19</a></p>
				</div>`;

					item_ransfer.insertAdjacentHTML('beforeend', errorHTML);
				}
			}
		}, POLL_DELAY);
	}

	document.addEventListener('click', async function (e) {
		// Если кликнули по кнопке-лейблу внутри блока загрузки
		const transfer_submit = e.target.closest('.transfer-submit');
		if (transfer_submit) {

			const _this = transfer_submit;
			const text = _this.textContent;
			const action = _this.getAttribute('data-action-type');

			const load_program = CONTAINER_LK.querySelector('.load-program.active');
			const main_deal_id = load_program.getAttribute('data-program-id');
			const child_id = load_program.getAttribute('data-child-id');
			const parent_id = load_program.getAttribute('data-parent-id');
			const direction = _this.getAttribute('data-direction');
			const bus_id = _this.getAttribute('data-bus-id');

			let wish = '';
			let action_type = '';

			const transfer_form = _this.closest('.transfer-form');

			if (transfer_form) {
				action_type = (action !== 'no') ? transfer_form.querySelector('input[name="transfer_option"]:checked').value : '';
				wish = (action_type === 'with_wish') ? transfer_form.querySelector('textarea[name="transfer_comment"]').value : '';
			} else {
				action_type = action;
			}

			if (!_this.classList.contains('loading')) {
				try {
					_this.classList.add('loading');
					_this.textContent = 'Загрузка...';

					const response = await fetch(REST_API + `handle-transfer-action/`, {
						method: 'POST',
						headers: {
							'Content-Type': 'application/json',
							'X-WP-Nonce': customVars.rest_nonce,
							'X-Requested-With': 'XMLHttpRequest' // Защита от CSRF
						},
						body: JSON.stringify({ action_type, direction, main_deal_id, child_id, parent_id, bus_id, wish }),
					});

					if (!response.ok) {
						const errorData = await response.json();
						throw new Error(errorData.message || `Ошибка: ${response.status}`);
					}

					const result = await response.json();

					if (result.success) {

						const item_ransfer = CONTAINER_LK.querySelector(`.item-transfer[data-direction="${result.direction}"]`);
						const TRANSFER_MODAL = _this.closest('.transfer-modal');
						let newHtmlString = '';
						const btns_block = item_ransfer.querySelector('.btns-block');
						btns_block.remove();

						if (TRANSFER_MODAL) {
							TRANSFER_MODAL.classList.remove('active');
							transfer_form.reset();

							if (action_type === 'with_wish') {
								// with_wish
								newHtmlString = `${Atoms.labelTransfer(result.action)}`;
							} else {
								// no_wish
								item_ransfer.classList.remove('base-transfer');
								item_ransfer.classList.add('load-pay-transfer');

								// 2. HTML блока оплаты
								const updateHTML = `<div class="load-pay">
										<div class="subtitle-transfer"></div>
										<button type="button" class="green-btn is-preparing" disabled>
											<span>Готовим ссылку...</span>
											<span class="btn-timer" data-seconds="15">
												<svg viewBox="0 0 24 24">
													<circle class="btn-timer__bg" cx="12" cy="12" r="10"></circle>
													<circle class="btn-timer__progress" cx="12" cy="12" r="10"></circle>
												</svg>
												<span class="btn-timer__num">15</span>
											</span>
										</button>
										<p></p>
									</div>`;

								const pay_link = null;

								// 4. Результат — строка
								newHtmlString = updateHTML; // если нужен сам wrapper с классами
								// СЮДА ДОБАВИТЬ ЗАПРОС С ТАЙМЕРОМ 20 СЕК ПОКА НЕ ПОЛУЧИМ ССЫЛКУ НА ОПЛАТУ
								if (!pay_link) {
									startPollingForTransferLink(result.transfer_deal_id, item_ransfer);
								}
							}
						} else {
							newHtmlString = `${Atoms.labelTransfer(result.action)}`;
						}

						item_ransfer.insertAdjacentHTML('beforeend', newHtmlString);

						initLinkTimers(item_ransfer);
					}

				} catch (error) {
					console.error(error);
				} finally {
					_this.classList.remove('loading');
					_this.textContent = text;
				}
			}

		}

		const open_modal_transfer = e.target.closest('.open-modal-transfer');
		if (open_modal_transfer) {

			const _this = open_modal_transfer;
			const title_modal = _this.getAttribute('data-titlemodal');
			const direction = _this.getAttribute('data-direction');
			const bus_id = _this.getAttribute('data-bus-id');
			// const transfer_deal_id = _this.getAttribute('data-transfer-deal-id');

			const transfer_title = TRANSFER_MODAL.querySelector('.transfer-title');
			transfer_title.textContent = title_modal;

			const transfer_submit_btn = TRANSFER_MODAL.querySelector('#transfer-submit-btn');
			transfer_submit_btn.setAttribute('data-direction', direction);
			transfer_submit_btn.setAttribute('data-bus-id', bus_id);

			// submitBtn.setAttribute('data-transfer-deal-id', transfer_deal_id);
			TRANSFER_MODAL.classList.add('active');

			// const transfer_form = TRANSFER_MODAL.querySelector('.modal-content');

			// if (!transfer_deal_id) {

			// 	const load_program = CONTAINER_LK.querySelector('.load-program.active');
			// 	const child_id = load_program.getAttribute('data-child-id');
			// 	const parent_id = load_program.getAttribute('data-parent-id');
			// 	const main_deal_id = load_program.getAttribute('data-program-id');
			// 	const bus_id = _this.getAttribute('data-bus-id');

			// 	// if (!_this.classList.contains('loading')) {
			// 	// 	try {
			// 	// 		_this.classList.add('loading');
			// 	// 		transfer_form.classList.add('loading');

			// 	// 		const response = await fetch(REST_API + `create-deal-transfer/`, {
			// 	// 			method: 'POST',
			// 	// 			headers: {
			// 	// 				'Content-Type': 'application/json',
			// 	// 				'X-WP-Nonce': customVars.rest_nonce,
			// 	// 				'X-Requested-With': 'XMLHttpRequest' // Защита от CSRF
			// 	// 			},
			// 	// 			body: JSON.stringify({ child_id, parent_id, main_deal_id, bus_id, direction }),
			// 	// 		});

			// 	// 		if (!response.ok) {
			// 	// 			const errorData = await response.json();
			// 	// 			throw new Error(errorData.message || `Ошибка: ${response.status}`);
			// 	// 		}

			// 	// 		const { success, transfer_deal_id } = await response.json();

			// 	// 		if (success) {
			// 	// 			submitBtn.setAttribute('data-transfer-deal-id', transfer_deal_id);
			// 	// 			_this.setAttribute('data-transfer-deal-id', transfer_deal_id);
			// 	// 		}

			// 	// 	} catch (error) {
			// 	// 		console.error(error);
			// 	// 	} finally {
			// 	// 		_this.classList.remove('loading')
			// 	// 		transfer_form.classList.remove('loading')
			// 	// 	}
			// 	// }
			// }

		}
	});

	if (wishes_submit_btn) {
		wishes_submit_btn.addEventListener('click', async function () {

			const _this = wishes_submit_btn;

			const wishes_form = _this.closest('.wishes-form');

			const wishes_comment = wishes_form.querySelector('textarea[name="wishes_comment"]').value;

			const container_lk = document.querySelector('.container-lk');
			const program = container_lk.querySelector('.load-program.active');
			const program_id = program.getAttribute('data-program-id');

			if (wishes_comment.length > 0) {
				if (!_this.classList.contains('loading')) {
					try {
						_this.classList.add('loading');
						_this.textContent = 'Загрузка...';

						const response = await fetch(REST_API + `update-wishes/`, {
							method: 'POST',
							headers: {
								'Content-Type': 'application/json',
								'X-WP-Nonce': customVars.rest_nonce,
								'X-Requested-With': 'XMLHttpRequest' // Защита от CSRF
							},
							body: JSON.stringify({ wishes_comment, program_id }),
						});

						if (!response.ok) {
							const errorData = await response.json();
							throw new Error(errorData.message || `Ошибка: ${response.status}`);
						}

						const { success, status, text } = await response.json();

						if (success) {
							const wishes_modal = document.querySelector('.wishes-modal');
							wishes_modal?.classList.remove('active');
							wishes_form.reset();
							const wishes_list = ROOT?.querySelector('.wishes-item-list');
							const wishesData = { lock: true, status, text }
							wishes_list && (wishes_list.innerHTML = `${Organisms.wishesBlock(wishesData)}`);
						} else {

						}

					} catch (error) {
						console.error(error);
					} finally {
						_this.classList.remove('loading');
						_this.textContent = 'Отправить';
					}
				}
			}
		});
	}

	menu_link_home?.addEventListener('click', function () {
		const first_page = CONTAINER_LK.querySelector('.first-page');
		const second_page = CONTAINER_LK.querySelector('.second-page');

		first_page.classList.add('active');
		second_page.classList.remove('active');

		if (second_page.classList.contains('active')) {
			document.querySelector('body').classList.add('active');
		} else {
			document.querySelector('body').classList.remove('active');
		}

		// Удаляем GET-параметр program_id из URL без перезагрузки
		const url = new URL(window.location.href);
		url.searchParams.delete('child');
		url.searchParams.delete('deal');
		url.searchParams.delete('dashboard');
		window.history.pushState({}, '', url);
	});

	function openModal(html) {
		// Удаляем предыдущую модалку, если была
		const old = document.querySelector(MODAL_SELECTOR);
		if (old) old.remove();

		// Вставляем новую в конец body
		const wrapper = document.createElement('div');
		wrapper.innerHTML = html.trim();
		const modal = wrapper.firstElementChild;
		if (!modal) return;

		document.body.appendChild(modal);
		document.body.classList.add(BODY_CLASS);

		// Показываем (если у вас CSS скрывает по умолчанию)
		requestAnimationFrame(() => {
			modal.classList.add('is-open');
		});

		// Закрытие: клик по фону, кнопка .close-modal, Esc
		modal.addEventListener('click', (e) => {
			if (e.target === modal || e.target.closest('.close-modal')) {
				closeModal(modal);
			}
		});

		document.addEventListener('keydown', function onEsc(e) {
			if (e.key === 'Escape') {
				closeModal(modal);
				document.removeEventListener('keydown', onEsc);
			}
		});
	}

	function closeModal(modal) {
		modal.classList.remove('is-open');
		document.body.classList.remove(BODY_CLASS);
		setTimeout(() => modal.remove(), 200);
	}

	document.addEventListener('click', function (e) {
		const li = e.target.closest('.open-answer-popup');
		if (!li) return;

		e.preventDefault();

		const id = li.getAttribute('data-id');
		if (!id) return;

		if (li.classList.contains('is-loading')) return;
		li.classList.add('is-loading');

		// 1. Сразу открываем вашу стандартную модалку со спиннером внутри .modal-content
		const skeletonModalHtml = `
			<div class="modal answer-modal active is-loading-modal">
				<div class="modal-content">
					<button type="button" class="close-modal">
						<svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M10.5 3.5L3.5 10.5" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
							<path d="M3.5 3.5L10.5 10.5" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
						</svg>
					</button>
					<div class="container-text-block modal-loader-wrap">
						<div class="modal-spinner" aria-label="Загрузка..."></div>
					</div>
				</div>
			</div>
		`;

		openModal(skeletonModalHtml);

		const data = new FormData();
		data.append('action', 'get_departure_answer');
		data.append('id', id);
		data.append('nonce', customVars.rest_nonce);

		fetch(customVars.ajax_url, {
			method: 'POST',
			credentials: 'same-origin',
			body: data,
		})
			.then((res) => {
				if (!res.ok) {
					throw new Error(`HTTP error: ${res.status}`);
				}
				return res.json();
			})
			.then((json) => {
				if (!json || !json.success || !json.data || !json.data.html) {
					throw new Error('Нет данных');
				}

				// Проверяем, не закрыл ли пользователь модалку, пока шёл запрос
				const currentModal = document.querySelector('.answer-modal.is-loading-modal');
				if (!currentModal) return;

				// Парсим пришедшую с сервера готовую модалку
				const temp = document.createElement('div');
				temp.innerHTML = json.data.html.trim();
				const fetchedModal = temp.firstElementChild;

				if (fetchedModal) {
					// Переносим специфичный класс (например, answer-modal-123) и заменяем содержимое .modal-content
					currentModal.className = fetchedModal.className + ' is-open';
					const fetchedContent = fetchedModal.querySelector('.modal-content');
					const currentContent = currentModal.querySelector('.modal-content');

					if (fetchedContent && currentContent) {
						currentContent.innerHTML = fetchedContent.innerHTML;
					}
				}
			})
			.catch((err) => {
				console.error(err);

				const currentModal = document.querySelector('.answer-modal.is-loading-modal');
				if (currentModal) {
					currentModal.classList.remove('is-loading-modal');
					const textBlock = currentModal.querySelector('.container-text-block');
					if (textBlock) {
						textBlock.classList.remove('modal-loader-wrap');
						textBlock.innerHTML = `<p class="modal-error">Не удалось загрузить материал. Попробуйте позже.</p>`;
					}
				}
			})
			.finally(() => {
				li.classList.remove('is-loading');
			});
	});


	let resendInterval = null;

	// Вспомогательная функция вывода статуса под кнопками
	function setSignStatus(container, text, type = 'error') {
		const footer = container.querySelector('.sign-modal__footer');
		if (!footer) return;

		let msgEl = footer.querySelector('.sign-status-msg');
		if (!msgEl) {
			msgEl = document.createElement('p');
			msgEl.className = 'sign-status-msg';
			footer.appendChild(msgEl);
		}

		msgEl.textContent = text;
		msgEl.classList.remove('is-error', 'is-success');
		if (text) {
			msgEl.classList.add(type === 'success' ? 'is-success' : 'is-error');
		}
	}

	// Таймер обратного отсчёта 60 сек для повторной отправки СМС
	function startResendTimer(resendBtn, seconds = 60) {
		if (!resendBtn) return;
		if (resendInterval) clearInterval(resendInterval);

		let remaining = seconds;
		resendBtn.disabled = true;
		resendBtn.textContent = `Отправить повторно (${remaining}с)`;

		resendInterval = setInterval(() => {
			remaining -= 1;

			// Если модалку закрыли — останавливаем таймер
			if (!document.body.contains(resendBtn)) {
				clearInterval(resendInterval);
				return;
			}

			if (remaining <= 0) {
				clearInterval(resendInterval);
				resendBtn.disabled = false;
				resendBtn.textContent = 'Отправить код повторно';
			} else {
				resendBtn.textContent = `Отправить повторно (${remaining}с)`;
			}
		}, 1000);
	}

	// Отправка запроса на генерацию и отправку СМС-кода
	async function requestSmsCode(container) {
		const sendBtn = container.querySelector('#send-sms-code-btn');
		const resendBtn = container.querySelector('#resend-sms-btn');
		const stepSend = container.querySelector('#sign-step-send');
		const stepVerify = container.querySelector('#sign-step-verify');
		const codeInput = container.querySelector('#sms-code-input');

		const deal_id = container.dataset.dealId || '';
		const pdf_url = container.querySelector('iframe')?.getAttribute('src')?.split('#')[0] || '';

		setSignStatus(container, '');
		if (sendBtn) {
			sendBtn.disabled = true;
			sendBtn.textContent = 'Отправляем код...';
		}
		if (resendBtn) {
			resendBtn.disabled = true;
		}

		try {
			const response = await fetch(REST_API + 'send-sign-code/', {
				method: 'POST',
				headers: {
					'Content-Type': 'application/json',
					'X-WP-Nonce': customVars.rest_nonce,
					'X-Requested-With': 'XMLHttpRequest',
				},
				body: JSON.stringify({ deal_id, pdf_url }),
			});

			const result = await response.json();

			if (!response.ok || !result.success) {
				throw new Error(result.message || 'Не удалось отправить СМС-код');
			}

			// Переключаем UI на Шаг Б (ввод кода)
			if (stepSend) stepSend.hidden = true;
			if (stepVerify) stepVerify.hidden = false;
			if (codeInput) {
				codeInput.value = '';
				codeInput.focus();
			}

			setSignStatus(container, result.message || 'Код отправлен на ваш номер телефона', 'success');
			startResendTimer(resendBtn, 60);
		} catch (err) {
			console.error('send-sign-code error:', err);
			setSignStatus(container, err.message || 'Ошибка при отправке СМС. Попробуйте позже.', 'error');

			if (sendBtn) {
				const agreeChecked = container.querySelector('#agree-contract')?.checked;
				sendBtn.disabled = !agreeChecked;
				sendBtn.textContent = 'Получить код по СМС';
			}
			if (resendBtn) {
				resendBtn.disabled = false;
			}
		}
	}

	// 1. Включение/выключение кнопки по чекбоксу
	document.addEventListener('change', function (e) {
		if (e.target.id !== 'agree-contract') return;

		const container = e.target.closest('.container-contract-block');
		if (!container) return;

		const sendBtn = container.querySelector('#send-sms-code-btn');
		const confirmBtn = container.querySelector('#confirm-sign-btn');

		if (sendBtn) sendBtn.disabled = !e.target.checked;
		if (confirmBtn) confirmBtn.disabled = !e.target.checked;
	});

	// 2. Разрешаем вводить только цифры в поле кода
	document.addEventListener('input', function (e) {
		if (e.target.id !== 'sms-code-input') return;
		e.target.value = e.target.value.replace(/\D/g, '');
	});

	// 3. Обработка кликов по кнопкам в модалке подписания
	document.addEventListener('click', async function (e) {
		const container = e.target.closest('.container-contract-block');
		if (!container) return;

		// Кнопка "Получить код по СМС" или "Отправить повторно"
		if (e.target.closest('#send-sms-code-btn') || e.target.closest('#resend-sms-btn')) {
			e.preventDefault();
			const agreeChecked = container.querySelector('#agree-contract')?.checked;
			if (!agreeChecked) {
				setSignStatus(container, 'Отметьте согласие с условиями договора', 'error');
				return;
			}
			await requestSmsCode(container);
			return;
		}

		// Кнопка "Подписать договор"
		const confirmBtn = e.target.closest('#confirm-sign-btn');
		if (confirmBtn) {
			e.preventDefault();

			const agreeChecked = container.querySelector('#agree-contract')?.checked;
			if (!agreeChecked) {
				setSignStatus(container, 'Отметьте согласие с условиями договора', 'error');
				return;
			}

			const codeInput = container.querySelector('#sms-code-input');
			const code = codeInput?.value.trim() || '';

			if (code.length < 4) {
				setSignStatus(container, 'Введите код из СМС', 'error');
				codeInput?.focus();
				return;
			}

			const deal_id = container.dataset.dealId || '';
			setSignStatus(container, '');
			confirmBtn.disabled = true;
			confirmBtn.textContent = 'Подписываем...';

			try {
				const response = await fetch(REST_API + 'verify-sign-code/', {
					method: 'POST',
					headers: {
						'Content-Type': 'application/json',
						'X-WP-Nonce': customVars.rest_nonce,
						'X-Requested-With': 'XMLHttpRequest',
					},
					body: JSON.stringify({ deal_id, code }),
				});

				const result = await response.json();

				if (!response.ok || !result.success) {
					throw new Error(result.message || 'Неверный код подтверждения');
				}


				// Успешное подписание!
				if (resendInterval) clearInterval(resendInterval);

				const footer = container.querySelector('.sign-modal__footer');
				if (footer) {
					footer.innerHTML = `<p class="sign-status-msg is-success">Договор успешно подписан простой электронной подписью!</p>`;
				}

				// Через 1.5 сек можно закрыть модалку или обновить карточку программы
				setTimeout(() => {
					const modal = container.closest('.modal');
					if (modal && typeof closeModal === 'function') {
						closeModal(modal);
					}

				}, 1500);

				const container_toggle_steps = ROOT.querySelector('.container-toggle-steps');
				container_toggle_steps.innerHTML = `${Molecules.endStep()}`;

			} catch (err) {
				console.error('verify-sign-code error:', err);
				setSignStatus(container, err.message || 'Неверный код. Попробуйте ещё раз.', 'error');
				confirmBtn.disabled = false;
				confirmBtn.textContent = 'Подписать договор';
			}
		}
	});


});