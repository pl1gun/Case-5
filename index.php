<?php
require_once 'config/config.php';
$stmt = $pdo->prepare("
    SELECT t.*, u.username
    FROM travels t
    JOIN users u ON t.user_id = u.id
    ORDER BY t.created_at DESC
    LIMIT 6
");
$stmt->execute();
$recent_travels = $stmt->fetchAll();

$stmt = $pdo->query("SELECT COUNT(*) FROM travels");
$total_travels = $stmt->fetchColumn();
$stmt = $pdo->query("SELECT COUNT(DISTINCT user_id) FROM travels");
$total_users = $stmt->fetchColumn();
$stmt = $pdo->query("SELECT COUNT(*) FROM travels WHERE is_cultural_heritage = 1");
$cultural_count = $stmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Дневник путешествий - Главная</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Дневник путешествий</h1>
            <nav>
                <ul>
                    <li><a href="index.php">Главная</a></li>
                    <li><a href="pages/all_travels.php">Все путешествия</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="pages/dashboard.php">Мой кабинет</a></li>
                        <li><a href="logout.php">Выход (<?= htmlspecialchars($_SESSION['username']) ?>)</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Вход</a></li>
                        <li><a href="register.php">Регистрация</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    
    <div class="container">
        <div class="hero">
            <h2>Делитесь впечатлениями<br>от путешествий</h2>
            <p>Сохраняйте маршруты, фотографии и открытия. Находите вдохновение в историях других путешественников.</p>
            <?php if (!isLoggedIn()): ?>
                <div class="btn-group">
                    <a href="register.php" class="btn">Начать сейчас</a>
                    <a href="pages/all_travels.php" class="btn btn-secondary">Смотреть путешествия</a>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?= $total_travels ?></div>
                <div class="stat-label">Путешествий</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $total_users ?></div>
                <div class="stat-label">Путешественников</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $cultural_count ?></div>
                <div class="stat-label">Культурных объектов</div>
            </div>
        </div>
        
        <div class="card">
            <h2>Последние путешествия</h2>
            <?php if (empty($recent_travels)): ?>
                <div class="empty-state">
                    <p>Пока нет путешествий. Будьте первым!</p>
                </div>
            <?php else: ?>
                <div class="travels-grid">
                    <?php foreach ($recent_travels as $travel): ?>
                        <?php
                        $stmt = $pdo->prepare("SELECT image_path FROM travel_images WHERE travel_id = ? LIMIT 1");
                        $stmt->execute([$travel['id']]);
                        $first_image = $stmt->fetchColumn();
                        ?>
                        <div class="travel-card">
                            <?php if ($first_image): ?>
                                <img src="pages/<?= htmlspecialchars($first_image) ?>" alt="<?= htmlspecialchars($travel['title']) ?>">
                            <?php else: ?>
                                <div style="height: 250px; background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%); 
                                            display: flex; align-items: center; justify-content: center; font-size: 4rem;">
                                </div>
                            <?php endif; ?>
                            <div class="travel-card-content">
                                <h3><?= htmlspecialchars($travel['title']) ?></h3>
                                <div class="location"><?= htmlspecialchars($travel['location']) ?></div>
                                <?php if ($travel['is_cultural_heritage']): ?>
                                    <span class="cultural-badge">Культурное наследие</span>
                                <?php endif; ?>
                                <div class="cost"><?= number_format($travel['visit_cost'], 2) ?> ₽</div>
                                <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 0.9rem;">
                                    <?= htmlspecialchars($travel['username']) ?> · <?= date('d.m.Y', strtotime($travel['created_at'])) ?>
                                </p>
                                <a href="pages/view_travel.php?id=<?= $travel['id'] ?>" class="btn btn-secondary">Подробнее →</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div style="text-align: center; margin-top: 1.5rem;">
                    <a href="pages/all_travels.php" class="btn btn-secondary">Все путешествия →</a>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="card">
            <h2>Возможности</h2>
            <div class="features">
                <div class="feature">
                    <span class="feature-icon"></span>
                    <h3>Ведите дневник</h3>
                    <p>Записывайте впечатления и делитесь опытом с другими путешественниками</p>
                </div>
                <div class="feature">
                    <span class="feature-icon"></span>
                    <h3>Добавляйте фото</h3>
                    <p>Загружайте фотографии и создавайте галереи своих путешествий</p>
                </div>
                <div class="feature">
                    <span class="feature-icon"></span>
                    <h3>Культурное наследие</h3>
                    <p>Отмечайте объекты культурного наследия и делитесь знаниями</p>
                </div>
                <div class="feature">
                    <span class="feature-icon"></span>
                    <h3>Планируйте бюджет</h3>
                    <p>Указывайте стоимость поездок и помогайте другим планировать</p>
                </div>
            </div>
        </div>
    </div>
    
    <footer>
        <div class="container">
            <p>&copy; 2026 Дневник путешествий</p>
        </div>
    </footer>
</body>
</html>