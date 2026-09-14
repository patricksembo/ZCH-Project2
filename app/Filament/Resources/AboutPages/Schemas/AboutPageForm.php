<?php

namespace App\Filament\Resources\AboutPages\Schemas;

use App\Support\Filament\ImageUploadField;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class AboutPageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->default('About Page'),

                Tabs::make('About Page Sections')
                    ->tabs([
                        Tab::make('History')
                            ->schema([
                                TextInput::make('history_heading')->required(),
                                TextInput::make('history_tagline'),
                                Textarea::make('history_paragraph_1')->rows(3),
                                Textarea::make('history_paragraph_2')->rows(3),
                                TextInput::make('history_highlight_title'),
                                Textarea::make('history_highlight_text')->rows(2),
                                ImageUploadField::make('history_image', 'images/about'),
                                TextInput::make('history_image_caption'),
                            ])
                            ->columns(2),

                        Tab::make('Vision / Mission / Mandate')
                            ->schema([
                                Repeater::make('compass_cards')
                                    ->schema([
                                        TextInput::make('icon')->placeholder('fas fa-eye'),
                                        TextInput::make('title')->required(),
                                        Textarea::make('text')->rows(2)->required(),
                                    ])
                                    ->columns(3)
                                    ->collapsible()
                                    ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                                    ->defaultItems(3),
                            ]),

                        Tab::make('Core Values')
                            ->schema([
                                Repeater::make('core_values')
                                    ->schema([
                                        TextInput::make('icon')->placeholder('fas fa-handshake'),
                                        TextInput::make('label')->required(),
                                    ])
                                    ->columns(2)
                                    ->collapsible()
                                    ->itemLabel(fn (array $state): ?string => $state['label'] ?? null)
                                    ->defaultItems(12),
                            ]),

                        Tab::make('Training Legacy')
                            ->schema([
                                TextInput::make('training_heading')->required(),
                                ImageUploadField::make('training_image', 'images/services'),
                                TextInput::make('training_image_caption'),
                                Textarea::make('training_paragraph_1')->rows(3),
                                Textarea::make('training_paragraph_2')->rows(3),
                            ])
                            ->columns(2),

                        Tab::make('Milestones')
                            ->schema([
                                Repeater::make('milestones')
                                    ->schema([
                                        TextInput::make('year')->required(),
                                        TextInput::make('icon')->placeholder('fas fa-hospital'),
                                        TextInput::make('title')->required(),
                                        Textarea::make('text')->rows(2)->required(),
                                    ])
                                    ->columns(2)
                                    ->collapsible()
                                    ->itemLabel(fn (array $state): ?string => ($state['year'] ?? '').' - '.($state['title'] ?? ''))
                                    ->defaultItems(4),
                            ]),

                        Tab::make('Bottom CTA')
                            ->schema([
                                TextInput::make('bottom_cta_title'),
                                Textarea::make('bottom_cta_text')->rows(3),
                                TextInput::make('bottom_cta_button_1_text'),
                                TextInput::make('bottom_cta_button_1_url'),
                                TextInput::make('bottom_cta_button_2_text'),
                                TextInput::make('bottom_cta_button_2_url'),
                            ])
                            ->columns(2),
                    ]),
            ]);
    }
}
