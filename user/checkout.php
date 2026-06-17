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
            cart.id,
            cart.quantity,
            products.name,
            products.price,
            products.image
        FROM cart
        INNER JOIN products ON cart.product_id = products.id
        WHERE cart.user_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$grand_total = 0;
?>

<!DOCTYPE html>
<html>
<head>

    <title>Checkout</title>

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
            background:linear-gradient(135deg,#11998e,#38ef7d);
            color:white;
            padding:25px;
            border-radius:20px;
            margin-bottom:30px;
            box-shadow:0 4px 20px rgba(0,0,0,0.1);
        }

        .card-box{
            background:white;
            padding:25px;
            border-radius:20px;
            box-shadow:0 4px 20px rgba(0,0,0,0.08);
        }

        .product-image{
            width:70px;
            height:70px;
            object-fit:cover;
            border-radius:10px;
        }

    </style>

</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="content">

    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h2>
                <i class="fa-solid fa-credit-card"></i>
                Checkout
            </h2>
            <p class="mb-0">Review your order before placing it.</p>
        </div>
        <a href="cart.php" class="btn btn-light">
            <i class="fa-solid fa-arrow-left"></i> Back To Cart
        </a>
    </div>

    <div class="row">

        <div class="col-lg-5 mb-4">

            <div class="card-box">

                <h4 class="mb-4">Customer Information</h4>

                <form>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Full Name</label>
                        <input type="text" class="form-control" value="<?php echo $_SESSION['user_name']; ?>" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Delivery Address</label>
                        <textarea class="form-control" rows="4" placeholder="Enter Delivery Address"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Phone Number</label>
                        <input type="text" class="form-control" placeholder="03XXXXXXXXX">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Payment Method</label>
                        <select class="form-select">
                            <option>Cash On Delivery</option>
                        </select>
                    </div>

                </form>

            </div>

        </div>

        <div class="col-lg-7">

            <div class="card-box">

                <h4 class="mb-4">Order Summary</h4>

                <div class="table-responsive">

                    <table class="table align-middle">

                        <thead class="table-dark">
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Total</th>
                        </tr>
                        </thead>

                        <tbody>
                        <?php
                        if(mysqli_num_rows($result) > 0){
                            while($row = mysqli_fetch_assoc($result)){
                                $subtotal = $row['price'] * $row['quantity'];
                                $grand_total += $subtotal;
                        ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <?php if(!empty($row['image'])){ ?>
                                            <img src="../uploads/products/<?php echo $row['image']; ?>" class="product-image me-3">
                                        <?php } ?>
                                        <strong><?php echo htmlspecialchars($row['name']); ?></strong>
                                    </div>
                                </td>
                                <td>Rs. <?php echo number_format($row['price'],2); ?></td>
                                <td><?php echo $row['quantity']; ?></td>
                                <td>Rs. <?php echo number_format($subtotal,2); ?></td>
                            </tr>
                        <?php
                            }
                        }
                        ?>
                        </tbody>

                    </table>

                </div>

                <hr>

                <div class="d-flex justify-content-between mb-3">
                    <h4>Grand Total</h4>
                    <h4 class="text-success">Rs. <?php echo number_format($grand_total,2); ?></h4>
                </div>

                <a href="../actions/place_order.php" class="btn btn-success btn-lg w-100">
                    <i class="fa-solid fa-check"></i> Confirm & Place Order
                </a>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
