<?php

namespace App\Filament\Resources\Photos\Schemas;

use App\Support\Filament\ImageUploadField;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PhotoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                TextInput::make('order')
                    ->numeric()
                    ->default(0),
                ImageUploadField::make('image', 'images/gallery')
                    ->label('Thumbnail image'),
                ImageUploadField::make('full_image', 'images/gallery')
                    ->label('Full-size image (optional, for lightbox)'),
                Textarea::make('description')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
