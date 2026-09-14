<?php

namespace App\Filament\Resources\AppointmentRequests\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class AppointmentRequestInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('email'),
                TextEntry::make('department'),
                TextEntry::make('doctor'),
                TextEntry::make('appointment_date')->date(),
                TextEntry::make('appointment_time'),
                TextEntry::make('created_at')
                    ->label('Received')
                    ->dateTime(),
            ]);
    }
}
