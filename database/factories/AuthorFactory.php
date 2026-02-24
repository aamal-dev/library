<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Author>
 */
class AuthorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
         $countries = [
            'السعودية',
            'مصر',
            'الإمارات',
            'الأردن',
            'لبنان',
            'سوريا',
            'المغرب',
            'العراق',
        ];

        return [
            'name' => $this->faker->name(),
            'birth_date' => $this->faker->optional()->dateTimeBetween('-70 years', '-25 years'),
            'country' => fake()->randomElement($countries),
        ];
        
    }
}
