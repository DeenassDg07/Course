<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\QuizResult;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'courses' => Course::count(),
            'students' => User::where('role', 'student')->count(),
            'average_score' => (int) round(QuizResult::avg('score') ?? 0),
        ];
        $courses = Course::with(['instructor', 'category'])->withCount('students')->latest()->paginate(10);

        return view('admin.dashboard', compact('stats', 'courses'));
    }
}
