<?php
/**
 * listAdmins.php - Fetch GET controller (not an HTML page)
 *
 * js/updateDeleteAdmins.js asks for every account when the Update/Delete
 * Admins page opens and after each update or delete. The SELECT names its
 * columns so the password hash is never read or sent to the browser.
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
    return $pdo->selectNotBinded('SELECT id, fname, lname, email, status FROM admins ORDER BY lname, fname');
});

if (!is_array($rows)) {
    echo json_encode([
        'error' => true,
        'message' => 'Could not load the admins. Please try again later.',
        'admins' => []
    ]);
    exit;
}

$admins = [];
foreach ($rows as $row) {
    $admins[] = [
        'id' => (int)$row['id'],
        'first_name' => $row['fname'],
        'last_name' => $row['lname'],
        'email' => $row['email'],
        'status' => $row['status']
    ];
}

echo json_encode([
    'error' => false,
    'message' => 'OK',
    'admins' => $admins
]);
