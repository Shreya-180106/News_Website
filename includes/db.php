<?php
$conn = mysqli_connect("localhost", "root", "", "news_website");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>