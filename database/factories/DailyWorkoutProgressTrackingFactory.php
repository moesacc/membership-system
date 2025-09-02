<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\DailyWorkoutProgressTracking;
use App\Models\Member;

class DailyWorkoutProgressTrackingFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = DailyWorkoutProgressTracking::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'workout_plan' => fake()->word(),
            'exercise_time' => fake()->word(),
            'calories_burned' => fake()->word(),
            'photo' => fake()->word(),
            'member_id' => Member::factory(),
        ];
    }
}
