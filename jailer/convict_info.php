<?php
session_start();
include("../config/db.php");

if ($_SESSION['role'] != 'jailer') {
    header("Location: ../login.php");
    exit();
}

$prisoners = mysqli_query($conn, "SELECT * FROM criminals");

?>
<!DOCTYPE html>
<html>
<head>
    <title>Convict Info</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header><h1>Convict Information</h1></header>
<div class="container">
    <table border="1" width="100%">
        <tr><th>Name</th><th>Sentence</th><th>Behavior</th></tr>
        <?php while($row = mysqli_fetch_assoc($prisoners)): ?>
        <tr>
            <td><?= $row['name']; ?></td>
            <td><?= $row['sentence']; ?></td>
            <td><?= $row['behavior']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
