<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $result = mysqli_query($conn, "SELECT image FROM news WHERE id='$id'");
    $news = mysqli_fetch_assoc($result);

    if ($news) {
        if (!empty($news['image']) && file_exists("../assets/images/" . $news['image'])) {
            unlink("../assets/images/" . $news['image']);
        }

        mysqli_query($conn, "DELETE FROM news WHERE id='$id'");
    }
}

header("Location: manage-news.php");
exit();
?>