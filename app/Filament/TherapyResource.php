<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TherapyResource\Pages;
use App\Filament\Resources\TherapyResource\RelationManagers;
use App\Models\Therapy;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Section;
use Illuminate\Support\Collection;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Tables\Columns\ImageColumn;
use Filament\Panel;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TimePicker;
use Illuminate\Support\Facades\Storage;
use App\Models\Gpio;

class TherapyResource extends Resource
{
    protected static ?string $model = Therapy::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public function rules()
    {
        return [
            'audio' => 'required|file|mimetypes:audio/mpeg,audio/wav,audio/ogg|max:819200',
        ];
    }

   public static function form(Form $form): Form
    {
        return $form->schema([
            // Primera Sección: Información de la Terapia
            Section::make('Creación de Terapia')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->required()
                        ->maxLength(255),
                    
                    Forms\Components\Textarea::make('description')
                        ->maxLength(255),

                    Forms\Components\FileUpload::make('audio')
                        ->label('Audio File')
                        ->acceptedFileTypes(['audio/mp3', 'audio/wav', 'audio/ogg'])
                        ->maxSize(800 * 1024)
                        ->directory('/audios')
                        ->preserveFilenames(),

                    Forms\Components\Toggle::make('is_active')
                        ->required(),
                ]),

                Forms\Components\Repeater::make('gpios')
                    ->schema([
                        Select::make('gpio_id')
                            ->label('GPIO')
                            ->options(Gpio::pluck('name', 'id'))
                            ->searchable()
                            ->required(),
                        TextInput::make('inicio')
                            ->label('Inicio')
                            ->numeric()
                            ->required(),
                        TextInput::make('duracion')
                            ->label('Duración')
                            ->numeric()
                            ->required(),
                    ])
                    ->minItems(1)
                    ->required()
                    ->columnSpan('full'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\BooleanColumn::make('is_active')->label('Activo'),
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('description')->limit(50),
                Tables\Columns\TextColumn::make('gpios_count')->counts('gpios'),
            ])
            ->filters([
                Tables\Filters\Filter::make('Active')->query(fn ($query) => $query->where('is_active', true)),
            ])
            ->actions([
                Tables\Actions\Action::make('play')
                    ->label('Reproducir')
                    ->modalHeading('Reproducir Audio')
                    ->modalWidth('lg')
                    ->modalActions([])
                    ->mountUsing(fn (Therapy $record) => [
                        'audioUrl' => Storage::url($record->audio),
                        'therapyName' => $record->name,
            ])
    ->form([
        Forms\Components\View::make('therapies.audio-player')
            ->data(fn ($state) => $state)
    ])
    ->color('success')
    ->icon('heroicon-o-play'),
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
            'index' => Pages\ListTherapies::route('/'),
            'create' => Pages\CreateTherapy::route('/create'),
            'edit' => Pages\EditTherapy::route('/{record}/edit'),
        ];
    }

    public static function afterSave(Therapy $therapy, array $data): void
    {
        if (isset($data['gpios_data']) && is_array($data['gpios_data'])) {
            $gpios = [];
            foreach ($data['gpios_data'] as $gpio) {
                if (!empty($gpio['id'])) {
                    $gpios[$gpio['id']] = [
                        'id' => $gpio['id'],
                        'inicio' => $gpio['inicio'],
                        'duracion' => $gpio['duracion']
                    ];
                }
            }
            // Sincroniza los datos en la tabla pivote
            $therapy->gpios()->sync($gpios);
        }
    }
}