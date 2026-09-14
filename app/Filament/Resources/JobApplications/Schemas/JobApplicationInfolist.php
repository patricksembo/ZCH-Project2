<?php

namespace App\Filament\Resources\JobApplications\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class JobApplicationInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextEntry::make('first_name'),
                TextEntry::make('last_name'),
                TextEntry::make('gender'),
                TextEntry::make('date_of_birth')->date(),
                TextEntry::make('national_id'),
                TextEntry::make('phone'),
                TextEntry::make('email'),
                TextEntry::make('address')->columnSpanFull(),
                TextEntry::make('department'),
                TextEntry::make('position_title'),
                TextEntry::make('employment_type'),
                TextEntry::make('years_experience'),
                TextEntry::make('highest_qualification'),
                TextEntry::make('institution_name'),
                TextEntry::make('year_completed'),
                TextEntry::make('certifications')->columnSpanFull(),
                TextEntry::make('cover_letter')->columnSpanFull(),
                TextEntry::make('created_at')
                    ->label('Submitted')
                    ->dateTime(),
            ]);
    }
}
