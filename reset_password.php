<?php
session_start();
include 'admin/component/connection.php';
date_default_timezone_set('Asia/Kolkata');

if(!isset($_GET['token'])){
    die("Invalid access");
}

$token = trim($_GET['token']);

$stmt = $conn->prepare("SELECT id, token_expire FROM users WHERE reset_token=?");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    die("Invalid token!");
}

$row = $result->fetch_assoc();

if(strtotime($row['token_expire']) < time()){
    die("Token Expired!");
}

if(isset($_POST['reset_password'])){

    $new_password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE users SET password=?, reset_token=NULL, token_expire=NULL WHERE reset_token=?");
    $stmt->bind_param("ss", $new_password, $token);
    $stmt->execute();

    echo "<script>alert('Password Updated Successfully'); window.location='choose-login.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Reset Password</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: 'Segoe UI', sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#ff7a00,#ffb347);
}

.box{
    background:#fff;
    width:400px;
    padding:40px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
    text-align:center;
}

.box h2{
    margin-bottom:25px;
    color:#333;
}

.input-group{
    margin-bottom:20px;
    text-align:left;
}

.input-group label{
    font-size:14px;
    color:#555;
}

.input-group input{
    width:100%;
    padding:12px;
    margin-top:5px;
    border:1px solid #ddd;
    border-radius:8px;
    font-size:14px;
    transition:0.3s;
}

.input-group input:focus{
    border-color:#ff7a00;
    outline:none;
    box-shadow:0 0 5px rgba(255,122,0,0.5);
}

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#ff7a00;
    color:#fff;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#e66a00;
}

.footer-text{
    margin-top:15px;
    font-size:13px;
    color:#777;
}
</style>

</head>
<body>

<div class="box">
    <h2>Reset Your Password</h2>

    <form method="post">
        <div class="input-group">
            <label>New Password</label>
            <input type="password" name="password" placeholder="Enter new password" required>
        </div>

        <button type="submit" name="reset_password">
            Update Password
        </button>
    </form>

    <div class="footer-text">
        FoodiHub Security System
    </div>
</div>

</body>
</html>

