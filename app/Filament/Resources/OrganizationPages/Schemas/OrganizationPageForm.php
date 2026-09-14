<?php

namespace App\Filament\Resources\OrganizationPages\Schemas;

use App\Support\Filament\ImageUploadField;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class OrganizationPageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->default('Organization Charts'),

                Tabs::make('Organization Chart Sections')
                    ->tabs([
                        Tab::make('Organogram')
                            ->schema([
                                TextInput::make('organogram_heading')->required(),
                                Textarea::make('organogram_intro')->rows(2),
                                ImageUploadField::make('organogram_image', 'images/gallery'),
                            ]),

                        Tab::make('Organisational Structure')
                            ->schema([
                                TextInput::make('structure_heading')->required(),
                                Textarea::make('structure_intro')->rows(2),
                                ImageUploadField::make('structure_image', 'images/gallery'),
                            ]),

                        Tab::make('Bottom CTA')
                            ->schema([
                                TextInput::make('cta_title'),
                                Textarea::make('cta_text')->rows(3),
                                TextInput::make('cta_button_1_text'),
                                TextInput::make('cta_button_1_url'),
                                TextInput::make('cta_button_2_text'),
                                TextInput::make('cta_button_2_url'),
                            ])
                            ->columns(2),
                    ]),
            ]);
    }
}
