<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Skill;
use App\Models\Review;
use App\Models\Exchange;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        User::factory()->create([
            'name'=>'Admin',
            'email'=>'admin@gmail.com'
        ]);
        Skill::factory()->create([
            'skill_name'=>'Jago Basket',
            'price_in_tokens'=>10
        ]);
        Skill::factory(5)->recycle([User::all()])->create();
        $exchanges = Exchange::factory(30)->recycle([
            User::all(),
            Skill::all()
        ])->create();

        foreach($exchanges as $exchange){
            Review::factory()->create([
                'exchange_id'=>$exchange->id
            ]);
        }
        
    }
}
