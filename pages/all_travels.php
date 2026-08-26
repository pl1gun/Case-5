<?php
require_once '../config/config.php';

$page = $_GET['page'] ?? 1;
$per_page = 6;
$offset = ($page - 1) * $per_page;

$search = $_GET['search'] ?? '';
$filter = $_GET['filter'] ?? 'all';

$sql = "SELECT t.*, u.username FROM travels t JOIN users u ON t.user_id = u.id WHERE 1=1";
$params = [];

if (!empty($search)) {
    $sql .= " AND (t.title LIKE ? OR t.location LIKE ? OR t.description LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
}

if ($filter === 'cultural') {
    $sql .= " AND t.is_cultural_heritage = 1";
} elseif ($filter === 'cheap') {
    $sql .= " AND t.visit_cost < 10000";
}

$count_sql = "SELECT COUNT(*) FROM travels t WHERE 1=1";
$count_params = [];

if (!empty($search)) {
    $count_sql .= " AND (t.title LIKE ? OR t.location LIKE ? OR t.description LIKE ?)";
    $count_params[] = $search_param;
    $count_params[] = $search_param;
    $count_params[] = $search_param;
}

if ($filter === 'cultural') {
    $count_sql .= " AND t.is_cultural_heritage = 1";
} elseif ($filter === 'cheap') {
    $count_sql .= " AND t.visit_cost < 10000";
}

$stmt = $pdo->prepare($count_sql);
$stmt->execute($count_params);
$total = $stmt->fetchColumn();

$total_pages = ceil($total / $per_page);

$sql .= " ORDER BY t.created_at DESC LIMIT ? OFFSET ?";
$params[] = $per_page;
$params[] = $offset;

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$travels = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Все путешествия - Дневник путешествий</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Дневник путешествий</h1>
            <nav>
                <ul>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="../index.php">Главная</a></li>
                        <li><a href="dashboard.php">Мои путешествия</a></li>
                        <li><a href="add_travel.php">Добавить</a></li>
                        <li><a href="../logout.php">Выход (<?= htmlspecialchars($_SESSION['username']) ?>)</a></li>
                    <?php else: ?>
                        <li><a href="../login.php">Вход</a></li>
                        <li><a href="../register.php">Регистрация</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    
    <div class="container">
        <div class="card">
            <h2>Все путешествия</h2>
            
            <form method="GET" style="margin-bottom: 2rem; display: flex; gap: 1rem; flex-wrap: wrap;">
                <input type="text" name="search" placeholder="Поиск..." 
                       value="<?= htmlspecialchars($search) ?>"
                       style="flex: 1; padding: 0.75rem; border: 2px solid #c8e6c9; border-radius: 8px;">
                <select name="filter" style="padding: 0.75rem; border: 2px solid #c8e6c9; border-radius: 8px;">
                    <option value="all" <?= $filter === 'all' ? 'selected' : '' ?>>Все</option>
                    <option value="cultural" <?= $filter === 'cultural' ? 'selected' : '' ?>>Культурное наследие</option>
                    <option value="cheap" <?= $filter === 'cheap' ? 'selected' : '' ?>>Бюджетные (< 10000₽)</option>
                </select>
                <button type="submit" class="btn">Найти</button>
            </form>
            
            <?php if (empty($travels)): ?>
                <p style="text-align: center; color: #78909c;">Путешествия не найдены</p>
            <?php else: ?>
                <div class="travels-grid">
                    <?php foreach ($travels as $travel): ?>
                        <div class="travel-card">
                            <?php
                            $stmt = $pdo->prepare("SELECT image_path FROM travel_images WHERE travel_id = ? LIMIT 1");
                            $stmt->execute([$travel['id']]);
                            $first_image = $stmt->fetchColumn();
                            ?>
                            
                            <?php if ($first_image): ?>
                                <img src="<?= htmlspecialchars($first_image) ?>" alt="<?= htmlspecialchars($travel['title']) ?>">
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
                                
                                <p style="color: #78909c; font-size: 0.9rem;">
                                    Автор: <?= htmlspecialchars($travel['username']) ?>
                                </p>
                                
                                <a href="view_travel.php?id=<?= $travel['id'] ?>" class="btn" style="margin-top: 1rem;">
                                    Подробнее
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <?php if ($total_pages > 1): ?>
                    <div style="margin-top: 2rem; text-align: center;">
                        <?php if ($page > 1): ?>
                            <a href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>&filter=<?= $filter ?>" 
                               class="btn btn-secondary">← Назад</a>
                        <?php endif; ?>
                        
                        <span style="margin: 0 1rem;">Страница <?= $page ?> из <?= $total_pages ?></span>
                        
                        <?php if ($page < $total_pages): ?>
                            <a href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>&filter=<?= $filter ?>" 
                               class="btn btn-secondary">Вперед →</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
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