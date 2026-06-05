<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$sql = "SELECT * FROM posts ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Posts</title>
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
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .container h2 {
            margin-bottom: 20px;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #4a90e2;
            color: white;
        }
        tr:hover { background: #f5f5f5; }
        .btn-edit {
            padding: 6px 12px;
            background: #f0ad4e;
            color: white;
            border-radius: 4px;
            text-decoration: none;
            margin-right: 5px;
        }
        .btn-delete {
            padding: 6px 12px;
            background: #d9534f;
            color: white;
            border-radius: 4px;
            text-decoration: none;
        }
        .btn-edit:hover { background: #ec971f; }
        .btn-delete:hover { background: #c9302c; }
        .btn-add {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 20px;
            background: #4a90e2;
            color: white;
            border-radius: 6px;
            text-decoration: none;
        }
        .btn-add:hover { background: #357abd; }
    </style>
</head>
<body>

    <div class="navbar">
        <h1>🖊️ Blog Admin Panel</h1>
        <div>
            <a href="dashboard.php">🏠 Dashboard</a>
            <a href="add_post.php">➕ Add Post</a>
            <a href="../logout.php">🚪 Logout</a>
        </div>
    </div>

    <div class="container">
        <h2>📋 Manage Posts</h2>
        <a href="add_post.php" class="btn-add">➕ Add New Post</a>
        <table>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['title']; ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                    <td>
                        <a href="edit_post.php?id=<?php echo $row['id']; ?>" class="btn-edit">✏️ Edit</a>
                        <a href="delete_post.php?id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure?')">🗑️ Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align:center">No posts found!</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>

</body>
</html>