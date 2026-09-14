<?php

namespace App\Filament\Resources\OrganizationPages\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class OrganizationPageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('title'),
                TextEntry::make('organogram_heading'),
                TextEntry::make('structure_heading'),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
