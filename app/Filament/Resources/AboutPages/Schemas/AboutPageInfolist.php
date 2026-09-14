<?php

namespace App\Filament\Resources\AboutPages\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class AboutPageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('title'),
                TextEntry::make('history_heading'),
                TextEntry::make('training_heading'),
                TextEntry::make('bottom_cta_title'),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
