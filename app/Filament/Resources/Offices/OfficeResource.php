<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OfficeResource\Pages;
use App\Models\Office;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Schemas\Schema;

class OfficeResource extends Resource
{
    protected static ?string $model = Office::class;

    protected static ?string $navigationLabel = 'Офисы и помещения';

    protected static ?string $modelLabel = 'Помещение';

    protected static ?string $pluralModelLabel = 'Офисы и помещения';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Название помещения')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('number')
                    ->label('Номер кабинета')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(50),

                Forms\Components\Select::make('type')
                    ->label('Тип помещения')
                    ->options([
                        'office' => 'Офис',
                        'laboratory' => 'Лаборатория',
                        'warehouse' => 'Склад',
                        'server_room' => 'Серверная',
                        'meeting_room' => 'Переговорная',
                        'other' => 'Другое'
                    ])
                    ->required()
                    ->default('office'),

                Forms\Components\TextInput::make('floor')
                    ->label('Этаж')
                    ->maxLength(50),

                Forms\Components\TextInput::make('building')
                    ->label('Корпус/Здание')
                    ->maxLength(50),

                Forms\Components\TextInput::make('area')
                    ->label('Площадь (м²)')
                    ->numeric()
                    ->minValue(0),

                Forms\Components\Textarea::make('description')
                    ->label('Описание')
                    ->maxLength(65535)
                    ->rows(3),
            ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('number')
                    ->label('№ кабинета')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Название')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('type')
                    ->label('Тип')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'office' => 'Офис',
                        'laboratory' => 'Лаборатория',
                        'warehouse' => 'Склад',
                        'server_room' => 'Серверная',
                        'meeting_room' => 'Переговорная',
                        'other' => 'Другое',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('building')
                    ->label('Корпус')
                    ->sortable(),

                Tables\Columns\TextColumn::make('floor')
                    ->label('Этаж')
                    ->sortable(),

                Tables\Columns\TextColumn::make('equipment_count')
                    ->label('Кол-во оборудования')
                    ->counts('equipment')
                    ->sortable(),

                Tables\Columns\TextColumn::make('area')
                    ->label('Площадь (м²)')
                    ->numeric()
                    ->toggleable(isToggledHiddenByDefault: true),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOffices::route('/'),
            'create' => Pages\CreateOffice::route('/create'),
            'edit' => Pages\EditOffice::route('/{record}/edit'),
        ];
    }
}
