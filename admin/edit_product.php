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

if (!isset($_GET['id'])) {
    header("Location: manage_products.php");
    exit();
}

$product_id = intval($_GET['id']);

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $product_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    header("Location: manage_products.php");
    exit();
}

$product = mysqli_fetch_assoc($result);
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $image_name = $product['image'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $file_name = $_FILES['image']['name'];
        $tmp_name = $_FILES['image']['tmp_name'];
        $extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (in_array($extension, $allowed)) {

            if (!empty($product['image']) && file_exists("../uploads/products/" . $product['image'])) {
                unlink("../uploads/products/" . $product['image']);
            }

            $image_name = time() . "_" . basename($file_name);
            move_uploaded_file($tmp_name, "../uploads/products/" . $image_name);
        }
    }

    $update_sql = "UPDATE products SET name=?, description=?, price=?, stock=?, image=? WHERE id=?";
    $update_stmt = mysqli_prepare($conn, $update_sql);
    mysqli_stmt_bind_param($update_stmt, "ssdisi", $name, $description, $price, $stock, $image_name, $product_id);

    if (mysqli_stmt_execute($update_stmt)) {
        $_SESSION['success'] = "Product updated successfully.";
        header("Location: manage_products.php");
        exit();
    } else {
        $message = "Failed to update product.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Edit Product</title>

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
            background:linear-gradient(135deg,#f9a825,#f57f17);
            color:white;
            padding:25px;
            border-radius:20px;
            margin-bottom:30px;
            box-shadow:0 4px 20px rgba(0,0,0,0.1);
        }

        .form-card{
            background:white;
            padding:30px;
            border-radius:20px;
            box-shadow:0 4px 20px rgba(0,0,0,0.08);
        }

    </style>

</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="content">

    <div class="page-header">
        <h2>
            <i class="fa-solid fa-pen-to-square"></i>
            Edit Product
        </h2>
        <p class="mb-0">Update product information.</p>
    </div>

    <div class="form-card">

        <?php if (!empty($message)) { ?>
            <div class="alert alert-danger">
                <?php echo $message; ?>
            </div>
        <?php } ?>

        <form method="POST" enctype="multipart/form-data">

            <div class="mb-3">
                <label class="form-label fw-bold">Product Name</label>
                <input type="text" name="name" class="form-control"
                       value="<?php echo htmlspecialchars($product['name']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Description</label>
                <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($product['description']); ?></textarea>
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Price (Rs.)</label>
                    <input type="number" step="0.01" name="price" class="form-control"
                           value="<?php echo $product['price']; ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Stock</label>
                    <input type="number" name="stock" class="form-control"
                           value="<?php echo $product['stock']; ?>" required>
                </div>

            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Current Image</label><br>
                <?php if (!empty($product['image'])) { ?>
                    <img src="../uploads/products/<?php echo $product['image']; ?>"
                         width="120" class="img-thumbnail mb-2">
                <?php } else { ?>
                    <p class="text-muted">No Image</p>
                <?php } ?>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Replace Image</label>
                <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                <small class="text-muted">Leave empty to keep the current image.</small>
            </div>

            <button type="submit" class="btn btn-warning me-2">
                <i class="fa-solid fa-pen-to-square"></i> Update Product
            </button>

            <a href="manage_products.php" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i> Cancel
            </a>

        </form>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
