<?php
session_start();
require_once '../component/connection.php';

/* Already logged in */
// if (isset($_SESSION['admin_id'])) {
//     header("Location: dashboard.php");
//     exit;
// }

$error = "";

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare(
        $conn,
        "SELECT id, username, password FROM admin WHERE username = ?"
    );
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) === 1) {

        $admin = mysqli_fetch_assoc($result);

        if (password_verify($password, $admin['password'])) {

            $_SESSION['admin_id']   = $admin['id'];
            $_SESSION['admin_name'] = $admin['username'];

            // ✅ FIXED REDIRECT
            header("Location: admin-manage.php");
            exit;

        } else {
            $error = "❌ Incorrect password";
        }

    } else {
        $error = "❌ Admin not found";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg,#ff7a00,#ff9f45);
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }
        .auth-box{
            background:#fff;
            padding:30px;
            border-radius:12px;
            width:320px;
            text-align:center;
            box-shadow: 0 10px 25px rgba(0,0,0,.2);
        }
        input{
            width:100%;
            padding:10px;
            margin-bottom:12px;
            border-radius:6px;
            border:1px solid #ccc;
        }
        .btn{
            width:100%;
            padding:10px;
            background:#333;
            color:#fff;
            border:none;
            border-radius:25px;
            font-weight:bold;
            cursor:pointer;
        }
        .error{
            color:red;
            font-size:14px;
            margin-top:10px;
        }
    </style>
</head>
<body>

<div class="auth-box">
    <h2>Admin Login</h2>

    <form method="post">
        <input type="text" name="username" placeholder="Admin Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button class="btn" name="login">Login</button>
    </form>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
</div>

</body>
</html>
