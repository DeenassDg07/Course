@extends('layout')
@section('title', 'Профиль')
@section('content')
<div class="row justify-content-center"><div class="col-lg-7"><div class="mb-4"><h1 class="h2 mb-1">Профиль</h1><p class="text-secondary mb-0">Личные данные и изображение профиля.</p></div>
<form class="panel p-4" method="POST" enctype="multipart/form-data" action="{{ route('profile.update') }}">@csrf @method('PATCH')
@if($user->avatar)<img class="rounded-circle mb-3" src="{{ asset('storage/'.$user->avatar) }}" alt="Аватар" width="84" height="84" style="object-fit:cover">@endif
<div class="row g-3"><div class="col-md-6"><label class="form-label required" for="name">Имя</label><input class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required></div><div class="col-md-6"><label class="form-label required" for="login">Логин</label><input class="form-control" id="login" name="login" value="{{ old('login', $user->login) }}" required></div><div class="col-12"><label class="form-label required" for="email">Email</label><input class="form-control" type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required></div><div class="col-12"><label class="form-label" for="avatar">Аватар</label><input class="form-control" type="file" accept="image/*" id="avatar" name="avatar"><div class="form-text">JPG, PNG или WebP, до 2 МБ.</div></div></div><button class="btn btn-primary mt-4">Сохранить изменения</button></form></div></div>
@endsection
