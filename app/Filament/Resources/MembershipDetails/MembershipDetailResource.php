<?php

namespace App\Filament\Resources\MembershipDetails;

use App\Enums\NavigationGroup;
use App\Filament\Resources\MembershipDetails\Pages\CreateMembershipDetail;
use App\Filament\Resources\MembershipDetails\Pages\EditMembershipDetail;
use App\Filament\Resources\MembershipDetails\Pages\ListMembershipDetails;
use App\Filament\Resources\MembershipDetails\Schemas\MembershipDetailForm;
use App\Filament\Resources\MembershipDetails\Tables\MembershipDetailsTable;
use App\Models\MembershipDetail;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MembershipDetailResource extends Resource
{
    protected static ?string $model = MembershipDetail::class;
    protected static string | \UnitEnum | null $navigationGroup = NavigationGroup::General;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'MembershipDetail';

    public static function form(Schema $schema): Schema
    {
        return MembershipDetailForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MembershipDetailsTable::configure($table);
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
            'index' => ListMembershipDetails::route('/'),
            'create' => CreateMembershipDetail::route('/create'),
            'edit' => EditMembershipDetail::route('/{record}/edit'),
        ];
    }
}