@extends('layout')
@section('title', $lesson->title)
@section('content')
<nav aria-label="Навигация" class="mb-3"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('my-courses.index') }}">Мои курсы</a></li><li class="breadcrumb-item"><a href="{{ route('my-courses.show', $course) }}">{{ $course->title }}</a></li><li class="breadcrumb-item active">{{ $lesson->title }}</li></ol></nav>
<div class="row g-4"><div class="col-md-8"><article class="panel p-4"><div class="d-flex justify-content-between gap-3 mb-3"><div><p class="text-secondary mb-1">Урок {{ $lesson->position }}</p><h1 class="h2 mb-0">{{ $lesson->title }}</h1></div>@if($isCompleted)<span class="badge text-bg-success align-self-start">Пройден</span>@endif</div>
@if($lesson->content_type === 'video' && $lesson->embedUrl())<iframe class="video-frame mb-4" src="{{ $lesson->embedUrl() }}" title="Видео урока" allowfullscreen></iframe>@endif
@if($lesson->content)<div class="lesson-content">{{ $lesson->content }}</div>@endif
</article>
@if($lesson->quizzes->isNotEmpty())<div class="panel p-4 mt-4"><h2 class="h4">Тесты к уроку</h2><div class="list-group list-group-flush">@foreach($lesson->quizzes as $quiz)<div class="list-group-item px-0 d-flex justify-content-between align-items-center"><div><strong>{{ $quiz->title }}</strong><div class="small text-secondary">Проходной балл: {{ $quiz->passing_score }}%</div></div><a class="btn btn-outline-primary" href="{{ route('my-courses.quizzes.take', [$course, $quiz]) }}">Пройти тест</a></div>@endforeach</div></div>@endif
</div><aside class="col-md-4"><div class="panel p-4 position-sticky" style="top:1rem"><h2 class="h5">Завершение урока</h2><p class="text-secondary">После изучения материала отметьте урок пройденным.</p>@if($isCompleted)<a class="btn btn-outline-primary w-100" href="{{ route('my-courses.show', $course) }}">К списку уроков</a>@else<form method="POST" action="{{ route('my-courses.lessons.complete', [$course, $lesson]) }}">@csrf<button class="btn btn-primary w-100" type="submit">Отметить пройденным</button></form>@endif</div></aside></div>
@endsection
