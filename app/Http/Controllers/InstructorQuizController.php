<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Quiz;
use Illuminate\Http\Request;

class InstructorQuizController extends Controller
{
    public function index(Lesson $lesson)
    {
        $this->authorize('update', $lesson);
        $quizzes = $lesson->quizzes()->withCount('questions')->get();

        return view('instructor.quizzes.index', compact('lesson', 'quizzes'));
    }

    public function create(Lesson $lesson)
    {
        $this->authorize('update', $lesson);

        return view('instructor.quizzes.form', ['lesson' => $lesson, 'quiz' => new Quiz]);
    }

    public function store(Request $request, Lesson $lesson)
    {
        $this->authorize('update', $lesson);
        $quiz = $lesson->quizzes()->create($this->validated($request));

        return redirect()->route('instructor.quizzes.questions.index', $quiz)
            ->with('success', 'Тест создан. Добавьте вопросы.');
    }

    public function show(Lesson $lesson, Quiz $quiz)
    {
        return redirect()->route('instructor.lessons.quizzes.edit', [$lesson, $quiz]);
    }

    public function edit(Lesson $lesson, Quiz $quiz)
    {
        $this->guardNested($lesson, $quiz);
        $this->authorize('update', $quiz);

        return view('instructor.quizzes.form', compact('lesson', 'quiz'));
    }

    public function update(Request $request, Lesson $lesson, Quiz $quiz)
    {
        $this->guardNested($lesson, $quiz);
        $this->authorize('update', $quiz);
        $quiz->update($this->validated($request));

        return back()->with('success', 'Тест сохранён.');
    }

    public function destroy(Lesson $lesson, Quiz $quiz)
    {
        $this->guardNested($lesson, $quiz);
        $this->authorize('delete', $quiz);
        $quiz->delete();

        return redirect()->route('instructor.lessons.quizzes.index', $lesson)->with('success', 'Тест удалён.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'passing_score' => 'required|integer|min:1|max:100',
        ]);
    }

    private function guardNested(Lesson $lesson, Quiz $quiz): void
    {
        abort_unless($quiz->lesson_id === $lesson->id, 404);
    }
}
