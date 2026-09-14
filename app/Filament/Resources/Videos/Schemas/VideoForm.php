<?php

namespace App\Filament\Resources\Videos\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class VideoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                TextInput::make('type')
                    ->label('Category badge')
                    ->placeholder('Hospital Update'),
                TextInput::make('embed_url')
                    ->label('Embed URL')
                    ->helperText('YouTube embed URL, e.g. https://www.youtube.com/embed/VIDEO_ID')
                    ->required()
                    ->url()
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
