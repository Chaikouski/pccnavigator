<?php

namespace App\Filament\Resources\Settings;

use App\Filament\Resources\Settings\Pages;
use App\Models\Setting;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class SettingResource extends Resource
{
    protected static ?string $model = Setting::class;

    protected static ?string $navigationLabel = 'Настройки почты';
    protected static ?string $modelLabel = 'Настройку';
    protected static ?string $pluralModelLabel = 'Настройки уведомлений';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Уведомления о новых заявках')
                    ->columnSpanFull()
                    ->schema([
                        Toggle::make('notify_on_lead')
                            ->label('Отправлять письма при новой заявке с сайта')
                            ->default(true),

                        TextInput::make('notification_emails')
                            ->label('Email получателей (можно указать несколько через запятую)')
                            ->placeholder('info@pccnavigator.by, manager@pccnavigator.by')
                            ->helperText('На эти адреса будут мгновенно приходить все заявки B2B и СТМ.')
                            ->required(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('notification_emails')
                    ->label('Адреса получателей'),
                ToggleColumn::make('notify_on_lead')
                    ->label('Отправка включена'),
            ]);
    }

    public static function canCreate(): bool
    {
        // Запрещаем создавать дубликаты, если одна запись настроек уже существует
        return Setting::count() === 0;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSettings::route('/'),
            'create' => Pages\CreateSetting::route('/create'),
            'edit' => Pages\EditSetting::route('/{record}/edit'),
        ];
    }
}
