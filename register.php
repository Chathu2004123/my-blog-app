<?php
require_once 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Server-side validation
    if (empty($username) || empty($email) || empty($password)) {
        $error = "⚠️ All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "⚠️ Please enter a valid email address!";
    } else {
        $stmt = $conn->prepare("SELECT id FROM user WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "❌ Email already registered!";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO user (username, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $hashed);
            if ($stmt->execute()) {
                $_SESSION['user_id'] = $conn->insert_id;
                $_SESSION['username'] = $username;
                $_SESSION['success'] = "🎉 Registration successful! Welcome, $username.";
                header("Location: index.php");
                exit;
            } else {
                $error = "⚠️ Registration failed! Please try again.";
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register - My Blog</title>
<link rel="stylesheet" href="assets/style.css">
<style>
body {
    font-family: "Poppins", sans-serif;
    background: linear-gradient(135deg, #ff9800, #ff5722);
    margin: 0; padding: 0;
}

header {
    background: rgba(0,0,0,0.7);
    color: #fff;
    text-align: center;
    padding: 20px;
    font-size: 26px;
    font-weight: bold;
}

.container {
    max-width: 450px;
    margin: 60px auto;
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    padding: 30px;
    text-align: center;
}

h2 {
    color: #ff5722;
    margin-bottom: 25px;
}

input {
    width: 90%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 8px;
    border: 1px solid #ddd;
    font-size: 16px;
}

button {
    width: 95%;
    background: linear-gradient(90deg, #ff9800, #ff5722);
    color: white;
    border: none;
    padding: 12px;
    border-radius: 8px;
    font-size: 18px;
    font-weight: bold;
    cursor: pointer;
    margin-top: 10px;
}

button:hover {
    background: linear-gradient(90deg, #ffb74d, #ff7043);
}

.error {
    color: #e53935;
    background: #ffebee;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 15px;
    text-align: center;
    font-weight: bold;
}

.success {
    color: #2e7d32;
    background: #e8f5e9;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 15px;
    text-align: center;
    font-weight: bold;
}

p {
    margin-top: 15px;
    font-size: 15px;
}

a {
    color: #ff5722;
    text-decoration: none;
    font-weight: 500;
}

a:hover {
    text-decoration: underline;
}

footer {
    text-align: center;
    color: white;
    margin-top: 40px;
}
</style>
</head>
<body>

<header>🌈 My Blog App</header>

<div class="container">
    <h2>📝 Register</h2>

    <?php 
    if (isset($error)) echo "<div class='error'>$error</div>";
    if (isset($_SESSION['success'])) { 
        echo "<div class='success'>{$_SESSION['success']}</div>"; 
        unset($_SESSION['success']);
    } 
    ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Enter Username" required>
        <input type="text" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login here</a></p>
</div>

<footer>© <?php echo date("Y"); ?> My Blog App. All rights reserved.</footer>

</body>
</html>









