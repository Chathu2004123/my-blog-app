<?php
session_start();
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

// Get blog ID
$id = $_GET['id'] ?? 0;

// Verify ownership
$stmt = $conn->prepare("SELECT * FROM blogPost WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$blog = $result->fetch_assoc();

if (!$blog) {
  die("<h2 style='color:red;text-align:center;'>❌ Blog not found or you do not have permission.</h2>");
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title']);
  $content = trim($_POST['content']);

  if (!empty($title) && !empty($content)) {
    $stmt = $conn->prepare("UPDATE blogPost SET title=?, content=? WHERE id=? AND user_id=?");
    $stmt->bind_param("ssii", $title, $content, $id, $_SESSION['user_id']);
    if ($stmt->execute()) {
      header("Location: index.php");
      exit;
    } else {
      $error = "⚠️ Update failed. Please try again.";
    }
  } else {
    $error = "⚠️ Title and content cannot be empty.";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>🖊️ Edit Blog</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #f9a825, #f44336);
      color: #fff;
      margin: 0;
      padding: 0;
      height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-start;
    }

    header {
      background: linear-gradient(90deg, #ff9800, #ff5722);
      width: 100%;
      padding: 20px;
      text-align: center;
      font-size: 26px;
      font-weight: bold;
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
      letter-spacing: 1px;
    }

    .container {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(8px);
      border-radius: 15px;
      padding: 30px 40px;
      width: 90%;
      max-width: 600px;
      margin-top: 40px;
      box-shadow: 0 0 20px rgba(0,0,0,0.3);
    }

    h2 {
      text-align: center;
      color: #fff;
      font-size: 28px;
      margin-bottom: 25px;
    }

    input[type="text"],
    textarea {
      width: 100%;
      padding: 12px;
      margin-bottom: 20px;
      border: none;
      border-radius: 10px;
      font-size: 16px;
      outline: none;
      color: #333;
    }

    textarea {
      resize: vertical;
      min-height: 150px;
    }

    button {
      background: #ff9800;
      border: none;
      padding: 12px 25px;
      border-radius: 10px;
      font-size: 18px;
      color: #fff;
      cursor: pointer;
      width: 100%;
      transition: 0.3s ease;
      font-weight: bold;
    }

    button:hover {
      background: #ff5722;
      transform: scale(1.05);
    }

    .error {
      color: #ffeb3b;
      text-align: center;
      margin-bottom: 15px;
      font-weight: bold;
    }

    .back-link {
      display: block;
      text-align: center;
      margin-top: 15px;
      color: #fff;
      text-decoration: none;
      font-size: 16px;
    }

    .back-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<?php
// Colorful header (safe include)
if (file_exists('includes/header.php')) {
  include 'includes/header.php';
} else {
  echo '<header>📰 My Blog App</header>';
}
?>

<div class="container">
  <h2>🖊️ Edit Blog</h2>

  <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

  <form method="POST">
    <input type="text" name="title" value="<?php echo htmlspecialchars($blog['title']); ?>" placeholder="Enter blog title" required>
    <textarea name="content" placeholder="Write your blog content here..." required><?php echo htmlspecialchars($blog['content']); ?></textarea>
    <button type="submit">💾 Update Blog</button>
  </form>

  <a class="back-link" href="index.php">⬅️ Back to Home</a>
</div>

</body>
</html>


