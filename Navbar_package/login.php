<?php
session_start();
include '../admin/component/connection.php';

$error = "";
$success = "";

if (isset($_SESSION['register_success'])) {
    $success = $_SESSION['register_success'];
    unset($_SESSION['register_success']);
}

if (isset($_POST['login'])) {
    $user = trim($_POST['user']);
    $pass = $_POST['password'];

    if (empty($user) || empty($pass)) {
        $error = "Please fill all fields.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, username, full_name, password FROM users WHERE username = ? OR email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "ss", $user, $user);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            if (password_verify($pass, $row['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id']  = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['name']     = $row['full_name'];

                if (isset($_SESSION['redirect_after_login'])) {
                    $redirect = $_SESSION['redirect_after_login'];
                    unset($_SESSION['redirect_after_login']);
                    header("Location: ../" . $redirect);
                    exit();
                }
                header("Location: ../index.php");
                exit();
            } else { $error = "Incorrect password."; }
        } else { $error = "User not found."; }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FoodieExpress</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #FF6B6B;
            --secondary: #4ECDC4;
            --dark: #2D3436;
            --light: #f8f9fa;
            --shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

        body {
            background-color: var(--light);
            background-image: url('images/food-pattern.png'); /* Fallback to light if no image */
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-card {
            background: white;
            width: 100%;
            max-width: 900px;
            display: flex;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow);
            min-height: 550px;
        }

        /* Left Side: Gradient/Info */
        .side-info {
            flex: 1;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            padding: 40px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        @media (max-width: 768px) { .side-info { display: none; } }

        .side-info h2 { font-size: 2rem; margin-bottom: 15px; }
        .side-info p { opacity: 0.9; line-height: 1.6; margin-bottom: 30px; }

        .features { list-style: none; }
        .features li { margin-bottom: 15px; display: flex; align-items: center; gap: 12px; }
        .features i { 
            background: rgba(255,255,255,0.2); 
            padding: 8px; border-radius: 50%; width: 35px; text-align: center;
        }

        /* Right Side: Form */
        .side-form {
            flex: 1;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header { text-align: center; margin-bottom: 30px; }
        .form-header i { color: var(--primary); font-size: 3rem; margin-bottom: 10px; }
        .form-header h3 { color: var(--dark); font-size: 1.5rem; }

        .input-group { margin-bottom: 20px; position: relative; }
        .input-group label { 
            display: block; font-size: 0.85rem; font-weight: 600; 
            color: #666; margin-bottom: 8px; 
        }

        .input-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #eee;
            border-radius: 10px;
            outline: none;
            transition: 0.3s;
        }

        .input-group input:focus { border-color: var(--primary); }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 50px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-login:hover { background: #ff5252; transform: translateY(-2px); }

        .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.85rem;
            margin-bottom: 20px;
        }

        .options a { color: var(--primary); text-decoration: none; }

        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            text-align: center;
        }
        .alert-error { background: #ffe3e3; color: #e03131; border: 1px solid #ffc9c9; }
        .alert-success { background: #ebfbee; color: #2f9e44; border: 1px solid #d3f9d8; }

        .footer-text { text-align: center; margin-top: 25px; font-size: 0.9rem; color: #666; }
        .footer-text a { color: var(--primary); text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="side-info">
            <h2>Welcome Back!</h2>
            <p>Sign in to continue your food journey with FoodieExpress. Your favorite meals are just a few clicks away.</p>
            
            <ul class="features">
                <li><i class="fas fa-truck"></i> Fast Delivery</li>
                <li><i class="fas fa-utensils"></i> Quality Food</li>
                <li><i class="fas fa-wallet"></i> Best Prices</li>
                <li><i class="fas fa-headset"></i> 24/7 Support</li>
            </ul>
        </div>

        <div class="side-form">
            <div class="form-header">
                <i class="fas fa-utensils"></i>
                <h3>Sign In</h3>
                <p style="color:#888; font-size: 0.9rem;">Please login to your account</p>
            </div>

            <?php if($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="input-group">
                    <label>Username or Email</label>
                    <input type="text" name="user" placeholder="Enter your username or email" required>
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>

                <div class="options">
                    <label style="display:flex; align-items:center; gap:5px;">
                        <input type="checkbox"> Remember me
                    </label>
                    <a href="../forget_password.php">Forgot Password?</a>
                </div>

                <button type="submit" name="login" class="btn-login">Sign In</button>
            </form>

            <p class="footer-text">
                Don't have an account? <a href="register.php">Sign up</a>
            </p>
        </div>
    </div>
<script src="../main1.js"></script>
</body>
</html>