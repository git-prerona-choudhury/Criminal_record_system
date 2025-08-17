<?php
session_start();
include("../config/db.php");

if ($_SESSION['role'] != 'cbi') {
    header("Location: ../login.php");
    exit();
}

$cases = mysqli_query($conn, "SELECT * FROM cases");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Monitor Cases</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header><h1>Monitor Cases</h1></header>
<div class="container">
    <table border="1" width="100%">
        <tr><th>Case Title</th><th>Assigned Officer</th><th>Status</th></tr>
        <?php while($row = mysqli_fetch_assoc($cases)): ?>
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
