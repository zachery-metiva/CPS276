<?php
/**
 * logout.php — ends the session and returns the user to the login page
 *
 * The Logout link in navigation.php points here. It is a normal page load.
 */
session_start();
require_once __DIR__ . '/includes/security.php';

logoutUser();
redirectToLogin();
