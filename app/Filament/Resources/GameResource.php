<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GameResource\Pages;
use App\Filament\Resources\GameResource\RelationManagers;
use App\Models\Game;
use App\Models\Team;
use App\Models\Opponent;
use App\Models\Referee;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GameResource extends Resource
{
    protected static ?string $model = Game::class;

    protected static ?string $navigationIcon = 'heroicon-o-trophy';

    protected static ?string $navigationLabel = 'Partite';

    protected static ?string $modelLabel = 'Partita';

    protected static ?string $pluralModelLabel = 'Partite';

    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Wizard::make([
                    Forms\Components\Wizard\Step::make('Squadra')
                        ->schema([
                            Forms\Components\Select::make('team_id')
                                ->label('Squadra')
                                ->relationship('team', 'name')
                                ->required()
                                ->preload(),
                        ]),
                    Forms\Components\Wizard\Step::make('Avversario')
                        ->schema([
                            Forms\Components\Select::make('opponent_id')
                                ->label('Avversario')
                                ->relationship('opponent', 'name')
                                ->preload()
                                ->searchable()
                                ->createOptionForm([
                                    Forms\Components\TextInput::make('name')
                                        ->label('Nome Squadra')
                                        ->required(),
                                ]),
                            Forms\Components\TextInput::make('opponent_name')
                                ->label('Nome Avversario (se non in lista)')
                                ->maxLength(255),
                        ]),
                    Forms\Components\Wizard\Step::make('Arbitro')
                        ->schema([
                            Forms\Components\Select::make('referee_id')
                                ->label('Arbitro')
                                ->relationship('referee', 'name')
                                ->preload()
                                ->searchable()
                                ->createOptionForm([
                                    Forms\Components\TextInput::make('name')
                                        ->label('Nome Arbitro')
                                        ->required(),
                                ]),
                            Forms\Components\TextInput::make('referee_name')
                                ->label('Nome Arbitro (se non in lista)')
                                ->maxLength(255),
                        ]),
                    Forms\Components\Wizard\Step::make('Dettagli Partita')
                        ->schema([
                            Forms\Components\Grid::make(2)
                                ->schema([
                                    Forms\Components\DatePicker::make('game_date')
                                        ->label('Data')
                                        ->required()
                                        ->default(now())
                                        ->displayFormat('d/m/Y'),
                                    Forms\Components\TimePicker::make('start_time')
                                        ->label('Ora Inizio')
                                        ->default(now()->format('H:i')),
                                ]),
                            Forms\Components\Grid::make(2)
                                ->schema([
                                    Forms\Components\Toggle::make('is_home')
                                        ->label('In Casa')
                                        ->default(true),
                                    Forms\Components\Select::make('jersey_color')
                                        ->label('Colore Maglia')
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
                                        ->default('Rosso'),
                                ]),
                            Forms\Components\Select::make('attack_direction')
                                ->label('Attacco Q1-Q2')
                                ->options([
                                    'front' => 'Davanti alla panchina',
                                    'away' => 'Lontano dalla panchina',
                                ])
                                ->default('front'),
                        ]),
                ])->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('game_date')
                    ->label('Data')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('team.name')
                    ->label('Squadra')
                    ->sortable(),
                Tables\Columns\TextColumn::make('opponent_display_name')
                    ->label('Avversario')
                    ->getStateUsing(fn (Game $record) => $record->opponent_display_name),
                Tables\Columns\TextColumn::make('score')
                    ->label('Risultato')
                    ->getStateUsing(fn (Game $record) => "{$record->score_us} - {$record->score_them}")
                    ->badge()
                    ->color(fn (Game $record) => match(true) {
                        $record->score_us > $record->score_them => 'success',
                        $record->score_us < $record->score_them => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('status')
                    ->label('Stato')
                    ->badge()
                    ->color(fn (string $state) => match($state) {
                        'prepared' => 'warning',
                        'in_progress' => 'info',
                        'finished' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state) => match($state) {
                        'prepared' => 'Preparata',
                        'in_progress' => 'In Corso',
                        'finished' => 'Terminata',
                        default => $state,
                    }),
                Tables\Columns\IconColumn::make('is_home')
                    ->label('Casa')
                    ->boolean(),
            ])
            ->defaultSort('game_date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Stato')
                    ->options([
                        'prepared' => 'Preparata',
                        'in_progress' => 'In Corso',
                        'finished' => 'Terminata',
                    ]),
                Tables\Filters\SelectFilter::make('team_id')
                    ->label('Squadra')
                    ->relationship('team', 'name'),
            ])
            ->actions([
                Tables\Actions\Action::make('play')
                    ->label('Gioca')
                    ->icon('heroicon-o-play')
                    ->color('success')
                    ->url(fn (Game $record) => route('game.play', $record))
                    ->visible(fn (Game $record) => $record->status !== 'finished'),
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
            RelationManagers\GamePlayersRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGames::route('/'),
            'create' => Pages\CreateGame::route('/create'),
            'edit' => Pages\EditGame::route('/{record}/edit'),
        ];
    }
}
