<?php
/* Gets every name in alphabetical order and returns them as HTML inside the shared JSON shape */
header('Content-Type: application/json');

/* Keep any PDO error text out of the JSON reply */
ob_start();

require_once '../classes/Pdo_methods.php';

function respond($payload) {
	ob_end_clean();
	echo json_encode($payload);
	exit;
}

$pdo = new PdoMethods();
/* Catch a failed connection too (dbOpen returns nothing, so prepare() throws) */
try {
	$records = $pdo->selectNotBinded("SELECT name FROM names ORDER BY name ASC");
} catch (Throwable $e) {
	$records = 'error';
}

if ($records === 'error') {
	respond(['masterstatus' => 'error', 'msg' => 'There was an error retrieving the names.']);
}

if (count($records) === 0) {
	$html = '<p>No names to display</p>';
} else {
	$html = '';
	foreach ($records as $row) {
		/* Escape on output so a name can never inject HTML into the page */
		$html .= '<p>' . htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') . '</p>';
	}
}

respond(['masterstatus' => 'success', 'msg' => '', 'names' => $html]);
?>
