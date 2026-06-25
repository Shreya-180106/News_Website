<?php
session_start();
include '../includes/db.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = trim($_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM admins WHERE username='$username' LIMIT 1");

    if ($query && mysqli_num_rows($query) > 0) {
        $admin = mysqli_fetch_assoc($query);

        // Support both hashed and old plain passwords if any old data exists
        if (password_verify($password, $admin['password']) || $password === $admin['password']) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];

            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid username or password!";
        }
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | NewsHub</title>
    <link rel="stylesheet" href="assets/admin-style.css">
</head>
<body class="admin-login-body">

<div class="admin-login-wrapper">
    <div class="admin-login-card">
        <div class="admin-login-top">
            <span class="admin-login-badge">Admin Panel</span>
            <h1>Welcome Back, Admin</h1>
            <p>Login to manage news articles, categories, dashboard insights and the entire NewsHub platform.</p>
        </div>

        <?php if (!empty($error)) { ?>
            <div class="admin-alert admin-error"><?php echo $error; ?></div>
        <?php } ?>

        <form method="POST" class="admin-login-form">
            <div class="admin-form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Enter admin username" required>
            </div>

            <div class="admin-form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter admin password" required>
            </div>

            <button type="submit" name="login" class="admin-login-btn">Login to Dashboard</button>
        </form>
    </div>
</div>

</body>
</html>