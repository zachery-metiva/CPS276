<?php
/**
 * security.php - session and role checks
 *
 * index.php starts the session, then router.php calls these functions
 * before it loads a view. loginProc.php is the only file that puts
 * values into the session:
 *   $_SESSION['loggedIn'] = true
 *   $_SESSION['name']     = "First Last"
 *   $_SESSION['status']   = "staff" or "admin"
 *
 * Staff pages:  welcome, addContact, updateDeleteContacts
 * Admin pages:  everything staff can see plus addAdmin and updateDeleteAdmins
 */

/* True when someone has signed in during this session. */
function isLoggedIn() {
    return isset($_SESSION['loggedIn']) && $_SESSION['loggedIn'] === true;
}

/* True only for a signed-in user whose status is admin. */
function isAdmin() {
    return isLoggedIn() && ($_SESSION['status'] ?? '') === 'admin';
}

/* Empties the session, removes the session cookie, and destroys the session. */
function logoutUser() {
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }

    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
}

/* Sends the browser to the login page and stops the script so nothing else prints. */
function redirectToLogin() {
    header('Location: index.php?page=login');
    exit;
}

/* Staff and admin pages: anyone who is not signed in goes back to login. */
function requireLogin() {
    if (!isLoggedIn()) {
        logoutUser();
        redirectToLogin();
    }
}

/* Admin-only pages: a staff user (or a visitor) is logged out and sent to login. */
function requireAdmin() {
    if (!isAdmin()) {
        logoutUser();
        redirectToLogin();
    }
}
