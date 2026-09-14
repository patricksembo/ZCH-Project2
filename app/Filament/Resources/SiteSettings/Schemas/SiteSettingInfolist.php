<?php

namespace App\Filament\Resources\SiteSettings\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class SiteSettingInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('title'),
                TextEntry::make('address'),
                TextEntry::make('email'),
                TextEntry::make('emergency_phone'),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
