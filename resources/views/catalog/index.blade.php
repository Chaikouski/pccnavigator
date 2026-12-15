<!DOCTYPE html>
{{-- <html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог продукции — PCC Navigator</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F8FAFC] text-slate-900 font-['Inter',sans-serif] antialiased">

    <!-- Тёмная шапка -->
    <header class="bg-[#0F141C] text-white border-b border-white/10">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3 font-bold text-xl tracking-tight">
                <span
                    class="w-9 h-9 rounded-lg bg-sky-500 flex items-center justify-center text-white font-extrabold">P</span>
                <span>PCC NAVIGATOR</span>
            </a>
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-300">
                <a href="{{ route('home') }}#about" class="hover:text-white transition">О компании</a>
                <a href="{{ route('catalog') }}" class="text-white font-semibold">Продукция</a>
                <a href="{{ route('home') }}#stm" class="hover:text-white transition">Контрактное производство</a>
                <a href="{{ route('home') }}#contacts" class="hover:text-white transition">Контакты</a>
            </nav>
            <a href="{{ route('home') }}#contacts"
                class="bg-white text-slate-900 hover:bg-slate-200 px-5 py-2.5 rounded-lg text-sm font-semibold transition">
                Связаться с нами
            </a>
        </div>
    </header>

    <!-- Заголовок страницы -->
    <div class="bg-[#0F141C] text-white py-14">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-xs text-slate-400 mb-3">
                <a href="{{ route('home') }}" class="hover:text-white">Главная</a> / Каталог продукции
            </div>
            <h1 class="text-3xl sm:text-4xl font-bold tracking-tight">Каталог продукции</h1>
        </div>
    </div>

    <!-- Фильтры и сетка товаров -->
    <main class="max-w-7xl mx-auto px-6 py-12">
        <!-- Поиск и теги категорий -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-10">
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('catalog') }}"
                    class="px-4 py-2 rounded-lg text-sm font-medium transition {{ !request('category') ? 'bg-sky-600 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:border-sky-500' }}">
                    Все направления
                </a>
                @foreach($categories as $cat)
                <a href="{{ route('catalog', ['category' => $cat->slug]) }}"
                    class="px-4 py-2 rounded-lg text-sm font-medium transition {{ request('category') === $cat->slug ? 'bg-sky-600 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:border-sky-500' }}">
                    {{ $cat->name }}
                </a>
                @endforeach
            </div>

            <form action="{{ route('catalog') }}" method="GET" class="flex gap-2">
                @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Поиск по названию, бренду, артикулу..."
                    class="bg-white border border-slate-300 rounded-lg px-4 py-2 text-sm w-full sm:w-72 focus:outline-none focus:border-sky-500">
                <button type="submit"
                    class="bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                    Найти
                </button>
            </form>
        </div>

        <!-- Карточки товаров -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($products as $product)
            <div
                class="bg-white border border-slate-200 rounded-xl overflow-hidden flex flex-col justify-between hover:border-sky-500 hover:shadow-md transition">
                <div>
                    <a href="{{ route('product.show', $product->slug) }}"
                        class="h-56 bg-slate-100 overflow-hidden p-4 flex items-center justify-center">
                        @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                            class="max-h-full max-w-full object-contain">
                        @else
                        <span class="text-xs text-slate-400 uppercase tracking-wider">Нет фото</span>
                        @endif
                    </a>
                    <div class="p-5">
                        <div class="flex items-center justify-between gap-2 text-xs text-slate-500 mb-2">
                            <span class="text-sky-600 font-semibold">{{ $product->category->name ?? '' }}</span>
                            @if($product->sku)
                            <span>Арт: {{ $product->sku }}</span>
                            @endif
                        </div>
                        <h2 class="font-bold text-base text-slate-900 mb-2 leading-snug">
                            <a href="{{ route('product.show', $product->slug) }}" class="hover:text-sky-600 transition">
                                {{ $product->name }}
                            </a>
                        </h2>
                        @if($product->packaging)
                        <div class="text-xs text-slate-500 mb-3">Фасовка: <span class="text-slate-700 font-medium">{{
                                $product->packaging }}</span></div>
                        @endif
                        <p class="text-xs text-slate-600 line-clamp-2">{{ $product->short_description }}</p>
                    </div>
                </div>

                <div class="px-5 pb-5 pt-3 border-t border-slate-100 flex items-center justify-between">
                    <a href="{{ route('product.show', $product->slug) }}"
                        class="text-sm font-semibold text-sky-600 hover:text-sky-700">
                        Подробнее →
                    </a>
                    <div class="flex gap-1.5">
                        @if($product->msds_file)
                        <a href="{{ asset('storage/' . $product->msds_file) }}" target="_blank"
                            class="text-[11px] font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 px-2 py-1 rounded">MSDS</a>
                        @endif
                        @if($product->tds_file)
                        <a href="{{ asset('storage/' . $product->tds_file) }}" target="_blank"
                            class="text-[11px] font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 px-2 py-1 rounded">TDS</a>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-16 bg-white rounded-xl border border-slate-200 text-slate-500">
                Товары не найдены. Добавьте их в разделе «Продукция» в админке.
            </div>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $products->links() }}
        </div>
    </main>

</body>

</html> --}}
@extends('layouts.app')

@php
    $activeCategory = $categories->firstWhere('slug', request('category'));
    $catalogTitle = $activeCategory
        ? $activeCategory->name . ' — Каталог PCC Navigator'
        : 'Каталог продукции — Бытовая и промышленная химия PCC';
    $catalogDesc = $activeCategory && $activeCategory->description
        ? $activeCategory->description . ' Оптовые поставки и контрактный розлив СТМ с паспортами MSDS и TDS.'
        : 'Оптовый каталог бытовой, профессиональной, автомобильной и промышленной химии PCC Navigator с документацией MSDS и TDS.';
    $catalogCanonical = $activeCategory
        ? route('catalog', ['category' => $activeCategory->slug])
        : route('catalog');

    $breadcrumbs = [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Главная', 'item' => route('home')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Каталог продукции', 'item' => route('catalog')],
    ];
    if ($activeCategory) {
        $breadcrumbs[] = ['@type' => 'ListItem', 'position' => 3, 'name' => $activeCategory->name, 'item' => $catalogCanonical];
    }

    $catalogSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'CollectionPage',
                'name' => $activeCategory ? $activeCategory->name : 'Каталог продукции PCC Navigator',
                'description' => $catalogDesc,
                'url' => $catalogCanonical,
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => $breadcrumbs,
            ],
        ],
    ];
@endphp

@section('title', $catalogTitle)
@section('meta_description', \Illuminate\Support\Str::limit($catalogDesc, 160))
@section('canonical', $catalogCanonical)

@push('head')
    <script
        type="application/ld+json">{!! json_encode($catalogSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endpush

@section('content')
    <!-- Заголовок страницы -->
    {{-- <div class="bg-[#0F141C] text-white py-14"> --}}
        <div class="bg-gradient-to-b from-[#E5EFF9] to-[#EEF5FC] border-b border-[#D4E3F2] py-14">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-xs text-slate-500 mb-3">
                    <a href="{{ route('home') }}" class="hover:text-[#0E2F3F]">Главная</a> / Каталог продукции
                </div>
                <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-[#0E2F3F]">Каталог продукции</h1>
            </div>
        </div>


        <!-- Фильтры и сетка товаров -->
        <main class="max-w-7xl mx-auto px-6 py-12">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-10">
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('catalog') }}"
                        class="px-4 py-2 rounded-lg text-sm font-medium transition {{ !request('category') ? 'bg-sky-600 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:border-sky-500' }}">
                        Все направления
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('catalog', ['category' => $cat->slug]) }}"
                            class="px-4 py-2 rounded-lg text-sm font-medium transition {{ request('category') === $cat->slug ? 'bg-sky-600 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:border-sky-500' }}">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>

                <form action="{{ route('catalog') }}" method="GET" class="flex gap-2">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Поиск по названию, бренду, артикулу..."
                        class="bg-white border border-slate-300 rounded-lg px-4 py-2 text-sm w-full sm:w-72 focus:outline-none focus:border-sky-500">
                    <button type="submit"
                        class="bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                        Найти
                    </button>
                </form>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse($products as $product)
                    <div
                        class="bg-white border border-slate-200 rounded-xl overflow-hidden flex flex-col justify-between hover:border-sky-500 hover:shadow-md transition">
                        <div>
                            <a href="{{ route('product.show', $product->slug) }}"
                                class="h-56 bg-slate-100 overflow-hidden p-4 flex items-center justify-center">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                        class="max-h-full max-w-full object-contain">
                                @else
                                    <span class="text-xs text-slate-400 uppercase tracking-wider">Нет фото</span>
                                @endif
                            </a>
                            <div class="p-5">
                                <div class="flex items-center justify-between gap-2 text-xs text-slate-500 mb-2">
                                    <span class="text-sky-600 font-semibold">{{ $product->category->name ?? '' }}</span>
                                    @if($product->sku)
                                        <span>Арт: {{ $product->sku }}</span>
                                    @endif
                                </div>
                                <h2 class="font-bold text-base text-slate-900 mb-2 leading-snug">
                                    <a href="{{ route('product.show', $product->slug) }}" class="hover:text-sky-600 transition">
                                        {{ $product->name }}
                                    </a>
                                </h2>
                                @if($product->packaging)
                                    <div class="text-xs text-slate-500 mb-3">Фасовка: <span
                                            class="text-slate-700 font-medium">{{ $product->packaging }}</span></div>
                                @endif
                                <p class="text-xs text-slate-600 line-clamp-2">{{ $product->short_description }}</p>
                            </div>
                        </div>

                        <div class="px-5 pb-5 pt-3 border-t border-slate-100 flex items-center justify-between">
                            <a href="{{ route('product.show', $product->slug) }}"
                                class="text-sm font-semibold text-sky-600 hover:text-sky-700">
                                Подробнее →
                            </a>
                            <div class="flex gap-1.5">
                                @if($product->msds_file)
                                    <a href="{{ asset('storage/' . $product->msds_file) }}" target="_blank"
                                        class="text-[11px] font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 px-2 py-1 rounded">MSDS</a>
                                @endif
                                @if($product->tds_file)
                                    <a href="{{ asset('storage/' . $product->tds_file) }}" target="_blank"
                                        class="text-[11px] font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 px-2 py-1 rounded">TDS</a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-16 bg-white rounded-xl border border-slate-200 text-slate-500">
                        Товары не найдены. Добавьте их в разделе «Продукция» в админке.
                    </div>
                @endforelse
            </div>

            <div class="mt-10">
                {{ $products->links() }}
            </div>
        </main>
@endsection