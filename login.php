<?php
session_start();
include("config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['role'])) {
    $role = $_POST['role'];
    $show_login_form = true;
} elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['username'], $_POST['password'], $_POST['login_role'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $login_role = $_POST['login_role'];

    $query = "SELECT * FROM users WHERE username='$username' AND password='$password' AND role='$login_role'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == 'police') {
            header("Location: police/dashboard.php");
        } elseif ($user['role'] == 'cbi') {
            header("Location: cbi/dashboard.php");
        } elseif ($user['role'] == 'jailer') {
            header("Location: jailer/dashboard.php");
        }
        exit();
    } else {
        $error = "Invalid login details!";
        $show_login_form = true;
        $role = $_POST['login_role'];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Criminal Record Management</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Fira+Mono:wght@400;700&display=swap" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        .role-btns {
            display: flex;
            justify-content: center;
            gap: 24px;
            margin-bottom: 30px;
        }
        .role-btns form {
            display: inline;
        }
        .role-btns button {
            min-width: 100px;
        }
    </style>
</head>
<body>
<header>
    <h1>Login</h1>
</header>
<div class="container">
    <?php if (!empty($error)) echo "<p style='color:red'>$error</p>"; ?>

    <?php if (empty($show_login_form)) : ?>
        <div class="role-btns">
            <form method="post">
                <input type="hidden" name="role" value="police">
                <button type="submit">Police</button>
            </form>
            <form method="post">
                <input type="hidden" name="role" value="cbi">
                <button type="submit">CBI</button>
            </form>
            <form method="post">
                <input type="hidden" name="role" value="jailer">
                <button type="submit">Jailer</button>
            </form>
        </div>
        <p class="note">Demo users: username police1/cbi1/jailer1 with password 1234</p>
    <?php else : ?>
        <form method="post">
            <input type="hidden" name="login_role" value="<?php echo htmlspecialchars($role); ?>">
            <label>Username</label>
            <input type="text" name="username" required>
            <label>Password</label>
            <input type="password" name="password" required>
            <input type="submit" value="Login">
        </form>
    <?php endif; ?>
</div>