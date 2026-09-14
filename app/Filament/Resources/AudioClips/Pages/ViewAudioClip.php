<?php

namespace App\Filament\Resources\AudioClips\Pages;

use App\Filament\Resources\AudioClips\AudioClipResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAudioClip extends ViewRecord
{
    protected static string $resource = AudioClipResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
