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

$product_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products");
$total_products = mysqli_fetch_assoc($product_query)['total'];

$cart_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM cart WHERE user_id = $user_id");
$total_cart = mysqli_fetch_assoc($cart_query)['total'];

$wishlist_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM wishlist WHERE user_id = $user_id");
$total_wishlist = mysqli_fetch_assoc($wishlist_query)['total'];

$order_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders WHERE user_id = $user_id");
$total_orders = mysqli_fetch_assoc($order_query)['total'];

$recent_orders = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = $user_id ORDER BY id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html>
<head>

    <title>User Dashboard</title>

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

        .topbar{
            background:white;
            padding:20px 25px;
            border-radius:15px;
            box-shadow:0 2px 15px rgba(0,0,0,0.08);
            margin-bottom:30px;
        }

        .stat-card{
            border:none;
            border-radius:20px;
            color:white;
            padding:30px;
            transition:0.3s;
            box-shadow:0 4px 20px rgba(0,0,0,0.08);
        }

        .stat-card:hover{
            transform:translateY(-8px);
        }

        .icon{
            font-size:45px;
            opacity:0.3;
        }

        .recent-orders{
            background:white;
            border-radius:20px;
            padding:30px;
            box-shadow:0 4px 20px rgba(0,0,0,0.08);
        }

    </style>

</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="content">

    <div class="topbar d-flex justify-content-between align-items-center">
        <div>
            <h3>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></h3>
            <small class="text-muted">Your personal dashboard</small>
        </div>
        <div>
            <i class="fa-solid fa-user fa-2x text-primary"></i>
        </div>
    </div>

    <!-- Stats -->

    <div class="row g-4 mb-4">

        <div class="col-md-3">
            <div class="stat-card bg-primary">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5>Products</h5>
                        <h2><?php echo $total_products; ?></h2>
                    </div>
                    <div class="icon"><i class="fa-solid fa-box"></i></div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card bg-warning">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5>Cart Items</h5>
                        <h2><?php echo $total_cart; ?></h2>
                    </div>
                    <div class="icon"><i class="fa-solid fa-cart-shopping"></i></div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card bg-danger">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5>Wishlist</h5>
                        <h2><?php echo $total_wishlist; ?></h2>
                    </div>
                    <div class="icon"><i class="fa-solid fa-heart"></i></div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card bg-success">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5>Orders</h5>
                        <h2><?php echo $total_orders; ?></h2>
                    </div>
                    <div class="icon"><i class="fa-solid fa-bag-shopping"></i></div>
                </div>
            </div>
        </div>

    </div>

    <!-- Recent Orders -->

    <div class="recent-orders">

        <h4 class="mb-4">
            <i class="fa-solid fa-clock-rotate-left"></i> Recent Orders
        </h4>

        <?php if(mysqli_num_rows($recent_orders) > 0){ ?>

            <div class="table-responsive">

                <table class="table table-hover">

                    <thead class="table-dark">
                    <tr>
                        <th>Order ID</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php while($order = mysqli_fetch_assoc($recent_orders)){ ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td>Rs. <?php echo number_format($order['total_amount'],2); ?></td>
                            <td>
                                <?php
                                if($order['status'] == 'Pending') echo '<span class="badge bg-warning text-dark">Pending</span>';
                                elseif($order['status'] == 'Completed') echo '<span class="badge bg-success">Completed</span>';
                                elseif($order['status'] == 'Cancelled') echo '<span class="badge bg-danger">Cancelled</span>';
                                else echo '<span class="badge bg-primary">'.$order['status'].'</span>';
                                ?>
                            </td>
                            <td><?php echo $order['created_at']; ?></td>
                        </tr>
                    <?php } ?>
                    </tbody>

                </table>

            </div>

        <?php } else { ?>

            <div class="text-center py-5">
                <i class="fa-solid fa-box-open fa-4x text-muted mb-3"></i>
                <h4>No Orders Yet</h4>
                <p class="text-muted">Start shopping to place your first order.</p>
                <a href="products.php" class="btn btn-primary">
                    <i class="fa-solid fa-store"></i> Shop Now
                </a>
            </div>

        <?php } ?>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
