<?php
include '../component/connection.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM admin WHERE id=$id");
header("Location: admin-manage.php");
exit;

header("Location: admin-manage.php");
exit;
