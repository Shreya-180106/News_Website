<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

/* ---------- PAGE INFO ---------- */
$page_title = "Manage News";
$page_subtitle = "View, edit and remove published articles from your platform.";

/* ---------- DELETE NEWS ---------- */
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);

    // delete image first
    $img_query = mysqli_query($conn, "SELECT image FROM news WHERE id = $delete_id LIMIT 1");
    if ($img_query && mysqli_num_rows($img_query) > 0) {
        $img_data = mysqli_fetch_assoc($img_query);
        $img_path = "../assets/images/" . $img_data['image'];

        if (!empty($img_data['image']) && file_exists($img_path)) {
            unlink($img_path);
        }
    }

    mysqli_query($conn, "DELETE FROM news WHERE id = $delete_id");
    header("Location: manage-news.php?deleted=1");
    exit();
}

/* ---------- FETCH ALL NEWS ---------- */
$news_query = mysqli_query($conn, "
    SELECT news.*, categories.category_name
    FROM news
    JOIN categories ON news.category_id = categories.id
    ORDER BY news.created_at DESC
");

include 'includes/admin-header.php';
?>

<section class="admin-panel-card">
    <div class="panel-head">
        <h2>All News Articles</h2>
        <p>Manage published news, edit existing content or remove articles from the platform.</p>
    </div>

    <?php
    if (isset($_GET['deleted'])) {
        echo "<div class='admin-alert admin-success'>News article deleted successfully!</div>";
    }
    ?>

    <?php if ($news_query && mysqli_num_rows($news_query) > 0) { ?>
        <div class="admin-table-wrap">
            <table class="admin-table news-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Article</th>
                        <th>Category</th>
                        <th>Author</th>
                        <th>Date</th>
                        <th>Featured</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $sr = 1; while ($row = mysqli_fetch_assoc($news_query)) { ?>
                        <tr>
                            <td><?php echo $sr++; ?></td>

                            <td>
                                <div class="news-title-cell">
                                    <img src="../assets/images/<?php echo htmlspecialchars($row['image']); ?>" alt="">
                                    <div>
                                        <h4><?php echo htmlspecialchars($row['title']); ?></h4>
                                        <p><?php echo htmlspecialchars(substr($row['short_description'], 0, 80)); ?>...</p>
                                    </div>
                                </div>
                            </td>

                            <td><?php echo htmlspecialchars($row['category_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['author']); ?></td>
                            <td><?php echo date("d M Y", strtotime($row['created_at'])); ?></td>

                            <td>
                                <?php if ($row['featured'] == 1) { ?>
                                    <span class="featured-badge">Yes</span>
                                <?php } else { ?>
                                    <span class="not-featured-badge">No</span>
                                <?php } ?>
                            </td>

                            <td>
                                <div class="table-action-group">
                                    <a href="edit-news.php?id=<?php echo $row['id']; ?>" class="admin-action-btn edit-btn">Edit</a>
                                    <a href="manage-news.php?delete=<?php echo $row['id']; ?>"
                                       class="admin-action-btn delete-btn"
                                       onclick="return confirm('Delete this news article?')">
                                        Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } else { ?>
        <div class="admin-empty-box">
            <p>No news articles found yet.</p>
        </div>
    <?php } ?>
</section>

<?php include 'includes/admin-footer.php'; ?>