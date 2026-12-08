<?php require_once('config.php'); ?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NetFlix - Platforma e Filmave</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar">
    <a href="movies.php" class="logo">NETFLIX</a>
    <div class="nav-links">
        <?php if (!empty($_SESSION['username'])): ?>
            <a href="movies.php">Filmat</a>
            <a href="dashboard.php">Dashboard</a>
            <span class="user-greeting">Përshëndetje, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></span>
            <a href="logout.php" class="btn-logout">Dil (Logout)</a>
        <?php else: ?>
            <a href="login.php">Kyçu</a>
            <a href="signup.php" class="btn-logout">Regjistrohu</a>
        <?php endif; ?>
    </div>
</nav>
