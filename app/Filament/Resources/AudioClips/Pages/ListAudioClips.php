<?php

namespace App\Filament\Resources\AudioClips\Pages;

use App\Filament\Resources\AudioClips\AudioClipResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAudioClips extends ListRecords
{
    protected static string $resource = AudioClipResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
