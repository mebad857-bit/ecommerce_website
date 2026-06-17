<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Remove all session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Prevent browser caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Redirect to Homepage
header("Location: index.html");
exit();
?>