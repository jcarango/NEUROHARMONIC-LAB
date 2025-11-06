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
use Filament\Tables\Columns\BooleanColumn;
use Filament\Tables\Columns\TextColumn;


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
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\ViewAction;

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
                        ->acceptedFileTypes(['audio/mpeg', 'audio/x-wav', 'audio/ogg'])
                        ->maxSize(300 * 1024 * 1024) 
                        ->rules([
                            'file',
                            'mimetypes:audio/mpeg,audio/x-wav,audio/ogg',
                            'max:614400', 
                        ])
                        ->directory('uploads/audios')
                        ->preserveFilenames()
                        ->helperText('Sube un archivo de audio (MP3, WAV o OGG) de hasta 600 MB.')
                        ->required(),

                    Forms\Components\Toggle::make('is_active')
                        ->required(),
                ]),

            Repeater::make('gpios')
                ->schema([
                    Select::make('gpio_id') // Asegúrate de que coincida con el campo de tu tabla pivote
                        ->label('GPIO')
                        ->options(Gpio::pluck('name', 'id'))
                        ->searchable()
                        ->required(),

                    TextInput::make('inicio') // Campo correspondiente al pivote
                        ->label('Inicio')
                        ->numeric()
                        ->required(),

                    TextInput::make('duracion') // Campo correspondiente al pivote
                        ->label('Duración')
                        ->numeric()
                        ->required(),
                ])
                ->defaultItems(1) // Opcional: agrega un elemento por defecto
                ->required()
                ->columns(3)
                ->columnSpan('full'),
                ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nombre')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('description')
                    ->label('Descripción')
                    ->limit(50),
                Tables\Columns\BooleanColumn::make('is_active')
                    ->label('Activo'),
                Tables\Columns\TextColumn::make('gpios_summary') // Nueva columna para GPIOs
                    ->label('GPIOs')
                ->formatStateUsing(function ($record) {
                    // Mapear los GPIOs y mostrar su información
                    return $record->gpios->map(function ($gpio) {
                        return "{$gpio->name} (Inicio: {$gpio->pivot->inicio}, Duración: {$gpio->pivot->duracion})";
                    })->join(', ');
                })
                ->wrap() // Permitir texto en varias líneas
                ->sortable()
                ->searchable(),
        ])
        ->actions([
            Tables\Actions\ViewAction::make(),
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
            Tables\Actions\Action::make('execute')  // Acción personalizada "Ejecutar"
                ->label('Ejecutar')
                ->icon('heroicon-o-play')
                ->modalHeading('Ejecutar Terapia')
                ->modalButton('Cerrar')
                ->modalContent(function (Therapy $record) {
                // Prepara los datos de la terapia y la secuencia GPIO
                    $gpioSequence = $record->gpios->map(function ($gpio) {
                    return [
                        'id' => $gpio->id,
                        'name' => $gpio->name,
                        'pin' => $gpio->pin_number,
                        'inicio' => $gpio->pivot->inicio,
                        'duracion' => $gpio->pivot->duracion,
                    ];
                });

                return view('therapies.modal-play', [
                    'record' => $record,
                    'gpioSequence' => $gpioSequence,
                ]);
            })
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