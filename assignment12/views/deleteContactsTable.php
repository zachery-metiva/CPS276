<?php
/**
 * deleteContactsTable.php - the contacts table shell used by updateDeleteContacts.php
 *
 * Returns the table HTML with an empty tbody. js/updateDeleteContacts.js
 * Fetch-GETs controllers/listContacts.php and fills one row per contact:
 * a text input for every field plus an Update and a Delete button.
 * Each <tr> stores the contact id in data-id so the buttons act on the right record.
 */
function contactsTable() {
    return <<<HTML
  <div id="contactsPanel" class="table-responsive">
    <table class="table table-striped table-bordered" id="contactsTable">
      <thead>
        <tr>
          <th>First Name</th>
          <th>Last Name</th>
          <th>Address</th>
          <th>City</th>
          <th>State</th>
          <th>Zip</th>
          <th>Phone</th>
          <th>Email</th>
          <th>Update</th>
          <th>Delete</th>
        </tr>
      </thead>
      <!-- JavaScript fills this tbody with inputs and buttons (renderContacts). -->
      <tbody id="contactsTableBody">
      </tbody>
    </table>
  </div>
HTML;
}
