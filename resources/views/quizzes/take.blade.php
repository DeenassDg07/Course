@extends('layout')
@section('title', $quiz->title)
@section('content')
<nav aria-label="Навигация" class="mb-3"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('my-courses.show', $course) }}">{{ $course->title }}</a></li><li class="breadcrumb-item active">{{ $quiz->title }}</li></ol></nav>
<div class="panel p-4"><div class="d-flex flex-column flex-md-row justify-content-between gap-2 mb-4"><div><p class="text-secondary mb-1">Тест</p><h1 class="h2 mb-0">{{ $quiz->title }}</h1></div><div class="text-md-end"><span class="badge text-bg-light">Вопросов: {{ $quiz->questions->count() }}</span><span class="badge text-bg-primary">Проходной балл: {{ $quiz->passing_score }}%</span></div></div>
@if($quiz->questions->isEmpty())<div class="alert alert-info mb-0">В тесте пока нет вопросов.</div>@else
<form method="POST" action="{{ route('my-courses.quizzes.submit', [$course, $quiz]) }}">@csrf
@foreach($quiz->questions as $question)<fieldset class="mb-4 pb-4 border-bottom"><legend class="h5">{{ $loop->iteration }}. {{ $question->question }}</legend><p class="small text-secondary">Можно выбрать один или несколько вариантов.</p>@foreach($question->answers as $answer)<div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="answers[{{ $question->id }}][]" value="{{ $answer->id }}" id="answer{{ $answer->id }}"><label class="form-check-label" for="answer{{ $answer->id }}">{{ $answer->answer_text }}</label></div>@endforeach</fieldset>@endforeach
<button class="btn btn-primary" type="submit">Отправить ответы</button><a class="btn btn-link" href="{{ route('my-courses.show', $course) }}">Вернуться к курсу</a></form>@endif</div>
@endsection
