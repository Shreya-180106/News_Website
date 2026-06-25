<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

/* ---------- PAGE INFO ---------- */
$page_title = "Categories";
$page_subtitle = "Create, organize and manage news categories for your platform.";

/* ---------- ADD CATEGORY ---------- */
$message = "";

if (isset($_POST['add_category'])) {
    $category_name = mysqli_real_escape_string($conn, trim($_POST['category_name']));

    if (!empty($category_name)) {
        $check = mysqli_query($conn, "SELECT * FROM categories WHERE category_name='$category_name' LIMIT 1");

        if ($check && mysqli_num_rows($check) > 0) {
            $message = "<div class='admin-alert admin-error'>Category already exists.</div>";
        } else {
            $insert = mysqli_query($conn, "INSERT INTO categories (category_name) VALUES ('$category_name')");
            if ($insert) {
                $message = "<div class='admin-alert admin-success'>Category added successfully!</div>";
            } else {
                $message = "<div class='admin-alert admin-error'>Something went wrong while adding the category.</div>";
            }
        }
    } else {
        $message = "<div class='admin-alert admin-error'>Please enter a category name.</div>";
    }
}

/* ---------- DELETE CATEGORY ---------- */
if (isset($_GET['deleted'])) {
    echo "<div class='admin-alert admin-success'>Category deleted successfully!</div>";
}

if (isset($_GET['cannot_delete'])) {
    echo "<div class='admin-alert admin-error'>This category cannot be deleted because news articles are linked to it.</div>";
}

echo $message;

/* ---------- FETCH ALL CATEGORIES ---------- */
$categories = mysqli_query($conn, "
    SELECT categories.*, COUNT(news.id) AS total_news
    FROM categories
    LEFT JOIN news ON categories.id = news.category_id
    GROUP BY categories.id
    ORDER BY categories.id DESC
");

include 'includes/admin-header.php';
?>

<section class="admin-content-grid">
    <!-- ADD CATEGORY CARD -->
    <div class="admin-panel-card">
        <div class="panel-head">
            <h2>Add New Category</h2>
            <p>Create a category to organize articles by topic.</p>
        </div>

        <?php
        if (isset($_GET['deleted'])) {
           echo "<div class='admin-alert admin-success'>Category deleted successfully!</div>";
        }

        if (isset($_GET['cannot_delete'])) {
           echo "<div class='admin-alert admin-error'>This category cannot be deleted because news articles are linked to it.</div>";
}

echo $message;
        ?>

        <form method="POST" class="admin-form">
            <div class="admin-form-group">
                <label>Category Name</label>
                <input type="text" name="category_name" placeholder="Enter category name" required>
            </div>

            <button type="submit" name="add_category" class="admin-primary-btn">
                <i class="fa-solid fa-plus"></i> Add Category
            </button>
        </form>
    </div>

    <!-- CATEGORY LIST CARD -->
    <div class="admin-panel-card">
        <div class="panel-head">
            <h2>All Categories</h2>
            <p>View all available categories and manage them easily.</p>
        </div>

        <?php if ($categories && mysqli_num_rows($categories) > 0) { ?>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Category Name</th>
                            <th>Total News</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $sr = 1; while ($row = mysqli_fetch_assoc($categories)) { ?>
                            <tr>
                                <td><?php echo $sr++; ?></td>
                                <td><?php echo htmlspecialchars($row['category_name']); ?></td>
                                <td><?php echo $row['total_news']; ?></td>
                                <td>
                                    <a href="categories.php?delete=<?php echo $row['id']; ?>"
                                       class="admin-action-btn delete-btn"
                                       onclick="return confirm('Delete this category?')">
                                        Delete
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } else { ?>
            <div class="admin-empty-box">
                <p>No categories found yet.</p>
            </div>
        <?php } ?>
    </div>
</section>

<?php include 'includes/admin-footer.php'; ?>