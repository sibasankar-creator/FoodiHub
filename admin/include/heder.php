<?php
session_start();
// optional admin login check later
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel | Food Website</title>

  <link rel="stylesheet" href="../main.css"> 
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>

<div class="dashboard">

<!-- ========== SIDEBAR ========== -->
<div class="sidebar">
    <h2>Admin Panel</h2>

    <a href="dashboard.php">
        <i class="fas fa-chart-line"></i> User List
    </a>

    <a href="admin-manage.php">
        <i class="fas fa-user-shield"></i> Manage Admin
    </a>

    <a href="product_manage.php">
        <i class="fas fa-box"></i> Products
    </a>

    <a href="meal.php">
        <i class="fas fa-box"></i> Meal
    </a>

    <a href="orders.php">
        <i class="fas fa-shopping-cart"></i> Orders
    </a>

    <a href="feedback.php">
        <i class="fas fa-star"></i> Feed Back
    </a>

    <a href="../admin_changes/contact_detalis.php">
        <i class="fas fa-user"></i> Contact details
    </a>
    
    <a href="../../index.php">
        <i class="fas fa-eye"></i> View Site
    </a>


    <a href="../admin_changes/admin-logout.php" class="logout">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>
</div>

<!-- ========== MAIN START ========== -->
<div class="main">
