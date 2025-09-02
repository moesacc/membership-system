<?php

namespace App\Filament\Resources\MembershipDetails\Pages;

use App\Filament\Resources\MembershipDetails\MembershipDetailResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMembershipDetail extends EditRecord
{
    protected static string $resource = MembershipDetailResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
