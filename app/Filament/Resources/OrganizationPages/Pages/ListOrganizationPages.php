<?php

namespace App\Filament\Resources\OrganizationPages\Pages;

use App\Filament\Resources\OrganizationPages\OrganizationPageResource;
use App\Models\OrganizationPage;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOrganizationPages extends ListRecords
{
    protected static string $resource = OrganizationPageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->visible(fn (): bool => OrganizationPage::query()->count() === 0),
        ];
    }
}
