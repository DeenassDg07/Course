<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonProgress;

class LessonController extends Controller
{
    public function show(Course $course, Lesson $lesson)
    {
        $this->guardNestedLesson($course, $lesson);
        $this->authorize('view', $lesson);
        $this->ensurePreviousLessonCompleted($course, $lesson);

        $lesson->load('quizzes');
        $isCompleted = LessonProgress::where('user_id', auth()->id())
            ->where('lesson_id', $lesson->id)
            ->where('completed', true)
            ->exists();

        return view('lessons.show', compact('course', 'lesson', 'isCompleted'));
    }

    public function complete(Course $course, Lesson $lesson)
    {
        $this->guardNestedLesson($course, $lesson);
        $this->authorize('view', $lesson);
        abort_unless($course->isEnrolledBy(auth()->user()), 403);
        $this->ensurePreviousLessonCompleted($course, $lesson);

        LessonProgress::updateOrCreate(
            ['user_id' => auth()->id(), 'lesson_id' => $lesson->id],
            ['completed' => true, 'completed_at' => now()]
        );

        $this->updateCourseProgress($course);

        return redirect()->route('my-courses.show', $course)
            ->with('success', 'Урок отмечен как пройденный.');
    }

    private function guardNestedLesson(Course $course, Lesson $lesson): void
    {
        abort_unless($lesson->course_id === $course->id, 404);
    }

    private function ensurePreviousLessonCompleted(Course $course, Lesson $lesson): void
    {
        if (! auth()->user()->isStudent()) {
            return;
        }

        $previous = $course->lessons()->where('position', '<', $lesson->position)->orderByDesc('position')->first();

        if ($previous) {
            $done = LessonProgress::where('user_id', auth()->id())
                ->where('lesson_id', $previous->id)
                ->where('completed', true)
                ->exists();
            abort_unless($done, 403, 'Сначала завершите предыдущий урок.');
        }
    }

    private function updateCourseProgress(Course $course): void
    {
        $total = $course->lessons()->count();
        $completed = LessonProgress::where('user_id', auth()->id())
            ->where('completed', true)
            ->whereIn('lesson_id', $course->lessons()->select('id'))
            ->count();
        $progress = $total > 0 ? (int) round($completed / $total * 100) : 0;

        $course->students()->updateExistingPivot(auth()->id(), [
            'progress' => $progress,
            'completed_at' => $progress === 100 ? now() : null,
        ]);
    }
}
