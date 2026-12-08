<?php require_once 'config.php'; if(!is_logged_in() || is_admin()) redirect('/'); 
$pdo = Database::getInstance();
$halls = $pdo->query('SELECT * FROM halls')->fetchAll(); 
$services = $pdo->query('SELECT * FROM services WHERE is_active = 1')->fetchAll();
$sel = $_GET['hall'] ?? 0; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8"><title>Бронирование</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .time-slot { display: inline-block; padding: 10px; margin: 3px; border-radius: 8px; font-weight: bold; cursor: pointer; width: 65px; text-align: center; transition: 0.2s; user-select: none; }
        .slot-free { background: #e8f5e9; color: #2e7d32; border: 1px solid #a5d6a7; }
        .slot-free:hover { background: #c8e6c9; transform: scale(1.05); }
        .slot-busy { background: #ffebee; color: #c62828; border: 1px solid #ef9a9a; cursor: not-allowed; text-decoration: line-through; opacity: 0.6; }
        .slot-selected { background: #ffc107 !important; color: #000 !important; border-color: #ffb300 !important; box-shadow: 0 4px 10px rgba(255,193,7,0.4); }
    </style>
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-lg p-4 mx-auto" style="max-width: 900px;">
        <h2 class="fw-bold mb-4">Новая заявка</h2>
        <form id="bookForm">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Зал</label>
                    <select name="hall_id" id="hall_id" class="form-select" required>
                        <?php foreach($halls as $h): ?><option value="<?= $h['id'] ?>" <?= $sel==$h['id']?'selected':'' ?>><?= e($h['name']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Дата</label>
                    <input type="date" name="date" id="date" class="form-control" required min="<?= date('Y-m-d') ?>">
                </div>
            </div>
            
            <div class="mb-4 p-3 bg-white rounded border shadow-sm" id="scheduleContainer">
                <h6 class="fw-bold mb-3"><i class="bi bi-calendar-check text-warning"></i> Выберите время начала</h6>
                <div id="scheduleGrid" class="text-center">
                    <p class="text-muted small">Выберите зал и дату, чтобы увидеть свободные часы</p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Выбранное время</label>
                    <input type="time" name="start_time" id="start_time" class="form-control bg-light" required readonly>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Длительность (часов)</label>
                    <input type="number" name="duration" id="duration" class="form-control bg-light" min="1" max="12" value="2" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label>Дополнительные услуги</label>
                <?php foreach($services as $s): ?>
                <div class="form-check">
                    <input class="form-check-input service-checkbox" type="checkbox" name="services[]" value="<?= $s['id'] ?>" data-price="<?= $s['price'] ?>">
                    <label class="form-check-label"><?= e($s['name']) ?> (+<?= $s['price'] ?> ₽)</label>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="mb-3">
                <label>Промокод</label>
                <input type="text" name="promocode" id="promocode" class="form-control" placeholder="Введите промокод">
            </div>
            
            <div class="alert alert-info fw-bold fs-4 mt-4">
                Итого: <span id="totalPrice">0</span> ₽
            </div>
            
            <button type="submit" class="btn btn-warning w-100 rounded-pill fw-bold py-3 fs-5">Отправить заявку</button>
        </form>
    </div>
</div>

<script>
const hallSelect = document.getElementById('hall_id');
const dateInput = document.getElementById('date');
const durationInput = document.getElementById('duration');
const startTimeInput = document.getElementById('start_time');
const scheduleGrid = document.getElementById('scheduleGrid');
const services = document.querySelectorAll('.service-checkbox');
const totalDisplay = document.getElementById('totalPrice');

async function loadSchedule() {
    if(!dateInput.value || !hallSelect.value) return;
    scheduleGrid.innerHTML = '<div class="spinner-border text-warning spinner-border-sm"></div> Загрузка...';
    
    let fd = new FormData();
    fd.append('action', 'get_schedule');
    fd.append('hall_id', hallSelect.value);
    fd.append('date', dateInput.value);
    
    let res = await fetch('/api.php', { method: 'POST', body: fd });
    let data = await res.json();
    
    if(data.success) {
        scheduleGrid.innerHTML = '';
        for(let i = 9; i <= 21; i++) {
            let timeStr = i.toString().padStart(2, '0') + ':00';
            let isBusy = data.booked.includes(i);
            
            let div = document.createElement('div');
            div.className = `time-slot ${isBusy ? 'slot-busy' : 'slot-free'}`;
            div.innerText = timeStr;
            
            if(!isBusy) {
                div.onclick = () => {
                    document.querySelectorAll('.time-slot').forEach(el => el.classList.remove('slot-selected'));
                    div.classList.add('slot-selected');
                    startTimeInput.value = timeStr;
                    calculatePrice();
                };
            }
            scheduleGrid.appendChild(div);
        }
    }
}

async function calculatePrice() {
    if(!dateInput.value || !startTimeInput.value) return;
    let fd = new FormData();
    fd.append('action', 'calculate_price');
    fd.append('hall_id', hallSelect.value);
    fd.append('date', dateInput.value);
    fd.append('duration', durationInput.value);
    fd.append('promocode', document.getElementById('promocode').value);
    services.forEach(s => { if(s.checked) fd.append('services[]', s.value); });
    
    let res = await fetch('/api.php', { method: 'POST', body: fd });
    let data = await res.json();
    if(data.success) totalDisplay.innerText = data.price;
}

hallSelect.addEventListener('change', () => { loadSchedule(); calculatePrice(); });
dateInput.addEventListener('change', () => { loadSchedule(); calculatePrice(); });
durationInput.addEventListener('input', calculatePrice);
document.getElementById('promocode').addEventListener('input', calculatePrice);
services.forEach(s => s.addEventListener('change', calculatePrice));

document.getElementById('bookForm').onsubmit = async function(e) {
    e.preventDefault();
    if(!startTimeInput.value) { alert('Пожалуйста, выберите время начала в календаре'); return; }
    
    let fd = new FormData(this); fd.append('action', 'booking');
    let btn = this.querySelector('button[type="submit"]'); btn.disabled = true; btn.innerText = 'Отправка...';
    
    let res = await fetch('/api.php', { method: 'POST', body: fd });
    let data = await res.json();
    if(data.success) location.href = data.redirect;
    else { alert(data.message); btn.disabled = false; btn.innerText = 'Отправить заявку'; }
};
</script>
</body>
</html>