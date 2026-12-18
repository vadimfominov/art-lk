<?php

require_once __DIR__ . '/inc/acf-settings.php';
require_once __DIR__ . '/inc/utils.php';
require_once __DIR__ . '/inc/auth.php';
require_once __DIR__ . '/inc/rest-route.php';
require_once __DIR__ . '/inc/rest-filter.php';
require_once __DIR__ . '/inc/rest-callback.php';
require_once __DIR__ . '/inc/catalog-reservation-assets.php';

/* Options Page - function.php */
if (function_exists('acf_add_options_page')) {

	acf_add_options_page(array(
		'page_title' => 'Настройки баннера',
		'menu_title' => 'Настройки баннера',
		'menu_slug' => 'theme-general-settings-all',
		'capability' => 'edit_posts',
		'update_button' => __('Обновить', 'acf'),
		'redirect' => false
	));

	acf_add_options_page(array(
		'page_title' => 'Догофор-оферта',
		'menu_title' => 'Догофор-оферта',
		'menu_slug' => 'theme-general-settings',
		'capability' => 'edit_posts',
		'update_button' => __('Обновить', 'acf'),
		'redirect' => false
	));
}


// $theme_version = wp_get_theme()->get('Version');
$theme_version = time();

add_filter('show_admin_bar', '__return_false'); // отключить верхнюю панель администратора

// Register Style And Scripts
function lk_scripts()
{
	global $theme_version;

	wp_enqueue_style('fv-main', get_template_directory_uri() . '/assets/main.css', [], $theme_version, 'screen');
	wp_enqueue_style('fv-catalog', get_template_directory_uri() . '/assets/catalog.css', [], $theme_version, 'screen');

	// Подключение скриптов
	!is_admin() && wp_deregister_script('jquery');

	wp_enqueue_script(
		'fv-auth',
		get_template_directory_uri() . '/assets/auth.js',
		[],
		$theme_version,
		[
			'in_footer' => true,
			'strategy' => 'async'
		]
	);
	wp_enqueue_script(
		'fv-ui',
		get_template_directory_uri() . '/assets/ui.js',
		[],
		$theme_version,
		[
			'in_footer' => true,
			'strategy' => 'async'
		]
	);
	wp_enqueue_script(
		'fv-main',
		get_template_directory_uri() . '/assets/main.js',
		[],
		$theme_version,
		[
			'in_footer' => true,
			'strategy' => 'async'
		]
	);
	if (is_page('catalog')) {
		wp_enqueue_script(
			'fv-catalog',
			get_template_directory_uri() . '/assets/catalog.js',
			[],
			$theme_version,
			[
				'in_footer' => true,
				'strategy' => 'async'
			]
		);
	}

	wp_localize_script(
		'fv-main',
		'customVars',
		[
			'ajax_url' 			=> admin_url('admin-ajax.php'),
			'site_url' 			=> home_url('/'),
			'redirect_url'		=> home_url('/'),
			'rest_api' 			=> rest_url('wp/v2/'),
			'rest_nonce' 		=> wp_create_nonce('wp_rest'),
			'page_id' 			=> get_the_ID(),
			// 'root' 				=> rest_url(),
			'root' 				=> 'https://lk.art-lichnost.ru/wp-json/',
		]
	);
}
// Добавить скрипты и стили на сайт
add_action('wp_enqueue_scripts', 'lk_scripts', 1);

function svgEye1()
{
	return '<svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
		<g opacity="0.7">
		<path d="M0.875 7.00008C2.21667 4.37508 4.43333 2.91675 7 2.91675C9.56667 2.91675 11.7833 4.37508 13.125 7.00008C11.7833 9.62508 9.56667 11.0834 7 11.0834C4.43333 11.0834 2.21667 9.62508 0.875 7.00008Z" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353"/>
		<path d="M8.86663 6.99997C8.86663 8.0309 8.0309 8.86663 6.99997 8.86663C5.96904 8.86663 5.1333 8.0309 5.1333 6.99997C5.1333 5.96904 5.96904 5.1333 6.99997 5.1333C8.0309 5.1333 8.86663 5.96904 8.86663 6.99997Z" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353"/>
		</g>
		</svg>';
}

function userBoy()
{
	return '<svg width="44" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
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
				</svg>';
}

function userGirl()
{
	return '<svg width="44" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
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
			</svg>';
}

function iconOk()
{
	return '<svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
	<rect width="15" height="15" rx="7.5" fill="white"/>
	<path d="M10.7746 5.38525L6.54929 9.61483L4.22534 6.86413" stroke-linecap="round" stroke-linejoin="round" stroke="#30A933"/>
	</svg>';
}

function iconLoad()
{
	return '<svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
		<rect width="15" height="15" rx="7.5" fill="white"/>
		<path d="M11.625 4.5V6.75H9.375" stroke-width="0.75" stroke-linecap="round" stroke-linejoin="round" stroke="#7B8BFF"/>
		<path d="M3.375 10.5V8.25H5.625" stroke-width="0.75" stroke-linecap="round" stroke-linejoin="round" stroke="#7B8BFF"/>
		<path d="M4.31625 6.37509C4.50644 5.83763 4.82967 5.35712 5.2558 4.97837C5.68193 4.59963 6.19705 4.335 6.75311 4.20919C7.30917 4.08337 7.88803 4.10047 8.4357 4.25888C8.98336 4.41729 9.48197 4.71186 9.885 5.11509L11.625 6.75009M3.375 8.25009L5.115 9.88509C5.51803 10.2883 6.01664 10.5829 6.5643 10.7413C7.11197 10.8997 7.69083 10.9168 8.24689 10.791C8.80295 10.6652 9.31807 10.4006 9.7442 10.0218C10.1703 9.64306 10.4936 9.16254 10.6838 8.62509" stroke-width="0.75" stroke-linecap="round" stroke-linejoin="round" stroke="#7B8BFF"/>
		</svg>';
}

function iconError()
{
	return '<svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
	<rect width="15" height="15" rx="7.5" fill="white"/>
	<path d="M7.04653 9.348L6.83053 3.6H8.18653L7.95853 9.348H7.04653ZM7.51453 12.072C7.29053 12.072 7.10253 11.996 6.95053 11.844C6.79853 11.692 6.72253 11.512 6.72253 11.304C6.72253 11.08 6.79853 10.896 6.95053 10.752C7.10253 10.608 7.29053 10.536 7.51453 10.536C7.73853 10.536 7.92253 10.608 8.06653 10.752C8.21053 10.896 8.28253 11.08 8.28253 11.304C8.28253 11.512 8.21053 11.692 8.06653 11.844C7.92253 11.996 7.73853 12.072 7.51453 12.072Z" fill="#E94E4E"/>
	</svg>';
}

function itemCamp(string $titleCamp, string $dateCamp, string $STAGE_ID, string $status_action, int $child_id, int $program_id, int $dashboard_id)
{

	[$status, $text, $icon] = getStatusPayByStage($STAGE_ID ?? '');

	$status2 = $status_action ? 'ok' : 'error';
	$icon2 = $status_action ? iconOk() : iconError();
	$text2 = $status_action ? 'Выполнено' : 'Незавершённое действие';

	$update_title = $icon2 . $text2;

	$error_open_1 = $status !== 'ok' ? 'open-error-all' : '';
	$error_open_2 = $status !== 'ok' ? 'open-error-all' : '';

	return 	'<div class="item-camp">
					<div class="item-top-camp">
						<div class="title-camp duble-open-camp">' . $titleCamp . '</div>
						<span class="date-camp">' . $dateCamp . '</span>
					</div>
					<div class="item-bottom-camp">
						<div class="status-box">
							<div class="status-block">
								<div class="status-title">Оплата:</div>
								<span class="status ' . $status . ' ' . $error_open_1 . '">' . $icon . '' . $text . '</span>
							</div>
							<div class="status-block second-block">
								<div class="status-title">Действия:</div>
								<span class="status ' . $status2 . ' ' . $error_open_2 . '">' . $update_title . '</span>
							</div>
						</div>
						<button type="button" class="open-camp" data-child-id="' . $child_id . '" data-program-id="' . $program_id . '" data-dashboard-id="' . $dashboard_id . '">Открыть</button>
					</div>
				</div>';
}

function getStatusPayByStage(string $STAGE_ID): array
{
	$stages = [
		'EXECUTING'     => ['load',  'Ожидает предоплату'],
		'UC_VFEJW7'     => ['error', 'Предоплата просрочена'],
		'FINAL_INVOICE' => ['ok',    'Внесена предоплата'],
		'UC_2P517O'     => ['load',  'Ожидает постоплаты'],
		'UC_XAJJ9L'     => ['error', 'Постоплата просрочена'],
		'UC_LKCERT'     => ['ok',    'Внесена вторая часть оплаты'],
		'UC_LKCERTPAY'  => ['load',  'Ожидает оплаты третьей части'],
		'WON'           => ['ok',    'Внесена полная оплата'],
	];

	// Если стадия не найдена в списке — возвращаем дефолтные пустые значения
	if (!isset($stages[$STAGE_ID])) {
		return ['', '-', ''];
	}

	[$status, $text] = $stages[$STAGE_ID];

	$icon = match ($status) {
		'ok'    => iconOk(),
		'error' => iconError(),
		'load'  => iconLoad(),
		default => '',
	};

	// Возвращаем строго в том порядке, который вы указали: 1) статус, 2) текст, 3) иконка
	return [$status, $text, $icon];
}


/**
 * Получает имена контактов (клиентов) по их ID.
 *
 * @param array $contactIds Массив ID контактов.
 * @return array Массив вида [ID => 'Имя Фамилия'].
 */
function get_bitrix_contact_names(array $contactIds): array
{
	if (empty($contactIds)) {
		return [];
	}

	$queryURL = BITRIX_WEBHOOK_URL . 'crm.contact.list.json';

	// В фильтре передаем массив ID контактов
	$queryData = http_build_query([
		'filter' => [
			'ID' => $contactIds,
		],
		'select' => [
			'ID',
			'NAME',
			'LAST_NAME',
		],
	]);

	$curl = curl_init();
	curl_setopt_array($curl, [
		CURLOPT_SSL_VERIFYPEER => 0,
		CURLOPT_POST           => 1,
		CURLOPT_HEADER         => 0,
		CURLOPT_RETURNTRANSFER => 1,
		CURLOPT_URL            => $queryURL,
		CURLOPT_POSTFIELDS     => $queryData,
	]);

	$result = curl_exec($curl);
	curl_close($curl);

	$result = json_decode($result, true);
	$names = [];

	if (!empty($result['result']) && is_array($result['result'])) {
		foreach ($result['result'] as $contact) {
			$name = trim(($contact['NAME'] ?? '') . ' ' . ($contact['LAST_NAME'] ?? ''));
			$names[$contact['ID']] = $name ?: 'Без имени (ID: ' . $contact['ID'] . ')';
		}
	}

	return $names;
}

function debug_bitrix_contact_fields()
{
	// Отправляем запрос БЕЗ параметра select, чтобы получить все поля
	$queryURL = BITRIX_WEBHOOK_URL . 'crm.contact.list.json';

	$queryData = http_build_query([
		'filter' => ['ID' => 32470], // Ваш ID контакта
		// 'select' => ['*'], // Можно попробовать так, но иногда лучше просто не указывать
	]);

	$queryData = http_build_query([
		'filter' => [
			'EMAIL' => 'krist2110@gmail.com', // Ищем по email
		],
	]);

	$curl = curl_init();
	curl_setopt_array($curl, [
		CURLOPT_SSL_VERIFYPEER => 0,
		CURLOPT_POST           => 1,
		CURLOPT_HEADER         => 0,
		CURLOPT_RETURNTRANSFER => 1,
		CURLOPT_URL            => $queryURL,
		CURLOPT_POSTFIELDS     => $queryData,
	]);

	$result = curl_exec($curl);
	curl_close($curl);

	$result = json_decode($result, true);

	// Выводим всё, что пришло, для анализа
	echo '<pre>';
	print_r($result);
	echo '</pre>';
	die(); // Чтобы страница остановилась и вы увидели результат
}

function debug_bitrix_all_contacts()
{
	$queryURL = BITRIX_WEBHOOK_URL . 'crm.contact.list.json';

	// Запрашиваем первые 50 контактов, сортируем по дате создания
	$queryData = http_build_query([
		'order' => ['DATE_CREATE' => 'DESC'],
		// 'select' => ['ID', 'NAME', 'LAST_NAME', 'EMAIL'],
		// 'start' => 50, // Если раскомментировать, получим СЛЕДУЮЩИЕ 50 контактов
	]);

	$curl = curl_init();
	curl_setopt_array($curl, [
		CURLOPT_SSL_VERIFYPEER => 0,
		CURLOPT_POST           => 1,
		CURLOPT_HEADER         => 0,
		CURLOPT_RETURNTRANSFER => 1,
		CURLOPT_URL            => $queryURL,
		CURLOPT_POSTFIELDS     => $queryData,
	]);

	$result = curl_exec($curl);
	curl_close($curl);

	$result = json_decode($result, true);

	echo '<pre>';
	print_r($result);
	echo '</pre>';
	die();
}

// Подготовка к выезду
function my_custom_post_departure()
{
	$labels = [
		'name'               => 'Подготовка к выезду',
		'singular_name'      => 'Подготовка к выезду',
		'add_new'            => 'Добавить',
		'add_new_item'       => 'Добавить',
		'edit_item'          => 'Редактировать',
		'new_item'           => 'Новый',
		'all_items'          => 'Все',
		'view_item'          => 'Посмотреть',
		'search_items'       => 'Искать',
		'not_found'          => 'Не найден',
		'not_found_in_trash' => 'Не найден',
		'parent_item_colon'  => '',
		'menu_name'          => 'Подготовка к выезду'
	];
	$args = [
		'labels'        => $labels,
		'public'        => false,
		'show_ui' 		 	=> true,
		'show_in_menu' 	=> true,
		'rewrite'       => false,
		'supports'      => ['title', 'editor'],
		'has_archive' 		=> false,
		'hierarchical' 	=> false,
		'show_in_rest'		=> true,
		'exclude_from_search' => false,
		'publicly_queryable' => false,
		'query_var'         => true
	];
	register_post_type('departure', $args);
}
add_action('init', 'my_custom_post_departure');

function my_custom_departure_taxonomies()
{

	// === Рубрики (категории) ===
	$labels_cat = [
		'name'              => 'Рубрики выезда',
		'singular_name'     => 'Рубрика',
		'search_items'      => 'Искать рубрику',
		'all_items'         => 'Все рубрики',
		'parent_item'       => 'Родительская рубрика',
		'parent_item_colon' => 'Родительская рубрика:',
		'edit_item'         => 'Редактировать рубрику',
		'update_item'       => 'Обновить рубрику',
		'add_new_item'      => 'Добавить рубрику',
		'new_item_name'     => 'Новая рубрика',
		'menu_name'         => 'Рубрики',
	];

	register_taxonomy('departure_category', ['departure'], [
		'labels'            => $labels_cat,
		'hierarchical'      => true,   // как рубрики
		'public'            => false,
		'show_ui'           => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'rewrite'           => false,
		'query_var'         => true,
	]);

	// === Метки ===
	$labels_tag = [
		'name'                       => 'Метки выезда',
		'singular_name'              => 'Метка',
		'search_items'               => 'Искать метку',
		'popular_items'              => 'Популярные метки',
		'all_items'                  => 'Все метки',
		'edit_item'                  => 'Редактировать метку',
		'update_item'                => 'Обновить метку',
		'add_new_item'               => 'Добавить метку',
		'new_item_name'              => 'Новая метка',
		'separate_items_with_commas' => 'Разделяйте метки запятыми',
		'add_or_remove_items'        => 'Добавить или удалить метки',
		'choose_from_most_used'      => 'Выбрать из популярных',
		'menu_name'                  => 'Метки',
	];

	register_taxonomy('departure_tag', ['departure'], [
		'labels'            => $labels_tag,
		'hierarchical'      => false,  // как метки
		'public'            => false,
		'show_ui'           => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'rewrite'           => false,
		'query_var'         => true,
	]);
}
add_action('init', 'my_custom_departure_taxonomies', 11);

/**
 * Синхронизация меток departure_tag с ОПУБЛИКОВАННЫМИ записями разрешённых post_type.
 * Всё выполняется ТОЛЬКО по кнопке в админке (Инструменты → Метки выезда).
 */

/**
 * 1. Пункт меню
 */
function departure_tags_sync_menu()
{
	add_management_page(
		'Синхронизация меток выезда',
		'Метки выезда',
		'manage_options',
		'departure-tags-sync',
		'departure_tags_sync_page'
	);
}
add_action('admin_menu', 'departure_tags_sync_menu');

/**
 * 2. Страница с кнопкой
 */
function departure_tags_sync_page()
{
	if (!current_user_can('manage_options')) {
		return;
	}

	$result = null;

	if (
		isset($_POST['departure_sync_tags']) &&
		check_admin_referer('departure_sync_tags_action', 'departure_sync_tags_nonce')
	) {
		$result = departure_sync_tags_from_post_types();
	}
?>
	<div class="wrap">
		<h1>Синхронизация меток «Подготовка к выезду»</h1>
		<p>
			Метки <code>departure_tag</code> создаются <strong>на сайте 8</strong> из названий
			<strong>опубликованных</strong> записей разрешённых post_type на сайтах 1, 2, 3.
			При изменении заголовка записи метка на сайте 8 переименовывается.
			Если запись удалена или стала черновиком — метка на сайте 8 удаляется.
		</p>

		<form method="post">
			<?php wp_nonce_field('departure_sync_tags_action', 'departure_sync_tags_nonce'); ?>
			<p>
				<button type="submit" name="departure_sync_tags" class="button button-primary">
					Обновить метки
				</button>
			</p>
		</form>

		<?php if ($result !== null) : ?>
			<div class="notice notice-success is-dismissible">
				<p>
					Создано: <strong><?php echo (int) $result['created']; ?></strong>,
					переименовано: <strong><?php echo (int) $result['renamed']; ?></strong>,
					уже было: <strong><?php echo (int) $result['existing']; ?></strong>,
					удалено: <strong><?php echo (int) $result['deleted']; ?></strong>,
					ошибок: <strong><?php echo (int) $result['errors']; ?></strong>.
				</p>
				<?php if (!empty($result['log'])) : ?>
					<details>
						<summary>Подробности</summary>
						<ul>
							<?php foreach ($result['log'] as $line) : ?>
								<li><?php echo esc_html($line); ?></li>
							<?php endforeach; ?>
						</ul>
					</details>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
<?php
}

/**
 * 3. Основная функция синхронизации.
 *
 * Источник: сайты 1, 2, 3 — разрешённые post_type, только publish.
 * Цель: сайт 8 — таксономия departure_tag.
 * Привязка «источник → term_id» хранится в option на сайте 8: departure_tag_map
 */
function departure_sync_tags_from_post_types()
{
	global $wpdb;

	$log = [];

	// Целевой сайт
	$target_blog_id = 8;

	// Источники: blog_id => список post_type
	$site_post_types = [
		1 => ['skills-courses', 'art-community'],
		2 => ['career-camp'],
		3 => ['career-camp', 'skills-academy'],
	];

	$total = [
		'created'  => 0,
		'renamed'  => 0,
		'existing' => 0,
		'deleted'  => 0,
		'errors'   => 0,
	];

	if (!is_multisite()) {
		return [
			'created' => 0,
			'renamed' => 0,
			'existing' => 0,
			'deleted' => 0,
			'errors' => 0,
			'log' => ['Этот код рассчитан на мультисайт.'],
		];
	}

	// === ШАГ 1. Собираем опубликованные записи со всех сайтов-источников ===
	// $sources = [ 'blog_id:post_id' => ['blog_id'=>, 'post_id'=>, 'post_type'=>, 'title'=>] ]
	$sources = [];

	$log[] = '=== СБОР ОПУБЛИКОВАННЫХ ЗАПИСЕЙ СО САЙТОВ-ИСТОЧНИКОВ ===';

	foreach ($site_post_types as $blog_id => $post_types) {
		switch_to_blog($blog_id);

		$posts_table = $wpdb->prefix . 'posts';
		$placeholders = implode(',', array_fill(0, count($post_types), '%s'));
		$sql = $wpdb->prepare(
			"SELECT ID, post_title, post_type FROM {$posts_table}
             WHERE post_type IN ($placeholders) AND post_status = 'publish'
             ORDER BY post_title ASC",
			...$post_types
		);
		$rows = $wpdb->get_results($sql);

		$log[] = sprintf(
			'  [site %d] post_type: %s — опубликованных записей: %d',
			$blog_id,
			implode(', ', $post_types),
			count($rows)
		);

		foreach ($rows as $r) {
			$key = $blog_id . ':' . (int) $r->ID;
			$sources[$key] = [
				'blog_id'   => $blog_id,
				'post_id'   => (int) $r->ID,
				'post_type' => $r->post_type,
				'title'     => trim($r->post_title),
			];
			$log[] = sprintf('    [%s] ID=%d | "%s"', $r->post_type, $r->ID, $r->post_title);
		}

		restore_current_blog();
	}

	$log[] = 'Всего источников (опубликованных записей): ' . count($sources);

	// === ШАГ 2. Переключаемся на целевой сайт 8 ===
	switch_to_blog($target_blog_id);

	$log[] = '';
	$log[] = '=== ЦЕЛЕВОЙ САЙТ ' . $target_blog_id . ' ===';

	// Карта «источник → term_id», хранится в option на сайте 8
	$map = get_option('departure_tag_map', []);
	if (!is_array($map)) {
		$map = [];
	}
	$log[] = 'Текущая карта привязок: ' . count($map) . ' записей.';

	$desired_term_ids = [];
	$created_names    = [];
	$renamed_pairs    = [];
	$site_created     = 0;
	$site_renamed     = 0;
	$site_existing    = 0;
	$site_deleted     = 0;
	$site_errors      = 0;

	// === ШАГ 3. Создание/переименование меток на сайте 8 ===
	foreach ($sources as $key => $src) {
		$name = $src['title'];
		if ($name === '') {
			$log[] = sprintf('  Пропуск %s: пустой заголовок', $key);
			continue;
		}

		$term_id = isset($map[$key]) ? (int) $map[$key] : 0;

		// A. Если в карте есть term_id — проверяем, что термин существует
		if ($term_id) {
			$term = get_term($term_id, 'departure_tag');
			if ($term && !is_wp_error($term)) {
				if ($term->name !== $name) {
					$old_name = $term->name;
					$updated  = wp_update_term($term->term_id, 'departure_tag', ['name' => $name]);
					if (is_wp_error($updated)) {
						$site_errors++;
						$log[] = sprintf('  Ошибка переименования «%s» → «%s»: %s', $old_name, $name, $updated->get_error_message());
					} else {
						$site_renamed++;
						$renamed_pairs[] = sprintf('%s: «%s» → «%s»', $key, $old_name, $name);
						$log[] = sprintf('  Переименована: %s «%s» → «%s»', $key, $old_name, $name);
					}
				} else {
					$site_existing++;
				}
				$desired_term_ids[$term->term_id] = true;
				continue;
			}
			// термин в карте есть, но в БД его нет — сбрасываем
			$log[] = sprintf('  %s: term_id=%d из карты не найден, ищем/создаём заново', $key, $term_id);
		}

		// B. Ищем по имени
		$existing_term = term_exists($name, 'departure_tag');
		if ($existing_term) {
			$term_id = (int) (is_array($existing_term) ? $existing_term['term_id'] : $existing_term);
			$map[$key] = $term_id;
			$site_existing++;
			$desired_term_ids[$term_id] = true;
			$log[] = sprintf('  %s: найден существующий термин «%s» (term_id=%d)', $key, $name, $term_id);
			continue;
		}

		// C. Создаём
		$inserted = wp_insert_term($name, 'departure_tag');
		if (is_wp_error($inserted)) {
			// если термин уже есть (гонка/кэш) — берём его
			if ($inserted->get_error_code() === 'term_exists') {
				$term_id = (int) $inserted->get_error_data();
				$map[$key] = $term_id;
				$site_existing++;
				$desired_term_ids[$term_id] = true;
				$log[] = sprintf('  %s: термин «%s» уже существует (term_id=%d)', $key, $name, $term_id);
			} else {
				$site_errors++;
				$log[] = sprintf('  Ошибка создания «%s» (%s): %s', $name, $key, $inserted->get_error_message());
			}
			continue;
		}

		$term_id = (int) $inserted['term_id'];
		$map[$key] = $term_id;
		$site_created++;
		$created_names[] = $name;
		$desired_term_ids[$term_id] = true;
		$log[] = sprintf('  Создана: «%s» (term_id=%d, источник %s)', $name, $term_id, $key);
	}

	// === ШАГ 4. Удаление меток, которых больше нет среди источников ===
	$all_terms = get_terms([
		'taxonomy'   => 'departure_tag',
		'hide_empty' => false,
	]);

	$deleted_names = [];

	$log[] = '';
	$log[] = '=== УДАЛЕНИЕ ЛИШНИХ МЕТОК НА САЙТЕ ' . $target_blog_id . ' ===';
	if (is_wp_error($all_terms)) {
		$site_errors++;
		$log[] = '  Ошибка получения терминов: ' . $all_terms->get_error_message();
	} else {
		foreach ($all_terms as $term) {
			if (isset($desired_term_ids[$term->term_id])) {
				continue;
			}

			$deleted_result = wp_delete_term($term->term_id, 'departure_tag');

			if (is_wp_error($deleted_result)) {
				$site_errors++;
				$log[] = sprintf('  Ошибка удаления «%s»: %s', $term->name, $deleted_result->get_error_message());
			} elseif ($deleted_result) {
				$site_deleted++;
				$deleted_names[] = $term->name;
				$log[] = sprintf('  Удалена: «%s» (term_id=%d)', $term->name, $term->term_id);
			}
		}
		if ($site_deleted === 0) {
			$log[] = '  (лишних меток нет)';
		}
	}

	// Чистим карту от записей, которых больше нет
	$new_map = [];
	foreach ($map as $key => $term_id) {
		if (isset($sources[$key])) {
			$new_map[$key] = $term_id;
		}
	}
	update_option('departure_tag_map', $new_map, false);

	// === ШАГ 5. Итоги ===
	$log[] = '';
	$log[] = '=== ИТОГ ПО ЦЕЛЕВОМУ САЙТУ ' . $target_blog_id . ' ===';
	$log[] = sprintf(
		'  Создано: %d, переименовано: %d, уже было: %d, удалено: %d, ошибок: %d',
		$site_created,
		$site_renamed,
		$site_existing,
		$site_deleted,
		$site_errors
	);
	$log[] = '  Созданные метки: ' . ($created_names ? implode('; ', $created_names) : '(нет)');
	$log[] = '  Переименованные метки: ' . ($renamed_pairs ? implode('; ', $renamed_pairs) : '(нет)');
	$log[] = '  Удалённые метки: ' . ($deleted_names ? implode('; ', $deleted_names) : '(нет)');

	$total['created']  += $site_created;
	$total['renamed']  += $site_renamed;
	$total['existing'] += $site_existing;
	$total['deleted']  += $site_deleted;
	$total['errors']   += $site_errors;

	restore_current_blog();

	$log[] = '';
	$log[] = '##############################################';
	$log[] = '### ОБЩИЙ ИТОГ ###';
	$log[] = '##############################################';
	$log[] = sprintf(
		'  Создано: %d, переименовано: %d, уже было: %d, удалено: %d, ошибок: %d',
		$total['created'],
		$total['renamed'],
		$total['existing'],
		$total['deleted'],
		$total['errors']
	);

	return [
		'created'  => $total['created'],
		'renamed'  => $total['renamed'],
		'existing' => $total['existing'],
		'deleted'  => $total['deleted'],
		'errors'   => $total['errors'],
		'log'      => $log,
	];
}

/**
 * AJAX: получить HTML модалки по ID записи departure
 */
add_action('wp_ajax_get_departure_answer', 'departure_ajax_get_answer');
add_action('wp_ajax_nopriv_get_departure_answer', 'departure_ajax_get_answer');

function departure_ajax_get_answer()
{
	// Nonce (если включили проверку в JS)
	if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'wp_rest')) {
		wp_send_json_error(['message' => 'Bad nonce'], 403);
	}

	$post_id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
	if (!$post_id) {
		wp_send_json_error(['message' => 'Нет ID'], 400);
	}

	$post = get_post($post_id);
	if (!$post || $post->post_type !== 'departure' || $post->post_status !== 'publish') {
		wp_send_json_error(['message' => 'Запись не найдена'], 404);
	}

	// Рубрика (первая) — для label
	$cats = wp_get_post_terms($post->ID, 'departure_category');
	$label = (!is_wp_error($cats) && !empty($cats)) ? $cats[0]->name : '';

	// Контент: editor + (опционально) ACF-поле, если контент хранится там
	$content = apply_filters('the_content', $post->post_content);

	// Если контент пустой и есть ACF-поле answer — подхватим его
	if (trim(wp_strip_all_tags($content)) === '' && function_exists('get_field')) {
		$acf = get_field('answer', $post->ID);
		if ($acf) {
			$content = wpautop($acf);
		}
	}

	ob_start();
?>
	<div class="modal answer-modal answer-modal-<?php echo (int) $post->ID; ?> active">
		<div class="modal-content">
			<button type="button" class="close-modal">
				<svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M10.5 3.5L3.5 10.5" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
					<path d="M3.5 3.5L10.5 10.5" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" stroke="#535353" />
				</svg>
			</button>
			<div class="container-text-block">
				<?php if ($label) : ?>
					<div class="label"><?php echo esc_html($label); ?></div>
				<?php endif; ?>
				<div class="title"><?php echo esc_html($post->post_title); ?></div>
				<?php echo $content; ?>
				<?php if ($post_id === 25) { ?>
					<a href="#transfer" class="green-btn open-transfer">Оформить трансфер</a>
				<?php } ?>

			</div>
		</div>
	</div>
<?php
	$html = ob_get_clean();

	wp_send_json_success(['html' => $html]);
}

/**
 * AJAX: HTML блока .container-preparing по названию метки departure_tag
 */
add_action('wp_ajax_get_preparing_by_tag', 'departure_ajax_get_preparing_by_tag');
add_action('wp_ajax_nopriv_get_preparing_by_tag', 'departure_ajax_get_preparing_by_tag');

function departure_ajax_get_preparing_by_tag()
{
	// Nonce (тот же, что у модалки)
	if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'wp_rest')) {
		wp_send_json_error(['message' => 'Bad nonce'], 403);
	}

	$tag_name = isset($_POST['value']) ? sanitize_text_field(wp_unslash($_POST['value'])) : '';
	if ($tag_name === '') {
		wp_send_json_error(['message' => 'Нет названия метки'], 400);
	}

	// 1. Термин по имени
	$tag_term = get_term_by('name', $tag_name, 'departure_tag');

	// 2. Все рубрики
	$categories = get_terms([
		'taxonomy'   => 'departure_category',
		'hide_empty' => false,
		'orderby'    => 'term_order',
		'order'      => 'ASC',
	]);

	// 3. Записи departure с этой меткой
	$posts_with_tag = [];
	if ($tag_term && !is_wp_error($tag_term)) {
		$posts_with_tag = get_posts([
			'post_type'        => 'departure',
			'post_status'      => 'publish',
			'posts_per_page'   => -1,
			'suppress_filters' => false, // Позволяет плагину Intuitive Custom Post Order применять свои фильтры
			'tax_query'        => [
				[
					'taxonomy' => 'departure_tag',
					'field'    => 'term_id',
					'terms'    => $tag_term->term_id,
				],
			],
			'orderby'          => [
				'menu_order' => 'ASC',  // Порядок из плагина Intuitive Custom Post Order
				'title'      => 'ASC',  // Запасная сортировка для новых записей, которые ещё не двигали
			],
		]);
	}


	// 4. Группировка по рубрикам
	$posts_by_category = [];
	foreach ($posts_with_tag as $p) {
		$cats = wp_get_post_terms($p->ID, 'departure_category', ['fields' => 'ids']);
		if (is_wp_error($cats)) continue;
		foreach ($cats as $cat_id) {
			$posts_by_category[$cat_id][] = $p;
		}
	}

	// 5. Рендер HTML
	ob_start();
?>
	<?php if (!empty($categories) && !is_wp_error($categories)) : ?>
		<?php foreach ($categories as $cat) : ?>
			<?php
			$cat_posts = isset($posts_by_category[$cat->term_id]) ? $posts_by_category[$cat->term_id] : [];
			?>
			<div class="item-preparing">
				<div class="header-preparing">
					<?php
					$icon = function_exists('get_field') ? get_field('category_icon', 'departure_category_' . $cat->term_id) : '';
					if (is_array($icon) && !empty($icon['url'])) {
						$icon_url = $icon['url'];
					} elseif (is_numeric($icon)) {
						$icon_url = wp_get_attachment_image_url((int) $icon, 'thumbnail');
					} else {
						$icon_url = $icon;
					}
					?>
					<?php if (!empty($icon_url)) : ?>
						<img src="<?php echo esc_url($icon_url); ?>" width="50" height="33" alt="<?php echo esc_attr($cat->name); ?>">
					<?php else : ?>
						<svg width="35" height="24" viewBox="0 0 35 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<circle cx="17.5" cy="12" r="8" stroke="white" stroke-width="1.2" />
						</svg>
					<?php endif; ?>
					<div class="title-preparing"><?php echo esc_html($cat->name); ?></div>
				</div>
				<div class="body-preparing">
					<?php if (!empty($cat_posts)) : ?>
						<ul class="list-preparing">
							<?php foreach ($cat_posts as $p) : ?>
								<li class="open-answer-popup" data-id="<?php echo (int) $p->ID; ?>">
									<?php echo esc_html($p->post_title); ?>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php else : ?>
						<ul class="list-preparing">
							<li class="list-preparing-empty">Нет материалов</li>
						</ul>
					<?php endif; ?>
				</div>
			</div>
		<?php endforeach; ?>
	<?php else : ?>
		<p>Рубрики не найдены.</p>
	<?php endif; ?>
<?php
	$html = ob_get_clean();

	wp_send_json_success(['html' => $html]);
}



add_action('wp_ajax_get_contract_iframe', 'get_contract_iframe_ajax');
add_action('wp_ajax_nopriv_get_contract_iframe', 'get_contract_iframe_ajax');

function get_contract_iframe_ajax()
{
	// Nonce (если включили проверку в JS)
	if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'wp_rest')) {
		wp_send_json_error(['message' => 'Bad nonce'], 403);
	}

	$deal_id = isset($_POST['deal_id']) ? (int) $_POST['deal_id'] : 0;
	if (!$deal_id) {
		wp_send_json_error(['message' => 'Нет ID'], 400);
	}

	$user_id = get_current_user_id();

	$acf_user_key  = 'user_' . $user_id;

	// Достаём все договоры из повторителя
	$consents_list = get_field('consents_list', $acf_user_key);
	if (!is_array($consents_list)) {
		$consents_list = [];
	}

	// Ищем строку, привязанную к текущей сделке
	$contract_row = null;
	foreach ($consents_list as $row) {
		if ((int)($row['contract_id_deal'] ?? 0) === (int)$deal_id) {
			$contract_row = $row;
			break;
		}
	}

	// contract_link может быть ID, массивом или URL — приводим к URL
	$link = null;
	$raw_link = $contract_row['contract_link'] ?? null;

	if (is_array($raw_link)) {
		$link = $raw_link['url'] ?? null;
	} elseif (is_numeric($raw_link)) {
		$link = wp_get_attachment_url((int)$raw_link) ?: null;
	} elseif (is_string($raw_link) && $raw_link !== '') {
		$link = $raw_link;
	}

	ob_start();
?>

	<div class="sign-modal__header">
		<h3>Ознакомление и подписание договора</h3>
		<a href="<?php echo $link; ?>" target="_blank" class="download-link">Открыть PDF в новой вкладке</a>
	</div>

	<!-- 1. Окно просмотра PDF (фиксированная высота, например 55vh) -->
	<div class="sign-modal__viewer" id="pdf-viewer-container">
		<iframe src="<?php echo $link; ?>#view=FitH" width="100%" height="100%"></iframe>
	</div>

	<!-- 2. Нижняя панель подписания -->
	<div class="sign-modal__footer">
		<label class="sign-checkbox">
			<input type="checkbox" id="agree-contract">
			<span>Я ознакомился с условиями договора и согласен подписать его простой электронной подписью</span>
		</label>

		<!-- Шаг А: Кнопка отправки СМС-кода -->
		<div class="sign-step-send" id="sign-step-send">
			<button type="button" class="green-btn" id="send-sms-code-btn" disabled>
				Получить код по СМС
			</button>
		</div>

		<!-- Шаг Б: Ввод кода (появляется после отправки СМС) -->
		<div class="sign-step-verify" id="sign-step-verify" hidden>
			<input type="text" id="sms-code-input" maxlength="6" placeholder="Код из СМС" inputmode="numeric">
			<button type="button" class="green-btn" id="confirm-sign-btn">Подписать договор</button>
			<button type="button" class="resend-btn" id="resend-sms-btn" disabled>Отправить повторно (60с)</button>
		</div>
	</div>


<?php
	$html = ob_get_clean();

	wp_send_json_success(['html' => $html]);
}


function prof_start(string $label): void
{
	$GLOBALS['__prof'][$label] = microtime(true);
}

function prof_end(string $label): void
{
	if (!isset($GLOBALS['__prof'][$label])) return;
	$elapsed = round(microtime(true) - $GLOBALS['__prof'][$label], 3);
	$GLOBALS['__prof_results'][] = "{$label}: {$elapsed} сек.";
}

// Автоматически выводим отчёт в HTML-комментарий в самом низу страницы (видно в Ctrl+U / DevTools)
add_action('wp_footer', function () {
	if (!empty($GLOBALS['__prof_results'])) {
		echo "\n<!-- PROFILER:\n" . implode("\n", $GLOBALS['__prof_results']) . "\n-->\n";
	}
}, 999);


// Регистрация пункта меню «Журнал ПЭП» в админке WordPress
add_action('admin_menu', function () {
	add_menu_page(
		'Журнал подписаний ПЭП',
		'Журнал ПЭП',
		'manage_options',
		'pep-journal',
		'render_pep_journal_admin_page',
		'dashicons-yes-alt',
		26
	);
});

function render_pep_journal_admin_page()
{
	if (!current_user_can('manage_options')) {
		wp_die('Недостаточно прав для просмотра этой страницы.');
	}

	global $wpdb;

	$search = trim((string)($_GET['s'] ?? ''));

	// Выбираем все протоколы подписания из wp_options (новые сверху по option_id)
	$rows = $wpdb->get_results(
		"SELECT option_id, option_name, option_value
		 FROM {$wpdb->options}
		 WHERE option_name LIKE 'pep\_verify\_%'
		 ORDER BY option_id DESC",
		ARRAY_A
	);

	$records = [];
	foreach ($rows as $row) {
		$data = maybe_unserialize($row['option_value']);
		if (!is_array($data) || empty($data['operation_id'])) {
			continue;
		}

		// Фильтрация по строке поиска (ID операции, ФИО, документ, ID сделки, IP)
		if ($search !== '') {
			$haystack = implode(' ', [
				$data['operation_id'] ?? '',
				$data['doc_title'] ?? '',
				$data['client_name'] ?? '',
				(string)($data['deal_id'] ?? ''),
				$data['ip'] ?? '',
			]);
			if (mb_stripos($haystack, $search) === false) {
				continue;
			}
		}

		$records[] = $data;
	}

	// Пагинация (по 20 записей на страницу)
	$per_page     = 20;
	$total_items  = count($records);
	$total_pages  = max(1, (int)ceil($total_items / $per_page));
	$current_page = max(1, min($total_pages, (int)($_GET['paged'] ?? 1)));
	$offset       = ($current_page - 1) * $per_page;
	$page_items   = array_slice($records, $offset, $per_page);
?>
	<div class="wrap">
		<h1 class="wp-heading-inline">Журнал подписаний простой электронной подписью (ПЭП)</h1>
		<hr class="wp-header-end">

		<form method="get" style="margin: 16px 0; display: flex; gap: 8px; align-items: center;">
			<input type="hidden" name="page" value="pep-journal">
			<input
				type="search"
				name="s"
				value="<?php echo esc_attr($search); ?>"
				placeholder="Поиск по SIG-..., ФИО, документу или ID сделки"
				style="width: 340px;">
			<button type="submit" class="button">Найти</button>
			<?php if ($search !== ''): ?>
				<a href="<?php echo esc_url(admin_url('admin.php?page=pep-journal')); ?>" class="button">Сбросить</a>
			<?php endif; ?>
			<span style="margin-left: auto; color: #646970;">Всего записей: <strong><?php echo (int)$total_items; ?></strong></span>
		</form>

		<table class="wp-list-table widefat fixed striped table-view-list">
			<thead>
				<tr>
					<th style="width: 130px;">ID операции</th>
					<th style="width: 165px;">Дата и время</th>
					<th>Документ / Сделка</th>
					<th>Подписант и телефон</th>
					<th style="width: 130px;">IP-адрес</th>
					<th style="width: 220px;">SHA-256 (исходный / итоговый)</th>
					<th style="width: 160px;">Действия</th>
				</tr>
			</thead>
			<tbody>
				<?php if (empty($page_items)): ?>
					<tr>
						<td colspan="7" style="text-align: center; padding: 24px; color: #646970;">
							Записей о подписании документов пока не найдено.
						</td>
					</tr>
				<?php else: ?>
					<?php foreach ($page_items as $item):
						$op_id      = (string)($item['operation_id'] ?? '');
						$deal_id    = (int)($item['deal_id'] ?? 0);
						$verify_url = add_query_arg('op', $op_id, home_url('/verify'));
						$signed_url = (string)($item['signed_url'] ?? '');

						// Если signed_url не сохранялся в option, пробуем достать его из user_meta
						if ($signed_url === '' && !empty($item['user_id']) && $deal_id > 0) {
							$u_meta     = get_user_meta((int)$item['user_id'], "signed_contract_{$deal_id}", true);
							$signed_url = is_array($u_meta) ? (string)($u_meta['signed_url'] ?? '') : '';
						}

						$src_hash = (string)($item['source_pdf_hash'] ?? '');
						$sgn_hash = (string)($item['signed_pdf_hash'] ?? '');
					?>
						<tr>
							<td>
								<strong style="font-family: monospace; font-size: 13px; color: #157347;">
									<?php echo esc_html($op_id); ?>
								</strong>
							</td>
							<td><?php echo esc_html($item['signed_at'] ?? '—'); ?></td>
							<td>
								<strong><?php echo esc_html($item['doc_title'] ?? '—'); ?></strong>
								<?php if ($deal_id > 0): ?>
									<div style="color: #646970; font-size: 12px;">Сделка Битрикс24: #<?php echo $deal_id; ?></div>
								<?php endif; ?>
							</td>
							<td>
								<div><strong><?php echo esc_html($item['client_name'] ?? '—'); ?></strong></div>
								<div style="color: #646970; font-size: 12px;"><?php echo esc_html($item['phone_masked'] ?? '—'); ?></div>
							</td>
							<td><code><?php echo esc_html($item['ip'] ?? '—'); ?></code></td>
							<td style="font-family: monospace; font-size: 11px; color: #50575e;">
								<?php if ($src_hash !== ''): ?>
									<div title="<?php echo esc_attr($src_hash); ?>">
										Исх: <?php echo esc_html(substr($src_hash, 0, 10) . '…' . substr($src_hash, -6)); ?>
									</div>
								<?php endif; ?>
								<?php if ($sgn_hash !== ''): ?>
									<div title="<?php echo esc_attr($sgn_hash); ?>">
										Подп: <?php echo esc_html(substr($sgn_hash, 0, 10) . '…' . substr($sgn_hash, -6)); ?>
									</div>
								<?php endif; ?>
							</td>
							<td>
								<div style="display: flex; flex-direction: column; gap: 5px;">
									<a href="<?php echo esc_url($verify_url); ?>" target="_blank" class="button button-small">
										Проверка (/verify) ↗
									</a>
									<?php if ($signed_url !== ''): ?>
										<a href="<?php echo esc_url($signed_url); ?>" target="_blank" class="button button-small button-primary">
											Скачать PDF ↗
										</a>
									<?php endif; ?>
								</div>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>

		<?php if ($total_pages > 1): ?>
			<div class="tablenav bottom">
				<div class="tablenav-pages">
					<?php
					echo paginate_links([
						'base'      => add_query_arg('paged', '%#%'),
						'format'    => '',
						'prev_text' => '&laquo;',
						'next_text' => '&raquo;',
						'total'     => $total_pages,
						'current'   => $current_page,
					]);
					?>
				</div>
			</div>
		<?php endif; ?>
	</div>
<?php
}
