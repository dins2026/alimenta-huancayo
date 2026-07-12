<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DonationFactory extends Factory { public function definition(): array { return ['donor_id'=>User::factory(),'category_id'=>Category::factory(),'title'=>fake()->randomElement(['Arroz','Pan','Verduras','Frutas','Leche']).' '.fake()->word(),'description'=>fake()->sentence(),'quantity'=>fake()->randomFloat(2,1,100),'unit'=>'kg','expiration_date'=>now()->addDays(5),'pickup_address'=>fake()->streetAddress(),'district'=>'Huancayo','available_from'=>now(),'available_until'=>now()->addDays(2),'status'=>'available']; } }
