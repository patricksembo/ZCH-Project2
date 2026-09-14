<?php

namespace App\Filament\Resources\Downloads\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class DownloadInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('title'),
                TextEntry::make('category'),
                TextEntry::make('date')->date(),
                TextEntry::make('type'),
                TextEntry::make('description'),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
