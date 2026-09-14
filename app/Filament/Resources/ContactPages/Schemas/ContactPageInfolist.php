<?php

namespace App\Filament\Resources\ContactPages\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ContactPageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('title'),
                TextEntry::make('address'),
                TextEntry::make('phone_1'),
                TextEntry::make('email_1'),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
