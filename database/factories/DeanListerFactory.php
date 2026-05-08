<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\User;
use App\Models\DeanLister;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DeanLister>
 */
class DeanListerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_name' => fake()->name(),
            'student_number' => fake()->unique()->numerify('2026-#####'),
            'email' => fake()->safeEmail(),
            'department_id' => Department::factory(),
            'course' => fake()->randomElement(['BSIT', 'BSCS', 'BSBA', 'BSEd']),
            'year_level' => fake()->randomElement(['1st Year', '2nd Year', '3rd Year', '4th Year']),
            'semester' => fake()->randomElement(['1st Semester', '2nd Semester', 'Summer']),
            'school_year' => '2025-2026',
            'gpa' => fake()->randomFloat(2, 1.0, 2.0),
            'remarks' => fake()->randomElement(['With Distinction', 'Academic Excellence', 'Dean Lister']),
            'status' => fake()->randomElement(['draft', 'published']),
            'published_at' => now(),
            'created_by' => User::factory(),
            'updated_by' => User::factory(),
        ];
    }
}
