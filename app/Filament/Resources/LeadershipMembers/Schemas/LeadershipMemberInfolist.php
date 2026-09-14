<?php

namespace App\Filament\Resources\LeadershipMembers\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class LeadershipMemberInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('tier'),
                TextEntry::make('name'),
                TextEntry::make('title'),
                TextEntry::make('order'),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
