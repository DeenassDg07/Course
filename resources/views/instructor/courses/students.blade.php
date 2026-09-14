@extends('layout')
@section('title', 'Студенты курса')
@section('content')
<div class="mb-4"><a class="small" href="{{ route('instructor.courses.index') }}">← Мои курсы</a><h1 class="h2 mt-2 mb-1">Студенты курса</h1><p class="text-secondary mb-0">{{ $course->title }}</p></div>
<div class="panel p-4"><div class="table-responsive"><table class="table"><thead><tr><th>Студент</th><th>Email</th><th style="min-width:180px">Прогресс</th><th>Средний балл</th><th>Дата записи</th></tr></thead><tbody>@forelse($course->students as $student)<tr><td class="fw-semibold">{{ $student->name }}</td><td>{{ $student->email }}</td><td><div class="d-flex justify-content-between small"><span></span><strong>{{ $student->pivot->progress }}%</strong></div><div class="progress"><div class="progress-bar" style="width:{{ $student->pivot->progress }}%"></div></div></td><td>{{ $student->quiz_average }}%</td><td>{{ Illuminate\Support\Carbon::parse($student->pivot->enrolled_at)->format('d.m.Y') }}</td></tr>@empty<tr><td colspan="5" class="text-center text-secondary py-4">На курс пока никто не записался.</td></tr>@endforelse</tbody></table></div></div>
@endsection
