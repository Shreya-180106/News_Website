<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: manage-news.php");
    exit();
}

$news_id = intval($_GET['id']);
$message = "";

/* ---------- PAGE INFO ---------- */
$page_title = "Edit News";
$page_subtitle = "Update article content, image, category and featured settings.";

/* ---------- FETCH CATEGORIES ---------- */
$category_query = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name ASC");

/* ---------- FETCH CURRENT NEWS ---------- */
$news_query = mysqli_query($conn, "SELECT * FROM news WHERE id = $news_id LIMIT 1");

if (!$news_query || mysqli_num_rows($news_query) == 0) {
    header("Location: manage-news.php");
    exit();
}

$news = mysqli_fetch_assoc($news_query);

/* ---------- UPDATE NEWS ---------- */
if (isset($_POST['update_news'])) {
    $title = mysqli_real_escape_string($conn, trim($_POST['title']));
    $category_id = intval($_POST['category_id']);
    $short_description = mysqli_real_escape_string($conn, trim($_POST['short_description']));
    $full_content = mysqli_real_escape_string($conn, trim($_POST['full_content']));
    $author = mysqli_real_escape_string($conn, trim($_POST['author']));
    $featured = isset($_POST['featured']) ? 1 : 0;

    $new_image_name = $news['image'];

    if (
        empty($title) || empty($category_id) || empty($short_description) ||
        empty($full_content) || empty($author)
    ) {
        $message = "<div class='admin-alert admin-error'>Please fill in all required fields.</div>";
    } else {
        /* ---------- HANDLE OPTIONAL NEW IMAGE ---------- */
        if (isset($_FILES['image']) && !empty($_FILES['image']['name'])) {
            $image_name = $_FILES['image']['name'];
            $image_tmp = $_FILES['image']['tmp_name'];

            $clean_image_name = time() . "_" . preg_replace("/[^a-zA-Z0-9\._-]/", "", $image_name);
            $target_path = "../assets/images/" . $clean_image_name;

            if (move_uploaded_file($image_tmp, $target_path)) {
                // delete old image if exists
                $old_image_path = "../assets/images/" . $news['image'];
                if (!empty($news['image']) && file_exists($old_image_path)) {
                    unlink($old_image_path);
                }

                $new_image_name = $clean_image_name;
            } else {
                $message = "<div class='admin-alert admin-error'>Failed to upload new image.</div>";
            }
        }

        if (empty($message)) {
            $update = mysqli_query($conn, "
                UPDATE news
                SET category_id = '$category_id',
                    title = '$title',
                    short_description = '$short_description',
                    full_content = '$full_content',
                    image = '$new_image_name',
                    author = '$author',
                    featured = '$featured'
                WHERE id = $news_id
            ");

            if ($update) {
                $message = "<div class='admin-alert admin-success'>News article updated successfully!</div>";

                // Refresh data after update
                $news_query = mysqli_query($conn, "SELECT * FROM news WHERE id = $news_id LIMIT 1");
                $news = mysqli_fetch_assoc($news_query);
            } else {
                $message = "<div class='admin-alert admin-error'>Database error while updating news.</div>";
            }
        }
    }
}

include 'includes/admin-header.php';
?>

<section class="admin-form-page">
    <div class="admin-panel-card admin-form-card">
        <div class="panel-head">
            <h2>Edit News Article</h2>
            <p>Update the selected article details and save the latest changes.</p>
        </div>

        <?php echo $message; ?>

        <form method="POST" enctype="multipart/form-data" class="admin-news-form">
            <div class="admin-form-grid">
                <div class="admin-form-group">
                    <label>News Title</label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($news['title']); ?>" required>
                </div>

                <div class="admin-form-group">
                    <label>Select Category</label>
                    <select name="category_id" required>
                        <option value="">Choose category</option>
                        <?php
                        mysqli_data_seek($category_query, 0);
                        while ($cat = mysqli_fetch_assoc($category_query)) {
                            $selected = ($cat['id'] == $news['category_id']) ? "selected" : "";
                            echo "<option value='{$cat['id']}' $selected>" . htmlspecialchars($cat['category_name']) . "</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="admin-form-group full-width">
                    <label>Short Description</label>
                    <textarea name="short_description" rows="4" required><?php echo htmlspecialchars($news['short_description']); ?></textarea>
                </div>

                <div class="admin-form-group full-width">
                    <label>Full Content</label>
                    <textarea name="full_content" rows="8" required><?php echo htmlspecialchars($news['full_content'] ?? ''); ?></textarea>
                </div>

                <div class="admin-form-group">
                    <label>Author Name</label>
                    <input type="text" name="author" value="<?php echo htmlspecialchars($news['author']); ?>" required>
                </div>

                <div class="admin-form-group">
                    <label>Replace News Image (optional)</label>
                    <input type="file" name="image" accept="image/*">
                </div>

                <div class="admin-form-group full-width">
                    <label>Current Image</label>
                    <div class="current-news-image">
                        <img src="../assets/images/<?php echo htmlspecialchars($news['image']); ?>" alt="Current News Image">
                    </div>
                </div>

                <div class="admin-form-group full-width">
                    <label class="admin-checkbox">
                        <input type="checkbox" name="featured" <?php echo ($news['featured'] == 1) ? 'checked' : ''; ?>>
                        <span>Mark this article as Featured News</span>
                    </label>
                </div>
            </div>

            <div class="edit-page-actions">
                <button type="submit" name="update_news" class="admin-primary-btn">
                    <i class="fa-solid fa-floppy-disk"></i> Update News
                </button>

                <a href="manage-news.php" class="admin-secondary-btn">
                    <i class="fa-solid fa-arrow-left"></i> Back to Manage News
                </a>
            </div>
        </form>
    </div>
</section>

<?php include 'includes/admin-footer.php'; ?>