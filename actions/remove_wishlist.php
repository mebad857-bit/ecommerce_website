<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include '../db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Check if wishlist ID is provided
if (!isset($_GET['id'])) {
    header("Location: ../user/wishlist.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$wishlist_id = intval($_GET['id']);

// Delete only the logged-in user's wishlist item
$sql = "DELETE FROM wishlist WHERE id = ? AND user_id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "ii", $wishlist_id, $user_id);

mysqli_stmt_execute($stmt);

// Redirect back to wishlist page
header("Location: ../user/wishlist.php");
exit();
?>