<?php
require_once __DIR__ . '/../config/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']); // simple

    // Check if email exists
    $check = $conn->query("SELECT id FROM users WHERE email = '$email'");
    if ($check->num_rows > 0) {
        $error = "Email already registered!";
    } else {
        $sql = "INSERT INTO users (name,email,password) VALUES ('$name','$email','$password')";
        if ($conn->query($sql)) {
            header("Location: login.php?msg=registered");
            exit;
        } else {
            $error = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register</title>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    body {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        padding: 15px;
    }

    .form-container {
        background: #fff;
        padding: 25px 30px;
        border-radius: 12px;
        max-width: 400px;
        width: 100%;
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        text-align: center;
    }

    .form-container h2 {
        margin-bottom: 20px;
        color: #333;
        font-size: 24px;
    }

    .form-container .error {
        background: #ffe6e6;
        color: #cc0000;
        padding: 8px;
        border-radius: 6px;
        margin-bottom: 15px;
        font-size: 14px;
    }

    .form-container input {
        width: 100%;
        padding: 12px 14px;
        margin-bottom: 15px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 15px;
        transition: 0.3s;
    }

    .form-container input:focus {
        border-color: #4e73df;
        outline: none;
        box-shadow: 0 0 5px rgba(78,115,223,0.3);
    }

    .form-container button {
        width: 100%;
        background: #4e73df;
        color: #fff;
        padding: 12px;
        font-size: 16px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: 0.3s;
    }

    .form-container button:hover {
        background: #2e59d9;
    }

    .form-container p {
        margin-top: 15px;
        font-size: 14px;
    }

    .form-container a {
        color: #4e73df;
        text-decoration: none;
    }

    .form-container a:hover {
        text-decoration: underline;
    }

    /* Responsive */
    @media (max-width: 500px) {
        .form-container {
            padding: 20px;
        }
        .form-container h2 {
            font-size: 20px;
        }
    }
</style>
</head>
<body>
<div class="form-container">
    <h2>Register</h2>
    <?php if(isset($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="post">
        <input name="name" placeholder="Full Name" required>
        <input name="email" type="email" placeholder="Email" required>
        <input name="password" type="password" placeholder="Password" required>
        <button type="submit">Register</button>
    </form>
    <p>Have an account? <a href="login.php">Login</a></p>
</div>
</body>
</html>
