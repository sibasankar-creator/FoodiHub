<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Delivery | Home</title>

    <style>
        /* ===== RESET ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            color: #333;
        }

        /* ===== HEADER ===== */
        header {
            background: #fff;
            padding: 15px 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .nav {
            max-width: 1100px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #ff7a00;
        }

        .nav-btns a {
            margin-left: 10px;
        }

        .btn {
            background: #ff7a00;
            color: #fff;
            padding: 10px 22px;
            text-decoration: none;
            border-radius: 25px;
            font-weight: bold;
        }

        .btn-outline {
            border: 2px solid #ff7a00;
            color: #ff7a00;
            padding: 8px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
        }

        /* ===== HERO ===== */
        .hero {
            height: 75vh;
            background:
                linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)),
                url("./image5.png");
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #fff;
            padding: 20px;
        }

        .hero h1 {
            font-size: 44px;
            margin-bottom: 15px;
        }

        .hero p {
            font-size: 18px;
            margin-bottom: 25px;
        }

        .hero a {
            margin: 0 8px;
        }

        /* ===== FEATURES ===== */
        .features {
            max-width: 1100px;
            margin: 60px auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            padding: 0 20px;
        }

        .feature {
            background: #fff;
            padding: 30px;
            border-radius: 14px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        .feature h3 {
            color: #ff7a00;
            margin-bottom: 10px;
        }

        .feature p {
            color: #555;
            font-size: 15px;
        }

        /* ===== FOOTER ===== */
        footer {
            background: #fff;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
            font-size: 14px;
            color: #666;
        }
    </style>
</head>

<body>

<!-- ===== HEADER ===== -->
<header>
    <div class="nav">
        <div class="logo">FoodDelivery</div>

        <div class="nav-btns">
            <a href="../choose-login.php" class="btn-outline">Sign In</a>
            <a href="register.php" class="btn">Sign Up</a>
        </div>
    </div>
</header>

<!-- ===== HERO ===== -->
<section class="hero">
    <div>
        <h1>Delicious Food, Delivered Fast</h1>
        <p>Login to explore fresh meals from your favorite restaurants</p>

        <a href="../choose-login.php" class="btn">Login Now</a>
        <a href="register.php" class="btn-outline">Create Account</a>
    </div>
</section>

<!-- ===== FEATURES ===== -->
<section class="features">
    <div class="feature">
        <h3>Fast Delivery</h3>
        <p>Hot and fresh food delivered to your doorstep on time.</p>
    </div>

    <div class="feature">
        <h3>Fresh Ingredients</h3>
        <p>We use only fresh, high-quality ingredients in every meal.</p>
    </div>

    <div class="feature">
        <h3>Easy Ordering</h3>
        <p>Simple login, quick ordering, and hassle-free experience.</p>
    </div>
</section>

<!-- ===== FOOTER ===== -->
<footer>
    © 2026 FoodDelivery. All Rights Reserved.
</footer>

</body>
</html>
