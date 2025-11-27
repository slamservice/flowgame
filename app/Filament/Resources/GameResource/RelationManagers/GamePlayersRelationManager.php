<?php

namespace App\Filament\Resources\GameResource\RelationManagers;

use App\Models\Player;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class GamePlayersRelationManager extends RelationManager
{
    protected static string $relationship = 'gamePlayers';

    protected static ?string $title = 'Convocati';

    protected static ?string $modelLabel = 'Giocatore';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\Select::make('player_id')
                    ->label('Giocatore')
                    ->options(function () {
                        $game = $this->getOwnerRecord();
                        $teamPlayerIds = $game->team->players->pluck('id');
                        $existingPlayerIds = $game->gamePlayers->pluck('player_id');

                        return Player::whereIn('id', $teamPlayerIds)
                            ->whereNotIn('id', $existingPlayerIds)
                            ->get()
                            ->mapWithKeys(fn ($p) => [$p->id => "#{$p->number} {$p->surname} {$p->name}"]);
                    })
                    ->required()
                    ->searchable(),
                Forms\Components\TextInput::make('jersey_number')
                    ->label('Numero Maglia')
                    ->numeric()
                    ->required()
                    ->minValue(0)
                    ->maxValue(99),
                Forms\Components\Toggle::make('is_starter')
                    ->label('Titolare')
                    ->default(false),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('player.surname')
            ->columns([
                Tables\Columns\TextColumn::make('jersey_number')
                    ->label('#')
                    ->sortable()
                    ->badge()
                    ->color('primary'),
                Tables\Columns\TextColumn::make('player.surname')
                    ->label('Cognome')
                    ->sortable(),
                Tables\Columns\TextColumn::make('player.name')
                    ->label('Nome'),
                Tables\Columns\IconColumn::make('is_starter')
                    ->label('Titolare')
                    ->boolean(),
                Tables\Columns\TextColumn::make('points')
                    ->label('Punti')
                    ->state(fn ($record) => $record->points),
                Tables\Columns\TextColumn::make('fouls')
                    ->label('Falli')
                    ->badge()
                    ->color(fn ($state) => $state >= 5 ? 'danger' : ($state >= 3 ? 'warning' : 'gray')),
            ])
            ->defaultSort('jersey_number')
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Aggiungi Convocato'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->label('Rimuovi'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
