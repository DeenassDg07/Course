<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlatformTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_validation_is_shown_in_russian(): void
    {
        $response = $this->from(route('register'))->post(route('register'), [
            'name' => 'Артем Рейле',
            'email' => 'artem@example.com',
            'login' => 'artem6',
            'password' => '123456',
            'password_confirmation' => '123456',
        ]);

        $response->assertRedirect(route('register'))
            ->assertSessionHasErrors([
                'password' => 'Длина поля пароль должна быть не меньше 8 символов.',
            ]);
    }

    public function test_student_can_enroll_and_complete_a_lesson(): void
    {
        $student = User::factory()->create();
        $course = Course::factory()->create(['is_published' => true]);
        $lesson = Lesson::create([
            'course_id' => $course->id, 'title' => 'Первый урок', 'position' => 1,
            'content_type' => 'text', 'content' => 'Материал урока',
        ]);

        $this->actingAs($student)->post(route('courses.enroll', $course))->assertRedirect();
        $this->assertDatabaseHas('course_user', ['course_id' => $course->id, 'user_id' => $student->id]);

        $this->actingAs($student)->post(route('my-courses.lessons.complete', [$course, $lesson]))->assertRedirect();
        $this->assertDatabaseHas('lesson_progress', ['lesson_id' => $lesson->id, 'user_id' => $student->id, 'completed' => true]);
        $this->assertDatabaseHas('course_user', ['course_id' => $course->id, 'user_id' => $student->id, 'progress' => 100]);
    }

    public function test_instructor_cannot_update_another_instructors_course(): void
    {
        $instructor = User::factory()->instructor()->create();
        $course = Course::factory()->create();

        $this->actingAs($instructor)->put(route('instructor.courses.update', $course), [
            'title' => 'Чужое изменение', 'description' => 'Описание',
            'category_id' => $course->category_id, 'difficulty' => 'beginner',
        ])->assertForbidden();
    }

    public function test_quiz_submission_calculates_and_saves_score(): void
    {
        $student = User::factory()->create();
        $course = Course::factory()->create(['is_published' => true]);
        $lesson = Lesson::create([
            'course_id' => $course->id, 'title' => 'Урок', 'position' => 1,
            'content_type' => 'text', 'content' => 'Материал',
        ]);
        $quiz = Quiz::create(['lesson_id' => $lesson->id, 'title' => 'Проверка', 'passing_score' => 70]);
        $question = $quiz->questions()->create(['question' => 'Верный ответ?', 'position' => 1]);
        $correct = $question->answers()->create(['answer_text' => 'Да', 'is_correct' => true]);
        $question->answers()->createMany([
            ['answer_text' => 'Нет', 'is_correct' => false],
            ['answer_text' => 'Не знаю', 'is_correct' => false],
        ]);
        $course->students()->attach($student->id, ['progress' => 0, 'enrolled_at' => now()]);

        $this->actingAs($student)->post(route('my-courses.quizzes.submit', [$course, $quiz]), [
            'answers' => [$question->id => [$correct->id]],
        ])->assertRedirect();

        $this->assertDatabaseHas('quiz_results', [
            'user_id' => $student->id, 'quiz_id' => $quiz->id, 'score' => 100, 'passed' => true,
        ]);
    }
}
