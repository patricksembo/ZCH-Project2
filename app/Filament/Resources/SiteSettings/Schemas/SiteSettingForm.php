<?php

namespace App\Filament\Resources\SiteSettings\Schemas;

use App\Support\Filament\ImageUploadField;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class SiteSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->default('Site Settings'),

                Tabs::make('Site Settings Sections')
                    ->tabs([
                        Tab::make('Branding')
                            ->schema([
                                ImageUploadField::make('header_logo', 'images')
                                    ->label('Header logo'),
                                ImageUploadField::make('footer_logo', 'images')
                                    ->label('Footer logo'),
                                Textarea::make('footer_about_text')
                                    ->label('Footer about blurb')
                                    ->rows(3)
                                    ->columnSpanFull(),
                            ])
                            ->columns(2),

                        Tab::make('Contact Info')
                            ->schema([
                                Textarea::make('address')
                                    ->rows(2)
                                    ->columnSpanFull(),
                                TextInput::make('email')->email(),
                                TextInput::make('emergency_phone')
                                    ->helperText('Shown in the top emergency bar, e.g. 999'),
                                TextInput::make('toll_free_phone'),
                            ])
                            ->columns(2),

                        Tab::make('Ombudsman')
                            ->schema([
                                TextInput::make('ombudsman_phone'),
                                TextInput::make('ombudsman_email')->email(),
                            ])
                            ->columns(2),

                        Tab::make('Social Links')
                            ->schema([
                                TextInput::make('facebook_url')->url(),
                                TextInput::make('twitter_url')->url(),
                                TextInput::make('instagram_url')->url(),
                                TextInput::make('github_url')->url(),
                            ])
                            ->columns(2),

                        Tab::make('Footer')
                            ->schema([
                                TextInput::make('copyright_text')
                                    ->columnSpanFull(),
                            ]),
                    ]),
            ]);
    }
}
