<?php

namespace App\Filament\Resources\LeadershipMembers\Schemas;

use App\Models\LeadershipMember;
use App\Support\Filament\ImageUploadField;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class LeadershipMemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('tier')
                    ->options([
                        LeadershipMember::TIER_DIRECTOR_GENERAL => 'Director General',
                        LeadershipMember::TIER_DEPUTY_DIRECTOR => 'Deputy Director',
                        LeadershipMember::TIER_SENIOR_MANAGEMENT => 'Senior Management',
                    ])
                    ->required()
                    ->default(LeadershipMember::TIER_SENIOR_MANAGEMENT),
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('title')
                    ->label('Job title')
                    ->maxLength(255),
                TextInput::make('order')
                    ->numeric()
                    ->default(0),
                ImageUploadField::make('photo', 'images/team'),
            ]);
    }
}
