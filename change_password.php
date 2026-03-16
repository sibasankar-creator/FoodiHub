<?php
session_start();
include "./admin/component/connection.php";

if(!isset($_SESSION['reset_email'])){
    header("Location: forgot.php");
    exit();
}

$message = "";

if(isset($_POST['change'])){

    $email = $_SESSION['reset_email'];
    $new_password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if($new_password !== $confirm_password){
        $message = "<div class='error'>Passwords do not match!</div>";
    } else {

        $hashed = password_hash($new_password, PASSWORD_DEFAULT);

        mysqli_query($conn,
        "UPDATE users 
         SET password='$hashed', otp=NULL, otp_expire=NULL 
         WHERE email='$email'");

        session_destroy();

        $message = "<div class='success'>
                        Password Changed Successfully ✅
                        <br><a href='choose-login.php'>Login Now</a>
                    </div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Password | FoodiHub</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #ff7a00, #ffb347);
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .card{
            background:#fff;
            width:350px;
            padding:30px;
            border-radius:12px;
            box-shadow:0 15px 35px rgba(0,0,0,0.2);
            text-align:center;
        }

        h2{
            margin-bottom:20px;
            color:#333;
        }

        input{
            width:100%;
            padding:10px;
            margin:10px 0;
            border-radius:6px;
            border:1px solid #ccc;
            font-size:14px;
        }

        input:focus{
            outline:none;
            border-color:#ff7a00;
        }

        button{
            width:100%;
            padding:12px;
            border:none;
            border-radius:25px;
            background:#ff7a00;
            color:#fff;
            font-weight:bold;
            cursor:pointer;
        }

        button:hover{
            background:#e96b00;
        }

        .error{
            margin-bottom:15px;
            padding:10px;
            background:#ffe6e6;
            color:#b30000;
            border-radius:6px;
        }

        .success{
            margin-bottom:15px;
            padding:10px;
            background:#e6ffed;
            color:#1e7e34;
            border-radius:6px;
        }

        a{
            color:#ff7a00;
            font-weight:bold;
            text-decoration:none;
        }
    </style>
</head>

<body>

<div class="card">
    <h2>Change Password</h2>

    <?php echo $message; ?>

    <form method="post">
        <input type="password" name="password" placeholder="New Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        <button type="submit" name="change">Change Password</button>
    </form>
</div>

</body>
</html>
