<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;

class CoursePolicy
{
    public function view(?User $user, Course $course): bool
    {
        return $course->is_published
            || ($user && ($user->isAdmin() || $course->instructor_id === $user->id));
    }

    public function create(User $user): bool
    {
        return $user->isInstructor();
    }

    public function update(User $user, Course $course): bool
    {
        return $user->isAdmin() || $course->instructor_id === $user->id;
    }

    public function delete(User $user, Course $course): bool
    {
        return $this->update($user, $course);
    }

    public function enroll(User $user, Course $course): bool
    {
        return $user->isStudent() && $course->is_published && ! $course->isEnrolledBy($user);
    }
}
