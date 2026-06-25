<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['news_id'])) {
    $user_id = intval($_SESSION['user_id']);
    $news_id = intval($_GET['news_id']);

    // Check if already bookmarked
    $check = mysqli_query($conn, "SELECT * FROM bookmarks WHERE user_id='$user_id' AND news_id='$news_id'");

    if (mysqli_num_rows($check) == 0) {
        mysqli_query($conn, "INSERT INTO bookmarks (user_id, news_id) VALUES ('$user_id', '$news_id')");
    }

    // Redirect back to same news article
    header("Location: news-details.php?id=$news_id");
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>