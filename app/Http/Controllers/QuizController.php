<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Quiz;
use App\Models\QuizResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuizController extends Controller
{
    public function take(Course $course, Quiz $quiz)
    {
        $this->guardNestedQuiz($course, $quiz);
        $this->authorize('take', $quiz);
        $quiz->load('questions.answers');

        return view('quizzes.take', compact('course', 'quiz'));
    }

    public function submit(Request $request, Course $course, Quiz $quiz)
    {
        $this->guardNestedQuiz($course, $quiz);
        $this->authorize('take', $quiz);
        $quiz->load('questions.answers');

        $data = $request->validate([
            'answers' => 'required|array',
            'answers.*' => 'array|min:1',
            'answers.*.*' => 'integer',
        ], ['answers.required' => 'Ответьте хотя бы на один вопрос.']);

        $correctCount = 0;
        $details = [];

        foreach ($quiz->questions as $question) {
            $allowed = $question->answers->pluck('id')->all();
            $chosen = array_values(array_intersect($data['answers'][$question->id] ?? [], $allowed));
            $correct = $question->answers->where('is_correct', true)->pluck('id')->all();
            sort($chosen);
            sort($correct);
            $isCorrect = $chosen === $correct;
            $correctCount += $isCorrect ? 1 : 0;
            $details[] = compact('question', 'chosen', 'isCorrect');
        }

        $score = $quiz->questions->count() > 0
            ? (int) round($correctCount / $quiz->questions->count() * 100)
            : 0;

        $result = DB::transaction(function () use ($quiz, $score, $details) {
            $result = QuizResult::create([
                'user_id' => auth()->id(),
                'quiz_id' => $quiz->id,
                'score' => $score,
                'passed' => $score >= $quiz->passing_score,
                'taken_at' => now(),
            ]);

            foreach ($details as $detail) {
                $chosen = $detail['chosen'] ?: [null];
                foreach ($chosen as $answerId) {
                    $result->answers()->create([
                        'question_id' => $detail['question']->id,
                        'answer_id' => $answerId,
                        'is_correct' => $detail['isCorrect'],
                    ]);
                }
            }

            return $result;
        });

        return redirect()->route('my-courses.quizzes.result', [$course, $quiz, $result]);
    }

    public function result(Course $course, Quiz $quiz, QuizResult $result)
    {
        $this->guardNestedQuiz($course, $quiz);
        abort_unless($result->quiz_id === $quiz->id, 404);
        $this->authorize('view', $result);
        $result->load(['answers.answer', 'answers.question.answers', 'quiz']);

        return view('quizzes.result', compact('course', 'quiz', 'result'));
    }

    private function guardNestedQuiz(Course $course, Quiz $quiz): void
    {
        abort_unless($quiz->lesson()->where('course_id', $course->id)->exists(), 404);
    }
}
