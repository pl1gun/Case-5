<?php
require_once '../config/config.php';

$travel_id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("
    SELECT t.*, u.username, u.id as user_id 
    FROM travels t 
    JOIN users u ON t.user_id = u.id 
    WHERE t.id = ?
");
$stmt->execute([$travel_id]);
$travel = $stmt->fetch();

if (!$travel) {
    redirect('../index.php');
}

$stmt = $pdo->prepare("SELECT * FROM travel_images WHERE travel_id = ?");
$stmt->execute([$travel_id]);
$images = $stmt->fetchAll();

$is_owner = isLoggedIn() && $_SESSION['user_id'] == $travel['user_id'];

if ($is_owner && isset($_POST['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM travels WHERE id = ?");
    $stmt->execute([$travel_id]);
    
    if (!empty($images)) {
        foreach ($images as $img) {
            if (file_exists($img['image_path'])) {
                unlink($img['image_path']);
            }
        }
    }
    
    redirect('dashboard.php');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($travel['title']) ?> - Дневник путешествий</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Дневник путешествий</h1>
            <nav>
                <ul>
                    <li><a href="../index.php">Главная</a></li>
                    <li><a href="dashboard.php">Мои путешествия</a></li>
                    <li><a href="all_travels.php">Все путешествия</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="../logout.php">Выход (<?= htmlspecialchars($_SESSION['username']) ?>)</a></li>
                    <?php else: ?>
                        <li><a href="../login.php">Вход</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    
    <div class="container">
        <div class="card">
            <h2><?= htmlspecialchars($travel['title']) ?></h2>
            
            <?php if ($is_owner): ?>
                <form method="POST" style="display: inline; float: right;">
                    <button type="submit" name="delete" class="btn btn-danger" 
                            onclick="return confirm('Удалить путешествие?')">Удалить</button>
                </form>
                <a href="edit_travel.php?id=<?= $travel['id'] ?>" class="btn" style="float: right; margin-right: 1rem;">Редактировать</a>
            <?php endif; ?>
            
            <div style="clear: both; margin-bottom: 1rem;">
                <span style="color: #78909c;">Автор: <strong><?= htmlspecialchars($travel['username']) ?></strong></span>
                <span style="color: #78909c; margin-left: 1rem;">
                    Дата: <?= date('d.m.Y', strtotime($travel['created_at'])) ?>
                </span>
            </div>
            
            <?php if (!empty($images)): ?>
                <div class="image-gallery">
                    <?php foreach ($images as $img): ?>
                        <img src="<?= htmlspecialchars($img['image_path']) ?>" 
                             alt="<?= htmlspecialchars($img['image_description']) ?>"
                             onclick="openImageModal(this.src)">
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <div style="margin-top: 2rem;">
                <h3 style="color: #388e3c; margin-bottom: 1rem;">Информация о месте</h3>
                <p><strong>Локация:</strong> <?= htmlspecialchars($travel['location']) ?></p>
                
                <?php if ($travel['visit_cost']): ?>
                    <p><strong>Стоимость посещения:</strong> 
                        <span class="cost"><?= number_format($travel['visit_cost'], 2) ?> ₽</span>
                    </p>
                <?php endif; ?>
                
                <?php if ($travel['is_cultural_heritage']): ?>
                    <p><strong>Культурное наследие:</strong> 
                        <span class="cultural-badge"><?= htmlspecialchars($travel['cultural_heritage_type'] ?? 'Объект культурного наследия') ?></span>
                    </p>
                <?php endif; ?>
                
                <?php if ($travel['places_to_visit']): ?>
                    <div style="margin-top: 1rem;">
                        <strong>Места для посещения:</strong>
                        <p><?= nl2br(htmlspecialchars($travel['places_to_visit'])) ?></p>
                    </div>
                <?php endif; ?>
                
                <div class="rating">
                    <div class="rating-item">
                        <span>Безопасность:</span>
                        <span class="rating-stars"><?= str_repeat('⭐', $travel['safety_rating']) ?></span>
                        <span>(<?= $travel['safety_rating'] ?>/10)</span>
                    </div>
                    <div class="rating-item">
                        <span>Удобство:</span>
                        <span class="rating-stars"><?= str_repeat('⭐', $travel['convenience_rating']) ?></span>
                        <span>(<?= $travel['convenience_rating'] ?>/10)</span>
                    </div>
                </div>
                
                <?php if ($travel['visit_date']): ?>
                    <p style="margin-top: 1rem;"><strong>Дата посещения:</strong> 
                        <?= date('d.m.Y', strtotime($travel['visit_date'])) ?></p>
                <?php endif; ?>
            </div>
            
            <?php if ($travel['description']): ?>
                <div style="margin-top: 2rem;">
                    <h3 style="color: #388e3c; margin-bottom: 1rem;">Описание</h3>
                    <p><?= nl2br(htmlspecialchars($travel['description'])) ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <footer>
        <div class="container">
            <p>&copy; 2026 Дневник путешествий. Все права защищены.</p>
        </div>
    </footer>
    
    <script src="../assets/js/script.js"></script>
</body>
</html>