<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InstructorQuestionController extends Controller
{
    public function index(Quiz $quiz)
    {
        $this->authorize('update', $quiz);
        $quiz->load('lesson.course');
        $questions = $quiz->questions()->with('answers')->get();

        return view('instructor.questions.index', compact('quiz', 'questions'));
    }

    public function create(Quiz $quiz)
    {
        $this->authorize('update', $quiz);

        return view('instructor.questions.form', [
            'quiz' => $quiz,
            'question' => new QuizQuestion,
            'answerValues' => ['', '', ''],
            'correctValues' => [],
        ]);
    }

    public function store(Request $request, Quiz $quiz)
    {
        $this->authorize('update', $quiz);
        $data = $this->validated($request);

        DB::transaction(fn () => $this->saveQuestion($quiz, new QuizQuestion, $data));

        return redirect()->route('instructor.quizzes.questions.index', $quiz)
            ->with('success', 'Вопрос добавлен.');
    }

    public function show(Quiz $quiz, QuizQuestion $question)
    {
        return redirect()->route('instructor.quizzes.questions.edit', [$quiz, $question]);
    }

    public function edit(Quiz $quiz, QuizQuestion $question)
    {
        $this->guardNested($quiz, $question);
        $this->authorize('update', $quiz);
        $question->load('answers');
        $answerValues = $question->answers->pluck('answer_text')->all();
        $correctValues = $question->answers->mapWithKeys(fn ($answer, $index) => [$index => $answer->is_correct])->filter()->keys()->all();

        return view('instructor.questions.form', compact('quiz', 'question', 'answerValues', 'correctValues'));
    }

    public function update(Request $request, Quiz $quiz, QuizQuestion $question)
    {
        $this->guardNested($quiz, $question);
        $this->authorize('update', $quiz);
        $data = $this->validated($request);

        DB::transaction(fn () => $this->saveQuestion($quiz, $question, $data));

        return redirect()->route('instructor.quizzes.questions.index', $quiz)
            ->with('success', 'Вопрос сохранён.');
    }

    public function destroy(Quiz $quiz, QuizQuestion $question)
    {
        $this->guardNested($quiz, $question);
        $this->authorize('update', $quiz);
        $question->delete();

        return back()->with('success', 'Вопрос удалён.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'question' => 'required|string',
            'position' => 'required|integer|min:1',
            'answers' => 'required|array|min:3',
            'answers.*' => 'required|string|max:255',
            'correct_answers' => 'required|array|min:1',
            'correct_answers.*' => 'integer|min:0',
        ], [
            'answers.min' => 'Добавьте минимум три варианта ответа.',
            'correct_answers.required' => 'Отметьте хотя бы один правильный ответ.',
        ]);
    }

    private function saveQuestion(Quiz $quiz, QuizQuestion $question, array $data): void
    {
        abort_if(collect($data['correct_answers'])->contains(fn ($index) => ! array_key_exists($index, $data['answers'])), 422);

        $question->fill(['question' => $data['question'], 'position' => $data['position']]);
        $question->quiz()->associate($quiz);
        $question->save();
        $question->answers()->delete();

        foreach (array_values($data['answers']) as $index => $answerText) {
            $question->answers()->create([
                'answer_text' => $answerText,
                'is_correct' => in_array($index, $data['correct_answers']),
            ]);
        }
    }

    private function guardNested(Quiz $quiz, QuizQuestion $question): void
    {
        abort_unless($question->quiz_id === $quiz->id, 404);
    }
}
