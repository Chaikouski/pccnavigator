@extends('layouts.app')

@php
    $currentCategory = $activeSubgroup ?? $activeGroup;
    $isProfessionalActive = $activeGroup && str_contains(mb_strtolower($activeGroup->name), 'профессиональная химия');

    $catalogTitle = $currentCategory
        ? $currentCategory->name . ' — Каталог PCC Navigator'
        : 'Каталог продукции — Бытовая и промышленная химия PCC';

    $catalogDesc = $currentCategory && $currentCategory->description
        ? $currentCategory->description . ' Оптовые поставки и контрактный розлив СТМ с паспортами MSDS и TDS.'
        : 'Оптовый каталог бытовой, профессиональной, автомобильной и промышленной химии PCC Navigator с документацией MSDS и TDS.';

    $catalogCanonical = $currentCategory
        ? route('catalog', ['category' => $currentCategory->slug])
        : route('catalog');

    $breadcrumbs = [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Главная', 'item' => route('home')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Каталог продукции', 'item' => route('catalog')],
    ];
    if ($activeGroup) {
        $breadcrumbs[] = ['@type' => 'ListItem', 'position' => 3, 'name' => $activeGroup->name, 'item' => route('catalog', ['category' => $activeGroup->slug])];
    }
    if ($activeSubgroup) {
        $breadcrumbs[] = ['@type' => 'ListItem', 'position' => 4, 'name' => $activeSubgroup->name, 'item' => $catalogCanonical];
    }

    $catalogSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'CollectionPage',
                'name' => $currentCategory ? $currentCategory->name : 'Каталог продукции PCC Navigator',
                'description' => $catalogDesc,
                'url' => $catalogCanonical,
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => $breadcrumbs,
            ],
        ],
    ];

    $viewMode = request('view', 'grid');
    $jsProducts = [];
@endphp

@section('title', $catalogTitle)
@section('meta_description', \Illuminate\Support\Str::limit($catalogDesc, 160))
@section('canonical', $catalogCanonical)

@push('head')
    <script
        type="application/ld+json">{!! json_encode($catalogSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endpush

@section('content')
    {{-- 1. HERO-СЕКЦИЯ КАТАЛОГА --}}
    <section class="relative bg-[#0E2F3F] text-white overflow-hidden border-b border-white/10">
        @if($isProfessionalActive)
            <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
                <img src="{{ asset('images/prof-chemistry-bg.png') }}" alt=""
                    class="w-full h-full object-cover object-[center_26%]">
                <div class="absolute inset-0 bg-gradient-to-r from-[#0E2F3F]/95 via-[#0E2F3F]/80 to-[#0E2F3F]/45"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-[#0E2F3F]/85 via-transparent to-[#0E2F3F]/35"></div>
            </div>
        @else
            <div class="absolute inset-0 opacity-[0.07] pointer-events-none"
                style="background-image: linear-gradient(to right, #38BDF8 1px, transparent 1px), linear-gradient(to bottom, #38BDF8 1px, transparent 1px); background-size: 48px 48px;"
                aria-hidden="true"></div>
        @endif

        <div class="relative max-w-7xl mx-auto px-6 py-12 lg:py-14">
            <div class="grid lg:grid-cols-12 gap-8 items-end">
                <div class="lg:col-span-8">
                    <div class="text-xs text-[#9BB7C7] mb-3 flex flex-wrap items-center gap-2">
                        <a href="{{ route('home') }}" class="hover:text-white transition-colors">Главная</a>
                        <span aria-hidden="true">/</span>
                        <a href="{{ route('catalog') }}"
                            class="{{ !$currentCategory ? 'text-[#38BDF8] font-medium' : 'hover:text-white transition-colors' }}">
                            Каталог продукции
                        </a>
                        @if($activeGroup)
                            <span aria-hidden="true">/</span>
                            <a href="{{ route('catalog', ['category' => $activeGroup->slug]) }}"
                                class="{{ !$activeSubgroup ? 'text-[#38BDF8] font-medium' : 'hover:text-white transition-colors' }}">
                                {{ $activeGroup->name }}
                            </a>
                        @endif
                        @if($activeSubgroup)
                            <span aria-hidden="true">/</span>
                            <span class="text-[#38BDF8] font-medium">{{ $activeSubgroup->name }}</span>
                        @endif
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white leading-[1.15]">
                        @if($activeSubgroup)
                            {{ $activeSubgroup->name }}
                        @elseif($activeGroup)
                            {{ $activeGroup->name }} — каталог продукции
                        @else
                            Каталог продукции PCC Navigator
                        @endif
                    </h1>

                    <p class="text-[#C8DCE8] text-sm sm:text-base leading-relaxed mt-3 max-w-2xl">
                        {{ $currentCategory && $currentCategory->description
        ? $currentCategory->description
        : 'Бытовая и профессиональная химия, автохимия, косметика и гигиена от производителя с паспортами безопасности MSDS и TDS.' }}
                    </p>
                </div>

                <div class="lg:col-span-4 flex flex-wrap lg:justify-end gap-3">
                    <button type="button" onclick="openPackagingModal()"
                        class="inline-flex items-center gap-2 bg-[#143B4E] hover:bg-[#194A62] border border-white/15 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition-colors cursor-pointer whitespace-nowrap">
                        <svg class="w-4 h-4 text-[#38BDF8]" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m21 16-9 5-9-5m18-8-9 5-9-5m18 0-9-5-9 5m18 0v8l-9 5-9-5V8" />
                        </svg>
                        Справочник тары
                    </button>
                    <button type="button" onclick="openQuoteDrawer()"
                        class="inline-flex items-center gap-2 bg-[#2CA9CB] hover:bg-[#38BDF8] hover:text-[#0E2F3F] text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors cursor-pointer whitespace-nowrap">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2m-6 9h6m-6 4h4" />
                        </svg>
                        Запрос КП <span id="hero-quote-count" class="font-mono"></span>
                    </button>
                </div>
            </div>

            <div class="mt-8 pt-7 border-t border-white/15 grid grid-cols-2 lg:grid-cols-4 gap-6">
                <div>
                    <div class="text-xl sm:text-2xl font-extrabold text-white tabular-nums">{{ $groups->count() }} групп
                    </div>
                    <div class="text-xs text-[#9BB7C7] mt-1">направлений и подгрупп</div>
                </div>
                <div>
                    <div class="text-xl sm:text-2xl font-extrabold text-[#38BDF8] tabular-nums">{{ $totalProductsCount }}
                        позиций</div>
                    <div class="text-xs text-[#9BB7C7] mt-1">опубликовано в каталоге</div>
                </div>
                <div>
                    <div class="text-xl sm:text-2xl font-extrabold text-white tabular-nums">1 л – 1000 л</div>
                    <div class="text-xs text-[#9BB7C7] mt-1">флаконы, канистры, бочки и DPPL</div>
                </div>
                <div>
                    <div class="text-xl sm:text-2xl font-extrabold text-white">MSDS / TDS</div>
                    <div class="text-xs text-[#9BB7C7] mt-1">полный пакет документации</div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. ПАНЕЛЬ ГРУПП И ПОДГРУПП --}}
    <section class="bg-white border-b border-[#D3E2EE]">
        <div class="max-w-7xl mx-auto px-6 py-4 space-y-3.5">
            {{-- Уровень 1: Корневые группы --}}
            <div class="flex items-center gap-2 overflow-x-auto pb-1">
                <a href="{{ route('catalog', array_filter(['search' => request('search'), 'brand' => request('brand'), 'view' => request('view')])) }}"
                    class="px-4 py-2.5 rounded-lg text-sm font-semibold transition whitespace-nowrap shrink-0 {{ !$activeGroup ? 'bg-[#0284C7] text-white shadow-xs' : 'bg-[#F2F7FB] text-[#0E2F3F] border border-[#D3E2EE] hover:border-[#2CA9CB]' }}">
                    Все направления
                    <span class="font-mono text-xs opacity-80 ml-1 tabular-nums">{{ $totalProductsCount }}</span>
                </a>

                @foreach($groups as $grp)
                    @php
                        $grpTotal = $grp->products_count + $grp->children->sum('products_count');
                        $isGrpActive = $activeGroup && $activeGroup->id === $grp->id;
                    @endphp
                    <a href="{{ route('catalog', array_filter(['category' => $grp->slug, 'search' => request('search'), 'brand' => request('brand'), 'view' => request('view')])) }}"
                        class="px-4 py-2.5 rounded-lg text-sm font-semibold transition whitespace-nowrap shrink-0 {{ $isGrpActive ? 'bg-[#0284C7] text-white shadow-xs' : 'bg-white text-[#0E2F3F] border border-[#D3E2EE] hover:border-[#2CA9CB] hover:bg-[#F8FBFE]' }}">
                        {{ $grp->name }}
                        <span class="font-mono text-xs opacity-80 ml-1 tabular-nums">{{ $grpTotal }}</span>
                    </a>
                @endforeach
            </div>

            {{-- Уровень 2: Подгруппы активной группы --}}
            @if($activeGroup && $activeGroup->children->isNotEmpty())
                <div class="flex items-center gap-2 overflow-x-auto pt-3 border-t border-[#EEF5FC]">
                    <span class="text-xs font-semibold text-slate-500 whitespace-nowrap shrink-0 mr-1">Подгруппы:</span>
                    <a href="{{ route('catalog', array_filter(['category' => $activeGroup->slug, 'search' => request('search'), 'brand' => request('brand'), 'view' => request('view')])) }}"
                        class="px-3.5 py-1.5 rounded-lg text-xs font-medium transition whitespace-nowrap shrink-0 {{ !$activeSubgroup ? 'bg-[#0E2F3F] text-white' : 'bg-[#F2F7FB] text-slate-700 hover:bg-[#E5EFF8]' }}">
                        Все подгруппы
                    </a>
                    @foreach($activeGroup->children as $sub)
                        <a href="{{ route('catalog', array_filter(['category' => $sub->slug, 'search' => request('search'), 'brand' => request('brand'), 'view' => request('view')])) }}"
                            class="px-3.5 py-1.5 rounded-lg text-xs font-medium transition whitespace-nowrap shrink-0 {{ $activeSubgroup && $activeSubgroup->id === $sub->id ? 'bg-[#0E2F3F] text-white' : 'bg-[#F2F7FB] text-slate-700 hover:bg-[#E5EFF8]' }}">
                            {{ $sub->name }}
                            <span class="font-mono opacity-75 ml-1 tabular-nums">{{ $sub->products_count }}</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- 3. РАБОЧАЯ ОБЛАСТЬ КАТАЛОГА --}}
    <div class="relative overflow-x-clip bg-[#F2F7FB]">
        @if($isProfessionalActive)
            <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
                <img src="{{ asset('images/prof-chemistry-bg.png') }}" alt=""
                    class="w-full h-full object-cover object-top opacity-25">
                <div class="absolute inset-0 bg-[#F2F7FB]/75"></div>
            </div>
        @endif

        <main class="relative max-w-7xl mx-auto px-6 py-10">
            @if($activeSubgroup)
                <div
                    class="mb-6 bg-white border border-[#D3E2EE] rounded-xl px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="text-xs text-slate-500 mb-0.5">{{ $activeGroup?->name }}</div>
                        <h2 class="font-bold text-lg text-[#0E2F3F]">{{ $activeSubgroup->name }}</h2>
                        @if($activeSubgroup->description)
                            <p class="text-xs sm:text-sm text-slate-600 mt-0.5">{{ $activeSubgroup->description }}</p>
                        @endif
                    </div>
                    <a href="{{ route('catalog', ['category' => $activeGroup?->slug]) }}"
                        class="text-xs font-semibold text-[#0284C7] hover:text-[#0E2F3F] whitespace-nowrap shrink-0">
                        Все подгруппы
                    </a>
                </div>
            @endif

            <div class="flex flex-col lg:flex-row gap-8 items-start">
                {{-- ЛЕВАЯ ПАНЕЛЬ ФИЛЬТРОВ --}}
                <aside
                    class="w-full lg:w-72 shrink-0 bg-white border border-[#D3E2EE] rounded-2xl p-5 space-y-6 lg:sticky lg:top-24">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-sm text-[#0E2F3F]">Параметры подбора</span>
                        @if(request()->hasAny(['category', 'search', 'brand']))
                            <a href="{{ route('catalog') }}" class="text-xs font-medium text-[#0284C7] hover:text-[#0E2F3F]">
                                Сбросить
                            </a>
                        @endif
                    </div>

                    <form action="{{ route('catalog') }}" method="GET" class="space-y-4">
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        @if(request('view'))
                            <input type="hidden" name="view" value="{{ request('view') }}">
                        @endif

                        <div>
                            <label for="catalog-search" class="block text-xs font-semibold text-slate-600 mb-2">
                                Поиск по названию, бренду, артикулу
                            </label>
                            <input id="catalog-search" type="text" name="search" value="{{ request('search') }}"
                                placeholder="Нависан, REMOVER, артикул..."
                                class="w-full bg-[#F8FBFE] border border-[#D3E2EE] rounded-lg px-3.5 py-2 text-sm text-[#0E2F3F] focus:outline-none focus:border-[#2CA9CB] focus:bg-white">
                        </div>

                        @if($brands->isNotEmpty())
                            <div>
                                <label for="catalog-brand" class="block text-xs font-semibold text-slate-600 mb-2">
                                    Торговая марка
                                </label>
                                <select id="catalog-brand" name="brand"
                                    class="w-full bg-[#F8FBFE] border border-[#D3E2EE] rounded-lg px-3 py-2 text-sm text-[#0E2F3F] focus:outline-none focus:border-[#2CA9CB] focus:bg-white">
                                    <option value="">Все бренды</option>
                                    @foreach($brands as $brandName)
                                        <option value="{{ $brandName }}" @selected(request('brand') === $brandName)>
                                            {{ $brandName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <button type="submit"
                            class="w-full bg-[#0E2F3F] hover:bg-[#17445A] text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition cursor-pointer">
                            Применить фильтр
                        </button>
                    </form>

                    {{-- Быстрый фильтр по характеру среды (на текущей странице) --}}
                    <div class="pt-4 border-t border-[#E5EFF8]">
                        <div class="flex items-center justify-between mb-2.5">
                            <span class="text-xs font-semibold text-slate-600">Характер среды</span>
                            <button type="button" onclick="filterByChemClass('all')" id="chem-reset-btn"
                                class="hidden text-[11px] font-medium text-[#0284C7] hover:text-[#0E2F3F] cursor-pointer">
                                Все
                            </button>
                        </div>
                        <div class="space-y-1.5" id="chem-filter-list">
                            @php
                                $chemFilterOptions = [
                                    ['key' => 'all', 'label' => 'Все среды', 'dot' => '#0E2F3F'],
                                    ['key' => 'alkaline', 'label' => 'Щелочное', 'dot' => '#0284C7'],
                                    ['key' => 'acid', 'label' => 'Кислотное', 'dot' => '#C81E1E'],
                                    ['key' => 'peroxide', 'label' => 'Пероксид / НУК', 'dot' => '#BE123C'],
                                    ['key' => 'neutral', 'label' => 'Нейтральное', 'dot' => '#15803D'],
                                    ['key' => 'agro-pre', 'label' => 'До доения (АПК)', 'dot' => '#D97706'],
                                ];
                            @endphp
                            @foreach($chemFilterOptions as $opt)
                                <button type="button" onclick="filterByChemClass('{{ $opt['key'] }}')"
                                    data-chem-btn="{{ $opt['key'] }}"
                                    class="w-full flex items-center gap-2.5 px-3 py-1.5 rounded-lg text-xs font-medium transition cursor-pointer {{ $opt['key'] === 'all' ? 'bg-[#0E2F3F] text-white' : 'bg-[#F8FBFE] text-slate-700 hover:bg-[#EEF5FC]' }}">
                                    <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $opt['dot'] }};"
                                        aria-hidden="true"></span>
                                    <span>{{ $opt['label'] }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Дерево групп и подгрупп --}}
                    <div class="pt-4 border-t border-[#E5EFF8]">
                        <div class="text-xs font-semibold text-slate-600 mb-2.5">Дерево каталога</div>
                        <div class="space-y-1">
                            @foreach($groups as $grp)
                                @php $isGrpActive = $activeGroup && $activeGroup->id === $grp->id; @endphp
                                <div>
                                    <a href="{{ route('catalog', ['category' => $grp->slug]) }}"
                                        class="flex items-center justify-between px-3 py-2 rounded-lg text-xs font-semibold transition {{ $isGrpActive ? 'bg-[#EEF5FC] text-[#0E2F3F]' : 'text-slate-700 hover:bg-[#F8FBFE]' }}">
                                        <span class="truncate">{{ $grp->name }}</span>
                                        <span class="font-mono text-[11px] text-slate-500 tabular-nums ml-2">
                                            {{ $grp->products_count + $grp->children->sum('products_count') }}
                                        </span>
                                    </a>

                                    @if($isGrpActive && $grp->children->isNotEmpty())
                                        <div class="mt-1 ml-3 pl-3 border-l border-[#D3E2EE] space-y-1">
                                            @foreach($grp->children as $sub)
                                                <a href="{{ route('catalog', ['category' => $sub->slug]) }}"
                                                    class="flex items-center justify-between px-2.5 py-1.5 rounded-md text-xs transition {{ $activeSubgroup && $activeSubgroup->id === $sub->id ? 'bg-[#0E2F3F] text-white font-medium' : 'text-slate-600 hover:text-[#0E2F3F] hover:bg-[#F8FBFE]' }}">
                                                    <span class="truncate">{{ $sub->name }}</span>
                                                    <span
                                                        class="font-mono text-[10px] opacity-75 tabular-nums ml-1.5">{{ $sub->products_count }}</span>
                                                </a>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </aside>

                {{-- ПРАВАЯ СЕТКА / ТАБЛИЦА --}}
                <div class="flex-1 min-w-0 w-full">
                    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                        <div class="text-sm text-slate-600">
                            Найдено позиций: <span id="visible-products-count"
                                class="font-mono font-bold text-[#0E2F3F] tabular-nums">{{ $products->total() }}</span>
                        </div>

                        <div class="flex items-center gap-3">
                            <button type="button" onclick="openQuoteDrawer()" id="bar-quote-btn"
                                class="hidden items-center gap-2 bg-[#0E2F3F] hover:bg-[#17445A] text-white px-3.5 py-2 rounded-lg text-xs font-semibold transition-colors cursor-pointer whitespace-nowrap">
                                В заявке: <span id="bar-quote-count" class="font-mono tabular-nums">0</span>
                            </button>

                            <div class="inline-flex p-1 bg-white border border-[#D3E2EE] rounded-lg">
                                <a href="{{ route('catalog', array_merge(request()->query(), ['view' => 'grid'])) }}"
                                    class="px-3 py-1.5 rounded-md text-xs font-medium transition {{ $viewMode !== 'table' ? 'bg-[#0E2F3F] text-white' : 'text-slate-600 hover:text-[#0E2F3F]' }}">
                                    Карточки
                                </a>
                                <a href="{{ route('catalog', array_merge(request()->query(), ['view' => 'table'])) }}"
                                    class="px-3 py-1.5 rounded-md text-xs font-medium transition {{ $viewMode === 'table' ? 'bg-[#0E2F3F] text-white' : 'text-slate-600 hover:text-[#0E2F3F]' }}">
                                    Таблица подбора
                                </a>
                            </div>
                        </div>
                    </div>

                    @if($products->isEmpty())
                        <div class="bg-white border border-[#D3E2EE] rounded-2xl p-12 text-center">
                            <p class="font-bold text-lg text-[#0E2F3F] mb-2">
                                @if($currentCategory)
                                    В разделе «{{ $currentCategory->name }}» пока нет опубликованных товаров
                                @else
                                    Товары по заданным параметрам не найдены
                                @endif
                            </p>
                            <p class="text-sm text-slate-500 max-w-md mx-auto mb-6">
                                Добавьте товары и выберите нужную группу/подгруппу в разделе «Продукция» админ-панели Laravel.
                            </p>
                            <a href="{{ route('catalog') }}"
                                class="inline-block bg-[#0E2F3F] hover:bg-[#17445A] text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition">
                                Показать весь каталог
                            </a>
                        </div>
                    @elseif($viewMode === 'table')
                        <div class="bg-white border border-[#D3E2EE] rounded-2xl overflow-hidden shadow-xs">
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse text-sm">
                                    <thead>
                                        <tr class="bg-[#0E2F3F] text-white text-xs font-semibold">
                                            <th class="py-3.5 px-4 whitespace-nowrap">Наименование</th>
                                            <th class="py-3.5 px-4 whitespace-nowrap">Подгруппа</th>
                                            <th class="py-3.5 px-4 whitespace-nowrap">Среда</th>
                                            <th class="py-3.5 px-4 whitespace-nowrap">pH (1%)</th>
                                            <th class="py-3.5 px-4 whitespace-nowrap">Концентрация</th>
                                            <th class="py-3.5 px-4 whitespace-nowrap">Фасовка</th>
                                            <th class="py-3.5 px-4 text-right whitespace-nowrap">Действия</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-[#E5EFF8]">
                                        @foreach($products as $product)
                                            @php
                                                $specs = is_array($product->specifications) ? $product->specifications : [];
                                                $envRaw = mb_strtolower((string) ($specs['Характер среды'] ?? ''));
                                                $catSlug = mb_strtolower((string) ($product->category?->slug ?? ''));
                                                $catName = mb_strtolower((string) ($product->category?->name ?? ''));
                                                $prodName = mb_strtolower((string) $product->name);

                                                if (str_contains($envRaw, 'нук') || str_contains($envRaw, 'пероксид') || str_contains($envRaw, 'надуксус') || str_contains($envRaw, 'надмолоч') || str_contains($prodName, 'нук')) {
                                                    $chemKey = 'peroxide';
                                                    $bandHex = '#BE123C';
                                                    $textHex = '#9F1239';
                                                    $envLabel = $specs['Характер среды'] ?? 'Пероксид / НУК';
                                                } elseif (str_contains($envRaw, 'кислот') && !str_contains($envRaw, 'нейтрал')) {
                                                    $chemKey = 'acid';
                                                    $bandHex = '#C81E1E';
                                                    $textHex = '#B91C1C';
                                                    $envLabel = $specs['Характер среды'] ?? 'Кислотное';
                                                } elseif (str_contains($envRaw, 'до доения') || str_contains($envRaw, 'преддоил') || str_contains($prodName, 'мв-н') || str_contains($prodName, 'мв-старт')) {
                                                    $chemKey = 'agro-pre';
                                                    $bandHex = '#D97706';
                                                    $textHex = '#B45309';
                                                    $envLabel = $specs['Характер среды'] ?? 'Средство до доения';
                                                } elseif (str_contains($envRaw, 'нейтрал') || str_contains($catSlug, 'hygiene') || str_contains($catName, 'гигиена') || str_contains($prodName, 'flomie') || str_contains($prodName, 'savanti') || str_contains($prodName, 'антисептик') || str_contains($prodName, 'no frost')) {
                                                    $chemKey = 'neutral';
                                                    $bandHex = '#15803D';
                                                    $textHex = '#15803D';
                                                    $envLabel = $specs['Характер среды'] ?? 'Нейтральное';
                                                } else {
                                                    $chemKey = 'alkaline';
                                                    $bandHex = '#0284C7';
                                                    $textHex = '#0369A1';
                                                    $envLabel = $specs['Характер среды'] ?? 'Щелочное';
                                                }

                                                $jsProducts[$product->id] = [
                                                    'id' => $product->id,
                                                    'name' => $product->name,
                                                    'sku' => $product->sku ?: ('PCC-' . $product->id),
                                                    'brand' => $product->brand ?: 'PCC Navigator',
                                                    'category' => $product->category?->name ?? 'Каталог',
                                                    'envLabel' => $envLabel,
                                                    'foam' => $specs['Пенообразование'] ?? '—',
                                                    'ph' => $specs['Значение pH (1%)'] ?? '—',
                                                    'concentration' => $specs['Рабочая концентрация'] ?? '—',
                                                    'exposure' => $specs['Экспозиция'] ?? '—',
                                                    'controlMethod' => $specs['Метод контроля'] ?? '—',
                                                    'packaging' => $product->packaging ?: 'Уточняется',
                                                    'shortDescription' => $product->short_description ?: '',
                                                    'description' => strip_tags((string) ($product->description ?: $product->short_description)),
                                                    'tdsUrl' => $product->tds_file ? asset('storage/' . $product->tds_file) : null,
                                                    'msdsUrl' => $product->msds_file ? asset('storage/' . $product->msds_file) : null,
                                                    'url' => route('product.show', $product->slug),
                                                ];
                                            @endphp
                                            <tr class="hover:bg-[#F4F8FC] transition-colors" data-product-item
                                                data-chem-class="{{ $chemKey }}">
                                                <td class="py-3.5 px-4">
                                                    <a href="{{ route('product.show', $product->slug) }}"
                                                        class="font-bold text-[#0E2F3F] hover:text-[#0284C7] transition block">
                                                        {{ $product->name }}
                                                    </a>
                                                    <div class="text-xs text-slate-500 mt-0.5">
                                                        {{ $product->brand ?: 'PCC' }}@if($product->sku) · <span
                                                        class="font-mono">{{ $product->sku }}</span>@endif
                                                    </div>
                                                </td>
                                                <td class="py-3.5 px-4 text-xs text-slate-700">
                                                    {{ $product->category->name ?? '—' }}
                                                </td>
                                                <td class="py-3.5 px-4 text-xs font-medium" style="color: {{ $textHex }};">
                                                    <span class="inline-flex items-center gap-1.5">
                                                        <span class="w-2 h-2 rounded-full shrink-0"
                                                            style="background-color: {{ $bandHex }};"></span>
                                                        {{ $envLabel }}
                                                    </span>
                                                </td>
                                                <td class="py-3.5 px-4 text-xs font-mono text-slate-700 tabular-nums">
                                                    {{ $specs['Значение pH (1%)'] ?? '—' }}
                                                </td>
                                                <td class="py-3.5 px-4 text-xs font-mono text-slate-700 tabular-nums">
                                                    {{ $specs['Рабочая концентрация'] ?? '—' }}
                                                </td>
                                                <td class="py-3.5 px-4 text-xs font-mono text-slate-600">
                                                    {{ $product->packaging ?: '—' }}</td>
                                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                                    <div class="inline-flex items-center gap-1.5">
                                                        @if($product->msds_file)
                                                            <a href="{{ asset('storage/' . $product->msds_file) }}" target="_blank"
                                                                class="px-2 py-1 rounded border border-[#D3E2EE] bg-white hover:bg-[#EEF5FC] text-[11px] font-mono font-semibold text-slate-700">
                                                                MSDS
                                                            </a>
                                                        @endif
                                                        <button type="button" onclick="openTdsModal({{ $product->id }})"
                                                            class="px-2 py-1 rounded border border-[#D3E2EE] bg-white hover:bg-[#EEF5FC] text-[11px] font-mono font-semibold text-[#0284C7] cursor-pointer">
                                                            TDS
                                                        </button>
                                                        <button type="button" onclick="toggleQuoteItem({{ $product->id }})"
                                                            data-quote-btn="{{ $product->id }}"
                                                            class="px-2.5 py-1 rounded text-[11px] font-semibold bg-[#0E2F3F] hover:bg-[#17445A] text-white transition-colors cursor-pointer">
                                                            + В запрос
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @else
                        <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-6">
                            @foreach($products as $product)
                                @php
                                    $specs = is_array($product->specifications) ? $product->specifications : [];
                                    $envRaw = mb_strtolower((string) ($specs['Характер среды'] ?? ''));
                                    $catSlug = mb_strtolower((string) ($product->category?->slug ?? ''));
                                    $catName = mb_strtolower((string) ($product->category?->name ?? ''));
                                    $prodName = mb_strtolower((string) $product->name);

                                    if (str_contains($envRaw, 'нук') || str_contains($envRaw, 'пероксид') || str_contains($envRaw, 'надуксус') || str_contains($envRaw, 'надмолоч') || str_contains($prodName, 'нук')) {
                                        $chemKey = 'peroxide';
                                        $bandHex = '#BE123C';
                                        $textHex = '#9F1239';
                                        $envLabel = $specs['Характер среды'] ?? 'Пероксид / НУК';
                                    } elseif (str_contains($envRaw, 'кислот') && !str_contains($envRaw, 'нейтрал')) {
                                        $chemKey = 'acid';
                                        $bandHex = '#C81E1E';
                                        $textHex = '#B91C1C';
                                        $envLabel = $specs['Характер среды'] ?? 'Кислотное';
                                    } elseif (str_contains($envRaw, 'до доения') || str_contains($envRaw, 'преддоил') || str_contains($prodName, 'мв-н') || str_contains($prodName, 'мв-старт')) {
                                        $chemKey = 'agro-pre';
                                        $bandHex = '#D97706';
                                        $textHex = '#B45309';
                                        $envLabel = $specs['Характер среды'] ?? 'Средство до доения';
                                    } elseif (str_contains($envRaw, 'нейтрал') || str_contains($catSlug, 'hygiene') || str_contains($catName, 'гигиена') || str_contains($prodName, 'flomie') || str_contains($prodName, 'savanti') || str_contains($prodName, 'антисептик') || str_contains($prodName, 'no frost')) {
                                        $chemKey = 'neutral';
                                        $bandHex = '#15803D';
                                        $textHex = '#15803D';
                                        $envLabel = $specs['Характер среды'] ?? 'Нейтральное';
                                    } else {
                                        $chemKey = 'alkaline';
                                        $bandHex = '#0284C7';
                                        $textHex = '#0369A1';
                                        $envLabel = $specs['Характер среды'] ?? 'Щелочное';
                                    }

                                    $foamLabel = $specs['Пенообразование'] ?? null;
                                    $stampText = in_array($product->brand, ['Flomie', 'Savanti']) ? 'НАВИСАН' : ($product->brand ?: 'PCC');
                                    $packList = array_values(array_filter(array_map('trim', explode(',', (string) $product->packaging))));
                                    $packRange = count($packList) > 1 ? ($packList[0] . '–' . $packList[count($packList) - 1]) : ($packList[0] ?? '10л–1000л');

                                    $jsProducts[$product->id] = [
                                        'id' => $product->id,
                                        'name' => $product->name,
                                        'sku' => $product->sku ?: ('PCC-' . $product->id),
                                        'brand' => $product->brand ?: 'PCC Navigator',
                                        'category' => $product->category?->name ?? 'Каталог',
                                        'envLabel' => $envLabel,
                                        'foam' => $foamLabel ?: '—',
                                        'ph' => $specs['Значение pH (1%)'] ?? '—',
                                        'concentration' => $specs['Рабочая концентрация'] ?? '—',
                                        'exposure' => $specs['Экспозиция'] ?? '—',
                                        'controlMethod' => $specs['Метод контроля'] ?? '—',
                                        'packaging' => $product->packaging ?: 'Уточняется',
                                        'shortDescription' => $product->short_description ?: '',
                                        'description' => strip_tags((string) ($product->description ?: $product->short_description)),
                                        'tdsUrl' => $product->tds_file ? asset('storage/' . $product->tds_file) : null,
                                        'msdsUrl' => $product->msds_file ? asset('storage/' . $product->msds_file) : null,
                                        'url' => route('product.show', $product->slug),
                                    ];
                                @endphp

                                <article data-product-item data-chem-class="{{ $chemKey }}"
                                    class="group bg-white border border-[#D3E2EE] hover:border-[#2CA9CB] rounded-2xl overflow-hidden flex flex-col justify-between transition-all duration-150 hover:shadow-[0_12px_28px_-12px_rgba(14,47,63,0.18)]">
                                    <div class="h-[3px] w-full" style="background-color: {{ $bandHex }};" aria-hidden="true"></div>

                                    <div class="flex-1 flex flex-col">
                                        <a href="{{ route('product.show', $product->slug) }}"
                                            class="bg-[#F4F8FC] border-b border-[#E5EFF8] py-5 px-4 flex items-center justify-center overflow-hidden">
                                            @if($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                                    class="h-44 max-w-full object-contain transition-transform duration-200 group-hover:scale-[1.03]">
                                            @else
                                                {{-- Фирменная этикетка PCC в карточке --}}
                                                <div
                                                    class="relative select-none bg-white border border-[#D3E2EE] shadow-[0_8px_24px_-6px_rgba(14,47,63,0.12)] w-36 sm:w-40 aspect-[3/4] rounded-[4px] flex flex-col justify-between overflow-hidden transition-transform duration-200 group-hover:-translate-y-0.5">
                                                    <div class="absolute inset-y-0 left-0 w-1.5 bg-gradient-to-r from-slate-200/70 to-transparent pointer-events-none"
                                                        aria-hidden="true"></div>

                                                    <div class="px-3 pt-2.5 pb-2 flex-1 flex flex-col">
                                                        <div class="flex items-center justify-between gap-1 mb-2">
                                                            <span
                                                                class="font-mono uppercase tracking-wider text-slate-400 text-[8px] truncate">
                                                                {{ $product->sku ?: 'PCC' }}
                                                            </span>
                                                            <span
                                                                class="inline-flex items-center justify-center rounded-full bg-[#6E563B] text-white font-semibold tracking-wider uppercase px-1.5 py-0.5 text-[7px] shrink-0">
                                                                {{ $stampText }}
                                                            </span>
                                                        </div>

                                                        <div class="my-auto">
                                                            <div style="color: {{ $bandHex }};"
                                                                class="font-extrabold leading-[1.1] tracking-tight text-[14px]">
                                                                {{ $product->name }}
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div style="background-color: {{ $bandHex }};"
                                                        class="px-3 py-2 text-white flex flex-col justify-between gap-1.5">
                                                        <p
                                                            class="font-semibold uppercase leading-tight tracking-wide text-white/95 line-clamp-3 text-[7px]">
                                                            {{ $envLabel }} · {{ $product->category->name ?? 'Продукция PCC' }}
                                                        </p>
                                                        <div class="flex items-center gap-1">
                                                            <span
                                                                class="inline-flex items-center justify-center rounded-full border border-white/80 bg-white/10 text-white w-4 h-4">
                                                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor"
                                                                    stroke-width="2" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
                                                                </svg>
                                                            </span>
                                                            <span
                                                                class="inline-flex items-center justify-center rounded-full border border-white/80 bg-white/10 text-white w-4 h-4">
                                                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor"
                                                                    stroke-width="2" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z" />
                                                                </svg>
                                                            </span>
                                                        </div>
                                                    </div>

                                                    <div
                                                        class="bg-white flex items-center justify-between border-t border-slate-100 px-3 py-1.5">
                                                        <div class="flex items-center gap-1">
                                                            <span
                                                                class="font-extrabold tracking-tight text-[#D97706] text-[11px]">pcc</span>
                                                            <span
                                                                class="text-[#0E2F3F] font-medium leading-none text-[6px]">Navigator</span>
                                                        </div>
                                                        <span
                                                            class="font-mono text-slate-400 tabular-nums text-[7px] truncate max-w-[58px]">
                                                            {{ $packRange }}
                                                        </span>
                                                    </div>
                                                </div>
                                            @endif
                                        </a>

                                        <div class="p-5 flex-1 flex flex-col">
                                            <div class="flex items-center flex-wrap gap-1.5 text-xs text-slate-500 mb-2">
                                                <span
                                                    class="font-semibold text-[#0284C7]">{{ $product->category->name ?? '' }}</span>
                                                <span aria-hidden="true">·</span>
                                                <span class="font-medium" style="color: {{ $textHex }};">{{ $envLabel }}</span>
                                                @if($product->sku)
                                                    <span aria-hidden="true">·</span>
                                                    <span class="font-mono text-slate-400">{{ $product->sku }}</span>
                                                @endif
                                            </div>

                                            <h2 class="font-bold text-lg text-[#0E2F3F] leading-snug mb-2">
                                                <a href="{{ route('product.show', $product->slug) }}"
                                                    class="hover:text-[#0284C7] transition">
                                                    {{ $product->name }}
                                                </a>
                                            </h2>

                                            @if($product->short_description)
                                                <p class="text-xs sm:text-[13px] text-slate-600 line-clamp-3 leading-relaxed mb-4">
                                                    {{ $product->short_description }}
                                                </p>
                                            @endif

                                            <div class="mt-auto space-y-2 pt-3 border-t border-[#F0F5FA] text-xs">
                                                @if($foamLabel)
                                                    <div class="flex items-baseline justify-between gap-2">
                                                        <span class="text-slate-400 shrink-0">Пена / вид:</span>
                                                        <span
                                                            class="font-medium text-[#0E2F3F] text-right truncate">{{ $foamLabel }}</span>
                                                    </div>
                                                @endif
                                                @if($product->packaging)
                                                    <div class="flex items-baseline justify-between gap-2">
                                                        <span class="text-slate-400 shrink-0">Тара:</span>
                                                        <span
                                                            class="font-mono text-slate-700 tabular-nums text-right truncate">{{ $product->packaging }}</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div
                                        class="px-5 py-3.5 bg-[#FAFDFE] border-t border-[#E5EFF8] flex items-center justify-between gap-2">
                                        <a href="{{ route('product.show', $product->slug) }}"
                                            class="inline-flex items-center gap-1 text-xs font-semibold text-[#0284C7] hover:text-[#0E2F3F] transition whitespace-nowrap">
                                            Паспорт средства →
                                        </a>
                                        <div class="flex items-center gap-1.5">
                                            @if($product->msds_file)
                                                <a href="{{ asset('storage/' . $product->msds_file) }}" target="_blank"
                                                    class="px-2 py-1.5 rounded-md border border-[#D3E2EE] bg-white hover:bg-[#EEF5FC] text-[11px] font-mono font-semibold text-slate-700">
                                                    MSDS
                                                </a>
                                            @endif
                                            <button type="button" onclick="openTdsModal({{ $product->id }})"
                                                class="px-2.5 py-1.5 rounded-md border border-[#D3E2EE] bg-white hover:bg-[#EEF5FC] text-[11px] font-mono font-semibold text-[#0284C7] transition-colors cursor-pointer whitespace-nowrap"
                                                title="Техническое описание TDS">
                                                TDS
                                            </button>
                                            <button type="button" onclick="toggleQuoteItem({{ $product->id }})"
                                                data-quote-btn="{{ $product->id }}"
                                                class="px-2.5 py-1.5 rounded-md text-[11px] font-semibold bg-[#0E2F3F] hover:bg-[#17445A] text-white transition-colors cursor-pointer whitespace-nowrap">
                                                + В запрос
                                            </button>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif

                    <div id="chem-empty-notice"
                        class="hidden mt-6 bg-white border border-[#D3E2EE] rounded-2xl p-8 text-center">
                        <p class="font-bold text-base text-[#0E2F3F] mb-2">На этой странице нет позиций с выбранной средой
                        </p>
                        <button type="button" onclick="filterByChemClass('all')"
                            class="mt-2 bg-[#0E2F3F] hover:bg-[#17445A] text-white px-4 py-2 rounded-lg text-xs font-semibold cursor-pointer">
                            Показать все позиции страницы
                        </button>
                    </div>

                    <div class="mt-10">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </main>
    </div>

    {{-- МОДАЛЬНОЕ ОКНО: СПРАВОЧНИК ТАРЫ --}}
    <div id="packaging-modal"
        class="hidden fixed inset-0 z-50 bg-[#09202C]/70 backdrop-blur-xs items-center justify-center p-4 overflow-y-auto"
        role="dialog" aria-modal="true" aria-labelledby="packaging-modal-title">
        <div class="bg-white border border-[#D3E2EE] rounded-2xl max-w-4xl w-full shadow-2xl overflow-hidden my-8">
            <div class="bg-[#0E2F3F] text-white px-6 py-4 flex items-center justify-between gap-4">
                <div>
                    <h3 id="packaging-modal-title" class="font-bold text-base">
                        Справочник промышленной тары и способов применения
                    </h3>
                    <p class="text-xs text-[#9BB7C7]">
                        Стандартные форматы отгрузки и обозначения из каталога PCC Navigator
                    </p>
                </div>
                <button type="button" onclick="closePackagingModal()"
                    class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-white/15 text-white/80 hover:text-white hover:bg-white/10 transition-colors cursor-pointer"
                    aria-label="Закрыть справочник">✕</button>
            </div>

            <div class="p-6 sm:p-8 grid lg:grid-cols-12 gap-8 max-h-[78vh] overflow-y-auto">
                <div class="lg:col-span-7 space-y-3">
                    <h4 class="font-bold text-sm text-[#0E2F3F] mb-3">Варианты тары и фасовки</h4>
                    <div class="border border-[#D3E2EE] rounded-xl divide-y divide-[#D3E2EE] overflow-hidden">
                        @php
                            $packagingGuide = [
                                ['title' => '1 л бутылка ПНД', 'note' => 'Для антисептиков и тестовых образцов', 'vol' => '1 л', 'mat' => 'ПНД'],
                                ['title' => '5 л бутылка ПЭТ', 'note' => 'Жидкое мыло, гигиена рук и HoReCa', 'vol' => '5 л', 'mat' => 'ПЭТ'],
                                ['title' => '10 л канистра ПНД', 'note' => 'Штабелируемая промышленная канистра', 'vol' => '10 л', 'mat' => 'ПНД'],
                                ['title' => '20 л / 30 л канистра ПНД', 'note' => 'Стандарт для пищевых производств и ферм', 'vol' => '20–30 л', 'mat' => 'ПНД'],
                                ['title' => '200 л бочка', 'note' => 'Оптовые поставки на паллетах', 'vol' => '200 л', 'mat' => 'ПНД'],
                                ['title' => 'DPPL VO / Standard 1000 л', 'note' => 'Еврокуб с дыхательным клапаном VO для кислот/НУК', 'vol' => '1000 л', 'mat' => 'Еврокуб'],
                                ['title' => 'Цистерна (наливом)', 'note' => 'Прямые поставки крупным предприятиям', 'vol' => 'Налив', 'mat' => 'Спецтранспорт'],
                            ];
                        @endphp
                        @foreach($packagingGuide as $pack)
                            <div
                                class="px-4 py-3 flex items-center justify-between gap-4 bg-white hover:bg-[#F2F7FB] transition-colors">
                                <div>
                                    <div class="font-semibold text-sm text-[#0E2F3F]">{{ $pack['title'] }}</div>
                                    <div class="text-xs text-slate-500 mt-0.5">{{ $pack['note'] }}</div>
                                </div>
                                <div class="text-right shrink-0">
                                    <span
                                        class="font-mono text-xs font-semibold text-[#0284C7] tabular-nums">{{ $pack['vol'] }}</span>
                                    <div class="text-[11px] text-slate-400">{{ $pack['mat'] }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <h4 class="font-bold text-sm text-[#0E2F3F] mb-3">Направления применения</h4>
                    <div class="bg-[#0E2F3F] rounded-xl p-5 space-y-2.5 text-xs text-[#E2EEF6]">
                        <div>• СИП-мойка (замкнутые контуры CIP)</div>
                        <div>• Пенная мойка и пеногенераторы</div>
                        <div>• Дезинфекция поверхностей, инвентаря и тары</div>
                        <div>• Аэрозольная дезинфекция и установки тумана</div>
                        <div>• Дезбарьеры (летние и зимние до -25 °C)</div>
                        <div>• Гигиена рук и санитарная обработка персонала</div>
                        <div>• Обработка вымени до и после доения (АПК)</div>
                        <div>• Посудомоечные машины (автодозирование)</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- МОДАЛЬНОЕ ОКНО: TDS ПРЕДПРОСМОТР --}}
    <div id="tds-modal"
        class="hidden fixed inset-0 z-50 bg-[#09202C]/70 backdrop-blur-xs items-center justify-center p-4 overflow-y-auto"
        role="dialog" aria-modal="true" aria-labelledby="tds-modal-title">
        <div class="bg-white border border-[#D3E2EE] rounded-2xl max-w-3xl w-full shadow-2xl overflow-hidden my-8">
            <div class="bg-[#0E2F3F] text-white px-6 py-4 flex items-center justify-between gap-4 print:hidden">
                <div class="min-w-0">
                    <div id="tds-modal-title" class="font-bold text-sm truncate">Техническое описание (TDS)</div>
                    <div id="tds-modal-subtitle" class="text-xs text-[#9BB7C7] font-mono"></div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a id="tds-pdf-link" href="#" target="_blank"
                        class="hidden items-center gap-1.5 bg-white/10 hover:bg-white/20 text-white px-3 py-2 rounded-lg text-xs font-semibold transition-colors">
                        Открыть PDF
                    </a>
                    <button type="button" onclick="window.print()"
                        class="bg-[#2CA9CB] hover:bg-[#38BDF8] hover:text-[#0E2F3F] text-white px-3.5 py-2 rounded-lg text-xs font-semibold transition-colors cursor-pointer">
                        Печать / PDF
                    </button>
                    <button type="button" onclick="closeTdsModal()"
                        class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-white/15 text-white/80 hover:text-white hover:bg-white/10 transition-colors cursor-pointer"
                        aria-label="Закрыть документ">✕</button>
                </div>
            </div>

            <div class="p-6 sm:p-8 space-y-5 max-h-[75vh] overflow-y-auto text-sm text-slate-700">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 pb-4 border-b border-[#D3E2EE]">
                    <div>
                        <div class="text-xs uppercase tracking-wider text-[#2CA9CB] font-semibold mb-1">Технический лист
                            продукта (TDS)</div>
                        <h3 id="tds-body-name" class="text-2xl font-extrabold text-[#0E2F3F]"></h3>
                        <p class="text-xs text-slate-500 mt-1">Изготовитель: ООО «ПЦЦ Консьюмер Продактс Навигатор», г.
                            Гродно, Скидельское шоссе, 20А/2</p>
                    </div>
                    <div class="text-left sm:text-right font-mono text-xs text-slate-500 shrink-0">
                        <div>Артикул: <span id="tds-body-sku"></span></div>
                        <div>Бренд: <span id="tds-body-brand"></span></div>
                        <div id="tds-body-category"></div>
                    </div>
                </div>

                <div>
                    <h4 class="font-bold text-[#0E2F3F] mb-1.5">1. Назначение и описание</h4>
                    <p id="tds-body-desc" class="leading-relaxed whitespace-pre-line"></p>
                </div>

                <div>
                    <h4 class="font-bold text-[#0E2F3F] mb-2">2. Рекомендуемые режимы и характеристики</h4>
                    <div class="border border-[#D3E2EE] rounded-xl overflow-hidden divide-y divide-[#D3E2EE]">
                        <div class="grid grid-cols-2 px-4 py-2.5 bg-[#F2F7FB]">
                            <span class="text-slate-600">Характер среды</span>
                            <span id="tds-spec-env" class="font-semibold text-[#0E2F3F]"></span>
                        </div>
                        <div class="grid grid-cols-2 px-4 py-2.5">
                            <span class="text-slate-600">Пенообразование</span>
                            <span id="tds-spec-foam" class="font-medium text-[#0E2F3F]"></span>
                        </div>
                        <div class="grid grid-cols-2 px-4 py-2.5 bg-[#F2F7FB]">
                            <span class="text-slate-600">Значение pH (1%)</span>
                            <span id="tds-spec-ph" class="font-mono font-medium text-[#0E2F3F]"></span>
                        </div>
                        <div class="grid grid-cols-2 px-4 py-2.5">
                            <span class="text-slate-600">Рабочая концентрация</span>
                            <span id="tds-spec-conc" class="font-mono font-medium text-[#0E2F3F]"></span>
                        </div>
                        <div class="grid grid-cols-2 px-4 py-2.5 bg-[#F2F7FB]">
                            <span class="text-slate-600">Время экспозиции</span>
                            <span id="tds-spec-exp" class="font-mono font-medium text-[#0E2F3F]"></span>
                        </div>
                        <div class="grid grid-cols-2 px-4 py-2.5">
                            <span class="text-slate-600">Метод контроля</span>
                            <span id="tds-spec-ctrl" class="font-medium text-[#0E2F3F]"></span>
                        </div>
                        <div class="grid grid-cols-2 px-4 py-2.5 bg-[#F2F7FB]">
                            <span class="text-slate-600">Фасовка</span>
                            <span id="tds-spec-pack" class="font-mono text-[#0E2F3F]"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ВЫДВИЖНАЯ ПАНЕЛЬ: ЗАПРОС КП --}}
    <div id="quote-drawer" class="hidden fixed inset-0 z-50 bg-[#09202C]/70 backdrop-blur-xs justify-end" role="dialog"
        aria-modal="true" aria-labelledby="quote-drawer-title">
        <div class="bg-white w-full max-w-lg h-full shadow-2xl border-l border-[#D3E2EE] flex flex-col">
            <div class="bg-[#0E2F3F] text-white px-6 py-5 flex items-center justify-between gap-4 shrink-0">
                <div>
                    <h3 id="quote-drawer-title" class="font-bold text-lg">Запрос коммерческого предложения</h3>
                    <p class="text-xs text-[#9BB7C7] mt-0.5">Коммерческий отдел PCC Consumer Products Navigator</p>
                </div>
                <button type="button" onclick="closeQuoteDrawer()"
                    class="w-9 h-9 rounded-lg border border-white/15 flex items-center justify-center text-white/80 hover:text-white hover:bg-white/10 transition-colors cursor-pointer"
                    aria-label="Закрыть форму заявки">✕</button>
            </div>

            <div class="flex-1 overflow-y-auto p-6">
                <form id="quote-drawer-form" class="space-y-5">
                    <div id="quote-items-wrapper" class="hidden">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-semibold text-[#0E2F3F]">
                                Выбранные позиции (<span id="drawer-quote-count">0</span>)
                            </span>
                            <button type="button" onclick="clearQuoteItems()"
                                class="text-xs text-slate-500 hover:text-red-600 cursor-pointer">
                                Очистить список
                            </button>
                        </div>
                        <div id="quote-items-list"
                            class="border border-[#D3E2EE] rounded-xl divide-y divide-[#D3E2EE] bg-[#F2F7FB]"></div>
                    </div>

                    <div class="grid grid-cols-2 gap-1.5 p-1 bg-[#E5EFF8] rounded-xl border border-[#D3E2EE]">
                        <button type="button" onclick="setQuoteType('b2b')" id="quote-type-b2b"
                            class="py-2.5 px-3 rounded-lg text-xs font-semibold bg-white text-[#0E2F3F] shadow-xs transition-colors cursor-pointer">
                            Оптовая поставка (B2B)
                        </button>
                        <button type="button" onclick="setQuoteType('stm')" id="quote-type-stm"
                            class="py-2.5 px-3 rounded-lg text-xs font-semibold text-slate-600 hover:text-[#0E2F3F] transition-colors cursor-pointer">
                            Контрактный розлив (СТМ)
                        </button>
                    </div>
                    <input type="hidden" id="quote-type-input" value="b2b">

                    <div class="space-y-3.5">
                        <div>
                            <label for="quote-name" class="block text-xs font-medium text-slate-700 mb-1">Контактное лицо
                                *</label>
                            <input id="quote-name" type="text" required placeholder="Иван Петров"
                                class="w-full bg-white border border-[#D3E2EE] rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#2CA9CB]">
                        </div>
                        <div>
                            <label for="quote-company" class="block text-xs font-medium text-slate-700 mb-1">Предприятие /
                                организация</label>
                            <input id="quote-company" type="text" placeholder="ОАО «Молочный комбинат»"
                                class="w-full bg-white border border-[#D3E2EE] rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#2CA9CB]">
                        </div>
                        <div class="grid sm:grid-cols-2 gap-3.5">
                            <div>
                                <label for="quote-phone" class="block text-xs font-medium text-slate-700 mb-1">Телефон
                                    *</label>
                                <input id="quote-phone" type="tel" required placeholder="+375 29 000-00-00"
                                    class="w-full bg-white border border-[#D3E2EE] rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#2CA9CB]">
                            </div>
                            <div>
                                <label for="quote-email" class="block text-xs font-medium text-slate-700 mb-1">Email</label>
                                <input id="quote-email" type="email" placeholder="snab@company.by"
                                    class="w-full bg-white border border-[#D3E2EE] rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#2CA9CB]">
                            </div>
                        </div>
                        <div>
                            <label for="quote-comment" class="block text-xs font-medium text-slate-700 mb-1">Комментарий или
                                требуемые объёмы</label>
                            <textarea id="quote-comment" rows="3"
                                placeholder="Укажите требуемый объём, тару или запрос на образцы..."
                                class="w-full bg-white border border-[#D3E2EE] rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#2CA9CB]"></textarea>
                        </div>
                    </div>
                    <x-antibot-fields />
                    <button type="submit" id="quote-submit-btn"
                        class="w-full bg-[#2CA9CB] hover:bg-[#2393B3] text-white px-5 py-3 rounded-lg text-sm font-semibold transition-colors cursor-pointer">
                        Отправить запрос в коммерческий отдел
                    </button>
                </form>
            </div>
        </div>
    </div>
    {{-- ПЛАВАЮЩАЯ КНОПКА ВНИЗУ ЭКРАНА: СОЗДАТЬ ЗАПРОС --}}
    {{-- ПЛАВАЮЩАЯ КНОПКА ВНИЗУ ЭКРАНА: СОЗДАТЬ ЗАПРОС --}}
    <div id="floating-quote-bar"
        class="hidden fixed bottom-5 inset-x-4 sm:inset-x-auto sm:left-1/2 sm:-translate-x-1/2 z-40">
        <div
            class="bg-[#0E2F3F]/95 backdrop-blur-md text-white border border-white/15 rounded-xl pl-4 pr-2.5 py-2 shadow-[0_16px_40px_-10px_rgba(9,32,44,0.55)] flex items-center justify-between gap-3 sm:min-w-[360px]">
            <div class="flex items-center gap-2.5 text-sm">
                <svg class="w-4 h-4 text-[#38BDF8] shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2m-6 9h6m-6 4h4" />
                </svg>
                <span class="text-[#C8DCE8]">В запросе:</span>
                <span id="floating-quote-count" class="font-mono font-bold text-white tabular-nums">0</span>
            </div>
            <div class="flex items-center gap-1.5">
                <button type="button" onclick="openQuoteDrawer()"
                    class="inline-flex items-center gap-2 bg-[#2CA9CB] hover:bg-[#38BDF8] hover:text-[#0E2F3F] text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors cursor-pointer whitespace-nowrap">
                    Создать запрос →
                </button>
                <button type="button" onclick="clearQuoteItems()"
                    class="inline-flex items-center justify-center w-9 h-9 rounded-lg text-white/70 hover:text-white hover:bg-white/10 transition-colors cursor-pointer shrink-0"
                    title="Очистить и закрыть" aria-label="Очистить список и закрыть">
                    ✕
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        window.__PCC_PRODUCTS = @json($jsProducts);

        (function () {
            const STORAGE_KEY = 'pcc_quote_items_v1';

            function loadQuote() {
                try {
                    const raw = localStorage.getItem(STORAGE_KEY);
                    return raw ? JSON.parse(raw) : [];
                } catch (e) {
                    return [];
                }
            }

            function saveQuote(items) {
                try {
                    localStorage.setItem(STORAGE_KEY, JSON.stringify(items));
                } catch (e) { }
                syncQuoteUI();
            }

            function syncQuoteUI() {
                const items = loadQuote();
                const count = items.length;
                const heroCount = document.getElementById('hero-quote-count');
                const barBtn = document.getElementById('bar-quote-btn');
                const floatingBar = document.getElementById('floating-quote-bar');
                const floatingCount = document.getElementById('floating-quote-count');
                const barCount = document.getElementById('bar-quote-count');
                const drawerCount = document.getElementById('drawer-quote-count');
                const wrapper = document.getElementById('quote-items-wrapper');
                const list = document.getElementById('quote-items-list');

                if (heroCount) heroCount.textContent = count > 0 ? `(${count})` : '';
                if (barCount) barCount.textContent = String(count);
                if (barBtn) {
                    barBtn.classList.toggle('hidden', count === 0);
                    barBtn.classList.toggle('inline-flex', count > 0);
                }
                if (drawerCount) drawerCount.textContent = String(count);
                if (floatingCount) floatingCount.textContent = String(count);
                if (floatingBar) floatingBar.classList.toggle('hidden', count === 0);

                document.querySelectorAll('[data-quote-btn]').forEach((btn) => {
                    const id = Number(btn.getAttribute('data-quote-btn'));
                    const exists = items.some((i) => Number(i.id) === id);
                    btn.textContent = exists ? '✓ В заявке' : '+ В запрос';
                    btn.classList.toggle('bg-emerald-700', exists);
                    btn.classList.toggle('bg-[#0E2F3F]', !exists);
                    btn.classList.toggle('hover:bg-[#17445A]', !exists);
                });

                if (wrapper && list) {
                    wrapper.classList.toggle('hidden', count === 0);
                    list.innerHTML = '';
                    items.forEach((item) => {
                        const row = document.createElement('div');
                        row.className = 'px-3.5 py-2.5 flex items-center justify-between gap-3 text-sm';

                        const info = document.createElement('div');
                        info.className = 'min-w-0';

                        const title = document.createElement('div');
                        title.className = 'font-semibold text-[#0E2F3F] truncate';
                        title.textContent = item.name;

                        const meta = document.createElement('div');
                        meta.className = 'text-xs text-slate-500 font-mono truncate';
                        meta.textContent = `${item.sku} · ${item.packaging}`;

                        info.appendChild(title);
                        info.appendChild(meta);

                        const rmBtn = document.createElement('button');
                        rmBtn.type = 'button';
                        rmBtn.className = 'px-2 py-1 text-xs text-slate-400 hover:text-red-600 cursor-pointer shrink-0';
                        rmBtn.textContent = '✕';
                        rmBtn.setAttribute('aria-label', 'Удалить позицию');
                        rmBtn.onclick = () => window.removeQuoteItem(item.id);

                        row.appendChild(info);
                        row.appendChild(rmBtn);
                        list.appendChild(row);
                    });
                }
            }

            window.toggleQuoteItem = function (productId) {
                const p = window.__PCC_PRODUCTS[productId];
                if (!p) return;
                const items = loadQuote();
                const idx = items.findIndex((i) => Number(i.id) === Number(productId));
                if (idx >= 0) {
                    items.splice(idx, 1);
                } else {
                    items.push({ id: p.id, name: p.name, sku: p.sku, packaging: p.packaging });
                }
                saveQuote(items);
            };

            window.removeQuoteItem = function (productId) {
                const items = loadQuote().filter((i) => Number(i.id) !== Number(productId));
                saveQuote(items);
            };

            window.clearQuoteItems = function () {
                saveQuote([]);
            };

            window.openPackagingModal = function () {
                const modal = document.getElementById('packaging-modal');
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            };

            window.closePackagingModal = function () {
                const modal = document.getElementById('packaging-modal');
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            };

            window.openTdsModal = function (productId) {
                const p = window.__PCC_PRODUCTS[productId];
                if (!p) return;

                document.getElementById('tds-modal-title').textContent = `Техническое описание (TDS) — ${p.name}`;
                document.getElementById('tds-modal-subtitle').textContent = `${p.sku} · ООО «ПЦЦ Консьюмер Продактс Навигатор»`;
                document.getElementById('tds-body-name').textContent = p.name;
                document.getElementById('tds-body-sku').textContent = p.sku;
                document.getElementById('tds-body-brand').textContent = p.brand;
                document.getElementById('tds-body-category').textContent = p.category;
                document.getElementById('tds-body-desc').textContent = p.description || p.shortDescription || '—';
                document.getElementById('tds-spec-env').textContent = p.envLabel;
                document.getElementById('tds-spec-foam').textContent = p.foam;
                document.getElementById('tds-spec-ph').textContent = p.ph;
                document.getElementById('tds-spec-conc').textContent = p.concentration;
                document.getElementById('tds-spec-exp').textContent = p.exposure;
                document.getElementById('tds-spec-ctrl').textContent = p.controlMethod;
                document.getElementById('tds-spec-pack').textContent = p.packaging;

                const pdfLink = document.getElementById('tds-pdf-link');
                if (p.tdsUrl) {
                    pdfLink.href = p.tdsUrl;
                    pdfLink.classList.remove('hidden');
                    pdfLink.classList.add('inline-flex');
                } else {
                    pdfLink.classList.add('hidden');
                    pdfLink.classList.remove('inline-flex');
                }

                const modal = document.getElementById('tds-modal');
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            };

            window.closeTdsModal = function () {
                const modal = document.getElementById('tds-modal');
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            };

            window.openQuoteDrawer = function () {
                syncQuoteUI();
                const drawer = document.getElementById('quote-drawer');
                drawer.classList.remove('hidden');
                drawer.classList.add('flex');
            };

            window.closeQuoteDrawer = function () {
                const drawer = document.getElementById('quote-drawer');
                drawer.classList.add('hidden');
                drawer.classList.remove('flex');
            };

            window.setQuoteType = function (type) {
                document.getElementById('quote-type-input').value = type;
                const b2b = document.getElementById('quote-type-b2b');
                const stm = document.getElementById('quote-type-stm');
                if (type === 'b2b') {
                    b2b.className = 'py-2.5 px-3 rounded-lg text-xs font-semibold bg-white text-[#0E2F3F] shadow-xs transition-colors cursor-pointer';
                    stm.className = 'py-2.5 px-3 rounded-lg text-xs font-semibold text-slate-600 hover:text-[#0E2F3F] transition-colors cursor-pointer';
                } else {
                    stm.className = 'py-2.5 px-3 rounded-lg text-xs font-semibold bg-white text-[#0E2F3F] shadow-xs transition-colors cursor-pointer';
                    b2b.className = 'py-2.5 px-3 rounded-lg text-xs font-semibold text-slate-600 hover:text-[#0E2F3F] transition-colors cursor-pointer';
                }
            };

            window.filterByChemClass = function (chemKey) {
                const items = document.querySelectorAll('[data-product-item]');
                let visible = 0;

                items.forEach((el) => {
                    const match = chemKey === 'all' || el.getAttribute('data-chem-class') === chemKey;
                    el.classList.toggle('hidden', !match);
                    if (match) visible++;
                });

                document.querySelectorAll('[data-chem-btn]').forEach((btn) => {
                    const active = btn.getAttribute('data-chem-btn') === chemKey;
                    btn.className = active
                        ? 'w-full flex items-center gap-2.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer bg-[#0E2F3F] text-white'
                        : 'w-full flex items-center gap-2.5 px-3 py-1.5 rounded-lg text-xs font-medium transition cursor-pointer bg-[#F8FBFE] text-slate-700 hover:bg-[#EEF5FC]';
                });

                const resetBtn = document.getElementById('chem-reset-btn');
                if (resetBtn) resetBtn.classList.toggle('hidden', chemKey === 'all');

                const emptyNotice = document.getElementById('chem-empty-notice');
                if (emptyNotice) emptyNotice.classList.toggle('hidden', items.length === 0 || visible > 0);
            };

            const form = document.getElementById('quote-drawer-form');
            if (form) {
                form.addEventListener('submit', async function (e) {
                    e.preventDefault();
                    const submitBtn = document.getElementById('quote-submit-btn');
                    const items = loadQuote();
                    const selectedLines = items.map((i) => `• ${i.name} (${i.sku})`).join('\n');
                    const rawComment = document.getElementById('quote-comment').value.trim();
                    const message = [
                        selectedLines ? `Выбранные позиции из каталога:\n${selectedLines}` : '',
                        rawComment ? `Комментарий:\n${rawComment}` : '',
                    ].filter(Boolean).join('\n\n') || 'Запрос КП из каталога продукции';

                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Отправка...';

                    try {
                        const res = await fetch('{{ route('leads.store') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            },
                            body: JSON.stringify({
                                type: document.getElementById('quote-type-input').value,
                                name: document.getElementById('quote-name').value.trim(),
                                company: document.getElementById('quote-company').value.trim(),
                                phone: document.getElementById('quote-phone').value.trim(),
                                email: document.getElementById('quote-email').value.trim(),
                                message: message,
                                website: form.querySelector('[name="website"]')?.value || '',
                                form_token: form.querySelector('[name="form_token"]')?.value || '',
                                antibot_answer: form.querySelector('[name="antibot_answer"]')?.value || '',
                            }),
                        });

                        const data = await res.json();
                        if (!res.ok) throw new Error(data.message || 'Ошибка отправки заявки');

                        form.reset();
                        clearQuoteItems();
                        closeQuoteDrawer();
                        if (typeof showToast === 'function') {
                            showToast('Заявка отправлена', data.message || 'Менеджер свяжется с вами в ближайшее время.');
                        }
                    } catch (err) {
                        if (typeof showToast === 'function') {
                            showToast('Ошибка', err.message || 'Проверьте заполнение полей.', true);
                        }
                    } finally {
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Отправить запрос в коммерческий отдел';
                    }
                });
            }

            // Закрытие по клику на фон
            ['packaging-modal', 'tds-modal', 'quote-drawer'].forEach((id) => {
                const el = document.getElementById(id);
                if (!el) return;
                el.addEventListener('click', (e) => {
                    if (e.target === el) {
                        el.classList.add('hidden');
                        el.classList.remove('flex');
                    }
                });
            });

            syncQuoteUI();
        })();
    </script>
@endpush