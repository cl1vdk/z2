<?php require_once 'config.php'; if(is_logged_in()) redirect('/dashboard.php'); ?>
<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Регистрация</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body { background: #f4f6f9; } .card { border-radius: 20px; border: none; box-shadow: 0 15px 30px rgba(0,0,0,0.1); }</style>
</head><body class="d-flex align-items-center" style="min-height: 100vh;">
<div class="container"><div class="row justify-content-center"><div class="col-md-5">
<div class="card p-5">
<h2 class="text-center fw-bold mb-4">Создать аккаунт</h2>
<form id="regForm">
<div class="mb-3"><label class="form-label fw-bold">Логин</label><input type="text" name="login" class="form-control form-control-lg bg-light" required placeholder="Минимум 6 символов"><small class="text-danger" data-err="login"></small></div>
<div class="mb-3"><label class="form-label fw-bold">Пароль</label><input type="password" name="password" class="form-control form-control-lg bg-light" required placeholder="Минимум 8 символов"><small class="text-danger" data-err="password"></small></div>
<div class="mb-3"><label class="form-label fw-bold">ФИО</label><input type="text" name="full_name" class="form-control form-control-lg bg-light" required><small class="text-danger" data-err="full_name"></small></div>
<div class="mb-3"><label class="form-label fw-bold">Телефон</label><input type="text" name="phone" id="phone" class="form-control form-control-lg bg-light" placeholder="+7(999)123-45-67" required><small class="text-danger" data-err="phone"></small></div>
<div class="mb-3"><label class="form-label fw-bold">Email</label><input type="email" name="email" class="form-control form-control-lg bg-light" required><small class="text-danger" data-err="email"></small></div>
<div class="form-check mb-4">
<input class="form-check-input" type="checkbox" name="consent" id="c1"><label class="form-check-label" for="c1">Я даю согласие на обработку персональных данных</label><small class="text-danger d-block" data-err="consent"></small>
</div>
<div class="text-danger mb-3" data-err="global"></div>
<button type="submit" class="btn btn-warning btn-lg w-100 rounded-pill fw-bold">Зарегистрироваться</button>
</form>
<p class="text-center mt-4 mb-0">Уже есть аккаунт? <a href="/login.php" class="text-warning text-decoration-none fw-bold">Войти</a></p>
</div></div></div></div>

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
document.getElementById('regForm').onsubmit = async function(e) { 
    e.preventDefault(); 
    let fd = new FormData(this); fd.append('action','register'); 
    let res = await fetch('/api.php',{method:'POST',body:fd}); 
    let data = await res.json(); 
    if(data.success) location.href='/login.php'; 
    else for(let k in data.errors) document.querySelector(`[data-err="${k}"]`).innerText = data.errors[k]; 
};
</script>
</body></html>