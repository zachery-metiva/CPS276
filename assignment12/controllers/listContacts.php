<?php
/**
 * listContacts.php — Fetch GET controller (not an HTML page)
 *
 * js/updateDeleteContacts.js asks for every contact when the Update/Delete
 * page opens and after each update or delete. This file reads the contacts
 * table and returns JSON. It maps fname/zip to first_name/zip_code so the
 * JavaScript never uses database column names.
 */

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

$pdo = new PdoMethods();
$rows = safeQuery(function () use ($pdo) {
    return $pdo->selectNotBinded('SELECT * FROM contacts ORDER BY lname, fname');
});

// PdoMethods returns the string "error" when the query fails (not an array).
if (!is_array($rows)) {
    echo json_encode([
        'error' => true,
        'message' => 'Could not load the contacts. Please try again later.',
        'contacts' => []
    ]);
    exit;
}

$contacts = [];
foreach ($rows as $row) {
    $contacts[] = [
        'id' => (int)$row['id'],
        'first_name' => $row['fname'],
        'last_name' => $row['lname'],
        'address' => $row['address'],
        'city' => $row['city'],
        'state' => $row['state'],
        'zip_code' => $row['zip'],
        'phone' => $row['phone'],
        'email' => $row['email']
    ];
}

// Empty table is still success: error false and contacts: []
echo json_encode([
    'error' => false,
    'message' => 'OK',
    'contacts' => $contacts
]);
