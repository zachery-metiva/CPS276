<?php
/**
 * updateDeleteAdmins.php - the Update/Delete Admins page (admins only)
 *
 * Shown when the URL is index.php?page=updateDeleteAdmins and the user is an admin.
 * The table markup comes from deleteAdminsTable.php; js/updateDeleteAdmins.js
 * fills it with Fetch and sends update or delete requests one row at a time.
 * Editing an account never changes its password.
 */
require_once __DIR__ . '/deleteAdminsTable.php';

function init() {
    $table = adminsTable();

    return <<<HTML
<div class="container mt-3">
  <h2>Update/Delete Admins</h2>
  <!-- Loading, empty, success, and error sentences go here. -->
  <p id="listMessage"></p>
  {$table}
</div>
<script src="js/updateDeleteAdmins.js"></script>
HTML;
}
