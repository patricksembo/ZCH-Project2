<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use App\Support\Filament\ImageUploadField;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('patient_name')
                    ->label('Patient name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('department')
                    ->maxLength(255),
                Textarea::make('quote')
                    ->required()
                    ->rows(4)
                    ->columnSpanFull(),
                Select::make('rating')
                    ->options([
                        '5.0' => '5 stars',
                        '4.5' => '4.5 stars',
                        '4.0' => '4 stars',
                        '3.5' => '3.5 stars',
                        '3.0' => '3 stars',
                    ])
                    ->required()
                    ->default('5.0'),
                TextInput::make('date_label')
                    ->label('Date (e.g. March 2025)')
                    ->maxLength(255),
                ImageUploadField::make('photo', 'images/testimonials')
                    ->label('Photo (optional)'),
                TextInput::make('order')
                    ->numeric()
                    ->default(0),
            ]);
    }
}
