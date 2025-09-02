<?php

namespace App\Filament\Resources\MembershipInfos\Pages;

use App\Filament\Resources\MembershipInfos\MembershipInfoResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMembershipInfo extends EditRecord
{
    protected static string $resource = MembershipInfoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
