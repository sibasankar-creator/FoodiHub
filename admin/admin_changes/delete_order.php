<?php
include '../component/connection.php';

if (!isset($_GET['id'])) {
    header("Location: orders.php");
    exit;
}

$order_id = (int) $_GET['id'];

/* Delete order items first (IMPORTANT) */
mysqli_query($conn,
    "DELETE FROM order_items WHERE order_id = $order_id"
);

/* Delete main order */
mysqli_query($conn,
    "DELETE FROM orders WHERE id = $order_id"
);

header("Location: orders.php");
exit;
