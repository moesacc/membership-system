<?php

namespace App\Filament\Resources\MembershipDetails\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class MembershipDetailForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('body_weight')
                    ->required(),
                TextInput::make('height')
                    ->required(),
                TextInput::make('bmi')
                    ->required(),
                TextInput::make('fat')
                    ->required(),
                TextInput::make('muscle')
                    ->required(),
                Textarea::make('wcal_measurement')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('blood_pressure')
                    ->required(),
                TextInput::make('goal')
                    ->required(),
                TextInput::make('medical'),
                Select::make('member_id')
                    ->relationship('member', 'name')
                    ->required(),
            ]);
    }
}
