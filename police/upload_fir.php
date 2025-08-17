<?php
session_start();
include("../config/db.php");

if ($_SESSION['role'] != 'police') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['fir_file'])) {
    $case_id = $_POST['case_id'];
    $file_name = $_FILES['fir_file']['name'];
    $file_tmp = $_FILES['fir_file']['tmp_name'];
    $upload_dir = "../uploads/";

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $target_file = $upload_dir . basename($file_name);
    if (move_uploaded_file($file_tmp, $target_file)) {
        $sql = "INSERT INTO firs (case_id, file_path) VALUES ('$case_id', '$target_file')";
        mysqli_query($conn, $sql);
        $msg = "FIR uploaded successfully!";
    } else {
        $msg = "Failed to upload FIR.";
    }
}

$cases = mysqli_query($conn, "SELECT * FROM cases");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Upload FIR</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header><h1>Upload FIR</h1></header>
<div class="container">
    <?php if (!empty($msg)) echo "<p style='color:green'>$msg</p>"; ?>
    <form method="POST" enctype="multipart/form-data">
        <label>Select Case:</label>
        <select name="case_id">
            <?php while($row = mysqli_fetch_assoc($cases)): ?>
                <option value="<?= $row['id']; ?>"><?= $row['case_title']; ?></option>
            <?php endwhile; ?>
        </select>
        <label>FIR File:</label>
        <input type="file" name="fir_file" required>
        <input type="submit" value="Upload">
    </form>
    

    <h2>Uploaded FIRs</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Case Title</th>
            <th>FIR File</th>
            <th>Uploaded At</th>
        </tr>
        <?php
        $firs = mysqli_query($conn, "SELECT firs.*, cases.case_title FROM firs JOIN cases ON firs.case_id = cases.id ORDER BY firs.uploaded_at DESC");
        while($fir = mysqli_fetch_assoc($firs)):
        ?>
        <tr>
            <td><?= htmlspecialchars($fir['case_title']); ?></td>
            <td>
                <a href="<?= htmlspecialchars($fir['file_path']); ?>" download>
                    <?= basename($fir['file_path']); ?>
                </a>
            </td>
            <td><?= htmlspecialchars($fir['uploaded_at']); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
