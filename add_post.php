<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $user_id = $_SESSION['user_id'];

    $sql = "INSERT INTO posts (title, content, user_id) VALUES ('$title', '$content', '$user_id')";

    if (mysqli_query($conn, $sql)) {
        $success = "✅ Post added successfully!";
    } else {
        $error = "❌ Something went wrong. Try again!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Post</title>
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
        .navbar h1 { color: white; font-size: 22px; }
        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }
        .post-form {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            max-width: 800px;
            margin: 0 auto;
        }
        .post-form h2 {
            margin-bottom: 25px;
            color: #333;
        }
        .post-form input, .post-form textarea {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 15px;
            outline: none;
        }
        .post-form textarea {
            height: 300px;
            resize: vertical;
        }
        .post-form button {
            padding: 12px 30px;
            background: #4a90e2;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }
        .post-form button:hover { background: #357abd; }
        .success { color: green; margin-bottom: 15px; }
        .error { color: red; margin-bottom: 15px; }
    </style>
</head>
<body>

    <div class="navbar">
        <h1>🖊️ Blog Admin Panel</h1>
        <div>
            <a href="dashboard.php">🏠 Dashboard</a>
            <a href="manage_posts.php">📋 Manage Posts</a>
            <a href="../logout.php">🚪 Logout</a>
        </div>
    </div>

    <div class="post-form">
        <h2>➕ Add New Post</h2>
        <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST" action="add_post.php">
            <input type="text" name="title" placeholder="Post Title" required/>
            <textarea name="content" placeholder="Write your post content here..." required></textarea>
            <button type="submit">Publish Post</button>
        </form>
    </div>

</body>
</html>