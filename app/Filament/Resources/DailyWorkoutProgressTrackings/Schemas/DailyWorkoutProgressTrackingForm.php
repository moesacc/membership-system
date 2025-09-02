<?php

namespace App\Filament\Resources\DailyWorkoutProgressTrackings\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DailyWorkoutProgressTrackingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('workout_plan')
                    ->required(),
                TextInput::make('exercise_time')
                    ->required(),
                TextInput::make('calories_burned')
                    ->required(),
                TextInput::make('photo')
                    ->required(),
                Select::make('member_id')
                    ->relationship('member', 'name')
                    ->required(),
            ]);
    }
}
