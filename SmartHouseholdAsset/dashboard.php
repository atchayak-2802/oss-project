<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Dashboard</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<h1>Smart Household Management System</h1>

<div class="menu">

    <a href="assets/assets.php?category=Electronics" class="menu-btn">Electronics</a>

    <a href="assets/assets.php?category=Documents" class="menu-btn">Documents</a>

    <a href="assets/assets.php?category=Vehicles" class="menu-btn">Vehicles</a>

    <a href="assets/assets.php?category=Kitchen Appliances" class="menu-btn">Kitchen Appliances</a>

    <a href="assets/assets.php?category=Security Devices" class="menu-btn">Security Devices</a>

    <a href="alerts/expiry.php" class="menu-btn">Expiry Alerts</a>

    <a href="alerts/overdue.php" class="menu-btn">Overdue</a>

    <a href="maintenance/service_history.php" class="menu-btn">Service History</a>

    <a href="reports/reports.php" class="menu-btn">Reports</a>

    <a href="logout.php" class="menu-btn logout">Logout</a>

</div>

</body>

</html>