<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db.php';

$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NewsHub</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <div class="logo">
            <a href="index.php">News<span>Hub</span></a>
        </div>

        <nav class="main-nav">
            <a href="index.php" class="active">Home</a>

            <div class="nav-dropdown">
                <button class="dropdown-btn">Categories <i class="fa-solid fa-chevron-down"></i></button>
                <div class="dropdown-menu">
                    <?php mysqli_data_seek($categories, 0); ?>
                    <?php while($cat = mysqli_fetch_assoc($categories)) { ?>
                        <a href="category.php?id=<?php echo $cat['id']; ?>">
                            <?php echo htmlspecialchars($cat['category_name']); ?>
                        </a>
                    <?php } ?>
                </div>
            </div>

            <a href="#latest-news">Trending</a>
            <a href="#footer">About Us</a>
            <a href="#footer">Contact</a>
        </nav>

        <div class="header-right">
            <form action="search.php" method="GET" class="header-search">
                <input type="text" name="query" placeholder="Search news..." required>
                <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>

            <?php if(isset($_SESSION['user_id'])) { ?>
                <a href="bookmarks.php" class="icon-btn" title="Saved Articles">
                    <i class="fa-regular fa-bookmark"></i>
                </a>

                <div class="user-menu">
                    <span class="user-avatar">
                        <?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?>
                    </span>
                    <span class="user-name">Hello, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                    <a href="logout.php" class="logout-link">Logout</a>
                </div>
            <?php } else { ?>
                <div class="auth-links">
                    <a href="login.php">Login</a>
                    <a href="register.php" class="register-btn">Register</a>
                </div>
            <?php } ?>
        </div>
    </div>
</header>

<main class="site-main">