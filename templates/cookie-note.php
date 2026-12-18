<!-- START Cookie-Alert -->
<div id="cookie_note">
	<span class="cookie-title">О файлах «Cookies» и метрических системах</span>
	<p>Мы используем файлы «Cookies» и метрические системы (Яндекс.Метрика) для сбора и анализа
		информации о производительности и использовании сайта, а также для улучшения и
		индивидуальной настройки предоставления информации. Нажимая кнопку «Согласен»,
		вы <a href="<?php echo home_url('agree-cookies/'); ?>">даете согласие</a> на размещение файлов «Cookies» и обработку данных метрических систем.
		Если вы не хотите, чтобы мы собирали ваши данные с помощью файлов «Cookies», вы можете
		отключить их сбор в настройках своего браузера. Больше о <a href="<?php echo home_url('privacy-policy/#cookies'); ?>">файлах «Cookies»</a></p>
	<button class="button cookie_accept btn-blue">Согласен</button>
</div>
<script>
	window.addEventListener('load', function() {
		// Cookie функции
		function setCookie(name, value, days) {
			let expires = "";
			if (days) {
				let date = new Date();
				date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
				expires = "; expires=" + date.toUTCString();
			}
			document.cookie = name + "=" + (value || "") + expires + "; path=/";
		}

		function getCookie(name) {
			let matches = document.cookie.match(new RegExp("(?:^|; )" + name.replace(/([\.$?*|{}\(\)\[\]\\\/\+^])/g, '\\$1') + "=([^;]*)"));
			return matches ? decodeURIComponent(matches[1]) : undefined;
		}

		// Загрузка Метрики
		function loadAnalytics() {
			if (typeof ym !== 'undefined') return;

			(function(m, e, t, r, i, k, a) {
				m[i] = m[i] || function() {
					(m[i].a = m[i].a || []).push(arguments)
				};
				m[i].l = 1 * new Date();
				for (var j = 0; j < document.scripts.length; j++) {
					if (document.scripts[j].src === r) return;
				}
				k = e.createElement(t);
				a = e.getElementsByTagName(t)[0];
				k.async = 1;
				k.src = r;
				a.parentNode.insertBefore(k, a);
			})(window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

			ym(100148992, "init", {
				clickmap: true,
				trackLinks: true,
				accurateTrackBounce: true,
				webvisor: true
			});
		}

		// Проверка согласия
		let cookieNote = document.getElementById('cookie_note');
		let cookieBtnAccept = cookieNote.querySelector('.cookie_accept');

		if (getCookie('cookies_policy')) {
			loadAnalytics(); // Уже согласился
		} else {
			cookieNote.classList.add('show'); // Показываем баннер

			cookieBtnAccept.addEventListener('click', function() {
				setCookie('cookies_policy', 'true', 365);
				cookieNote.classList.remove('show');
				loadAnalytics(); // Загружаем после согласия
			});
		}
	});
</script>

<style>
	#cookie_note.show {
		display: flex;
	}

	#cookie_note {
		position: fixed;
		bottom: 10px;
		right: 10px;
		max-width: 470px;
		border-radius: 20px;
		box-sizing: border-box;
		padding: 15px 20px;
		display: none;
		flex-direction: column;
		gap: 15px;
		font-family: 'Montserrat', sans-serif;
		background-color: #fff;
		color: #8F8F8F;
		border: 1px solid #ddd;
		z-index: 99999;
		width: calc(100% - 20px);
	}

	#cookie_note .cookie-title {
		font-size: 18px;
		color: #535353;
		font-weight: 700;
	}

	#cookie_note p {
		font-size: 14px;
		line-height: 120%;
	}

	#cookie_note a {
		font-size: 14px;
		text-decoration: underline;
		line-height: 120%;
		color: #30a933;
	}

	#cookie_note .cookie_accept {
		color: #fff;
		font-family: 'Montserrat';
		font-weight: 500;
		letter-spacing: -0.5px;
		border-radius: 30px;
		width: 210px;
		height: 45px;
		display: flex;
		align-items: center;
		justify-content: center;
		background-color: #30a933;
		border: none;
		cursor: pointer;

	}
</style>
<!-- END Cookie-Alert -->