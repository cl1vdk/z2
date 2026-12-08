<?php require_once 'config.php'; if(!is_admin()) redirect('/login.php');
$pdo = Database::getInstance();

// Добавление нового зала (обработка формы)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_hall'])) {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = (float)$_POST['price_per_hour'];
    $img = $_POST['image_url'];
    
    $stmt = $pdo->prepare("INSERT INTO halls (name, description, price_per_hour, image_url, area_sqm, ceiling_height) VALUES (?,?,?,?,50,3.0)");
    $stmt->execute([$name, $desc, $price, $img]);
    redirect('/admin.php?success=1');
}

// Статистика
$total = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$new = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status='new'")->fetchColumn();
$revenue = $pdo->query("SELECT SUM(total_price) FROM bookings WHERE status IN ('assigned', 'completed')")->fetchColumn();

$rows = $pdo->query('SELECT b.*, u.full_name, u.phone, h.name as hall FROM bookings b JOIN users u ON u.id=b.user_id JOIN halls h ON h.id=b.hall_id ORDER BY b.created_at DESC')->fetchAll(); 

// Отзывы на модерации
$pendingReviews = $pdo->query("SELECT r.*, u.full_name, h.name as hall FROM reviews r JOIN bookings b ON r.booking_id = b.id JOIN users u ON b.user_id = u.id JOIN halls h ON b.hall_id = h.id WHERE r.is_approved = 0")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Админ-панель | ContentLab</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .kpi-card { border-left: 5px solid #ffc107; border-radius: 10px; }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0"><i class="bi bi-shield-lock-fill text-warning"></i> Панель администратора</h2>
        <a href="/api.php?action=logout" class="btn btn-outline-danger rounded-pill px-3">Выйти</a>
    </div>

    <?php if(isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">Зал успешно добавлен! <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

    <!-- KPI КАРТОЧКИ -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3"><div class="card kpi-card shadow-sm p-3"><h6 class="text-muted text-uppercase small">Всего заявок</h6><h3 class="fw-bold mb-0"><?= $total ?></h3></div></div>
        <div class="col-6 col-md-3"><div class="card kpi-card shadow-sm p-3"><h6 class="text-muted text-uppercase small">Новые</h6><h3 class="fw-bold text-warning mb-0"><?= $new ?></h3></div></div>
        <div class="col-6 col-md-3"><div class="card kpi-card shadow-sm p-3"><h6 class="text-muted text-uppercase small">Выручка</h6><h3 class="fw-bold text-success mb-0"><?= number_format($revenue ?? 0, 0, '', ' ') ?> ₽</h3></div></div>
        <div class="col-6 col-md-3"><div class="card kpi-card shadow-sm p-3"><h6 class="text-muted text-uppercase small">Отзывов на модерации</h6><h3 class="fw-bold text-danger mb-0"><?= count($pendingReviews) ?></h3></div></div>
    </div>

    <!-- ВКЛАДКИ АДМИНКИ -->
    <ul class="nav nav-tabs mb-4" id="adminTabs" role="tablist">
        <li class="nav-item"><button class="nav-link active fw-bold" data-bs-toggle="tab" data-bs-target="#tab-bookings">Заявки</button></li>
        <li class="nav-item"><button class="nav-link fw-bold" data-bs-toggle="tab" data-bs-target="#tab-halls">Залы</button></li>
        <li class="nav-item"><button class="nav-link fw-bold" data-bs-toggle="tab" data-bs-target="#tab-reviews">Отзывы</button></li>
    </ul>

    <div class="tab-content">
        <!-- ЗАЯВКИ -->
        <div class="tab-pane fade show active" id="tab-bookings">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light"><tr><th class="ps-4">Клиент</th><th>Зал</th><th>Дата</th><th>Сумма</th><th>Статус</th></tr></thead>
                        <tbody>
                        <?php foreach($rows as $r): ?>
                        <tr>
                            <td class="ps-4"><div class="fw-bold"><?= e($r['full_name']) ?></div><div class="small text-muted"><?= e($r['phone']) ?></div></td>
                            <td><?= e($r['hall']) ?></td>
                            <td><?= date('d.m.Y H:i', strtotime($r['start_datetime'])) ?> (<?= $r['duration_hours'] ?>ч)</td>
                            <td class="fw-bold"><?= number_format($r['total_price'], 0, '', ' ') ?> ₽</td>
                            <td>
                                <select class="form-select form-select-sm border-0 bg-light" onchange="changeStatus(<?= $r['id'] ?>, this.value)">
                                    <option value="new" <?= $r['status']==='new'?'selected':'' ?>>Новая</option>
                                    <option value="assigned" <?= $r['status']==='assigned'?'selected':'' ?>>Назначена</option>
                                    <option value="completed" <?= $r['status']==='completed'?'selected':'' ?>>Завершено</option>
                                    <option value="cancelled" <?= $r['status']==='cancelled'?'selected':'' ?>>Отменено</option>
                                </select>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ЗАЛЫ -->
        <div class="tab-pane fade" id="tab-halls">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card shadow-sm border-0 rounded-3 p-4">
                        <h5 class="fw-bold mb-3">Добавить зал</h5>
                        <form method="POST">
                            <input type="hidden" name="add_hall" value="1">
                            <div class="mb-3"><label>Название</label><input type="text" name="name" class="form-control" required></div>
                            <div class="mb-3"><label>Описание</label><textarea name="description" class="form-control" rows="2" required></textarea></div>
                            <div class="mb-3"><label>Цена за час (₽)</label><input type="number" name="price_per_hour" class="form-control" required></div>
                            <div class="mb-3"><label>Ссылка на картинку</label><input type="url" name="image_url" class="form-control" placeholder="https://..." required></div>
                            <button type="submit" class="btn btn-warning w-100 rounded-pill fw-bold">Добавить</button>
                        </form>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="row g-3">
                        <?php foreach($pdo->query('SELECT * FROM halls')->fetchAll() as $h): ?>
                        <div class="col-md-6">
                            <div class="card shadow-sm border-0 h-100">
                                <img src="<?= e($h['image_url']) ?>" class="card-img-top" style="height:120px; object-fit:cover;">
                                <div class="card-body">
                                    <h6 class="fw-bold mb-1"><?= e($h['name']) ?></h6>
                                    <p class="small text-muted mb-0"><?= $h['price_per_hour'] ?> ₽/час</p>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- ОТЗЫВЫ -->
        <div class="tab-pane fade" id="tab-reviews">
            <?php if(!$pendingReviews): ?><div class="alert alert-info">Нет отзывов на модерации.</div><?php endif; ?>
            <div class="row g-3">
                <?php foreach($pendingReviews as $r): ?>
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 rounded-3 p-3">
                        <div class="d-flex justify-content-between mb-2">
                            <h6 class="fw-bold"><?= e($r['full_name']) ?> (<?= e($r['hall']) ?>)</h6>
                            <span class="text-warning"><?= str_repeat('★', $r['rating']) ?></span>
                        </div>
                        <p class="fst-italic text-muted small">"<?= e($r['comment']) ?>"</p>
                        <button class="btn btn-sm btn-success w-100 rounded-pill" onclick="approveReview(<?= $r['id'] ?>)">Одобрить и опубликовать</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
async function changeStatus(id, status) {
    let fd = new FormData(); fd.append('action','change_status'); fd.append('id', id); fd.append('status', status);
    await fetch('/api.php',{method:'POST',body:fd});
    let sel = event.target;
    sel.classList.add('bg-success', 'text-white');
    setTimeout(() => sel.classList.remove('bg-success', 'text-white'), 500);
}
async function approveReview(id) {
    let fd = new FormData(); fd.append('action','approve_review'); fd.append('id', id);
    let res = await fetch('/api.php',{method:'POST',body:fd});
    let data = await res.json();
    if(data.success) location.reload();
}
</script>
</body>
</html>