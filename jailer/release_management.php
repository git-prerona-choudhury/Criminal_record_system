<?php
session_start();
include("../config/db.php");

if ($_SESSION['role'] != 'jailer') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    mysqli_query($conn, "DELETE FROM criminals WHERE id='$id'");
    $msg = "Prisoner released!";
}

$prisoners = mysqli_query($conn, "SELECT * FROM criminals");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Release Management</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header><h1>Release Management</h1></header>
<div class="container">
    <?php if (!empty($msg)) echo "<p style='color:green'>$msg</p>"; ?>
    <form method="POST">
        <label>Select Prisoner to Release:</label>
        <select name="id">
            <?php while($row = mysqli_fetch_assoc($prisoners)): ?>
                <option value="<?= $row['id']; ?>"><?= $row['name']; ?></option>
            <?php endwhile; ?>
        </select>
        <input type="submit" value="Release">
    </form>
</div>
</body>
</html>
