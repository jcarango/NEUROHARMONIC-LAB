<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GpioResource\Pages;
use App\Filament\Resources\GpioResource\RelationManagers;
use App\Models\Gpio;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

use Filament\Forms\Components\Section;
use Illuminate\Support\Collection;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Tables\Columns\ImageColumn;
use Filament\Panel;

class GpioResource extends Resource
{
    protected static ?string $model = Gpio::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Puertos GPIO')
                    ->columns(3)
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->placeHolder('Nombre(s)')
                            ->hiddenLabel()
                            ->label('Nombre')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('pin_number')
                            ->required()
                            ->placeHolder('Número')
                            ->hiddenLabel()
                            ->label('Número')
                            ->maxLength(3),
                        Forms\Components\Toggle::make('state')
                            ->label('Estado')
                            ->required(),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Activo')
                            ->required(),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Activo')
                    ->boolean(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nombre')
                    ->searchable(),
                Tables\Columns\TextColumn::make('pin_number')
                    ->label('Puerto')
                    ->searchable(),
                Tables\Columns\IconColumn::make('state')
                    ->label('On - Off')
                    ->boolean(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                    Tables\Actions\BulkActionGroup::make([
                    //ExportBulkAction::make(),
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
            'index' => Pages\ListGpios::route('/'),
            'create' => Pages\CreateGpio::route('/create'),
            'edit' => Pages\EditGpio::route('/{record}/edit'),
        ];
    }
}
