<?php

namespace App\Policies;

use App\Models\Quiz;
use App\Models\User;

class QuizPolicy
{
    public function view(User $user, Quiz $quiz): bool
    {
        $course = $quiz->lesson->course;

        return $user->isAdmin()
            || $course->instructor_id === $user->id
            || $course->isEnrolledBy($user);
    }

    public function take(User $user, Quiz $quiz): bool
    {
        return $user->isStudent() && $quiz->lesson->course->isEnrolledBy($user);
    }

    public function update(User $user, Quiz $quiz): bool
    {
        return $user->isAdmin() || $quiz->lesson->course->instructor_id === $user->id;
    }

    public function delete(User $user, Quiz $quiz): bool
    {
        return $this->update($user, $quiz);
    }
}
