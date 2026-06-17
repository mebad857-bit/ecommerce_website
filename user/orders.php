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

$sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>

    <title>My Orders</title>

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
            background:linear-gradient(135deg,#667eea,#764ba2);
            color:white;
            padding:25px;
            border-radius:20px;
            margin-bottom:30px;
            box-shadow:0 4px 20px rgba(0,0,0,0.1);
        }

        .order-card{
            background:white;
            border:none;
            border-radius:20px;
            box-shadow:0 4px 20px rgba(0,0,0,0.08);
            margin-bottom:25px;
            overflow:hidden;
        }

        .order-header{
            background:#f8f9fa;
            padding:20px;
            border-bottom:1px solid #eee;
        }

        .order-body{
            padding:20px;
        }

        .product-image{
            width:60px;
            height:60px;
            object-fit:cover;
            border-radius:10px;
        }

        .empty-orders{
            background:white;
            padding:60px;
            border-radius:20px;
            text-align:center;
            box-shadow:0 4px 20px rgba(0,0,0,0.08);
        }

    </style>

</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="content">

    <div class="page-header">
        <h2>
            <i class="fa-solid fa-bag-shopping"></i>
            My Orders
        </h2>
        <p class="mb-0">View all your placed orders.</p>
    </div>

    <?php if(mysqli_num_rows($result) > 0){ ?>

        <?php while($order = mysqli_fetch_assoc($result)){ ?>

            <div class="order-card">

                <div class="order-header">
                    <div class="row">

                        <div class="col-md-3">
                            <strong>Order ID:</strong> #<?php echo $order['id']; ?>
                        </div>

                        <div class="col-md-3">
                            <strong>Date:</strong> <?php echo $order['created_at']; ?>
                        </div>

                        <div class="col-md-3">
                            <strong>Total:</strong> Rs. <?php echo number_format($order['total_amount'],2); ?>
                        </div>

                        <div class="col-md-3">
                            <strong>Status:</strong>
                            <?php
                            if($order['status'] == 'Pending') echo '<span class="badge bg-warning text-dark">Pending</span>';
                            elseif($order['status'] == 'Completed') echo '<span class="badge bg-success">Completed</span>';
                            elseif($order['status'] == 'Cancelled') echo '<span class="badge bg-danger">Cancelled</span>';
                            else echo '<span class="badge bg-primary">'.$order['status'].'</span>';
                            ?>
                        </div>

                    </div>
                </div>

                <div class="order-body">

                    <?php
                    $order_id = $order['id'];
                    $item_sql = "SELECT order_items.quantity, order_items.price, products.name, products.image
                                 FROM order_items
                                 INNER JOIN products ON order_items.product_id = products.id
                                 WHERE order_items.order_id = ?";
                    $item_stmt = mysqli_prepare($conn, $item_sql);
                    mysqli_stmt_bind_param($item_stmt, "i", $order_id);
                    mysqli_stmt_execute($item_stmt);
                    $items = mysqli_stmt_get_result($item_stmt);
                    ?>

                    <div class="table-responsive">

                        <table class="table align-middle">

                            <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                            </tr>
                            </thead>

                            <tbody>
                            <?php while($item = mysqli_fetch_assoc($items)){ ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if(!empty($item['image'])){ ?>
                                                <img src="../uploads/products/<?php echo $item['image']; ?>" class="product-image me-3">
                                            <?php } ?>
                                            <span><?php echo htmlspecialchars($item['name']); ?></span>
                                        </div>
                                    </td>
                                    <td>Rs. <?php echo number_format($item['price'],2); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td>Rs. <?php echo number_format($item['price'] * $item['quantity'],2); ?></td>
                                </tr>
                            <?php } ?>
                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        <?php } ?>

    <?php } else { ?>

        <div class="empty-orders">
            <i class="fa-solid fa-box-open fa-5x text-muted mb-4"></i>
            <h3>No Orders Found</h3>
            <p class="text-muted">You haven't placed any orders yet.</p>
            <a href="products.php" class="btn btn-primary">Start Shopping</a>
        </div>

    <?php } ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
