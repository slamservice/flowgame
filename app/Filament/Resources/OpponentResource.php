<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OpponentResource\Pages;
use App\Models\Opponent;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class OpponentResource extends Resource
{
    protected static ?string $model = Opponent::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-shield-exclamation';

    protected static ?string $navigationLabel = 'Avversari';

    protected static ?string $modelLabel = 'Avversario';

    protected static ?string $pluralModelLabel = 'Avversari';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\TextInput::make('name')
                    ->label('Nome Squadra')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('es. Basket Vimercate'),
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
                    ->before(function (Opponent $record) {
                        if ($record->games()->count() > 0) {
                            throw new \Exception('Non puoi eliminare un avversario con partite associate.');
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
            'index' => Pages\ListOpponents::route('/'),
            'create' => Pages\CreateOpponent::route('/create'),
            'edit' => Pages\EditOpponent::route('/{record}/edit'),
        ];
    }
}
