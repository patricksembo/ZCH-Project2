<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class TestimonialInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('patient_name'),
                TextEntry::make('department'),
                TextEntry::make('quote'),
                TextEntry::make('rating'),
                TextEntry::make('date_label'),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
