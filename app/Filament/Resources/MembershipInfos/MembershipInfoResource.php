<?php

namespace App\Filament\Resources\MembershipInfos;

use App\Enums\NavigationGroup;
use App\Filament\Resources\MembershipInfos\Pages\CreateMembershipInfo;
use App\Filament\Resources\MembershipInfos\Pages\EditMembershipInfo;
use App\Filament\Resources\MembershipInfos\Pages\ListMembershipInfos;
use App\Filament\Resources\MembershipInfos\Schemas\MembershipInfoForm;
use App\Filament\Resources\MembershipInfos\Tables\MembershipInfosTable;
use App\Models\MembershipInfo;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MembershipInfoResource extends Resource
{
    protected static ?string $model = MembershipInfo::class;
    protected static string | \UnitEnum | null $navigationGroup = NavigationGroup::General;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'MembershipInfo';

    public static function form(Schema $schema): Schema
    {
        return MembershipInfoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MembershipInfosTable::configure($table);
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
            'index' => ListMembershipInfos::route('/'),
            'create' => CreateMembershipInfo::route('/create'),
            'edit' => EditMembershipInfo::route('/{record}/edit'),
        ];
    }
}