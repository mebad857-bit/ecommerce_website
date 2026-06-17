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

$sql = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>

    <title>Products</title>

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
            background:linear-gradient(135deg,#4facfe,#00f2fe);
            color:white;
            padding:25px;
            border-radius:20px;
            margin-bottom:30px;
            box-shadow:0 4px 20px rgba(0,0,0,0.1);
        }

        .product-card{
            border:none;
            border-radius:20px;
            overflow:hidden;
            transition:0.3s;
            box-shadow:0 4px 20px rgba(0,0,0,0.08);
            background:white;
        }

        .product-card:hover{
            transform:translateY(-10px);
        }

        .product-image{
            width:100%;
            height:220px;
            object-fit:cover;
        }

        .price{
            color:#198754;
            font-size:22px;
            font-weight:bold;
        }

        .card-body{
            padding:20px;
        }

    </style>

</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="content">

    <div class="page-header">
        <h2>
            <i class="fa-solid fa-store"></i>
            Browse Products
        </h2>
        <p class="mb-0">Explore our latest collection and shop your favorites.</p>
    </div>

    <div class="row g-4">

        <?php if(mysqli_num_rows($result) > 0){ ?>

            <?php while($row = mysqli_fetch_assoc($result)){ ?>

                <div class="col-lg-4 col-md-6">

                    <div class="card product-card h-100">

                        <?php if(!empty($row['image'])){ ?>
                            <img src="../uploads/products/<?php echo $row['image']; ?>" class="product-image">
                        <?php } else { ?>
                            <img src="https://via.placeholder.com/500x220?text=No+Image" class="product-image">
                        <?php } ?>

                        <div class="card-body d-flex flex-column">

                            <h5><?php echo htmlspecialchars($row['name']); ?></h5>

                            <p class="text-muted small">
                                <?php
                                echo htmlspecialchars(substr($row['description'], 0, 80));
                                if(strlen($row['description']) > 80) echo "...";
                                ?>
                            </p>

                            <div class="price mb-2">Rs. <?php echo number_format($row['price'],2); ?></div>

                            <?php if($row['stock'] > 0){ ?>
                                <span class="badge bg-success mb-3">In Stock: <?php echo $row['stock']; ?></span>
                            <?php } else { ?>
                                <span class="badge bg-danger mb-3">Out of Stock</span>
                            <?php } ?>

                            <div class="mt-auto">

                                <a href="product_details.php?id=<?php echo $row['id']; ?>"
                                   class="btn btn-outline-primary w-100 mb-2">
                                    <i class="fa-solid fa-eye"></i> View Details
                                </a>

                                <?php if($row['stock'] > 0){ ?>

                                    <a href="../actions/add_to_cart.php?product_id=<?php echo $row['id']; ?>"
                                       class="btn btn-warning w-100 mb-2">
                                        <i class="fa-solid fa-cart-shopping"></i> Add to Cart
                                    </a>

                                    <a href="../actions/add_to_wishlist.php?product_id=<?php echo $row['id']; ?>"
                                       class="btn btn-outline-danger w-100">
                                        <i class="fa-regular fa-heart"></i> Add to Wishlist
                                    </a>

                                <?php } else { ?>

                                    <button class="btn btn-secondary w-100" disabled>Out of Stock</button>

                                <?php } ?>

                            </div>

                        </div>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="col-12">
                <div class="card p-5 text-center border-0 shadow-sm">
                    <i class="fa-solid fa-box-open fa-5x text-muted mb-4"></i>
                    <h3>No Products Available</h3>
                    <p class="text-muted">Products will appear here once the admin adds them.</p>
                </div>
            </div>

        <?php } ?>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
