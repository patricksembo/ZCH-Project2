<?php

namespace App\Filament\Resources\AudioClips;

use App\Filament\Resources\AudioClips\Pages\CreateAudioClip;
use App\Filament\Resources\AudioClips\Pages\EditAudioClip;
use App\Filament\Resources\AudioClips\Pages\ListAudioClips;
use App\Filament\Resources\AudioClips\Pages\ViewAudioClip;
use App\Filament\Resources\AudioClips\Schemas\AudioClipForm;
use App\Filament\Resources\AudioClips\Schemas\AudioClipInfolist;
use App\Filament\Resources\AudioClips\Tables\AudioClipsTable;
use App\Models\AudioClip;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AudioClipResource extends Resource
{
    protected static ?string $model = AudioClip::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMusicalNote;

    protected static string|UnitEnum|null $navigationGroup = 'Media';

    protected static ?string $navigationLabel = 'Audio Clips';

    protected static ?string $modelLabel = 'Audio Clip';

    protected static ?string $pluralModelLabel = 'Audio Clips';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return AudioClipForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AudioClipInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AudioClipsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAudioClips::route('/'),
            'create' => CreateAudioClip::route('/create'),
            'view' => ViewAudioClip::route('/{record}'),
            'edit' => EditAudioClip::route('/{record}/edit'),
        ];
    }
}
