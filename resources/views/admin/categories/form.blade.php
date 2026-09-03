@extends('layout')
@section('title', $category->exists ? 'Редактирование категории' : 'Новая категория')
@section('content')
<div class="mb-4"><a class="small" href="{{ route('admin.categories.index') }}">← Категории</a><h1 class="h2 mt-2">{{ $category->exists ? 'Редактирование категории' : 'Новая категория' }}</h1></div>
<form class="panel p-4" method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">@csrf @if($category->exists) @method('PUT') @endif<label class="form-label required" for="name">Название</label><input class="form-control" id="name" name="name" value="{{ old('name', $category->name) }}" required><div class="d-flex gap-2 mt-4"><button class="btn btn-primary">Сохранить</button><a class="btn btn-light" href="{{ route('admin.categories.index') }}">Отмена</a></div></form>
@endsection
