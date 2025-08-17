<?php
session_start();
include("../config/db.php");

if ($_SESSION['role'] != 'police') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $crime = $_POST['crime'];
    $arrest_date = $_POST['arrest_date'];

    $sql = "INSERT INTO criminals (name, crime, arrest_date) VALUES ('$name', '$crime', '$arrest_date')";
    if (mysqli_query($conn, $sql)) {
        $msg = "Criminal registered successfully!";
    } else {
        $msg = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register Criminal</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header><h1>Register Criminal</h1></header>
<div class="container">
    <?php if (!empty($msg)) echo "<p style='color:green'>$msg</p>"; ?>
    <form method="POST">
        <label>Name:</label>
        <input type="text" name="name" required>
        <label>Crime Details:</label>
        <textarea name="crime" required></textarea>
        <label>Arrest Date:</label>
        <input type="date" name="arrest_date" required>
        <input type="submit" value="Register">
    </form>
</div>
</body>
</html>
