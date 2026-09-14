<?php

namespace App\Filament\Resources\AudioClips\Pages;

use App\Filament\Resources\AudioClips\AudioClipResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditAudioClip extends EditRecord
{
    protected static string $resource = AudioClipResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
