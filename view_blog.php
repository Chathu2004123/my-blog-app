<?php
session_start();
require_once 'db.php';

// Get blog ID from URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// ✅ Check database connection
if (!$conn) {
    die("<div style='text-align:center;margin-top:50px;color:red;'>
            <h2>Database connection failed.</h2>
         </div>");
}

// ✅ Use correct table names: blogPost + user
$query = "SELECT blogPost.*, user.username 
          FROM blogPost 
          JOIN user ON blogPost.user_id = user.id 
          WHERE blogPost.id = ?";

// ✅ Prepare and check for SQL errors
$stmt = $conn->prepare($query);

if (!$stmt) {
    die("<div style='text-align:center;margin-top:50px;color:red;'>
            <h3>SQL Error:</h3>
            <p>" . htmlspecialchars($conn->error) . "</p>
         </div>");
}

$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$blog = $result->fetch_assoc();

// ✅ If blog not found
if (!$blog) {
    die("<div style='text-align:center;margin-top:60px;'>
            <h2>Blog not found 😢</h2>
            <a href='index.php' style='color:#ff9800;text-decoration:none;font-size:18px;'>⬅ Back to Home</a>
         </div>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($blog['title']); ?></title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: "Segoe UI", sans-serif;
            background: linear-gradient(135deg, #a8edea, #fed6e3);
            min-height: 100vh;
        }
        header {
            background: #ff9800;
            color: #fff;
            text-align: center;
            padding: 20px;
            font-size: 24px;
            letter-spacing: 1px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        .container {
            max-width: 850px;
            background: #fff;
            margin: 40px auto;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.25);
        }
        h2 {
            color: #ff9800;
            margin-bottom: 10px;
        }
        .author {
            color: #666;
            font-size: 14px;
            margin-bottom: 20px;
        }
        p {
            line-height: 1.6;
            color: #333;
            font-size: 16px;
        }
        .buttons a {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 15px;
            border-radius: 8px;
            text-decoration: none;
            color: white;
            font-weight: bold;
        }
        .edit-btn {
            background: #ff9800;
        }
        .delete-btn {
            background: #e53935;
        }
        footer {
            text-align: center;
            padding: 15px;
            color: #333;
            margin-top: 40px;
        }
    </style>
</head>
<body>

<?php
// ✅ Header
if (file_exists('includes/header.php')) {
    include 'includes/header.php';
} else {
    echo '<header>📰 My Blog App</header>';
}
?>

<div class="container">
    <h2><?php echo htmlspecialchars($blog['title']); ?></h2>
    <p class="author">
        ✍️ By <strong><?php echo htmlspecialchars($blog['username']); ?></strong> | 
        🕒 <?php echo date("F j, Y, g:i A", strtotime($blog['created_at'])); ?>
    </p>
    <p><?php echo nl2br(htmlspecialchars($blog['content'])); ?></p>

    <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $blog['user_id']): ?>
        <div class="buttons">
            <a href="edit_blog.php?id=<?php echo $blog['id']; ?>" class="edit-btn">✏️ Edit</a>
            <a href="delete_blog.php?id=<?php echo $blog['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this blog?')">🗑️ Delete</a>
        </div>
    <?php endif; ?>
</div>

<footer>
    &copy; <?php echo date("Y"); ?> My Blog App | Made with ❤️ by You
</footer>

</body>
</html>




