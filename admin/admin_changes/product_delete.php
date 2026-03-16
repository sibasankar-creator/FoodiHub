<?php
include '../component/connection.php';

if (!isset($_GET['id'])) {
    header("Location: product_manage.php");
    exit;
}

$id = (int) $_GET['id'];

mysqli_query($conn, "DELETE FROM products WHERE id=$id");

header("Location: product_manage.php");
exit;
