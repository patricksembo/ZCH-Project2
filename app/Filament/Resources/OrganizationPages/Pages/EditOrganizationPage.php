<?php

namespace App\Filament\Resources\OrganizationPages\Pages;

use App\Filament\Resources\OrganizationPages\OrganizationPageResource;
use App\Models\OrganizationPage;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditOrganizationPage extends EditRecord
{
    protected static string $resource = OrganizationPageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        return OrganizationPage::normalizeFormImageData($data);
    }
}
