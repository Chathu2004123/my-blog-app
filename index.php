<?php
require_once 'db.php';
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Home - My Blog</title>
<link rel="stylesheet" href="assets/style.css">
<style>
body {
    font-family: "Poppins", sans-serif;
    margin:0;
    padding:0;
    background: linear-gradient(135deg, #ff9800, #ff5722);
}

.navbar {
    display:flex;
    justify-content: space-between;
    align-items:center;
    padding:15px 30px;
    background: rgba(0,0,0,0.7);
    color:white;
    flex-wrap:wrap;
}

.navbar h1 {
    font-size:28px;
}

.navbar div span {
    margin-right:15px;
    font-weight:bold;
}

.navbar a {
    margin-left:10px;
    padding:8px 15px;
    background: #ff9800;
    color:white;
    border-radius:8px;
    text-decoration:none;
    transition: 0.3s;
}

.navbar a:hover {
    background: #ffb74d;
    transform: scale(1.05);
}

.container {
    max-width:900px;
    margin:40px auto;
    padding:0 20px;
}

h2 {
    color:white;
    margin-bottom:25px;
    text-align:center;
}

.blog-card {
    background:white;
    border-radius:16px;
    padding:25px;
    margin-bottom:25px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
    transition: all 0.3s;
}

.blog-card:hover {
    transform: translateY(-5px);
    box-shadow:0 15px 35px rgba(0,0,0,0.25);
}

.blog-card h3 {
    color:#ff5722;
    margin-bottom:10px;
}

.blog-card .meta {
    font-size:14px;
    color:#555;
    margin-bottom:15px;
}

.blog-card p {
    font-size:16px;
    line-height:1.6;
    color:#333;
}

.btn {
    display:inline-block;
    margin-top:15px;
    padding:10px 20px;
    background: linear-gradient(90deg, #ff9800, #ff5722);
    color:white;
    border-radius:10px;
    text-decoration:none;
    font-weight:bold;
    transition: 0.3s;
}

.btn:hover {
    background: linear-gradient(90deg, #ffb74d, #ff7043);
    transform: scale(1.05);
}

@media(max-width:600px){
    .navbar { flex-direction: column; text-align:center; }
    .navbar div { margin-top:10px; }
}
</style>
</head>
<body>

<div class="navbar">
    <h1>📝 My Blog</h1>
    <div>
        <span>Hi, <?php echo htmlspecialchars($_SESSION['username']); ?> 👋</span>
        <a href="create_blog.php">New Blog</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <h2>📚 Latest Blogs</h2>

    <?php
    $query = "SELECT blogPost.*, user.username FROM blogPost JOIN user ON blogPost.user_id=user.id ORDER BY created_at DESC";
    $result = $conn->query($query);

    while($row=$result->fetch_assoc()):
    ?>
    <div class="blog-card">
        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
        <p class="meta">By <?php echo htmlspecialchars($row['username']); ?> | <?php echo date("F j, Y H:i", strtotime($row['created_at'])); ?></p>
        <p><?php echo nl2br(htmlspecialchars(substr($row['content'],0,150)))."..."; ?></p>
        <a class="btn" href="view_blog.php?id=<?php echo $row['id']; ?>">Read More</a>
    </div>
    <?php endwhile; ?>
</div>

</body>
</html>






