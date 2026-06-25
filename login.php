<?php
session_start();
include 'includes/db.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = "";

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = trim($_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' LIMIT 1");

    if ($query && mysqli_num_rows($query) > 0) {
        $user = mysqli_fetch_assoc($query);

        // Support both hashed passwords and plain old passwords if any old data exists
        if (password_verify($password, $user['password']) || $password === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            header("Location: index.php");
            exit();
        } else {
            $error = "Invalid email or password!";
        }
    } else {
        $error = "Invalid email or password!";
    }
}

include 'includes/header.php';
?>

<div class="auth-page">
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="auth-card-top">
                <span class="auth-badge">Welcome Back</span>
                <h1>Login to NewsHub</h1>
                <p>Access your saved articles, comments and personalized news experience.</p>
            </div>

            <?php if (!empty($error)) { ?>
                <div class="auth-alert error-alert"><?php echo $error; ?></div>
            <?php } ?>

            <form method="POST" class="auth-form">
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="Enter your email" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>

                <button type="submit" name="login" class="auth-submit-btn">Login</button>
            </form>

            <div class="auth-footer-text">
                Don’t have an account?
                <a href="register.php">Create one here</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>