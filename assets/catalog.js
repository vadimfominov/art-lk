window.addEventListener('load', function () {

	const REST_API = customVars.rest_api;
	const RESERV = document.querySelector('.reserv-modal')
	const CREATE_RESERV = document.getElementById('create-reserv');

	const resultContentFilter = document.querySelector('.result-content-filter');
	const postsContainer = document.getElementById('filtered-posts-container');

	const programCheckboxes = document.querySelectorAll('.program-filter-item input[type="checkbox"]');
	const cityCheckboxes = document.querySelectorAll('.city-filter-item input[type="checkbox"]');
	const ageCheckboxes = document.querySelectorAll('.age-filter-item input[type="checkbox"]');
	const seasonCheckboxes = Array.from(document.querySelectorAll('.season-filter-item input[type="checkbox"]'));
	const shiftCheckboxes = document.querySelectorAll('.shift-filter-item input[type="checkbox"]');

	const iconFriend = `<svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
			<g clip-path="url(#clip0_2137_1002)">
				<path d="M5.8335 7.58396C6.08401 7.91887 6.40362 8.19599 6.77065 8.39651C7.13768 8.59704 7.54354 8.71628 7.96071 8.74616C8.37788 8.77604 8.79659 8.71584 9.18845 8.56967C9.58031 8.42349 9.93615 8.19475 10.2318 7.89896L11.9818 6.14896C12.5131 5.59887 12.8071 4.86212 12.8005 4.09738C12.7938 3.33264 12.4871 2.6011 11.9463 2.06033C11.4055 1.51955 10.674 1.21281 9.90925 1.20616C9.14451 1.19952 8.40775 1.4935 7.85766 2.0248L6.85433 3.0223" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
				<path d="M8.16654 6.41672C7.91602 6.08181 7.59641 5.80469 7.22938 5.60417C6.86236 5.40364 6.45649 5.2844 6.03933 5.25452C5.62216 5.22465 5.20345 5.28484 4.81159 5.43101C4.41973 5.57719 4.06389 5.80593 3.76821 6.10172L2.01821 7.85172C1.48691 8.40181 1.19293 9.13856 1.19957 9.9033C1.20622 10.668 1.51296 11.3996 2.05373 11.9404C2.59451 12.4811 3.32604 12.7879 4.09079 12.7945C4.85553 12.8012 5.59228 12.5072 6.14237 11.9759L7.13987 10.9784" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
			</g>
			<defs>
				<clipPath id="clip0_2137_1002">
					<rect width="14" height="14" fill="white" />
				</clipPath>
			</defs>
		</svg>`;

	const userBoy = `<svg width="44" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
					<g clip-path="url(#clip0_2076_577)">
						<rect width="44" height="44" rx="5" fill="#F5F5F7" />
						<path d="M9.47571 44.1165C9.47571 38.8738 12.6796 34.6505 17.9223 33.0486H26.0777C31.3204 34.6505 34.5243 38.8738 34.5243 44.1165H9.47571Z" fill="#30A933" />
						<path d="M9.47571 44.1165C9.47571 38.8738 12.6796 34.6505 17.9223 33.0486H20.5437C17.1942 35.9612 17.1942 40.3301 17.9223 44.1165H9.47571Z" fill="#268C2A" />
						<path d="M22 43.534C17.6311 40.4757 16.7573 38.1456 18.7962 37.1262C20.3981 36.4709 21.5631 37.2719 22 38.2913C22.4369 37.2719 23.602 36.4709 25.2039 37.1262C27.2428 38.1456 26.369 40.4757 22 43.534Z" fill="#F5F5F7" />
						<path d="M22 43.534C17.6311 40.4757 16.7573 38.1456 18.7962 37.1262C20.3981 36.4709 21.5631 37.2719 22 38.2913C21.4175 39.602 21.4175 41.6408 22 43.534Z" fill="#DDDDDD" />
						<path d="M7.87377 23C7.58251 15.5728 11.2233 11.0583 15.5922 9.60194L17.3398 11.6408L19.5243 8L22.1456 11.3495L25.3495 8.43689L27.3883 11.0583L28.9903 9.60194C33.3592 11.3495 36.4175 16.301 36.1262 23H7.87377Z" fill="#B5653A" />
						<path d="M10.0583 28.2427C11.7473 28.2427 13.1165 26.8735 13.1165 25.1845C13.1165 23.4954 11.7473 22.1262 10.0583 22.1262C8.36923 22.1262 7 23.4954 7 25.1845C7 26.8735 8.36923 28.2427 10.0583 28.2427Z" fill="#F9B8A8" />
						<path d="M33.9417 28.2427C35.6308 28.2427 37 26.8735 37 25.1845C37 23.4954 35.6308 22.1262 33.9417 22.1262C32.2527 22.1262 30.8835 23.4954 30.8835 25.1845C30.8835 26.8735 32.2527 28.2427 33.9417 28.2427Z" fill="#FFCBBD" />
						<path d="M10.3495 24.6021C10.3495 19.2138 13.699 17.0293 22 17.0293C30.3009 17.0293 33.6505 19.2138 33.6505 24.6021C33.6505 31.0099 28.8446 35.2332 22 35.2332C15.1553 35.2332 10.3495 31.0099 10.3495 24.6021Z" fill="#FFDDD0" />
						<path d="M10.3495 24.602C10.3495 19.2136 13.699 17.0291 18.2136 17.1748C15.7378 21.6893 17.0485 31.301 25.4951 34.9418C24.3301 35.1602 23.165 35.233 22 35.233C15.1553 35.233 10.3495 31.0097 10.3495 24.602Z" fill="#FFC8BA" />
						<path d="M12.0971 19.6506C11.2233 14.4079 15.0097 9.89332 22 9.31079C28.9903 9.89332 32.7767 14.4079 31.9029 19.6506C29.7184 17.7574 27.534 17.1749 25.3495 18.7768C23.165 20.0875 20.1068 19.9419 18.0679 18.4855C16.1747 17.1749 13.9903 17.7574 12.0971 19.6506Z" fill="#C97A4B" />
						<path d="M12.0971 19.6506C11.2233 14.4079 14.2816 10.6215 18.3592 9.60205C16.1748 12.6603 16.3204 16.3011 18.2136 18.4855C16.1748 17.1749 13.9903 17.7574 12.0971 19.6506Z" fill="#B5653A" />
						<path d="M17.8495 23.9831C17.8495 23.6815 17.605 23.437 17.3034 23.437C17.0018 23.437 16.7573 23.6815 16.7573 23.9831V25.0754C16.7573 25.377 17.0018 25.6215 17.3034 25.6215C17.605 25.6215 17.8495 25.377 17.8495 25.0754V23.9831Z" fill="#4A5360" />
						<path d="M27.3156 23.9831C27.3156 23.6815 27.0711 23.437 26.7694 23.437C26.4678 23.437 26.2233 23.6815 26.2233 23.9831V25.0754C26.2233 25.377 26.4678 25.6215 26.7694 25.6215C27.0711 25.6215 27.3156 25.377 27.3156 25.0754V23.9831Z" fill="#4A5360" />
						<path d="M20.2524 25.9126C21.4175 26.8835 22.5825 26.8835 23.7476 25.9126" stroke-width="0.728155" stroke-linecap="round" stroke="#4A5360" />
						<path d="M15.7379 28.8252C17.065 28.8252 18.1408 28.0428 18.1408 27.0777C18.1408 26.1125 17.065 25.3301 15.7379 25.3301C14.4108 25.3301 13.335 26.1125 13.335 27.0777C13.335 28.0428 14.4108 28.8252 15.7379 28.8252Z" fill="#FF9EAA" />
						<path d="M28.2622 28.8252C29.5893 28.8252 30.6651 28.0428 30.6651 27.0777C30.6651 26.1125 29.5893 25.3301 28.2622 25.3301C26.9351 25.3301 25.8593 26.1125 25.8593 27.0777C25.8593 28.0428 26.9351 28.8252 28.2622 28.8252Z" fill="#FF9EAA" />
					</g>
					<defs>
						<clipPath id="clip0_2076_577">
							<rect width="44" height="44" rx="5" fill="white" />
						</clipPath>
					</defs>
				</svg>`;

	const userGirl = `<svg width="44" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
				<rect width="44" height="44" rx="5" fill="#F5F5F7"/>
				<path d="M9.66952 36.6271C11.2842 36.6271 12.5932 34.749 12.5932 32.4322C12.5932 30.1154 11.2842 28.2373 9.66952 28.2373C8.05479 28.2373 6.74579 30.1154 6.74579 32.4322C6.74579 34.749 8.05479 36.6271 9.66952 36.6271Z" fill="#63392A"/>
				<path d="M34.3305 36.6271C35.9453 36.6271 37.2543 34.749 37.2543 32.4322C37.2543 30.1154 35.9453 28.2373 34.3305 28.2373C32.7158 28.2373 31.4068 30.1154 31.4068 32.4322C31.4068 34.749 32.7158 36.6271 34.3305 36.6271Z" fill="#7A4A33"/>
				<path d="M10.1779 27.3475C9.79659 19.0847 13.9915 14 22 14C30.0085 14 34.2034 19.0847 33.822 27.3475L34.0762 34.339C29.8813 36.3729 14.1186 36.3729 9.92371 34.339L10.1779 27.3475Z" fill="#7A4A33"/>
				<path d="M10.1779 27.3475C9.79659 19.0847 13.9915 14 22 14L20.983 15.9068C16.5339 17.178 14.6271 21.6271 15.2627 32.4322C13.3559 33.7034 11.4491 34.2119 9.92371 34.339L10.1779 27.3475Z" fill="#63392A"/>
				<path d="M11.0678 43.9999C11.0678 39.4236 13.8644 35.7372 18.4407 34.3389H25.5593C30.1356 35.7372 32.9322 39.4236 32.9322 43.9999H11.0678Z" fill="#7B8BFF"/>
				<path d="M11.0678 43.9999C11.0678 39.4236 13.8644 35.7372 18.4407 34.3389H20.7288C17.8051 36.8812 17.8051 40.6948 18.4407 43.9999H11.0678Z" fill="#6574E8"/>
				<path d="M22 43.4915C18.1864 40.822 17.4237 38.7881 19.2034 37.8982C20.6017 37.3262 21.6186 38.0254 22 38.9152C22.3814 38.0254 23.3983 37.3262 24.7966 37.8982C26.5763 38.7881 25.8136 40.822 22 43.4915Z" fill="#F5F5F7"/>
				<path d="M22 43.4915C18.1864 40.822 17.4237 38.7881 19.2034 37.8982C20.6017 37.3262 21.6186 38.0254 22 38.9152C21.4915 40.0593 21.4915 41.8389 22 43.4915Z" fill="#DDDDDD"/>
				<path d="M11.8305 30.2712C13.1644 30.2712 14.2458 29.1898 14.2458 27.8559C14.2458 26.522 13.1644 25.4407 11.8305 25.4407C10.4966 25.4407 9.41528 26.522 9.41528 27.8559C9.41528 29.1898 10.4966 30.2712 11.8305 30.2712Z" fill="#F9B8A8"/>
				<path d="M32.1695 30.2712C33.5034 30.2712 34.5847 29.1898 34.5847 27.8559C34.5847 26.522 33.5034 25.4407 32.1695 25.4407C30.8356 25.4407 29.7542 26.522 29.7542 27.8559C29.7542 29.1898 30.8356 30.2712 32.1695 30.2712Z" fill="#FFCBBD"/>
				<path d="M12.0847 27.0932C12.0847 22.2627 15.0084 20.356 22 20.356C28.9915 20.356 31.9152 22.2627 31.9152 27.0932C31.9152 32.6865 27.8474 36.3729 22 36.3729C16.1525 36.3729 12.0847 32.6865 12.0847 27.0932Z" fill="#FFDDD0"/>
				<path d="M12.0847 27.0932C12.0847 22.2626 15.0084 20.3559 18.6949 20.483C16.661 24.4237 17.8051 32.9406 25.0508 36.1186C24.0339 36.3093 23.0169 36.3728 22 36.3728C16.1525 36.3728 12.0847 32.6864 12.0847 27.0932Z" fill="#FFC8BA"/>
				<path d="M12.339 25.0592C11.5763 18.4491 15.2627 14.6355 22 14.6355C28.7373 14.6355 32.4238 18.4491 31.661 25.0592C29.8814 22.644 26.7034 20.9914 24.5424 18.9575C22.7627 20.9914 17.8051 23.0253 12.339 25.0592Z" fill="#7A4A33"/>
				<path d="M12.339 25.0592C11.5763 18.4491 14.6271 15.144 19.0763 14.6355C16.5339 17.8135 17.8051 20.9914 19.5848 22.1355C17.1695 23.2796 14.6271 24.1694 12.339 25.0592Z" fill="#63392A"/>
				<path d="M28.1017 16.5424L24.7966 14.5085C24.4576 15.695 24.4576 17.0085 24.7966 18.4492L28.1017 16.5424Z" fill="#D63D3D"/>
				<path d="M28.1017 16.5424L31.4068 14.5085C31.7458 15.695 31.7458 17.0085 31.4068 18.4492L28.1017 16.5424Z" fill="#E94E4E"/>
				<path d="M28.1017 17.4956C28.6282 17.4956 29.0551 17.0688 29.0551 16.5423C29.0551 16.0157 28.6282 15.5889 28.1017 15.5889C27.5752 15.5889 27.1483 16.0157 27.1483 16.5423C27.1483 17.0688 27.5752 17.4956 28.1017 17.4956Z" fill="#E94E4E"/>
				<path d="M18.3771 26.6801C18.3771 26.4168 18.1637 26.2034 17.9004 26.2034C17.6371 26.2034 17.4237 26.4168 17.4237 26.6801V27.6335C17.4237 27.8967 17.6371 28.1101 17.9004 28.1101C18.1637 28.1101 18.3771 27.8967 18.3771 27.6335V26.6801Z" fill="#4A5360"/>
				<path d="M26.6399 26.6801C26.6399 26.4168 26.4264 26.2034 26.1632 26.2034C25.8999 26.2034 25.6865 26.4168 25.6865 26.6801V27.6335C25.6865 27.8967 25.8999 28.1101 26.1632 28.1101C26.4264 28.1101 26.6399 27.8967 26.6399 27.6335V26.6801Z" fill="#4A5360"/>
				<path d="M20.4745 28.4915C21.4915 29.3389 22.5084 29.3389 23.5254 28.4915" stroke-width="0.859375" stroke-linecap="round" stroke="#4A5360"/>
				<path d="M16.5339 31.034C17.6923 31.034 18.6314 30.351 18.6314 29.5086C18.6314 28.6661 17.6923 27.9832 16.5339 27.9832C15.3755 27.9832 14.4365 28.6661 14.4365 29.5086C14.4365 30.351 15.3755 31.034 16.5339 31.034Z" fill="#FF9EAA"/>
				<path d="M27.4661 31.034C28.6245 31.034 29.5636 30.351 29.5636 29.5086C29.5636 28.6661 28.6245 27.9832 27.4661 27.9832C26.3077 27.9832 25.3687 28.6661 25.3687 29.5086C25.3687 30.351 26.3077 31.034 27.4661 31.034Z" fill="#FF9EAA"/>
			</svg>`;

	function showLoginMessage(message, beforeEl, type = 'error') {
		// Удаляем предыдущее сообщение, если оно уже есть, 
		// чтобы не было конфликтов, если пользователь нажал кнопку несколько раз подряд
		const existing = beforeEl.parentNode.querySelector('.login-message');
		if (existing) {
			existing.remove();
		}

		// Создаем элемент
		const span = document.createElement('span');
		span.className = `login-message ${type}`;
		span.textContent = message;

		// Вставляем перед элементом
		beforeEl.parentNode.insertBefore(span, beforeEl);

		// Удаляем сообщение через 5 секунды (5000 мс)
		setTimeout(() => {
			if (span.parentNode) {
				span.style.opacity = '0'; // Делаем прозрачным
				// Удаляем из DOM только после завершения анимации (0.3с = 300мс)
				setTimeout(() => span.remove(), 300);
			}
		}, 5000);
	}

	// Создаем прелоадер
	function createPreloader() {
		const preloader = document.createElement('div');
		preloader.id = 'preloader';
		preloader.className = 'preloader';

		const spinner = document.createElement('div');
		spinner.className = 'spinner';

		preloader.appendChild(spinner);
		// Добавляем прелоадер в начало контейнера
		resultContentFilter?.insertBefore(preloader, resultContentFilter.firstChild);

		return preloader;
	}

	// Создаем прелоадер при загрузке скрипта
	const preloader = createPreloader();

	// Функции для показа и скрытия прелоадера
	function showPreloader() {
		preloader.style.display = 'flex';
		postsContainer && (postsContainer.style.minHeight = '200px');
	}

	function hidePreloader() {
		preloader.style.display = 'none';
		postsContainer && (postsContainer.style.minHeight = ''); // Сбрасываем минимальную высоту
	}

	// Константы
	const POSTS_PER_PAGE = 3;
	let allFilteredPosts = [];
	let allPosts = [];

	function formatDateForBitrix(dateString) {
		// 1. Разбиваем строку по разделителю " — " (пробел, длинное тире, пробел)
		const parts = dateString.split(' — ');

		// Если формат неожиданный и разделителя нет, возвращаем пустую строку
		if (parts.length !== 2) return '';

		// 2. Берем первую дату (03.01) и разбиваем по точке
		const startDate = parts[0].split('.'); // ['03', '01']

		// 3. Берем вторую дату (10.01.27) и разбиваем по точке
		const endDate = parts[1].split('.'); // ['10', '01', '27']

		// 4. Формируем результат: Год (из конца) - Месяц - День (из начала)
		const year = endDate[2];  // 27
		const month = startDate[1]; // 01
		const day = startDate[0]; // 03

		return `${year}-${month}-${day}`; // Результат: 27-01-03
	}

	// Делаю запрос за всеми карточками START
	const fetchAllPosts = async () => {
		const params = new URLSearchParams(window.location.search);
		const sales = params.has('sales') ? params.get('sales') : 'sales';
		const code = window.PRESELECTED_CARD_ID ?? 0;
		const userClub = window.CLUB?.user_club ?? '';

		const query = new URLSearchParams({
			user_club: userClub,
			sales: sales ?? ''
		});

		const url = `${customVars.root}get/all/posts/${encodeURIComponent(code)}?${query}`;

		showPreloader();

		try {
			const responses = await fetch(url, {
				headers: {
					'Content-Type': 'application/json'
				}
			});
			const data = await responses.json();

			allPosts = Object.values(data).flat();

			if (code !== 0) {

				const post = allPosts[0];

				const colorClass = post.type;
				const cardId = post.id;
				let dateRange = post.content.dateRange;

				window.TYPE = post.type;
				window.BLOG_ID = post.blog_id;
				window.TITLE_FORM = post.content.postTypeName + ': ' + post.title;
				window.TITLE_PRODUCT = post.title;
				window.DATE_START = formatDateForBitrix(dateRange);

				const CLASS_BY_TYPE = {
					'parent-wednesdays': 'wp-block-fv-filter-section-skills',
					'career-camp': 'wp-block-fv-filter-section',
					'travel-by-city': 'wp-block-fv-filter-section',
					'skills-courses': 'wp-block-fv-filter-section-skills',
					'skills-academy': 'wp-block-fv-filter-section',
					'art-community': 'wp-block-fv-filter-section',
				};

				const need_class = CLASS_BY_TYPE[post.type] ?? '';
				const rendered_card = post.content.rendered_card;
				// Заменяем текст "Оставить заявку" на "Забронировать место" ТОЛЬКО внутри тега button
				// rendered_card = rendered_card.replace(
				// 	/(<button[^>]*class="[^"]*leave-application[^"]*"[^>]*>)(.*?)(<\/button>)/gi,
				// 	'$1Забронировать место$3'
				// );
				const rendered_price = post.content.rendered_price ? post.content.rendered_price : '';

				// Создаем модальное окно
				const modalWrapper = document.createElement('div');
				modalWrapper.className = `modal-wrapper modal-card ${need_class}`;
				modalWrapper.innerHTML = `<div class="modal-content ${colorClass} ${cardId}">
						${rendered_card}
						${rendered_price}
					</div>`;

				const buyOrder = modalWrapper.querySelector('.buy-order');
				if (buyOrder) {
					const sliderMerch = modalWrapper.querySelector('.gallery-slider-merch');
					if (!!sliderMerch) {

						const imagePromises = Array.from(sliderMerch.querySelectorAll('img')).map(img => {
							return new Promise((resolve, reject) => {
								img.onload = resolve;
								img.onerror = reject;
							});
						});

						Promise.all(imagePromises)
							.then(() => {
								// modalWrapper.querySelector('.slider-preloader').remove();
								if (!!sliderMerch) {
									initializeSlider('gallery-slider-merch', 1);
								}
							})
							.catch(error => {
								console.error('Ошибка загрузки изображений:', error);
								// modalWrapper.querySelector('.slider-preloader').innerHTML = '<p>Не удалось загрузить изображения.</p>';
							});


					}
					modalWrapper.querySelector('.buy-order').dataset.id = 0 + cardId
				}

				// Добавляем стили для анимации
				modalWrapper.style.opacity = '0';
				modalWrapper.style.transition = 'opacity 0.3s ease';
				modalWrapper.style.zIndex = '999';
				document.body.appendChild(modalWrapper);

				const randomPosts = modalWrapper?.querySelector('#random-posts-container')
				randomPosts?.setAttribute('data-current-post-id', cardId);

				// Запускаем анимацию появления
				setTimeout(() => {
					modalWrapper.style.opacity = '1';
					document.querySelector('body').classList.add('overflow-modal');
				}, 10);

				// Получаем предыдущий элемент
				const previousElement = modalWrapper.previousElementSibling;
				if (previousElement) {
					previousElement.style.opacity = '0';
					setTimeout(() => {
						previousElement.remove();
					}, 300);
				}

			} else {
				renderCatalog(allPosts, 1);
			}
		} catch (error) {
			console.error('Error fetching posts:', error);

		} finally {
			hidePreloader()
		}
	};

	fetchAllPosts();
	// Делаю запрос за всеми карточками START

	// Достаю 4 рандомные карточки для страницы лагеря START
	const observer = new MutationObserver((mutations) => {
		mutations.forEach((mutation) => {
			if (mutation.type === 'childList') {
				const randomPostsContainer = document.getElementById('random-posts-container');
				if (randomPostsContainer && !randomPostsContainer.dataset.loaded) {
					loadRandomPosts(randomPostsContainer);
					randomPostsContainer.dataset.loaded = 'true';
				}
			}
		});
	});

	observer.observe(document.body, { childList: true, subtree: true });

	function loadRandomPosts(container) {

		// Текущий пост
		const currentPostId = container.dataset.currentPostId;
		const filteredPosts = allPosts.filter(post => post.id !== parseInt(currentPostId));
		const resultFilteredPosts = filteredPosts.filter(post => post.inPlace);
		const randomPosts = (resultFilteredPosts.length > 4) ? getRandomElements(resultFilteredPosts, 4) : resultFilteredPosts;

		const html = randomPosts.map(post => generateCardHTML(post)).join('');

		// Вставляем HTML в контейнер
		container.innerHTML = html;

	}

	// Функция для выбора случайных элементов из массива
	function getRandomElements(array, count) {
		const shuffled = array.sort(() => 0.5 - Math.random());
		return shuffled.slice(0, count);
	}
	// Достаю 4 рандомные карточки для страницы лагеря START


	const filterPosts = () => {
		// Собираем те программы, которые ВЫКЛЮЧЕНЫ
		const hiddenPrograms = Array.from(programCheckboxes)
			.filter(checkbox => !checkbox.checked) // <--- Ищем только НЕнажатые
			.map(checkbox => checkbox.dataset.program);

		const selectedCity = [...new Set(Array.from(cityCheckboxes)
			.filter(checkbox => checkbox.checked)
			.map(checkbox => checkbox.dataset.city === 'all' ? 'all' : checkbox.dataset.city?.split(',').map(city => city))
			.flat())];

		const selectedAges = [...new Set(Array.from(ageCheckboxes)
			.filter(checkbox => checkbox.checked)
			.map(checkbox => checkbox.dataset.age === 'all' ? 'all' : checkbox.dataset.age?.split(',').map(age => age))
			.flat())];

		const selectedSeason = [...new Set(Array.from(seasonCheckboxes)
			.filter(checkbox => checkbox.checked)
			.map(checkbox => checkbox.dataset.season))];

		const selectedShift = [...new Set(Array.from(shiftCheckboxes)
			.filter(checkbox => checkbox.checked)
			.map(checkbox => checkbox.dataset.shift === 'all' ? 'all' : checkbox.dataset.shift))];

		const activeFilters = {
			hiddenPrograms: hiddenPrograms, // <--- Передаем список того, что СКРЫТЬ
			city: selectedCity,
			ages: selectedAges,
			season: selectedSeason,
			shift: selectedShift
		};

		const filteredPosts = filterCardsOnClient(allPosts, activeFilters);
		renderCatalog(filteredPosts, 1);
	};

	function filterCardsOnClient(posts, filters) {

		return posts.filter(post => {

			// --- 1. Фильтр по программам (по типу записи) ---
			if (filters.hiddenPrograms && filters.hiddenPrograms.length > 0) {
				// Если тип карточки находится в списке "скрытых" — выкидываем её
				if (filters.hiddenPrograms.includes(post.type)) {
					return false;
				}
			}

			// --- 2. Фильтр по городам ---
			if (filters.city && filters.city.length > 0) {
				// Если выбран "all", пропускаем проверку
				if (!filters.city.includes('all')) {
					const postCity = post.selected_city || post.selected_place || '';
					// Проверяем, есть ли выбранный город в карточке
					const hasCity = filters.city.some(city => postCity.includes(city));
					if (!hasCity) return false;
				}
			}

			// --- 3. Фильтр по возрасту ---
			if (filters.ages && filters.ages.length > 0) {
				if (!filters.ages.includes('all')) {
					const cardAges = post.selected_ages || []; // Массив возрастов из карточки [12, 13, 14]
					// Проверяем, есть ли хотя бы один выбранный возраст в карточке
					const hasAge = filters.ages.some(age => cardAges.includes(parseInt(age)));
					if (!hasAge) return false;
				}
			}

			// --- 4. Фильтр по сезону ---
			if (filters.season && filters.season.length > 0) {
				if (!filters.season.includes('all')) {
					if (!filters.season.includes(post.selected_season)) return false;
				}
			}

			// --- 5. Фильтр по смене ---
			if (filters.shift && filters.shift.length > 0) {
				if (!filters.shift.includes('all')) {
					// В карточке selected_shift может быть массивом (из ACF) или строкой
					const cardShift = Array.isArray(post.selected_shift) ? post.selected_shift : [post.selected_shift];
					// Проверяем, есть ли выбранная смена в карточке
					const hasShift = filters.shift.some(shift => cardShift.includes(shift));
					if (!hasShift) return false;
				}
			}

			// Если карточка прошла все проверки, оставляем её
			return true;
		});
	}

	/**
	 * Главная функция, которая запускает процесс отрисовки.
	 * Вызывайте её при загрузке страницы или при изменении фильтров.
	 */
	function renderCatalog(posts, page = 1) {
		const postsContainer = document.getElementById('filtered-posts-container');
		const pagination = document.getElementById('pagination');

		// Сохраняем посты в глобальную переменную, чтобы пагинация могла их переиспользовать
		allFilteredPosts = posts;

		// Если ничего не найдено
		if (!posts.length) {
			if (postsContainer) {
				postsContainer.innerHTML = `<div class="no-content">
                <p>По заданным фильтрам ничего не найдено. <br>Попробуйте изменить критерий поиска.</p>
            </div>`;
			}
			if (pagination) pagination.innerHTML = '';
			return;
		}

		// 1. Отрисовываем карточки для текущей страницы
		renderPosts(posts, page, postsContainer);

		// 2. Отрисовываем кнопки пагинации
		renderPagination(posts.length, page, pagination);
	}

	function renderPosts(posts, page, container) {
		if (!container) return;

		const startIndex = (page - 1) * POSTS_PER_PAGE;
		const endIndex = startIndex + POSTS_PER_PAGE;
		const postsToShow = posts.slice(startIndex, endIndex);

		// Генерируем HTML для каждой карточки
		const html = postsToShow.map(post => generateCardHTML(post)).join('');

		container.innerHTML = html;
	}

	// Вспомогательная функция для генерации HTML ОДНОЙ карточки
	function generateCardHTML(post) {
		const {
			content: {
				postTypeName,
				dateRange,
				selectedAges,
				selectedSize,
				daysCount,
				price,
			},
			id,
			type,
			title,
			bgImage,
			selected_shift,
			selected_place,
			selected_city,
			selected_days,
			inPlace,
			placeTitle,
			titleCount,
			inMask
		} = post;

		const classPlace = inPlace ? 'green' : 'red';
		const titlePlace = inPlace ? 'Оставить заявку' : 'Мест нет — запись в резерв';

		// Очищенные данные для вывода
		let cleanPrice = price?.replace(/<[^>]*>/g, '').trim();
		let cleanTitle = title?.replace(/<(?!\/?br\s*\/?>)[^>]+>/gi, '').trim();

		const renderBookBtn = (datestart = '', daterange = '') => `
			<button 
					class="modal-form ${classPlace}"
					data-titleform="${postTypeName}: ${cleanTitle}"
					data-titleproduct="${cleanTitle}"
					data-referer="${window.location.href}"
					data-datestart="${datestart}"
					data-daterange="${daterange}"
			>${titlePlace}</button>
		`;

		// Генератор кнопки "Подробнее"
		const renderMoreBtn = (datestart = '', daterange = '') => `
			<button 
					class="more ${classPlace}"
					data-titleform="${postTypeName}: ${cleanTitle}"
					data-titleproduct="${cleanTitle}"
					data-referer="${window.location.href}"
					data-datestart="${datestart}"
					data-daterange="${daterange}"
			>Подробнее ${iconArray}</button>
		`;

		// Кнопка "Пригласить друга" (не зависит от данных)
		const renderInviteBtn = (id = '') => `
			<button type="button" class="invite-friend-btn" data-id="${id}">
				${iconFriend} Пригласить друга
			</button>
		`;

		// ==========================================
		// РЕНДЕР КАРТОЧЕК ПО ТИПАМ
		// ==========================================

		// === 2. ПРОФТЕСТИРОВАНИЕ ===
		if (type === 'proficiency-testing') {
			const placeCard = selected_days.length > 0 ? selected_days + '<br>' : '';

			// Для профтестирования текст кнопки всегда "Записаться", поэтому делаем отдельную кнопку
			const btnBook = `
            <button class="modal-form green" data-titleform="${title}" data-titleproduct="${title}" data-referer="${window.location.href}" data-datestart="">Записаться</button>
        `;
			const btnMore = `
            <button class="more green" data-titleform="${title}" data-titleproduct="${title}" data-referer="${window.location.href}" data-datestart="">Подробнее ${iconArray}</button>
        `;

			return `
				<div class="item-card card-${id} ${type}">
						<div class="top-item-section item-section">
							<span class="place-card">${placeCard}${selected_place}</span>
							<div class="title-card">${title}</div>
							<p class="subtitle-card">${selected_shift}</p>
						</div>
						<div class="bottom-item-section item-section">
							<div class="price-card">${price}</div>
							${btnBook}
							${btnMore}
							${renderInviteBtn()}
						</div>
				</div>`;
		}

		// === 3. РОДИТЕЛЬСКАЯ СРЕДА ===
		if (type === 'parent-wednesdays') {
			return `
			<div class="item-card card-${id} ${type}">
					<div class="top-item-section item-section">
						<span class="label-card">${postTypeName}</span>
						<span class="place-card"></span>
						<div class="title-card">${cleanTitle}</div>
						<div class="ages-card place-card">${selected_days}</div>
					</div>
					<div class="bottom-item-section item-section">
						<div class="days-card">${daysCount}</div>
						<div class="price-card">${cleanPrice ? cleanPrice : ''}</div>
						${renderBookBtn(selected_days)}
						${renderMoreBtn(selected_days)}
						${renderInviteBtn()}
					</div>
			</div>`;
		}

		// === 4. КУРСЫ НАВЫКОВ ===
		if (type === 'skills-courses') {
			const datestart = typeof formatDateSkills === 'function' ? formatDateSkills(dateRange) : dateRange;
			return `
			<div class="item-card card-${id} ${type}">
					<div class="top-item-section item-section">
						<span class="label-card">${postTypeName}</span>
						<span class="place-card">${selected_days}</span>
						<div class="title-card">${cleanTitle}</div>
						<div class="ages-card">(${selectedAges})</div>
					</div>
					<div class="bottom-item-section item-section">
						<div class="days-card">${titleCount}</div>
						<div class="price-card">${cleanPrice ? cleanPrice : ''}</div>
						${renderBookBtn(datestart)}
						${renderMoreBtn(datestart)}
						${renderInviteBtn()}
					</div>
			</div>`;
		}

		// === 5.1 УЗНАЙ ГОРОД (travel-by-city) ===
		if (type === 'travel-by-city') {
			const currentDate = typeof formatDateRange === 'function' ? formatDateRange(dateRange) : dateRange;
			return `
			<div class="item-card card-${id} ${type}">
					<div class="top-item-section item-section">
						<span class="label-card">${postTypeName}</span>
						<span class="place-card">${dateRange}</span>
						<div class="title-card">${cleanTitle}</div>
						<div class="ages-card">(${selectedAges})</div>
					</div>
					<div class="bottom-item-section item-section">
						<div class="days-card">${daysCount}</div>
						<div class="price-card">${cleanPrice ? cleanPrice : ''}</div>
						${renderBookBtn(currentDate, dateRange)}
						${renderMoreBtn(currentDate, dateRange)}
						${renderInviteBtn()}
					</div>
			</div>`;
		}

		// === 5.2 ПСИХОЛОГИ (psychologist) ===
		if (type === 'psychologist') {
			return `
			<div class="item-card card-${id} ${type}">
					<div class="top-item-section item-section">
						<span class="place-card">${placeTitle ? 'Место проведения — ' + placeTitle : ''}</span>
						<div class="title-card">${cleanTitle}</div>
					</div>
					<div class="bottom-item-section item-section">
						<div class="price-card">${cleanPrice ? cleanPrice : ''}</div>
						${renderBookBtn('')}
						${renderInviteBtn()}
					</div>
			</div>`;
		}

		// === 5.3 ЛАГЕРЯ И ПРОЧЕЕ (по умолчанию) ===
		const shift = selected_shift ? `(${selected_shift})` : '';
		const ages = selectedAges === 'родители - родители лет' ? 'родители' : selectedAges;
		const currentDate = typeof formatDateRange === 'function' ? formatDateRange(dateRange) : dateRange;
		const placeCard = selected_city && selected_city.length > 0 ? selected_city : selected_place;
		const updateType = inMask ? 'art-community' : type;
		const updatePostTypeName = inMask ? 'Сообщество подростков' : postTypeName;
		const link = customVars.site_url + 'catalog/' + '?id=' + id;

		return `
			<div class="item-card card-${id} ${updateType}">
				<div class="top-item-section item-section">
					<span class="label-card">${updatePostTypeName}</span>
					<span class="date-card">${dateRange} ${shift}</span>
					<span class="place-card">${placeCard}</span>
					<div class="title-card">${cleanTitle}</div>
					<div class="ages-card">(${ages})</div>
				</div>
				<div class="bottom-item-section item-section" data-daterange="${dateRange}">
					<div class="days-card">${daysCount}</div>
					<div class="price-card">${cleanPrice ? cleanPrice : ''}</div>
					${renderBookBtn(currentDate, dateRange)}
					${renderMoreBtn(currentDate, dateRange)}
					${renderInviteBtn(id)}
				</div>
			</div>`;
	}

	function renderPagination(totalPosts, currentPage, paginationContainer) {
		if (!paginationContainer) return;

		const totalPages = Math.ceil(totalPosts / POSTS_PER_PAGE);
		paginationContainer.innerHTML = '';

		// Если страница всего одна — пагинацию не рисуем
		if (totalPages <= 1) return;

		const iconForPagination = `<svg width="13" height="10" viewBox="0 0 19 10" fill="none" xmlns="http://www.w3.org/2000/svg">
				<path d="M1 4.40488C0.671325 4.40488 0.404881 4.67132 0.404881 5C0.404881 5.32868 0.671325 5.59512 1 5.59512V4.40488ZM18.4208 5.42081C18.6532 5.1884 18.6532 4.8116 18.4208 4.57919L14.6335 0.791873C14.4011 0.559465 14.0243 0.559465 13.7919 0.791873C13.5595 1.02428 13.5595 1.40109 13.7919 1.6335L17.1584 5L13.7919 8.3665C13.5595 8.59891 13.5595 8.97572 13.7919 9.20813C14.0243 9.44054 14.4011 9.44054 14.6335 9.20813L18.4208 5.42081ZM1 5.59512H18V4.40488H1V5.59512Z" fill="#30A933"/>
				</svg>`;

		// --- Стрелка ВЛЕВО ---
		if (currentPage > 1) {
			const prevButton = document.createElement('button');
			prevButton.innerHTML = `<span class="pagination-arrow-left">${iconForPagination}</span>`;
			prevButton.addEventListener('click', () => {
				// ВАЖНО: вызываем глобальную функцию рендера, передавая сохраненные посты и новую страницу
				renderCatalog(allFilteredPosts, currentPage - 1);
			});
			paginationContainer.appendChild(prevButton);
		}

		// --- НОМЕРА СТРАНИЦ ---
		if (totalPages <= 5) {
			for (let i = 1; i <= totalPages; i++) {
				createPageButton(i, currentPage, paginationContainer);
			}
		} else {
			if (currentPage > 3) {
				createPageButton(1, currentPage, paginationContainer);
				createEllipsis(paginationContainer);
			}

			const startPage = Math.max(1, currentPage - 2);
			const endPage = Math.min(totalPages, currentPage + 2);

			for (let i = startPage; i <= endPage; i++) {
				createPageButton(i, currentPage, paginationContainer);
			}

			if (currentPage < totalPages - 2) {
				createEllipsis(paginationContainer);
				createPageButton(totalPages, currentPage, paginationContainer);
			}
		}

		// --- Стрелка ВПРАВО ---
		if (currentPage < totalPages) {
			const nextButton = document.createElement('button');
			nextButton.innerHTML = `<span class="pagination-arrow-right">${iconForPagination}</span>`;
			nextButton.addEventListener('click', () => {
				renderCatalog(allFilteredPosts, currentPage + 1);
			});
			paginationContainer.appendChild(nextButton);
		}
	}

	function createPageButton(pageNumber, currentPage, container) {
		const pageButton = document.createElement('button');
		pageButton.innerText = pageNumber;

		if (pageNumber === currentPage) {
			pageButton.disabled = true;
		}

		pageButton.addEventListener('click', () => {
			renderCatalog(allFilteredPosts, pageNumber);
		});

		container.appendChild(pageButton);
	}

	function createEllipsis(container) {
		const ellipsis = document.createElement('span');
		ellipsis.innerText = '...';
		container.appendChild(ellipsis);
	}

	// ОБРАБОТКА ЧЕКБОКСОВ и ПЕРЕКЛЮЧАТЕЛЕЙ ФИЛЬТРА START
	const allCheckboxes = [
		...programCheckboxes,
		...cityCheckboxes,
		...ageCheckboxes,
		...seasonCheckboxes,
		...shiftCheckboxes,
	];

	// Функция для группировки чекбоксов по их родительским контейнерам
	function groupCheckboxes(checkboxes) {
		const groups = new Map();

		checkboxes.forEach(checkbox => {
			const parent = checkbox.closest('.filter-items-group');
			if (parent) {
				if (!groups.has(parent)) {
					groups.set(parent, []);
				}
				groups.get(parent).push(checkbox);
			}
		});

		return groups;
	}

	const checkboxGroups = groupCheckboxes(allCheckboxes);

	// Вспомогательная функция для обновления визуального класса active
	function updateCheckboxActiveClass(checkbox) {
		const label = checkbox.closest('.checkbox');
		if (label) {
			label.classList.toggle('active', checkbox.checked);
		}
	}

	// Функция для обработки изменения состояния чекбокса
	function handleCheckboxChange(e) {
		const checkbox = e.target;
		const parentGroup = checkbox.closest('.filter-items-group');
		const groupCheckboxes = checkboxGroups.get(parentGroup);

		// Проверяем, есть ли группа и достаточно ли в ней чекбоксов для логики "all"
		if (groupCheckboxes && groupCheckboxes.length >= 3) {
			// Ищем чекбокс "all" в этой группе (у которого data-атрибут заканчивается на "all")
			const allCheckbox = groupCheckboxes.find(cb => {
				// Проверяем все data-атрибуты, чтобы найти тот, где значение 'all'
				return Array.from(cb.attributes).some(attr =>
					attr.name.startsWith('data-') && attr.value === 'all'
				);
			});

			if (allCheckbox) {
				// СЦЕНАРИЙ 1: Нажат сам чекбокс "all"
				if (checkbox === allCheckbox && checkbox.checked) {
					// Отключаем и снимаем классы со всех ОСТАЛЬНЫХ чекбоксов группы
					groupCheckboxes.forEach(cb => {
						if (cb !== allCheckbox) {
							cb.checked = false;
							updateCheckboxActiveClass(cb);
						}
					});
				}
				// СЦЕНАРИЙ 2: Нажат любой другой чекбокс
				else if (checkbox !== allCheckbox && checkbox.checked) {
					// Отключаем чекбокс "all"
					allCheckbox.checked = false;
					updateCheckboxActiveClass(allCheckbox);
				}
			}
		}

		// Обновляем класс active для текущего нажатого чекбокса
		updateCheckboxActiveClass(checkbox);

		// Если это был чекбокс сезона — проверяем, нужно ли разблокировать смены
		if (seasonCheckboxes.includes(checkbox)) {
			// Вызываем функцию, которую мы написали в прошлом шаге
			updateShiftFilterState();
		}

		// Запускаем фильтрацию
		filterPosts();
	}

	// Добавляем обработчики событий для всех чекбоксов
	allCheckboxes.forEach(checkbox => {
		checkbox.addEventListener('change', handleCheckboxChange);

		// Инициализация состояния active при загрузке
		updateCheckboxActiveClass(checkbox);
	});
	// ОБРАБОТКА ЧЕКБОКСОВ и ПЕРЕКЛЮЧАТЕЛЕЙ ФИЛЬТРА END

	// КОД ДЛЯ ОТКРЫТИЯ СТРАНИЦЫ ПОДРОБНЕЕ START
	document.addEventListener('click', function (e) {
		if (e.target.classList.contains('more')) {

			const _this = e.target;

			const cardId = e.target.closest('.item-card').classList[1].replace('card-', '');
			const post = allPosts.find(p => p.id === parseInt(cardId));
			const colorClass = e.target.closest('.item-card').classList[2];

			const titleForm = _this.getAttribute('data-titleform');
			const titleProduct = _this.getAttribute('data-titleproduct');
			const referer = _this.getAttribute('data-referer');
			const dateStart = _this.getAttribute('data-datestart');
			const dateRange = _this.getAttribute('data-daterange');

			if (CREATE_RESERV) {

				CREATE_RESERV.setAttribute('data-titleform', titleForm);
				CREATE_RESERV.setAttribute('data-titleproduct', titleProduct);
				CREATE_RESERV.setAttribute('data-referer', referer);
				CREATE_RESERV.setAttribute('data-datestart', dateStart);
				CREATE_RESERV.setAttribute('data-daterange', dateRange);
			}

			if (post) {
				// Сохраняем текущую позицию прокрутки
				saveScrollPosition();

				window.TYPE = post.type;
				window.BLOG_ID = post.blog_id;
				window.TITLE_FORM = post.content.postTypeName + ': ' + post.title;
				window.TITLE_PRODUCT = post.title;
				window.DATE_START = formatDateForBitrix(dateRange);

				const CLASS_BY_TYPE = {
					'parent-wednesdays': 'wp-block-fv-filter-section-skills',
					'career-camp': 'wp-block-fv-filter-section',
					'travel-by-city': 'wp-block-fv-filter-section',
					'skills-courses': 'wp-block-fv-filter-section-skills',
					'skills-academy': 'wp-block-fv-filter-section',
					'art-community': 'wp-block-fv-filter-section',
				};

				const need_class = CLASS_BY_TYPE[post.type] ?? '';
				let rendered_card = post.content.rendered_card;
				// Заменяем текст "Оставить заявку" на "Забронировать место" ТОЛЬКО внутри тега button
				rendered_card = rendered_card.replace(
					/(<button[^>]*class="[^"]*leave-application[^"]*"[^>]*>)(.*?)(<\/button>)/gi,
					'$1Забронировать место$3'
				);
				const rendered_price = post.content.rendered_price ? post.content.rendered_price : '';
				const rendered_more = `
						<div class="wp-block-fv-item-more">
							<div class="wrapper">
								<div class="random-posts-container">
									<h3>Смотрите также</h3>
									<div
										class="random-posts"
										id="random-posts-container"
										data-current-post-id=""
									></div>
								</div>
							</div>
						</div>`;

				// Создаем модальное окно
				const modalWrapper = document.createElement('div');
				modalWrapper.className = `modal-wrapper modal-card ${need_class}`;
				modalWrapper.innerHTML = `<div class="modal-content ${colorClass} ${cardId}">
						${rendered_card}
						${rendered_price}
						${rendered_more}
					</div>`;

				const buyOrder = modalWrapper.querySelector('.buy-order');
				if (buyOrder) {
					const sliderMerch = modalWrapper.querySelector('.gallery-slider-merch');
					if (!!sliderMerch) {

						const imagePromises = Array.from(sliderMerch.querySelectorAll('img')).map(img => {
							return new Promise((resolve, reject) => {
								img.onload = resolve;
								img.onerror = reject;
							});
						});

						Promise.all(imagePromises)
							.then(() => {
								// modalWrapper.querySelector('.slider-preloader').remove();
								if (!!sliderMerch) {
									initializeSlider('gallery-slider-merch', 1);
								}
							})
							.catch(error => {
								console.error('Ошибка загрузки изображений:', error);
								// modalWrapper.querySelector('.slider-preloader').innerHTML = '<p>Не удалось загрузить изображения.</p>';
							});

					}
					modalWrapper.querySelector('.buy-order').dataset.id = 0 + cardId
				}

				// Добавляем стили для анимации
				modalWrapper.style.opacity = '0';
				modalWrapper.style.transition = 'opacity 0.3s ease';
				modalWrapper.style.zIndex = '999';
				document.body.appendChild(modalWrapper);

				const randomPosts = modalWrapper?.querySelector('#random-posts-container')
				randomPosts?.setAttribute('data-current-post-id', cardId);

				// Запускаем анимацию появления
				setTimeout(() => {
					modalWrapper.style.opacity = '1';
					document.querySelector('body').classList.add('overflow-modal');
				}, 10);

				// Получаем предыдущий элемент
				const previousElement = modalWrapper.previousElementSibling;
				if (previousElement) {
					previousElement.style.opacity = '0';
					setTimeout(() => {
						previousElement.remove();
					}, 300);
				}
			}
		}
	});

	function saveScrollPosition() {
		const scrollPosition = window.scrollY || window.pageYOffset;
		localStorage.setItem('scrollPosition', scrollPosition);
	}

	function restoreScrollPosition() {
		const scrollPosition = localStorage.getItem('scrollPosition');
		if (scrollPosition) {
			window.scrollTo(0, parseInt(scrollPosition));
			localStorage.removeItem('scrollPosition'); // Очищаем сохранённое значение
		}
	}

	const parentContainer = document.querySelector('.page');

	// Добавляем обработчик события на родительский элемент
	parentContainer?.addEventListener('click', (event) => {
		// Проверяем, был ли клик по .title-card или его дочерним элементам
		const titleCard = event.target.closest('.title-card');
		if (titleCard) {
			// Находим соответствующий элемент .more внутри того же блока
			const moreButton = titleCard.closest('.item-section').nextElementSibling.querySelector('.more');

			// Если кнопка .more найдена, имитируем клик
			if (moreButton) {
				moreButton.click();
			}
		}
	});

	// Добавляем обработчик закрытия модального окна
	document.addEventListener('click', function (e) {
		if (e.target.matches('.go-back-btn')) {
			const modalWrapper = e.target.closest('.modal-wrapper');
			if (modalWrapper) {
				modalWrapper.style.opacity = '0';
				setTimeout(() => {
					modalWrapper.remove();
					document.querySelector('body').classList.toggle('overflow-modal');
				}, 300);
			}
		}
	});

	// Закрытие по клику на кнопку
	document.addEventListener('click', function (e) {
		if (e.target.classList.contains('go-back-btn')) {
			e.target.closest('.modal-wrapper').remove();
		}
	});
	// КОД ДЛЯ ОТКРЫТИЯ СТРАНИЦЫ ПОДРОБНЕЕ END

	// ПОМОЩНИКИ START
	const iconArray = `<svg width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
				<path d="M2.86713 7.056L0.563125 3.6L2.86713 0.144H4.62713L2.48313 3.6L4.62713 7.056H2.86713ZM2.09913 4.336V2.88H7.85913V4.336H2.09913Z" fill="#8F8F8F"/>
				</svg>`;

	function formatDateRange(dateRange) {
		// Разбиваем диапазон дат
		const [startDate, endDate] = dateRange?.split(" — ");
		if (startDate && endDate) {
			// Получаем день и месяц из первой даты (формат ДД.ММ)
			const [day, month] = startDate?.split(".");
			// Получаем год из второй даты (формат ДД.ММ.ГГ или ДД.ММ.ГГГГ)
			const year = endDate.split(".")[2] || "20" + endDate.split(".")[1];

			// Формируем результат в формате ДД-ММ-ГГГГ
			return `${year}-${month}-${day}`;
		} else {
			return '';
		}

	}

	function formatDateSkills(input) {
		// Словарь для преобразования месяцев
		const months = {
			'января': '01',
			'февраля': '02',
			'марта': '03',
			'апреля': '04',
			'мая': '05',
			'июня': '06',
			'июля': '07',
			'августа': '08',
			'сентября': '09',
			'октября': '10',
			'ноября': '11',
			'декабря': '12',
		};

		// Извлекаем день и месяц из строки
		const [, day, monthName] = input.match(/(\d{1,2})\s+(\S+)/);

		// Получаем текущий год (последние две цифры)
		const year = 25;

		// Преобразуем месяц в числовой формат
		const month = months[monthName];

		// Форматируем день, добавляем ведущий ноль при необходимости
		const formattedDay = day.padStart(2, '0');

		// Собираем итоговую дату в формате YY-MM-DD
		return `${year}-${month}-${formattedDay}`;
	}

	function newFormatDateRange(dateString) {
		// Разделяем строку на две даты
		const [startDate, endDate] = dateString?.split(' — ');
		if (endDate) {
			// Извлекаем месяц и год из второй даты (которая содержит год)
			const [day, month, year] = endDate?.split('.');

			// Создаем объект Date для получения названия месяца
			const date = new Date(`20${year}`, month - 1); // Год в формате "24" -> 2024

			// Массив с названиями месяцев
			const months = [
				'январь', 'февраль', 'март', 'апрель', 'май', 'июнь',
				'июль', 'август', 'сентябрь', 'октябрь', 'ноябрь', 'декабрь'
			];

			// Получаем название месяца
			const monthName = months[date.getMonth()];

			// Формируем итоговую строку
			return `${monthName} 20${year}г.`;
		} else {
			return '';
		}

	}
	// ПОМОЩНИКИ END

	// ==========================================
	// ЛОГИКА ДЛЯ КАСКАДНОГО ФИЛЬТРА (Сезон -> Смена)
	// ==========================================
	const shiftWrapper = document.querySelector('.shift-filter-wrapper');

	// Функция для обновления состояния блока смен
	function updateShiftFilterState() {
		if (!shiftWrapper) return;

		// Находим все выбранные сезоны (кроме чекбокса "Все сезоны")
		const checkedSeasons = Array.from(seasonCheckboxes)
			.filter(cb => cb.checked && cb.dataset.season !== 'all')
			.map(cb => cb.dataset.season);

		// Проверяем, выбран ли сезон "Лето"
		const isSummerSelected = checkedSeasons.includes('Лето');

		// Также проверяем, выбран ли чекбокс "Все сезоны"
		const isAllSeasonsChecked = Array.from(seasonCheckboxes).find(cb => cb.dataset.season === 'all')?.checked;

		// Если выбрано "Лето" ИЛИ выбрано "Все сезоны" (что по умолчанию подразумевает все сезоны)
		if (isSummerSelected || isAllSeasonsChecked) {
			// Включаем блок смен
			shiftWrapper.classList.remove('disabled');
		} else {
			// Выключаем блок смен
			shiftWrapper.classList.add('disabled');

			// Сбрасываем все галочки смен, чтобы не фильтровало по скрытым данным
			Array.from(shiftCheckboxes).forEach(cb => {
				if (cb.dataset.shift !== 'all') {
					cb.checked = false;
					// Убираем класс active у лейбла
					cb.closest('.checkbox')?.classList.remove('active');
				} else {
					// Оставляем включенным "Все смены"
					cb.checked = true;
					cb.closest('.checkbox')?.classList.add('active');
				}
			});
		}
	}

	// Добавляем обработчики на все чекбоксы сезонов
	seasonCheckboxes.forEach(checkbox => {
		checkbox.addEventListener('change', () => {
			updateShiftFilterState();
		});
	});

	// Вызываем один раз при загрузке страницы, чтобы проверить исходное состояние
	updateShiftFilterState();
	// ==========================================

	const titleBtn = document.querySelector('.filter-title-btn');
	const filterContainer = document.querySelector('.container-filter-items');
	titleBtn?.addEventListener('click', () => filterContainer.classList.toggle('active'));

	const filterTitles = document.querySelectorAll('.filter-title');

	filterTitles.forEach(title => {
		title.addEventListener('click', function () {
			this.closest('.filter-wrapper').classList.toggle('active');
		});
	});

	// Функция для показа уведомления над элементом
	function showToastAboveElement(element, message) {
		// Получаем координаты кнопки
		const rect = element.getBoundingClientRect();

		// Создаем элемент
		const toast = document.createElement('div');
		toast.className = 'toast-floating';
		toast.textContent = message;

		// Позиционируем: по центру кнопки (left + half width), над кнопкой (top - отступ)
		toast.style.left = (rect.left + rect.width / 2) + 'px';
		toast.style.top = (rect.top - 45) + 'px'; // 45px - высота уведомления + отступ

		document.body.appendChild(toast);

		// Запускаем анимацию появления
		// Небольшая задержка нужна, чтобы браузер успел отрисовать элемент в начальном состоянии
		requestAnimationFrame(() => {
			setTimeout(() => toast.classList.add('show'), 10);
		});

		// Скрываем и удаляем через 2.5 секунды
		setTimeout(() => {
			toast.classList.remove('show');
			setTimeout(() => toast.remove(), 300); // Ждем окончания CSS-перехода
		}, 2500);
	}

	// --- Ваша функция копирования (оставляем как есть) ---
	function copyToClipboard(text) {
		if (navigator.clipboard && window.isSecureContext) {
			return navigator.clipboard.writeText(text);
		} else {
			return new Promise((resolve, reject) => {
				const textArea = document.createElement("textarea");
				textArea.value = text;
				textArea.style.position = "absolute";
				textArea.style.left = "-999999px";
				document.body.appendChild(textArea);
				textArea.select();
				try {
					document.execCommand('copy');
					resolve();
				} catch (error) {
					reject(error);
				} finally {
					textArea.remove();
				}
			});
		}
	}

	// --- Новая логика с запросом на сервер ---
	document.addEventListener('click', async function (e) {
		// Ищем кнопку
		const inviteBtn = e.target.closest('.invite-friend-btn');
		if (!inviteBtn) return;

		const url = window.location.href;

		const query = new URLSearchParams({
			sales: 'friend'
		});

		const link = url + '?' + query;

		copyToClipboard(link);
		showToastAboveElement(inviteBtn, 'Ссылка скопирована');

	});
	
	// document.addEventListener('click', async function (e) {
	// 	// Ищем кнопку
	// 	const inviteBtn = e.target.closest('.invite-friend-btn');
	// 	if (!inviteBtn) return;

	// 	const targetId = inviteBtn.getAttribute('data-id');

	// 	// Если это не ID, а ссылка, нужно извлечь ID. 
	// 	// Пока предположим, что вы передали просто ID в data-link или добавили data-id.
	// 	if (!targetId) {
	// 		console.warn('У кнопки нет ID для генерации ссылки');
	// 		showToastAboveElement(inviteBtn, 'Ошибка: нет ID');
	// 		return;
	// 	}

	// 	// Блокируем кнопку на время запроса (чтобы не спамили)
	// 	const originalText = inviteBtn.innerHTML;
	// 	inviteBtn.disabled = true;
	// 	inviteBtn.innerHTML = 'Генерация...';

	// 	try {
	// 		// Отправляем запрос на бэкенд для создания шифрованной ссылки
	// 		const response = await fetch(REST_API + 'generate-link', {
	// 			method: 'POST',
	// 			headers: {
	// 				'Content-Type': 'application/json'
	// 			},
	// 			body: JSON.stringify({ id: targetId }) // Передаем ID карточки
	// 		});

	// 		const result = await response.json();

	// 		if (result.success && result.link) {
	// 			// Если бэкенд вернул ссылку, копируем её
	// 			await copyToClipboard(result.link);
	// 			showToastAboveElement(inviteBtn, 'Ссылка скопирована');
	// 		} else {
	// 			showToastAboveElement(inviteBtn, result.message || 'Ошибка генерации ссылки');
	// 		}
	// 	} catch (err) {
	// 		console.error('Ошибка при запросе ссылки: ', err);
	// 		showToastAboveElement(inviteBtn, 'Ошибка сети');
	// 	} finally {
	// 		// Возвращаем кнопку в исходное состояние
	// 		inviteBtn.disabled = false;
	// 		inviteBtn.innerHTML = originalText;
	// 	}
	// });



	// БРОНЬ СМЕНЫ START
	document.addEventListener('click', function (e) {
		// Ищем ближайшую кнопку с классом .modal-form
		const modalBtn = e.target.closest('.modal-form');

		// Если кликнули по такой кнопке (или её дочернему элементу, например, иконке)
		if (modalBtn) {

			if (!modalBtn.classList.contains('leave-application')) {
				const titleForm = modalBtn.getAttribute('data-titleform');
				const titleProduct = modalBtn.getAttribute('data-titleproduct');
				const referer = modalBtn.getAttribute('data-referer');
				const dateStart = modalBtn.getAttribute('data-datestart');
				const dateRange = modalBtn.getAttribute('data-daterange');

				// Открываем модалку (убедитесь, что переменная RESERV доступна в этой области видимости)
				if (typeof RESERV !== 'undefined' && RESERV && CREATE_RESERV) {
					CREATE_RESERV.setAttribute('data-titleform', titleForm);
					CREATE_RESERV.setAttribute('data-titleproduct', titleProduct);
					CREATE_RESERV.setAttribute('data-referer', referer);
					CREATE_RESERV.setAttribute('data-datestart', dateStart);
					CREATE_RESERV.setAttribute('data-daterange', dateRange);
				}
			}
			if (typeof RESERV !== 'undefined' && RESERV) {
				RESERV.classList.add('active');
			}
		}
	});

	const childrenFormsString = localStorage.getItem('childrenForms');
	if (childrenFormsString) {
		// Список детей пользователя
		const childrenForms = JSON.parse(childrenFormsString);
		// Получаем параметры из URL
		const urlParams = new URLSearchParams(window.location.search);
		// Достаем child_id. Если его нет — ставим 0.
		const child_id = parseInt(urlParams.get('child_id')) || 0;
		renderChildrenList(childrenForms, child_id);
	}

	/**
	 * Генерирует HTML-карточки детей и вставляет их в контейнер.
	 * @param {Array} childrenForms - Массив с данными детей из localStorage.
	 */
	function renderChildrenList(childrenForms, childId = 0) {
		const container = document.getElementById('childrens');
		if (!container) return;

		if (!childrenForms || childrenForms.length === 0) {
			container.innerHTML = '<p>Нет добавленных детей</p>';
			return;
		}

		let activeChildId = null; // Сюда сохраним ID выбранного ребенка

		const html = childrenForms.map((child, index) => {
			const fullName = `${child.LAST_NAME || ''} ${child.NAME || ''}`.trim();
			const iconSvg = child.gender === '50' ? userBoy : userGirl;

			let isChecked = false;

			// Логика выбора
			if (childId && childId != 0) {
				isChecked = (childId == child.child_id);
			} else {
				isChecked = (index === 0);
			}

			// Если этот элемент выбран, запоминаем его ID
			if (isChecked) {
				activeChildId = child.child_id; // или child.child_id || index, если ID нет
			}

			return `
					<label class="item-child child-radio-label">
						<input type="radio" name="child_id" value="${child.child_id || index}" ${isChecked ? 'checked' : ''}>
						<div class="child-content">
							<div class="icon">${iconSvg}</div>
							<p>${fullName}</p>
						</div>
					</label>
			`;
		}).join('');

		// 1. Вставляем HTML в DOM
		container.innerHTML = html;

		const radioInputs = container.querySelectorAll('input[name="child_id"]');
		radioInputs.forEach(radio => {
			radio.addEventListener('change', function () {
				if (CREATE_RESERV) {
					CREATE_RESERV.setAttribute('data-child-id', this.value);
				}
			});
		});

		// 2. Теперь обновляем кнопку CREATE_RESERV (если она существует)
		if (activeChildId !== null && typeof CREATE_RESERV !== 'undefined' && CREATE_RESERV) {
			CREATE_RESERV.setAttribute('data-child-id', activeChildId);
		}
	}


	CREATE_RESERV?.addEventListener('click', async function () {
		const _this = this;

		const btn_text = _this.textContent;
		const child_id = this.getAttribute('data-child-id');
		const childrenFormsString = localStorage.getItem('childrenForms');
		const childrenForms = JSON.parse(childrenFormsString);

		const data_child = childrenForms.filter(el => el.child_id === child_id);

		const title_form = this.getAttribute('data-titleform');
		const title_product = this.getAttribute('data-titleproduct');
		const referer = this.getAttribute('data-referer');
		const data_start = this.getAttribute('data-datestart');
		const date_range = this.getAttribute('data-daterange');

		const reserv = this.closest('.reserv-modal');

		data_child[0]['city'] = reserv.querySelector('input[name="city"]:checked').value;
		data_child[0]['type_communication'] = reserv.querySelector('input[name="type_communication"]:checked').value;
		data_child[0]['telegramUsername'] = reserv.querySelector('input[name="telegramUsername"]').value;

		data_child[0]['title_form'] = title_form;
		data_child[0]['title_product'] = title_product;
		data_child[0]['referer'] = referer;
		data_child[0]['data_start'] = data_start;
		data_child[0]['date_range'] = date_range;
		data_child[0]['child_id'] = child_id;

		if (!_this.classList.contains('loading')) {
			try {
				_this.classList.add('loading');
				_this.textContent = 'Загрузка...';

				const response = await fetch(REST_API + `create-reserv/`, {
					method: 'POST',
					headers: {
						'Content-Type': 'application/json',
						'X-WP-Nonce': customVars.rest_nonce,
						'X-Requested-With': 'XMLHttpRequest' // Защита от CSRF
					},
					body: JSON.stringify({ data: data_child[0] }),
				});

				if (!response.ok) {
					const errorData = await response.json();
					throw new Error(errorData.message || `Ошибка: ${response.status}`);
				}

				const { success, message } = await response.json();

				if (success) {
					showLoginMessage(message, _this, 'success');

					setTimeout(() => reserv.classList.remove('active'), 5000);
				} else {
					showLoginMessage(message, _this);
				}

			} catch (error) {
				console.error(error);
			} finally {
				_this.classList.remove('loading');
				_this.textContent = btn_text;
			}
		}
	});

});