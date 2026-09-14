<?php

namespace App\Policies;

use App\Models\QuizResult;
use App\Models\User;

class QuizResultPolicy
{
    public function view(User $user, QuizResult $result): bool
    {
        $course = $result->quiz->lesson->course;

        return $result->user_id === $user->id
            || $user->isAdmin()
            || $course->instructor_id === $user->id;
    }
}
