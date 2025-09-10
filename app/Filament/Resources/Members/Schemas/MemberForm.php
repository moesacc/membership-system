<?php

namespace App\Filament\Resources\Members\Schemas;

use App\Enums\RoleEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class MemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Select::make('gender')
                    ->options([
                        'male' => 'Male',
                        'female' => 'Female',
                    ])
                    ->required(),
                DatePicker::make('dob')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('contact_no')
                    ->numeric()
                    ->required(),
                TextInput::make('emergency_no')
                    ->numeric(),
                Textarea::make('address')
                    ->required()
                    ->columnSpanFull(),
                MarkdownEditor::make('other_info')
                    ->columnSpanFull(),
                Select::make('role')
                    ->options(RoleEnum::class)
                    ->required()
            ]);
    }
}