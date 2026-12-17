@extends('layouts.app')

@php
    $productDesc = \Illuminate\Support\Str::limit(
        strip_tags($product->short_description ?: $product->name . ' — оптовые поставки и контрактное производство СТМ от PCC Navigator.'),
        160
    );
    $productImage = $product->image ? asset('storage/' . $product->image) : asset('images/hero-chemistry.jpg');
    $parentGroup = $product->category?->parent;

    $breadcrumbs = [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Главная', 'item' => route('home')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Каталог', 'item' => route('catalog')],
    ];
    $pos = 3;
    if ($parentGroup) {
        $breadcrumbs[] = ['@type' => 'ListItem', 'position' => $pos++, 'name' => $parentGroup->name, 'item' => route('catalog', ['category' => $parentGroup->slug])];
    }
    if ($product->category) {
        $breadcrumbs[] = ['@type' => 'ListItem', 'position' => $pos++, 'name' => $product->category->name, 'item' => route('catalog', ['category' => $product->category->slug])];
    }
    $breadcrumbs[] = ['@type' => 'ListItem', 'position' => $pos, 'name' => $product->name, 'item' => route('product.show', $product->slug)];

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
                'itemListElement' => $breadcrumbs,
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

@section('content')
    <div class="bg-[#F2F7FB] min-h-screen pb-20">
        {{-- Верхняя панель хлебных крошек --}}
        <div class="bg-white border-b border-[#D3E2EE]">
            <div class="max-w-7xl mx-auto px-6 py-4 flex flex-wrap items-center justify-between gap-4">
                <nav class="flex flex-wrap items-center gap-2 text-xs text-slate-500" aria-label="Хлебные крошки">
                    <a href="{{ route('home') }}" class="hover:text-[#0E2F3F]">Главная</a>
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('catalog') }}" class="hover:text-[#0E2F3F]">Продукция</a>
                    @if($parentGroup)
                        <span aria-hidden="true">/</span>
                        <a href="{{ route('catalog', ['category' => $parentGroup->slug]) }}" class="hover:text-[#0E2F3F]">
                            {{ $parentGroup->name }}
                        </a>
                    @endif
                    @if($product->category)
                        <span aria-hidden="true">/</span>
                        <a href="{{ route('catalog', ['category' => $product->category->slug]) }}" class="hover:text-[#0E2F3F]">
                            {{ $product->category->name }}
                        </a>
                    @endif
                    <span aria-hidden="true">/</span>
                    <span class="text-[#0E2F3F] font-semibold">{{ $product->name }}</span>
                </nav>

                <a href="{{ $product->category ? route('catalog', ['category' => $product->category->slug]) : route('catalog') }}"
                    class="text-xs font-semibold text-[#0E2F3F] hover:text-[#2CA9CB] transition whitespace-nowrap">
                    ← Вернуться в каталог
                </a>
            </div>
        </div>

        <main class="max-w-7xl mx-auto px-6 pt-8">
            <div class="bg-white border border-[#D3E2EE] rounded-2xl overflow-hidden shadow-xs grid lg:grid-cols-12">
                <div class="lg:col-span-12 h-1 bg-[#0284C7]" aria-hidden="true"></div>

                {{-- Левая колонка: фото и фасовка --}}
                <div class="lg:col-span-5 bg-[#F4F8FC] border-b lg:border-b-0 lg:border-r border-[#D3E2EE] p-8 flex flex-col justify-between">
                    <div class="min-h-[320px] flex items-center justify-center">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                class="max-h-96 object-contain">
                        @else
                            <div class="w-60 aspect-[3/4] bg-white border border-[#D3E2EE] rounded-md p-6 flex flex-col justify-between shadow-sm">
                                <div>
                                    <div class="text-xs font-mono text-slate-400">{{ $product->sku ?: 'PCC' }}</div>
                                    <div class="font-extrabold text-2xl text-[#0E2F3F] mt-4">{{ $product->name }}</div>
                                </div>
                                <div class="bg-[#0E2F3F] text-white p-3 text-xs font-semibold uppercase tracking-wider">
                                    {{ $product->category->name ?? 'Продукция PCC' }}
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="mt-8 pt-6 border-t border-[#D3E2EE] space-y-4">
                        @if($product->packaging)
                            <div>
                                <div class="text-xs font-semibold text-[#0E2F3F] mb-1">Варианты фасовки</div>
                                <div class="font-mono text-sm font-semibold text-[#0284C7]">{{ $product->packaging }}</div>
                            </div>
                        @endif
                        <a href="{{ route('home') }}#request"
                            class="w-full inline-flex items-center justify-center bg-[#2CA9CB] hover:bg-[#2393B3] text-white px-5 py-3 rounded-xl text-sm font-semibold transition">
                            Запросить оптовую цену и образцы
                        </a>
                    </div>
                </div>

                {{-- Правая колонка: технический паспорт --}}
                <div class="lg:col-span-7 p-6 sm:p-10 space-y-8">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500 mb-2">
                            @if($parentGroup)
                                <span class="font-semibold text-[#0E2F3F]">{{ $parentGroup->name }}</span>
                                <span aria-hidden="true">·</span>
                            @endif
                            <span class="font-semibold text-[#0284C7]">{{ $product->category->name ?? '' }}</span>
                            @if($product->brand)
                                <span aria-hidden="true">·</span>
                                <span>{{ $product->brand }}</span>
                            @endif
                            @if($product->sku)
                                <span aria-hidden="true">·</span>
                                <span class="font-mono text-slate-400">Арт. {{ $product->sku }}</span>
                            @endif
                        </div>

                        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[#0E2F3F]">
                            {{ $product->name }}
                        </h1>

                        @if($product->short_description)
                            <p class="text-base text-slate-600 leading-relaxed mt-4">
                                {{ $product->short_description }}
                            </p>
                        @endif
                    </div>

                    @if($product->msds_file || $product->tds_file)
                        <div>
                            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">
                                Техническая документация
                            </h2>
                            <div class="flex flex-wrap gap-3">
                                @if($product->tds_file)
                                    <a href="{{ asset('storage/' . $product->tds_file) }}" target="_blank"
                                        class="inline-flex items-center gap-2 bg-[#0E2F3F] hover:bg-[#17445A] text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition">
                                        Техническое описание (TDS, PDF)
                                    </a>
                                @endif
                                @if($product->msds_file)
                                    <a href="{{ asset('storage/' . $product->msds_file) }}" target="_blank"
                                        class="inline-flex items-center gap-2 bg-white hover:bg-[#F2F7FB] text-[#0E2F3F] border border-[#D3E2EE] px-4 py-2.5 rounded-lg text-sm font-semibold transition">
                                        Паспорт безопасности (MSDS, PDF)
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if(!empty($product->specifications))
                        <div>
                            <h2 class="text-xs font-bold uppercase tracking-wider text-[#2CA9CB] mb-3">
                                Физико-химические показатели
                            </h2>
                            <div class="border border-[#D3E2EE] rounded-xl overflow-hidden divide-y divide-[#D3E2EE]">
                                @foreach($product->specifications as $key => $value)
                                    <div class="grid grid-cols-2 px-4 py-3 text-sm odd:bg-[#F8FBFE] even:bg-white">
                                        <span class="text-slate-600">{{ $key }}</span>
                                        <span class="font-mono font-medium text-[#0E2F3F] tabular-nums">{{ $value }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($product->description)
                        <div class="border-t border-[#E5EFF8] pt-6">
                            <h2 class="text-xs font-bold uppercase tracking-wider text-[#2CA9CB] mb-3">
                                Описание, применение и состав
                            </h2>
                            <div class="prose prose-slate max-w-none text-sm leading-relaxed">
                                {!! $product->description !!}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            @if($relatedProducts->isNotEmpty())
                <section class="mt-12">
                    <h2 class="font-bold text-xl text-[#0E2F3F] mb-5">Другие средства из этого раздела</h2>
                    <div class="grid md:grid-cols-3 gap-6">
                        @foreach($relatedProducts as $rel)
                            <a href="{{ route('product.show', $rel->slug) }}"
                                class="bg-white border border-[#D3E2EE] hover:border-[#2CA9CB] rounded-xl p-5 transition hover:shadow-md block">
                                <div class="text-xs text-[#0284C7] font-semibold mb-1">{{ $rel->category->name ?? '' }}</div>
                                <div class="font-bold text-base text-[#0E2F3F]">{{ $rel->name }}</div>
                                @if($rel->short_description)
                                    <p class="text-xs text-slate-600 line-clamp-2 mt-1.5">{{ $rel->short_description }}</p>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </main>
    </div>
@endsection