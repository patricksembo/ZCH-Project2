<?php

namespace App\Filament\Resources\Departments\RelationManagers;

use App\Support\Filament\ImageUploadField;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UnitsRelationManager extends RelationManager
{
    protected static string $relationship = 'units';

    protected static ?string $title = 'Units';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->required()
                    ->maxLength(255)
                    ->helperText('Used in the on-page unit selector URL fragment, e.g. #urology'),
                TextInput::make('order')
                    ->numeric()
                    ->default(0),
                ImageUploadField::make('hero_image', 'images/services')
                    ->label('Hero image'),
                ImageUploadField::make('content_image', 'images/services')
                    ->label('Overview image'),
                Textarea::make('content_text')
                    ->label('Overview text')
                    ->rows(3)
                    ->columnSpanFull(),
                Repeater::make('services')
                    ->label('Core services & functions')
                    ->simple(
                        TextInput::make('service')->required(),
                    )
                    ->defaultItems(4)
                    ->collapsible()
                    ->columnSpanFull(),
                Textarea::make('hours')
                    ->label('Operating hours')
                    ->rows(3)
                    ->columnSpanFull(),
                TextInput::make('contact_phone'),
                TextInput::make('contact_email')
                    ->label('Contact email'),
                Textarea::make('summary')
                    ->rows(3)
                    ->columnSpanFull(),
                Repeater::make('related_units')
                    ->label('"Units under this department" list shown with this unit')
                    ->simple(
                        TextInput::make('unit')->required(),
                    )
                    ->defaultItems(3)
                    ->collapsible()
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->defaultSort('order')
            ->columns([
                TextColumn::make('title')
                    ->searchable(),
                TextColumn::make('slug'),
                TextColumn::make('order')
                    ->sortable(),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
