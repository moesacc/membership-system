<?php

namespace App\Filament\Resources\MembershipInfos\Pages;

use App\Filament\Resources\MembershipInfos\MembershipInfoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMembershipInfos extends ListRecords
{
    protected static string $resource = MembershipInfoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
