<?php

namespace App\Filament\Resources\OrganizationPages;

use App\Filament\Resources\OrganizationPages\Pages\CreateOrganizationPage;
use App\Filament\Resources\OrganizationPages\Pages\EditOrganizationPage;
use App\Filament\Resources\OrganizationPages\Pages\ListOrganizationPages;
use App\Filament\Resources\OrganizationPages\Pages\ViewOrganizationPage;
use App\Filament\Resources\OrganizationPages\Schemas\OrganizationPageForm;
use App\Filament\Resources\OrganizationPages\Schemas\OrganizationPageInfolist;
use App\Filament\Resources\OrganizationPages\Tables\OrganizationPagesTable;
use App\Models\OrganizationPage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class OrganizationPageResource extends Resource
{
    protected static ?string $model = OrganizationPage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShare;

    protected static string|UnitEnum|null $navigationGroup = 'Pages';

    protected static ?string $navigationLabel = 'Organization Charts';

    protected static ?string $modelLabel = 'Organization Charts';

    protected static ?string $pluralModelLabel = 'Organization Charts';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return OrganizationPageForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return OrganizationPageInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OrganizationPagesTable::configure($table);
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
            'index' => ListOrganizationPages::route('/'),
            'create' => CreateOrganizationPage::route('/create'),
            'view' => ViewOrganizationPage::route('/{record}'),
            'edit' => EditOrganizationPage::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return OrganizationPage::query()->count() === 0;
    }
}
