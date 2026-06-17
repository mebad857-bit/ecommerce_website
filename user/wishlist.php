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
            wishlist.id AS wishlist_id,
            products.id AS product_id,
            products.name,
            products.description,
            products.price,
            products.stock,
            products.image
        FROM wishlist
        INNER JOIN products ON wishlist.product_id = products.id
        WHERE wishlist.user_id = ?
        ORDER BY wishlist.id DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>

    <title>My Wishlist</title>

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
            background:linear-gradient(135deg,#ff6a88,#ff99ac);
            color:white;
            padding:25px;
            border-radius:20px;
            margin-bottom:30px;
            box-shadow:0 4px 20px rgba(0,0,0,0.1);
        }

        .wishlist-card{
            border:none;
            border-radius:20px;
            overflow:hidden;
            background:white;
            box-shadow:0 4px 20px rgba(0,0,0,0.08);
            transition:0.3s;
        }

        .wishlist-card:hover{
            transform:translateY(-8px);
        }

        .product-image{
            width:100%;
            height:220px;
            object-fit:cover;
        }

        .price{
            font-size:22px;
            font-weight:bold;
            color:#198754;
        }

        .empty-box{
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
            <i class="fa-solid fa-heart"></i>
            My Wishlist
        </h2>
        <p class="mb-0">Your saved favorite products.</p>
    </div>

    <?php if(mysqli_num_rows($result) > 0){ ?>

        <div class="row g-4">

            <?php while($row = mysqli_fetch_assoc($result)){ ?>

                <div class="col-lg-4 col-md-6">

                    <div class="card wishlist-card h-100">

                        <?php if(!empty($row['image'])){ ?>
                            <img src="../uploads/products/<?php echo $row['image']; ?>" class="product-image">
                        <?php } else { ?>
                            <img src="https://via.placeholder.com/500x220?text=No+Image" class="product-image">
                        <?php } ?>

                        <div class="card-body d-flex flex-column">

                            <h5><?php echo htmlspecialchars($row['name']); ?></h5>

                            <p class="text-muted small">
                                <?php
                                echo htmlspecialchars(substr($row['description'],0,80));
                                if(strlen($row['description']) > 80) echo "...";
                                ?>
                            </p>

                            <div class="price mb-2">Rs. <?php echo number_format($row['price'],2); ?></div>

                            <?php if($row['stock'] > 0){ ?>
                                <span class="badge bg-success mb-3">In Stock (<?php echo $row['stock']; ?>)</span>
                            <?php } else { ?>
                                <span class="badge bg-danger mb-3">Out of Stock</span>
                            <?php } ?>

                            <div class="mt-auto">

                                <a href="product_details.php?id=<?php echo $row['product_id']; ?>"
                                   class="btn btn-outline-primary w-100 mb-2">
                                    <i class="fa-solid fa-eye"></i> View Details
                                </a>

                                <?php if($row['stock'] > 0){ ?>
                                    <a href="../actions/add_to_cart.php?product_id=<?php echo $row['product_id']; ?>"
                                       class="btn btn-warning w-100 mb-2">
                                        <i class="fa-solid fa-cart-shopping"></i> Add to Cart
                                    </a>
                                <?php } ?>

                                <a href="../actions/remove_wishlist.php?id=<?php echo $row['wishlist_id']; ?>"
                                   class="btn btn-danger w-100"
                                   onclick="return confirm('Remove this product from wishlist?')">
                                    <i class="fa-solid fa-trash"></i> Remove
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            <?php } ?>

        </div>

    <?php } else { ?>

        <div class="empty-box">
            <i class="fa-regular fa-heart fa-5x text-muted mb-4"></i>
            <h3>Your Wishlist is Empty</h3>
            <p class="text-muted">Add products to your wishlist to save them for later.</p>
            <a href="products.php" class="btn btn-primary">Browse Products</a>
        </div>

    <?php } ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
