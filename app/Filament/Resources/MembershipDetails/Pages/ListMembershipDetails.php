<?php

namespace App\Filament\Resources\MembershipDetails\Pages;

use App\Filament\Resources\MembershipDetails\MembershipDetailResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMembershipDetails extends ListRecords
{
    protected static string $resource = MembershipDetailResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
