<?php 
require_once 'config.php'; 
$pdo = Database::getInstance();
$halls = $pdo->query('SELECT * FROM halls')->fetchAll(); 

// Получаем только одобренные отзывы
$reviews = $pdo->query("
    SELECT r.*, u.full_name, h.name as hall_name 
    FROM reviews r 
    JOIN bookings b ON r.booking_id = b.id 
    JOIN users u ON b.user_id = u.id 
    JOIN halls h ON b.hall_id = h.id
    WHERE r.is_approved = 1 AND r.rating >= 4 
    ORDER BY r.created_at DESC LIMIT 3
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ContentLab | Съёмочные залы</title>
    <!-- ВОТ ЭТИ ТЕГИ БЫЛИ ПОТЕРЯНЫ, ОНИ ВОЗВРАЩАЮТ ДИЗАЙН -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Montserrat', sans-serif; background-color: #f8f9fa; }
        .navbar { background: rgba(33, 37, 41, 0.95); backdrop-filter: blur(10px); }
        .hero { background: linear-gradient(135deg, rgba(0,0,0,0.8), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1516035069371-29a1b244cc32?q=80&w=1600&auto=format&fit=crop') center/cover; color: white; padding: 120px 0; border-radius: 0 0 30px 30px; margin-bottom: 50px; }
        .hall-slide { height: 500px; background-size: cover; background-position: center; border-radius: 20px; position: relative; overflow: hidden; display: flex; align-items: flex-end; }
        .hall-overlay { width: 100%; padding: 40px; background: linear-gradient(transparent, rgba(0,0,0,0.9)); }
        .feature-icon { font-size: 3rem; color: #ffc107; }
        .card { transition: transform 0.3s; border-radius: 15px; border: none; box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        .card:hover { transform: translateY(-10px); }
        .btn-warning { background-color: #ffc107; border: none; color: #000; font-weight: 600; }
        .btn-warning:hover { background-color: #ffca2c; }
        .review-card { background: #fff; border-radius: 15px; padding: 30px; position: relative; height: 100%; }
        .review-card::before { content: "\201C"; position: absolute; top: 10px; right: 20px; font-size: 5rem; color: #ffc107; opacity: 0.3; font-family: serif; line-height: 1; }
        .review-stars { color: #ffc107; font-size: 1.2rem; margin-bottom: 15px; }
        .bg-darker { background-color: #1a1e21; }
    </style>
</head>
<body>
<!-- ШАПКА -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/"><i class="bi bi-camera-reels-fill text-warning"></i> ContentLab</a>
    <div class="ms-auto">
        <?php if(is_logged_in()): ?>
            <?php if(is_admin()): ?><a href="/admin.php" class="btn btn-outline-warning me-2">Панель админа</a>
            <?php else: ?><a href="/dashboard.php" class="btn btn-outline-light me-2">Личный кабинет</a><?php endif; ?>
            <a href="/api.php?action=logout" class="btn btn-danger">Выйти</a>
        <?php else: ?>
            <a href="/login.php" class="btn btn-outline-light me-2">Вход</a>
            <a href="/register.php" class="btn btn-warning">Регистрация</a>
        <?php endif; ?>
    </div>
  </div>
</nav>

<!-- ГЛАВНЫЙ БАННЕР -->
<div class="hero text-center">
    <div class="container">
        <h1 class="display-3 fw-bold mb-3">Создай свой идеальный кадр</h1>
        <p class="lead mb-4 text-light opacity-75">Профессиональные съёмочные залы с идеальным светом и оборудованием. Бронируй онлайн за 2 минуты.</p>
        <a href="#halls" class="btn btn-warning btn-lg rounded-pill px-5 py-3 shadow">Выбрать зал</a>
    </div>
</div>

<!-- КАРУСЕЛЬ ЗАЛОВ -->
<div class="container pb-5" id="halls">
    <h2 class="text-center fw-bold mb-5">Наши локации</h2>
    <div id="carousel" class="carousel slide shadow-lg rounded-4 overflow-hidden" data-bs-ride="carousel">
      <div class="carousel-inner">
        <?php foreach($halls as $i=>$h): ?>
        <div class="carousel-item <?= $i==0?'active':'' ?>">
          <div class="hall-slide" style="background-image:url('<?= e($h['image_url']) ?>');">
            <div class="hall-overlay text-white">
              <h2 class="fw-bold mb-2"><?= e($h['name']) ?></h2>
              <p class="fs-5 mb-3"><?= e($h['description']) ?></p>
              <div class="d-flex align-items-center gap-3 flex-wrap">
                  <span class="fs-3 fw-bold text-warning"><?= number_format($h['price_per_hour'],0,'',' ') ?> ₽/час</span>
                  <button class="btn btn-outline-light rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#hallModal<?= $h['id'] ?>">Подробнее</button>
                  <a href="/booking.php?hall=<?= $h['id'] ?>" class="btn btn-warning rounded-pill px-4">Забронировать</a>
              </div>
            </div>
          </div>
        </div>

        <!-- МОДАЛЬНОЕ ОКНО С ИНФОЙ О ЗАЛЕ -->
        <div class="modal fade" id="hallModal<?= $h['id'] ?>" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold"><?= e($h['name']) ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <img src="<?= e($h['image_url']) ?>" class="img-fluid rounded-3 mb-3" alt="">
                        <p class="mb-1"><strong>Площадь:</strong> <?= $h['area_sqm'] ?> м²</p>
                        <p class="mb-1"><strong>Высота потолков:</strong> <?= $h['ceiling_height'] ?> м</p>
                        <p class="mb-1"><strong>Оборудование:</strong> <?= e($h['equipment']) ?></p>
                        <p class="mb-3"><strong>Правила:</strong> <?= e($h['rules']) ?></p>
                        <a href="/booking.php?hall=<?= $h['id'] ?>" class="btn btn-warning w-100 rounded-pill fw-bold">Забронировать этот зал</a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#carousel" data-bs-slide="prev"><span class="carousel-control-prev-icon bg-dark rounded-circle p-3"></span></button>
      <button class="carousel-control-next" type="button" data-bs-target="#carousel" data-bs-slide="next"><span class="carousel-control-next-icon bg-dark rounded-circle p-3"></span></button>
    </div>
</div>

<!-- БЛОК ОТЗЫВОВ -->
<div class="bg-white py-5">
    <div class="container py-5">
        <h2 class="text-center fw-bold mb-5">Отзывы наших клиентов</h2>
        <div class="row g-4">
            <?php if(!$reviews): ?>
                <div class="col-12 text-center text-muted">
                    <p>Пока нет одобренных отзывов. Станьте первым!</p>
                </div>
            <?php endif; ?>
            
            <?php foreach($reviews as $rev): ?>
            <div class="col-md-4">
                <div class="review-card shadow-sm">
                    <div class="review-stars">
                        <?= str_repeat('★', $rev['rating']) . str_repeat('☆', 5 - $rev['rating']) ?>
                    </div>
                    <p class="text-secondary fst-italic mb-4">"<?= e($rev['comment'] ?: 'Отличная студия, всё понравилось!') ?>"</p>
                    <div class="d-flex align-items-center">
                        <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold;">
                            <?= mb_substr($rev['full_name'], 0, 1) ?>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0"><?= e($rev['full_name']) ?></h6>
                            <small class="text-muted"><?= e($rev['hall_name']) ?></small>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- ПОДВАЛ -->
<footer class="bg-darker text-white py-5 mt-auto">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h4 class="fw-bold mb-3"><i class="bi bi-camera-reels-fill text-warning"></i> ContentLab</h4>
                <p class="text-secondary small">Пространство для твоего творчества. Мы предоставляем профессиональные залы для фото и видеосъёмок.</p>
            </div>
            <div class="col-md-4">
                <h5 class="fw-bold mb-3">Контакты</h5>
                <ul class="list-unstyled text-secondary small">
                    <li class="mb-2"><i class="bi bi-geo-alt-fill text-warning me-2"></i> г. Москва, ул. Студийная, 12</li>
                    <li class="mb-2"><i class="bi bi-telephone-fill text-warning me-2"></i> +7 (999) 123-45-67</li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5 class="fw-bold mb-3">Режим работы</h5>
                <ul class="list-unstyled text-secondary small">
                    <li class="mb-2">Пн - Вс</li>
                    <li class="mb-2">с 09:00 до 22:00</li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary mt-4">
        <p class="text-center text-secondary small mb-0">© <?= date('Y') ?> ContentLab. Все права защищены.</p>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>