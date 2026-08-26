<?php
require_once '../config/config.php';

if (!isLoggedIn()) {
    redirect('../login.php');
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT COUNT(*) FROM travels WHERE user_id = ?");
$stmt->execute([$user_id]);
$total_travels = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT SUM(visit_cost) FROM travels WHERE user_id = ?");
$stmt->execute([$user_id]);
$total_cost = $stmt->fetchColumn() ?? 0;

$stmt = $pdo->prepare("SELECT COUNT(*) FROM travels WHERE user_id = ? AND is_cultural_heritage = 1");
$stmt->execute([$user_id]);
$cultural_sites = $stmt->fetchColumn();

$stmt = $pdo->prepare("
    SELECT t.*, u.username 
    FROM travels t 
    JOIN users u ON t.user_id = u.id 
    WHERE t.user_id = ? 
    ORDER BY t.created_at DESC 
    LIMIT 5
");
$stmt->execute([$user_id]);
$my_travels = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет - Дневник путешествий</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Дневник путешествий</h1>
            <nav>
                 <ul>
                    <li><a href="../index.php">Главная</a></li>
                    <li><a href="all_travels.php">Все путешествия</a></li>
                    <li><a href="dashboard.php">Мои путешествия</a></li>
                    <li><a href="add_travel.php">Добавить</a></li>
                    <li><a href="../logout.php">Выход (<?= htmlspecialchars($_SESSION['username']) ?>)</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="card">
            <h2>Моя статистика</h2>
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-number"><?= $total_travels ?></div>
                    <div class="stat-label">Всего путешествий</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?= number_format($total_cost, 2) ?> ₽</div>
                    <div class="stat-label">Общая стоимость</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?= $cultural_sites ?></div>
                    <div class="stat-label">Культурных объектов</div>
                </div>
            </div>
        </div>

        <div class="card">
            <h2>Мои последние путешествия</h2>
            <?php if (empty($my_travels)): ?>
                <p style="text-align: center; color: #78909c;">
                    У вас пока нет путешествий. 
                    <a href="add_travel.php" style="color: #1976d2;">Добавить первое</a>
                </p>
            <?php else: ?>
                <div class="travels-grid">
                    <?php foreach ($my_travels as $travel): ?>
                        <div class="travel-card">
                            <div class="travel-card-content">
                                <h3><?= htmlspecialchars($travel['title']) ?></h3>
                                <div class="location"> <?= htmlspecialchars($travel['location']) ?></div>
                                <?php if ($travel['is_cultural_heritage']): ?>
                                    <span class="cultural-badge">Культурное наследие</span>
                                <?php endif; ?>
                                <div class="cost"><?= number_format($travel['visit_cost'], 2) ?> ₽</div>
                                <p><?= htmlspecialchars(mb_substr($travel['description'], 0, 100)) ?>...</p>
                                <a href="view_travel.php?id=<?= $travel['id'] ?>" class="btn" style="margin-top: 1rem;">
                                    Подробнее
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>&copy; 2026 Дневник путешествий. Все права защищены.</p>
        </div>
    </footer>
</body>
</html>