<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include '../db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Check if cart ID is provided
if (!isset($_GET['id'])) {
    header("Location: ../user/cart.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$cart_id = intval($_GET['id']);

// Delete only the logged-in user's cart item
$sql = "DELETE FROM cart WHERE id = ? AND user_id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "ii", $cart_id, $user_id);

mysqli_stmt_execute($stmt);

// Redirect back to cart page
header("Location: ../user/cart.php");
exit();
?>