@extends('layouts.app')

@section('title', 'Контакты — ООО «ПЦЦ Консьюмер Продактс Навигатор»')
@section('meta_description', 'Контактная информация, телефоны отделов продаж и закупок, адрес предприятия, режим работы и реквизиты ООО «ПЦЦ Консьюмер Продактс Навигатор» в г. Гродно.')
@section('canonical', route('contacts'))

@section('content')
    {{-- 1. ПЕРВЫЙ ЭКРАН С ФОНОМ ЗДАНИЯ (В СТИЛЕ ГЛАВНОЙ СТРАНИЦЫ) --}}
    <section class="relative bg-[#132B44] text-white overflow-hidden">
        <img src="{{ asset('images/contacts-cover.jpg') }}"
            alt="Административное здание ООО «ПЦЦ Консьюмер Продактс Навигатор» в Гродно"
            class="absolute inset-0 w-full h-full object-cover object-center">
        <div class="absolute inset-0 bg-gradient-to-b from-[#0E2F3F]/82 via-[#132B44]/62 to-[#0E2F3F]/88"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 pt-36 pb-20 lg:pt-44 lg:pb-24">
            <div class="grid lg:grid-cols-12 gap-12 lg:gap-10 items-center">
                <div class="lg:col-span-7">
                    <p class="text-sm font-semibold text-[#38BDF8] mb-4">
                        Гродно · Республика Беларусь · ISO 9001:2015
                    </p>
                    <h1 class="text-4xl sm:text-5xl lg:text-[3.4rem] font-medium text-white leading-[1.08] mb-6 [text-wrap:balance]">
                        Контакты и прямая связь с предприятием
                    </h1>
                    <p class="text-lg text-slate-200 mb-8 leading-relaxed max-w-2xl">
                        ООО «ПЦЦ Консьюмер Продактс Навигатор» — производство бытовой, профессиональной химии и ПЭТ-упаковки в составе концерна PCC Consumer Products (Германия).
                    </p>
                    <div class="flex flex-wrap items-center gap-4">
                        <a href="#feedback-form"
                            class="bg-[#1E88E5] hover:bg-[#38BDF8] hover:text-[#0E2F3F] text-white px-7 py-3.5 rounded-xl font-semibold text-sm shadow-lg shadow-black/20 transition-colors whitespace-nowrap">
                            Направить обращение
                        </a>
                        <button type="button"
                            onclick="copyText('230003, Республика Беларусь, г. Гродно, Скидельское шоссе, 20А/2', 'Адрес скопирован', this)"
                            class="bg-white/10 hover:bg-white/20 backdrop-blur-xs text-white border border-white/25 px-7 py-3.5 rounded-xl font-semibold text-sm transition-colors whitespace-nowrap cursor-pointer">
                            Скопировать адрес
                        </button>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="bg-[#091E2C]/80 border border-white/15 rounded-2xl p-6 sm:p-7 shadow-2xl">
                        <div class="flex items-center justify-between pb-4 mb-5 border-b border-white/10">
                            <span class="text-base font-medium tracking-wide text-white">Основные контакты</span>
                            <span class="text-xs font-medium tracking-wide text-[#38BDF8] tabular-nums">УНП 500523189</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div class="p-4 rounded-xl bg-white/[0.04] border border-white/10">
                                <div class="flex items-center justify-between gap-2 mb-1.5">
                                    <span class="text-[11px] font-medium text-[#38BDF8]">Адрес предприятия</span>
                                    <button type="button" onclick="copyText('230003, Республика Беларусь, г. Гродно, Скидельское шоссе, 20А/2', 'Адрес скопирован', this)"
                                        class="text-[11px] font-medium text-slate-300 hover:text-white cursor-pointer">
                                        Копировать
                                    </button>
                                </div>
                                <div class="text-[15px] font-medium text-white leading-snug">г. Гродно, Скидельское шоссе, 20А/2</div>
                                <p class="text-[12px] text-[#C8DCE8] mt-1.5 leading-relaxed">Индекс 230003 · Беларусь</p>
                            </div>
                            <div class="p-4 rounded-xl bg-white/[0.04] border border-white/10">
                                <div class="flex items-center justify-between gap-2 mb-1.5">
                                    <span class="text-[11px] font-medium text-[#38BDF8]">Приемная и факс</span>
                                    <button type="button" onclick="copyText('+375 (152) 68-53-31', 'Телефон скопирован', this)"
                                        class="text-[11px] font-medium text-slate-300 hover:text-white cursor-pointer">
                                        Копировать
                                    </button>
                                </div>
                                <a href="tel:+375152685331" class="block text-[15px] font-medium text-white hover:text-[#38BDF8] transition-colors leading-snug tabular-nums">
                                    +375 (152) 68-53-31
                                </a>
                                <a href="tel:+375297881275" class="block text-[13px] text-[#C8DCE8] hover:text-white transition-colors mt-1.5 tabular-nums">
                                    +375 (29) 788-12-75
                                </a>
                            </div>
                            <div class="p-4 rounded-xl bg-white/[0.04] border border-white/10">
                                <div class="flex items-center justify-between gap-2 mb-1.5">
                                    <span class="text-[11px] font-medium text-[#38BDF8]">Электронная почта</span>
                                    <button type="button" onclick="copyText('info@navigatorhim.by', 'Email скопирован', this)"
                                        class="text-[11px] font-medium text-slate-300 hover:text-white cursor-pointer">
                                        Копировать
                                    </button>
                                </div>
                                <a href="mailto:info@navigatorhim.by" class="block text-[15px] font-medium text-white hover:text-[#38BDF8] transition-colors leading-snug break-all">
                                    info@navigatorhim.by
                                </a>
                                <p class="text-[12px] text-[#C8DCE8] mt-1.5 leading-relaxed">Официальная переписка</p>
                            </div>
                            <div class="p-4 rounded-xl bg-white/[0.04] border border-white/10">
                                <div class="text-[11px] font-medium text-[#38BDF8] mb-1.5">Режим работы</div>
                                <div class="text-[15px] font-medium text-white leading-snug tabular-nums">Пн–Пт: 08:45–17:15</div>
                                <p class="text-[12px] text-[#C8DCE8] mt-1.5 leading-relaxed">Сб–Вс: выходной</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-16 pt-10 border-t border-white/15 grid grid-cols-2 md:grid-cols-4 gap-8">
                <div>
                    <div class="text-3xl font-extrabold text-white tabular-nums">Пн–Пт</div>
                    <div class="text-sm text-slate-300 mt-1">08:45–17:15 · работа офиса и отгрузок</div>
                </div>
                <div>
                    <div class="text-3xl font-extrabold text-[#38BDF8] tabular-nums">20А/2</div>
                    <div class="text-sm text-slate-300 mt-1">Скидельское шоссе, г. Гродно</div>
                </div>
                <div>
                    <div class="text-3xl font-extrabold text-white">B2B и СТМ</div>
                    <div class="text-sm text-slate-300 mt-1">прямые специалисты по продажам</div>
                </div>
                <div>
                    <div class="text-3xl font-extrabold text-white">Розница</div>
                    <div class="text-sm text-slate-300 mt-1">для физлиц за наличный расчет</div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Отделы и специалисты --}}
    <section id="departments" class="bg-[#F8FAFC] py-16">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                        Отделы и специалисты
                    </h2>
                    <p class="mt-2 text-base text-slate-600 max-w-2xl">
                        Свяжитесь напрямую с профильным специалистом по бытовой или промышленной химии, СТМ, закупкам и документообороту.
                    </p>
                </div>

                <div class="w-full lg:w-80">
                    <label for="contacts-search" class="sr-only">Поиск по отделам и специалистам</label>
                    <input id="contacts-search" type="search" placeholder="Поиск: СТМ, закупки, фамилия..."
                        class="w-full h-11 rounded-lg border border-slate-300 bg-white px-4 text-sm text-slate-900 placeholder:text-slate-400 focus:border-sky-600 focus:outline-none">
                </div>
            </div>

            {{-- Вкладки фильтрации --}}
            <div class="mt-7 inline-flex flex-wrap gap-1.5 rounded-xl border border-slate-200 bg-slate-100 p-1.5" role="tablist" aria-label="Фильтр по отделам">
                <button type="button" data-filter="all" class="filter-tab rounded-lg bg-white px-4 py-2 text-sm font-medium text-slate-900 shadow-xs cursor-pointer">
                    Все отделы
                </button>
                <button type="button" data-filter="commercial" class="filter-tab rounded-lg px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-900 cursor-pointer">
                    Коммерческий отдел
                </button>
                <button type="button" data-filter="management" class="filter-tab rounded-lg px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-900 cursor-pointer">
                    Руководство и приемная
                </button>
                <button type="button" data-filter="finance_legal" class="filter-tab rounded-lg px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-900 cursor-pointer">
                    Бухгалтерия и право
                </button>
            </div>

            @php
                $contacts = [
                    [
                        'category' => 'management',
                        'department' => 'Руководство',
                        'role' => 'Директор',
                        'name' => 'Чайковская Ольга Петровна',
                        'focus' => 'Общее руководство предприятием и стратегическое партнерство',
                        'phones' => ['+375 (152) 68-53-31', '+375 (29) 788-12-75'],
                        'email' => 'info@navigatorhim.by',
                        'note' => 'Связь через приемную предприятия',
                    ],
                    [
                        'category' => 'commercial',
                        'department' => 'Коммерческий отдел',
                        'role' => 'Специалист по продаже',
                        'name' => 'Матыс Надежда Евгеньевна',
                        'focus' => 'Бытовая химия · Контрактное производство (СТМ)',
                        'phones' => ['+375 (29) 767-98-84'],
                        'email' => 'sales2@navigatorhim.by',
                        'note' => null,
                    ],
                    [
                        'category' => 'commercial',
                        'department' => 'Коммерческий отдел',
                        'role' => 'Специалист по продаже',
                        'name' => 'Русиновская Полина Евгеньевна',
                        'focus' => 'Промышленная химия · Профессиональные средства и клининг',
                        'phones' => ['+375 (29) 547-86-80'],
                        'email' => 'sales5@navigatorhim.by',
                        'note' => null,
                    ],
                    [
                        'category' => 'commercial',
                        'department' => 'Коммерческий отдел',
                        'role' => 'Специалист по продаже',
                        'name' => 'Будник Ольга Юрьевна',
                        'focus' => 'Оптовые поставки и сопровождение коммерческих заказов',
                        'phones' => ['+375 (33) 393-69-00'],
                        'email' => 'sales3@navigatorhim.by',
                        'note' => null,
                    ],
                    [
                        'category' => 'commercial',
                        'department' => 'Коммерческий отдел',
                        'role' => 'Специалист по организации закупок',
                        'name' => 'Кожаева Татьяна Викторовна',
                        'focus' => 'Сырье, ПЭТ-тара, комплектующие и предложения поставщиков',
                        'phones' => ['+375 (29) 200-98-73'],
                        'email' => 'sales1@navigatorhim.by',
                        'note' => null,
                    ],
                    [
                        'category' => 'commercial',
                        'department' => 'Логистика и ВЭД',
                        'role' => 'Специалист по таможенному декларированию',
                        'name' => 'Дарморос Юрий Геннадьевич',
                        'focus' => 'Экспорт, импорт и таможенное оформление грузов',
                        'phones' => ['+375 (29) 200-81-98'],
                        'email' => 'adm@navigatorhim.by',
                        'note' => null,
                    ],
                    [
                        'category' => 'finance_legal',
                        'department' => 'Бухгалтерия',
                        'role' => 'Ведущий бухгалтер',
                        'name' => 'Вадейко Юлия Валерьевна',
                        'focus' => 'Сверки расчетов, первичные документы и финансовые вопросы',
                        'phones' => ['+375 (29) 576-62-45'],
                        'email' => 'buh@navigatorhim.by',
                        'note' => null,
                    ],
                    [
                        'category' => 'finance_legal',
                        'department' => 'Юридический отдел',
                        'role' => 'Юрисконсульт',
                        'name' => 'Мирошниченко Юлия Владимировна',
                        'focus' => 'Договорная работа, правовое сопровождение и согласования',
                        'phones' => ['+375 (29) 788-12-75'],
                        'email' => 'law@navigatorhim.by',
                        'note' => null,
                    ],
                ];
            @endphp

            <div id="contacts-grid" class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach($contacts as $person)
                    <article
                        class="contact-card flex flex-col justify-between rounded-xl border border-slate-200 bg-white p-6 hover:border-slate-300 transition-colors"
                        data-category="{{ $person['category'] }}"
                        data-search="{{ mb_strtolower($person['department'] . ' ' . $person['role'] . ' ' . $person['name'] . ' ' . $person['focus'] . ' ' . $person['email'] . ' ' . implode(' ', $person['phones'])) }}">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 text-xs font-medium text-slate-500">
                                <span class="text-sky-700">{{ $person['department'] }}</span>
                                <span aria-hidden="true">·</span>
                                <span>{{ $person['role'] }}</span>
                            </div>
                            <h3 class="mt-2 text-lg font-semibold text-slate-900">{{ $person['name'] }}</h3>
                            <p class="mt-1.5 text-sm text-slate-600 leading-relaxed">{{ $person['focus'] }}</p>
                        </div>

                        <div class="mt-5 pt-4 border-t border-slate-100 space-y-2.5">
                            @foreach($person['phones'] as $phone)
                                <div class="flex items-center justify-between gap-3">
                                    <a href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}"
                                        class="text-sm font-medium text-slate-900 hover:text-sky-700 transition-colors tabular-nums">
                                        {{ $phone }}
                                    </a>
                                    <button type="button" onclick="copyText('{{ $phone }}', 'Телефон скопирован', this)"
                                        class="text-xs font-medium text-slate-500 hover:text-slate-900 px-2.5 py-1 rounded hover:bg-slate-100 transition-colors cursor-pointer">
                                        Копировать
                                    </button>
                                </div>
                            @endforeach

                            @if($person['email'])
                                <div class="flex items-center justify-between gap-3">
                                    <a href="mailto:{{ $person['email'] }}"
                                        class="text-sm font-medium text-sky-700 hover:text-sky-800 hover:underline">
                                        {{ $person['email'] }}
                                    </a>
                                    <button type="button" onclick="copyText('{{ $person['email'] }}', 'Email скопирован', this)"
                                        class="text-xs font-medium text-slate-500 hover:text-slate-900 px-2.5 py-1 rounded hover:bg-slate-100 transition-colors cursor-pointer">
                                        Копировать
                                    </button>
                                </div>
                            @endif

                            @if($person['note'])
                                <p class="text-xs text-slate-500 pt-1">{{ $person['note'] }}</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            <div id="contacts-empty" class="hidden mt-8 rounded-xl border border-slate-200 bg-white px-6 py-12 text-center">
                <p class="text-base font-semibold text-slate-900">По вашему запросу специалисты не найдены</p>
                <p class="mt-1 text-sm text-slate-600">Попробуйте изменить запрос или сбросить фильтр отделов.</p>
                <button type="button" onclick="resetContactFilters()"
                    class="mt-4 inline-flex items-center justify-center rounded-lg border border-slate-200 bg-slate-50 px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-slate-100 cursor-pointer">
                    Показать все отделы
                </button>
            </div>
        </div>
    </section>

    {{-- 3. Проезд, розница и реквизиты --}}
    <section id="requisites" class="bg-white py-16 border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-6 flex flex-col justify-between">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                        Расположение и проезд
                    </h2>
                    <p class="mt-2 text-base text-slate-600 leading-relaxed">
                        Предприятие расположено в г. Гродно на Скидельском шоссе, 20А/2 с удобным подъездом со стороны трассы М6.
                    </p>

                    <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-5">
                        <p class="text-sm font-medium text-slate-800">
                            230003, Республика Беларусь, г. Гродно, Скидельское шоссе, 20А/2
                        </p>
                        <div class="mt-4 flex flex-wrap gap-3">
                            <a href="https://yandex.by/maps/?text=%D0%B3.%20%D0%93%D1%80%D0%BE%D0%B4%D0%BD%D0%BE%2C%20%D0%A1%D0%BA%D0%B8%D0%B4%D0%B5%D0%BB%D1%8C%D1%81%D0%BA%D0%BE%D0%B5%20%D1%88%D0%BE%D1%81%D1%81%D0%B5%2C%2020%D0%90%2F2"
                                target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center justify-center rounded-lg bg-[#0E2F3F] text-white hover:bg-[#132B44] px-4 py-2.5 text-sm font-semibold transition-colors">
                                Открыть в Яндекс Картах
                            </a>
                            <a href="https://www.google.com/maps/search/?api=1&query=%D0%B3.+%D0%93%D1%80%D0%BE%D0%B4%D0%BD%D0%BE,+%D0%A1%D0%BA%D0%B8%D0%B4%D0%B5%D0%BB%D1%8C%D1%81%D0%BA%D0%BE%D0%B5+%D1%88%D0%BE%D1%81%D1%81%D0%B5,+20%D0%90/2"
                                target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white text-slate-800 hover:bg-slate-100 px-4 py-2.5 text-sm font-semibold transition-colors">
                                Google Карты
                            </a>
                        </div>
                    </div>
                </div>

                <div class="mt-5 rounded-xl border border-slate-200 bg-slate-50 p-5">
                    <h3 class="text-sm font-semibold text-slate-900">Розничная продажа для физических лиц</h3>
                    <p class="mt-1.5 text-sm text-slate-600 leading-relaxed">
                        На территории предприятия по адресу г. Гродно, Скидельское шоссе, 20А/2 осуществляется розничная продажа продукции физическим лицам за наличный расчет (Пн–Пт: 08:45–17:15).
                    </p>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-6 sm:p-7 h-full flex flex-col justify-between">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h2 class="text-2xl font-bold tracking-tight text-slate-900">Реквизиты компании</h2>
                                <p class="mt-1 text-sm text-slate-600">Для договоров и официальной переписки</p>
                            </div>
                            <button type="button" onclick="copyRequisites(this)"
                                class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-semibold text-slate-800 hover:bg-slate-100 transition-colors cursor-pointer">
                                Скопировать все
                            </button>
                        </div>

                        <dl class="mt-6 divide-y divide-slate-200 rounded-xl border border-slate-200 bg-white">
                            <div class="grid sm:grid-cols-12 gap-1 sm:gap-4 px-5 py-3.5">
                                <dt class="sm:col-span-4 text-xs sm:text-sm font-medium text-slate-500">Полное наименование</dt>
                                <dd class="sm:col-span-8 text-sm font-medium text-slate-900">ООО «ПЦЦ Консьюмер Продактс Навигатор»</dd>
                            </div>
                            <div class="grid sm:grid-cols-12 gap-1 sm:gap-4 px-5 py-3.5">
                                <dt class="sm:col-span-4 text-xs sm:text-sm font-medium text-slate-500">УНП</dt>
                                <dd class="sm:col-span-8 text-sm font-medium text-slate-900 tabular-nums">500523189</dd>
                            </div>
                            <div class="grid sm:grid-cols-12 gap-1 sm:gap-4 px-5 py-3.5">
                                <dt class="sm:col-span-4 text-xs sm:text-sm font-medium text-slate-500">Адрес</dt>
                                <dd class="sm:col-span-8 text-sm font-medium text-slate-900">230003, Республика Беларусь, г. Гродно, Скидельское шоссе, 20А/2</dd>
                            </div>
                            <div class="grid sm:grid-cols-12 gap-1 sm:gap-4 px-5 py-3.5">
                                <dt class="sm:col-span-4 text-xs sm:text-sm font-medium text-slate-500">Тел. / факс</dt>
                                <dd class="sm:col-span-8 text-sm font-medium text-slate-900 tabular-nums">+375 (152) 68-53-31 · +375 (152) 96-99-89</dd>
                            </div>
                            <div class="grid sm:grid-cols-12 gap-1 sm:gap-4 px-5 py-3.5">
                                <dt class="sm:col-span-4 text-xs sm:text-sm font-medium text-slate-500">Мобильный</dt>
                                <dd class="sm:col-span-8 text-sm font-medium text-slate-900 tabular-nums">+375 (29) 788-12-75</dd>
                            </div>
                            <div class="grid sm:grid-cols-12 gap-1 sm:gap-4 px-5 py-3.5">
                                <dt class="sm:col-span-4 text-xs sm:text-sm font-medium text-slate-500">Электронная почта</dt>
                                <dd class="sm:col-span-8 text-sm font-medium text-slate-900">info@navigatorhim.by · pccnavigator@pcc.eu</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Форма обратной связи (подключена к route('leads.store')) --}}
    <section id="feedback-form" class="bg-[#F8FAFC] py-16 border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-5">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">Направить обращение</h2>
                <p class="mt-3 text-base text-slate-600 leading-relaxed">
                    Оставьте заявку на оптовую поставку или контрактное производство (СТМ) — обращение попадет в систему обработки заявок предприятия.
                </p>
                <div class="mt-6 rounded-xl border border-slate-200 bg-white p-5">
                    <div class="text-xs font-medium text-slate-500">Прямая связь с приемной</div>
                    <a href="tel:+375152685331" class="mt-1 block text-base font-semibold text-slate-900 hover:text-sky-700 tabular-nums">
                        +375 (152) 68-53-31
                    </a>
                    <a href="mailto:info@navigatorhim.by" class="mt-1 block text-sm font-medium text-sky-700 hover:underline">
                        info@navigatorhim.by
                    </a>
                </div>
            </div>

            <div class="lg:col-span-7">
                <form id="contact-lead-form" action="{{ route('leads.store') }}" method="POST"
                    class="rounded-xl border border-slate-200 bg-white p-6 sm:p-8 space-y-5">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-slate-800 mb-2">Тип обращения</label>
                        <div class="inline-flex rounded-lg border border-slate-200 bg-slate-100 p-1">
                            <label class="cursor-pointer">
                                <input type="radio" name="type" value="b2b" checked class="sr-only peer">
                                <span class="block rounded-md px-4 py-1.5 text-sm font-medium text-slate-600 peer-checked:bg-white peer-checked:text-slate-900 peer-checked:shadow-xs">
                                    Опт / B2B
                                </span>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="type" value="stm" class="sr-only peer">
                                <span class="block rounded-md px-4 py-1.5 text-sm font-medium text-slate-600 peer-checked:bg-white peer-checked:text-slate-900 peer-checked:shadow-xs">
                                    Контрактное производство (СТМ)
                                </span>
                            </label>
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-5">
                        <div>
                            <label for="lead-name" class="block text-sm font-medium text-slate-800">Ваше имя *</label>
                            <input id="lead-name" type="text" name="name" required
                                class="mt-1.5 w-full h-11 rounded-lg border border-slate-300 px-3.5 text-sm focus:border-sky-600 focus:outline-none">
                        </div>
                        <div>
                            <label for="lead-company" class="block text-sm font-medium text-slate-800">Организация</label>
                            <input id="lead-company" type="text" name="company"
                                class="mt-1.5 w-full h-11 rounded-lg border border-slate-300 px-3.5 text-sm focus:border-sky-600 focus:outline-none">
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-5">
                        <div>
                            <label for="lead-phone" class="block text-sm font-medium text-slate-800">Телефон *</label>
                            <input id="lead-phone" type="tel" name="phone" required placeholder="+375 (29) 000-00-00"
                                class="mt-1.5 w-full h-11 rounded-lg border border-slate-300 px-3.5 text-sm focus:border-sky-600 focus:outline-none">
                        </div>
                        <div>
                            <label for="lead-email" class="block text-sm font-medium text-slate-800">Email</label>
                            <input id="lead-email" type="email" name="email" placeholder="name@company.by"
                                class="mt-1.5 w-full h-11 rounded-lg border border-slate-300 px-3.5 text-sm focus:border-sky-600 focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label for="lead-message" class="block text-sm font-medium text-slate-800">Комментарий</label>
                        <textarea id="lead-message" name="message" rows="4"
                            placeholder="Укажите интересующую продукцию или вопрос для специалиста..."
                            class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-600 focus:outline-none"></textarea>
                    </div>

                    <button type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-[#0E2F3F] hover:bg-[#132B44] text-white px-6 py-3 text-sm font-semibold transition-colors cursor-pointer">
                        Отправить заявку
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    function fallbackCopy(text) {
        const textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.setAttribute('readonly', '');
        textarea.style.position = 'fixed';
        textarea.style.top = '-9999px';
        textarea.style.opacity = '0';
        document.body.appendChild(textarea);
        textarea.focus();
        textarea.select();
        let ok = false;
        try {
            ok = document.execCommand('copy');
        } catch (e) {
            ok = false;
        }
        document.body.removeChild(textarea);
        return ok;
    }

    function markCopied(buttonEl, label) {
        if (buttonEl) {
            if (!buttonEl.dataset.originalText) {
                buttonEl.dataset.originalText = buttonEl.textContent.trim();
            }
            const copiedClass = buttonEl.classList.contains('text-white')
                ? 'text-emerald-300'
                : 'text-emerald-700';
            buttonEl.textContent = 'Скопировано';
            buttonEl.classList.add(copiedClass);
            clearTimeout(buttonEl._copyTimer);
            buttonEl._copyTimer = setTimeout(function () {
                buttonEl.textContent = buttonEl.dataset.originalText;
                buttonEl.classList.remove(copiedClass);
            }, 2000);
        }
        if (typeof showToast === 'function') {
            showToast('Скопировано', label || 'Текст скопирован в буфер обмена');
        }
    }

    function copyText(text, label, buttonEl) {
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(function () {
                markCopied(buttonEl, label);
            }).catch(function () {
                if (fallbackCopy(text)) {
                    markCopied(buttonEl, label);
                }
            });
            return;
        }

        if (fallbackCopy(text)) {
            markCopied(buttonEl, label);
        }
    }

    function copyRequisites(buttonEl) {
        const text = [
            'ООО «ПЦЦ Консьюмер Продактс Навигатор»',
            'УНП: 500523189',
            'Адрес: 230003, Республика Беларусь, г. Гродно, Скидельское шоссе, 20А/2',
            'Тел./факс: +375 (152) 68-53-31, +375 (152) 96-99-89',
            'Моб.: +375 (29) 788-12-75',
            'Email: info@navigatorhim.by'
        ].join('\n');
        copyText(text, 'Реквизиты компании скопированы', buttonEl);
    }

    (function () {
        let activeFilter = 'all';
        const searchInput = document.getElementById('contacts-search');
        const cards = Array.from(document.querySelectorAll('.contact-card'));
        const tabs = Array.from(document.querySelectorAll('.filter-tab'));
        const emptyBox = document.getElementById('contacts-empty');

        function applyFilters() {
            const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
            let visible = 0;

            cards.forEach(function (card) {
                const matchCat = activeFilter === 'all' || card.dataset.category === activeFilter;
                const matchQuery = !q || (card.dataset.search || '').includes(q);
                const show = matchCat && matchQuery;
                card.classList.toggle('hidden', !show);
                if (show) visible++;
            });

            if (emptyBox) {
                emptyBox.classList.toggle('hidden', visible > 0);
            }
        }

        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                activeFilter = tab.dataset.filter;
                tabs.forEach(function (t) {
                    const isSelected = t === tab;
                    t.classList.toggle('bg-white', isSelected);
                    t.classList.toggle('text-slate-900', isSelected);
                    t.classList.toggle('shadow-xs', isSelected);
                    t.classList.toggle('text-slate-600', !isSelected);
                });
                applyFilters();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', applyFilters);
        }

        window.resetContactFilters = function () {
            activeFilter = 'all';
            if (searchInput) searchInput.value = '';
            tabs[0]?.click();
        };

        const form = document.getElementById('contact-lead-form');
        if (form) {
            form.addEventListener('submit', async function (e) {
                e.preventDefault();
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
                    if (!response.ok) {
                        const firstError = data.errors ? Object.values(data.errors)[0][0] : 'Проверьте заполнение обязательных полей.';
                        if (typeof showToast === 'function') showToast('Ошибка', firstError, true);
                        return;
                    }
                    form.reset();
                    if (typeof showToast === 'function') {
                        showToast('Заявка отправлена', data.message || 'Менеджер свяжется с вами в ближайшее время.');
                    }
                } catch (err) {
                    form.submit();
                }
            });
        }
    })();
</script>
@endpush
