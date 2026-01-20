<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İlan Sitesi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/test3/assets/css/style.css">
</head>
<body>

<header>
    <div class="container navbar">
        <a href="/test3/" class="logo">İlan<span>Sitesi</span></a>
        
        <nav class="nav-links">
            <a href="/test3/">Anasayfa</a>
            <?php if (isLoggedIn()): ?>
                <a href="/test3/admin/dashboard.php">Yönetim Paneli</a>
                <a href="/test3/admin/logout.php">Çıkış Yap</a>
            <?php else: ?>
                <a href="/test3/admin/login.php">Giriş Yap</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
