<?php

namespace App\Filament\Resources\MembershipDetails\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MembershipDetailsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('body_weight')
                    ->searchable(),
                TextColumn::make('height')
                    ->searchable(),
                TextColumn::make('bmi')
                    ->searchable(),
                TextColumn::make('fat')
                    ->searchable(),
                TextColumn::make('muscle')
                    ->searchable(),
                TextColumn::make('blood_pressure')
                    ->searchable(),
                TextColumn::make('goal')
                    ->searchable(),
                TextColumn::make('medical')
                    ->searchable(),
                TextColumn::make('member.name')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
