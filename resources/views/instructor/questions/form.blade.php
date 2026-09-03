@extends('layout')
@section('title', $question->exists ? 'Редактирование вопроса' : 'Новый вопрос')
@section('content')
@php($currentAnswers = old('answers', $answerValues))
@php($currentCorrect = old('correct_answers', $correctValues))
<div class="mb-4"><a class="small" href="{{ route('instructor.quizzes.questions.index', $quiz) }}">← Вопросы теста</a><h1 class="h2 mt-2 mb-1">{{ $question->exists ? 'Редактирование вопроса' : 'Новый вопрос' }}</h1><p class="text-secondary mb-0">{{ $quiz->title }}</p></div>
<form class="panel p-4" method="POST" action="{{ $question->exists ? route('instructor.quizzes.questions.update', [$quiz, $question]) : route('instructor.quizzes.questions.store', $quiz) }}">@csrf @if($question->exists) @method('PUT') @endif
<div class="row g-3"><div class="col-md-9"><label class="form-label required" for="question">Вопрос</label><textarea class="form-control" id="question" name="question" rows="3" required>{{ old('question', $question->question) }}</textarea></div><div class="col-md-3"><label class="form-label required" for="position">Порядковый номер</label><input class="form-control" type="number" min="1" id="position" name="position" value="{{ old('position', $question->position ?: $quiz->questions()->max('position') + 1) }}" required></div></div>
<hr class="my-4"><div class="d-flex justify-content-between align-items-center mb-2"><div><h2 class="h5 mb-1">Варианты ответа</h2><p class="small text-secondary mb-0">Минимум три. Отметьте один или несколько правильных.</p></div><button class="btn btn-sm btn-outline-primary" id="add-answer" type="button">Добавить вариант</button></div>
<div id="answers-list" class="d-grid gap-2 mt-3">@foreach($currentAnswers as $index => $answer)<div class="answer-row input-group"><span class="input-group-text"><input class="form-check-input mt-0" type="checkbox" name="correct_answers[]" value="{{ $index }}" aria-label="Правильный ответ" @checked(in_array($index, $currentCorrect))></span><input class="form-control" name="answers[]" value="{{ $answer }}" placeholder="Вариант ответа" required><button class="btn btn-outline-danger remove-answer" type="button" aria-label="Удалить вариант">×</button></div>@endforeach</div>
<div class="d-flex gap-2 mt-4"><button class="btn btn-primary">Сохранить вопрос</button><a class="btn btn-light" href="{{ route('instructor.quizzes.questions.index', $quiz) }}">Отмена</a></div></form>
@endsection
@push('scripts')
<script>
const list = document.getElementById('answers-list');
document.getElementById('add-answer').addEventListener('click', () => {
    const index = list.children.length;
    const row = document.createElement('div');
    row.className = 'answer-row input-group';
    row.innerHTML = `<span class="input-group-text"><input class="form-check-input mt-0" type="checkbox" name="correct_answers[]" value="${index}" aria-label="Правильный ответ"></span><input class="form-control" name="answers[]" placeholder="Вариант ответа" required><button class="btn btn-outline-danger remove-answer" type="button" aria-label="Удалить вариант">×</button>`;
    list.appendChild(row);
});
list.addEventListener('click', event => {
    if (!event.target.classList.contains('remove-answer') || list.children.length <= 3) return;
    event.target.closest('.answer-row').remove();
    [...list.children].forEach((row, index) => row.querySelector('[name="correct_answers[]"]').value = index);
});
</script>
@endpush
