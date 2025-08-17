<?php
session_start();
include("../config/db.php");

if ($_SESSION['role'] != 'police') {
    header("Location: ../login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM cases");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Monitor Case Status</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header><h1>Monitor Case Status</h1></header>
<div class="container">
<table border="1" width="100%">
    <tr>
        <th>Case Title</th>
        <th>Assigned Officer</th>
        <th>Status</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?= $row['case_title']; ?></td>
        <td><?= $row['assigned_officer']; ?></td>
        <td><?= $row['status']; ?></td>
    </tr>
    <?php endwhile; ?>
</table>
</div>
</body>
</html>
