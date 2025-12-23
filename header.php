<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>E-Library</title>
  <link rel="stylesheet" href="/e_library/assets/css/styles.css">
  <script defer src="/e_library/assets/js/validation.js"></script>
</head>
<body>
  <header class="site-header">
    <div class="container">
      <h1 class="logo"><a href="/e_library/public/index.php">E-Library</a></h1>
      <nav class="nav">
        <a href="/e_library/public/index.php">Home</a>
        <a href="/e_library/public/books.php">Books</a>
        <?php if (isset($_SESSION['user'])): ?>
          <span class="spacer"></span>
          <span class="user">Hi, <?= htmlspecialchars($_SESSION['user']['name']) ?></span>
          <a href="/e_library/public/logout.php">Logout</a>
        <?php else: ?>
          <a href="/e_library/public/login.php">Login</a>
          <a href="/e_library/public/register.php" class="btn">Register</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>
  <main class="container">
