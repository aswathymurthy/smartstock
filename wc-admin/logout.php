<?php 
ob_start();
session_start();
include 'inc/config.php'; 

// Unset all session variables
session_unset();

// Destroy the session
session_destroy();

// Remove the 'user' cookie by setting its expiration date in the past
if (isset($_COOKIE['user'])) {
    setcookie('user', '', time() - 3600, "/");
}

// Redirect to the login page
header("Location: login");
exit;
?>