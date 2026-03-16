<?php
define('BASE_URL', '/FoodiHub/');
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign In</title>
    <style>
        body {
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #ff7a00, #ff9f45);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.auth-box {
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    width: 320px;
    text-align: center;
}

.auth-box h2 {
    margin-bottom: 20px;
}

.auth-box input {
    width: 100%;
    padding: 10px;
    margin-bottom: 12px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

.btn {
    width: 100%;
    padding: 10px;
    background: #ff7a00;
    border: none;
    color: #fff;
    border-radius: 25px;
    font-weight: bold;
    cursor: pointer;
}

.admin-btn {
    background: #333;
}

.login-btn {
    display: block;
    padding: 12px;
    margin-bottom: 12px;
    text-decoration: none;
    color: #fff;
    border-radius: 25px;
    font-weight: bold;
}

.login-btn.user {
    background: #ff7a00;
}

.login-btn.admin {
    background: #333;
}

.warning {
    color: red;
    font-size: 14px;
}

    </style>
</head>
<body>

<div class="auth-box">
    <h2>Sign In As</h2>

    <a href="Navbar_package/login.php" class="login-btn user">User Login</a>
   <a href="<?= BASE_URL ?>admin/admin_changes/admin-login.php"
   class="login-btn admin">
   Admin Login
</a>



    <p><a href="index.php">← Back to Home</a></p>
</div>

</body>
</html>
