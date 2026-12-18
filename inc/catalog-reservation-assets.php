<?php

/**
 * Подключение ассетов двухшаговой формы на странице каталога.
 * Подключать этот файл из functions.php через require_once.
 */
add_action('wp_enqueue_scripts', function () {
	if (!is_page('catalog')) {
		return;
	}

	$secure_id = isset($_GET['secure_id'])
		? sanitize_text_field(wp_unslash($_GET['secure_id']))
		: '';

	$sales = isset($_GET['sales'])
		? sanitize_text_field(wp_unslash($_GET['sales']))
		: '';

	// secure_id обслуживается формой из header; sales — только для анонимного доступа.
	$has_steps_modal = ($secure_id !== '') || (!is_user_logged_in() && ($sales === 'access2027' || $sales === 'friend'));

	if (!$has_steps_modal) {
		return;
	}

	$theme_dir = get_template_directory();
	$theme_uri = get_template_directory_uri();
	$css_file = $theme_dir . '/assets/css/reserv-modal-steps.css';
	$js_file = $theme_dir . '/assets/js/reserv-modal-steps.js';

	if (is_readable($css_file)) {
		wp_enqueue_style(
			'catalog-reserv-modal-steps',
			$theme_uri . '/assets/css/reserv-modal-steps.css',
			[],
			(string) filemtime($css_file)
		);
	}

	if (is_readable($js_file)) {
		wp_enqueue_script(
			'catalog-reserv-modal-steps',
			$theme_uri . '/assets/js/reserv-modal-steps.js',
			[],
			(string) filemtime($js_file),
			true
		);
	}
}, 20);
