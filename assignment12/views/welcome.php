<?php
/**
 * welcome.php - landing view after a successful login
 *
 * HTML only. No Fetch and no database on this screen.
 * The name comes from the session that loginProc.php filled in.
 * htmlspecialchars() keeps a name like O'Brien from breaking the HTML.
 */
function init(){
    $name = htmlspecialchars($_SESSION['name'] ?? '', ENT_QUOTES);
    $status = htmlspecialchars($_SESSION['status'] ?? '', ENT_QUOTES);

    return <<<HTML
    <h1>Welcome {$name}</h1>
    <p>You are logged in with {$status} access. Use the links above to manage the pages you have access to.</p>
HTML;
}
