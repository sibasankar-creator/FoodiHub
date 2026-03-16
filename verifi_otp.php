<?php
session_start();
include "./admin/component/connection.php";

if(!isset($_SESSION['reset_email'])){
    header("Location: forgot.php");
    exit();
}

$message = "";

if(isset($_POST['verify'])){

    $email = $_SESSION['reset_email'];
    $user_otp = mysqli_real_escape_string($conn, $_POST['otp']);

    $result = mysqli_query($conn,
        "SELECT otp, otp_expire FROM users WHERE email='$email'"
    );

    if(mysqli_num_rows($result) > 0){

        $row = mysqli_fetch_assoc($result);

        if($row['otp'] === $user_otp){

            if(strtotime($row['otp_expire']) > time()){

                // Optional: clear OTP before moving forward
                mysqli_query($conn,
                    "UPDATE users SET otp=NULL, otp_expire=NULL WHERE email='$email'"
                );

                header("Location: change_password.php");
                exit();

            } else {
                $message = "<div class='error'>OTP Expired! Please request again.</div>";
            }

        } else {
            $message = "<div class='error'>Invalid OTP!</div>";
        }

    } else {
        $message = "<div class='error'>User not found!</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify OTP | FoodiHub</title>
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
    </style>
</head>

<body>

<div class="card">
    <h2>Verify OTP</h2>

    <?php echo $message; ?>

    <form method="post">
        <input type="text" name="otp" placeholder="Enter OTP" required>
        <button type="submit" name="verify">Verify OTP</button>
    </form>
</div>

</body>
</html>
