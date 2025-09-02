<?php

namespace App\Filament\Resources\DailyWorkoutProgressTrackings\Pages;

use App\Filament\Resources\DailyWorkoutProgressTrackings\DailyWorkoutProgressTrackingResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDailyWorkoutProgressTracking extends EditRecord
{
    protected static string $resource = DailyWorkoutProgressTrackingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
