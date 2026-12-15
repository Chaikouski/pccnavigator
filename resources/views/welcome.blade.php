@extends('layouts.app')
@section('title', 'PCC Navigator — Производство химии и СТМ в Беларуси')
@section('meta_description', 'Производство бытовой, профессиональной, автомобильной и промышленной химии под ключ. Контрактный розлив СТМ, R&D и паспорта MSDS.')
@section('canonical', route('home'))

@push('head')
@php
    $homeSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Organization',
                'name' => 'PCC Consumer Products Navigator',
                'url' => route('home'),
                'logo' => asset('images/pcc-logo-full.png'),
                'email' => 'info@navigatorhim.by',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'Скидельское шоссе, 20A/2',
                    'addressLocality' => 'Гродно',
                    'postalCode' => '230003',
                    'addressCountry' => 'BY',
                ],
            ],
            [
                '@type' => 'WebSite',
                'name' => 'PCC Navigator',
                'url' => route('home'),
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => route('catalog') . '?search={search_term_string}',
                    'query-input' => 'required name=search_term_string',
                ],
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($homeSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endpush

@section('content')
    {{-- 1. СВЕТЛЫЙ ПЕРВЫЙ ЭКРАН (HERO В СТИЛЕ WINTER CMS) --}}
    {{-- 1. ПЕРВЫЙ ЭКРАН С СГЕНЕРИРОВАННОЙ ХИМИЧЕСКОЙ КАРТИНКОЙ В СТИЛЕ WINTER CMS --}}
    <section class="relative bg-[#132B44] text-white overflow-hidden">
        <img src="{{ asset('images/hero-chemistry.jpg') }}" alt="Химическая лаборатория PCC Navigator"
            class="absolute inset-0 w-full h-full object-cover object-center">
        <div class="absolute inset-0 bg-gradient-to-b from-[#0E2F3F]/85 via-[#132B44]/70 to-[#0E2F3F]/85"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 pt-36 pb-20 lg:pt-44 lg:pb-24">
            <div class="grid lg:grid-cols-12 gap-12 lg:gap-10 items-center">
                <div class="lg:col-span-7">
                    <p class="text-sm font-semibold text-[#38BDF8] mb-4">
                        Химическое производство полного цикла · Беларусь
                    </p>
                    <h1
                        class="text-4xl sm:text-5xl lg:text-[3.4rem] font-medium text-white leading-[1.08] mb-6 [text-wrap:balance]">
                        Современные решения в области химии и контрактного розлива
                    </h1>
                    <p class="text-lg text-slate-200 mb-8 leading-relaxed max-w-2xl">
                        Разработка рецептур, выпуск бытовой, профессиональной и автомобильной химии с лабораторным контролем
                        качества каждой партии.
                    </p>
                    <div class="flex flex-wrap items-center gap-4">
                        <a href="{{ route('catalog') }}"
                            class="bg-[#1E88E5] hover:bg-[#38BDF8] hover:text-[#0E2F3F] text-white px-7 py-3.5 rounded-xl font-semibold text-sm shadow-lg shadow-black/20 transition-colors">
                            Перейти в каталог
                        </a>
                        <a href="#stm"
                            class="bg-white/10 hover:bg-white/20 backdrop-blur-xs text-white border border-white/25 px-7 py-3.5 rounded-xl font-semibold text-sm transition-colors">
                            Заказать СТМ
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="bg-[#091E2C]/85 border border-white/15 rounded-2xl p-6 sm:p-7 shadow-2xl">
                        <div class="flex items-center justify-between pb-4 mb-5 border-b border-white/10">
                            <span class="text-base font-medium tracking-wide text-white">Производственный контур</span>
                            <span class="text-xs font-medium tracking-wide text-[#38BDF8]">B2B и СТМ</span>
                        </div>
                        <div class="grid grid-cols-2 gap-3.5">
                            <div class="p-4 rounded-xl bg-white/[0.04] border border-white/10">
                                <span class="block text-[11px] font-medium text-[#38BDF8] tabular-nums mb-1.5">01</span>
                                <div class="text-[15px] font-medium text-white leading-snug">R&amp;D Лаборатория</div>
                                <p class="text-[13px] text-[#C8DCE8] mt-1.5 leading-relaxed">Разработка и адаптация формул
                                    под ТЗ</p>
                            </div>
                            <div class="p-4 rounded-xl bg-white/[0.04] border border-white/10">
                                <span class="block text-[11px] font-medium text-[#38BDF8] tabular-nums mb-1.5">02</span>
                                <div class="text-[15px] font-medium text-white leading-snug">Контроль сырья</div>
                                <p class="text-[13px] text-[#C8DCE8] mt-1.5 leading-relaxed">Паспорта качества на каждую
                                    партию</p>
                            </div>
                            <div class="p-4 rounded-xl bg-white/[0.04] border border-white/10">
                                <span class="block text-[11px] font-medium text-[#38BDF8] tabular-nums mb-1.5">03</span>
                                <div class="text-[15px] font-medium text-white leading-snug">Гибкая тара</div>
                                <p class="text-[13px] text-[#C8DCE8] mt-1.5 leading-relaxed">От флаконов 500 мл до еврокубов
                                    1000 л</p>
                            </div>
                            <div class="p-4 rounded-xl bg-white/[0.04] border border-white/10">
                                <span class="block text-[11px] font-medium text-[#38BDF8] tabular-nums mb-1.5">04</span>
                                <div class="text-[15px] font-medium text-white leading-snug">Документация</div>
                                <p class="text-[13px] text-[#C8DCE8] mt-1.5 leading-relaxed">Полные пакеты MSDS и TDS в
                                    каталоге</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-16 pt-10 border-t border-white/15 grid grid-cols-2 md:grid-cols-4 gap-8">
                <div>
                    <div class="text-3xl font-extrabold text-white tabular-nums">10+</div>
                    <div class="text-sm text-slate-300 mt-1">лет опыта в отрасли</div>
                </div>
                <div>
                    <div class="text-3xl font-extrabold text-[#38BDF8] tabular-nums">150+</div>
                    <div class="text-sm text-slate-300 mt-1">наименований продукции</div>
                </div>
                <div>
                    <div class="text-3xl font-extrabold text-white">R&amp;D</div>
                    <div class="text-sm text-slate-300 mt-1">собственная лаборатория</div>
                </div>
                <div>
                    <div class="text-3xl font-extrabold text-white">СТМ</div>
                    <div class="text-sm text-slate-300 mt-1">контрактный розлив под ключ</div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. О КОМПАНИИ (СВЕТЛЫЙ БЛОК #F2F7FB) --}}
    <section id="about" class="py-24 bg-[#F2F7FB]">
        <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#2CA9CB]">О предприятии</p>
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[#0E2F3F] mt-2 mb-5 [text-wrap:balance]">
                    Технологичность и стабильность поставок
                </h2>
                <p class="text-slate-600 leading-relaxed mb-8">
                    Мы объединяем современную производственную базу и строгий лабораторный контроль, обеспечивая партнёров
                    эффективными и безопасными химическими составами для дома, клининга, автосервиса и промышленности.
                </p>
                <div class="grid sm:grid-cols-2 gap-6 pt-6 border-t border-[#D3E2EE]">
                    <div>
                        <h3 class="font-bold text-sm text-[#0E2F3F] mb-2">Входной контроль</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">Проверка каждой партии сырья и готовой продукции
                            по паспортам качества.</p>
                    </div>
                    <div>
                        <h3 class="font-bold text-sm text-[#0E2F3F] mb-2">Гибкая фасовка</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">Розлив от потребительских флаконов до промышленных
                            канистр и еврокубов.</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 grid sm:grid-cols-2 gap-6">
                <div class="h-80 rounded-2xl bg-[#E4EEF7] border border-[#D3E2EE] overflow-hidden shadow-sm">
                    <img src="https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?auto=format&fit=crop&w=800&q=80"
                        alt="Лаборатория" class="w-full h-full object-cover">
                </div>
                <div class="h-80 rounded-2xl bg-[#E4EEF7] border border-[#D3E2EE] overflow-hidden shadow-sm sm:mt-8">
                    <img src="https://images.unsplash.com/photo-1565793298595-6a879b1d9492?auto=format&fit=crop&w=800&q=80"
                        alt="Линия розлива" class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </section>

    {{-- 3. НАПРАВЛЕНИЯ ПРОДУКЦИИ (ТЁМНО-ПЕТРОЛЬНЫЙ БЛОК #0E2F3F) --}}
    <section id="products" class="py-24 bg-[#0E2F3F] text-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-12 gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#38BDF8]">Ассортимент</p>
                    <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white mt-2">
                        Направления продукции
                    </h2>
                </div>
                <a href="{{ route('catalog') }}"
                    class="inline-flex items-center justify-center bg-[#2CA9CB] hover:bg-[#38BDF8] hover:text-[#0E2F3F] text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition-colors whitespace-nowrap">
                    Смотреть весь каталог →
                </a>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($categories as $index => $category)
                    <a href="{{ route('catalog', ['category' => $category->slug]) }}"
                        class="group bg-[#143B4E]/80 border border-white/10 rounded-2xl p-6 hover:border-[#38BDF8] hover:bg-[#17445A] transition-all block">
                        @if($category->image)
                            <div class="mb-5 flex items-center justify-start" style="width: 112px; height: 112px;">
                                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}"
                                    class="w-full h-full object-contain drop-shadow-[0_10px_18px_rgba(0,0,0,0.35)] group-hover:scale-105 transition-transform duration-300">
                            </div>
                        @else
                            <div
                                class="w-10 h-10 rounded-xl bg-[#2CA9CB]/20 text-[#38BDF8] group-hover:bg-[#2CA9CB] group-hover:text-white flex items-center justify-center font-bold text-sm mb-5 transition-colors tabular-nums">
                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </div>
                        @endif
                        <h3 class="font-bold text-lg text-white mb-2 group-hover:text-[#38BDF8] transition-colors">
                            {{ $category->name }}
                        </h3>
                        <p class="text-sm text-[#B8CEDB] leading-relaxed">{{ $category->description }}</p>
                    </a>
                @empty
                    <div
                        class="col-span-full text-center py-12 bg-[#143B4E]/60 rounded-2xl border border-dashed border-white/20 text-[#B8CEDB]">
                        Категории пока не добавлены. Создайте их в админ-панели (<code class="text-white">/admin</code>).
                    </div>
                @endforelse
            </div>
    </section>

    {{-- 4. КОНТРАКТНОЕ ПРОИЗВОДСТВО СТМ (СВЕТЛЫЙ БЛОК #F2F7FB) --}}
    <section id="stm" class="py-24 bg-[#F2F7FB]">
        <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#2CA9CB] mb-3">
                    Private Label
                </p>
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[#0E2F3F] mb-5 [text-wrap:balance]">
                    Контрактное производство под вашим брендом (СТМ)
                </h2>
                <p class="text-slate-600 text-base leading-relaxed mb-8">
                    Разработаем рецептуру или адаптируем готовый состав, подберём тару, оформим разрешительную документацию
                    и выпустим партию точно в срок.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="#request"
                        class="bg-[#2CA9CB] hover:bg-[#2393B3] text-white px-6 py-3 rounded-lg font-semibold text-sm transition-colors">
                        Обсудить запуск СТМ
                    </a>
                    <a href="{{ route('catalog') }}"
                        class="bg-transparent hover:bg-[#2CA9CB]/10 text-[#2CA9CB] border border-[#2CA9CB] px-6 py-3 rounded-lg font-semibold text-sm transition-colors">
                        Образцы рецептур
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6 grid sm:grid-cols-2 gap-4">
                <div class="bg-[#FAFDFE] border border-[#D3E2EE] rounded-2xl p-6">
                    <div class="text-xs font-bold text-[#2CA9CB] mb-2 tabular-nums">01</div>
                    <h3 class="font-bold text-[#0E2F3F] mb-1.5">Подбор и R&amp;D</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">Адаптация действующей рецептуры или разработка новой
                        формулы.</p>
                </div>
                <div class="bg-[#FAFDFE] border border-[#D3E2EE] rounded-2xl p-6">
                    <div class="text-xs font-bold text-[#2CA9CB] mb-2 tabular-nums">02</div>
                    <h3 class="font-bold text-[#0E2F3F] mb-1.5">Тара и дизайн</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">Подбор флаконов, канистр и этикетки под стандарты
                        торговых сетей.</p>
                </div>
                <div class="bg-[#FAFDFE] border border-[#D3E2EE] rounded-2xl p-6">
                    <div class="text-xs font-bold text-[#2CA9CB] mb-2 tabular-nums">03</div>
                    <h3 class="font-bold text-[#0E2F3F] mb-1.5">Сертификация</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">Полное оформление СГР, деклараций и паспортов
                        безопасности MSDS.</p>
                </div>
                <div class="bg-[#FAFDFE] border border-[#D3E2EE] rounded-2xl p-6">
                    <div class="text-xs font-bold text-[#2CA9CB] mb-2 tabular-nums">04</div>
                    <h3 class="font-bold text-[#0E2F3F] mb-1.5">Розлив и отгрузка</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">Производство партии на собственных линиях и доставка
                        по графику.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. ОТРАСЛИ И ФОРМАТЫ РАБОТЫ (ТЁМНО-ПЕТРОЛЬНЫЙ БЛОК #0E2F3F) --}}
    <section id="industries" class="py-24 bg-[#0E2F3F] text-white">
        <div class="max-w-7xl mx-auto px-6">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#38BDF8]">Для бизнеса</p>
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white mt-2 mb-12">С кем мы работаем</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-[#143B4E]/80 border border-white/10 rounded-2xl p-8">
                    <h3 class="text-xl font-bold text-white mb-3">Розничные сети и дистрибьюторы</h3>
                    <p class="text-[#B8CEDB] text-sm leading-relaxed">Стабильные оптовые поставки востребованных линеек
                        товаров с полным пакетом сертификатов.</p>
                </div>
                <div class="bg-[#143B4E]/80 border border-white/10 rounded-2xl p-8">
                    <h3 class="text-xl font-bold text-white mb-3">Владельцы брендов (СТМ)</h3>
                    <p class="text-[#B8CEDB] text-sm leading-relaxed">Производство продукции под вашей торговой маркой,
                        включая работу на давальческом сырье.</p>
                </div>
                <div class="bg-[#143B4E]/80 border border-white/10 rounded-2xl p-8">
                    <h3 class="text-xl font-bold text-white mb-3">Промышленные предприятия</h3>
                    <p class="text-[#B8CEDB] text-sm leading-relaxed">Поставка специализированных технических моющих средств
                        и промышленной химии.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. ФОРМА ЗАЯВКИ B2B / СТМ (СВЕТЛЫЙ БЛОК #F2F7FB ПЕРЕД ТЁМНЫМ ПОДВАЛОМ) --}}
    <section id="request" class="py-24 bg-[#F2F7FB]">
        <div class="max-w-7xl mx-auto px-6">
            <div
                class="bg-[#FAFDFE] border border-[#D3E2EE] rounded-2xl p-8 sm:p-12 shadow-sm grid lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#2CA9CB]">Коммерческий отдел</p>
                    <h2 class="text-3xl font-extrabold tracking-tight text-[#0E2F3F] mt-2 mb-4">Оставить заявку на
                        сотрудничество</h2>
                    <p class="text-slate-600 text-sm leading-relaxed mb-6">
                        Запросите актуальный оптовый прайс-лист, образцы продукции или расчёт себестоимости запуска
                        продукции под вашей торговой маркой (СТМ).
                    </p>
                    <div class="space-y-3 text-sm text-slate-700 border-t border-[#D3E2EE] pt-6">
                        <div><span class="font-semibold text-[#0E2F3F]">Оптовые продажи:</span> от 1 паллеты, отсрочка для
                            сетей</div>
                        <div><span class="font-semibold text-[#0E2F3F]">Контрактный розлив:</span> разработка формулы, тара,
                            этикетка</div>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    @if(session('success'))
                        <div
                            class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form id="lead-form" action="{{ route('leads.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="grid sm:grid-cols-2 gap-3 bg-[#E5EFF8] p-1.5 rounded-xl border border-[#D3E2EE]">
                            <label class="cursor-pointer block">
                                <input type="radio" name="type" value="b2b" checked class="hidden peer">
                                <div
                                    class="py-3 px-4 rounded-lg text-sm font-semibold text-center text-slate-600 peer-checked:bg-[#FAFDFE] peer-checked:text-[#0E2F3F] peer-checked:shadow-xs transition select-none">
                                    Оптовые поставки (B2B)
                                </div>
                            </label>
                            <label class="cursor-pointer block">
                                <input type="radio" name="type" value="stm" class="hidden peer">
                                <div
                                    class="py-3 px-4 rounded-lg text-sm font-semibold text-center text-slate-600 peer-checked:bg-[#FAFDFE] peer-checked:text-[#0E2F3F] peer-checked:shadow-xs transition select-none">
                                    Контрактное производство (СТМ)
                                </div>
                            </label>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1">Ваше имя *</label>
                                <input type="text" name="name" required placeholder="Иван Иванов"
                                    class="w-full bg-white border border-[#C7D9EB] rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#2CA9CB]">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1">Название компании</label>
                                <input type="text" name="company" placeholder="ООО «Компания»"
                                    class="w-full bg-white border border-[#C7D9EB] rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#2CA9CB]">
                            </div>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1">Телефон *</label>
                                <input type="text" name="phone" required placeholder="+375 (29) 000-00-00"
                                    class="w-full bg-white border border-[#C7D9EB] rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#2CA9CB]">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1">Email</label>
                                <input type="email" name="email" placeholder="mail@company.by"
                                    class="w-full bg-white border border-[#C7D9EB] rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#2CA9CB]">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Комментарий или интересующая
                                продукция</label>
                            <textarea name="message" rows="3"
                                placeholder="Укажите интересующие позиции, ориентировочный объём партии или пожелания по СТМ..."
                                class="w-full bg-white border border-[#C7D9EB] rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#2CA9CB]"></textarea>
                        </div>

                        <button type="submit"
                            class="w-full sm:w-auto bg-[#2CA9CB] hover:bg-[#2393B3] text-white px-8 py-3.5 rounded-lg font-semibold text-sm transition-colors cursor-pointer">
                            Отправить заявку
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.getElementById('lead-form')?.addEventListener('submit', async function (e) {
            e.preventDefault();
            const form = this;
            const btn = form.querySelector('button[type="submit"]');
            const originalText = btn.textContent;

            btn.disabled = true;
            btn.textContent = 'Отправка...';

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new FormData(form)
                });

                const data = await response.json();

                if (response.ok) {
                    form.reset();
                    showToast('Заявка отправлена', data.message);
                } else {
                    showToast('Ошибка заполнения', data.message || 'Проверьте правильность введённых данных.', true);
                }
            } catch (error) {
                showToast('Ошибка сети', 'Не удалось отправить заявку. Попробуйте ещё раз.', true);
            } finally {
                btn.disabled = false;
                btn.textContent = originalText;
            }
        });
    </script>
@endpush