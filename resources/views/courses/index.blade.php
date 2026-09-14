@extends('layout')
@section('title', 'Каталог курсов')
@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
    <div><h1 class="h2 mb-1">Каталог курсов</h1><p class="text-secondary mb-0">Выберите программу и начните обучение.</p></div>
</div>
<form class="panel p-3 mb-4" method="GET" action="{{ route('courses.index') }}">
    <div class="row g-3 align-items-end">
        <div class="col-lg-5"><label class="form-label" for="search">Поиск</label><input class="form-control" id="search" name="search" value="{{ request('search') }}" placeholder="Название или описание"></div>
        <div class="col-md-4 col-lg-3"><label class="form-label" for="category">Категория</label><select class="form-select" id="category" name="category"><option value="">Все категории</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>@endforeach</select></div>
        <div class="col-md-4 col-lg-2"><label class="form-label" for="difficulty">Уровень</label><select class="form-select" id="difficulty" name="difficulty"><option value="">Все уровни</option><option value="beginner" @selected(request('difficulty') === 'beginner')>Начальный</option><option value="intermediate" @selected(request('difficulty') === 'intermediate')>Средний</option><option value="advanced" @selected(request('difficulty') === 'advanced')>Продвинутый</option></select></div>
        <div class="col-md-4 col-lg-2 d-grid"><button class="btn btn-primary" type="submit">Найти</button></div>
    </div>
</form>
@if($courses->isEmpty())
    <div class="panel p-5 text-center"><h2 class="h5">Курсы не найдены</h2><p class="text-secondary mb-3">Измените параметры поиска или сбросьте фильтры.</p><a class="btn btn-outline-primary" href="{{ route('courses.index') }}">Сбросить фильтры</a></div>
@else
    <div class="row g-4">
        @foreach($courses as $course)
        <div class="col-md-6 col-lg-4"><article class="course-card d-flex flex-column">
            @if($course->cover_image)<img class="course-cover" src="{{ asset('storage/'.$course->cover_image) }}" alt="Обложка курса {{ $course->title }}">@else<div class="course-cover course-cover-placeholder">{{ mb_strtoupper(mb_substr($course->title, 0, 1)) }}</div>@endif
            <div class="p-3 d-flex flex-column flex-grow-1">
                <div class="d-flex justify-content-between gap-2 mb-2"><span class="badge text-bg-{{ ['beginner'=>'success','intermediate'=>'warning','advanced'=>'danger'][$course->difficulty] }}">{{ ['beginner'=>'Начальный','intermediate'=>'Средний','advanced'=>'Продвинутый'][$course->difficulty] }}</span><span class="small text-secondary">{{ $course->lessons_count }} уроков</span></div>
                <h2 class="h5">{{ $course->title }}</h2><p class="text-secondary small mb-2">{{ $course->category->name }} · {{ $course->instructor->name }}</p>
                <p class="text-secondary flex-grow-1">{{ str(strip_tags($course->description))->limit(120) }}</p>
                <a class="btn btn-primary w-100" href="{{ route('courses.show', $course) }}">Подробнее</a>
            </div>
        </article></div>
        @endforeach
    </div>
    <div class="mt-4">{{ $courses->links() }}</div>
@endif
@endsection
