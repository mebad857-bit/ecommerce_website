<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'db.php';

// If already logged in
if (isset($_SESSION['user_id'])) {

    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/admin_dashboard.php");
    } else {
        header("Location: user/user_dashboard.php");
    }

    exit();
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Validation
    if (
        empty($name) ||
        empty($email) ||
        empty($password) ||
        empty($confirm_password)
    ) {

        $message = "Please fill in all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";

    } elseif (strlen($password) < 6) {

        $message = "Password must be at least 6 characters.";

    } elseif ($password != $confirm_password) {

        $message = "Passwords do not match.";

    } else {

        // Check Email Exists
        $check_sql = "SELECT id FROM users WHERE email = ?";

        $check_stmt = mysqli_prepare($conn, $check_sql);

        mysqli_stmt_bind_param(
            $check_stmt,
            "s",
            $email
        );

        mysqli_stmt_execute($check_stmt);

        $check_result = mysqli_stmt_get_result($check_stmt);

        if (mysqli_num_rows($check_result) > 0) {

            $message = "Email already registered.";

        } else {

            // Encrypt Password
            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Default Role = user
            $role = "user";

            $insert_sql = "INSERT INTO users
                          (
                            name,
                            email,
                            password,
                            role
                          )
                          VALUES (?, ?, ?, ?)";

            $insert_stmt = mysqli_prepare(
                $conn,
                $insert_sql
            );

            mysqli_stmt_bind_param(
                $insert_stmt,
                "ssss",
                $name,
                $email,
                $hashed_password,
                $role
            );

            if (mysqli_stmt_execute($insert_stmt)) {

                $message = "Registration successful. Please login.";

            } else {

                $message = "Something went wrong.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Register</title>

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
            background:linear-gradient(135deg,#11998e,#38ef7d);
        }

        .register-card{
            width:100%;
            max-width:500px;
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
            background:linear-gradient(135deg,#11998e,#38ef7d);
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

        .btn-register{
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

<div class="card register-card">

    <div class="card-header-custom">

        <div class="logo-icon">

            <i class="fa-solid fa-user-plus"></i>

        </div>

        <h3>

            Create Account

        </h3>

        <p class="text-muted">

            Register to start shopping

        </p>

    </div>

    <div class="card-body">

        <?php if(!empty($message)){ ?>

            <div class="alert <?php echo ($message == 'Registration successful. Please login.') ? 'alert-success' : 'alert-danger'; ?>">

                <?php echo $message; ?>

            </div>

        <?php } ?>

        <form method="POST">

            <div class="mb-3">

                <label class="form-label">

                    Full Name

                </label>

                <input type="text"
                       name="name"
                       class="form-control"
                       placeholder="Enter your full name"
                       required>

            </div>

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

            <div class="mb-3">

                <label class="form-label">

                    Password

                </label>

                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Enter password"
                       required>

            </div>

            <div class="mb-4">

                <label class="form-label">

                    Confirm Password

                </label>

                <input type="password"
                       name="confirm_password"
                       class="form-control"
                       placeholder="Confirm password"
                       required>

            </div>

            <button type="submit"
                    class="btn btn-success btn-register w-100">

                <i class="fa-solid fa-user-check"></i>

                Register

            </button>

        </form>

        <div class="footer-text">

            Already have an account?

            <a href="login.php">

                Login

            </a>

        </div>

    </div>

</div>

</body>
</html>