<?php get_header('post'); ?>

	<div class="container-error">

		<div class="wrapper">
			
			<div class="text-center" >
				<div class="label-block">
					<span class="label-404">Упс, страница не найдена! 😥 <span><svg width="167" height="34" viewBox="0 0 167 34" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M163.652 26.0667H153.532C153.532 30.4481 157.753 34 162.96 34H167V33.8135C166.036 33.1328 165.239 32.2927 164.661 31.3385C163.905 30.0902 163.705 28.5581 163.652 26.0667Z" fill="white"/>
						<path d="M0 8.5C0 3.80558 4.52228 0 10.1008 0H153.532C159.111 0 163.633 3.80558 163.633 8.5V25.5C163.633 30.1944 159.111 34 153.532 34H10.1008C4.52229 34 0 30.1944 0 25.5V8.5Z" fill="white"/>
						</svg></span></span>
									</div>
									<h1 class="error404-numb"><svg width="41" height="41" viewBox="0 0 41 41" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M18.768 3C19.5378 1.66666 21.4622 1.66667 22.232 3L36.5215 27.75C37.2913 29.0833 36.329 30.75 34.7894 30.75H6.21058C4.67097 30.75 3.70873 29.0833 4.47853 27.75L18.768 3Z" fill="#E94E4E"/>
					<path d="M19.8954 21.464L19.6074 13.8H21.4154L21.1114 21.464H19.8954ZM20.5194 25.096C20.2207 25.096 19.97 24.9947 19.7674 24.792C19.5647 24.5893 19.4634 24.3493 19.4634 24.072C19.4634 23.7733 19.5647 23.528 19.7674 23.336C19.97 23.144 20.2207 23.048 20.5194 23.048C20.818 23.048 21.0634 23.144 21.2554 23.336C21.4474 23.528 21.5434 23.7733 21.5434 24.072C21.5434 24.3493 21.4474 24.5893 21.2554 24.792C21.0634 24.9947 20.818 25.096 20.5194 25.096Z" fill="white"/>
					</svg> <span>Ошибка 404</span></h1>

				<h3 class="error404-text">К сожалению, запрашиваемая страница не найдена. Возможно, вы перешли по ссылке, в которой была допущена ошибка. Попробуйте перейти на главную страницу или страницу направления</h3>

				<div class="view-services">

					<a href="<?php echo home_url('/'); ?>">На главную 
						<span><svg width="14" height="6" viewBox="0 0 14 6" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M10.58 5.5C10.78 5.07333 10.9733 4.7 11.16 4.38C11.36 4.06 11.5533 3.79333 11.74 3.58H0.0800003V2.74H11.74C11.5533 2.51333 11.36 2.24 11.16 1.92C10.9733 1.6 10.78 1.23333 10.58 0.82H11.28C12.12 1.79333 13 2.51333 13.92 2.98V3.34C13 3.79333 12.12 4.51333 11.28 5.5H10.58Z" fill="#E94E4E"/>
							</svg>
						</span>
					</a>

				</div>

			</div>
			
		</div>

	</div>

	<style>
		.label-block {
			margin-bottom: 34px;
			width: 100%;
			display: flex;
			justify-content: flex-start;
		}
		.error404-numb svg {
			display: none;
		}
		.label-404 {
			color: #E94E4E;
			font-family: 'Montserrat';
			position: relative;
			font-size: 9px;
			line-height: 12px;
			width: 167px;
			height: 34px;
			display: flex;
			align-items: center;
			justify-content: center;
		}
		.label-404 > span {
			position: absolute;
			top: 0;
			left: 0;
			z-index: -1;
		}
		.error404-numb {
			color: #E94E4E;
			font-size: 28px;
			line-height: 30.8px;
			margin-bottom: 10px;
			font-weight: 600;
		}
		.error404-text {
			color: #8F8F8F;
			font-size: 14px;
			line-height: 21px;
			margin-bottom: 30px;
			text-align: center;
		}
		.text-center {
			height: 100vh;
			display: flex;
			align-items: center;
			justify-content: center;
			flex-direction: column;
			font-family: 'Montserrat';
			position: relative;
		}
		.view-services {
			position: relative;
			width: 181px;
		}
		.container-error {
			position: relative;
			overflow: hidden;
		}
		.container-error:before {
			content: '';
			width: 250%;
			height: 100%;
			position: absolute;
			top: -8%;
			left: 33%;
			background-color: #F5F5F7;
			z-index: -1;
			transform: rotate(90deg) translateY(50%);
			border-radius: 100%;
		}
		
		@media (min-width: 767px) {
			.container-error:before {
				content: '';
				width: 180%;
				height: 100%;
				position: absolute;
				top: -181px;
				left: -40%;
				background-color: #F5F5F7;
				z-index: -1;
				transform: rotate(90deg) translateX(0%);
				border-radius: 38%;
			}
			.error404-text {
				width: 465px;
			}
		}
		@media (min-width: 820px) {
			.error404-numb svg {
				display: block;
				margin-top: 12px;
			}
			.container-error:before {
				content: '';
				width: 140%;
				height: 100%;
				position: absolute;
				top: 0;
				left: -20%;
				background-color: #F5F5F7;
				z-index: -1;
				transform: rotate(0deg) translateX(0%);
				border-radius: 100%;
			}
			.container-error:after {
				content: '';
				width: 100%;
				height: 40%;
				position: absolute;
				top: 0;
				left: 0%;
				background-color: #F5F5F7;
				z-index: -1;
				transform: rotate(0deg) translateX(0%);
			}
			.error404-numb {
				color: #E94E4E;
				font-size: 66px;
				line-height: 72.6px;
				margin-bottom: 15px;
				font-weight: 600;
				display: flex;
				align-items: center;
			}
			.label-404 span svg {
				width: 223px;
				height: 46px;
			}
			.label-404 {
				margin-left: 50px;
				font-size: 12px;
				line-height: 16px;
				z-index: 0;
				width: 223px;
				height: 46px;
				justify-content: center;
			}
		}
		@media (min-width: 1025px) {
			.error404-text {
				width: 520px;
				color: #8F8F8F;
				font-size: 16px;
				line-height: 24px;
				margin-bottom: 30px;
				text-align: center;
			}
			.error404-numb svg {
				margin-right: 5px;
			}
			.label-404 {
				margin-left: 150px;
			}
			.label-block {
				margin-bottom: 0;
			}
		}


		
	</style>

<?php get_footer(); ?>
