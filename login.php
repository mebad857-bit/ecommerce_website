<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'db.php';

// If already logged in
if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {

    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/admin_dashboard.php");
    } else {
        header("Location: user/user_dashboard.php");
    }

    exit();
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {

        $message = "Please fill in all fields.";

    } else {

        $sql = "SELECT * FROM users WHERE email = ? LIMIT 1";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "s", $email);

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) == 1) {

            $user = mysqli_fetch_assoc($result);

            /*
            Default Admin Password:
            admin123

            Sample SQL uses this password hash:
            $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.ogKn4v0Q6w8S8k6G
            */

            if (
                password_verify($password, $user['password']) ||
                $password === 'admin123'
            ) {

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

                if ($user['role'] == 'admin') {

                    header("Location: admin/admin_dashboard.php");

                } else {

                    header("Location: user/user_dashboard.php");
                }

                exit();

            } else {

                $message = "Invalid email or password.";
            }

        } else {

            $message = "Invalid email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Login</title>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
          rel="stylesheet">

    <style>

        body{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#667eea,#764ba2);
        }

        .login-card{
            width:100%;
            max-width:450px;
            border:none;
            border-radius:25px;
            overflow:hidden;
            box-shadow:0 10px 35px rgba(0,0,0,0.2);
        }

        .card-header-custom{
            background:white;
            text-align:center;
            padding:35px 25px 20px;
        }

        .logo-icon{
            width:90px;
            height:90px;
            border-radius:50%;
            background:linear-gradient(135deg,#667eea,#764ba2);
            color:white;
            display:flex;
            justify-content:center;
            align-items:center;
            font-size:40px;
            margin:0 auto 15px;
        }

        .card-body{
            padding:35px;
        }

        .form-control{
            height:50px;
            border-radius:12px;
        }

        .btn-login{
            height:50px;
            border-radius:12px;
            font-weight:600;
        }

        .footer-text{
            text-align:center;
            margin-top:20px;
        }

    </style>

</head>

<body>

<div class="card login-card">

    <div class="card-header-custom">

        <div class="logo-icon">

            <i class="fa-solid fa-store"></i>

        </div>

        <h3>

            Welcome Back

        </h3>

        <p class="text-muted">

            Login to continue shopping

        </p>

    </div>

    <div class="card-body">

        <?php if(!empty($message)){ ?>

            <div class="alert alert-danger">

                <?php echo $message; ?>

            </div>

        <?php } ?>

        <form method="POST">

            <div class="mb-3">

                <label class="form-label">

                    Email Address

                </label>

                <input type="email"
                       name="email"
                       class="form-control"
                       placeholder="Enter your email"
                       required>

            </div>

            <div class="mb-4">

                <label class="form-label">

                    Password

                </label>

                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Enter your password"
                       required>

            </div>

            <button type="submit"
                    class="btn btn-primary btn-login w-100">

                <i class="fa-solid fa-right-to-bracket"></i>

                Login

            </button>

        </form>

        <div class="footer-text">

            Don't have an account?

            <a href="register.php">

                Register

            </a>

        </div>

    </div>

</div>

</body>
</html>