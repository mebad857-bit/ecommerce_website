<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include '../db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: ../user/cart.php");
    exit();
}

// Validate input
if (!isset($_POST['cart_id']) || !isset($_POST['quantity'])) {
    header("Location: ../user/cart.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$cart_id = intval($_POST['cart_id']);
$quantity = intval($_POST['quantity']);

// Quantity should be at least 1
if ($quantity < 1) {
    $quantity = 1;
}

// Update cart quantity for the logged-in user only
$sql = "UPDATE cart 
        SET quantity = ? 
        WHERE id = ? AND user_id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "iii", $quantity, $cart_id, $user_id);

mysqli_stmt_execute($stmt);

// Redirect back to cart page
header("Location: ../user/cart.php");
exit();
?>