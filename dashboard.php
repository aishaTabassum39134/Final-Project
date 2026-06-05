<?php
session_start();
include '../db.php';

// Only admin can access this page
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Count total posts
$posts_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM posts");
$posts_count = mysqli_fetch_assoc($posts_result)['total'];

// Count total users
$users_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM users");
$users_count = mysqli_fetch_assoc($users_result)['total'];

// Count total comments
$comments_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM comments");
$comments_count = mysqli_fetch_assoc($comments_result)['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body {
            display: block;
            padding: 20px;
            background: #f0f2f5;
        }
        .navbar {
            background: #4a90e2;
            padding: 15px 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar h1 {
            color: white;
            font-size: 22px;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-size: 15px;
        }
        .navbar a:hover {
            text-decoration: underline;
        }
        .stats {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            flex: 1;
            text-align: center;
        }
        .stat-card h2 {
            font-size: 40px;
            color: #4a90e2;
        }
        .stat-card p {
            color: #666;
            margin-top: 5px;
        }
        .actions {
            display: flex;
            gap: 20px;
        }
        .action-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            flex: 1;
            text-align: center;
        }
        .action-card a {
            display: block;
            margin-top: 15px;
            padding: 10px;
            background: #4a90e2;
            color: white;
            border-radius: 6px;
            text-decoration: none;
        }
        .action-card a:hover {
            background: #357abd;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <h1>🖊️ Blog Admin Panel</h1>
        <div>
            <a href="add_post.php">➕ Add Post</a>
            <a href="manage_posts.php">📋 Manage Posts</a>
            <a href="../index.php">🏠 View Site</a>
            <a href="../logout.php">🚪 Logout</a>
        </div>
    </div>

    <div class="stats">
        <div class="stat-card">
            <h2><?php echo $posts_count; ?></h2>
            <p>Total Posts</p>
        </div>
        <div class="stat-card">
            <h2><?php echo $users_count; ?></h2>
            <p>Total Users</p>
        </div>
        <div class="stat-card">
            <h2><?php echo $comments_count; ?></h2>
            <p>Total Comments</p>
        </div>
    </div>

    <div class="actions">
        <div class="action-card">
            <h3>📝 Posts</h3>
            <p>Create and manage blog posts</p>
            <a href="add_post.php">Add New Post</a>
            <a href="manage_posts.php">Manage Posts</a>
        </div>
        <div class="action-card">
            <h3>💬 Comments</h3>
            <p>Manage user comments</p>
            <a href="manage_comments.php">Manage Comments</a>
        </div>
    </div>

</body>
</html>