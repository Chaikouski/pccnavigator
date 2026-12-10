{{-- <!DOCTYPE html>
<html lang="ru" class="scroll-smooth">
{{-- <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PCC Navigator — Производство бытовой и промышленной химии, СТМ</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head> --}}
<body class="bg-[#F8FAFC] text-slate-900 font-['Inter',sans-serif] antialiased">

    <!-- 1. ТЁМНЫЙ ПЕРВЫЙ ЭКРАН (HERO) -->
    <div class="relative bg-[#0F141C] text-white overflow-hidden">
        <!-- Фоновое фото (замените на реальное фото вашего производства) -->
        <div class="absolute inset-0 opacity-30 bg-cover bg-center" 
             style="background-image: url('https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1920&q=80');">
        </div>
<div class="absolute inset-0 bg-linear-to-r from-[#0F141C] via-[#0F141C]/85 to-transparent"></div>

        <!-- Шапка -->
        <header class="relative z-10 border-b border-white/10">
            <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
                <a href="/" class="flex items-center gap-3 font-bold text-xl tracking-tight">
                    <!-- Сюда можно вставить ваш SVG-логотип PCC -->
                    <span class="w-9 h-9 rounded-lg bg-sky-500 flex items-center justify-center text-white font-extrabold">P</span>
                    <span>PCC NAVIGATOR</span>
                </a>

                <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-300">
                    <a href="#about" class="hover:text-white transition">О компании</a>
                    <a href="#products" class="hover:text-white transition">Продукция</a>
                    <a href="#stm" class="hover:text-white transition">Контрактное производство</a>
                    <a href="#industries" class="hover:text-white transition">Отрасли</a>
                    <a href="#contacts" class="hover:text-white transition">Контакты</a>
                </nav>

                <a href="#request" class="bg-white text-slate-900 hover:bg-slate-200 px-5 py-2.5 rounded-lg text-sm font-semibold transition">
                    Связаться с нами
                </a>
            </div>
        </header>

        <!-- Главный оффер -->
        <div class="relative z-10 max-w-7xl mx-auto px-6 py-24 lg:py-32">
            <div class="max-w-2xl">
                <span class="inline-block text-xs font-semibold uppercase tracking-wider text-sky-400 mb-4">
                    Химическое производство полного цикла
                </span>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight leading-tight mb-6">
                    Современные решения в области химии и контрактного розлива
                </h1>
                <p class="text-lg text-slate-300 mb-8 leading-relaxed">
                    Разработка рецептур, выпуск бытовой, профессиональной и автомобильной химии с лабораторным контролем качества каждой партии.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="#products" class="bg-sky-500 hover:bg-sky-600 text-white px-6 py-3.5 rounded-lg font-semibold text-sm transition">
                        Перейти в каталог
                    </a>
                    <a href="#stm" class="bg-white/10 hover:bg-white/20 text-white border border-white/15 px-6 py-3.5 rounded-lg font-semibold text-sm transition">
                        Заказать СТМ
                    </a>
                </div>
            </div>

            <!-- Ключевые показатели -->
            <div class="mt-20 pt-8 border-t border-white/10 grid grid-cols-2 md:grid-cols-4 gap-8">
                <div>
                    <div class="text-3xl font-bold text-white">10+</div>
                    <div class="text-sm text-slate-400 mt-1">лет опыта в отрасли</div>
                </div>
                <div>
                    <div class="text-3xl font-bold text-white">150+</div>
                    <div class="text-sm text-slate-400 mt-1">наименований продукции</div>
                </div>
                <div>
                    <div class="text-3xl font-bold text-white">R&amp;D</div>
                    <div class="text-sm text-slate-400 mt-1">собственная лаборатория</div>
                </div>
                <div>
                    <div class="text-3xl font-bold text-white">СТМ</div>
                    <div class="text-sm text-slate-400 mt-1">производство под ключ</div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. СВЕТЛАЯ СЕКЦИЯ: О ПРОИЗВОДСТВЕ -->
    <section id="about" class="py-24 max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-12 gap-12 items-start">
            <div class="lg:col-span-5">
                <span class="text-xs font-semibold uppercase tracking-wider text-sky-600">О компании</span>
                <h2 class="text-3xl font-bold tracking-tight mt-2 mb-6">Производственная база и контроль качества</h2>
                <p class="text-slate-600 leading-relaxed mb-8">
                    ООО «ПЦЦ Консьюмер Продактс Навигатор» обеспечивает полный цикл выпуска химической продукции: от подбора сырья и испытаний в лаборатории до автоматизированного розлива, фасовки и логистики.
                </p>
                <div class="grid sm:grid-cols-2 gap-6 pt-6 border-t border-slate-200">
                    <div>
                        <h3 class="font-semibold text-sm uppercase tracking-wide text-slate-900 mb-2">Входной контроль</h3>
                        <p class="text-sm text-slate-600">Проверка каждой партии сырья и готовой продукции по паспортам качества.</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-sm uppercase tracking-wide text-slate-900 mb-2">Гибкая фасовка</h3>
                        <p class="text-sm text-slate-600">Розлив от потребительских флаконов до промышленных канистр и еврокубов.</p>
                    </div>
                </div>
            </div>
            <div class="lg:col-span-7 grid sm:grid-cols-2 gap-6">
                <div class="h-80 rounded-xl bg-slate-200 overflow-hidden shadow-sm">
                    <img src="https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?auto=format&fit=crop&w=800&q=80" alt="Лаборатория" class="w-full h-full object-cover">
                </div>
                <div class="h-80 rounded-xl bg-slate-200 overflow-hidden shadow-sm sm:mt-8">
                    <img src="https://images.unsplash.com/photo-1565793298595-6a879b1d9492?auto=format&fit=crop&w=800&q=80" alt="Линия розлива" class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </section>

    <!-- 3. АКЦЕНТНЫЙ БАННЕР: КОНТРАКТНОЕ ПРОИЗВОДСТВО (СТМ) -->
    <section id="stm" class="py-12 max-w-7xl mx-auto px-6">
        <div class="relative rounded-2xl overflow-hidden bg-[#0F141C] p-8 sm:p-14">
            <div class="relative z-10 max-w-2xl mx-auto text-center bg-sky-600 text-white p-8 sm:p-10 rounded-xl shadow-xl">
                <h2 class="text-2xl sm:text-3xl font-bold mb-4">Контрактное производство под вашим брендом (СТМ)</h2>
                <p class="text-sky-100 text-sm sm:text-base mb-6">
                    Разработаем рецептуру или адаптируем готовый состав, подберём тару, оформим разрешительную документацию и выпустим партию точно в срок.
                </p>
                <a href="#request" class="inline-block bg-white text-slate-900 hover:bg-slate-100 px-6 py-3 rounded-lg font-semibold text-sm transition">
                    Обсудить запуск СТМ
                </a>
            </div>
        </div>
    </section>

    <!-- 4. НАПРАВЛЕНИЯ ПРОДУКЦИИ (ИЗ БАЗЫ ДАННЫХ) -->
    <section id="products" class="py-24 max-w-7xl mx-auto px-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-12 gap-4">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-sky-600">Ассортимент</span>
                <h2 class="text-3xl font-bold tracking-tight mt-2">Направления продукции</h2>
            </div>
            <a href="{{ route('catalog') }}" class="text-sm font-semibold text-sky-600 hover:text-sky-700 transition">
                Смотреть весь каталог →
            </a>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($categories as $index => $category)
                <a href="{{ route('catalog', ['category' => $category->slug]) }}" class="group bg-white border border-slate-200 rounded-xl p-6 hover:border-sky-500 hover:shadow-md transition block">
                    <div class="w-10 h-10 rounded-lg bg-sky-50 text-sky-600 group-hover:bg-sky-500 group-hover:text-white flex items-center justify-center font-bold mb-4 transition">
                        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                    </div>
                    <h3 class="font-bold text-lg mb-2 group-hover:text-sky-600 transition">{{ $category->name }}</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">{{ $category->description }}</p>
                </a>
            @empty
                <div class="col-span-full text-center py-12 bg-white rounded-xl border border-dashed border-slate-300 text-slate-500">
                    Категории пока не добавлены. Создайте их в админ-панели (<code class="text-slate-700">/admin</code>).
                </div>
            @endforelse
        </div>
    </section>

    <!-- 5. ТЁМНАЯ СЕКЦИЯ: ОТРАСЛИ И ФОРМАТЫ РАБОТЫ -->
    <section id="industries" class="bg-[#0F141C] text-white py-24">
        <div class="max-w-7xl mx-auto px-6">
            <span class="text-xs font-semibold uppercase tracking-wider text-sky-400">Для бизнеса</span>
            <h2 class="text-3xl font-bold tracking-tight mt-2 mb-12">С кем мы работаем</h2>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white/5 border border-white/10 rounded-xl p-8">
                    <h3 class="text-xl font-bold mb-3">Розничные сети и дистрибьюторы</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">Стабильные оптовые поставки востребованных линеек товаров с полным пакетом сертификатов.</p>
                </div>
                <div class="bg-white/5 border border-white/10 rounded-xl p-8">
                    <h3 class="text-xl font-bold mb-3">Владельцы брендов (СТМ)</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">Производство продукции под вашей торговой маркой, включая работу на давальческом сырье.</p>
                </div>
                <div class="bg-white/5 border border-white/10 rounded-xl p-8">
                    <h3 class="text-xl font-bold mb-3">Промышленные предприятия</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">Поставка специализированных технических моющих средств и промышленной химии.</p>
                </div>
            </div>
        </div>
    </section>

        <!-- СЕКЦИЯ ФОРМЫ ЗАЯВКИ B2B / СТМ -->
    <section id="request" class="py-24 max-w-7xl mx-auto px-6">
        <div class="bg-white border border-slate-200 rounded-2xl p-8 sm:p-12 shadow-sm grid lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-5">
                <span class="text-xs font-semibold uppercase tracking-wider text-sky-600">Коммерческий отдел</span>
                <h2 class="text-3xl font-bold tracking-tight mt-2 mb-4">Оставить заявку на сотрудничество</h2>
                <p class="text-slate-600 text-sm leading-relaxed mb-6">
                    Запросите актуальный оптовый прайс-лист, образцы продукции или расчёт себестоимости запуска продукции под вашей торговой маркой (СТМ).
                </p>
                <div class="space-y-3 text-sm text-slate-700 border-t border-slate-100 pt-6">
                    <div><span class="font-semibold">Оптовые продажи:</span> от 1 паллеты, отсрочка для сетей</div>
                    <div><span class="font-semibold">Контрактный розлив:</span> разработка формулы, тара, этикетка</div>
                </div>
            </div>

            <div class="lg:col-span-7">
                @if(session('success'))
                    <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                        {{ session('success') }}
                    </div>
                @endif

                <form id="lead-form" action="{{ route('leads.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <!-- Выбор типа заявки -->
<div class="grid sm:grid-cols-2 gap-3 bg-slate-100 p-1.5 rounded-xl">
    <label class="cursor-pointer block">
        <input type="radio" name="type" value="b2b" checked class="hidden peer">
        <div class="py-3 px-4 rounded-lg text-sm font-semibold text-center text-slate-600 peer-checked:bg-white peer-checked:text-sky-600 peer-checked:shadow-sm transition select-none">
            Оптовые поставки (B2B)
        </div>
    </label>
    <label class="cursor-pointer block">
        <input type="radio" name="type" value="stm" class="hidden peer">
        <div class="py-3 px-4 rounded-lg text-sm font-semibold text-center text-slate-600 peer-checked:bg-white peer-checked:text-sky-600 peer-checked:shadow-sm transition select-none">
            Контрактное производство (СТМ)
        </div>
    </label>
</div>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Ваше имя *</label>
                            <input type="text" name="name" required placeholder="Иван Иванов"
                                   class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-sky-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Название компании</label>
                            <input type="text" name="company" placeholder="ООО «Компания»"
                                   class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-sky-500">
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Телефон *</label>
                            <input type="text" name="phone" required placeholder="+375 (29) 000-00-00"
                                   class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-sky-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Email</label>
                            <input type="email" name="email" placeholder="mail@company.by"
                                   class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-sky-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Комментарий или интересующая продукция</label>
                        <textarea name="message" rows="3" placeholder="Укажите интересующие позиции, ориентировочный объём партии или пожелания по СТМ..."
                                  class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-sky-500"></textarea>
                    </div>

                    <button type="submit" class="w-full sm:w-auto bg-sky-600 hover:bg-sky-700 text-white px-8 py-3.5 rounded-lg font-semibold text-sm transition cursor-pointer">
                        Отправить заявку
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- 6. ТЁМНЫЙ ПОДВАЛ (FOOTER) -->
    <footer id="contacts" class="bg-[#090D13] text-slate-400 border-t border-white/10 py-16">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-12">
            <div>
                <div class="text-white font-bold text-lg mb-4">PCC NAVIGATOR</div>
                <p class="text-sm leading-relaxed">
                    Производство бытовой, профессиональной химии и контрактный розлив.
                </p>
            </div>
            <div>
                <div class="text-white font-semibold text-sm uppercase tracking-wider mb-4">Навигация</div>
                <ul class="space-y-2 text-sm">
                    <li><a href="#about" class="hover:text-white transition">О компании</a></li>
                    <li><a href="#products" class="hover:text-white transition">Продукция</a></li>
                    <li><a href="#stm" class="hover:text-white transition">Контрактное производство</a></li>
                </ul>
            </div>
            <div>
                <div class="text-white font-semibold text-sm uppercase tracking-wider mb-4">Коммерческий отдел</div>
                <p class="text-sm mb-2">Республика Беларусь, Гродненская обл.</p>
                <p class="text-sm text-white font-medium">info@pccnavigator.by</p>
            </div>
        </div>
    </footer>
    <!-- Всплывающее уведомление (Toast) -->
    <div id="toast-notification" class="fixed bottom-6 right-6 z-50 max-w-sm w-full bg-[#0F141C] text-white border border-slate-700 rounded-2xl p-4 shadow-2xl flex items-start gap-3.5 transition-all duration-300 translate-y-10 opacity-0 pointer-events-none">
        <div id="toast-icon" class="w-8 h-8 rounded-lg bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0 font-bold">
            ✓
        </div>
        <div class="flex-1 text-sm">
            <div id="toast-title" class="font-semibold text-white mb-0.5">Заявка отправлена</div>
            <p id="toast-message" class="text-slate-300 text-xs leading-relaxed"></p>
        </div>
        <button type="button" onclick="hideToast()" class="text-slate-400 hover:text-white text-lg leading-none cursor-pointer">
            ×
        </button>
    </div>

    <script>
        let toastTimeout;

        function showToast(title, message, isError = false) {
            const toast = document.getElementById('toast-notification');
            const icon = document.getElementById('toast-icon');
            document.getElementById('toast-title').textContent = title;
            document.getElementById('toast-message').textContent = message;

            if (isError) {
                icon.className = 'w-8 h-8 rounded-lg bg-red-500/20 text-red-400 flex items-center justify-center shrink-0 font-bold';
                icon.textContent = '!';
            } else {
                icon.className = 'w-8 h-8 rounded-lg bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0 font-bold';
                icon.textContent = '✓';
            }

            toast.classList.remove('translate-y-10', 'opacity-0', 'pointer-events-none');
            clearTimeout(toastTimeout);
            toastTimeout = setTimeout(hideToast, 5000);
        }

        function hideToast() {
            const toast = document.getElementById('toast-notification');
            toast.classList.add('translate-y-10', 'opacity-0', 'pointer-events-none');
        }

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

</body>
</html> --}}
@extends('layouts.app')

@section('custom_header', true)

@section('content')
    <!-- 1. ТЁМНЫЙ ПЕРВЫЙ ЭКРАН (HERO) -->
    <div class="relative bg-[#0F141C] text-white overflow-hidden">
        <!-- Фоновое фото (замените на реальное фото вашего производства) -->
        <div class="absolute inset-0 opacity-30 bg-cover bg-center" 
             style="background-image: url('https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1920&q=80');">
        </div>
        <div class="absolute inset-0 bg-linear-to-r from-[#0F141C] via-[#0F141C]/85 to-transparent"></div>

        <!-- Шапка -->
        <header class="relative z-10 border-b border-white/10">
            <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-3 font-bold text-xl tracking-tight">
                    <!-- Сюда можно вставить ваш SVG-логотип PCC -->
                    <span class="w-9 h-9 rounded-lg bg-sky-500 flex items-center justify-center text-white font-extrabold">P</span>
                    <span>PCC NAVIGATOR</span>
                </a>

                <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-300">
                    <a href="#about" class="hover:text-white transition">О компании</a>
                    <a href="{{ route('catalog') }}" class="hover:text-white transition">Продукция</a>
                    <a href="#stm" class="hover:text-white transition">Контрактное производство</a>
                    <a href="#industries" class="hover:text-white transition">Отрасли</a>
                    <a href="#contacts" class="hover:text-white transition">Контакты</a>
                </nav>

                <a href="#request" class="bg-white text-slate-900 hover:bg-slate-200 px-5 py-2.5 rounded-lg text-sm font-semibold transition">
                    Связаться с нами
                </a>
            </div>
        </header>

        <!-- Главный оффер -->
        <div class="relative z-10 max-w-7xl mx-auto px-6 py-24 lg:py-32">
            <div class="max-w-2xl">
                <span class="inline-block text-xs font-semibold uppercase tracking-wider text-sky-400 mb-4">
                    Химическое производство полного цикла
                </span>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight leading-tight mb-6">
                    Современные решения в области химии и контрактного розлива
                </h1>
                <p class="text-lg text-slate-300 mb-8 leading-relaxed">
                    Разработка рецептур, выпуск бытовой, профессиональной и автомобильной химии с лабораторным контролем качества каждой партии.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('catalog') }}" class="bg-sky-500 hover:bg-sky-600 text-white px-6 py-3.5 rounded-lg font-semibold text-sm transition">
                        Перейти в каталог
                    </a>
                    <a href="#stm" class="bg-white/10 hover:bg-white/20 text-white border border-white/15 px-6 py-3.5 rounded-lg font-semibold text-sm transition">
                        Заказать СТМ
                    </a>
                </div>
            </div>

            <!-- Ключевые показатели -->
            <div class="mt-20 pt-8 border-t border-white/10 grid grid-cols-2 md:grid-cols-4 gap-8">
                <div>
                    <div class="text-3xl font-bold text-white">10+</div>
                    <div class="text-sm text-slate-400 mt-1">лет опыта в отрасли</div>
                </div>
                <div>
                    <div class="text-3xl font-bold text-white">150+</div>
                    <div class="text-sm text-slate-400 mt-1">наименований продукции</div>
                </div>
                <div>
                    <div class="text-3xl font-bold text-white">R&amp;D</div>
                    <div class="text-sm text-slate-400 mt-1">собственная лаборатория</div>
                </div>
                <div>
                    <div class="text-3xl font-bold text-white">СТМ</div>
                    <div class="text-sm text-slate-400 mt-1">производство под ключ</div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. СВЕТЛАЯ СЕКЦИЯ: О ПРОИЗВОДСТВЕ -->
    <section id="about" class="py-24 max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-12 gap-12 items-start">
            <div class="lg:col-span-5">
                <span class="text-xs font-semibold uppercase tracking-wider text-sky-600">О компании</span>
                <h2 class="text-3xl font-bold tracking-tight mt-2 mb-6">Производственная база и контроль качества</h2>
                <p class="text-slate-600 leading-relaxed mb-8">
                    ООО «ПЦЦ Консьюмер Продактс Навигатор» обеспечивает полный цикл выпуска химической продукции: от подбора сырья и испытаний в лаборатории до автоматизированного розлива, фасовки и логистики.
                </p>
                <div class="grid sm:grid-cols-2 gap-6 pt-6 border-t border-slate-200">
                    <div>
                        <h3 class="font-semibold text-sm uppercase tracking-wide text-slate-900 mb-2">Входной контроль</h3>
                        <p class="text-sm text-slate-600">Проверка каждой партии сырья и готовой продукции по паспортам качества.</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-sm uppercase tracking-wide text-slate-900 mb-2">Гибкая фасовка</h3>
                        <p class="text-sm text-slate-600">Розлив от потребительских флаконов до промышленных канистр и еврокубов.</p>
                    </div>
                </div>
            </div>
            <div class="lg:col-span-7 grid sm:grid-cols-2 gap-6">
                <div class="h-80 rounded-xl bg-slate-200 overflow-hidden shadow-sm">
                    <img src="https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?auto=format&fit=crop&w=800&q=80" alt="Лаборатория" class="w-full h-full object-cover">
                </div>
                <div class="h-80 rounded-xl bg-slate-200 overflow-hidden shadow-sm sm:mt-8">
                    <img src="https://images.unsplash.com/photo-1565793298595-6a879b1d9492?auto=format&fit=crop&w=800&q=80" alt="Линия розлива" class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </section>

    <!-- 3. АКЦЕНТНЫЙ БАННЕР: КОНТРАКТНОЕ ПРОИЗВОДСТВО (СТМ) -->
    <section id="stm" class="py-12 max-w-7xl mx-auto px-6">
        <div class="relative rounded-2xl overflow-hidden bg-[#0F141C] p-8 sm:p-14">
            <div class="relative z-10 max-w-2xl mx-auto text-center bg-sky-600 text-white p-8 sm:p-10 rounded-xl shadow-xl">
                <h2 class="text-2xl sm:text-3xl font-bold mb-4">Контрактное производство под вашим брендом (СТМ)</h2>
                <p class="text-sky-100 text-sm sm:text-base mb-6">
                    Разработаем рецептуру или адаптируем готовый состав, подберём тару, оформим разрешительную документацию и выпустим партию точно в срок.
                </p>
                <a href="#request" class="inline-block bg-white text-slate-900 hover:bg-slate-100 px-6 py-3 rounded-lg font-semibold text-sm transition">
                    Обсудить запуск СТМ
                </a>
            </div>
        </div>
    </section>

    <!-- 4. НАПРАВЛЕНИЯ ПРОДУКЦИИ (ИЗ БАЗЫ ДАННЫХ) -->
    <section id="products" class="py-24 max-w-7xl mx-auto px-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-12 gap-4">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-sky-600">Ассортимент</span>
                <h2 class="text-3xl font-bold tracking-tight mt-2">Направления продукции</h2>
            </div>
            <a href="{{ route('catalog') }}" class="text-sm font-semibold text-sky-600 hover:text-sky-700 transition">
                Смотреть весь каталог →
            </a>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($categories as $index => $category)
                <a href="{{ route('catalog', ['category' => $category->slug]) }}" class="group bg-white border border-slate-200 rounded-xl p-6 hover:border-sky-500 hover:shadow-md transition block">
                    <div class="w-10 h-10 rounded-lg bg-sky-50 text-sky-600 group-hover:bg-sky-500 group-hover:text-white flex items-center justify-center font-bold mb-4 transition">
                        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                    </div>
                    <h3 class="font-bold text-lg mb-2 group-hover:text-sky-600 transition">{{ $category->name }}</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">{{ $category->description }}</p>
                </a>
            @empty
                <div class="col-span-full text-center py-12 bg-white rounded-xl border border-dashed border-slate-300 text-slate-500">
                    Категории пока не добавлены. Создайте их в админ-панели (<code class="text-slate-700">/admin</code>).
                </div>
            @endforelse
        </div>
    </section>

    <!-- 5. ТЁМНАЯ СЕКЦИЯ: ОТРАСЛИ И ФОРМАТЫ РАБОТЫ -->
    <section id="industries" class="bg-[#0F141C] text-white py-24">
        <div class="max-w-7xl mx-auto px-6">
            <span class="text-xs font-semibold uppercase tracking-wider text-sky-400">Для бизнеса</span>
            <h2 class="text-3xl font-bold tracking-tight mt-2 mb-12">С кем мы работаем</h2>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white/5 border border-white/10 rounded-xl p-8">
                    <h3 class="text-xl font-bold mb-3">Розничные сети и дистрибьюторы</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">Стабильные оптовые поставки востребованных линеек товаров с полным пакетом сертификатов.</p>
                </div>
                <div class="bg-white/5 border border-white/10 rounded-xl p-8">
                    <h3 class="text-xl font-bold mb-3">Владельцы брендов (СТМ)</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">Производство продукции под вашей торговой маркой, включая работу на давальческом сырье.</p>
                </div>
                <div class="bg-white/5 border border-white/10 rounded-xl p-8">
                    <h3 class="text-xl font-bold mb-3">Промышленные предприятия</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">Поставка специализированных технических моющих средств и промышленной химии.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- СЕКЦИЯ ФОРМЫ ЗАЯВКИ B2B / СТМ -->
    <section id="request" class="py-24 max-w-7xl mx-auto px-6">
        <div class="bg-white border border-slate-200 rounded-2xl p-8 sm:p-12 shadow-sm grid lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-5">
                <span class="text-xs font-semibold uppercase tracking-wider text-sky-600">Коммерческий отдел</span>
                <h2 class="text-3xl font-bold tracking-tight mt-2 mb-4">Оставить заявку на сотрудничество</h2>
                <p class="text-slate-600 text-sm leading-relaxed mb-6">
                    Запросите актуальный оптовый прайс-лист, образцы продукции или расчёт себестоимости запуска продукции под вашей торговой маркой (СТМ).
                </p>
                <div class="space-y-3 text-sm text-slate-700 border-t border-slate-100 pt-6">
                    <div><span class="font-semibold">Оптовые продажи:</span> от 1 паллеты, отсрочка для сетей</div>
                    <div><span class="font-semibold">Контрактный розлив:</span> разработка формулы, тара, этикетка</div>
                </div>
            </div>

            <div class="lg:col-span-7">
                @if(session('success'))
                    <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                        {{ session('success') }}
                    </div>
                @endif

                <form id="lead-form" action="{{ route('leads.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <!-- Выбор типа заявки -->
                    <div class="grid sm:grid-cols-2 gap-3 bg-slate-100 p-1.5 rounded-xl">
                        <label class="cursor-pointer block">
                            <input type="radio" name="type" value="b2b" checked class="hidden peer">
                            <div class="py-3 px-4 rounded-lg text-sm font-semibold text-center text-slate-600 peer-checked:bg-white peer-checked:text-sky-600 peer-checked:shadow-sm transition select-none">
                                Оптовые поставки (B2B)
                            </div>
                        </label>
                        <label class="cursor-pointer block">
                            <input type="radio" name="type" value="stm" class="hidden peer">
                            <div class="py-3 px-4 rounded-lg text-sm font-semibold text-center text-slate-600 peer-checked:bg-white peer-checked:text-sky-600 peer-checked:shadow-sm transition select-none">
                                Контрактное производство (СТМ)
                            </div>
                        </label>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Ваше имя *</label>
                            <input type="text" name="name" required placeholder="Иван Иванов"
                                   class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-sky-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Название компании</label>
                            <input type="text" name="company" placeholder="ООО «Компания»"
                                   class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-sky-500">
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Телефон *</label>
                            <input type="text" name="phone" required placeholder="+375 (29) 000-00-00"
                                   class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-sky-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Email</label>
                            <input type="email" name="email" placeholder="mail@company.by"
                                   class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-sky-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Комментарий или интересующая продукция</label>
                        <textarea name="message" rows="3" placeholder="Укажите интересующие позиции, ориентировочный объём партии или пожелания по СТМ..."
                                  class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-sky-500"></textarea>
                    </div>

                    <button type="submit" class="w-full sm:w-auto bg-sky-600 hover:bg-sky-700 text-white px-8 py-3.5 rounded-lg font-semibold text-sm transition cursor-pointer">
                        Отправить заявку
                    </button>
                </form>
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
