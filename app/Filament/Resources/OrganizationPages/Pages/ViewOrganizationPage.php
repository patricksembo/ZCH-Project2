<?php

namespace App\Filament\Resources\OrganizationPages\Pages;

use App\Filament\Resources\OrganizationPages\OrganizationPageResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewOrganizationPage extends ViewRecord
{
    protected static string $resource = OrganizationPageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
