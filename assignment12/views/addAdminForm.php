<?php
/**
 * addAdminForm.php - HTML for the Add Admin screen only (admins only)
 *
 * The router calls init() after requireAdmin() passes.
 * js/addAdmin.js submits with Fetch to controllers/addAdmin.php, which
 * validates, checks for a duplicate email, hashes the password, and inserts.
 */
function init() {
    return <<<HTML

<div class="container mt-3">
  <h2>Add Admin</h2>
<p>Fields with * are required.</p>
<!-- Overall success/error sentence. JavaScript writes into this. -->
<p id="acknowledgment"></p>
  <form id="adminForm">
    <div class="row">
      <div class="col-md-6 mb-3">
        <label for="first_name" class="form-label">*First Name</label>
        <input type="text" class="form-control" id="first_name" name="first_name">
        <div id="error_first_name" class="text-danger"></div>
      </div>
      <div class="col-md-6 mb-3">
        <label for="last_name" class="form-label">*Last Name</label>
        <input type="text" class="form-control" id="last_name" name="last_name">
        <div id="error_last_name" class="text-danger"></div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-4 mb-3">
        <label for="email" class="form-label">*Email</label>
        <input type="text" class="form-control" id="email" name="email">
        <div id="error_email" class="text-danger"></div>
      </div>
      <div class="col-md-4 mb-3">
        <label for="password" class="form-label">*Password</label>
        <input type="password" class="form-control" id="password" name="password">
        <div class="form-text">At least 8 characters with an uppercase letter, a number, and a symbol.</div>
        <div id="error_password" class="text-danger"></div>
      </div>
      <div class="col-md-4 mb-3">
        <label for="status" class="form-label">*Status</label>
        <select class="form-select" id="status" name="status">
          <!-- value="0" is treated as "not selected" in PHP -->
          <option value="0">Please Select a Status</option>
          <option value="staff">Staff</option>
          <option value="admin">Admin</option>
        </select>
        <div id="error_status" class="text-danger"></div>
      </div>
    </div>
    <input type="submit" class="btn btn-primary" id="addAdminBtn" value="Add Admin">
  </form>
</div>
<script src="js/addAdmin.js"></script>
HTML;
}
