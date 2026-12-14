<?php
/**
 * deleteAdminsTable.php - the accounts table shell used by updateDeleteAdmins.php
 *
 * Returns the table HTML with an empty tbody. js/updateDeleteAdmins.js
 * Fetch-GETs controllers/listAdmins.php and fills one row per account:
 * inputs for first name, last name, and email, a status dropdown, and
 * Update and Delete buttons. Passwords and hashes are never shown.
 */
function adminsTable() {
    return <<<HTML
  <div id="adminsPanel" class="table-responsive">
    <table class="table table-striped table-bordered" id="adminsTable">
      <thead>
        <tr>
          <th>First Name</th>
          <th>Last Name</th>
          <th>Email</th>
          <th>Status</th>
          <th>Update</th>
          <th>Delete</th>
        </tr>
      </thead>
      <!-- JavaScript fills this tbody with inputs and buttons (renderAdmins). -->
      <tbody id="adminsTableBody">
      </tbody>
    </table>
  </div>
HTML;
}
