<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Member;

class MemberFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Member::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'gender' => fake()->word(),
            'dob' => fake()->word(),
            'email' => fake()->safeEmail(),
            'contact_no' => fake()->word(),
            'emergency_no' => fake()->word(),
            'address' => fake()->text(),
            'other_info' => fake()->text(),
            'role' => fake()->word(),
            'created_at' => fake()->word(),
            'updated_at' => fake()->word(),
        ];
    }
}
