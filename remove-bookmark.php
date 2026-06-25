<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $news_id = intval($_GET['id']);
    $user_id = $_SESSION['user_id'];

    mysqli_query($conn, "
        DELETE FROM bookmarks
        WHERE user_id = $user_id AND news_id = $news_id
    ");
}

header("Location: bookmarks.php");
exit();