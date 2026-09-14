<!doctype html>
<html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Вход</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{font-family:Arial,sans-serif;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);min-height:100vh;display:grid;place-items:center}.auth-card{background:#fff;padding:40px;border-radius:10px;box-shadow:0 10px 30px rgba(0,0,0,.1);width:min(400px,calc(100% - 2rem))}.btn-primary{--bs-btn-bg:#667eea;--bs-btn-border-color:#667eea;--bs-btn-hover-bg:#5a67d8;--bs-btn-hover-border-color:#5a67d8}a{color:#667eea}</style></head>
<body><div class="auth-card"><h1 class="h3 text-center mb-4">Вход в систему</h1>
@if($errors->any())<div class="alert alert-danger py-2">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('login') }}">@csrf
<div class="mb-3"><label class="form-label" for="login">Логин или email</label><input class="form-control" id="login" name="login" value="{{ old('login') }}" required autofocus></div>
<div class="mb-4"><label class="form-label" for="password">Пароль</label><input class="form-control" type="password" id="password" name="password" required></div>
<button class="btn btn-primary w-100" type="submit">Войти</button></form>
<p class="text-center text-secondary mt-3 mb-0">Нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a></p>
<p class="text-center mt-2 mb-0"><a href="{{ route('courses.index') }}">Вернуться в каталог</a></p></div></body></html>
