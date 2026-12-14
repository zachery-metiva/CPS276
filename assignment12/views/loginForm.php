<?php
/**
 * loginForm.php - HTML for the Login screen only
 *
 * The router calls init() and index.php echoes the returned string.
 * js/loginForm.js sends the email and password with Fetch to
 * controllers/loginProc.php. On success it moves the browser to
 * index.php?page=welcome.
 */
function init() {
    return <<<HTML
<div class="row justify-content-center mt-5">
  <div class="col-md-6 col-lg-5">
    <h2>Login</h2>
    <!-- Overall success/error sentence. JavaScript writes into this. -->
    <p id="acknowledgment"></p>
    <!-- No action/method: preventDefault + Fetch send the data. -->
    <form id="loginForm">
      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="text" class="form-control" id="email" name="email">
        <div id="error_email" class="text-danger"></div>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password">
        <div id="error_password" class="text-danger"></div>
      </div>
      <input type="submit" class="btn btn-primary" id="loginBtn" value="Login">
    </form>
  </div>
</div>
<script src="js/loginForm.js"></script>
HTML;
}
