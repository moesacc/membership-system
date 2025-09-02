<?php

namespace App\Filament\Resources\DailyWorkoutProgressTrackings\Pages;

use App\Filament\Resources\DailyWorkoutProgressTrackings\DailyWorkoutProgressTrackingResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDailyWorkoutProgressTracking extends CreateRecord
{
    protected static string $resource = DailyWorkoutProgressTrackingResource::class;
}
