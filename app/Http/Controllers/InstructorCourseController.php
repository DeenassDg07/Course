<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class InstructorCourseController extends Controller
{
    public function index()
    {
        $courses = Course::with(['category'])->withCount(['lessons', 'students'])
            ->when(! auth()->user()->isAdmin(), fn ($query) => $query->where('instructor_id', auth()->id()))
            ->latest()->paginate(10);

        return view('instructor.courses.index', compact('courses'));
    }

    public function create()
    {
        $this->authorize('create', Course::class);
        $categories = Category::orderBy('name')->get();

        return view('instructor.courses.form', ['course' => new Course, 'categories' => $categories]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Course::class);
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['instructor_id'] = auth()->id();
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('course-covers', 'public');
        }

        $course = Course::create($data);

        return redirect()->route('instructor.courses.edit', $course)
            ->with('success', 'Курс создан. Теперь добавьте уроки.');
    }

    public function show(Course $course)
    {
        return redirect()->route('instructor.courses.edit', $course);
    }

    public function edit(Course $course)
    {
        $this->authorize('update', $course);
        $categories = Category::orderBy('name')->get();

        return view('instructor.courses.form', compact('course', 'categories'));
    }

    public function update(Request $request, Course $course)
    {
        $this->authorize('update', $course);
        $data = $this->validated($request);
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('cover_image')) {
            if ($course->cover_image) {
                Storage::disk('public')->delete($course->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('course-covers', 'public');
        }

        $course->update($data);

        return back()->with('success', 'Изменения курса сохранены.');
    }

    public function destroy(Course $course)
    {
        $this->authorize('delete', $course);
        $course->delete();

        return redirect()->route('instructor.courses.index')->with('success', 'Курс удалён.');
    }

    public function students(Course $course)
    {
        $this->authorize('update', $course);
        $course->load(['students' => fn ($q) => $q->orderBy('name')]);

        foreach ($course->students as $student) {
            $student->quiz_average = (int) round($student->quizResults()
                ->whereHas('quiz.lesson', fn ($q) => $q->where('course_id', $course->id))
                ->avg('score') ?? 0);
        }

        return view('instructor.courses.students', compact('course'));
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'difficulty' => ['required', Rule::in(['beginner', 'intermediate', 'advanced'])],
            'cover_image' => 'nullable|image|max:4096',
        ]);
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'course';
        $slug = $base;
        $counter = 2;
        while (Course::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
