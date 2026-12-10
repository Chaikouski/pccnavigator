<?php

namespace App\Filament\Resources\Leads;

use App\Filament\Resources\Leads\Pages;
use App\Models\Lead;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class LeadResource extends Resource
{
    protected static ?string $model = Lead::class;

    protected static ?string $navigationLabel = 'Заявки с сайта';
    protected static ?string $modelLabel = 'Заявку';
    protected static ?string $pluralModelLabel = 'Заявки';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Детали обращения')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Select::make('type')
                            ->label('Направление запроса')
                            ->options([
                                'b2b' => 'Оптовые поставки (B2B)',
                                'stm' => 'Контрактное производство (СТМ)',
                            ])
                            ->required(),

                        Select::make('status')
                            ->label('Статус обработки')
                            ->options([
                                'new' => 'Новая',
                                'in_progress' => 'В работе',
                                'done' => 'Обработана',
                            ])
                            ->default('new')
                            ->required(),

                        TextInput::make('name')
                            ->label('Контактное лицо')
                            ->required(),

                        TextInput::make('company')
                            ->label('Организация'),

                        TextInput::make('phone')
                            ->label('Телефон')
                            ->required(),

                        TextInput::make('email')
                            ->label('Email'),

                        Textarea::make('message')
                            ->label('Комментарий / детали заказа')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->label('Дата')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),

                TextColumn::make('type')
                    ->label('Тип')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'b2b' => 'Опт (B2B)',
                        'stm' => 'СТМ',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'b2b' => 'info',
                        'stm' => 'warning',
                        default => 'gray',
                    }),

                TextColumn::make('name')
                    ->label('Клиент')
                    ->searchable(),

                TextColumn::make('company')
                    ->label('Компания')
                    ->searchable(),

                TextColumn::make('phone')
                    ->label('Телефон')
                    ->searchable(),

                SelectColumn::make('status')
                    ->label('Статус')
                    ->options([
                        'new' => 'Новая',
                        'in_progress' => 'В работе',
                        'done' => 'Обработана',
                    ]),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Направление')
                    ->options([
                        'b2b' => 'Опт (B2B)',
                        'stm' => 'СТМ',
                    ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLeads::route('/'),
            'create' => Pages\CreateLead::route('/create'),
            'edit' => Pages\EditLead::route('/{record}/edit'),
        ];
    }
}
