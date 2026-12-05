<?php
/**
 * RUDRAKSH - User Logout
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

unset(
    $_SESSION['user_id'],
    $_SESSION['user_logged_in'],
    $_SESSION['user'],
    $_SESSION['user_name'],
    $_SESSION['user_email'],
    $_SESSION['user_reset_email'],
    $_SESSION['user_reset_step'],
    $_SESSION['user_reset_verified'],
    $_SESSION['user_reset_prg'],
    $_SESSION['user_reset_started_at'],
    $_SESSION['redirect_after_login']
);

if (session_status() === PHP_SESSION_ACTIVE) {
    @session_regenerate_id(true);
}

flash_set('info', 'You have been signed out successfully.');
redirect(BASE_URL . 'login.php');
