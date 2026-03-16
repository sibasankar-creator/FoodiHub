<?php
include '../component/connection.php';

if (!isset($_GET['id'])) {
    header("Location: meal.php");
    exit;
}

$id = (int)$_GET['id'];

/* FETCH IMAGE PATH */
$res = mysqli_query($conn, "SELECT image FROM product_meal WHERE id = $id");
if (mysqli_num_rows($res) !== 1) {
    header("Location: meal.php");
    exit;
}

$row = mysqli_fetch_assoc($res);

/* DELETE IMAGE FILE */
$imagePath = "../" . $row['image'];
if (file_exists($imagePath)) {
    unlink($imagePath);
}

/* DELETE PRODUCT */
mysqli_query($conn, "DELETE FROM product_meal WHERE id = $id");

header("Location: meal.php");
exit;
