<?php
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("../config/db.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'cbi') {
    header("Location: ../login.php");
    exit();
}

$cases = mysqli_query($conn, "SELECT * FROM cases");
if (!$cases) {
    die("Database query failed: " . mysqli_error($conn));
}

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=case_report.xls");

echo "Case Title\tAssigned Officer\tStatus\n";
while($row = mysqli_fetch_assoc($cases)) {
    echo "{$row['case_title']}\t{$row['assigned_officer']}\t{$row['status']}\n";
}
exit();
?>