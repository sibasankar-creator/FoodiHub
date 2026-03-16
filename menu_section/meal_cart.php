<?php
session_start();

/* BASE URL */
define('BASE_URL', 'http://localhost/FoodiHub/');

/* CLEAR CART */
if(isset($_GET['clear_cart'])){
    unset($_SESSION['cart']);
    header("Location: menu.php");
    exit;
}

/* Redirect if cart empty */
if (empty($_SESSION['cart'])) {
    header("Location: menu.php");
    exit;
}

$total = 0;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Your Cart</title>

    <style>
    :root {
        --primary: #ff7a00;
        --primary-gradient: linear-gradient(135deg, #ff7a00 0%, #ff9500 100%);
        --dark: #0f172a;
        --gray: #64748b;
        --light-bg: #f8fafc;
        --transition: all 0.3s ease;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: var(--light-bg);
        margin: 0;
        padding: 30px;
    }

    /* CART CONTAINER */
    .cart-container {
        max-width: 900px;
        margin: auto;
        background: #fff;
        padding: 40px;
        border-radius: 25px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.06);
    }

    .cart-container h2 {
        text-align: center;
        font-size: 2rem;
        margin-bottom: 35px;
    }

    /* CART ITEM */
    .cart-item {
        display: grid;
        grid-template-columns: 90px 2fr 1fr 1fr 1fr;
        gap: 20px;
        align-items: center;
        padding: 20px 0;
        border-bottom: 1px solid #e5e7eb;
    }

    .cart-item img {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 15px;
    }

    .cart-item strong {
        font-size: 1.1rem;
    }

    .cart-item span {
        color: var(--gray);
    }

    /* QTY BOX */
    .qty-box {
        width: 100px;
        display: flex;
        align-items: center;
        background: #f1f5f9;
        padding: 3px;
        border-radius: 12px;
    }

    .qty-box a {
        width: 28px;
        height: 32px;
        text-decoration: none;
        background: #fff;
        color: var(--dark);
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        font-weight: bold;
        transition: var(--transition);
    }

    .qty-box a:hover {
        background: var(--primary);
        color: #fff;
    }

    .qty-box strong {
        margin: 0 14px;
    }

    /* FOOTER */
    .cart-footer {
        margin-top: 40px;
        text-align: right;
    }

    .cart-footer h3 {
        font-size: 1.6rem;
        margin-bottom: 20px;
    }

    /* BUTTONS */
    .btn {
        padding: 14px 28px;
        border-radius: 30px;
        font-weight: 800;
        text-decoration: none;
        transition: 0.3s;
    }

    .btn-checkout {
        background: linear-gradient(135deg, #ff7a00, #ff9500);
        color: #fff;
        box-shadow: 0 10px 20px rgba(255, 122, 0, 0.3);
    }

    .btn-checkout:hover {
        transform: translateY(-3px);
    }

    .btn-back {
        background: #e5e7eb;
        color: #111;
    }

    .btn-clear {
        background: #ff3b30;
        color: #fff;
    }
    </style>
</head>

<body>

    <div class="cart-container">

        <h2>Your Cart</h2>

        <?php foreach ($_SESSION['cart'] as $id => $item): 

$sub = $item['price'] * $item['qty'];
$total += $sub;

?>

        <div class="cart-item">

            <img src="<?= BASE_URL . 'admin/' . $item['image']; ?>">

            <strong><?= htmlspecialchars($item['name']); ?></strong>

            <span>₹<?= $item['price']; ?></span>

            <div class="qty-box">
                <a href="update_cart.php?action=minus&id=<?= $id ?>">−</a>

                <strong><?= $item['qty']; ?></strong>

                <a href="update_cart.php?action=plus&id=<?= $id ?>">+</a>
            </div>

            <strong>₹<?= $sub; ?></strong>

        </div>

        <?php endforeach; ?>

        <div class="cart-footer">

            <h3>Total: ₹<?= $total; ?></h3>

            <div style="margin-top:15px; display:flex; gap:15px; justify-content:flex-end;">

                <a href="menu.php" class="btn btn-back">
                    ← Continue Shopping
                </a>

                <a href="meal_cart.php?clear_cart=1" class="btn btn-clear"
                    onclick="return confirm('Clear all items from cart?')">
                    Clear Cart
                </a>

                <a href="meal_check_out.php" class="btn btn-checkout">
                    Proceed to Checkout →
                </a>

            </div>

        </div>

    </div>

</body>

</html>