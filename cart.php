<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$user_id = $_SESSION['user_id'];
$success_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['remove_item'])) {
        $cart_id = intval($_POST['cart_id']);
        $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?")->execute([$cart_id, $user_id]);
    }
    
    if (isset($_POST['checkout'])) {
        $stmt = $pdo->prepare("SELECT route_id, quantity FROM cart WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $cart_items = $stmt->fetchAll();
        
        if (!empty($cart_items)) {
            $pdo->beginTransaction();
            try {
                $insert_stmt = $pdo->prepare("INSERT INTO purchased_tickets (user_id, route_id, quantity) VALUES (?, ?, ?)");
                foreach ($cart_items as $item) {
                    $insert_stmt->execute([$user_id, $item['route_id'], $item['quantity']]);
                }
                $pdo->prepare("DELETE FROM cart WHERE user_id = ?")->execute([$user_id]);
                $pdo->commit();
                $success_msg = "Билеты успешно оплачены! Электронные маршрутные листы доступны в личном кабинете.";
            } catch (Exception $e) {
                $pdo->rollBack();
            }
        }
    }
}

$stmt = $pdo->prepare("
    SELECT c.id as cart_id, c.quantity, r.train_number, r.route_name, r.price 
    FROM cart c
    JOIN train_routes r ON c.route_id = r.id
    WHERE c.user_id = ?
");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();

$total_price = 0;
foreach ($cart_items as $item) { $total_price += $item['price'] * $item['quantity']; }
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Корзина билетов — РЖД-Пригород</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
<?php
require_once 'header.php'; 
?>

<div class="main-container">
    <h2>Оформление билетов на электричку</h2>
    <br>

    <?php if ($success_msg): ?> <div class="success"><?= $success_msg ?></div> <?php endif; ?>

    <?php if (empty($cart_items)): ?>
        <?php if (!$success_msg): ?><p>Ваша корзина пуста. <a href="index.php">Посмотреть расписание поездов</a></p><?php endif; ?>
    <?php else: ?>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Поезд / Маршрут</th>
                    <th>Тариф</th>
                    <th>Пассажиры</th>
                    <th>Сумма</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items as $item): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($item['train_number']) ?></strong> — <?= htmlspecialchars($item['route_name']) ?></td>
                        <td><?= $item['price'] ?> руб.</td>
                        <td><?= $item['quantity'] ?> шт.</td>
                        <td><?= $item['price'] * $item['quantity'] ?> руб.</td>
                        <td>
                            <form action="cart.php" method="POST">
                                <input type="hidden" name="cart_id" value="<?= $item['cart_id'] ?>">
                                <button type="submit" name="remove_item" class="btn btn-danger" style="padding:4px 10px; font-size:13px;">Удалить</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="total-box">Итого к оплате: <span style="color:#e01e22;"><?= $total_price ?> руб.</span></div>

        <form action="cart.php" method="POST" style="text-align: right;">
            <button type="submit" name="checkout" class="btn" style="font-size:16px; padding:12px 25px;">💳 Перейти к быстрой оплате</button>
        </form>
    <?php endif; ?>
</div>
</body>
</html>
