<?php
/**
 * loginProc.php — Fetch POST controller for the login form
 *
 * js/loginForm.js sends { email, password } as JSON. This file:
 *   1. checks that both fields are filled in and the email is formatted correctly
 *   2. looks up the account in the admins table by email
 *   3. compares the typed password to the stored hash with password_verify()
 *   4. on success, stores the user's name and status (role) in the session
 * It returns JSON; loginForm.js moves the browser to the welcome page.
 */

session_start();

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
        'message' => 'Use POST to log in.'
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

$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';

$errors = [];
$validator = new Validation();

if ($email === '' || !$validator->checkFormat($email, 'email', 'You must enter a valid email address.')) {
    $errors['email'] = 'You must enter a valid email address.';
}
// The login only needs a password to be entered; the strength rule applies when an account is created.
if ($password === '') {
    $errors['password'] = 'You must enter a password.';
}

if (count($errors) > 0) {
    echo json_encode([
        'error' => true,
        'message' => 'Please correct the errors below.',
        'errors' => $errors
    ]);
    exit;
}

$pdo = new PdoMethods();
$sql = 'SELECT id, fname, lname, password, status FROM admins WHERE email = :email';
$bindings = [
    [':email', $email, 'str'],
];
$rows = safeQuery(function () use ($pdo, $sql, $bindings) {
    return $pdo->selectBinded($sql, $bindings);
});

if (!is_array($rows)) {
    echo json_encode([
        'error' => true,
        'message' => 'There was a problem logging in. Please try again later.'
    ]);
    exit;
}

// Same message for a wrong email and a wrong password, so the form does not reveal which accounts exist.
if (count($rows) !== 1 || !password_verify($password, $rows[0]['password'])) {
    echo json_encode([
        'error' => true,
        'message' => 'Login credentials incorrect.'
    ]);
    exit;
}

$user = $rows[0];

// New session id after login, then store who the user is and what they may do.
session_regenerate_id(true);
$_SESSION['loggedIn'] = true;
$_SESSION['id'] = (int)$user['id'];
$_SESSION['name'] = $user['fname'] . ' ' . $user['lname'];
$_SESSION['status'] = $user['status'];

echo json_encode([
    'error' => false,
    'message' => 'Login successful',
    'redirect' => 'index.php?page=welcome'
]);
