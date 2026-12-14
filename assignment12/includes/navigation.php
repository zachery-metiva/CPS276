<?php
/**
 * navigation.php - shared menu HTML, built from the user's role
 *
 * These hrefs are normal page loads (index.php?page=...). They are not Fetch.
 * router.php runs first, so $page is already set and the user has already
 * passed the security check for the page being shown.
 *
 * Login page (or nobody signed in): brand only, no links.
 * Staff: Add Contact, Update/Delete Contacts, Logout
 * Admin: Add Contact, Update/Delete Contacts, Add Admin, Update/Delete Admins, Logout
 */
$links = '';

if ($page !== 'login' && isLoggedIn()) {
    $links .= '<li class="nav-item"><a class="nav-link" href="index.php?page=addContact">Add Contact</a></li>';
    $links .= '<li class="nav-item"><a class="nav-link" href="index.php?page=updateDeleteContacts">Update/Delete Contacts</a></li>';

    // Only admins ever see the account links.
    if (isAdmin()) {
        $links .= '<li class="nav-item"><a class="nav-link" href="index.php?page=addAdmin">Add Admin</a></li>';
        $links .= '<li class="nav-item"><a class="nav-link" href="index.php?page=updateDeleteAdmins">Update/Delete Admins</a></li>';
    }

    $links .= '<li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>';
}

$nav=<<<HTML
    <nav class="navbar navbar-expand navbar-light bg-light mb-3">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php?page=welcome">Contact Manager</a>
            <ul class="navbar-nav me-auto">
                {$links}
            </ul>
        </div>
    </nav>
HTML;
