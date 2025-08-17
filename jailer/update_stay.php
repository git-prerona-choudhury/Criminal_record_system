<?php
session_start();
include("../config/db.php");

if ($_SESSION['role'] != 'jailer') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $sentence = $_POST['sentence'];
    mysqli_query($conn, "UPDATE criminals SET sentence='$sentence' WHERE id='$id'");
    $msg = "Sentence updated!";
}

$prisoners = mysqli_query($conn, "SELECT * FROM criminals");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Stay</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header><h1>Update Prisoner Stay</h1></header>
<div class="container">
    <?php if (!empty($msg)) echo "<p style='color:green'>$msg</p>"; ?>
    <form method="POST">
        <label>Select Prisoner:</label>
        <select name="id">
            <?php while($row = mysqli_fetch_assoc($prisoners)): ?>
                <option value="<?= $row['id']; ?>"><?= $row['name']; ?></option>
            <?php endwhile; ?>
        </select>
        <label>New Sentence:</label>
        <textarea name="sentence"></textarea>
        <input type="submit" value="Update">
    </form>
</div>
</body>
</html>
