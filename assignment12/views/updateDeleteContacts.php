<?php
/**
 * updateDeleteContacts.php — the Update/Delete Contacts page
 *
 * Shown when the URL is index.php?page=updateDeleteContacts.
 * This page is also the contact list. The table markup comes from
 * deleteContactsTable.php; js/updateDeleteContacts.js fills it with Fetch
 * and sends update or delete requests one row at a time.
 * This view does not run SQL.
 */
require_once __DIR__ . '/deleteContactsTable.php';

function init() {
    $table = contactsTable();

    return <<<HTML
<div class="container-fluid mt-3">
  <h2>Update/Delete Contacts</h2>
  <!-- Loading, empty, success, and error sentences go here. -->
  <p id="listMessage"></p>
  {$table}
</div>
<script src="js/updateDeleteContacts.js"></script>
HTML;
}
