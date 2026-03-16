<?php
session_start();

/* Clear Cart */
if (isset($_GET['clear_cart'])) {
    unset($_SESSION['cart']);
    header("Location: index.php");
    exit;
}

/* Redirect if cart empty */
if (empty($_SESSION['cart'])) {
    header("Location: index.php");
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
    /* GOOGLE FONT */
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

    /* VARIABLES */
    :root {
        --primary: #f2bd12;
        --primary-dark: #d4a50e;
        --bg-body: #f9fafb;
        --white: #ffffff;
        --text-main: #111827;
        --text-muted: #6b7280;
        --border: #f3f4f6;
        --shadow: 0 10px 40px rgba(0, 0, 0, 0.06);
        --radius: 20px;
    }

    /* BODY */
    body {
        background: var(--bg-body);
        font-family: 'Plus Jakarta Sans', sans-serif;
        padding: 40px 20px;
        color: var(--text-main);
    }

    /* CART CONTAINER */
    .cart-container {
        max-width: 950px;
        margin: 40px auto;
        background: var(--white);
        padding: 40px;
        border-radius: var(--radius);
        box-shadow: var(--shadow);
    }

    .cart-container h2 {
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: 40px;
    }

    /* CART ITEM */
    .cart-item {
        display: grid;
        grid-template-columns: 100px 2fr 1fr 1fr 1fr;
        align-items: center;
        gap: 25px;
        padding: 25px 0;
        border-bottom: 1px solid var(--border);
    }

    .cart-item img {
        width: 90px;
        height: 90px;
        object-fit: cover;
        border-radius: 15px;
    }

    /* QTY BOX */
    .qty-box {
        display: flex;
        align-items: center;
        background: #f3f4f6;
        padding: 6px;
        border-radius: 50px;
        width: fit-content;
        margin: auto;
    }

    .qty-btn {
        width: 34px;
        height: 34px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        font-weight: bold;
    }

    .qty-box strong {
        padding: 0 15px;
    }

    /* FOOTER */
    .cart-footer {
        margin-top: 50px;
        padding-top: 30px;
        border-top: 2px solid var(--border);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .cart-footer h3 {
        font-size: 1.6rem;
    }

    /* BUTTON GROUP */
    .btn-group {
        display: flex;
        gap: 15px;
    }

    .btn {
        padding: 14px 28px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 700;
        font-size: 14px;
        transition: 0.3s;
    }

    .btn.gray {
        background: #f3f4f6;
        color: #555;
    }

    .btn.gray:hover {
        background: #e5e7eb;
    }

    .btn.yellow {
        background: var(--primary);
        color: #000;
    }

    .btn.yellow:hover {
        background: #000;
        color: white;
    }

    .btn.red {
        background: #ff4d4d;
        color: white;
    }

    .btn.red:hover {
        background: #cc0000;
    }

    /* RESPONSIVE */
    @media(max-width:850px) {

        .cart-item {
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .cart-footer {
            flex-direction: column;
            gap: 20px;
        }

        .btn-group {
            flex-direction: column;
            width: 100%;
        }

        .btn {
            text-align: center;
        }

    }
    </style>
</head>

<body>

    <div class="cart-container">

        <h2>Your Cart</h2>

        <?php foreach($_SESSION['cart'] as $id => $item): 

$sub = $item['price'] * $item['qty'];
$total += $sub;

?>

        <div class="cart-item">

            <img src="admin/<?= $item['image']; ?>">

            <strong><?= htmlspecialchars($item['name']); ?></strong>

            <span>₹<?= $item['price']; ?></span>

            <div class="qty-box">
                <a class="qty-btn" href="update_cart.php?action=minus&id=<?= $id ?>">−</a>

                <strong><?= $item['qty']; ?></strong>

                <a class="qty-btn" href="update_cart.php?action=plus&id=<?= $id ?>">+</a>
            </div>

            <strong>₹<?= $sub; ?></strong>

        </div>

        <?php endforeach; ?>


        <div class="cart-footer">

            <h3>Total: ₹<?= $total; ?></h3>

            <div class="btn-group">

                <a href="index.php#menu-item" class="btn gray">
                    ← Continue Shopping
                </a>

                <a href="cart.php?clear_cart=1" class="btn red"
                    onclick="return confirm('Are you sure you want to clear the cart?')">
                    Clear Cart
                </a>

                <a href="checkout.php" class="btn yellow">
                    Checkout →
                </a>

            </div>

        </div>

    </div>

</body>

</html>