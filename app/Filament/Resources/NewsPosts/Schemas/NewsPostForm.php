<?php

namespace App\Filament\Resources\NewsPosts\Schemas;

use App\Support\Filament\ImageUploadField;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class NewsPostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (string $state, callable $set, ?string $old, callable $get): void {
                        if (blank($get('slug')) || $get('slug') === \Illuminate\Support\Str::slug($old)) {
                            $set('slug', \Illuminate\Support\Str::slug($state));
                        }
                    }),
                TextInput::make('slug')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                TextInput::make('byline')
                    ->helperText('e.g. "Featured article / Zomba Central Hospital" or "By James Anderson"')
                    ->columnSpanFull(),
                DatePicker::make('published_at'),
                Toggle::make('is_featured'),
                ImageUploadField::make('featured_image', 'images/news')
                    ->columnSpanFull(),
                Textarea::make('excerpt')
                    ->rows(3)
                    ->columnSpanFull(),
                Textarea::make('body')
                    ->rows(10)
                    ->columnSpanFull(),
            ]);
    }
}
