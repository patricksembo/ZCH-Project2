<?php

namespace App\Filament\Resources\Doctors\Schemas;

use App\Support\Filament\ImageUploadField;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DoctorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('specialty')
                    ->maxLength(255),
                ImageUploadField::make('photo', 'images/team'),
                TextInput::make('order')
                    ->numeric()
                    ->default(0),
            ]);
    }
}
