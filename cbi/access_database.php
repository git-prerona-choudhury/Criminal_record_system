<?php
session_start();
include("../config/db.php");

if ($_SESSION['role'] != 'cbi') {
    header("Location: ../login.php");
    exit();
}

$criminals = mysqli_query($conn, "SELECT * FROM criminals");
$cases = mysqli_query($conn, "SELECT * FROM cases");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Access Database</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header><h1>Access Database</h1></header>
<div class="container">
    <h2>Criminal Records</h2>
    <table border="1" width="100%">
        <tr><th>ID</th><th>Name</th><th>Crime</th><th>Arrest Date</th></tr>
        <?php while($row = mysqli_fetch_assoc($criminals)): ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['name']; ?></td>
            <td><?= $row['crime']; ?></td>
            <td><?= $row['arrest_date']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h2>Case Records</h2>
    <table border="1" width="100%">
        <tr><th>ID</th><th>Case Title</th><th>Officer</th><th>Status</th></tr>
        <?php while($row = mysqli_fetch_assoc($cases)): ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['case_title']; ?></td>
            <td><?= $row['assigned_officer']; ?></td>
            <td><?= $row['status']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
