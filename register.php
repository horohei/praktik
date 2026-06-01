<?php
require_once 'db.php';
session_start();

if (isset($_SESSION['user_id'])) { header("Location: profile.php"); exit; }

$error = ''; $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($username) || empty($email) || empty($password)) {
        $error = "Заполните все поля.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            $error = "Имя пользователя или Email уже заняты.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            if ($stmt->execute([$username, $email, $hashed_password])) {
                $success = "Регистрация завершена! <a href='login.php'>Войти на сайт</a>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация — ГорТранс</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="auth-box">
        <h2>Регистрация аккаунта</h2>
        <?php if ($error): ?> <div class="error"><?= $error ?></div> <?php endif; ?>
        <?php if ($success): ?> <div class="success"><?= $success ?></div> <?php endif; ?>
        
        <form action="register.php" method="POST">
            <div class="form-group"><label>Имя пользователя</label><input type="text" name="username" required></div>
            <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
            <div class="form-group"><label>Пароль</label><input type="password" name="password" required></div>
            <button type="submit" class="btn" style="width:100%;">Зарегистрироваться</button>
        </form>
        <p style="text-align:center; margin-top:15px;"><a href="login.php">Уже есть профиль? Войти</a></p>
    </div>
</body>
</html>
