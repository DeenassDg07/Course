@extends('layout')
@section('title', $quiz->exists ? 'Редактирование теста' : 'Новый тест')
@section('content')
<div class="mb-4"><a class="small" href="{{ route('instructor.lessons.quizzes.index', $lesson) }}">← Тесты урока</a><h1 class="h2 mt-2 mb-1">{{ $quiz->exists ? 'Редактирование теста' : 'Новый тест' }}</h1><p class="text-secondary mb-0">{{ $lesson->title }}</p></div>
<form class="panel p-4" method="POST" action="{{ $quiz->exists ? route('instructor.lessons.quizzes.update', [$lesson, $quiz]) : route('instructor.lessons.quizzes.store', $lesson) }}">@csrf @if($quiz->exists) @method('PUT') @endif
<div class="row g-3"><div class="col-md-9"><label class="form-label required" for="title">Название теста</label><input class="form-control" id="title" name="title" value="{{ old('title', $quiz->title) }}" required></div><div class="col-md-3"><label class="form-label required" for="passing_score">Проходной балл, %</label><input class="form-control" type="number" min="1" max="100" id="passing_score" name="passing_score" value="{{ old('passing_score', $quiz->passing_score ?: 70) }}" required></div></div>
<div class="d-flex gap-2 mt-4"><button class="btn btn-primary">Сохранить тест</button>@if($quiz->exists)<a class="btn btn-outline-primary" href="{{ route('instructor.quizzes.questions.index', $quiz) }}">Вопросы</a>@endif<a class="btn btn-light" href="{{ route('instructor.lessons.quizzes.index', $lesson) }}">Отмена</a></div></form>
@endsection
