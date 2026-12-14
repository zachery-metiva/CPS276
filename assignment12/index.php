<?php
/*
==========================================================================
ASSIGNMENT 12 QUESTIONS AND ANSWERS
==========================================================================

1. What architectural pattern does this project use? What are the benefits
   of separating routes, views, and controllers?

   The project uses a front controller with a Model-View-Controller style
   split. Every page request goes through this one file, index.php, which
   starts the session and hands the ?page= value to routes/router.php. The
   router decides which view to load. The views folder holds only HTML
   (each view has an init() function that returns its markup). The
   controllers folder holds the PHP files that JavaScript calls with Fetch;
   they validate input with the Validation class, talk to MySQL through
   PdoMethods, and answer with JSON. The classes folder (Db_conn,
   Pdo_methods, Validation) plays the model role.
   Separating them means each file has one job, so it is easier to find
   and fix problems: a layout change only touches a view, a database or
   validation change only touches a controller, and the access rules live
   in one place (the router and includes/security.php) instead of being
   copied into every page. Pieces are also reusable: listContacts.php
   feeds the table after the page loads and again after every update or
   delete, and the same Validation class checks both add and update.

2. How does the application enforce different permissions for staff vs.
   admin users? What happens if a staff user tries to access an
   admin-only page?

   When someone logs in, controllers/loginProc.php finds the account by
   email, checks the password with password_verify(), and stores loggedIn,
   name, and status ("staff" or "admin") in $_SESSION. The router sorts
   pages into two lists. Staff pages (welcome, addContact,
   updateDeleteContacts) call requireLogin(), which sends anyone who is
   not logged in to the login page. Admin pages (addAdmin,
   updateDeleteAdmins) call requireAdmin(), which only lets the request
   through when $_SESSION['status'] is "admin". If a staff user types
   index.php?page=addAdmin into the address bar, requireAdmin() fails, so
   logoutUser() clears and destroys the session and redirectToLogin()
   sends the browser to index.php?page=login. They have to log in again.
   Both functions are in includes/security.php.

3. How does the navigation menu change based on user role? Why is this
   important for user experience?

   includes/navigation.php builds the menu after the router runs. On the
   login page, or when nobody is logged in, it shows only the title with
   no links. A staff user sees Add Contact, Update/Delete Contacts, and
   Logout. If isAdmin() is true, Add Admin and Update/Delete Admins are
   added before Logout. This matters because users only see what they can
   actually use. A staff user is never shown a link that would just log
   them out, the menu stays short and clear, and the admin pages are not
   advertised to people who should not use them. The menu is a
   convenience only; the router still enforces the rules if someone types
   the URL directly.

4. How does the routing system work? What happens when a user requests a
   page that doesn't exist?

   Every link points to index.php with a page parameter, for example
   index.php?page=addContact. index.php starts the session and requires
   routes/router.php, which reads $_GET['page'] (or an empty string if it
   is missing). "login" loads views/loginForm.php. A name in $staffPages
   or $adminPages runs the matching security check, then require_once's
   that view and calls its init() to get the HTML in $content. index.php
   then echoes $nav and $content inside the Bootstrap page. If there is no
   page parameter, or the value does not match any page (for example
   index.php?page=abc), the final else calls redirectToLogin(), which sends
   a Location header to index.php?page=login and exits so nothing else is
   printed.

5. How does the application handle database errors? What user-facing
   messages are shown when operations fail?

   PdoMethods catches PDOException and returns the string "error" instead
   of rows or "noerror". Every controller checks for that and returns JSON
   with error set to true and a plain message, for example "There was an
   error adding the contact. Please try again later.", "Could not load
   the contacts. Please try again later.", or "There was a problem
   deleting this contact. Please try again later." Because PdoMethods also
   echoes the raw PDO message, which would break the JSON, each controller
   runs its query through a small safeQuery() function that captures that
   output with ob_start() and ob_end_clean(), and turns a failed
   connection into "error" as well. In the browser the JavaScript shows
   data.message in red above the form or table. If the request itself
   fails or the reply is not JSON, the catch block in each script shows a
   message such as "Could not add the contact. Please try again later."
   and logs the details to the console. A failed login shows "There was a
   problem logging in. Please try again later." The user never sees raw
   SQL or PHP errors.

==========================================================================

index.php - HTML page shell for every screen

The browser loads this file for every page (Login, Welcome, Add Contact,
Update/Delete Contacts, Add Admin, Update/Delete Admins).
Fetch for login/add/list/update/delete does NOT come here; it calls the
files in controllers/ directly.

router.php checks the session and sets $content (HTML from the chosen
view's init() function), or redirects to the login page.
navigation.php sets $nav (the menu for the user's role).
*/

session_start(); // Must run before any output so the session cookie can be sent.

require_once 'routes/router.php';       // sets $page and $content (or redirects)
require_once 'includes/navigation.php'; // sets $nav

?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<title>Final Project - Contact Manager</title>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<!-- Bootstrap is loaded once here so views do not repeat the full document. -->
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
	</head>

	<body class="container">
		<?php
			echo $nav;
			echo $content;
		?>
	</body>
</html>
