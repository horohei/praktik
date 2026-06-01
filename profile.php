<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
$user_id = $_SESSION['user_id'];

if (isset($_POST['remove_favorite'])) {
    $pdo->prepare("DELETE FROM favorite_routes WHERE id = ? AND user_id = ?")->execute([intval($_POST['fav_id']), $user_id]);
    header("Location: profile.php"); exit;
}

$stmt = $pdo->prepare("
    SELECT fr.id as fav_id, r.train_number, r.route_name, r.schedule 
    FROM favorite_routes fr
    JOIN train_routes r ON fr.route_id = r.id
    WHERE fr.user_id = ?
");
$stmt->execute([$user_id]);
$favorites = $stmt->fetchAll();

$stmt = $pdo->prepare("
    SELECT pt.quantity, pt.purchase_date, r.train_number, r.route_name 
    FROM purchased_tickets pt
    JOIN train_routes r ON pt.route_id = r.id
    WHERE pt.user_id = ?
    ORDER BY pt.purchase_date DESC
");
$stmt->execute([$user_id]);
$tickets = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Личный кабинет пассажира</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
require_once 'header.php'; 
?>
<div class="main-container">
    <div style="background: white; padding: 20px; border-radius: 4px; margin-bottom: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border-top: 4px solid #e01e22;">
        <h2>Рады видеть вас, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>
        <p>Ваш персональный профиль для контроля электронных билетов на пригородные электропоезда.</p>
    </div>

    <h3>Ваши оплаченные электронные билеты</h3>
    <br>
    <?php if (empty($tickets)): ?>
        <p style="background:white; padding:15px; border-radius:4px; margin-bottom:30px;">У вас пока нет купленных билетов.</p>
    <?php else: ?>
        <table class="cart-table" style="margin-bottom:30px;">
            <thead>
                <tr>
                    <th>Поезд / Направление</th>
                    <th>Билеты</th>
                    <th>Дата и время оформления</th>
                    <th>Статус</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tickets as $ticket): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($ticket['train_number']) ?></strong> — <?= htmlspecialchars($ticket['route_name']) ?></td>
                        <td><?= $ticket['quantity'] ?> шт.</td>
                        <td><?= date('d.m.Y H:i', strtotime($ticket['purchase_date'])) ?></td>
                        <td><span style="color:#28a745; font-weight:bold;">✓ Электронный билет активен</span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <h3>Сохраненные направления</h3>
    <br>
    <?php if (empty($favorites)): ?>
        <p style="background:white; padding:15px; border-radius:4px;">Список избранных маршрутов пуст.</p>
    <?php else: ?>
        <?php foreach ($favorites as $fav): ?>
            <div class="route-card">
                <div class="route-header">
                    <h4><span class="train-number"><?= htmlspecialchars($fav['train_number']) ?></span> <?= htmlspecialchars($fav['route_name']) ?></h4>
                    <form action="profile.php" method="POST">
                        <input type="hidden" name="fav_id" value="<?= $fav['fav_id'] ?>">
                        <button type="submit" name="remove_favorite" class="btn btn-danger" style="padding: 4px 10px;">Удалить</button>
                    </form>
                </div>
                <p><strong>График:</strong> <?= htmlspecialchars($fav['schedule']) ?></p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

</body>
</html>
