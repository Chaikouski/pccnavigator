<?php

namespace App\Filament\Resources\Products;

use App\Filament\Resources\Products\Pages;
use App\Models\Product;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationLabel = 'Продукция';
    protected static ?string $modelLabel = 'Товар';
    protected static ?string $pluralModelLabel = 'Продукция';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Карточка продукта')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Select::make('category_id')
                            ->label('Категория')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('brand')
                            ->label('Торговая марка')
                            ->placeholder('Например: Brilless')
                            ->maxLength(255),

                        TextInput::make('name')
                            ->label('Наименование товара')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn(Set $set, ?string $state) => $set('slug', Str::slug($state))),

                        TextInput::make('slug')
                            ->label('URL-адрес (Slug)')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),

                        TextInput::make('sku')
                            ->label('Артикул (код 1С)')
                            ->maxLength(100),

                        TextInput::make('packaging')
                            ->label('Варианты фасовки')
                            ->placeholder('Например: 1 л, 5 л, 20 кг')
                            ->maxLength(255),

                        Toggle::make('is_active')
                            ->label('Опубликовано на сайте')
                            ->default(true)
                            ->columnSpanFull(),
                    ]),

                Section::make('Описание и физико-химические показатели')
                    ->columnSpanFull()
                    ->schema([
                        Textarea::make('short_description')
                            ->label('Краткое описание (для превью в каталоге)')
                            ->rows(2),

                        RichEditor::make('description')
                            ->label('Подробное описание, способ применения и состав')
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'bulletList',
                                'orderedList',
                                'h2',
                                'h3',
                                'undo',
                                'redo',
                            ]),

                        KeyValue::make('specifications')
                            ->label('Технические характеристики')
                            ->keyLabel('Показатель (например, pH, Плотность)')
                            ->valueLabel('Значение')
                            ->addActionLabel('Добавить характеристику'),
                    ]),

                Section::make('Изображение и документация (PDF)')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('image')
                            ->label('Фото продукции')
                            ->image()
                            ->disk('public')
                            ->visibility('public')
                            ->directory('products/images'),

                        FileUpload::make('msds_file')
                            ->label('Паспорт безопасности (MSDS)')
                            ->acceptedFileTypes(['application/pdf'])
                            ->disk('public')
                            ->visibility('public')
                            ->directory('products/docs')
                            ->downloadable()
                            ->openable(),

                        FileUpload::make('tds_file')
                            ->label('Техническое описание (TDS)')
                            ->acceptedFileTypes(['application/pdf'])
                            ->disk('public')
                            ->visibility('public')
                            ->directory('products/docs')
                            ->downloadable()
                            ->openable(),
                    ]),
            ]);
    }
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Фото')
                    ->disk('public')
                    ->square(),

                TextColumn::make('sku')
                    ->label('Артикул')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('name')
                    ->label('Наименование')
                    ->searchable()
                    ->sortable()
                    ->limit(40),

                TextColumn::make('category.name')
                    ->label('Категория')
                    ->badge()
                    ->sortable(),

                TextColumn::make('brand')
                    ->label('Бренд')
                    ->searchable(),

                IconColumn::make('msds_file')
                    ->label('MSDS')
                    ->boolean()
                    ->trueIcon('heroicon-o-document-check')
                    ->falseIcon('heroicon-o-minus'),

                ToggleColumn::make('is_active')
                    ->label('На сайте'),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label('Категория')
                    ->relationship('category', 'name'),
            ])
            ->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
