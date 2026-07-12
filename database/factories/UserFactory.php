<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected static ?string $password = null;
    public function definition(): array { return ['name'=>fake()->name(),'email'=>fake()->unique()->safeEmail(),'email_verified_at'=>now(),'password'=>static::$password ??= Hash::make('password'),'phone'=>fake()->numerify('9########'),'role'=>'donor','active'=>true,'remember_token'=>Str::random(10)]; }
    public function admin(): static { return $this->state(['role'=>'admin']); }
    public function organization(): static { return $this->state(['role'=>'organization']); }
}
