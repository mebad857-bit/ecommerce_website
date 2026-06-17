<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include '../db.php';

// Check user login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get cart items
$sql = "SELECT cart.*, products.price
        FROM cart
        INNER JOIN products ON cart.product_id = products.id
        WHERE cart.user_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

// Check if cart is empty
if (mysqli_num_rows($result) == 0) {
    header("Location: ../user/cart.php");
    exit();
}

$total_amount = 0;
$cart_items = [];

// Calculate total
while ($row = mysqli_fetch_assoc($result)) {
    $subtotal = $row['price'] * $row['quantity'];
    $total_amount += $subtotal;

    $cart_items[] = $row;
}

// Start transaction
mysqli_begin_transaction($conn);

try {

    // Insert order
    $order_sql = "INSERT INTO orders (user_id, total_amount)
                  VALUES (?, ?)";

    $order_stmt = mysqli_prepare($conn, $order_sql);

    mysqli_stmt_bind_param(
        $order_stmt,
        "id",
        $user_id,
        $total_amount
    );

    mysqli_stmt_execute($order_stmt);

    $order_id = mysqli_insert_id($conn);

    // Insert order items
    foreach ($cart_items as $item) {

        $item_sql = "INSERT INTO order_items
                    (order_id, product_id, quantity, price)
                    VALUES (?, ?, ?, ?)";

        $item_stmt = mysqli_prepare($conn, $item_sql);

        mysqli_stmt_bind_param(
            $item_stmt,
            "iiid",
            $order_id,
            $item['product_id'],
            $item['quantity'],
            $item['price']
        );

        mysqli_stmt_execute($item_stmt);

        // Reduce stock
        $stock_sql = "UPDATE products
                      SET stock = stock - ?
                      WHERE id = ?";

        $stock_stmt = mysqli_prepare($conn, $stock_sql);

        mysqli_stmt_bind_param(
            $stock_stmt,
            "ii",
            $item['quantity'],
            $item['product_id']
        );

        mysqli_stmt_execute($stock_stmt);
    }

    // Clear cart
    $delete_sql = "DELETE FROM cart WHERE user_id = ?";

    $delete_stmt = mysqli_prepare($conn, $delete_sql);

    mysqli_stmt_bind_param(
        $delete_stmt,
        "i",
        $user_id
    );

    mysqli_stmt_execute($delete_stmt);

    // Commit transaction
    mysqli_commit($conn);

    // Success message
    $_SESSION['success'] = "Order placed successfully!";

    header("Location: ../user/orders.php");
    exit();

} catch (Exception $e) {

    mysqli_rollback($conn);

    $_SESSION['error'] = "Failed to place order.";

    header("Location: ../user/cart.php");
    exit();
}
?>