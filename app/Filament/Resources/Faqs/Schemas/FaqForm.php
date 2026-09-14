<?php

namespace App\Filament\Resources\Faqs\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FaqForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                TextInput::make('question')
                    ->required()
                    ->maxLength(255),
                Textarea::make('answer')
                    ->required()
                    ->rows(4),
                TextInput::make('category')
                    ->helperText('Optional: e.g. a department slug (surgical, maternal-child) to also show this FAQ on that department page')
                    ->maxLength(255),
                TextInput::make('order')
                    ->numeric()
                    ->default(0),
            ]);
    }
}
