<?php
// components/connect.php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "foodihub";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
