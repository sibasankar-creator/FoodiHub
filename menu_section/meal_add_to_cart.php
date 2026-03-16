<?php
session_start();

$id    = (int) $_POST['id'];
$name  = $_POST['name'];
$price = (float) $_POST['price'];
$image = $_POST['image'];

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (!isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id] = [
        'name'  => $name,
        'price' => $price,
        'image' => $image,
        'qty'   => 1
    ];
} else {
    $_SESSION['cart'][$id]['qty']++;
}

header("Location: meal_cart.php");
exit;
