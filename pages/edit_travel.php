<?php
require_once '../config/config.php';
if (!isLoggedIn()) {
    redirect('../login.php');
}

$travel_id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM travels WHERE id = ? AND user_id = ?");
$stmt->execute([$travel_id, $_SESSION['user_id']]);
$travel = $stmt->fetch();

if (!$travel) {
    redirect('dashboard.php');
}

$stmt = $pdo->prepare("SELECT * FROM travel_images WHERE travel_id = ?");
$stmt->execute([$travel_id]);
$images = $stmt->fetchAll();

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $visit_cost = $_POST['visit_cost'] ?? 0;
    $is_cultural_heritage = isset($_POST['is_cultural_heritage']) ? 1 : 0;
    $cultural_heritage_type = trim($_POST['cultural_heritage_type'] ?? '');
    $places_to_visit = trim($_POST['places_to_visit'] ?? '');
    $safety_rating = $_POST['safety_rating'] ?? 5;
    $convenience_rating = $_POST['convenience_rating'] ?? 5;
    $visit_date = !empty($_POST['visit_date']) ? $_POST['visit_date'] : null;
    
    if (empty($title)) $errors[] = "Название обязательно";
    if (empty($location)) $errors[] = "Местоположение обязательно";
    
    if (empty($errors)) {
        try {
            $pdo->beginTransaction();
            
            $stmt = $pdo->prepare("
                UPDATE travels SET title=?, description=?, location=?, 
                visit_cost=?, is_cultural_heritage=?, cultural_heritage_type=?, places_to_visit=?,
                safety_rating=?, convenience_rating=?, visit_date=?
                WHERE id=?
            ");
            $stmt->execute([
                $title, $description, $location, 
                $visit_cost, $is_cultural_heritage, $cultural_heritage_type, $places_to_visit,
                $safety_rating, $convenience_rating, $visit_date, $travel_id
            ]);
            
            if (!empty($_POST['delete_images'])) {
                foreach ($_POST['delete_images'] as $img_id) {
                    $stmt = $pdo->prepare("SELECT image_path FROM travel_images WHERE id = ?");
                    $stmt->execute([$img_id]);
                    $img = $stmt->fetch();
                    
                    if ($img && file_exists($img['image_path'])) {
                        unlink($img['image_path']);
                    }
                    
                    $stmt = $pdo->prepare("DELETE FROM travel_images WHERE id = ?");
                    $stmt->execute([$img_id]);
                }
            }
            
            if (!empty($_FILES['images']['name'][0])) {
                $upload_dir = 'uploads/travels/';
                $stmt = $pdo->prepare("INSERT INTO travel_images (travel_id, image_path, image_description) VALUES (?, ?, ?)");
                
                foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
                    if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
                        $file_name = $_FILES['images']['name'][$key];
                        $file_tmp = $_FILES['images']['tmp_name'][$key];
                        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
                        
                        if (in_array($file_ext, $allowed_ext)) {
                            $new_name = uniqid() . '.' . $file_ext;
                            $destination = $upload_dir . $new_name;
                            
                            if (move_uploaded_file($file_tmp, $destination)) {
                                $description = $_POST['image_descriptions'][$key] ?? '';
                                $stmt->execute([$travel_id, $destination, $description]);
                            }
                        }
                    }
                }
            }
            
            $pdo->commit();
            $success = "Путешествие обновлено!";
            
            $stmt = $pdo->prepare("SELECT * FROM travels WHERE id = ?");
            $stmt->execute([$travel_id]);
            $travel = $stmt->fetch();
            
            $stmt = $pdo->prepare("SELECT * FROM travel_images WHERE travel_id = ?");
            $stmt->execute([$travel_id]);
            $images = $stmt->fetchAll();
            
        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = "Ошибка: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактировать - Дневник путешествий</title>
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
                    <li><a href="view_travel.php?id=<?= $travel_id ?>">Просмотр</a></li>
                    <li><a href="../logout.php">Выход (<?= htmlspecialchars($_SESSION['username']) ?>)</a></li>
                </ul>
            </nav>
        </div>
    </header>
    
    <div class="container">
        <div class="card">
            <h2>Редактировать путешествие</h2>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <?php foreach ($errors as $error): ?>
                        <div><?= htmlspecialchars($error) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">Название *</label>
                    <input type="text" id="title" name="title" 
                           value="<?= htmlspecialchars($travel['title']) ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Описание</label>
                    <textarea id="description" name="description"><?= htmlspecialchars($travel['description']) ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="location">Местоположение *</label>
                    <input type="text" id="location" name="location" 
                           value="<?= htmlspecialchars($travel['location']) ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="visit_cost">Стоимость посещения (₽)</label>
                    <input type="number" step="0.01" id="visit_cost" name="visit_cost" 
                           value="<?= htmlspecialchars($travel['visit_cost']) ?>">
                </div>
                
                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="checkbox" name="is_cultural_heritage" value="1"
                               <?= $travel['is_cultural_heritage'] ? 'checked' : '' ?>>
                        <span>Объект культурного наследия</span>
                    </label>
                </div>
                
                <div class="form-group">
                    <label for="cultural_heritage_type">Тип культурного наследия</label>
                    <input type="text" id="cultural_heritage_type" name="cultural_heritage_type" 
                           value="<?= htmlspecialchars($travel['cultural_heritage_type'] ?? '') ?>">
                </div>
                
                <div class="form-group">
                    <label for="places_to_visit">Места для посещения</label>
                    <textarea id="places_to_visit" name="places_to_visit"><?= htmlspecialchars($travel['places_to_visit']) ?></textarea>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="safety_rating">Рейтинг безопасности (1-10)</label>
                        <input type="number" min="1" max="10" id="safety_rating" name="safety_rating" 
                               value="<?= htmlspecialchars($travel['safety_rating']) ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="convenience_rating">Рейтинг удобства (1-10)</label>
                        <input type="number" min="1" max="10" id="convenience_rating" name="convenience_rating" 
                               value="<?= htmlspecialchars($travel['convenience_rating']) ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="visit_date">Дата посещения</label>
                    <input type="date" id="visit_date" name="visit_date" 
                        value="<?= htmlspecialchars($travel['visit_date'] ?? '') ?>"
                        onkeydown="return false" onmousedown="if(event.target.tagName!=='BUTTON')event.preventDefault()">
                </div>
                
                <?php if (!empty($images)): ?>
                    <div class="form-group">
                        <label>Текущие изображения (отметьте для удаления):</label>
                        <div class="image-gallery">
                            <?php foreach ($images as $img): ?>
                                <div>
                                    <img src="<?= htmlspecialchars($img['image_path']) ?>" 
                                         alt="<?= htmlspecialchars($img['image_description']) ?>">
                                    <label style="display: block; text-align: center; margin-top: 0.4rem; font-size: 0.85rem;">
                                        <input type="checkbox" name="delete_images[]" value="<?= $img['id'] ?>">
                                        Удалить
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
                
                <div class="form-group">
                    <label for="images">Добавить новые изображения</label>
                    <input type="file" id="images" name="images[]" multiple accept="image/*">
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn">Сохранить изменения</button>
                    <a href="view_travel.php?id=<?= $travel_id ?>" class="btn btn-secondary">Отмена</a>
                </div>
            </form>
        </div>
    </div>
    
    <footer>
        <div class="container">
            <p>&copy; 2026 Дневник путешествий</p>
        </div>
    </footer>
    
    <script src="../assets/js/script.js"></script>
</body>
</html>