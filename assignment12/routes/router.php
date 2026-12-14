<?php
/**
 * router.php - chooses which HTML view to show, after checking access
 *
 * Reads ?page= from the URL. This is a page request, not Fetch.
 * Fetch skips this file and calls controllers/addContact.php (etc.) directly.
 *
 * Each view file defines init(). That function returns an HTML string; it does not echo.
 * index.php echoes $nav and $content.
 *
 *   login                 → anyone
 *   welcome, addContact,
 *   updateDeleteContacts  → signed-in staff or admin (requireLogin)
 *   addAdmin,
 *   updateDeleteAdmins    → admin only (requireAdmin logs staff out)
 *   no page / unknown     → redirect to index.php?page=login
 */
require_once __DIR__ . '/../includes/security.php';

$page = $_GET['page'] ?? '';

// Pages any signed-in user (staff or admin) may open.
$staffPages = [
    'welcome' => 'welcome.php',
    'addContact' => 'addContactForm.php',
    'updateDeleteContacts' => 'updateDeleteContacts.php'
];

// Pages only an admin may open.
$adminPages = [
    'addAdmin' => 'addAdminForm.php',
    'updateDeleteAdmins' => 'updateDeleteAdmins.php'
];

if ($page === 'login') {
    require_once __DIR__ . '/../views/loginForm.php';
    $content = init();
} else if (array_key_exists($page, $staffPages)) {
    requireLogin(); // not signed in → login page
    require_once __DIR__ . '/../views/' . $staffPages[$page];
    $content = init();
} else if (array_key_exists($page, $adminPages)) {
    requireAdmin(); // staff or not signed in → logged out and sent to login
    require_once __DIR__ . '/../views/' . $adminPages[$page];
    $content = init();
} else {
    // index.php with no page, or a page name that does not exist.
    redirectToLogin();
}
