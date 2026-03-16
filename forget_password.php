
<?php
session_start();
include "./admin/component/connection.php";

// 🔐 UltraMsg Config
$instance_id = "instance162040";
$token = "aq8appfrb3jz6hyp";  // Replace with new token

$message_status = "";

if(isset($_POST['send_otp'])){

    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){

        $row = mysqli_fetch_assoc($check);
        $phone = $row['mobile'];

        if(empty($phone)){
            $message_status = "<div class='error'>Mobile number not found in database.</div>";
        } else {

            $otp = random_int(100000, 999999);
            $expire = date("Y-m-d H:i:s", strtotime("+5 minutes"));

            mysqli_query($conn,
            "UPDATE users 
             SET otp='$otp', otp_expire='$expire'
             WHERE email='$email'");

            $_SESSION['reset_email'] = $email;

            $message = "Your FoodiHub OTP is: $otp. Valid for 5 minutes.";

            $url = "https://api.ultramsg.com/$instance_id/messages/chat?token=$token";

            $data = [
                "to" => "91".$phone,
                "body" => $message
            ];

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

            $response = curl_exec($ch);
            curl_close($ch);

            $message_status = "<div class='success'>
                OTP sent successfully to your WhatsApp ✅
                <br><a href='verifi_otp.php'>Verify OTP</a>
            </div>";
        }

    } else {
        $message_status = "<div class='error'>Email not found!</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password | FoodiHub</title>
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

        .success{
            margin-bottom:15px;
            padding:10px;
            background:#e6ffed;
            color:#1e7e34;
            border-radius:6px;
        }

        .error{
            margin-bottom:15px;
            padding:10px;
            background:#ffe6e6;
            color:#b30000;
            border-radius:6px;
        }

        a{
            color:#ff7a00;
            text-decoration:none;
            font-weight:bold;
        }
    </style>
</head>

<body>

<div class="card">
    <h2>Forgot Password</h2>

    <?php echo $message_status; ?>

    <form method="post">
        <input type="email" name="email" placeholder="Enter your email" required>
        <button type="submit" name="send_otp">Send OTP via WhatsApp</button>
    </form>
</div>

</body>
</html>
