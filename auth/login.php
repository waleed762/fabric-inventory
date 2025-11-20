<?php
require_once __DIR__ . '/../config/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']);

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password' ";
    $res = $conn->query($sql);

    if ($res && $res->num_rows) {
        $user = $res->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        header("Location: /fabric-inventory/dashboard/index.php");
        exit;
    } else {
        $error = "Invalid login";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="/fabric-inventory/public/CSS/style.css">
</head>
<body>
<div class="login-container">
    <div class="login-card">
        <h2>Login</h2>

        <?php if(isset($_GET['msg'])): ?>
            <p class="alert success">✅ Registered. Please login.</p>
        <?php endif; ?>

        <?php if(isset($error)): ?>
            <p class="alert error">⚠ <?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <input name="email" type="email" placeholder="Email" required>
            </div>
            <div class="form-group">
                <input name="password" type="password" placeholder="Password" required>
            </div>
            <button type="submit" class="btn">Login</button>
        </form>
        <p class="register-text">No account? <a href="register.php">Register</a></p>
    </div>
</div>
</body>
</html>
