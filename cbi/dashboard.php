<?php
session_start();
if ($_SESSION['role'] != 'cbi') {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>CBI Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Fira+Mono:wght@400;700&display=swap" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
<header>
    <h1>CBI Dashboard</h1>
</header>

<!-- Centered menu in a rectangular cubic box -->
<div class="menu-box">
    <nav>
        <a href="access_database.php">Access Database</a>
        <a href="monitor_cases.php">Monitor Cases</a>
        <a href="analyze_patterns.php">Analyze Patterns</a>
        <a href="generate_reports.php">Generate Reports</a>
        <a href="../logout.php">Logout</a>
    </nav>
</div>

<div class="container">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
    <p>Select an action from the menu above.</p>
</div>

<footer>
    &copy; <?php echo date("Y"); ?> Criminal Record Management System
</footer>