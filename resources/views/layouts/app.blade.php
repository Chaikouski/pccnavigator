<!DOCTYPE html>
<html lang="ru" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('favicon.png') }}?v=2">
    <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v=2">

    <title>@yield('title', 'PCC Navigator — Производство химии и СТМ в Беларуси')</title>
    <meta name="description" content="@yield('meta_description', 'Производство бытовой, профессиональной, автомобильной и промышленной химии под ключ. Контрактный розлив СТМ, R&D и паспорта MSDS.')">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    {{-- OpenGraph --}}
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:locale" content="ru_BY">
    <meta property="og:site_name" content="PCC Consumer Products Navigator">
    <meta property="og:title" content="@yield('title', 'PCC Navigator — Производство химии и СТМ в Беларуси')">
    <meta property="og:description" content="@yield('meta_description', 'Производство бытовой, профессиональной, автомобильной и промышленной химии под ключ. Контрактный розлив СТМ, R&D и паспорта MSDS.')">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:image" content="@yield('og_image', asset('images/hero-chemistry.jpg'))">

    {{-- Twitter / X --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'PCC Navigator — Производство химии и СТМ в Беларуси')">
    <meta name="twitter:description" content="@yield('meta_description', 'Производство бытовой, профессиональной, автомобильной и промышленной химии под ключ. Контрактный розлив СТМ, R&D и паспорта MSDS.')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/hero-chemistry.jpg'))">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Golos+Text:wght@400;500;600;700&family=Manrope:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>

<body
    class="bg-[#EEF5FC] text-slate-900 font-sans flex flex-col min-h-screen selection:bg-[#1E88E5]/15 selection:text-[#1565C0]">

    @php
        $isHome = request()->routeIs('home', 'contacts');
    @endphp

    {{-- Уменьшающаяся шапка в стиле Winter CMS (цвет #0E2F3F при прокрутке) --}}
    <header id="site-header" data-home="{{ $isHome ? 'true' : 'false' }}"
        class="{{ $isHome ? 'fixed top-0 inset-x-0 h-24 bg-transparent' : 'sticky top-0 h-20 bg-[#0E2F3F] border-b border-white/10' }} z-40 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6 h-full flex items-center justify-between gap-8">
            <a href="{{ route('home') }}" class="flex items-center shrink-0 py-2">
                <img id="header-logo" src="{{ asset('images/pcc-logo-full.png') }}"
                    alt="PCC Consumer Products Navigator"
                    style="height: {{ $isHome ? '62px' : '50px' }}; width: auto; transition: height 0.25s ease;"
                    class="block object-contain">
            </a>
            <nav class="hidden md:flex items-center gap-7 text-sm font-medium text-white/85">
                <a href="{{ route('home') }}#about"
                    class="hover:text-[#38BDF8] transition-colors whitespace-nowrap shrink-0">О компании</a>
                <a href="{{ route('catalog') }}"
                    class="{{ request()->routeIs('catalog*') || request()->routeIs('product*') ? 'text-[#38BDF8] font-semibold' : 'hover:text-[#38BDF8]' }} transition-colors whitespace-nowrap shrink-0">Продукция</a>
                <a href="{{ route('home') }}#stm"
                    class="hover:text-[#38BDF8] transition-colors whitespace-nowrap shrink-0">Контрактное
                    производство</a>
                <a href="{{ route('home') }}#industries"
                    class="hover:text-[#38BDF8] transition-colors whitespace-nowrap shrink-0">Отрасли</a>
                <a href="{{ route('contacts') }}"
                    class="hover:text-[#38BDF8] transition-colors whitespace-nowrap shrink-0">Контакты</a>
            </nav>

            <a href="{{ route('home') }}#request"
                class="border border-[#38BDF8]/70 text-[#38BDF8] hover:bg-[#38BDF8] hover:text-[#0E2F3F] px-5 py-2 rounded-lg text-sm font-semibold transition-colors whitespace-nowrap shrink-0">
                Связаться с нами
            </a>
        </div>
    </header>

    {{-- Основной контент --}}
    <div class="flex-1">
        @yield('content')
    </div>

    {{-- Подвал в цветах Winter CMS (#0E2F3F и #09202C) --}}
    <footer id="contacts" class="bg-[#0E2F3F] text-[#B8CEDB] border-t border-white/10 mt-auto">
        <div class="max-w-7xl mx-auto px-6 py-16 grid md:grid-cols-3 gap-12">
            <div>
                <a href="{{ route('home') }}" class="inline-block" style="margin-bottom: 16px;">
                    <img src="{{ asset('images/pcc-logo-full.png') }}" alt="PCC Consumer Products Navigator"
                        style="height: 56px; width: auto;" class="block object-contain">
                </a>
                <p class="text-sm leading-relaxed">
                    Производство бытовой, профессиональной химии и контрактный розлив под СТМ с лабораторным контролем
                    качества.
                </p>
            </div>
            <div>
                <div class="text-white font-semibold text-sm mb-4">Навигация</div>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('home') }}#about" class="hover:text-[#38BDF8] transition-colors">О
                            компании</a></li>
                    <li><a href="{{ route('catalog') }}" class="hover:text-[#38BDF8] transition-colors">Каталог
                            продукции</a></li>
                    <li><a href="{{ route('home') }}#stm" class="hover:text-[#38BDF8] transition-colors">Контрактное
                            производство</a></li>
                    <li><a href="{{ route('home') }}#request" class="hover:text-[#38BDF8] transition-colors">Оставить
                            заявку</a></li>
                    <li><a href="{{ route('home') }}#request" class="hover:text-[#38BDF8] transition-colors">Контакты
                        </a></li>
                    <li><a href="{{ route('home') }}#request" class="hover:text-[#38BDF8] transition-colors">Новости
                        </a></li>
                    <li><a href="{{ route('home') }}#request" class="hover:text-[#38BDF8] transition-colors">Карьера и вакансии
                        </a></li>
                </ul>
            </div>
            <div>
                <div class="text-white font-semibold text-sm mb-4">Коммерческий отдел</div>
                <p class="text-sm mb-2 text-[#9BB7C7]">Республика Беларусь, 230003, Гродно, Скидельское шоссе, 20A/2</p>
                <a href="mailto:info@navigatorhim.by"
                    class="text-sm text-[#38BDF8] hover:text-white font-medium transition-colors">
                    info@navigatorhim.by
                </a>
            </div>
        </div>
        <div class="bg-[#09202C] border-t border-white/10 py-5">
            <div
                class="max-w-7xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-[#7E9EB0]">
                <span>© {{ date('Y') }} PCC Consumer Prodacts Navigator. Все права защищены.</span>
                <span>Производитель профессиональной, бытовой химии и средств для клининга</span>
            </div>
        </div>
    </footer>

    {{-- Всплывающее уведомление (Toast) --}}
    <div id="toast-notification"
        class="fixed bottom-6 right-6 z-50 max-w-sm w-full bg-[#0E2F3F] text-white border border-white/15 rounded-2xl p-4 shadow-2xl flex items-start gap-3.5 transition-all duration-300 translate-y-10 opacity-0 pointer-events-none">
        <div id="toast-icon"
            class="w-8 h-8 rounded-lg bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0 font-bold">
            ✓
        </div>
        <div class="flex-1 text-sm">
            <div id="toast-title" class="font-semibold text-white mb-0.5">Заявка отправлена</div>
            <p id="toast-message" class="text-[#B8CEDB] text-xs leading-relaxed"></p>
        </div>
        <button type="button" onclick="hideToast()"
            class="text-slate-400 hover:text-white text-lg leading-none cursor-pointer">
            ×
        </button>
    </div>

    <script>
        (function () {
            const header = document.getElementById('site-header');
            const headerLogo = document.getElementById('header-logo');
            if (!header) return;
            const isHome = header.dataset.home === 'true';

            function updateHeader() {
                const scrolled = window.scrollY > 40;
                if (scrolled) {
                    header.classList.remove('h-24', 'h-20', 'bg-transparent');
                    header.classList.add('h-16', 'bg-[#0E2F3F]/95', 'backdrop-blur-md', 'shadow-lg', 'border-b', 'border-white/10');
                    if (headerLogo) headerLogo.style.height = '40px';
                } else {
                    header.classList.remove('h-16', 'bg-[#0E2F3F]/95', 'backdrop-blur-md', 'shadow-lg');
                    if (isHome) {
                        header.classList.remove('bg-[#0E2F3F]', 'border-b', 'border-white/10');
                        header.classList.add('h-24', 'bg-transparent');
                        if (headerLogo) headerLogo.style.height = '62px';
                    } else {
                        header.classList.add('h-20', 'bg-[#0E2F3F]', 'border-b', 'border-white/10');
                        if (headerLogo) headerLogo.style.height = '50px';
                    }
                }
            }

            window.addEventListener('scroll', updateHeader, { passive: true });
            updateHeader();
        })();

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
    </script>

    @stack('scripts')
</body>

</html>