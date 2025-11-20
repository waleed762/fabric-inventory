<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Fabric Inventory</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
  html, body {
      height: 100%;
      margin: 0;
      display: flex;
      flex-direction: column;
  }
  body {
      font-family: Arial, sans-serif;
  }
  .site-header {
    background: #343a40;
    color: #fff;
    padding: 10px 0;
  }
  .site-header .wrap {
    display: flex;
    justify-content: space-between;
    align-items: center;
    max-width: 1200px;
    margin: auto;
    padding: 0 15px;
    flex-wrap: wrap;
  }
  .brand {
    font-size: 1.5rem;
    font-weight: bold;
  }
  .top-links {
    font-size: 0.95rem;
  }
  .top-links a {
    color: #ffc107;
    text-decoration: none;
    margin-left: 8px;
  }
  .top-links a:hover {
    text-decoration: underline;
  }

  .main-content {
    flex: 1; /* makes content push footer down */
    max-width: 1200px;
    width: 100%;
    margin: auto;
    padding: 15px;
  }

  @media (max-width: 768px) {
    .site-header .wrap {
      flex-direction: column;
      text-align: center;
    }
    .top-links {
      margin-top: 5px;
    }
  }
</style>
</head>
<body>

<header class="site-header">
  <div class="wrap">
    <div class="brand">Fabric Inventory</div>
    <div class="top-links">
      <?php if(isset($_SESSION['user_id'])): ?>
        Hello, <?= htmlspecialchars($_SESSION['name']) ?> |
        <a href="/fabric-inventory/auth/logout.php">Logout</a>
      <?php else: ?>
        <a href="/fabric-inventory/auth/login.php">Login</a>
      <?php endif; ?>
    </div>
  </div>
</header>

<div class="wrap main-layout">
  <?php if(isset($_SESSION['user_id'])) include __DIR__ . '/sidebar.php'; ?>
  <div class="main-content">
