<?php
require_once 'db.php';
session_start();

$username = '';
$password = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Avoid undefined array key warnings
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = "⚠️ Both fields are required!";
    } else {
        $stmt = $conn->prepare("SELECT id, password FROM user WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        $stmt->bind_result($id, $hashed);
        $stmt->fetch();

        if ($stmt->num_rows == 1 && password_verify($password, $hashed)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $username;
            header("Location: index.php"); // Instant redirect
            exit;
        } else {
            $error = "❌ Invalid username or password!";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login - My Blog</title>
<style>
body { font-family: Poppins, sans-serif; background: linear-gradient(135deg, #ff9800, #ff5722); margin:0; padding:0; }
header { background: rgba(0,0,0,0.7); color:#fff; text-align:center; padding:20px; font-size:26px; font-weight:bold; }
.container { max-width:450px; margin:60px auto; background:#fff; border-radius:16px; box-shadow:0 8px 25px rgba(0,0,0,0.3); padding:30px; text-align:center; }
h2 { color:#ff5722; margin-bottom:25px; }
input { width:90%; padding:12px; margin:10px 0; border-radius:8px; border:1px solid #ddd; font-size:16px; }
button { width:95%; background: linear-gradient(90deg, #ff9800, #ff5722); color:white; border:none; padding:12px; border-radius:8px; font-size:18px; font-weight:bold; cursor:pointer; margin-top:10px; }
button:hover { background: linear-gradient(90deg, #ffb74d, #ff7043); }
.error { color:#e53935; background:#ffebee; padding:10px; border-radius:6px; margin-bottom:15px; text-align:center; font-weight:bold; }
p { margin-top:15px; font-size:15px; }
a { color:#ff5722; text-decoration:none; font-weight:500; }
a:hover { text-decoration:underline; }
footer { text-align:center; color:white; margin-top:40px; }
</style>
</head>
<body>

<header>🔑 My Blog App</header>

<div class="container">
    <h2>Welcome Back 👋</h2>

    <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Enter Username" value="<?php echo htmlspecialchars($username); ?>" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit">Login</button>
    </form>

    <p>Don’t have an account? <a href="register.php">Register here</a></p>
</div>

<footer>© <?php echo date("Y"); ?> My Blog App. All rights reserved.</footer>

<script>
document.querySelector('input[name="username"]').focus();
document.querySelector('form').addEventListener('keypress', function(e){
    if(e.key==='Enter') this.submit();
});
</script>

</body>
</html>

