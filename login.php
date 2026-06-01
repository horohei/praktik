<?php
require_once 'db.php';
session_start();

if (isset($_SESSION['user_id'])) { header("Location: profile.php"); exit; }
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $logininput = trim($_POST['logininput']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$logininput, $logininput]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: profile.php");
        exit;
    } else {
        $error = "Неверный логин или пароль.";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход — ГорТранс</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="auth-box">
        <h2>Авторизация</h2>
        <?php if ($error): ?> <div class="error"><?= $error ?></div> <?php endif; ?>
        
        <form action="login.php" method="POST">
            <div class="form-group"><label>Имя пользователя или Email</label><input type="text" name="logininput" required></div>
            <div class="form-group"><label>Пароль</label><input type="password" name="password" required></div>
            <button type="submit" class="btn" style="width:100%;">Войти</button>
        </form>
        <p style="text-align:center; margin-top:15px;"><a href="register.php">Создать аккаунт</a></p>
    </div>
</body>
</html>
