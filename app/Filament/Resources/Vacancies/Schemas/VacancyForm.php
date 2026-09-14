<?php

namespace App\Filament\Resources\Vacancies\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class VacancyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                Select::make('category')
                    ->options([
                        'clinical' => 'Clinical',
                        'nursing' => 'Nursing',
                        'administrative' => 'Administrative',
                        'support-services' => 'Support Services',
                    ]),
                DatePicker::make('date')
                    ->label('Closing date'),
                TextInput::make('type')
                    ->placeholder('Full-time, Contract, Locum...'),
                Textarea::make('description')
                    ->rows(3)
                    ->columnSpanFull(),
                FileUpload::make('file')
                    ->label('Vacancy notice (PDF, optional)')
                    ->disk('public_assets')
                    ->directory('vacancies')
                    ->visibility('public')
                    ->acceptedFileTypes(['application/pdf'])
                    ->columnSpanFull(),
            ]);
    }
}
