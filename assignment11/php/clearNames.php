<?php
/* Removes every record from the names table and replies with the shared JSON shape */
header('Content-Type: application/json');

/* Keep any PDO error text out of the JSON reply */
ob_start();

require_once '../classes/Pdo_methods.php';

function respond($status, $msg) {
	ob_end_clean();
	echo json_encode(['masterstatus' => $status, 'msg' => $msg]);
	exit;
}

$pdo = new PdoMethods();
$result = $pdo->otherNotBinded("DELETE FROM names");

if ($result === 'error') {
	respond('error', 'There was an error clearing the names.');
}

respond('success', 'All names cleared');
?>
