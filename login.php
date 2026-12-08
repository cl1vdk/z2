<?php require_once 'config.php'; if(is_logged_in()) redirect(is_admin()?'/admin.php':'/dashboard.php'); ?>
<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Вход</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="/assets/style.css"></head><body class="bg-light">
<div class="container mt-5"><div class="row justify-content-center"><div class="col-md-4">
<div class="card shadow border-0 rounded-4 p-4"><h2 class="text-center fw-bold mb-4">Вход</h2>
<form id="logForm">
<div class="mb-3"><label class="form-label">Логин</label><input type="text" name="login" class="form-control" required></div>
<div class="mb-4"><label class="form-label">Пароль</label><input type="password" name="password" class="form-control" required></div>
<div class="text-danger mb-3" data-err="global"></div>
<button type="submit" class="btn btn-warning w-100 rounded-pill fw-bold py-2">Войти</button>
</form>
<p class="text-center mt-3 mb-0 text-muted">Нет аккаунта? <a href="/register.php" class="text-warning text-decoration-none fw-bold">Регистрация</a></p>
</div></div></div></div>
<script>
document.getElementById('logForm').onsubmit = async function(e) { 
    e.preventDefault(); 
    let fd = new FormData(this); fd.append('action','login'); 
    let res = await fetch('/api.php',{method:'POST',body:fd}); 
    let data = await res.json(); 
    if(data.success) location.href=data.redirect; 
    else document.querySelector(`[data-err="global"]`).innerText = data.errors.global; 
};
</script>
</body></html>