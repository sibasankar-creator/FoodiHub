<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FAQ's | FoodiHub</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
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

         .top-nav {
            background: #ffffff;
            padding: 12px 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .logo-link img {
            height: 40px;
            cursor: pointer;
        }

        /* ===== HERO ===== */
        .faq-hero {
            height: 40vh;
            background:
                linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                url("./images/online-ordering-platforms-for-restaurants.jpg");
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #fff;
            padding: 20px;
        }

        .faq-hero h1 {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .faq-hero p {
            font-size: 18px;
        }

        /* ===== CONTAINER ===== */
        .faq-container {
            max-width: 900px;
            margin: 60px auto;
            padding: 0 20px;
        }

        .faq-title {
            text-align: center;
            margin-bottom: 40px;
        }

        .faq-title h2 {
            font-size: 32px;
            color: #ff7a00;
            margin-bottom: 10px;
        }

        .faq-title p {
            color: #555;
            font-size: 16px;
        }

        /* ===== FAQ ITEM ===== */
        .faq-item {
            background: #fff;
            border-radius: 12px;
            margin-bottom: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .faq-item details {
            padding: 20px;
        }

        .faq-item summary {
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            list-style: none;
            color: #333;
        }

        .faq-item summary::-webkit-details-marker {
            display: none;
        }

        .faq-item summary::after {
            content: "+";
            float: right;
            font-size: 22px;
            color: #ff7a00;
        }

        .faq-item details[open] summary::after {
            content: "-";
        }

        .faq-item p {
            margin-top: 15px;
            font-size: 15px;
            color: #555;
            line-height: 1.6;
        }

        /* ===== CTA ===== */
        .faq-cta {
            margin-top: 70px;
            background: #ff7a00;
            color: #fff;
            padding: 40px 20px;
            text-align: center;
        }

        .faq-cta h2 {
            margin-bottom: 10px;
            font-size: 28px;
        }

        .faq-cta p {
            margin-bottom: 20px;
            font-size: 16px;
        }

        .faq-cta a {
            display: inline-block;
            padding: 12px 30px;
            background: #fff;
            color: #ff7a00;
            text-decoration: none;
            border-radius: 25px;
            font-weight: bold;
        }

        .faq-cta a:hover {
            background: #f1f1f1;
        }

        /* ===== FOOTER ===== */
        footer {
            background: #fff;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
            font-size: 14px;
            color: #666;
        }
    </style>
</head>

<body>

    <header class="top-nav">
    <a href="../index.php" class="logo-link">
        <img src="../Navbar_package/house-regular-full.svg" alt="Home">
    </a>
</header>

<!-- ===== HERO ===== -->
<section class="faq-hero">
    <div>
        <h1>Frequently Asked Questions</h1>
        <p>Find answers to common questions about FoodiHub</p>
    </div>
</section>

<!-- ===== FAQ CONTENT ===== -->
<section class="faq-container">

    <div class="faq-title">
        <h2>Need Help?</h2>
        <p>Here are some of the most common questions asked by our users.</p>
    </div>

    <div class="faq-item">
        <details>
            <summary>How do I place an order on FoodiHub?</summary>
            <p>
                Simply login to your account, choose your favorite food items,
                add them to the cart, and proceed to checkout.
            </p>
        </details>
    </div>

    <div class="faq-item">
        <details>
            <summary>Do I need to create an account to order food?</summary>
            <p>
                Yes, creating an account helps us manage your orders and
                provide a better experience.
            </p>
        </details>
    </div>

    <div class="faq-item">
        <details>
            <summary>How long does delivery take?</summary>
            <p>
                Delivery time depends on your location and restaurant,
                but we aim to deliver within 30–45 minutes.
            </p>
        </details>
    </div>

    <div class="faq-item">
        <details>
            <summary>What payment methods are available?</summary>
            <p>
                Currently, FoodiHub supports cash on delivery and
                selected online payment options.
            </p>
        </details>
    </div>

    <div class="faq-item">
        <details>
            <summary>Can I cancel my order?</summary>
            <p>
                Orders can be canceled within a short time after placing them.
                Please contact support for help.
            </p>
        </details>
    </div>

    <div class="faq-item">
        <details>
            <summary>How can I contact customer support?</summary>
            <p>
                You can reach us through the Contact Us page or email
                our support team anytime.
            </p>
        </details>
    </div>

</section>

<!-- ===== CTA ===== -->
<section class="faq-cta">
    <h2>Still Have Questions?</h2>
    <p>Our support team is here to help you.</p>
    <a href="../contact.php">Contact Support</a>
</section>

<!-- ===== FOOTER ===== -->
<footer>
    © 2026 FoodiHub. All Rights Reserved.
</footer>

</body>
</html>
