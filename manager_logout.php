<!--
    File Name: manager_logout.php
    Author: Pei-Yao Liu
    ID: 105685208
    Created: 02/11/2025
    Last updated: 02/11/2025
    Description: Manager logout functionality - Enhancement 3
-->
<?php
session_start();

// Destroy all session data for security
$_SESSION = array();

// Delete the session cookie if it exists
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy the session
session_destroy();

// Redirect to login page with logout message
header('Location: manager_login.php?msg=logged_out');
exit();
?>
