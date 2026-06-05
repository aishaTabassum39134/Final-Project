<?php
include 'db.php';

$sql = "SELECT posts.*, users.username
        FROM posts
        LEFT JOIN users
        ON posts.user_id = users.id
        ORDER BY posts.id DESC";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Blog Home</title>
</head>
<body>

<h1>Simple Blog Website</h1>

<a href="index.php">Home</a> |
<a href="about.php">About</a> |
<a href="contact.php">Contact</a> |
<a href="login.php">Login</a>

<hr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<h2><?php echo $row['title']; ?></h2>

<p>
By <?php echo $row['username']; ?>
</p>

<p>
<?php echo $row['content']; ?>
</p>

<hr>

<?php } ?>

</body>
</html>