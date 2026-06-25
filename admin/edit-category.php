<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: manage-category.php");
    exit();
}

$id = intval($_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM categories WHERE id='$id'");
$category = mysqli_fetch_assoc($result);

if (!$category) {
    header("Location: manage-category.php");
    exit();
}

if (isset($_POST['update_category'])) {
    $category_name = mysqli_real_escape_string($conn, trim($_POST['category_name']));

    if (!empty($category_name)) {
        mysqli_query($conn, "UPDATE categories SET category_name='$category_name' WHERE id='$id'");
        header("Location: manage-category.php");
        exit();
    } else {
        $error = "Category name cannot be empty!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Category | NewsHub Admin</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background:#f4f4f4; 
            margin:0; 
        }
        .sidebar {
            width:240px; 
            background:#111; 
            color:white; 
            height:100vh; 
            position:fixed; 
            padding-top:20px;
        }
        .sidebar h2 { 
            text-align:center; 
            margin-bottom:30px; 
        }
        .sidebar a { 
            display:block; 
            color:white; 
            padding:15px 20px; 
            text-decoration:none; 
        }
        .sidebar a:hover { 
            background:#333; 
        }
        .main { 
            margin-left:240px; 
            padding:30px; 
        }
        .box {
            background:white; 
            padding:25px; 
            border-radius:10px; 
            width:500px;
            box-shadow:0 2px 8px rgba(0,0,0,0.1);
        }
        input, button {
            width:100%; 
            padding:12px; 
            margin-top:10px;
        }
        button {
            background:#111; 
            color:white; 
            border:none; 
            cursor:pointer;
        }
        .error { 
            color:red; 
            margin-top:10px; 
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>NewsHub Admin</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="add-category.php">Add Category</a>
    <a href="manage-category.php">Manage Categories</a>
    <a href="add-news.php">Add News</a>
    <a href="manage-news.php">Manage News</a>
    <a href="users.php">Users</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <div class="box">
        <h2>Edit Category</h2>
        <form method="POST">
            <input type="text" name="category_name" value="<?php echo htmlspecialchars($category['category_name']); ?>" required>
            <button type="submit" name="update_category">Update Category</button>
        </form>

        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
    </div>
</div>

</body>
</html>