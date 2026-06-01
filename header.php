<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'db.php';

$cart_count = 0;
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT SUM(quantity) FROM cart WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $cart_count = intval($stmt->fetchColumn());
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>РЖД-Пригород — Покупка билетов на электрички</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <a href="index.php" class="logo-container">
        <svg class="logo-icon" viewBox="0 0 24 24" xmlns="http://w3.org">
            <path d="M12 2c-4.42 0-8 3.58-8 8v8c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2v-8c0-4.42-3.58-8-8-8zm0 2c2.76 0 5 2.24 5 5v2H7V9c0-2.76 2.24-5 5-5zm-5 9h10v2H7v-2zm2 4.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm6 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/>
        </svg>
        <h1>РЖД-Пригород</h1>
    </a>
    <nav>
        <a href="index.php">Главная</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="cart.php">Корзина <?php if($cart_count > 0): ?><span class="badge"><?=$cart_count?></span><?php endif; ?></a>
            <a href="profile.php">Личный кабинет (<?= htmlspecialchars($_SESSION['username']) ?>)</a>
            <a href="logout.php">Выход</a>
        <?php else: ?>
            <a href="login.php">Вход</a>
            <a href="register.php">Регистрация</a>
        <?php endif; ?>
    </nav>
</header>

<!-- Обертка для контента, чтобы футер всегда прижимался к низу страницы -->
<div class="content-wrapper">
