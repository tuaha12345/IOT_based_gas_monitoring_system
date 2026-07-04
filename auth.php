<?php
/**
 * Authentication guard — include on protected pages or via .htaccess auto_prepend.
 * Public pages (no login required): login, registration, gas API, logout.
 */

if (defined('AUTH_GUARD_LOADED')) {
    return;
}

require_once __DIR__ . '/config.php';
initSession();

$publicPages = [
    'login.php',
    'registration.php',
    'gas_api.php',
    'logout.php',
];

$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? $_SERVER['PHP_SELF'] ?? '');

if (in_array($currentPage, $publicPages, true)) {
    if (in_array($currentPage, ['login.php', 'registration.php'], true) && isUserLoggedIn()) {
        header('Location: dashboard.php');
        exit;
    }

    define('AUTH_GUARD_LOADED', true);
    return;
}

if (!isUserLoggedIn()) {
    header('Location: login.php');
    exit;
}

define('AUTH_GUARD_LOADED', true);
