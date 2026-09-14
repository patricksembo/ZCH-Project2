<?php

namespace App\Filament\Resources\Downloads\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DownloadForm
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
                        'forms' => 'Forms',
                        'guides' => 'Service Guides',
                        'policies' => 'Policies',
                        'patient-info' => 'Patient Information',
                    ]),
                DatePicker::make('date'),
                TextInput::make('type')
                    ->placeholder('Form, Guide, Policy, Patient Info...'),
                Textarea::make('description')
                    ->rows(3)
                    ->columnSpanFull(),
                FileUpload::make('file')
                    ->label('Document (PDF)')
                    ->disk('public_assets')
                    ->directory('downloads')
                    ->visibility('public')
                    ->acceptedFileTypes(['application/pdf'])
                    ->columnSpanFull(),
            ]);
    }
}
