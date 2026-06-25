<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$bookmark_query = mysqli_query($conn, "
    SELECT news.*, categories.category_name, bookmarks.id AS bookmark_id
    FROM bookmarks
    JOIN news ON bookmarks.news_id = news.id
    JOIN categories ON news.category_id = categories.id
    WHERE bookmarks.user_id = $user_id
    ORDER BY bookmarks.id DESC
");

include 'includes/header.php';
?>

<div class="container listing-page">
    <section class="page-banner">
        <div class="page-banner-content">
            <span class="page-badge">Saved Articles</span>
            <h1>Your Bookmarked News</h1>
            <p>Access the articles you saved for later and continue reading them anytime from your personal bookmarks collection.</p>
        </div>
    </section>

    <section class="listing-section">
        <div class="section-heading">
            <h2>Saved for Later</h2>
        </div>

        <?php if ($bookmark_query && mysqli_num_rows($bookmark_query) > 0) { ?>
            <div class="news-card-grid">
                <?php while ($row = mysqli_fetch_assoc($bookmark_query)) { ?>
                    <article class="modern-news-card bookmark-news-card">
                        <div class="card-image">
                            <img src="assets/images/<?php echo htmlspecialchars($row['image']); ?>" alt="">
                            <span class="card-category"><?php echo htmlspecialchars($row['category_name']); ?></span>
                        </div>

                        <div class="card-content">
                            <div class="card-date"><?php echo date("M d, Y", strtotime($row['created_at'])); ?></div>
                            <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                            <p><?php echo htmlspecialchars(substr($row['short_description'], 0, 120)); ?>...</p>

                            <div class="card-author">
                                <i class="fa-regular fa-user"></i>
                                <span><?php echo htmlspecialchars($row['author']); ?></span>
                            </div>

                            <div class="bookmark-card-actions">
                                <a href="news-details.php?id=<?php echo $row['id']; ?>" class="read-more-btn">Read Article</a>
                                <a href="remove-bookmark.php?id=<?php echo $row['id']; ?>" class="remove-bookmark-btn" onclick="return confirm('Remove this article from bookmarks?')">Remove</a>
                            </div>
                        </div>
                    </article>
                <?php } ?>
            </div>
        <?php } else { ?>
            <div class="empty-state-box large-empty-state">
                <h3>No saved articles yet</h3>
                <p>You haven’t bookmarked any news articles yet. Start exploring the latest stories and save your favorites here.</p>
                <a href="index.php" class="explore-news-btn">Explore News</a>
            </div>
        <?php } ?>
    </section>
</div>

<?php include 'includes/footer.php'; ?>