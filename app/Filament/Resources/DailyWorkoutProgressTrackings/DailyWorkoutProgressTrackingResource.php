<?php

namespace App\Filament\Resources\DailyWorkoutProgressTrackings;

use App\Enums\NavigationGroup;
use App\Filament\Resources\DailyWorkoutProgressTrackings\Pages\CreateDailyWorkoutProgressTracking;
use App\Filament\Resources\DailyWorkoutProgressTrackings\Pages\EditDailyWorkoutProgressTracking;
use App\Filament\Resources\DailyWorkoutProgressTrackings\Pages\ListDailyWorkoutProgressTrackings;
use App\Filament\Resources\DailyWorkoutProgressTrackings\Schemas\DailyWorkoutProgressTrackingForm;
use App\Filament\Resources\DailyWorkoutProgressTrackings\Tables\DailyWorkoutProgressTrackingsTable;
use App\Models\DailyWorkoutProgressTracking;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DailyWorkoutProgressTrackingResource extends Resource
{
    protected static ?string $model = DailyWorkoutProgressTracking::class;
    protected static string | \UnitEnum | null $navigationGroup = NavigationGroup::General;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'DailyWorkoutProgressTracking';

    public static function form(Schema $schema): Schema
    {
        return DailyWorkoutProgressTrackingForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DailyWorkoutProgressTrackingsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDailyWorkoutProgressTrackings::route('/'),
            'create' => CreateDailyWorkoutProgressTracking::route('/create'),
            'edit' => EditDailyWorkoutProgressTracking::route('/{record}/edit'),
        ];
    }
}