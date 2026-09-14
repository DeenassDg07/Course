<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\QuizResult;

class InstructorDashboardController extends Controller
{
    public function index()
    {
        $query = Course::query()->when(! auth()->user()->isAdmin(), fn ($q) => $q->where('instructor_id', auth()->id()));
        $courseIds = (clone $query)->pluck('id');
        $coursesCount = $courseIds->count();
        $studentsCount = Course::whereIn('id', $courseIds)->withCount('students')->get()->sum('students_count');
        $averageScore = (int) round(QuizResult::whereHas('quiz.lesson', fn ($q) => $q->whereIn('course_id', $courseIds))->avg('score') ?? 0);
        $recentCourses = $query->withCount('students')->latest()->take(5)->get();

        return view('instructor.dashboard', compact('coursesCount', 'studentsCount', 'averageScore', 'recentCourses'));
    }
}
