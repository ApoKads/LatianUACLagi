<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Skill>
 */
class SkillFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'user_id' => User::factory(),
            'skill_name' => fake()->name(),
            'description'=> fake()->paragraph(rand(100,200)),
            'category' => 'Hard Skills',
            'price_in_tokens'=> 2,
            'image'=>'skills/agam.png',
            'location'=>'Bogor',
            'tier'=>'Newbie',
        ];
    }
}
