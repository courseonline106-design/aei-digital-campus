<?php
/**
 * Logout Script - AEI Digital Campus
 * Destroys session and redirects to login page
 */

session_start();

// Destroy all session data
session_unset();
session_destroy();

// Redirect to login page
header("Location: login.php");
exit();
?>
