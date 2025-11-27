<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RefereeResource\Pages;
use App\Models\Referee;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class RefereeResource extends Resource
{
    protected static ?string $model = Referee::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-scale';

    protected static ?string $navigationLabel = 'Arbitri';

    protected static ?string $modelLabel = 'Arbitro';

    protected static ?string $pluralModelLabel = 'Arbitri';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\TextInput::make('name')
                    ->label('Nome Arbitro')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('es. Mario Rossi'),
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
                Tables\Columns\TextColumn::make('average_rating')
                    ->label('Voto Medio')
                    ->state(fn (Referee $record) => $record->average_rating ? number_format($record->average_rating, 1) : '-')
                    ->badge()
                    ->color(fn (Referee $record) => match(true) {
                        $record->average_rating === null => 'gray',
                        $record->average_rating >= 4 => 'success',
                        $record->average_rating >= 3 => 'warning',
                        default => 'danger',
                    }),
                Tables\Columns\TextColumn::make('ratings_count')
                    ->label('Valutazioni')
                    ->state(fn (Referee $record) => $record->ratings_count),
                Tables\Columns\TextColumn::make('games_count')
                    ->label('Partite')
                    ->counts('games')
                    ->badge()
                    ->color('info'),
            ])
            ->defaultSort('name')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->before(function (Referee $record) {
                        if ($record->games()->count() > 0) {
                            throw new \Exception('Non puoi eliminare un arbitro con partite associate.');
                        }
                    }),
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReferees::route('/'),
            'create' => Pages\CreateReferee::route('/create'),
            'edit' => Pages\EditReferee::route('/{record}/edit'),
        ];
    }
}
