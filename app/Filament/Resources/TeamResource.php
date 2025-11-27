<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TeamResource\Pages;
use App\Filament\Resources\TeamResource\RelationManagers;
use App\Models\Team;
use App\Models\Player;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class TeamResource extends Resource
{
    protected static ?string $model = Team::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Squadre';

    protected static ?string $modelLabel = 'Squadra';

    protected static ?string $pluralModelLabel = 'Squadre';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\Section::make('Informazioni Squadra')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nome Squadra')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('es. U19, Prima Squadra'),
                        Forms\Components\TextInput::make('club')
                            ->label('Societa')
                            ->required()
                            ->maxLength(255)
                            ->default('Aurora 1966 Trezzo'),
                        Forms\Components\CheckboxList::make('jersey_colors')
                            ->label('Colori Maglia')
                            ->options([
                                'Bianco' => 'Bianco',
                                'Nero' => 'Nero',
                                'Blu' => 'Blu',
                                'Rosso' => 'Rosso',
                                'Verde' => 'Verde',
                                'Giallo' => 'Giallo',
                                'Arancio' => 'Arancio',
                                'Viola' => 'Viola',
                                'Grigio' => 'Grigio',
                            ])
                            ->columns(3)
                            ->default(['Rosso', 'Bianco']),
                    ]),
                Forms\Components\Section::make('Giocatori')
                    ->schema([
                        Forms\Components\Select::make('players')
                            ->label('Giocatori della Squadra')
                            ->multiple()
                            ->relationship('players', 'surname')
                            ->getOptionLabelFromRecordUsing(fn (Player $record) => "#{$record->number} {$record->surname} {$record->name}")
                            ->preload()
                            ->searchable(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nome')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('club')
                    ->label('Societa')
                    ->searchable(),
                Tables\Columns\TextColumn::make('players_count')
                    ->label('Giocatori')
                    ->counts('players')
                    ->badge()
                    ->color('success'),
                Tables\Columns\TextColumn::make('jersey_colors')
                    ->label('Colori')
                    ->badge()
                    ->separator(', '),
            ])
            ->defaultSort('name')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\PlayersRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTeams::route('/'),
            'create' => Pages\CreateTeam::route('/create'),
            'edit' => Pages\EditTeam::route('/{record}/edit'),
        ];
    }
}
