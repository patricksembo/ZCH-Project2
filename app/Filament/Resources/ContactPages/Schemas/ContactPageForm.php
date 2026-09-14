<?php

namespace App\Filament\Resources\ContactPages\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ContactPageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->default('Contact Page')
                    ->columnSpanFull(),
                Textarea::make('address')
                    ->rows(2)
                    ->columnSpanFull(),
                TextInput::make('phone_1')->label('Phone 1'),
                TextInput::make('phone_2')->label('Phone 2'),
                TextInput::make('email_1')->label('Email 1')->email(),
                TextInput::make('email_2')->label('Email 2')->email(),
                Textarea::make('map_embed_url')
                    ->label('Google Maps embed URL')
                    ->helperText('The src="..." URL from a Google Maps embed iframe')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
