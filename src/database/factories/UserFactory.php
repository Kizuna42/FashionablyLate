<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'テストユーザー',
            'email' => Str::uuid().'@example.test',
            'password' => Hash::make(Str::random(32)),
        ];
    }
}
