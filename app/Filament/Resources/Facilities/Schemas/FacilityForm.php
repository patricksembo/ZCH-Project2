<?php

namespace App\Filament\Resources\Facilities\Schemas;

use App\Support\Filament\ImageUploadField;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FacilityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                TextInput::make('tag')
                    ->maxLength(255),
                TextInput::make('icon')
                    ->placeholder('fas fa-bed'),
                TextInput::make('order')
                    ->numeric()
                    ->default(0),
                ImageUploadField::make('image', 'images/facilities')
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
