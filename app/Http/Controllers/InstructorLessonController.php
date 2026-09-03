<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InstructorLessonController extends Controller
{
    public function index(Course $course)
    {
        $this->authorize('update', $course);
        $lessons = $course->lessons()->withCount('quizzes')->get();

        return view('instructor.lessons.index', compact('course', 'lessons'));
    }

    public function create(Course $course)
    {
        $this->authorize('create', [Lesson::class, $course]);

        return view('instructor.lessons.form', ['course' => $course, 'lesson' => new Lesson]);
    }

    public function store(Request $request, Course $course)
    {
        $this->authorize('create', [Lesson::class, $course]);
        $course->lessons()->create($this->validated($request));

        return redirect()->route('instructor.courses.lessons.index', $course)
            ->with('success', 'Урок добавлен.');
    }

    public function show(Course $course, Lesson $lesson)
    {
        return redirect()->route('instructor.courses.lessons.edit', [$course, $lesson]);
    }

    public function edit(Course $course, Lesson $lesson)
    {
        $this->guardNested($course, $lesson);
        $this->authorize('update', $lesson);

        return view('instructor.lessons.form', compact('course', 'lesson'));
    }

    public function update(Request $request, Course $course, Lesson $lesson)
    {
        $this->guardNested($course, $lesson);
        $this->authorize('update', $lesson);
        $lesson->update($this->validated($request));

        return back()->with('success', 'Урок сохранён.');
    }

    public function destroy(Course $course, Lesson $lesson)
    {
        $this->guardNested($course, $lesson);
        $this->authorize('delete', $lesson);
        $lesson->delete();

        return redirect()->route('instructor.courses.lessons.index', $course)->with('success', 'Урок удалён.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'position' => 'required|integer|min:1',
            'content_type' => ['required', Rule::in(['text', 'video'])],
            'content' => 'nullable|string|required_if:content_type,text',
            'video_url' => 'nullable|url|required_if:content_type,video',
        ]);
    }

    private function guardNested(Course $course, Lesson $lesson): void
    {
        abort_unless($lesson->course_id === $course->id, 404);
    }
}
