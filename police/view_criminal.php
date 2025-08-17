<?php
session_start();
include("../config/db.php");

if ($_SESSION['role'] != 'police') {
    header("Location: ../login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM criminals ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Criminals</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header><h1>View Criminals</h1></header>
<div class="container">
<table border="1" width="100%" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Crime</th>
        <th>Arrest Date</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?= $row['id']; ?></td>
        <td><?= $row['name']; ?></td>
        <td><?= $row['crime']; ?></td>
        <td><?= $row['arrest_date']; ?></td>
    </tr>
    <?php endwhile; ?>
</table>
</div>
</body>
</html>
