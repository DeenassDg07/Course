<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CourseFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1, 100000),
            'description' => fake()->paragraphs(2, true),
            'difficulty' => fake()->randomElement(['beginner', 'intermediate', 'advanced']),
            'instructor_id' => User::factory()->instructor(),
            'category_id' => Category::factory(),
            'is_published' => true,
        ];
    }
}
