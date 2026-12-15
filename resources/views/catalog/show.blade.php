<!DOCTYPE html>
{{-- <html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} — PCC Navigator</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8FAFC] text-slate-900 font-['Inter',sans-serif] antialiased">

    <header class="bg-[#0F141C] text-white border-b border-white/10">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3 font-bold text-xl tracking-tight">
                <span class="w-9 h-9 rounded-lg bg-sky-500 flex items-center justify-center text-white font-extrabold">P</span>
                <span>PCC NAVIGATOR</span>
            </a>
            <a href="{{ route('catalog') }}" class="text-sm text-slate-300 hover:text-white transition">← Вернуться в каталог</a>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-12">
        <div class="text-xs text-slate-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-slate-900">Главная</a> /
            <a href="{{ route('catalog') }}" class="hover:text-slate-900">Каталог</a> /
            <span class="text-slate-900">{{ $product->name }}</span>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-10 grid lg:grid-cols-12 gap-10">
            <!-- Фото товара -->
            <div class="lg:col-span-5 bg-slate-50 rounded-xl p-8 flex items-center justify-center border border-slate-100">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="max-h-96 object-contain">
                @else
                    <span class="text-sm text-slate-400">Изображение отсутствует</span>
                @endif
            </div>

            <!-- Информация и документы -->
            <div class="lg:col-span-7">
                <div class="flex flex-wrap items-center gap-3 text-xs font-semibold mb-3">
                    <span class="bg-sky-50 text-sky-700 px-3 py-1 rounded-full">{{ $product->category->name ?? '' }}</span>
                    @if($product->brand)
                        <span class="bg-slate-100 text-slate-700 px-3 py-1 rounded-full">Бренд: {{ $product->brand }}</span>
                    @endif
                    @if($product->sku)
                        <span class="text-slate-400">Артикул: {{ $product->sku }}</span>
                    @endif
                </div>

                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mb-4">{{ $product->name }}</h1>

                @if($product->short_description)
                    <p class="text-slate-600 leading-relaxed mb-6">{{ $product->short_description }}</p>
                @endif

                @if($product->packaging)
                    <div class="mb-6 p-4 bg-slate-50 rounded-xl border border-slate-200/70">
                        <span class="text-xs uppercase tracking-wider text-slate-500 block mb-1">Варианты фасовки</span>
                        <span class="font-semibold text-slate-900">{{ $product->packaging }}</span>
                    </div>
                @endif

                <!-- Кнопки скачивания PDF -->
                @if($product->msds_file || $product->tds_file)
                    <div class="mb-8">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-3">Техническая документация</h3>
                        <div class="flex flex-wrap gap-3">
                            @if($product->msds_file)
                                <a href="{{ asset('storage/' . $product->msds_file) }}" target="_blank"
                                   class="inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition">
                                    Скачать паспорт безопасности (MSDS, PDF)
                                </a>
                            @endif
                            @if($product->tds_file)
                                <a href="{{ asset('storage/' . $product->tds_file) }}" target="_blank"
                                   class="inline-flex items-center gap-2 bg-sky-600 hover:bg-sky-700 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition">
                                    Скачать техническое описание (TDS, PDF)
                                </a>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Таблица характеристик -->
                @if(!empty($product->specifications))
                    <div class="mb-8">
                        <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900 mb-3">Физико-химические показатели</h3>
                        <div class="border border-slate-200 rounded-xl overflow-hidden divide-y divide-slate-200">
                            @foreach($product->specifications as $key => $value)
                                <div class="grid grid-cols-2 px-4 py-3 text-sm even:bg-slate-50">
                                    <span class="text-slate-600">{{ $key }}</span>
                                    <span class="font-medium text-slate-900">{{ $value }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Подробное описание -->
                @if($product->description)
                    <div class="prose prose-slate max-w-none text-sm leading-relaxed border-t border-slate-200 pt-6">
                        {!! $product->description !!}
                    </div>
                @endif
            </div>
        </div>
    </main>

</body>
</html> --}}
@extends('layouts.app')

@php
    $productDesc = \Illuminate\Support\Str::limit(
        strip_tags($product->short_description ?: $product->name . ' — оптовые поставки и контрактное производство СТМ от PCC Navigator.'),
        160
    );
    $productImage = $product->image ? asset('storage/' . $product->image) : asset('images/hero-chemistry.jpg');
    $productSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Product',
                'name' => $product->name,
                'description' => $productDesc,
                'sku' => $product->sku,
                'category' => $product->category->name ?? null,
                'image' => $productImage,
                'brand' => [
                    '@type' => 'Brand',
                    'name' => $product->brand ?: 'PCC Navigator',
                ],
                'manufacturer' => [
                    '@type' => 'Organization',
                    'name' => 'PCC Consumer Products Navigator',
                ],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Главная', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Каталог', 'item' => route('catalog')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $product->name, 'item' => route('product.show', $product->slug)],
                ],
            ],
        ],
    ];
@endphp

@section('title', $product->name . ' — PCC Navigator')
@section('meta_description', $productDesc)
@section('og_type', 'product')
@section('og_image', $productImage)
@section('canonical', route('product.show', $product->slug))

@push('head')
<script type="application/ld+json">{!! json_encode($productSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endpush

@section('title', $product->name . ' — PCC Navigator')

@section('content')
    <main class="max-w-7xl mx-auto px-6 py-12">
        <div class="text-xs text-slate-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-slate-900">Главная</a> /
            <a href="{{ route('catalog') }}" class="hover:text-slate-900">Каталог</a> /
            <span class="text-slate-900">{{ $product->name }}</span>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-10 grid lg:grid-cols-12 gap-10">
            <!-- Фото товара -->
            <div class="lg:col-span-5 bg-slate-50 rounded-xl p-8 flex items-center justify-center border border-slate-100">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="max-h-96 object-contain">
                @else
                    <span class="text-sm text-slate-400">Изображение отсутствует</span>
                @endif
            </div>

            <!-- Информация и документы -->
            <div class="lg:col-span-7">
                <div class="flex flex-wrap items-center gap-3 text-xs font-semibold mb-3">
                    <span class="bg-sky-50 text-sky-700 px-3 py-1 rounded-full">{{ $product->category->name ?? '' }}</span>
                    @if($product->brand)
                        <span class="bg-slate-100 text-slate-700 px-3 py-1 rounded-full">Бренд: {{ $product->brand }}</span>
                    @endif
                    @if($product->sku)
                        <span class="text-slate-400">Артикул: {{ $product->sku }}</span>
                    @endif
                </div>

                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mb-4">{{ $product->name }}</h1>

                @if($product->short_description)
                    <p class="text-slate-600 leading-relaxed mb-6">{{ $product->short_description }}</p>
                @endif

                @if($product->packaging)
                    <div class="mb-6 p-4 bg-slate-50 rounded-xl border border-slate-200/70">
                        <span class="text-xs uppercase tracking-wider text-slate-500 block mb-1">Варианты фасовки</span>
                        <span class="font-semibold text-slate-900">{{ $product->packaging }}</span>
                    </div>
                @endif

                <!-- Кнопки скачивания PDF -->
                @if($product->msds_file || $product->tds_file)
                    <div class="mb-8">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-3">Техническая документация</h3>
                        <div class="flex flex-wrap gap-3">
                            @if($product->msds_file)
                                <a href="{{ asset('storage/' . $product->msds_file) }}" target="_blank"
                                   class="inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition">
                                    Скачать паспорт безопасности (MSDS, PDF)
                                </a>
                            @endif
                            @if($product->tds_file)
                                <a href="{{ asset('storage/' . $product->tds_file) }}" target="_blank"
                                   class="inline-flex items-center gap-2 bg-sky-600 hover:bg-sky-700 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition">
                                    Скачать техническое описание (TDS, PDF)
                                </a>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Таблица характеристик -->
                @if(!empty($product->specifications))
                    <div class="mb-8">
                        <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900 mb-3">Физико-химические показатели</h3>
                        <div class="border border-slate-200 rounded-xl overflow-hidden divide-y divide-slate-200">
                            @foreach($product->specifications as $key => $value)
                                <div class="grid grid-cols-2 px-4 py-3 text-sm even:bg-slate-50">
                                    <span class="text-slate-600">{{ $key }}</span>
                                    <span class="font-medium text-slate-900">{{ $value }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Подробное описание -->
                @if($product->description)
                    <div class="prose prose-slate max-w-none text-sm leading-relaxed border-t border-slate-200 pt-6">
                        {!! $product->description !!}
                    </div>
                @endif
            </div>
        </div>
    </main>
@endsection
