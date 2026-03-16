<?php
include '../component/connection.php';

$id = (int)$_POST['id'];
$status = $_POST['status'];

mysqli_query($conn,
    "UPDATE orders SET status='$status' WHERE id=$id"
);

header("Location: orders.php?id=$id");
exit;
