<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\SchoolClass;


/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'admission_number' => 'STU/' . fake()->unique()->numerify('######'),
            'full_name' => fake()->name(),
            'school_class_id' => SchoolClass::factory(),
            'is_active' => true,
        ];
    }
}
