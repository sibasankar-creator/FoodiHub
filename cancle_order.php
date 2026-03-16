<?php
session_start();
include 'admin/component/connection.php';

if(isset($_POST['confirm_cancel'])) {

    $order_id = (int)$_POST['order_id'];

    mysqli_query($conn, "
        UPDATE orders 
        SET status='Cancelled'
        WHERE id=$order_id 
        AND status='Pending'
    ");

    header("Location: profile.php#orders");
    exit;
}
?>
