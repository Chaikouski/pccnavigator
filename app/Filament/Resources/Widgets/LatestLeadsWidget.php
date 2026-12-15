<?php

namespace App\Filament\Widgets;

use App\Models\Lead;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestLeadsWidget extends BaseWidget
{
    protected static ?string $heading = 'Последние заявки с сайта';
    protected static ?int $sort = 3;
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(Lead::query()->latest()->limit(5))
            ->paginated(false)
            ->columns([
                TextColumn::make('type')
                    ->label('Тип')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => $state === 'stm' ? 'СТМ' : 'B2B')
                    ->color(fn (string $state) => $state === 'stm' ? 'info' : 'success'),
                TextColumn::make('name')->label('Имя'),
                TextColumn::make('company')->label('Компания'),
                TextColumn::make('phone')->label('Телефон'),
                TextColumn::make('created_at')
                    ->label('Дата')
                    ->dateTime('d.m.Y H:i'),
            ]);
    }
}