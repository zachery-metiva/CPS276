<?php
/**
 * updateAdmin.php - Fetch POST controller (not an HTML page)
 *
 * js/updateDeleteAdmins.js sends one row's first_name, last_name, email,
 * status, and id. This file validates them, makes sure no OTHER account
 * already uses the email, and runs UPDATE. The password column is not in
 * the UPDATE, so editing an account leaves its password unchanged.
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
        'message' => 'Use POST to update an admin.'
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

$id = (int)($data['id'] ?? 0);
if ($id < 1) {
    echo json_encode([
        'error' => true,
        'message' => 'Invalid admin id.'
    ]);
    exit;
}

$values = [
    'first_name' => trim($data['first_name'] ?? ''),
    'last_name' => trim($data['last_name'] ?? ''),
    'email' => trim($data['email'] ?? ''),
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
if ($values['status'] !== 'staff' && $values['status'] !== 'admin') {
    $errors['status'] = 'You must select a status.';
}

$pdo = new PdoMethods();

// Another account (any id but this one) may not already have this email.
if (!isset($errors['email'])) {
    $existing = safeQuery(function () use ($pdo, $values, $id) {
        return $pdo->selectBinded('SELECT id FROM admins WHERE email = :email AND id <> :id', [
            [':email', $values['email'], 'str'],
            [':id', $id, 'int'],
        ]);
    });

    if (!is_array($existing)) {
        echo json_encode([
            'error' => true,
            'message' => 'There was an error updating the admin. Please try again later.'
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
        'message' => 'The admin was not updated: ' . implode(' ', array_values($errors)),
        'errors' => $errors
    ]);
    exit;
}

$sql = 'UPDATE admins SET fname = :fname, lname = :lname, email = :email, status = :status WHERE id = :id';
$bindings = [
    [':fname', $values['first_name'], 'str'],
    [':lname', $values['last_name'], 'str'],
    [':email', $values['email'], 'str'],
    [':status', $values['status'], 'str'],
    [':id', $id, 'int'],
];
$result = safeQuery(function () use ($pdo, $sql, $bindings) {
    return $pdo->otherBinded($sql, $bindings);
});

if ($result !== 'noerror') {
    echo json_encode([
        'error' => true,
        'message' => 'There was an error updating the admin. Please try again later.'
    ]);
    exit;
}

echo json_encode([
    'error' => false,
    'message' => 'Admin Information Updated'
]);
