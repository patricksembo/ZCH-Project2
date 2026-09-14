<?php

namespace App\Filament\Resources\Services\Schemas;

use App\Support\Filament\ImageUploadField;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                TextInput::make('icon')
                    ->placeholder('fas fa-briefcase-medical'),
                TextInput::make('link_url')
                    ->label('Read more link')
                    ->helperText('Route name (e.g. frontend.departments.surgical) or full URL'),
                TextInput::make('order')
                    ->numeric()
                    ->default(0),
                ImageUploadField::make('image', 'images/services')
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
