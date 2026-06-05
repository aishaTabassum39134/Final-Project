<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'];
$sql = "DELETE FROM posts WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    header("Location: manage_posts.php");
} else {
    echo "❌ Error deleting post!";
}
?>