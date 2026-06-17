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

$sql = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>

    <title>Manage Products</title>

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

        .product-image{
            width:80px;
            height:80px;
            object-fit:cover;
            border-radius:10px;
            border:1px solid #ddd;
        }

        .btn-action{
            margin:2px;
        }

        .empty-box{
            text-align:center;
            padding:50px;
        }

    </style>

</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="content">

    <div class="page-header d-flex justify-content-between align-items-center">

        <div>
            <h2>
                <i class="fa-solid fa-box"></i>
                Manage Products
            </h2>
            <p class="mb-0">View, edit and delete products.</p>
        </div>

        <a href="add_product.php" class="btn btn-light">
            <i class="fa-solid fa-plus"></i> Add Product
        </a>

    </div>

    <?php if(isset($_SESSION['success'])){ ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>

    <?php if(isset($_SESSION['error'])){ ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>

    <div class="table-container">

        <?php if(mysqli_num_rows($result) > 0){ ?>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Created At</th>
                        <th width="180">Actions</th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)){ ?>

                        <tr>

                            <td><?php echo $row['id']; ?></td>

                            <td>
                                <?php if(!empty($row['image'])){ ?>
                                    <img src="../uploads/products/<?php echo $row['image']; ?>" class="product-image">
                                <?php } else { ?>
                                    <span class="text-muted">No Image</span>
                                <?php } ?>
                            </td>

                            <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>

                            <td>
                                <?php
                                echo htmlspecialchars(substr($row['description'],0,50));
                                if(strlen($row['description']) > 50){ echo "..."; }
                                ?>
                            </td>

                            <td>Rs. <?php echo number_format($row['price'],2); ?></td>

                            <td>
                                <?php if($row['stock'] > 0){ ?>
                                    <span class="badge bg-success"><?php echo $row['stock']; ?></span>
                                <?php } else { ?>
                                    <span class="badge bg-danger">Out of Stock</span>
                                <?php } ?>
                            </td>

                            <td><?php echo $row['created_at']; ?></td>

                            <td>
                                <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm btn-action">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </a>
                                <a href="delete_product.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm btn-action"
                                   onclick="return confirm('Are you sure you want to delete this product?');">
                                    <i class="fa-solid fa-trash"></i> Delete
                                </a>
                            </td>

                        </tr>

                    <?php } ?>
                    </tbody>

                </table>

            </div>

        <?php } else { ?>

            <div class="empty-box">
                <i class="fa-solid fa-box-open fa-4x text-muted mb-3"></i>
                <h4>No Products Found</h4>
                <p class="text-muted">Click the button below to add your first product.</p>
                <a href="add_product.php" class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i> Add Product
                </a>
            </div>

        <?php } ?>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
