<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    public function definition(): array
    {
        // return [
        //     'name' => $this->faker->name(),
        //     'class' => $this->faker->randomElement(['8th','9th','10th', '11th', '12th']),
        //     'subject' => $this->faker->randomElement(['Hindi','Maths', 'Science', 'English', 'Computer','Gujarati','Social Science']),
        //     'marks' => $this->faker->numberBetween(35, 100),
        // ];
        return [
        'name' => $this->faker->name(),
        'email' => $this->faker->unique()->safeEmail(),
        'email_verified_at' => now(),
        'password' => bcrypt('password')
    ];
    }
}
