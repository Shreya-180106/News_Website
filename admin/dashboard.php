<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

/* ---------- PAGE INFO ---------- */
$page_title = "Dashboard";
$page_subtitle = "Monitor website activity, manage content and track platform overview from one place.";

/* ---------- COUNTS ---------- */
$total_news_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM news");
$total_news = mysqli_fetch_assoc($total_news_result)['total'];

$total_categories_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM categories");
$total_categories = mysqli_fetch_assoc($total_categories_result)['total'];

$total_users_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
$total_users = mysqli_fetch_assoc($total_users_result)['total'];

$total_comments_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM comments");
$total_comments = mysqli_fetch_assoc($total_comments_result)['total'];

/* ---------- LATEST NEWS ---------- */
$latest_news = mysqli_query($conn, "
    SELECT news.id, news.title, news.author, news.created_at, categories.category_name
    FROM news
    JOIN categories ON news.category_id = categories.id
    ORDER BY news.created_at DESC
    LIMIT 5
");

include 'includes/admin-header.php';
?>

<section class="admin-dashboard-grid">
    <div class="admin-stat-card">
        <div class="stat-icon red"><i class="fa-solid fa-newspaper"></i></div>
        <div>
            <h3><?php echo $total_news; ?></h3>
            <p>Total News</p>
        </div>
    </div>

    <div class="admin-stat-card">
        <div class="stat-icon blue"><i class="fa-solid fa-layer-group"></i></div>
        <div>
            <h3><?php echo $total_categories; ?></h3>
            <p>Categories</p>
        </div>
    </div>

    <div class="admin-stat-card">
        <div class="stat-icon green"><i class="fa-solid fa-users"></i></div>
        <div>
            <h3><?php echo $total_users; ?></h3>
            <p>Registered Users</p>
        </div>
    </div>

    <div class="admin-stat-card">
        <div class="stat-icon purple"><i class="fa-solid fa-comments"></i></div>
        <div>
            <h3><?php echo $total_comments; ?></h3>
            <p>Comments</p>
        </div>
    </div>
</section>

<section class="admin-dashboard-panels">
    <div class="admin-panel-card">
        <div class="panel-head">
            <h2>Quick Actions</h2>
            <p>Manage the most important admin tasks quickly.</p>
        </div>

        <div class="quick-actions">
            <a href="add-news.php" class="quick-action-btn">
                <i class="fa-solid fa-plus"></i> Add News
            </a>
            <a href="categories.php" class="quick-action-btn secondary">
                <i class="fa-solid fa-layer-group"></i> Manage Categories
            </a>
            <a href="manage-news.php" class="quick-action-btn dark">
                <i class="fa-solid fa-pen-to-square"></i> Manage News
            </a>
        </div>
    </div>

    <div class="admin-panel-card">
        <div class="panel-head">
            <h2>Latest Published News</h2>
            <p>Recently added articles on the platform.</p>
        </div>

        <?php if ($latest_news && mysqli_num_rows($latest_news) > 0) { ?>
            <div class="latest-news-table">
                <?php while ($row = mysqli_fetch_assoc($latest_news)) { ?>
                    <div class="latest-news-row">
                        <div>
                            <h4><?php echo htmlspecialchars($row['title']); ?></h4>
                            <p>
                                <?php echo htmlspecialchars($row['category_name']); ?> •
                                <?php echo htmlspecialchars($row['author']); ?>
                            </p>
                        </div>
                        <span><?php echo date("d M Y", strtotime($row['created_at'])); ?></span>
                    </div>
                <?php } ?>
            </div>
        <?php } else { ?>
            <div class="admin-empty-box">
                <p>No news articles found yet.</p>
            </div>
        <?php } ?>
    </div>
</section>

<?php include 'includes/admin-footer.php'; ?>