<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

/* ---------- PAGE INFO ---------- */
$page_title = "Add News";
$page_subtitle = "Publish a new article with category, image, author and featured settings.";

$message = "";

/* ---------- FETCH CATEGORIES ---------- */
$category_query = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name ASC");

/* ---------- HANDLE FORM SUBMIT ---------- */
if (isset($_POST['add_news'])) {
    $title = mysqli_real_escape_string($conn, trim($_POST['title']));
    $category_id = intval($_POST['category_id']);
    $short_description = mysqli_real_escape_string($conn, trim($_POST['short_description']));
    $full_content = mysqli_real_escape_string($conn, trim($_POST['full_content']));
    $author = mysqli_real_escape_string($conn, trim($_POST['author']));
    $featured = isset($_POST['featured']) ? 1 : 0;

    $image_name = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];

    if (
        empty($title) || empty($category_id) || empty($short_description) ||
        empty($full_content) || empty($author) || empty($image_name)
    ) {
        $message = "<div class='admin-alert admin-error'>Please fill in all fields and upload an image.</div>";
    } else {
        $new_image_name = time() . "_" . preg_replace("/[^a-zA-Z0-9\._-]/", "", $image_name);
        $target_path = "../assets/images/" . $new_image_name;

        if (move_uploaded_file($image_tmp, $target_path)) {
            $insert = mysqli_query($conn, "
                INSERT INTO news (category_id, title, short_description, full_content, image, author, featured, created_at)
                VALUES ('$category_id', '$title', '$short_description', '$full_content', '$new_image_name', '$author', '$featured', NOW())
            ");

            if ($insert) {
                $message = "<div class='admin-alert admin-success'>News article added successfully!</div>";
            } else {
                $message = "<div class='admin-alert admin-error'>Database error while adding news.</div>";
            }
        } else {
            $message = "<div class='admin-alert admin-error'>Failed to upload image.</div>";
        }
    }
}

include 'includes/admin-header.php';
?>

<section class="admin-form-page">
    <div class="admin-panel-card admin-form-card">
        <div class="panel-head">
            <h2>Create News Article</h2>
            <p>Fill in the details below to publish a new article on the website.</p>
        </div>

        <?php echo $message; ?>

        <form method="POST" enctype="multipart/form-data" class="admin-news-form">
            <div class="admin-form-grid">
                <div class="admin-form-group">
                    <label>News Title</label>
                    <input type="text" name="title" placeholder="Enter news title" required>
                </div>

                <div class="admin-form-group">
                    <label>Select Category</label>
                    <select name="category_id" required>
                        <option value="">Choose category</option>
                        <?php
                        mysqli_data_seek($category_query, 0);
                        while ($cat = mysqli_fetch_assoc($category_query)) {
                            echo "<option value='{$cat['id']}'>" . htmlspecialchars($cat['category_name']) . "</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="admin-form-group full-width">
                    <label>Short Description</label>
                    <textarea name="short_description" rows="4" placeholder="Enter short description" required></textarea>
                </div>

                <div class="admin-form-group full-width">
                    <label>Full Description</label>
                    <textarea name="full_content" rows="8" placeholder="Write full article content here..." required></textarea>
                </div>

                <div class="admin-form-group">
                    <label>Author Name</label>
                    <input type="text" name="author" placeholder="Enter author name" required>
                </div>

                <div class="admin-form-group">
                    <label>Upload News Image</label>
                    <input type="file" name="image" accept="image/*" required>
                </div>

                <div class="admin-form-group full-width">
                    <label class="admin-checkbox">
                        <input type="checkbox" name="featured">
                        <span>Mark this article as Featured News</span>
                    </label>
                </div>
            </div>

            <button type="submit" name="add_news" class="admin-primary-btn">
                <i class="fa-solid fa-paper-plane"></i> Publish News
            </button>
        </form>
    </div>
</section>

<?php include 'includes/admin-footer.php'; ?>