<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = Course::query()
            ->where('is_published', true)
            ->with(['category', 'instructor'])
            ->withCount('lessons')
            ->when($request->filled('category'), fn ($query) => $query->where('category_id', $request->integer('category')))
            ->when($request->filled('difficulty'), fn ($query) => $query->where('difficulty', $request->input('difficulty')))
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = '%'.$request->input('search').'%';
                $query->where(fn ($nested) => $nested
                    ->where('title', 'like', $search)
                    ->orWhere('description', 'like', $search));
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('courses.index', compact('courses', 'categories'));
    }

    public function show(Course $course)
    {
        $this->authorize('view', $course);
        $course->load(['category', 'instructor', 'lessons.quizzes']);
        $course->loadAvg('ratings', 'rating')->loadCount('ratings');

        return view('courses.show', compact('course'));
    }

    public function rate(Request $request, Course $course)
    {
        $data = $request->validate(['rating' => 'required|integer|min:1|max:5']);
        $user = auth()->user();
        abort_unless($user->isStudent() && $course->isEnrolledBy($user) && $course->progressFor($user) === 100, 403);

        $course->ratings()->updateOrCreate(['user_id' => $user->id], ['rating' => $data['rating']]);

        return back()->with('success', 'Спасибо! Оценка курса сохранена.');
    }

    public function enroll(Course $course)
    {
        $this->authorize('enroll', $course);

        $course->students()->attach(auth()->id(), [
            'progress' => 0,
            'enrolled_at' => now(),
        ]);

        return redirect()->route('my-courses.show', $course)
            ->with('success', 'Вы записались на курс. Можно начинать обучение.');
    }
}
