<?php
session_start();
include("../config/db.php");

if ($_SESSION['role'] != 'cbi') {
    header("Location: ../login.php");
    exit();
}

// Example: Group crimes by type
$patterns = mysqli_query($conn, "SELECT crime, COUNT(*) as total FROM criminals GROUP BY crime");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Analyze Patterns</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header><h1>Analyze Crime Patterns</h1></header>
<div class="container">
    <table border="1" width="100%">
        <tr><th>Crime</th><th>Number of Incidents</th></tr>
        <?php while($row = mysqli_fetch_assoc($patterns)): ?>
        <tr>
            <td><?= $row['crime']; ?></td>
            <td><?= $row['total']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
