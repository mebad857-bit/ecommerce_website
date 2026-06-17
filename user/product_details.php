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

if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit();
}

$product_id = intval($_GET['id']);

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $product_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    header("Location: products.php");
    exit();
}

$product = mysqli_fetch_assoc($result);
$user_id = $_SESSION['user_id'];

$wishlist_sql = "SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?";
$wishlist_stmt = mysqli_prepare($conn, $wishlist_sql);
mysqli_stmt_bind_param($wishlist_stmt, "ii", $user_id, $product_id);
mysqli_stmt_execute($wishlist_stmt);
$wishlist_result = mysqli_stmt_get_result($wishlist_stmt);
$in_wishlist = mysqli_num_rows($wishlist_result) > 0;
?>

<!DOCTYPE html>
<html>
<head>

    <title><?php echo htmlspecialchars($product['name']); ?></title>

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

        .details-card{
            background:white;
            border:none;
            border-radius:25px;
            overflow:hidden;
            box-shadow:0 6px 25px rgba(0,0,0,0.08);
        }

        .product-image{
            width:100%;
            height:500px;
            object-fit:cover;
        }

        .product-content{
            padding:40px;
        }

        .price{
            font-size:30px;
            font-weight:bold;
            color:#198754;
        }

        .stock-badge{
            font-size:14px;
            padding:8px 14px;
        }

        .btn-custom{
            border-radius:10px;
            padding:12px;
        }

    </style>

</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="content">

    <div class="mb-4">
        <a href="products.php" class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left"></i> Back to Products
        </a>
    </div>

    <div class="card details-card">

        <div class="row g-0">

            <div class="col-lg-6">
                <?php if(!empty($product['image'])){ ?>
                    <img src="../uploads/products/<?php echo $product['image']; ?>" class="product-image">
                <?php } else { ?>
                    <img src="https://via.placeholder.com/600x500?text=No+Image" class="product-image">
                <?php } ?>
            </div>

            <div class="col-lg-6">

                <div class="product-content">

                    <h1 class="mb-3"><?php echo htmlspecialchars($product['name']); ?></h1>

                    <div class="mb-3">
                        <?php if($product['stock'] > 0){ ?>
                            <span class="badge bg-success stock-badge">In Stock (<?php echo $product['stock']; ?>)</span>
                        <?php } else { ?>
                            <span class="badge bg-danger stock-badge">Out of Stock</span>
                        <?php } ?>
                    </div>

                    <div class="price mb-4">Rs. <?php echo number_format($product['price'],2); ?></div>

                    <h5>Description</h5>

                    <p class="text-muted mb-4">
                        <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                    </p>

                    <?php if($product['stock'] > 0){ ?>

                        <div class="d-grid gap-3">

                            <a href="../actions/add_to_cart.php?product_id=<?php echo $product['id']; ?>"
                               class="btn btn-primary btn-lg btn-custom">
                                <i class="fa-solid fa-cart-shopping"></i> Add to Cart
                            </a>

                            <?php if(!$in_wishlist){ ?>
                                <a href="../actions/add_to_wishlist.php?product_id=<?php echo $product['id']; ?>"
                                   class="btn btn-outline-danger btn-lg btn-custom">
                                    <i class="fa-regular fa-heart"></i> Add to Wishlist
                                </a>
                            <?php } else { ?>
                                <button class="btn btn-danger btn-lg btn-custom" disabled>
                                    <i class="fa-solid fa-heart"></i> Already in Wishlist
                                </button>
                            <?php } ?>

                        </div>

                    <?php } else { ?>

                        <button class="btn btn-secondary btn-lg w-100" disabled>Out of Stock</button>

                    <?php } ?>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
