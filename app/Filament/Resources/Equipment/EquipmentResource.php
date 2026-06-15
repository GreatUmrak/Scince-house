<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EquipmentResource\Pages;
use App\Models\Equipment;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Schemas\Schema;

class EquipmentResource extends Resource
{
    protected static ?string $model = Equipment::class;

    protected static ?string $navigationLabel = 'Оборудование';

    protected static ?string $modelLabel = 'Оборудование';

    protected static ?string $pluralModelLabel = 'Оборудование';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Forms\Components\TextInput::make('inventory_number')
                    ->label('Инвентарный номер')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(50),

                Forms\Components\TextInput::make('name')
                    ->label('Название оборудования')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Select::make('category_id')
                    ->label('Категория')
                    ->relationship('category', 'name')
                    ->required()
                    ->searchable()
                    ->preload(),

                Forms\Components\Select::make('office_id')
                    ->label('Офис/Помещение')
                    ->relationship('office', 'name')
                    ->searchable()
                    ->preload()
                    ->createOptionForm([
                        Forms\Components\TextInput::make('name')
                            ->label('Название помещения')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('number')
                            ->label('Номер кабинета')
                            ->required()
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
                            ->required(),
                    ]),

                Forms\Components\Select::make('status')
                    ->label('Статус')
                    ->options([
                        'active' => 'Активно',
                        'maintenance' => 'На обслуживании',
                        'repair' => 'В ремонте',
                        'decommissioned' => 'Списано'
                    ])
                    ->required()
                    ->default('active'),

                Forms\Components\Select::make('condition')
                    ->label('Состояние')
                    ->options([
                        'working' => 'Рабочее',
                        'needs_repair' => 'Требуется ремонт'
                    ])
                    ->required()
                    ->default('working'),

                Forms\Components\TextInput::make('model')
                    ->label('Модель')
                    ->maxLength(255),

                Forms\Components\TextInput::make('serial_number')
                    ->label('Серийный номер')
                    ->maxLength(255),

                Forms\Components\TextInput::make('manufacturer')
                    ->label('Производитель')
                    ->maxLength(255),

                Forms\Components\Textarea::make('description')
                    ->label('Описание')
                    ->rows(3),

                Forms\Components\DatePicker::make('purchase_date')
                    ->label('Дата приобретения')
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                        if ($state && $get('warranty_months')) {
                            $expiry = \Carbon\Carbon::parse($state)->addMonths($get('warranty_months'));
                            $set('warranty_expiry', $expiry->format('Y-m-d'));
                        }
                    }),

                Forms\Components\TextInput::make('price')
                    ->label('Стоимость')
                    ->numeric()
                    ->prefix('₽'),

                Forms\Components\TextInput::make('warranty_months')
                    ->label('Гарантия (месяцев)')
                    ->numeric()
                    ->default(0)
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                        if ($state && $get('purchase_date')) {
                            $expiry = \Carbon\Carbon::parse($get('purchase_date'))->addMonths($state);
                            $set('warranty_expiry', $expiry->format('Y-m-d'));
                        }
                    }),

                Forms\Components\DatePicker::make('warranty_expiry')
                    ->label('Гарантия до')
                    ->disabled()
                    ->dehydrated(true),
            ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('inventory_number')
                    ->label('Инв. номер')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Название')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('category.name')
                    ->label('Категория')
                    ->sortable(),

                Tables\Columns\TextColumn::make('office.name')
                    ->label('Офис')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Статус')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'maintenance' => 'warning',
                        'repair' => 'danger',
                        'decommissioned' => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'active' => 'Активно',
                        'maintenance' => 'На обслуживании',
                        'repair' => 'В ремонте',
                        'decommissioned' => 'Списано',
                    }),

                Tables\Columns\TextColumn::make('condition')
                    ->label('Состояние')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'working' => 'success',
                        'needs_repair' => 'danger',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'working' => 'Рабочее',
                        'needs_repair' => 'Требуется ремонт',
                    }),

                Tables\Columns\TextColumn::make('warranty_expiry')
                    ->label('Гарантия до')
                    ->date('d.m.Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('price')
                    ->label('Стоимость')
                    ->money('RUB')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('office')
                    ->relationship('office', 'name')
                    ->label('Офис'),

                Tables\Filters\SelectFilter::make('category')
                    ->relationship('category', 'name')
                    ->label('Категория'),

                Tables\Filters\SelectFilter::make('status')
                    ->label('Статус')
                    ->options([
                        'active' => 'Активно',
                        'maintenance' => 'На обслуживании',
                        'repair' => 'В ремонте',
                        'decommissioned' => 'Списано',
                    ]),

                Tables\Filters\SelectFilter::make('condition')
                    ->label('Состояние')
                    ->options([
                        'working' => 'Рабочее',
                        'needs_repair' => 'Требуется ремонт',
                    ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEquipment::route('/'),
            'create' => Pages\CreateEquipment::route('/create'),
            'edit' => Pages\EditEquipment::route('/{record}/edit'),
        ];
    }
}
