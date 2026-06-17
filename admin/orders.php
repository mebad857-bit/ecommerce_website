<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

include '../db.php';

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] != 'admin'
) {
    header("Location: ../login.php");
    exit();
}

// Update order status
if (isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);
    $update_sql = "UPDATE orders SET status=? WHERE id=?";
    $update_stmt = mysqli_prepare($conn, $update_sql);
    mysqli_stmt_bind_param($update_stmt, "si", $new_status, $order_id);
    mysqli_stmt_execute($update_stmt);
    $_SESSION['success'] = "Order status updated.";
    header("Location: orders.php");
    exit();
}

// Get all orders with user name
$orders = mysqli_query($conn, "
    SELECT orders.id,
           users.name AS customer,
           orders.total_amount,
           orders.status,
           orders.created_at
    FROM orders
    INNER JOIN users ON orders.user_id = users.id
    ORDER BY orders.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>

    <title>Manage Orders</title>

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
            background:linear-gradient(180deg,#1e3c72,#2a5298);
            position:fixed;
            left:0;
            top:0;
            color:white;
            z-index:100;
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

        .page-header{
            background:linear-gradient(135deg,#1e3c72,#2a5298);
            color:white;
            padding:25px;
            border-radius:20px;
            margin-bottom:30px;
            box-shadow:0 4px 20px rgba(0,0,0,0.1);
        }

        .table-container{
            background:white;
            padding:25px;
            border-radius:20px;
            box-shadow:0 4px 20px rgba(0,0,0,0.08);
        }

        .empty-box{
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
            Manage Orders
        </h2>
        <p class="mb-0">View and update all customer orders.</p>
    </div>

    <?php if(isset($_SESSION['success'])){ ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>

    <div class="table-container">

        <?php if(mysqli_num_rows($orders) > 0){ ?>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-dark">
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Update Status</th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php while($row = mysqli_fetch_assoc($orders)){ ?>

                        <tr>

                            <td><strong>#<?php echo $row['id']; ?></strong></td>

                            <td><?php echo htmlspecialchars($row['customer']); ?></td>

                            <td>Rs. <?php echo number_format($row['total_amount'],2); ?></td>

                            <td>
                                <?php
                                if($row['status'] == 'Pending'){
                                    echo '<span class="badge bg-warning text-dark">Pending</span>';
                                } elseif($row['status'] == 'Completed'){
                                    echo '<span class="badge bg-success">Completed</span>';
                                } elseif($row['status'] == 'Cancelled'){
                                    echo '<span class="badge bg-danger">Cancelled</span>';
                                } else {
                                    echo '<span class="badge bg-primary">'.$row['status'].'</span>';
                                }
                                ?>
                            </td>

                            <td><?php echo $row['created_at']; ?></td>

                            <td>
                                <form method="POST" class="d-flex gap-2">
                                    <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                                    <select name="status" class="form-select form-select-sm" style="width:140px;">
                                        <option value="Pending" <?php if($row['status']=='Pending') echo 'selected'; ?>>Pending</option>
                                        <option value="Completed" <?php if($row['status']=='Completed') echo 'selected'; ?>>Completed</option>
                                        <option value="Cancelled" <?php if($row['status']=='Cancelled') echo 'selected'; ?>>Cancelled</option>
                                    </select>
                                    <button type="submit" name="update_status" class="btn btn-primary btn-sm">
                                        <i class="fa-solid fa-check"></i>
                                    </button>
                                </form>
                            </td>

                        </tr>

                    <?php } ?>
                    </tbody>

                </table>

            </div>

        <?php } else { ?>

            <div class="empty-box">
                <i class="fa-solid fa-box-open fa-4x text-muted mb-3"></i>
                <h4>No Orders Yet</h4>
                <p class="text-muted">Orders will appear here once customers start placing them.</p>
            </div>

        <?php } ?>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
