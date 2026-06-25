<?php
include 'includes/db.php';
include 'includes/header.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$category_id = intval($_GET['id']);

/* ---------- FETCH CATEGORY ---------- */
$category_query = mysqli_query($conn, "SELECT * FROM categories WHERE id = $category_id LIMIT 1");

if (!$category_query || mysqli_num_rows($category_query) == 0) {
    header("Location: index.php");
    exit();
}

$category = mysqli_fetch_assoc($category_query);

/* ---------- FETCH NEWS OF THIS CATEGORY ---------- */
$news_query = mysqli_query($conn, "
    SELECT news.*, categories.category_name
    FROM news
    JOIN categories ON news.category_id = categories.id
    WHERE news.category_id = $category_id
    ORDER BY news.created_at DESC
");
?>

<div class="container listing-page">
    <section class="page-banner">
        <div class="page-banner-content">
            <span class="page-badge">Category</span>
            <h1><?php echo htmlspecialchars($category['category_name']); ?> News</h1>
            <p>Explore the latest updates, reports and headlines from the <?php echo htmlspecialchars($category['category_name']); ?> category.</p>
        </div>
    </section>

    <section class="listing-section">
        <div class="section-heading">
            <h2>Latest in <?php echo htmlspecialchars($category['category_name']); ?></h2>
        </div>

        <?php if (mysqli_num_rows($news_query) > 0) { ?>
            <div class="news-card-grid">
                <?php while ($row = mysqli_fetch_assoc($news_query)) { ?>
                    <article class="modern-news-card">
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

                            <a href="news-details.php?id=<?php echo $row['id']; ?>" class="read-more-btn">Read More</a>
                        </div>
                    </article>
                <?php } ?>
            </div>
        <?php } else { ?>
            <div class="empty-state-box large-empty-state">
                <h3>No news found in this category</h3>
                <p>There are no articles available in this category right now. Please check another category or come back later.</p>
            </div>
        <?php } ?>
    </section>
</div>

<?php include 'includes/footer.php'; ?>