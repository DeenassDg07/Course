<?php

namespace App\Http\Controllers;

use App\Models\Course;

class AdminCourseController extends Controller
{
    public function togglePublish(Course $course)
    {
        $course->update(['is_published' => ! $course->is_published]);

        return back()->with('success', $course->is_published ? 'Курс опубликован.' : 'Курс скрыт.');
    }
}
