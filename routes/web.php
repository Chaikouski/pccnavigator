<?php

use App\Mail\NewLeadNotification;
use App\Models\Setting;
use Illuminate\Support\Facades\Mail;
use App\Models\Lead;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Обработка формы заявки с сайта
Route::post('/leads', function (Request $request) {
    // 1. Ловушка (honeypot): боты заполняют скрытое поле, люди — нет
    if ($request->filled('website')) {
        return $request->wantsJson()
            ? response()->json(['message' => 'Спасибо! Ваша заявка принята.'])
            : redirect('/#request')->with('success', 'Спасибо! Ваша заявка принята.');
    }

    // 2. Проверка зашифрованного токена времени и ответа
    try {
        $payload = json_decode(
            \Illuminate\Support\Facades\Crypt::decryptString((string) $request->input('form_token')),
            true
        );
    } catch (\Throwable $e) {
        $payload = null;
    }

    if (!is_array($payload) || empty($payload['ts']) || !isset($payload['sum'])) {
        return $request->wantsJson()
            ? response()->json(['message' => 'Обновите страницу и повторите отправку формы.'], 422)
            : back()->withInput()->withErrors(['antibot_answer' => 'Обновите страницу и повторите отправку.']);
    }

    // Отправка быстрее 3 секунд или с устаревшей страницы (> 12 ч) — отклоняем
    $elapsed = time() - (int) $payload['ts'];
    if ($elapsed < 3 || $elapsed > 43200) {
        $msg = 'Подождите пару секунд или обновите страницу перед отправкой заявки.';
        return $request->wantsJson()
            ? response()->json(['message' => $msg], 422)
            : back()->withInput()->withErrors(['antibot_answer' => $msg]);
    }

    if ((int) $request->input('antibot_answer') !== (int) $payload['sum']) {
        $msg = 'Неверный ответ на проверочный пример.';
        return $request->wantsJson()
            ? response()->json(['message' => $msg], 422)
            : back()->withInput()->withErrors(['antibot_answer' => $msg]);
    }

    // 3. Валидация полей и фильтрация спам-ссылок
    $validated = $request->validate([
        'type' => 'required|in:b2b,stm',
        'name' => ['required', 'string', 'max:255', 'not_regex:/(https?:\/\/|www\.)/i'],
        'company' => ['nullable', 'string', 'max:255', 'not_regex:/(https?:\/\/|www\.)/i'],
        'phone' => ['required', 'string', 'max:50', function ($attribute, $value, $fail) {
            if (strlen(preg_replace('/\D+/', '', (string) $value)) < 7) {
                $fail('Укажите корректный номер телефона.');
            }
        }],
        'email' => 'nullable|email|max:255',
        'message' => 'nullable|string|max:2000',
    ]);

    $lead = Lead::create($validated);

    $setting = Setting::first();
    if ($setting && $setting->notify_on_lead && !empty($setting->notification_emails)) {
        $emails = array_filter(array_map('trim', explode(',', $setting->notification_emails)));
        if (!empty($emails)) {
            Mail::to($emails)->send(new NewLeadNotification($lead));
        }
    }

    if ($request->wantsJson()) {
        return response()->json([
            'message' => 'Спасибо! Ваша заявка принята, менеджер свяжется с вами в ближайшее время.'
        ]);
    }

    return redirect('/#request')->with('success', 'Спасибо! Ваша заявка принята.');
})->middleware('throttle:5,1')->name('leads.store');

// Главная страница: передаём активные корневые группы из БД
Route::get('/', function () {
    $categories = Category::where('is_active', true)
        ->whereNull('parent_id')
        ->orderBy('sort_order')
        ->get();

    return view('welcome', compact('categories'));
})->name('home');

// Страница каталога с двухуровневой иерархией (Группа -> Подгруппы), брендом и поиском
Route::get('/catalog', function (Request $request) {
    $groups = Category::where('is_active', true)
        ->whereNull('parent_id')
        ->with(['children' => fn ($q) => $q->withCount(['products' => fn ($pq) => $pq->where('is_active', true)])])
        ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
        ->orderBy('sort_order')
        ->get();

    $allCategories = Category::where('is_active', true)
        ->with('parent')
        ->orderBy('sort_order')
        ->get();

    $selectedCategory = $request->filled('category')
        ? $allCategories->firstWhere('slug', $request->category)
        : null;

    $activeGroup = null;
    $activeSubgroup = null;

    if ($selectedCategory) {
        if ($selectedCategory->parent_id) {
            $activeSubgroup = $selectedCategory;
            $activeGroup = $groups->firstWhere('id', $selectedCategory->parent_id);
        } else {
            $activeGroup = $groups->firstWhere('id', $selectedCategory->id);
        }
    }

    $query = Product::with(['category.parent'])->where('is_active', true);

    if ($activeSubgroup) {
        $query->where('category_id', $activeSubgroup->id);
    } elseif ($activeGroup) {
        $categoryIds = collect([$activeGroup->id])
            ->merge($activeGroup->children->pluck('id'))
            ->all();
        $query->whereIn('category_id', $categoryIds);
    }

    if ($request->filled('brand')) {
        $query->where('brand', $request->brand);
    }

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('sku', 'like', "%{$search}%")
                ->orWhere('brand', 'like', "%{$search}%")
                ->orWhere('short_description', 'like', "%{$search}%");
        });
    }

    $brands = Product::where('is_active', true)
        ->whereNotNull('brand')
        ->where('brand', '!=', '')
        ->distinct()
        ->orderBy('brand')
        ->pluck('brand');

    $totalProductsCount = Product::where('is_active', true)->count();
    $products = $query->latest()->paginate(12)->withQueryString();

    return view('catalog.index', compact(
        'groups',
        'allCategories',
        'activeGroup',
        'activeSubgroup',
        'products',
        'brands',
        'totalProductsCount'
    ));
})->name('catalog');

// Страница отдельного товара
Route::get('/catalog/{slug}', function (string $slug) {
    $product = Product::with(['category.parent'])
        ->where('slug', $slug)
        ->where('is_active', true)
        ->firstOrFail();

    $relatedProducts = Product::with('category')
        ->where('is_active', true)
        ->where('category_id', $product->category_id)
        ->where('id', '!=', $product->id)
        ->limit(3)
        ->get();

    return view('catalog.show', compact('product', 'relatedProducts'));
})->name('product.show');

// Карта сайта (XML Sitemap) для поисковых систем
Route::get('/sitemap.xml', function () {
    $urls = [
        [
            'loc' => route('home'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'weekly',
            'priority' => '1.0',
        ],
        [
            'loc' => route('catalog'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'weekly',
            'priority' => '0.9',
        ],
    ];

    $categories = Category::where('is_active', true)
        ->orderBy('sort_order')
        ->get();

    foreach ($categories as $category) {
        $urls[] = [
            'loc' => route('catalog', ['category' => $category->slug]),
            'lastmod' => ($category->updated_at ?? now())->toAtomString(),
            'changefreq' => 'weekly',
            'priority' => '0.8',
        ];
    }

    $products = Product::where('is_active', true)
        ->latest('updated_at')
        ->get();

    foreach ($products as $product) {
        $urls[] = [
            'loc' => route('product.show', $product->slug),
            'lastmod' => ($product->updated_at ?? now())->toAtomString(),
            'changefreq' => 'monthly',
            'priority' => '0.8',
        ];
    }

    $items = collect($urls)->map(fn ($u) =>
        "  <url>\n" .
        "    <loc>" . e($u['loc']) . "</loc>\n" .
        "    <lastmod>{$u['lastmod']}</lastmod>\n" .
        "    <changefreq>{$u['changefreq']}</changefreq>\n" .
        "    <priority>{$u['priority']}</priority>\n" .
        "  </url>"
    )->implode("\n");

    $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n" .
           "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n" .
           "{$items}\n</urlset>";

    return response($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8']);
})->name('sitemap');
Route::view('/contacts', 'contacts')->name('contacts');