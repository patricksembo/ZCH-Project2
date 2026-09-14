<?php

namespace App\Filament\Resources\Departments\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DepartmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->helperText('Used in the URL, e.g. /departments/{slug}'),
                TextInput::make('order')
                    ->numeric()
                    ->default(0),
                Textarea::make('hero_text')
                    ->label('Department intro (shown at the top of every unit page)')
                    ->rows(2)
                    ->columnSpanFull(),
                Repeater::make('faqs')
                    ->label('Department FAQs')
                    ->schema([
                        TextInput::make('question')->required(),
                        Textarea::make('answer')->rows(2)->required(),
                    ])
                    ->columns(2)
                    ->collapsible()
                    ->itemLabel(fn (array $state): ?string => $state['question'] ?? null)
                    ->defaultItems(2)
                    ->columnSpanFull(),
            ]);
    }
}
