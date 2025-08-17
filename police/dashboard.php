<?php
session_start();
if ($_SESSION['role'] != 'police') {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Police Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Fira+Mono:wght@400;700&display=swap" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
<header>
    <h1>Police Dashboard</h1>
</header>

<!-- Centered menu in a rectangular cubic box -->
<div class="menu-box">
    <nav>
        <a href="register_criminal.php">Register Criminal</a>
        <a href="view_criminal.php">View Criminals</a>
        <a href="assign_case.php">Assign Case</a>
        <a href="upload_fir.php">Upload FIR</a>
        <a href="monitor_status.php">Monitor Status</a>
        <a href="../logout.php">Logout</a>
    </nav>
</div>

<div class="container">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
    <p>Select an action from the menu above.</p>
</div>

<footer>
    &copy; <?php echo date("Y"); ?> Criminal Record Management System