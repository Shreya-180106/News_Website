<?php
include 'includes/db.php';
include 'includes/header.php';

$query_text = "";
$search_results = false;

if (isset($_GET['query'])) {
    $query_text = trim($_GET['query']);
    $safe_query = mysqli_real_escape_string($conn, $query_text);

    if (!empty($safe_query)) {
        $search_results = mysqli_query($conn, "
            SELECT news.*, categories.category_name
            FROM news
            JOIN categories ON news.category_id = categories.id
            WHERE news.title LIKE '%$safe_query%'
               OR news.short_description LIKE '%$safe_query%'
               OR news.author LIKE '%$safe_query%'
               OR categories.category_name LIKE '%$safe_query%'
            ORDER BY news.created_at DESC
        ");
    }
}
?>

<div class="container listing-page">
    <section class="page-banner">
        <div class="page-banner-content">
            <span class="page-badge">Search Results</span>
            <h1>
                <?php if (!empty($query_text)) { ?>
                    Results for “<?php echo htmlspecialchars($query_text); ?>”
                <?php } else { ?>
                    Search News
                <?php } ?>
            </h1>
            <p>Discover relevant stories, trending headlines and updates from across the platform.</p>
        </div>
    </section>

    <section class="listing-section">
        <div class="section-heading">
            <h2>
                <?php if (!empty($query_text)) { ?>
                    Matching Articles
                <?php } else { ?>
                    Search News
                <?php } ?>
            </h2>
        </div>

        <?php if (!empty($query_text) && $search_results && mysqli_num_rows($search_results) > 0) { ?>
            <div class="news-card-grid">
                <?php while ($row = mysqli_fetch_assoc($search_results)) { ?>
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
                <h3>No results found</h3>
                <p>
                    <?php if (!empty($query_text)) { ?>
                        We couldn’t find any articles matching <strong><?php echo htmlspecialchars($query_text); ?></strong>. Try another keyword.
                    <?php } else { ?>
                        Enter a keyword in the search bar to find articles.
                    <?php } ?>
                </p>
            </div>
        <?php } ?>
    </section>
</div>

<?php include 'includes/footer.php'; ?>