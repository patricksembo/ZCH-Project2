<?php

namespace App\Filament\Resources\NewsPosts\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class NewsPostInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('title'),
                TextEntry::make('slug'),
                TextEntry::make('byline'),
                TextEntry::make('published_at')->date(),
                TextEntry::make('excerpt'),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
