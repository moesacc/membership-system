<?php

namespace App\Filament\Resources\DailyWorkoutProgressTrackings\Pages;

use App\Filament\Resources\DailyWorkoutProgressTrackings\DailyWorkoutProgressTrackingResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDailyWorkoutProgressTrackings extends ListRecords
{
    protected static string $resource = DailyWorkoutProgressTrackingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
