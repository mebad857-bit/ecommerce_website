<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include '../db.php';

// Check user login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Check product ID
if (!isset($_GET['product_id'])) {
    header("Location: ../user/products.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$product_id = intval($_GET['product_id']);

// Check if product already exists in cart
$sql = "SELECT * FROM cart WHERE user_id = ? AND product_id = ?";
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "ii", $user_id, $product_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {

    // Increase quantity
    $update = "UPDATE cart 
               SET quantity = quantity + 1 
               WHERE user_id = ? AND product_id = ?";

    $update_stmt = mysqli_prepare($conn, $update);

    mysqli_stmt_bind_param($update_stmt, "ii", $user_id, $product_id);
    mysqli_stmt_execute($update_stmt);

} else {

    // Insert new product
    $insert = "INSERT INTO cart (user_id, product_id, quantity)
               VALUES (?, ?, 1)";

    $insert_stmt = mysqli_prepare($conn, $insert);

    mysqli_stmt_bind_param($insert_stmt, "ii", $user_id, $product_id);
    mysqli_stmt_execute($insert_stmt);
}

// Redirect to cart page
header("Location: ../user/cart.php");
exit();
?>