<?php
session_start();

$id = (int) $_GET['id'];
$action = $_GET['action'];

if (!isset($_SESSION['cart'][$id])) {
    header("Location: meal_cart.php");
    exit;
}

if ($action === 'plus') {
    $_SESSION['cart'][$id]['qty']++;
}

if ($action === 'minus') {
    $_SESSION['cart'][$id]['qty']--;
    if ($_SESSION['cart'][$id]['qty'] <= 0) {
        unset($_SESSION['cart'][$id]);
    }
}

header("Location: meal_cart.php");
exit;
