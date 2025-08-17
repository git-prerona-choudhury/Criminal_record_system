<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Criminal Record Management</title>
    <link rel="stylesheet" href="css/style.css">
    <!-- Hacker font -->
    <link href="https://fonts.googleapis.com/css2?family=Fira+Mono:wght@400;700&display=swap" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
<header>
    <h1>CRIMINAL RECORD MANAGEMENT</h1>
</header>

<!-- Centered menu in a rectangular cubic box -->
<div class="menu-box">
    <nav>
        <a href="index.php" class="active">Home</a>
        <a href="login.php">Login</a>
    </nav>
</div>

<!-- Centered content in a rectangle -->
<div class="container">
    <h2>Objective</h2>
    <p>
        The Criminal Record Management System is designed to streamline criminal data handling for Police, CBI, and Jail Authorities.
        It enables secure storage, retrieval, and management of criminal records, FIRs, case assignments, and prisoner details,
        ensuring efficient law enforcement and justice processes.
    </p>
</div>

<footer>
    &copy; <?php echo date("Y"); ?> Criminal Record Management System