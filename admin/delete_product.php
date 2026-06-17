<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
?>
<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include '../db.php';

// Check if admin is logged in
if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] != 'admin'
) {
    header("Location: ../login.php");
    exit();
}

// Check product ID
if (!isset($_GET['id'])) {
    header("Location: manage_products.php");
    exit();
}

$product_id = intval($_GET['id']);

// Get product image before deleting
$get_product = "SELECT image FROM products WHERE id = ?";

$stmt = mysqli_prepare($conn, $get_product);

mysqli_stmt_bind_param($stmt, "i", $product_id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    header("Location: manage_products.php");
    exit();
}

$product = mysqli_fetch_assoc($result);

// Delete product from database
$delete_sql = "DELETE FROM products WHERE id = ?";

$delete_stmt = mysqli_prepare($conn, $delete_sql);

mysqli_stmt_bind_param($delete_stmt, "i", $product_id);

if (mysqli_stmt_execute($delete_stmt)) {

    // Delete image from uploads folder
    if (
        !empty($product['image']) &&
        file_exists("../uploads/products/" . $product['image'])
    ) {
        unlink("../uploads/products/" . $product['image']);
    }

    $_SESSION['success'] = "Product deleted successfully.";

} else {

    $_SESSION['error'] = "Failed to delete product.";
}

header("Location: manage_products.php");
exit();
?>