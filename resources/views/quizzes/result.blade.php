@extends('layout')
@section('title', 'Результат теста')
@section('content')
<div class="panel p-4 text-center mb-4"><span class="badge text-bg-{{ $result->passed ? 'success' : 'danger' }} mb-2">{{ $result->passed ? 'Тест пройден' : 'Тест не пройден' }}</span><h1 class="display-5 fw-bold mb-1">{{ $result->score }}%</h1><p class="text-secondary">Проходной балл: {{ $quiz->passing_score }}%</p><div class="d-flex justify-content-center gap-2"><a class="btn btn-primary" href="{{ route('my-courses.show', $course) }}">К курсу</a><a class="btn btn-outline-primary" href="{{ route('my-courses.quizzes.take', [$course, $quiz]) }}">Пройти ещё раз</a></div></div>
<div class="panel p-4"><h2 class="h4 mb-3">Разбор ответов</h2>
@foreach($quiz->questions()->with('answers')->get() as $question)
@php($resultAnswers = $result->answers->where('question_id', $question->id))
@php($isCorrect = $resultAnswers->isNotEmpty() && $resultAnswers->every(fn($item) => $item->is_correct))
<div class="border-bottom pb-3 mb-3"><h3 class="h6">{{ $loop->iteration }}. {{ $question->question }} <span class="badge text-bg-{{ $isCorrect ? 'success' : 'danger' }}">{{ $isCorrect ? 'Верно' : 'Ошибка' }}</span></h3><p class="mb-1"><span class="text-secondary">Ваш ответ:</span> {{ $resultAnswers->pluck('answer.answer_text')->filter()->join(', ') ?: 'Нет ответа' }}</p>@unless($isCorrect)<p class="mb-0"><span class="text-secondary">Правильный ответ:</span> {{ $question->answers->where('is_correct', true)->pluck('answer_text')->join(', ') }}</p>@endunless</div>
@endforeach</div>
@endsection
