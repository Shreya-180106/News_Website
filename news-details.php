<?php
session_start();
include 'includes/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$news_id = intval($_GET['id']);

/* ---------- FETCH NEWS DETAILS ---------- */
$news_query = mysqli_query($conn, "
    SELECT news.*, categories.category_name
    FROM news
    JOIN categories ON news.category_id = categories.id
    WHERE news.id = $news_id
    LIMIT 1
");

if (mysqli_num_rows($news_query) == 0) {
    header("Location: index.php");
    exit();
}

$news = mysqli_fetch_assoc($news_query);

/* ---------- HANDLE COMMENT SUBMISSION ---------- */
if (isset($_POST['add_comment'])) {
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        $comment = mysqli_real_escape_string($conn, trim($_POST['comment']));

        if (!empty($comment)) {
            mysqli_query($conn, "
                INSERT INTO comments (news_id, user_id, comment, created_at)
                VALUES ($news_id, $user_id, '$comment', NOW())
            ");
            header("Location: news-details.php?id=$news_id");
            exit();
        }
    } else {
        header("Location: login.php");
        exit();
    }
}

/* ---------- HANDLE BOOKMARK ---------- */
if (isset($_POST['save_article'])) {
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];

        $check_bookmark = mysqli_query($conn, "
            SELECT * FROM bookmarks
            WHERE user_id = $user_id AND news_id = $news_id
        ");

        if (mysqli_num_rows($check_bookmark) == 0) {
            mysqli_query($conn, "
                INSERT INTO bookmarks (user_id, news_id)
                VALUES ($user_id, $news_id)
            ");
        }

        header("Location: news-details.php?id=$news_id&saved=1");
        exit();
    } else {
        header("Location: login.php");
        exit();
    }
}

/* ---------- FETCH COMMENTS ---------- */
$comments_query = mysqli_query($conn, "
    SELECT comments.*, users.name
    FROM comments
    JOIN users ON comments.user_id = users.id
    WHERE comments.news_id = $news_id
    ORDER BY comments.created_at DESC
");

/* ---------- RELATED NEWS ---------- */
$category_id = $news['category_id'];

$related_news = mysqli_query($conn, "
    SELECT id, title, image, created_at
    FROM news
    WHERE category_id = $category_id AND id != $news_id
    ORDER BY created_at DESC
    LIMIT 5
");

/* ---------- CHECK BOOKMARK STATUS ---------- */
$is_bookmarked = false;
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $bookmark_check = mysqli_query($conn, "
        SELECT * FROM bookmarks
        WHERE user_id = $user_id AND news_id = $news_id
    ");
    $is_bookmarked = mysqli_num_rows($bookmark_check) > 0;
}

include 'includes/header.php';
?>

<div class="container article-page">
    <div class="article-layout">

        <!-- MAIN ARTICLE -->
        <section class="article-main">
            <div class="article-hero-image">
                <img src="assets/images/<?php echo htmlspecialchars($news['image']); ?>" alt="">
            </div>

            <div class="article-content-box">
                <span class="article-category-badge">
                    <?php echo htmlspecialchars($news['category_name']); ?>
                </span>

                <h1 class="article-title">
                    <?php echo htmlspecialchars($news['title']); ?>
                </h1>

                <div class="article-meta-row">
                    <div class="article-author-info">
                        <span class="meta-pill"><i class="fa-regular fa-user"></i> <?php echo htmlspecialchars($news['author']); ?></span>
                        <span class="meta-pill"><i class="fa-regular fa-calendar"></i> <?php echo date("d M Y", strtotime($news['created_at'])); ?></span>
                    </div>

                    <?php if (isset($_SESSION['user_id'])) { ?>
                        <form method="POST" class="bookmark-form">
                            <button type="submit" name="save_article" class="bookmark-btn <?php echo $is_bookmarked ? 'saved' : ''; ?>">
                                <i class="fa-<?php echo $is_bookmarked ? 'solid' : 'regular'; ?> fa-bookmark"></i>
                                <?php echo $is_bookmarked ? 'Saved' : 'Save Article'; ?>
                            </button>
                        </form>
                    <?php } ?>
                </div>

                <?php if (isset($_GET['saved'])) { ?>
                    <div class="success-message">Article saved successfully!</div>
                <?php } ?>

                <div class="article-body">
                    <p><?php echo nl2br(htmlspecialchars($news['description'])); ?></p>
                </div>
            </div>

            <!-- COMMENTS -->
            <div class="comments-section">
                <div class="section-heading">
                    <h2>Comments</h2>
                </div>

                <?php if (isset($_SESSION['user_id'])) { ?>
                    <form method="POST" class="comment-form">
                        <textarea name="comment" rows="5" placeholder="Write your comment..." required></textarea>
                        <button type="submit" name="add_comment">Post Comment</button>
                    </form>
                <?php } else { ?>
                    <p class="login-note">
                        <a href="login.php">Login</a> to post a comment.
                    </p>
                <?php } ?>

                <div class="comments-list">
                    <?php if (mysqli_num_rows($comments_query) > 0) { ?>
                        <?php while ($comment = mysqli_fetch_assoc($comments_query)) { ?>
                            <div class="comment-card">
                                <div class="comment-avatar">
                                    <?php echo strtoupper(substr($comment['name'], 0, 1)); ?>
                                </div>
                                <div class="comment-content">
                                    <div class="comment-header">
                                        <h4><?php echo htmlspecialchars($comment['name']); ?></h4>
                                        <span><?php echo date("d M Y, h:i A", strtotime($comment['created_at'])); ?></span>
                                    </div>
                                    <p><?php echo nl2br(htmlspecialchars($comment['comment'])); ?></p>
                                </div>
                            </div>
                        <?php } ?>
                    <?php } else { ?>
                        <div class="empty-state-box">
                            <p>No comments yet. Be the first to comment on this article.</p>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </section>

        <!-- SIDEBAR -->
        <aside class="article-sidebar">
            <div class="sidebar-card related-card">
                <h3>Related News</h3>

                <?php if (mysqli_num_rows($related_news) > 0) { ?>
                    <div class="related-news-list">
                        <?php while ($related = mysqli_fetch_assoc($related_news)) { ?>
                            <div class="related-news-item">
                                <img src="assets/images/<?php echo htmlspecialchars($related['image']); ?>" alt="">
                                <div>
                                    <a href="news-details.php?id=<?php echo $related['id']; ?>">
                                        <?php echo htmlspecialchars($related['title']); ?>
                                    </a>
                                    <small><?php echo date("d M Y", strtotime($related['created_at'])); ?></small>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                <?php } else { ?>
                    <p>No related news found.</p>
                <?php } ?>
            </div>
        </aside>
    </div>
</div>

<?php include 'includes/footer.php'; ?>