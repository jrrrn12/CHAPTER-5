<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TagFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'Remote',
                'Full-Time',
                'Part-Time',
                'Urgent',
                'Entry Level',
                'Experienced',
                'On-Site',
                'Flexible Hours',
                'Internship',
                'High Salary',
            ]),
        ];
    }
}
