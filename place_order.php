<?php
session_start();
include 'admin/component/connection.php';

if (!isset($_POST['place_order']) || empty($_SESSION['cart'])) {
    header("Location: checkout.php");
    exit;
}

$name    = $_POST['name'];
$email   = $_POST['email'];
$phone   = $_POST['phone'];
$address = $_POST['address'];
$payment = $_POST['payment'];

$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['qty'];
}

/* INSERT ORDER */
$stmt = mysqli_prepare($conn,
    "INSERT INTO orders (customer_name, email, phone, address, payment_method, total_amount)
     VALUES (?, ?, ?, ?, ?, ?)"
);
mysqli_stmt_bind_param($stmt, "sssssd",
    $name, $email, $phone, $address, $payment, $total
);
mysqli_stmt_execute($stmt);

$order_id = mysqli_insert_id($conn);

/* INSERT ORDER ITEMS */
$itemStmt = mysqli_prepare($conn,
    "INSERT INTO order_items (order_id, product_name, price, quantity, subtotal)
     VALUES (?, ?, ?, ?, ?)"
);

foreach ($_SESSION['cart'] as $item) {
    $sub = $item['price'] * $item['qty'];
    mysqli_stmt_bind_param(
        $itemStmt,
        "isdid",
        $order_id,
        $item['name'],
        $item['price'],
        $item['qty'],
        $sub
    );
    mysqli_stmt_execute($itemStmt);
}

/* CLEAR CART */
unset($_SESSION['cart']);

/* SUCCESS */
header("Location: order-success.php");
exit;