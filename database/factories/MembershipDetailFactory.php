<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Member;
use App\Models\MembershipDetail;

class MembershipDetailFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = MembershipDetail::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'body_weight' => fake()->word(),
            'height' => fake()->word(),
            'bmi' => fake()->word(),
            'fat' => fake()->word(),
            'muscle' => fake()->word(),
            'wcal_measurement' => fake()->text(),
            'blood_pressure' => fake()->word(),
            'goal' => fake()->word(),
            'medical' => fake()->word(),
            'member_id' => Member::factory(),
        ];
    }
}
