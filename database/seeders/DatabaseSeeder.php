<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(['email' => 'admin@example.com'], [
            'name' => 'Администратор', 'login' => 'admin', 'role' => 'admin', 'password' => 'password',
        ]);
        $instructor = User::updateOrCreate(['email' => 'teacher@example.com'], [
            'name' => 'Анна Петрова', 'login' => 'teacher', 'role' => 'instructor', 'password' => 'password',
        ]);
        $student = User::updateOrCreate(['email' => 'student@example.com'], [
            'name' => 'Иван Соколов', 'login' => 'student', 'role' => 'student', 'password' => 'password',
        ]);

        $programming = Category::updateOrCreate(['slug' => 'programming'], ['name' => 'Программирование']);
        Category::updateOrCreate(['slug' => 'design'], ['name' => 'Дизайн']);
        Category::updateOrCreate(['slug' => 'marketing'], ['name' => 'Маркетинг']);

        $course = Course::updateOrCreate(['slug' => 'laravel-start'], [
            'title' => 'Laravel: быстрый старт',
            'description' => 'Практический курс по созданию веб-приложений на Laravel. Вы изучите маршруты, контроллеры, модели, миграции и соберёте собственный проект.',
            'difficulty' => 'beginner',
            'instructor_id' => $instructor->id,
            'category_id' => $programming->id,
            'is_published' => true,
        ]);

        if ($course->lessons()->count() === 0) {
            $firstLesson = $course->lessons()->create([
                'title' => 'Знакомство с Laravel', 'position' => 1, 'content_type' => 'text',
                'content' => 'Laravel — фреймворк для разработки веб-приложений на PHP. В этом уроке вы познакомитесь со структурой проекта и основными командами Artisan.',
            ]);
            $course->lessons()->create([
                'title' => 'Маршруты и контроллеры', 'position' => 2, 'content_type' => 'text',
                'content' => 'Маршруты связывают URL с действиями контроллеров. Создавайте именованные маршруты и группируйте защищённые страницы с middleware auth.',
            ]);

            $quiz = $firstLesson->quizzes()->create(['title' => 'Основы Laravel', 'passing_score' => 70]);
            $question = $quiz->questions()->create(['question' => 'Для чего используется Artisan?', 'position' => 1]);
            $question->answers()->createMany([
                ['answer_text' => 'Для выполнения консольных команд Laravel', 'is_correct' => true],
                ['answer_text' => 'Для редактирования изображений', 'is_correct' => false],
                ['answer_text' => 'Для запуска Bootstrap', 'is_correct' => false],
            ]);
        }

        $course->students()->syncWithoutDetaching([$student->id => ['progress' => 0, 'enrolled_at' => now()]]);
    }
}
