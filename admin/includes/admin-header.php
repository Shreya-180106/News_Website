<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

include '../includes/db.php';

/* current page for active sidebar */
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | NewsHub</title>
    <link rel="stylesheet" href="assets/admin-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="admin-body">

<div class="admin-layout">
    <!-- SIDEBAR -->
    <aside class="admin-sidebar">
        <div class="admin-brand">
            <h2>NewsHub</h2>
            <span>Admin Panel</span>
        </div>

        <nav class="admin-nav">
            <a href="dashboard.php" class="admin-nav-link <?php echo ($current_page == 'dashboard.php') ? 'active-admin-link' : ''; ?>">
                <i class="fa-solid fa-table-columns"></i>
                <span>Dashboard</span>
            </a>

            <a href="categories.php" class="admin-nav-link <?php echo ($current_page == 'categories.php') ? 'active-admin-link' : ''; ?>">
                <i class="fa-solid fa-layer-group"></i>
                <span>Categories</span>
            </a>

            <a href="add-news.php" class="admin-nav-link <?php echo ($current_page == 'add-news.php') ? 'active-admin-link' : ''; ?>">
                <i class="fa-solid fa-square-plus"></i>
                <span>Add News</span>
            </a>

            <a href="manage-news.php" class="admin-nav-link <?php echo ($current_page == 'manage-news.php' || $current_page == 'edit-news.php') ? 'active-admin-link' : ''; ?>">
                <i class="fa-solid fa-newspaper"></i>
                <span>Manage News</span>
            </a>

            <a href="logout.php" class="admin-nav-link logout-link">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Logout</span>
            </a>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="admin-main">
        <div class="admin-topbar">
            <div>
                <h1 class="admin-page-title"><?php echo isset($page_title) ? $page_title : 'Dashboard'; ?></h1>
                <p class="admin-page-subtitle"><?php echo isset($page_subtitle) ? $page_subtitle : 'Manage your news platform efficiently.'; ?></p>
            </div>

            <div class="admin-user-pill">
                <i class="fa-regular fa-user"></i>
                <span><?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
            </div>
        </div>