<?php
session_start();
include '../admin/component/connection.php';

/* UltraMsg WhatsApp Configuration */
$instance_id = "instance162040";
$token = "aq8appfrb3jz6hyp";

$error = "";

if (isset($_POST['register'])) {

    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $mobile   = preg_replace('/[^0-9]/', '', $_POST['mobile']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $cpass    = $_POST['confirm_password'];
    $address  = mysqli_real_escape_string($conn, $_POST['address']);
    $pincode  = mysqli_real_escape_string($conn, $_POST['pincode']);

    /* Password Match Check */
    if ($password !== $cpass) {
        $error = "Passwords do not match";
    } 
    else {

        /* Check existing user */
        $check = mysqli_query($conn,
            "SELECT id FROM users WHERE email='$email' OR username='$username'"
        );

        if (mysqli_num_rows($check) > 0) {
            $error = "Email or Username already exists";
        }
        else {

            /* Password Hash */
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $insert = mysqli_query($conn,
                "INSERT INTO users 
                (full_name,email,mobile,username,password,address,pincode)
                VALUES
                ('$name','$email','$mobile','$username','$hashed','$address','$pincode')"
            );

            if ($insert) {

                /* WhatsApp Message */
                $phone = "91".$mobile;

                $message = "Hello $name 👋
Welcome to FoodieExpress!

Your account has been created successfully ✅

Username: $username

You can now login and order your favorite food 🍕🍔

Thank you for joining us.";

                $url = "https://api.ultramsg.com/$instance_id/messages/chat?token=$token";

                $data = [
                    "to" => $phone,
                    "body" => $message
                ];

                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL,$url);
                curl_setopt($ch, CURLOPT_POST,true);
                curl_setopt($ch, CURLOPT_POSTFIELDS,http_build_query($data));
                curl_setopt($ch, CURLOPT_RETURNTRANSFER,true);

                $response = curl_exec($ch);
                curl_close($ch);

                $_SESSION['register_success'] =
                "Account created successfully! Please login.";

                header("Location: login.php");
                exit();
            }
            else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}
?>


<!DOCTYPE html>
<html>

<head>
    <title>Create Account | FoodieExpress</title>

    <style>
        body {
            font-family: Arial;
            background: linear-gradient(135deg, #ff4b2b, #ff416c);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .card {
            background: white;
            width: 420px;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 25px;
            background: #ff4b2b;
            color: white;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }

        button:hover {
            background: #ff2a00;
        }

        .error {
            background: #ffe6e6;
            padding: 10px;
            color: red;
            border-radius: 6px;
            margin-bottom: 10px;
            text-align: center;
        }

        a {
            text-decoration: none;
            color: #ff4b2b;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="card">

        <h2>Create Account</h2>

        <?php if($error){ ?>
        <div class="error">
            <?php echo $error; ?>
        </div>
        <?php } ?>

        <form method="POST">

            <input type="text" name="name" placeholder="Full Name" required>

            <input type="email" name="email" placeholder="Email Address" required>

            <input type="text" name="username" placeholder="Username" required>

            <input type="text" name="mobile" pattern="[0-9]{10}" maxlength="10" placeholder="Mobile Number" required>

            <input type="password" name="password" placeholder="Password" required>

            <input type="password" name="confirm_password" placeholder="Confirm Password" required>

            <textarea name="address" placeholder="Delivery Address" required></textarea>

            <input type="text" name="pincode" pattern="[0-9]{6}" maxlength="6" placeholder="Pincode" required>

            <button type="submit" name="register">Create My Account</button>

            <p style="text-align:center;margin-top:10px;">
                Already member? <a href="login.php">Login</a>
            </p>

        </form>

    </div>
<script src="../main1.js"></script>
</body>

</html>