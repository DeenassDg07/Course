<?php

namespace App\Http\Controllers;

use App\Models\Course;

class StudentCourseController extends Controller
{
    public function index()
    {
        $courses = auth()->user()->courses()
            ->with(['category', 'instructor'])
            ->withCount('lessons')
            ->latest('course_user.enrolled_at')
            ->paginate(9);

        return view('my-courses.index', compact('courses'));
    }

    public function show(Course $course)
    {
        abort_unless($course->isEnrolledBy(auth()->user()), 403);

        $course->load(['lessons.quizzes']);
        $completed = auth()->user()->lessonProgress()
            ->whereIn('lesson_id', $course->lessons->pluck('id'))
            ->where('completed', true)
            ->pluck('lesson_id');

        return view('my-courses.show', compact('course', 'completed'));
    }
}
