<?php
require_once 'db.php';
session_start();

// Логика добавления в корзину
if (isset($_POST['add_to_cart']) && isset($_SESSION['user_id'])) {
    $route_id = intval($_POST['route_id']);
    $user_id = $_SESSION['user_id'];
    
    $stmt = $pdo->prepare("SELECT id FROM cart WHERE user_id = ? AND route_id = ?");
    $stmt->execute([$user_id, $route_id]);
    $cart_item = $stmt->fetch();
    
    if ($cart_item) {
        $pdo->prepare("UPDATE cart SET quantity = quantity + 1 WHERE id = ?")->execute([$cart_item['id']]);
    } else {
        $pdo->prepare("INSERT INTO cart (user_id, route_id, quantity) VALUES (?, ?, 1)")->execute([$user_id, $route_id]);
    }
    header("Location: index.php");
    exit;
}

// Логика добавления в избранное
if (isset($_POST['add_favorite']) && isset($_SESSION['user_id'])) {
    $route_id = intval($_POST['route_id']);
    $pdo->prepare("INSERT IGNORE INTO favorite_routes (user_id, route_id) VALUES (?, ?)")->execute([$_SESSION['user_id'], $route_id]);
    header("Location: index.php");
    exit;
}

$routes = $pdo->query("SELECT * FROM train_routes ORDER BY train_number")->fetchAll();

require_once 'header.php'; 
?>

<div class="main-container">
    <h2>Расписание пригородных электропоездов</h2>
    <br>

    <?php foreach ($routes as $route): ?>
        <div class="route-card">
            <div class="route-header">
                <h3>
                    <span class="train-number"><?= htmlspecialchars($route['train_number']) ?></span> 
                    <?= htmlspecialchars($route['route_name']) ?>
                    <span class="train-type"><?= htmlspecialchars($route['train_type']) ?></span>
                </h3>
                <span>Цена: <strong><?= $route['price'] ?> руб.</strong></span>
            </div>
            <p style="margin-bottom: 15px;"><strong>Отправление и график:</strong> <?= htmlspecialchars($route['schedule']) ?></p>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <div style="display: flex; gap: 10px;">
                    <form action="index.php" method="POST">
                        <input type="hidden" name="route_id" value="<?= $route['id'] ?>">
                        <button type="submit" name="add_to_cart" class="btn">Купить билет</button>
                    </form>
                    <form action="index.php" method="POST">
                        <input type="hidden" name="route_id" value="<?= $route['id'] ?>">
                        <button type="submit" name="add_favorite" class="btn btn-secondary">В избранное</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

<?php 
require_once 'footer.php'; 
?>
