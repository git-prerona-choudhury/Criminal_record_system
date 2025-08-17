<?php
session_start();
include("../config/db.php");

if ($_SESSION['role'] != 'police') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $case_title = $_POST['case_title'];
    $assigned_to = $_POST['assigned_officer'];
    $status = "Pending";

    $sql = "INSERT INTO cases (case_title, assigned_officer, status) VALUES ('$case_title', '$assigned_to', '$status')";
    if (mysqli_query($conn, $sql)) {
        $msg = "Case assigned successfully!";
    } else {
        $msg = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Assign Case</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header><h1>Assign Case</h1></header>
<div class="container">
    <?php if (!empty($msg)) echo "<p style='color:green'>$msg</p>"; ?>
    <form method="POST">
        <label>Case Title:</label>
        <input type="text" name="case_title" required>
        <label>Assigned Officer:</label>
        <input type="text" name="assigned_officer" required>
        <input type="submit" value="Assign Case">
    </form>
</div>
</body>
</html>
