@extends('layout')
@section('title', $course->title)
@section('content')
<div class="row g-4"><div class="col-md-8"><div class="panel p-4"><p class="text-secondary mb-1">Мой курс</p><h1 class="h2">{{ $course->title }}</h1><div class="d-flex justify-content-between small mb-1"><span>Общий прогресс</span><strong>{{ $course->progressFor(auth()->user()) }}%</strong></div><div class="progress"><div class="progress-bar" style="width:{{ $course->progressFor(auth()->user()) }}%"></div></div></div>
<div class="panel p-4 mt-4"><h2 class="h4 mb-3">Уроки</h2><div class="list-group list-group-flush">@forelse($course->lessons as $lesson)
@php($done = $completed->contains($lesson->id))
<div class="list-group-item px-0 py-3"><div class="d-flex justify-content-between gap-3"><div><div class="d-flex align-items-center gap-2"><span class="badge {{ $done ? 'text-bg-success' : 'text-bg-light' }}">{{ $done ? '✓' : $lesson->position }}</span><h3 class="h6 mb-0">{{ $lesson->title }}</h3></div><span class="small text-secondary">{{ $lesson->content_type === 'video' ? 'Видео' : 'Текстовый материал' }}</span></div><a class="btn btn-sm {{ $done ? 'btn-outline-primary' : 'btn-primary' }} align-self-center" href="{{ route('my-courses.lessons.show', [$course, $lesson]) }}">{{ $done ? 'Повторить' : 'Открыть' }}</a></div>
@if($lesson->quizzes->isNotEmpty())<div class="mt-2 ms-5">@foreach($lesson->quizzes as $quiz)<a class="small me-3" href="{{ route('my-courses.quizzes.take', [$course, $quiz]) }}">Тест: {{ $quiz->title }}</a>@endforeach</div>@endif</div>
@empty<p class="text-secondary">В курсе пока нет уроков.</p>@endforelse</div></div></div>
<aside class="col-md-4"><div class="panel p-4"><h2 class="h5">О курсе</h2><p class="text-secondary mb-2">Преподаватель</p><p class="fw-semibold">{{ $course->instructor->name }}</p><p class="text-secondary mb-2">Уроков</p><p class="fw-semibold mb-0">{{ $course->lessons->count() }}</p></div></aside></div>
@endsection
