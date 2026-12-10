<!DOCTYPE html>
<html lang="ru" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- <title>{{ $product->name }} — PCC Navigator</title> --}}
        <title>@yield('title', 'PCC Navigator — Производство бытовой и промышленной химии, СТМ')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F8FAFC] text-slate-900 font-['Inter',sans-serif] antialiased flex flex-col min-h-screen">

    {{-- Сквозная шапка для внутренних страниц (на главной шапка встроена в тёмный Hero-блок) --}}
    @if(!View::hasSection('custom_header'))
        <header class="bg-[#0F141C] text-white border-b border-white/10">
            <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-3 font-bold text-xl tracking-tight">
                    <span class="w-9 h-9 rounded-lg bg-sky-500 flex items-center justify-center text-white font-extrabold">P</span>
                    <span>PCC NAVIGATOR</span>
                </a>

                <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-300">
                    <a href="{{ route('home') }}#about" class="hover:text-white transition">О компании</a>
                    <a href="{{ route('catalog') }}" class="{{ request()->routeIs('catalog*') || request()->routeIs('product*') ? 'text-white font-semibold' : 'hover:text-white' }} transition">Продукция</a>
                    <a href="{{ route('home') }}#stm" class="hover:text-white transition">Контрактное производство</a>
                    <a href="{{ route('home') }}#industries" class="hover:text-white transition">Отрасли</a>
                    <a href="{{ route('home') }}#contacts" class="hover:text-white transition">Контакты</a>
                </nav>

                <a href="{{ route('home') }}#request" class="bg-white text-slate-900 hover:bg-slate-200 px-5 py-2.5 rounded-lg text-sm font-semibold transition">
                    Связаться с нами
                </a>
            </div>
        </header>
    @endif

    {{-- Основной контент конкретной страницы --}}
    <div class="flex-1">
        @yield('content')
    </div>

    {{-- Единый тёмный подвал (Footer) для всего сайта --}}
    <footer id="contacts" class="bg-[#090D13] text-slate-400 border-t border-white/10 py-16 mt-auto">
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
                    <li><a href="{{ route('home') }}#about" class="hover:text-white transition">О компании</a></li>
                    <li><a href="{{ route('catalog') }}" class="hover:text-white transition">Продукция</a></li>
                    <li><a href="{{ route('home') }}#stm" class="hover:text-white transition">Контрактное производство</a></li>
                </ul>
            </div>
            <div>
                <div class="text-white font-semibold text-sm uppercase tracking-wider mb-4">Коммерческий отдел</div>
                <p class="text-sm mb-2">Республика Беларусь, Гродненская обл.</p>
                <p class="text-sm text-white font-medium">info@pccnavigator.by</p>
            </div>
        </div>
    </footer>

    {{-- Единое всплывающее уведомление (Toast) --}}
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
    </script>

    @stack('scripts')
</body>
</html>
