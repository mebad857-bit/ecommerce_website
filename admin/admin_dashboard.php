<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
?>
<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include '../db.php';

// Check Admin Login
if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] != 'admin'
) {
    header("Location: ../login.php");
    exit();
}

// Total Products
$product_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products");
$product_count = mysqli_fetch_assoc($product_query)['total'];

// Total Users
$user_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='user'");
$user_count = mysqli_fetch_assoc($user_query)['total'];

// Total Orders
$order_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders");
$order_count = mysqli_fetch_assoc($order_query)['total'];

// Total Revenue
$revenue_query = mysqli_query($conn, "SELECT SUM(total_amount) AS revenue FROM orders");
$revenue = mysqli_fetch_assoc($revenue_query)['revenue'];
$revenue = $revenue ? $revenue : 0;

// Recent Orders
$recent_orders = mysqli_query($conn,"
    SELECT orders.id,
           users.name,
           orders.total_amount,
           orders.status,
           orders.created_at
    FROM orders
    INNER JOIN users ON orders.user_id = users.id
    ORDER BY orders.id DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>

        body{
            background:#f4f6f9;
        }

        .sidebar{
            width:250px;
            height:100vh;
            background:linear-gradient(180deg,#1e3c72,#2a5298);
            position:fixed;
            left:0;
            top:0;
            color:white;
        }

        .logo{
            padding:25px;
            text-align:center;
            font-size:28px;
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
            padding:20px;
            border-radius:15px;
            box-shadow:0 2px 15px rgba(0,0,0,0.08);
            margin-bottom:30px;
        }

        .card-box{
            border:none;
            border-radius:20px;
            color:white;
            overflow:hidden;
            transition:0.3s;
        }

        .card-box:hover{
            transform:translateY(-8px);
        }

        .icon{
            font-size:45px;
            opacity:0.3;
        }

        .table-container{
            background:white;
            padding:25px;
            border-radius:20px;
            box-shadow:0 2px 15px rgba(0,0,0,0.08);
        }

        .badge{
            font-size:13px;
        }

    </style>

</head>

<body>

<!-- Sidebar -->

<div class="sidebar">

    <div class="logo">
        <i class="fa-solid fa-store"></i>
        Admin
    </div>

    <a href="admin_dashboard.php">
        <i class="fa-solid fa-gauge"></i> Dashboard
    </a>

    <a href="add_product.php">
        <i class="fa-solid fa-plus"></i> Add Product
    </a>

    <a href="manage_products.php">
        <i class="fa-solid fa-box"></i> Manage Products
    </a>

    <a href="orders.php">
        <i class="fa-solid fa-cart-shopping"></i> Orders
    </a>

    <a href="../logout.php">
        <i class="fa-solid fa-right-from-bracket"></i> Logout
    </a>

</div>


<!-- Content -->

<div class="content">

    <div class="topbar d-flex justify-content-between align-items-center">

        <div>
            <h3>
                Welcome,
                <?php echo htmlspecialchars($_SESSION['user_name']); ?>
            </h3>

            <small class="text-muted">
                Admin Dashboard
            </small>
        </div>

        <div>
            <i class="fa-solid fa-user-shield fa-2x text-primary"></i>
        </div>

    </div>


    <!-- Stats -->

    <div class="row g-4">

        <div class="col-md-3">

            <div class="card card-box bg-primary p-4">

                <div class="d-flex justify-content-between">

                    <div>
                        <h5>Total Products</h5>
                        <h2><?php echo $product_count; ?></h2>
                    </div>

                    <div class="icon">
                        <i class="fa-solid fa-box"></i>
                    </div>

                </div>

            </div>

        </div>


        <div class="col-md-3">

            <div class="card card-box bg-success p-4">

                <div class="d-flex justify-content-between">

                    <div>
                        <h5>Total Users</h5>
                        <h2><?php echo $user_count; ?></h2>
                    </div>

                    <div class="icon">
                        <i class="fa-solid fa-users"></i>
                    </div>

                </div>

            </div>

        </div>


        <div class="col-md-3">

            <div class="card card-box bg-warning p-4">

                <div class="d-flex justify-content-between">

                    <div>
                        <h5>Total Orders</h5>
                        <h2><?php echo $order_count; ?></h2>
                    </div>

                    <div class="icon">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </div>

                </div>

            </div>

        </div>


        <div class="col-md-3">

            <div class="card card-box bg-danger p-4">

                <div class="d-flex justify-content-between">

                    <div>
                        <h5>Total Revenue</h5>
                        <h2>Rs. <?php echo number_format($revenue,2); ?></h2>
                    </div>

                    <div class="icon">
                        <i class="fa-solid fa-money-bill-wave"></i>
                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Recent Orders -->

    <div class="table-container mt-5">

        <h4 class="mb-4">
            Recent Orders
        </h4>

        <div class="table-responsive">

            <table class="table table-hover">

                <thead class="table-dark">

                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>

                </thead>

                <tbody>

                <?php if(mysqli_num_rows($recent_orders)>0){ ?>

                    <?php while($row=mysqli_fetch_assoc($recent_orders)){ ?>

                        <tr>

                            <td>
                                #<?php echo $row['id']; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['name']); ?>
                            </td>

                            <td>
                                Rs. <?php echo number_format($row['total_amount'],2); ?>
                            </td>

                            <td>

                                <?php
                                if($row['status']=="Pending"){
                                    echo '<span class="badge bg-warning">Pending</span>';
                                }
                                elseif($row['status']=="Completed"){
                                    echo '<span class="badge bg-success">Completed</span>';
                                }
                                elseif($row['status']=="Cancelled"){
                                    echo '<span class="badge bg-danger">Cancelled</span>';
                                }
                                else{
                                    echo '<span class="badge bg-primary">'.$row['status'].'</span>';
                                }
                                ?>

                            </td>

                            <td>
                                <?php echo $row['created_at']; ?>
                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="5" class="text-center">
                            No Orders Found
                        </td>
                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>