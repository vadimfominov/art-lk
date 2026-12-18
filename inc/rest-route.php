<?php

define('REST_API_NAMESPACE', 'wp/v2');

define('REST_ROUTE_CUSTOM_LOGIN', '/custom-login');
define('REST_ROUTE_CUCTOM_REGISTER', '/custom-register');
define('REST_ROUTE_PASSWORD_RESET_REQUEST', '/password-reset/request');
define('REST_ROUTE_PASSWORD_RESET_CONFIRM', '/password-reset/confirm');

define('REST_ROUTE_UPDATE_USER_PASSWORD', 'update-user-password');
define('REST_ROUTE_GET_PROGRAM', 'get-program');
define('REST_ROUTE_CREATE_RESERV', 'create-reserv');
define('REST_ROUTE_GENERATE_LINK', 'generate-link');
define('REST_ROUTE_UPDATE_SERTIF', 'update-sertif');
define('REST_ROUTE_SET_INFO_FOR_DOCUMENT', 'set-info-for-document');
define('REST_ROUTE_LOADING_DOCUMENT', 'loading-document');

define('REST_ROUTE_HANDLE_TRANSFER_ACTION', 'handle-transfer-action');
define('REST_ROUTE_UPDATE_TRANSFER', 'update-transfer');
define('REST_ROUTE_UPDATE_WISHES', 'update-wishes');
define('REST_ROUTE_CREATE_DEAL_TRANSFER', 'create-deal-transfer');
define('REST_ROUTE_LINK_CHECK', 'link-check');
define('REST_ROUTE_LINK_TRANSFER_CHECK', 'link-transfer-check');
define('REST_ROUTE_SEND_INFO_DOCUMENT', 'send-info-document');
define('REST_ROUTE_LINK_DOCUMENT_CHECK', 'link-document-check');
define('REST_ROUTE_CREATE_DOCUMENT', 'create-document');
define('REST_ROUTE_LINK_PDF_DOCUMENT_CHECK', 'link-pdf-document-check');
define('REST_ROUTE_SEND_SIGN_CODE', 'send-sign-code');
define('REST_ROUTE_VERIFY_SIGN_CODE', 'verify-sign-code');


add_action('rest_api_init', function () {
	register_rest_route(REST_API_NAMESPACE, REST_ROUTE_CUSTOM_LOGIN, [
		'methods'  => 'POST',
		'callback' => 'customLogin',
		'permission_callback' => '__return_true',
	]);
	register_rest_route(REST_API_NAMESPACE, REST_ROUTE_CUCTOM_REGISTER, [
		'methods' => 'POST',
		'callback' => 'customRegister',
		'permission_callback' => '__return_true',
	]);
	register_rest_route(REST_API_NAMESPACE, REST_ROUTE_PASSWORD_RESET_REQUEST, [
		'methods' => 'POST',
		'callback' => 'passwordResetRequest',
		'permission_callback' => '__return_true',
	]);

	register_rest_route(REST_API_NAMESPACE, REST_ROUTE_PASSWORD_RESET_CONFIRM, [
		'methods' => 'POST',
		'callback' => 'passwordResetConfirm',
		'permission_callback' => '__return_true',
	]);

	register_rest_route(REST_API_NAMESPACE, REST_ROUTE_UPDATE_USER_PASSWORD, [
		'methods' => 'POST',
		'callback' => 'updateUserPassword',
		'permission_callback' => 'is_user_logged_in'
	]);

	register_rest_route(REST_API_NAMESPACE, REST_ROUTE_GET_PROGRAM, [
		'methods' => 'POST',
		'callback' => 'getProgram',
		'permission_callback' => 'is_user_logged_in'
	]);

	register_rest_route(REST_API_NAMESPACE, REST_ROUTE_CREATE_RESERV, [
		'methods' => 'POST',
		'callback' => 'createReserv',
		'permission_callback' => 'is_user_logged_in'
	]);

	register_rest_route(REST_API_NAMESPACE, REST_ROUTE_GENERATE_LINK, [
		'methods'  => 'POST',
		'callback' => 'generateLink',
		'permission_callback' => '__return_true',
	]);

	register_rest_route(REST_API_NAMESPACE, REST_ROUTE_UPDATE_SERTIF, [
		'methods'  => 'POST',
		'callback' => 'updateSertif',
		'permission_callback' => '__return_true',
	]);

	register_rest_route(REST_API_NAMESPACE, REST_ROUTE_SET_INFO_FOR_DOCUMENT, [
		'methods'  => 'POST',
		'callback' => 'setInfoForDocument',
		'permission_callback' => '__return_true',
	]);

	register_rest_route(REST_API_NAMESPACE, REST_ROUTE_LOADING_DOCUMENT, [
		'methods'  => 'POST',
		'callback' => 'loadingDocument',
		'permission_callback' => '__return_true',
	]);

	register_rest_route(REST_API_NAMESPACE, REST_ROUTE_HANDLE_TRANSFER_ACTION, [
		'methods'  => 'POST',
		'callback' => 'handleTransferAction',
		'permission_callback' => '__return_true',
	]);

	register_rest_route(REST_API_NAMESPACE, REST_ROUTE_UPDATE_TRANSFER, [
		'methods'  => 'POST',
		'callback' => 'updateTransfer',
		'permission_callback' => '__return_true',
	]);

	register_rest_route(REST_API_NAMESPACE, REST_ROUTE_UPDATE_WISHES, [
		'methods'  => 'POST',
		'callback' => 'updateWishes',
		'permission_callback' => '__return_true',
	]);

	register_rest_route(REST_API_NAMESPACE, REST_ROUTE_CREATE_DEAL_TRANSFER, [
		'methods'  => 'POST',
		'callback' => 'createDealTransfer',
		'permission_callback' => '__return_true',
	]);

	register_rest_route(REST_API_NAMESPACE, REST_ROUTE_LINK_CHECK, [
		'methods'  => 'POST',
		'callback' => 'linkCheck',
		'permission_callback' => '__return_true',
	]);

	register_rest_route(REST_API_NAMESPACE, REST_ROUTE_LINK_TRANSFER_CHECK, [
		'methods'  => 'POST',
		'callback' => 'linkTransferCheck',
		'permission_callback' => '__return_true',
	]);

	register_rest_route(REST_API_NAMESPACE, REST_ROUTE_SEND_INFO_DOCUMENT, [
		'methods'  => 'POST',
		'callback' => 'sendInfoDocument',
		'permission_callback' => '__return_true',
	]);

	register_rest_route(REST_API_NAMESPACE, REST_ROUTE_LINK_DOCUMENT_CHECK, [
		'methods'  => 'POST',
		'callback' => 'linkDocumentCheck',
		'permission_callback' => '__return_true',
	]);

	register_rest_route(REST_API_NAMESPACE, REST_ROUTE_CREATE_DOCUMENT, [
		'methods'  => 'POST',
		'callback' => 'createDocument',
		'permission_callback' => '__return_true',
	]);

	register_rest_route(REST_API_NAMESPACE, REST_ROUTE_LINK_PDF_DOCUMENT_CHECK, [
		'methods'  => 'POST',
		'callback' => 'linkPdfDocumentCheck',
		'permission_callback' => '__return_true',
	]);

	register_rest_route(REST_API_NAMESPACE, REST_ROUTE_SEND_SIGN_CODE, [
		'methods'  => 'POST',
		'callback' => 'sendSignCode',
		'permission_callback' => '__return_true',
	]);

	register_rest_route(REST_API_NAMESPACE, REST_ROUTE_VERIFY_SIGN_CODE, [
		'methods'  => 'POST',
		'callback' => 'verifySignCode',
		'permission_callback' => '__return_true',
	]);

});
