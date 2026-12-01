<?php
/*
==========================================================================
ASSIGNMENT 11 QUESTIONS AND ANSWERS
==========================================================================

1. When the user adds a name, what does JavaScript send, what does PHP
   read, and what must PHP send back?

   names.addName() in js/main.js builds an object with one property, name,
   set to whatever the user typed in the text box. JSON.stringify turns it
   into a JSON string, and fetch sends it to php/addName.php using the
   POST method with a Content-Type header of application/json, so the
   request body looks like {"name":"Amy Adams"}. PHP reads that raw body
   with file_get_contents('php://input') and turns it back into an array
   with json_decode($raw, true), so the value is in $data['name']. PHP
   then rearranges it to "Adams, Amy" and inserts it with otherBinded().
   It must send back a JSON object with a masterstatus property ("success"
   or "error") and a msg property holding the message to show. main.js
   checks json.masterstatus to decide what to do and puts json.msg into
   the #msg paragraph.

2. Why should every PHP reply use the same JSON shape (success vs error)?

   main.js handles every reply with the same pattern: parse the JSON,
   check json.masterstatus, and show json.msg. If addName.php,
   clearNames.php and displayNames.php always answer with the same keys,
   JavaScript never has to guess what came back, and one simple if
   statement tells a success from an error. If one file returned a plain
   string or used different key names, JSON.parse could fail or json.msg
   would be undefined, and the user would see nothing or the word
   "undefined". The shared shape is a contract between the front end and
   the back end. In my files the respond() function builds that shape
   every time, so it cannot drift.

3. Why is $_POST empty when JavaScript sends JSON, and what do you use
   instead (php://input)?

   PHP only fills $_POST when the request body is form encoded
   (application/x-www-form-urlencoded or multipart/form-data), which is
   what a normal HTML form sends. Our fetch call sends a raw JSON string
   with a Content-Type of application/json, and PHP does not parse JSON
   automatically, so $_POST stays empty. Instead I read the raw request
   body with file_get_contents('php://input'), which is a read only stream
   of the body exactly as it was sent, and then decode it with
   json_decode($raw, true) to get an associative array.

4. After a successful add or clear, why fetch the name list again instead
   of only changing the page in JavaScript?

   The database is the single source of truth. Fetching the list again
   from displayNames.php guarantees the page shows exactly what is stored,
   in the alphabetical order MySQL produced with ORDER BY name ASC,
   including names another user or another browser tab may have added in
   the meantime. If JavaScript only edited the page, it would have to redo
   the sorting itself and could show a name that never actually saved, or
   keep showing names that were deleted. That is why main.js calls
   names.displayNames() after both addName and clearNames.

5. Why do names live in PHP and MySQL, not only in JavaScript?

   JavaScript variables live in one browser tab. They disappear when the
   page is refreshed or closed, and every visitor has their own separate
   copy. Storing the names in MySQL through PHP makes them persistent
   (they survive refreshes and server restarts) and shared (everyone who
   loads the page sees the same list). It also keeps the data and the
   database credentials on the server, where the user cannot see or change
   them, and lets PHP validate the input and use prepared statements
   before anything is saved.

==========================================================================

This file receives the JSON sent by names.addName() in js/main.js,
rearranges the name to "Last, First", saves it to the names table, and
replies with the shared JSON shape. displayNames.php and clearNames.php
use the same respond() pattern.
*/

/* Everything this file sends back is JSON */
header('Content-Type: application/json');

/* Pdo_methods echoes PDO error text when a query fails. Buffer output so that text
   cannot break the JSON reply; respond() throws the buffer away before sending. */
ob_start();

require_once '../classes/Pdo_methods.php';

/* Sends the one JSON shape every PHP file in this app uses, then stops */
function respond($status, $msg) {
	ob_end_clean();
	echo json_encode(['masterstatus' => $status, 'msg' => $msg]);
	exit;
}

/* $_POST is empty for a JSON body, so read the raw request body instead */
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data) || !isset($data['name']) || !is_string($data['name'])) {
	respond('error', 'No name was received.');
}

/* Trim the ends and collapse any run of spaces into one */
$fullName = trim(preg_replace('/\s+/', ' ', $data['name']));

if ($fullName === '') {
	respond('error', 'You must enter a name');
}

$parts = explode(' ', $fullName);

if (count($parts) < 2) {
	respond('error', 'Please enter a first and last name separated by a space.');
}

/* The last word is the last name; everything before it is the first name
   (so "Mary Ann Smith" becomes "Smith, Mary Ann") */
$lastName = array_pop($parts);
$firstName = implode(' ', $parts);
$formattedName = $lastName . ', ' . $firstName;

if (strlen($formattedName) > 255) {
	respond('error', 'That name is too long.');
}

/* Insert with a prepared statement so the user's text can never change the SQL */
$pdo = new PdoMethods();
$sql = "INSERT INTO names (name) VALUES (:name)";
$bindings = [
	[':name', $formattedName, 'str']
];
/* Catch a failed connection too (dbOpen returns nothing, so prepare() throws) */
try {
	$result = $pdo->otherBinded($sql, $bindings);
} catch (Throwable $e) {
	$result = 'error';
}

if ($result === 'error') {
	respond('error', 'There was an error adding the name.');
}

respond('success', 'Name added');
?>
