<?php
include 'includes/db.php';
include 'includes/header.php';

/* ---------- HERO FEATURED ---------- */
$hero_news = mysqli_query($conn, "
    SELECT news.*, categories.category_name
    FROM news
    JOIN categories ON news.category_id = categories.id
    ORDER BY news.created_at DESC
    LIMIT 1
");

$top_stories = mysqli_query($conn, "
    SELECT news.*, categories.category_name
    FROM news
    JOIN categories ON news.category_id = categories.id
    ORDER BY news.created_at DESC
    LIMIT 4
");

/* ---------- CATEGORY CHIPS ---------- */
$category_cards = mysqli_query($conn, "
    SELECT categories.id, categories.category_name, COUNT(news.id) AS total_news
    FROM categories
    LEFT JOIN news ON categories.id = news.category_id
    GROUP BY categories.id
    ORDER BY categories.category_name ASC
");

/* ---------- LATEST NEWS PAGINATION ---------- */
$limit = 6;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
if ($page < 1) $page = 1;

$offset = ($page - 1) * $limit;

$total_news_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM news");
$total_news_row = mysqli_fetch_assoc($total_news_result);
$total_news = $total_news_row['total'];
$total_pages = ceil($total_news / $limit);

$latest_news = mysqli_query($conn, "
    SELECT news.*, categories.category_name
    FROM news
    JOIN categories ON news.category_id = categories.id
    ORDER BY news.created_at DESC
    LIMIT $limit OFFSET $offset
");

/* ---------- TRENDING ---------- */
$trending_news = mysqli_query($conn, "
    SELECT id, title, created_at
    FROM news
    ORDER BY created_at DESC
    LIMIT 5
");

/* ---------- FEATURED SIDEBAR ---------- */
$featured_sidebar = mysqli_query($conn, "
    SELECT news.*, categories.category_name
    FROM news
    JOIN categories ON news.category_id = categories.id
    WHERE news.featured = 1
    ORDER BY news.created_at DESC
    LIMIT 1
");
?>

<div class="container homepage">

    <!-- HERO + TOP STORIES -->
    <section class="hero-section">
        <div class="hero-left">
            <?php if(mysqli_num_rows($hero_news) > 0) { $hero = mysqli_fetch_assoc($hero_news); ?>
                <div class="hero-card">
                    <img src="assets/images/<?php echo htmlspecialchars($hero['image']); ?>" alt="">
                    <div class="hero-overlay">
                        <span class="breaking-badge">Breaking News</span>
                        <span class="hero-category"><?php echo htmlspecialchars($hero['category_name']); ?></span>
                        <h1><?php echo htmlspecialchars($hero['title']); ?></h1>
                        <p><?php echo htmlspecialchars(substr($hero['short_description'], 0, 180)); ?>...</p>
                        <div class="hero-meta">
                            <span><?php echo date("M d, Y", strtotime($hero['created_at'])); ?></span>
                            <span>By <?php echo htmlspecialchars($hero['author']); ?></span>
                        </div>
                        <a href="news-details.php?id=<?php echo $hero['id']; ?>" class="hero-read-btn">Read Full Story</a>
                    </div>
                </div>
            <?php } ?>
        </div>

        <aside class="top-stories-box">
            <h2>Top Stories</h2>
            <?php if(mysqli_num_rows($top_stories) > 0) { ?>
                <?php while($story = mysqli_fetch_assoc($top_stories)) { ?>
                    <div class="top-story-item">
                        <img src="assets/images/<?php echo htmlspecialchars($story['image']); ?>" alt="">
                        <div>
                            <h4>
                                <a href="news-details.php?id=<?php echo $story['id']; ?>">
                                    <?php echo htmlspecialchars($story['title']); ?>
                                </a>
                            </h4>
                            <span><?php echo date("M d, Y", strtotime($story['created_at'])); ?></span>
                        </div>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <p>No top stories available.</p>
            <?php } ?>
        </aside>
    </section>

    <!-- CATEGORY CHIPS -->
    <section class="section-block">
        <div class="section-heading">
            <h2>Browse Categories</h2>
        </div>

        <div class="category-chip-grid">
            <?php while($cat = mysqli_fetch_assoc($category_cards)) { ?>
                <a href="category.php?id=<?php echo $cat['id']; ?>" class="category-chip">
                    <span><?php echo htmlspecialchars($cat['category_name']); ?></span>
                </a>
            <?php } ?>
        </div>
    </section>

    <!-- LATEST NEWS + SIDEBAR -->
    <section class="content-grid" id="latest-news">
        <div class="latest-news-area">
            <div class="section-heading">
                <h2>Latest News</h2>
            </div>

            <div class="news-card-grid">
                <?php if(mysqli_num_rows($latest_news) > 0) { ?>
                    <?php while($row = mysqli_fetch_assoc($latest_news)) { ?>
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
                <?php } else { ?>
                    <p>No news available yet.</p>
                <?php } ?>
            </div>

            <?php if($total_pages > 1) { ?>
                <div class="pagination">
                    <?php if($page > 1) { ?>
                        <a href="index.php?page=<?php echo $page - 1; ?>">Previous</a>
                    <?php } ?>

                    <?php for($i = 1; $i <= $total_pages; $i++) { ?>
                        <a href="index.php?page=<?php echo $i; ?>" class="<?php if($i == $page) echo 'active'; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php } ?>

                    <?php if($page < $total_pages) { ?>
                        <a href="index.php?page=<?php echo $page + 1; ?>">Next</a>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>

        <aside class="sidebar-area">
            <div class="sidebar-card trending-card">
                <h3><i class="fa-solid fa-fire"></i> Trending Now</h3>
                <div class="trending-list">
                    <?php $count = 1; ?>
                    <?php while($trend = mysqli_fetch_assoc($trending_news)) { ?>
                        <div class="trending-item">
                            <span class="trend-number"><?php echo $count++; ?></span>
                            <div>
                                <a href="news-details.php?id=<?php echo $trend['id']; ?>">
                                    <?php echo htmlspecialchars($trend['title']); ?>
                                </a>
                                <small><?php echo date("M d, Y", strtotime($trend['created_at'])); ?></small>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>

            <div class="sidebar-card featured-card">
                <h3>Featured News</h3>
                <?php if(mysqli_num_rows($featured_sidebar) > 0) { $featured = mysqli_fetch_assoc($featured_sidebar); ?>
                    <img src="assets/images/<?php echo htmlspecialchars($featured['image']); ?>" alt="">
                    <div class="featured-content">
                        <span class="card-category"><?php echo htmlspecialchars($featured['category_name']); ?></span>
                        <h4><?php echo htmlspecialchars($featured['title']); ?></h4>
                        <p><?php echo htmlspecialchars(substr($featured['short_description'], 0, 110)); ?>...</p>
                        <a href="news-details.php?id=<?php echo $featured['id']; ?>" class="read-more-btn">Read More</a>
                    </div>
                <?php } else { ?>
                    <p>No featured news available.</p>
                <?php } ?>
            </div>
        </aside>
    </section>
</div>

<?php include 'includes/footer.php'; ?>