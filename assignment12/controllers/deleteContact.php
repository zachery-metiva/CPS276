<?php
/**
 * deleteContact.php — Fetch POST controller (not an HTML page)
 *
 * js/updateDeleteContacts.js sends { "id": 12 } for ONE row (the Delete
 * button on that row). This file deletes that contact and returns JSON.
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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'error' => true,
        'message' => 'Use POST to delete a contact.'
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
        'message' => 'Invalid contact id.'
    ]);
    exit;
}

$pdo = new PdoMethods();
$sql = 'DELETE FROM contacts WHERE id = :id';
$bindings = [
    [':id', $id, 'int'],
];
$result = safeQuery(function () use ($pdo, $sql, $bindings) {
    return $pdo->otherBinded($sql, $bindings);
});

if ($result !== 'noerror') {
    echo json_encode([
        'error' => true,
        'message' => 'There was a problem deleting this contact. Please try again later.'
    ]);
    exit;
}

echo json_encode([
    'error' => false,
    'message' => 'Contact Deleted'
]);
