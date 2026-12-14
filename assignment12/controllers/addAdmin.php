<?php
/**
 * addAdmin.php - Fetch POST controller (not an HTML page)
 *
 * js/addAdmin.js sends first_name, last_name, email, password, and status.
 * This file validates every field, rejects an email that is already in the
 * admins table, hashes the password with password_hash(), and inserts the account.
 * The admins table holds both staff and admin accounts (status column).
 */

require_once __DIR__ . '/../classes/Validation.php';
require_once __DIR__ . '/../classes/Pdo_methods.php';

header('Content-Type: application/json');

/* Runs one PdoMethods call; captures anything it prints so the JSON stays valid. */
function safeQuery(callable $query) {
    ob_start();
    try {
        $result = $query();
    } catch (Throwable $e) {
        $result = 'error';
    }
    ob_end_clean();
    return $result;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'error' => true,
        'message' => 'Use POST to add an admin.'
    ]);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data)) {
    echo json_encode([
        'error' => true,
        'message' => 'Invalid JSON.'
    ]);
    exit;
}

$values = [
    'first_name' => trim($data['first_name'] ?? ''),
    'last_name' => trim($data['last_name'] ?? ''),
    'email' => trim($data['email'] ?? ''),
    'password' => $data['password'] ?? '',
    'status' => trim($data['status'] ?? '')
];

$errors = [];
$validator = new Validation();

if ($values['first_name'] === '' || !$validator->checkFormat($values['first_name'], 'name', 'You must enter a valid first name.')) {
    $errors['first_name'] = 'You must enter a valid first name.';
}
if ($values['last_name'] === '' || !$validator->checkFormat($values['last_name'], 'name', 'You must enter a valid last name.')) {
    $errors['last_name'] = 'You must enter a valid last name.';
}
if ($values['email'] === '' || !$validator->checkFormat($values['email'], 'email', 'You must enter a valid email address.')) {
    $errors['email'] = 'You must enter a valid email address.';
}
if ($values['password'] === '' || !$validator->checkFormat($values['password'], 'password', 'Password must be at least 8 characters and include an uppercase letter, a number, and a symbol.')) {
    $errors['password'] = 'Password must be at least 8 characters and include an uppercase letter, a number, and a symbol.';
}
// Only the two dropdown values are accepted ("0" is "Please Select a Status").
if ($values['status'] !== 'staff' && $values['status'] !== 'admin') {
    $errors['status'] = 'You must select a status.';
}

$pdo = new PdoMethods();

// Duplicate check runs only on a well-formed email. No two accounts may share one.
if (!isset($errors['email'])) {
    $existing = safeQuery(function () use ($pdo, $values) {
        return $pdo->selectBinded('SELECT id FROM admins WHERE email = :email', [
            [':email', $values['email'], 'str'],
        ]);
    });

    if (!is_array($existing)) {
        echo json_encode([
            'error' => true,
            'message' => 'There was an error adding the admin. Please try again later.'
        ]);
        exit;
    }

    if (count($existing) > 0) {
        $errors['email'] = 'There is already an account with that email address.';
    }
}

if (count($errors) > 0) {
    echo json_encode([
        'error' => true,
        'message' => 'Please correct the errors below.',
        'errors' => $errors
    ]);
    exit;
}

// Never store the plain password. password_hash() salts and hashes it.
$hash = password_hash($values['password'], PASSWORD_DEFAULT);

$sql = 'INSERT INTO admins (fname, lname, email, password, status) VALUES (:fname, :lname, :email, :password, :status)';
$bindings = [
    [':fname', $values['first_name'], 'str'],
    [':lname', $values['last_name'], 'str'],
    [':email', $values['email'], 'str'],
    [':password', $hash, 'str'],
    [':status', $values['status'], 'str'],
];
$result = safeQuery(function () use ($pdo, $sql, $bindings) {
    return $pdo->otherBinded($sql, $bindings);
});

if ($result !== 'noerror') {
    echo json_encode([
        'error' => true,
        'message' => 'There was an error adding the admin. Please try again later.'
    ]);
    exit;
}

echo json_encode([
    'error' => false,
    'message' => 'Admin Information Added'
]);
