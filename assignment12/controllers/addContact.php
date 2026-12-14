<?php
/**
 * addContact.php - Fetch POST controller (not an HTML page)
 *
 * js/addContact.js sends JSON, this file validates every field, inserts the
 * contact into the contacts table, and returns JSON.
 *
 * JSON keys (first_name, zip_code) map to columns (fname, zip).
 * User text is bound, never concatenated into SQL.
 *
 * Flow:
 *   addContact.js  →  JSON POST  →  this file  →  Validation + PDO  →  JSON back
 */

require_once __DIR__ . '/../classes/Validation.php';
require_once __DIR__ . '/../classes/Pdo_methods.php';

header('Content-Type: application/json');

/* Runs one PdoMethods call and returns its result.
   PdoMethods echoes the PDO message when a query fails, which would break the
   JSON reply, so anything it prints is captured and thrown away. If the
   database cannot be reached at all, the call is turned into "error". */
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
        'message' => 'Use POST to add a contact.'
    ]);
    exit;
}

// JSON bodies do NOT land in $_POST. php://input is the raw request body.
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
    'address' => trim($data['address'] ?? ''),
    'city' => trim($data['city'] ?? ''),
    'state' => trim($data['state'] ?? ''),
    'zip_code' => trim($data['zip_code'] ?? ''),
    'phone' => trim($data['phone'] ?? ''),
    'email' => trim($data['email'] ?? '')
];

// Field-keyed errors become the JSON "errors" object JavaScript reads.
$errors = [];
$validator = new Validation();

// Empty OR bad format both fail. checkFormat uses the regex in Validation.php.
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
// "0" is the "Please Select a State" option in the HTML <select>.
if ($values['state'] === '' || $values['state'] === '0') {
    $errors['state'] = 'You must select a state.';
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

// Do NOT insert if anything failed. JavaScript shows each message under its field.
if (count($errors) > 0) {
    echo json_encode([
        'error' => true,
        'message' => 'Please correct the errors below.',
        'errors' => $errors
    ]);
    exit;
}

$pdo = new PdoMethods();
$sql = "INSERT INTO contacts (fname, lname, address, city, state, zip, phone, email) VALUES (:fname, :lname, :address, :city, :state, :zip, :phone, :email)";
$bindings = [
    [':fname', $values['first_name'], 'str'],
    [':lname', $values['last_name'], 'str'],
    [':address', $values['address'], 'str'],
    [':city', $values['city'], 'str'],
    [':state', $values['state'], 'str'],
    [':zip', $values['zip_code'], 'str'],
    [':phone', $values['phone'], 'str'],
    [':email', $values['email'], 'str'],
];
$result = safeQuery(function () use ($pdo, $sql, $bindings) {
    return $pdo->otherBinded($sql, $bindings); // "noerror" or "error"
});

if ($result !== 'noerror') {
    echo json_encode([
        'error' => true,
        'message' => 'There was an error adding the contact. Please try again later.'
    ]);
    exit;
}

echo json_encode([
    'error' => false,
    'message' => 'Contact Information Added'
]);
