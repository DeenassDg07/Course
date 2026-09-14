@extends('layout')
@section('title', $course->title)
@section('content')
<div class="row g-4">
    <div class="col-md-8">
        <div class="panel overflow-hidden">
            @if($course->cover_image)<img class="w-100" style="max-height:360px;object-fit:cover" src="{{ asset('storage/'.$course->cover_image) }}" alt="Обложка курса {{ $course->title }}">@endif
            <div class="p-4"><div class="d-flex gap-2 flex-wrap mb-3"><span class="badge text-bg-{{ ['beginner'=>'success','intermediate'=>'warning','advanced'=>'danger'][$course->difficulty] }}">{{ ['beginner'=>'Начальный','intermediate'=>'Средний','advanced'=>'Продвинутый'][$course->difficulty] }}</span><span class="badge text-bg-light">{{ $course->category->name }}</span></div><h1 class="h2">{{ $course->title }}</h1><p class="text-secondary">Автор: {{ $course->instructor->name }} · Рейтинг: {{ $course->ratings_count ? number_format($course->ratings_avg_rating, 1) : 'нет оценок' }} @if($course->ratings_count) ({{ $course->ratings_count }}) @endif</p><div class="lesson-content">{{ $course->description }}</div></div>
        </div>
        <div class="panel p-4 mt-4"><h2 class="h4 mb-3">Программа курса</h2>
            <div class="accordion" id="lessonsAccordion">@forelse($course->lessons as $lesson)<div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#lesson{{ $lesson->id }}"><span class="me-2">{{ $lesson->position }}.</span>{{ $lesson->title }}</button></h3><div id="lesson{{ $lesson->id }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" data-bs-parent="#lessonsAccordion"><div class="accordion-body"><span class="badge text-bg-light">{{ $lesson->content_type === 'video' ? 'Видео' : 'Текст' }}</span>@if($lesson->quizzes->isNotEmpty())<span class="badge text-bg-primary">Тестов: {{ $lesson->quizzes->count() }}</span>@endif<p class="text-secondary mt-2 mb-0">Содержимое доступно после записи на курс.</p></div></div></div>@empty<p class="text-secondary mb-0">Программа пока формируется.</p>@endforelse</div>
        </div>
    </div>
    <aside class="col-md-4"><div class="panel p-4 position-sticky" style="top:1rem"><h2 class="h5">Начать обучение</h2><p class="text-secondary">{{ $course->lessons->count() }} уроков · доступ после записи</p>
        @auth
            @if($course->isEnrolledBy(auth()->user()))<a class="btn btn-primary w-100" href="{{ route('my-courses.show', $course) }}">Продолжить курс</a>@if($course->progressFor(auth()->user()) === 100)<form class="mt-3" method="POST" action="{{ route('courses.rate', $course) }}">@csrf<label class="form-label" for="rating">Оцените курс</label><div class="input-group"><select class="form-select" id="rating" name="rating"><option value="5">5 — отлично</option><option value="4">4 — хорошо</option><option value="3">3 — нормально</option><option value="2">2 — слабо</option><option value="1">1 — плохо</option></select><button class="btn btn-outline-primary">Оценить</button></div></form>@endif
            @elseif(auth()->user()->isStudent())<form method="POST" action="{{ route('courses.enroll', $course) }}">@csrf<button class="btn btn-primary w-100" type="submit">Записаться</button></form>
            @else<p class="alert alert-info mb-0">Записываться на курсы могут студенты.</p>@endif
        @else<a class="btn btn-primary w-100" href="{{ route('login') }}">Войти и записаться</a>@endauth
    </div></aside>
</div>
@endsection
