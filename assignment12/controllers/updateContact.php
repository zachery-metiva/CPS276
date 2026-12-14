<?php
/**
 * updateContact.php — Fetch POST controller (not an HTML page)
 *
 * js/updateDeleteContacts.js sends one row's edited fields plus its id
 * (from tr.dataset.id). This file validates with the same rules as add,
 * runs UPDATE on the contacts table, and returns JSON.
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
        'message' => 'Use POST to update a contact.'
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

// Which row to update. Garbage like "abc" becomes 0 and is rejected.
$id = (int)($data['id'] ?? 0);
if ($id < 1) {
    echo json_encode([
        'error' => true,
        'message' => 'Invalid contact id.'
    ]);
    exit;
}

$values = [
    'first_name' => trim($data['first_name'] ?? ''),
    'last_name' => trim($data['last_name'] ?? ''),
    'address' => trim($data['address'] ?? ''),
    'city' => trim($data['city'] ?? ''),
    'state' => trim($data['state'] ?? ''),
    'zip_code' => trim($data['zip_code'] ?? ''),
    'phone' => trim($data['phone'] ?? ''),
    'email' => trim($data['email'] ?? '')
];

// Same field rules as addContact.php. The database write happens only after these pass.
$errors = [];
$validator = new Validation();

if ($values['first_name'] === '' || !$validator->checkFormat($values['first_name'], 'name', 'You must enter a valid first name.')) {
    $errors['first_name'] = 'You must enter a valid first name.';
}
if ($values['last_name'] === '' || !$validator->checkFormat($values['last_name'], 'name', 'You must enter a valid last name.')) {
    $errors['last_name'] = 'You must enter a valid last name.';
}
if ($values['address'] === '' || !$validator->checkFormat($values['address'], 'address', 'You must enter a valid address.')) {
    $errors['address'] = 'You must enter a valid address.';
}
if ($values['city'] === '' || !$validator->checkFormat($values['city'], 'city', 'You must enter a valid city.')) {
    $errors['city'] = 'You must enter a valid city.';
}
if ($values['state'] === '' || $values['state'] === '0') {
    $errors['state'] = 'You must enter a state.';
}
if ($values['zip_code'] === '' || !$validator->checkFormat($values['zip_code'], 'zip', 'You must enter a valid zip code.')) {
    $errors['zip_code'] = 'You must enter a valid zip code.';
}
if ($values['phone'] === '' || !$validator->checkFormat($values['phone'], 'phone', 'You must enter a valid phone number.')) {
    $errors['phone'] = 'You must enter a valid phone number.';
}
if ($values['email'] === '' || !$validator->checkFormat($values['email'], 'email', 'You must enter a valid email address.')) {
    $errors['email'] = 'You must enter a valid email address.';
}

if (count($errors) > 0) {
    echo json_encode([
        'error' => true,
        'message' => 'The contact was not updated: ' . implode(' ', array_values($errors)),
        'errors' => $errors
    ]);
    exit; // Do not UPDATE.
}

$pdo = new PdoMethods();
$sql = "UPDATE contacts SET fname = :fname, lname = :lname, address = :address, city = :city, state = :state, zip = :zip, phone = :phone, email = :email WHERE id = :id";
$bindings = [
    [':fname', $values['first_name'], 'str'],
    [':lname', $values['last_name'], 'str'],
    [':address', $values['address'], 'str'],
    [':city', $values['city'], 'str'],
    [':state', $values['state'], 'str'],
    [':zip', $values['zip_code'], 'str'],
    [':phone', $values['phone'], 'str'],
    [':email', $values['email'], 'str'],
    [':id', $id, 'int'],
];
$result = safeQuery(function () use ($pdo, $sql, $bindings) {
    return $pdo->otherBinded($sql, $bindings);
});

if ($result !== 'noerror') {
    echo json_encode([
        'error' => true,
        'message' => 'There was an error updating the contact. Please try again later.'
    ]);
    exit;
}

echo json_encode([
    'error' => false,
    'message' => 'Contact Information Updated'
]);
