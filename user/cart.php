<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

include '../db.php';

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] != 'user'
) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT
            cart.id AS cart_id,
            cart.quantity,
            products.id AS product_id,
            products.name,
            products.price,
            products.stock,
            products.image
        FROM cart
        INNER JOIN products ON cart.product_id = products.id
        WHERE cart.user_id = ?
        ORDER BY cart.id DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$grand_total = 0;
?>

<!DOCTYPE html>
<html>
<head>

    <title>My Cart</title>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>

        body{
            background:#f4f6f9;
        }

        .sidebar{
            width:250px;
            height:100vh;
            background:linear-gradient(180deg,#667eea,#764ba2);
            position:fixed;
            left:0;
            top:0;
            color:white;
            z-index:100;
        }

        .logo{
            padding:25px;
            text-align:center;
            font-size:26px;
            font-weight:bold;
            border-bottom:1px solid rgba(255,255,255,0.2);
        }

        .sidebar a{
            display:block;
            color:white;
            text-decoration:none;
            padding:15px 25px;
            transition:0.3s;
            font-size:16px;
        }

        .sidebar a:hover{
            background:rgba(255,255,255,0.15);
            padding-left:35px;
        }

        .content{
            margin-left:250px;
            padding:30px;
        }

        .page-header{
            background:linear-gradient(135deg,#4e54c8,#8f94fb);
            color:white;
            padding:25px;
            border-radius:20px;
            margin-bottom:30px;
            box-shadow:0 4px 20px rgba(0,0,0,0.1);
        }

        .cart-box{
            background:white;
            padding:25px;
            border-radius:20px;
            box-shadow:0 4px 20px rgba(0,0,0,0.08);
        }

        .product-image{
            width:80px;
            height:80px;
            object-fit:cover;
            border-radius:12px;
        }

        .summary-box{
            background:white;
            padding:25px;
            border-radius:20px;
            box-shadow:0 4px 20px rgba(0,0,0,0.08);
        }

        .empty-cart{
            text-align:center;
            padding:60px;
        }

    </style>

</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="content">

    <div class="page-header">
        <h2>
            <i class="fa-solid fa-cart-shopping"></i>
            Shopping Cart
        </h2>
        <p class="mb-0">Review your selected products.</p>
    </div>

    <?php if(mysqli_num_rows($result) > 0){ ?>

        <div class="row">

            <div class="col-lg-8 mb-4">

                <div class="cart-box">

                    <div class="table-responsive">

                        <table class="table align-middle">

                            <thead class="table-dark">
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th>Action</th>
                            </tr>
                            </thead>

                            <tbody>
                            <?php while($row = mysqli_fetch_assoc($result)){ ?>

                                <?php
                                $subtotal = $row['price'] * $row['quantity'];
                                $grand_total += $subtotal;
                                ?>

                                <tr>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if(!empty($row['image'])){ ?>
                                                <img src="../uploads/products/<?php echo $row['image']; ?>" class="product-image me-3">
                                            <?php } ?>
                                            <div>
                                                <h6 class="mb-1"><?php echo htmlspecialchars($row['name']); ?></h6>
                                                <small class="text-muted">Stock: <?php echo $row['stock']; ?></small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>Rs. <?php echo number_format($row['price'],2); ?></td>

                                    <td>
                                        <form action="../actions/update_cart.php" method="POST" class="d-flex">
                                            <input type="hidden" name="cart_id" value="<?php echo $row['cart_id']; ?>">
                                            <input type="number" name="quantity" value="<?php echo $row['quantity']; ?>"
                                                   min="1" max="<?php echo $row['stock']; ?>"
                                                   class="form-control me-2" style="width:80px;">
                                            <button type="submit" class="btn btn-primary btn-sm">Update</button>
                                        </form>
                                    </td>

                                    <td>Rs. <?php echo number_format($subtotal,2); ?></td>

                                    <td>
                                        <a href="../actions/remove_cart.php?id=<?php echo $row['cart_id']; ?>"
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Remove this product from cart?')">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </td>

                                </tr>

                            <?php } ?>
                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="summary-box">

                    <h4 class="mb-4">Order Summary</h4>

                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total:</strong>
                        <strong>Rs. <?php echo number_format($grand_total,2); ?></strong>
                    </div>

                    <hr>

                    <a href="../actions/place_order.php" class="btn btn-success w-100 mb-2">
                        <i class="fa-solid fa-check"></i> Place Order
                    </a>

                    <a href="products.php" class="btn btn-outline-primary w-100">
                        Continue Shopping
                    </a>

                </div>

            </div>

        </div>

    <?php } else { ?>

        <div class="cart-box">
            <div class="empty-cart">
                <i class="fa-solid fa-cart-arrow-down fa-5x text-muted mb-4"></i>
                <h3>Your Cart is Empty</h3>
                <p class="text-muted">Looks like you haven't added any products yet.</p>
                <a href="products.php" class="btn btn-primary">Start Shopping</a>
            </div>
        </div>

    <?php } ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
