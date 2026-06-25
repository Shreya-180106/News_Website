<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$categories = mysqli_query($conn, "
    SELECT categories.*, COUNT(news.id) AS total_news
    FROM categories
    LEFT JOIN news ON categories.id = news.category_id
    GROUP BY categories.id
    ORDER BY categories.id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories | NewsHub Admin</title>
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
        table {
            width:100%; 
            background:white; 
            border-collapse:collapse;
            box-shadow:0 2px 8px rgba(0,0,0,0.1);
        }
        table th, table td {
            padding:14px; 
            border:1px solid #ddd; 
            text-align:left;
        }
        table th { 
            background:#111; 
            color:white; 
        }
        .action-btn {
            text-decoration:none;
            padding:8px 12px;
            border-radius:5px;
            color:white;
            margin-right:5px;
            display:inline-block;
        }
        .edit { background:#3498db; }
        .delete { background:#e74c3c; }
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
    <h2>Manage Categories</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Category Name</th>
            <th>Total News</th>
            <th>Action</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($categories)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['category_name']); ?></td>
            <td><?php echo $row['total_news']; ?></td>
            <td>
                <a class="action-btn edit" href="edit-category.php?id=<?php echo $row['id']; ?>">Edit</a>
                <a class="action-btn delete" href="delete-category.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this category?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>