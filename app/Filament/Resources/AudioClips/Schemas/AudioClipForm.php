<?php

namespace App\Filament\Resources\AudioClips\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AudioClipForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                TextInput::make('narrator')
                    ->maxLength(255),
                TextInput::make('duration_label')
                    ->label('Duration (e.g. 2:15 min)')
                    ->maxLength(255),
                Select::make('category')
                    ->options([
                        'patient-voices' => 'Patient Voices',
                        'health-talks' => 'Health Talks',
                        'staff-sessions' => 'Staff Sessions',
                    ]),
                FileUpload::make('audio_file')
                    ->disk('public_assets')
                    ->directory('audio')
                    ->visibility('public')
                    ->acceptedFileTypes(['audio/mpeg', 'audio/mp3', 'audio/wav'])
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->rows(3)
                    ->columnSpanFull(),
                TextInput::make('order')
                    ->numeric()
                    ->default(0),
            ]);
    }
}
