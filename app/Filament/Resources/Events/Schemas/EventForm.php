<?php

namespace App\Filament\Resources\Events\Schemas;

use App\Support\Filament\ImageUploadField;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                DatePicker::make('date')
                    ->required(),
                TextInput::make('venue'),
                TextInput::make('type')
                    ->placeholder('Outreach, Clinic, Training...'),
                ImageUploadField::make('image', 'images/gallery')
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
