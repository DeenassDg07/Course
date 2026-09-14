<!doctype html>
<html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Регистрация</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{font-family:Arial,sans-serif;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);min-height:100vh;display:grid;place-items:center;padding:2rem 0}.auth-card{background:#fff;padding:40px;border-radius:10px;box-shadow:0 10px 30px rgba(0,0,0,.1);width:min(460px,calc(100% - 2rem))}.btn-primary{--bs-btn-bg:#667eea;--bs-btn-border-color:#667eea;--bs-btn-hover-bg:#5a67d8;--bs-btn-hover-border-color:#5a67d8}a{color:#667eea}</style></head>
<body><div class="auth-card"><h1 class="h3 text-center mb-4">Регистрация</h1>
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0 ps-3">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form method="POST" action="{{ route('register') }}">@csrf
<div class="mb-3"><label class="form-label" for="name">Имя</label><input class="form-control" id="name" name="name" value="{{ old('name') }}" required autofocus></div>
<div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control" type="email" id="email" name="email" value="{{ old('email') }}" required></div>
<div class="mb-3"><label class="form-label" for="login">Логин</label><input class="form-control" id="login" name="login" value="{{ old('login') }}" required></div>
<div class="row"><div class="col-sm-6 mb-3"><label class="form-label" for="password">Пароль</label><input class="form-control" type="password" id="password" name="password" required></div><div class="col-sm-6 mb-4"><label class="form-label" for="password_confirmation">Повтор пароля</label><input class="form-control" type="password" id="password_confirmation" name="password_confirmation" required></div></div>
<button class="btn btn-primary w-100" type="submit">Зарегистрироваться</button></form>
<p class="text-center text-secondary mt-3 mb-0">Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a></p></div></body></html>
