<?php 
require_once 'config.php'; 
if(!is_logged_in() || is_admin()) redirect('/');

$pdo = Database::getInstance();
$userId = $_SESSION['user_id'];
$userObj = new User();
$notifs = $userObj->getUnreadNotifications();

$stmt = $pdo->prepare('SELECT b.*, h.name as hall, h.image_url, r.id as review_id FROM bookings b JOIN halls h ON b.hall_id = h.id LEFT JOIN reviews r ON r.booking_id = b.id WHERE b.user_id = ? ORDER BY b.start_datetime DESC');
$stmt->execute([$userId]); 
$bookings = $stmt->fetchAll();

$stmt = $pdo->prepare('SELECT r.*, h.name as hall FROM reviews r JOIN bookings b ON r.booking_id = b.id JOIN halls h ON b.hall_id = h.id WHERE b.user_id = ? ORDER BY r.created_at DESC');
$stmt->execute([$userId]); 
$reviews = $stmt->fetchAll();

$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$userId]); 
$profile = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Личный кабинет | ContentLab</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Montserrat', sans-serif; background-color: #f4f7f6; }
        .navbar { background: rgba(33, 37, 41, 0.95); backdrop-filter: blur(10px); }
        .booking-card { border: none; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .nav-pills .nav-link.active { background-color: #ffc107; color: #000; font-weight: bold; }
        .nav-pills .nav-link { color: #333; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/"><i class="bi bi-camera-reels-fill text-warning"></i> ContentLab</a>
    <div class="ms-auto d-flex align-items-center gap-2">
        <!-- КОЛОКОЛЬЧИК -->
        <div class="dropdown me-2">
            <button class="btn btn-outline-light position-relative rounded-circle p-2" data-bs-toggle="dropdown">
                <i class="bi bi-bell fs-5"></i>
                <?php if(count($notifs) > 0): ?><span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?= count($notifs) ?></span><?php endif; ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4" style="width: 300px;">
                <li><h6 class="dropdown-header fw-bold">Уведомления</h6></li>
                <?php if(empty($notifs)): ?><li><span class="dropdown-item text-muted small">Нет новых уведомлений</span></li>
                <?php else: foreach($notifs as $n): ?><li><span class="dropdown-item small text-wrap"><?= e($n['message']) ?><br><small class="text-muted"><?= date('d.m H:i', strtotime($n['created_at'])) ?></small></span></li><?php endforeach; endif; ?>
            </ul>
        </div>
        <a href="/api.php?action=logout" class="btn btn-outline-danger rounded-pill px-3">Выйти</a>
    </div>
  </div>
</nav>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <h2 class="fw-bold mb-0">Привет, <?= e($_SESSION['name'] ?? 'Пользователь') ?>! 👋</h2>
        <a href="/booking.php" class="btn btn-warning rounded-pill px-4 py-2 shadow-sm fw-bold"><i class="bi bi-plus-lg"></i> Создать заявку</a>
    </div>

    <ul class="nav nav-pills mb-4 gap-2">
      <li class="nav-item"><button class="nav-link active rounded-pill px-4" data-bs-toggle="pill" data-bs-target="#pills-bookings">Мои заявки</button></li>
      <li class="nav-item"><button class="nav-link rounded-pill px-4" data-bs-toggle="pill" data-bs-target="#pills-reviews">Мои отзывы</button></li>
      <li class="nav-item"><button class="nav-link rounded-pill px-4" data-bs-toggle="pill" data-bs-target="#pills-profile">Профиль</button></li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="pills-bookings">
            <?php if(!$bookings): ?><div class="alert alert-info">У вас пока нет заявок. <a href="/booking.php">Создать?</a></div>
            <?php else: ?><div class="row g-4">
                <?php foreach($bookings as $b): ?>
                    <div class="col-md-6 col-lg-4"><div class="booking-card card h-100 bg-white">
                        <?php if(!empty($b['image_url'])): ?><img src="<?= e($b['image_url']) ?>" class="card-img-top" style="height: 160px; object-fit: cover; border-radius: 15px 15px 0 0;" alt=""><?php endif; ?>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between mb-2">
                                <h5 class="fw-bold mb-0"><?= e($b['hall']) ?></h5>
                                <?php $colors = ['new'=>'secondary','assigned'=>'primary','completed'=>'success','cancelled'=>'danger']; $labels = ['new'=>'На рассмотрении','assigned'=>'Назначена','completed'=>'Завершено','cancelled'=>'Отменено']; ?>
                                <span class="badge bg-<?= $colors[$b['status']] ?> rounded-pill"><?= $labels[$b['status']] ?></span>
                            </div>
                            <p class="small text-muted mb-1"><i class="bi bi-calendar-event me-2"></i><?= date('d.m.Y H:i', strtotime($b['start_datetime'])) ?> (<?= $b['duration_hours'] ?> ч.)</p>
                            <p class="small text-muted mb-3"><i class="bi bi-wallet2 me-2"></i>Сумма: <?= number_format($b['total_price'], 0, '', ' ') ?> ₽</p>
                            <?php if($b['status'] === 'new'): ?><button class="btn btn-outline-danger btn-sm w-100 rounded-pill" onclick="cancelBooking(<?= $b['id'] ?>)">Отменить заявку</button><?php endif; ?>
                            <?php if($b['status'] === 'completed' && !$b['review_id']): ?><button class="btn btn-warning btn-sm w-100 rounded-pill mt-2" onclick="openReviewModal(<?= $b['id'] ?>)">Оставить отзыв</button><?php endif; ?>
                        </div>
                    </div></div>
                <?php endforeach; ?>
            </div><?php endif; ?>
        </div>

        <div class="tab-pane fade" id="pills-reviews">
            <?php if(!$reviews): ?><div class="alert alert-info">Вы еще не оставляли отзывов.</div>
            <?php else: ?><div class="row g-4">
                <?php foreach($reviews as $r): ?>
                    <div class="col-md-6"><div class="card border-0 shadow-sm rounded-4 p-4">
                        <div class="d-flex justify-content-between mb-2"><h6 class="fw-bold"><?= e($r['hall']) ?></h6><span class="text-warning"><?= str_repeat('★', $r['rating']) ?></span></div>
                        <p class="text-muted fst-italic">"<?= e($r['comment']) ?>"</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <small class="text-<?= $r['is_approved'] ? 'success' : 'secondary' ?>"><?= $r['is_approved'] ? 'Опубликован' : 'На модерации' ?></small>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteReview(<?= $r['id'] ?>)"><i class="bi bi-trash"></i></button>
                        </div>
                    </div></div>
                <?php endforeach; ?>
            </div><?php endif; ?>
        </div>

        <div class="tab-pane fade" id="pills-profile">
            <div class="row g-4">
                <div class="col-md-6"><div class="card border-0 shadow-sm rounded-4 p-4">
                    <h5 class="fw-bold mb-3">Контактные данные</h5>
                    <form id="profileForm">
                        <div class="mb-3"><label>ФИО (нельзя изменить)</label><input type="text" class="form-control bg-light" value="<?= e($profile['full_name']) ?>" disabled></div>
                        <div class="mb-3"><label>Телефон</label><input type="text" name="phone" id="phone" class="form-control" value="<?= e($profile['phone']) ?>" required></div>
                        <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" value="<?= e($profile['email']) ?>" required></div>
                        <button type="submit" class="btn btn-warning w-100 rounded-pill fw-bold">Сохранить</button>
                    </form>
                </div></div>
                <div class="col-md-6"><div class="card border-0 shadow-sm rounded-4 p-4">
                    <h5 class="fw-bold mb-3">Смена пароля</h5>
                    <form id="passwordForm">
                        <div class="mb-3"><label>Старый пароль</label><input type="password" name="old_password" class="form-control" required></div>
                        <div class="mb-3"><label>Новый пароль</label><input type="password" name="new_password" class="form-control" required minlength="8"></div>
                        <button type="submit" class="btn btn-dark w-100 rounded-pill fw-bold">Изменить пароль</button>
                    </form>
                </div></div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="reviewModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content border-0 shadow-lg rounded-4">
  <div class="modal-header border-0 pb-0"><h5 class="modal-title fw-bold">Оцените съёмку</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body">
    <input type="hidden" id="reviewBookingId">
    <div class="mb-3"><label>Оценка</label><select class="form-select" id="reviewRating"><option value="5">⭐⭐⭐⭐⭐ Отлично</option><option value="4">⭐⭐⭐⭐ Хорошо</option><option value="3">⭐⭐⭐ Нормально</option><option value="2">⭐⭐ Плохо</option><option value="1">⭐ Ужасно</option></select></div>
    <div class="mb-3"><label>Комментарий</label><textarea class="form-control" id="reviewComment" rows="3"></textarea></div>
  </div>
  <div class="modal-footer border-0 pt-0"><button class="btn btn-warning w-100 rounded-pill fw-bold" onclick="submitReview()">Отправить</button></div>
</div></div></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('phone').addEventListener('input', function(e) {
    let v = e.target.value.replace(/\D/g,'').slice(0,11);
    if (v[0] !== '7') v = '7' + v.replace(/^7/,'');
    let out = '+7';
    if (v.length > 1) out += '(' + v.slice(1,4);
    if (v.length >= 5) out += ')' + v.slice(4,7);
    if (v.length >= 8) out += '-' + v.slice(7,9);
    if (v.length >= 10) out += '-' + v.slice(9,11);
    e.target.value = out;
});
document.getElementById('profileForm').onsubmit = async function(e) {
    e.preventDefault(); let fd = new FormData(this); fd.append('action', 'update_profile');
    let res = await fetch('/api.php', {method:'POST', body: fd}); let data = await res.json(); alert(data.message);
};
document.getElementById('passwordForm').onsubmit = async function(e) {
    e.preventDefault(); let fd = new FormData(this); fd.append('action', 'change_password');
    let res = await fetch('/api.php', {method:'POST', body: fd}); let data = await res.json(); alert(data.message); if(data.success) this.reset();
};
async function cancelBooking(id) {
    if(!confirm('Вы уверены?')) return;
    let fd = new FormData(); fd.append('action', 'cancel_booking'); fd.append('id', id);
    let res = await fetch('/api.php', {method:'POST', body: fd}); let data = await res.json();
    if(data.success) location.reload(); else alert(data.message);
}
let reviewModal;
function openReviewModal(id) {
    document.getElementById('reviewBookingId').value = id;
    if(!reviewModal) reviewModal = new bootstrap.Modal(document.getElementById('reviewModal')); reviewModal.show();
}
async function submitReview() {
    let fd = new FormData(); fd.append('action', 'review'); fd.append('booking_id', document.getElementById('reviewBookingId').value); fd.append('rating', document.getElementById('reviewRating').value); fd.append('comment', document.getElementById('reviewComment').value);
    let res = await fetch('/api.php', {method:'POST', body: fd}); let data = await res.json();
    if(data.success) location.reload(); else alert(data.message);
}
async function deleteReview(id) {
    if(!confirm('Удалить отзыв?')) return;
    let fd = new FormData(); fd.append('action', 'delete_review'); fd.append('id', id);
    let res = await fetch('/api.php', {method:'POST', body: fd}); let data = await res.json(); if(data.success) location.reload();
}
</script>
</body>
</html>