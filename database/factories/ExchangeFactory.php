<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Skill;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Exchange>
 */
class ExchangeFactory extends Factory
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
            'buyer_id'=>User::factory(),
        'seller_id'=>User::factory(),
        'skill_id'=>Skill::factory(),
        'tokens_transferred'=>rand(1,5),
        'status'=>'pending'
        ];
    }
}
