<?php
session_start();
require_once 'db.php';

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Handle form submission safely
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $content = isset($_POST['content']) ? trim($_POST['content']) : '';
    $user_id = $_SESSION['user_id'];

    if (empty($title) || empty($content)) {
        $error = "⚠️ All fields are required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO blogPost (user_id, title, content) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $user_id, $title, $content);
        if ($stmt->execute()) {
            header("Location: index.php");
            exit;
        } else {
            $error = "❌ Failed to post blog.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>New Blog - My Blog</title>
<link rel="stylesheet" href="assets/style.css">
<style>
body {
    font-family: "Poppins", sans-serif;
    background: linear-gradient(135deg, #ff9800, #ff5722);
    margin:0; padding:0;
}

header {
    background: rgba(0,0,0,0.7);
    color:white;
    text-align:center;
    padding:20px;
    font-size:26px;
    font-weight:bold;
}

.container {
    max-width:700px;
    margin:50px auto;
    background:white;
    border-radius:16px;
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
    padding:40px;
}

h2 {
    color:#ff5722;
    margin-bottom:25px;
    text-align:center;
}

input, textarea {
    width:100%;
    padding:15px;
    margin-bottom:20px;
    border-radius:10px;
    border:1px solid #ddd;
    font-size:16px;
    outline:none;
    transition: all 0.3s;
}

input:focus, textarea:focus {
    border-color:#ff9800;
    box-shadow:0 0 10px rgba(255,152,0,0.3);
}

button {
    width:100%;
    padding:15px;
    background: linear-gradient(90deg, #ff9800, #ff5722);
    color:white;
    border:none;
    border-radius:10px;
    font-size:18px;
    font-weight:bold;
    cursor:pointer;
    transition: all 0.3s;
}

button:hover {
    background: linear-gradient(90deg, #ffb74d, #ff7043);
    transform: scale(1.02);
}

.error {
    color:#e53935;
    background:#ffebee;
    padding:12px;
    border-radius:8px;
    margin-bottom:20px;
    text-align:center;
    font-weight:bold;
}

footer {
    text-align:center;
    color:white;
    margin-top:40px;
    padding:15px;
}
</style>
</head>
<body>

<header>📝 My Blog App</header>

<div class="container">
    <h2>✍️ Create a New Blog</h2>

    <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

    <form method="POST">
        <input type="text" name="title" placeholder="Blog Title" value="<?php echo htmlspecialchars($title ?? ''); ?>" required>
        <textarea name="content" rows="10" placeholder="Write your blog here..." required><?php echo htmlspecialchars($content ?? ''); ?></textarea>
        <button type="submit">Publish 📰</button>
    </form>
</div>

<footer>© <?php echo date("Y"); ?> My Blog App</footer>

</body>
</html>







