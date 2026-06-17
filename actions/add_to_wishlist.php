<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include '../db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Check if product ID exists
if (!isset($_GET['product_id'])) {
    header("Location: ../user/products.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$product_id = intval($_GET['product_id']);

// Check if product already exists in wishlist
$check_sql = "SELECT id FROM wishlist 
              WHERE user_id = ? AND product_id = ?";

$check_stmt = mysqli_prepare($conn, $check_sql);

mysqli_stmt_bind_param($check_stmt, "ii", $user_id, $product_id);

mysqli_stmt_execute($check_stmt);

$result = mysqli_stmt_get_result($check_stmt);

if (mysqli_num_rows($result) == 0) {

    // Insert into wishlist
    $insert_sql = "INSERT INTO wishlist (user_id, product_id)
                   VALUES (?, ?)";

    $insert_stmt = mysqli_prepare($conn, $insert_sql);

    mysqli_stmt_bind_param($insert_stmt, "ii", $user_id, $product_id);

    mysqli_stmt_execute($insert_stmt);
}

// Redirect to wishlist page
header("Location: ../user/wishlist.php");
exit();
?>