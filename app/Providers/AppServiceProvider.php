<?php

namespace App\Providers;

<<<<<<< HEAD
use Illuminate\Support\ServiceProvider;
=======
use App\Models\User;
use Illuminate\Pagination\Paginator;
>>>>>>> 24175b822be4f84a0ffa766cf55f9b5507e85bd2
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
<<<<<<< HEAD
        Gate::policy(Course::class, CoursePolicy::class);
        Gate::policy(Lesson::class, LessonPolicy::class);
=======
        Paginator::useBootstrapFive();
        Gate::define('be-instructor', fn (User $user): bool => $user->isInstructor());
        Gate::define('access-admin-panel', fn (User $user): bool => $user->isAdmin());
>>>>>>> 24175b822be4f84a0ffa766cf55f9b5507e85bd2
    }
}
