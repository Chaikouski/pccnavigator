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
    $validated = $request->validate([
        'type' => 'required|in:b2b,stm',
        'name' => 'required|string|max:255',
        'company' => 'nullable|string|max:255',
        'phone' => 'required|string|max:50',
        'email' => 'nullable|email|max:255',
        'message' => 'nullable|string|max:2000',
    ]);

    $lead = Lead::create($validated);

    // Проверяем настройки уведомлений из админки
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
})->name('leads.store');

// Главная страница: передаём активные категории из БД
Route::get('/', function () {
    $categories = Category::where('is_active', true)
        ->orderBy('sort_order')
        ->get();

    return view('welcome', compact('categories'));
})->name('home');

// Страница каталога с фильтрацией по категории и поиском
Route::get('/catalog', function (Request $request) {
    $categories = Category::where('is_active', true)
        ->orderBy('sort_order')
        ->get();

    $query = Product::with('category')->where('is_active', true);

    if ($request->filled('category')) {
        $query->whereHas('category', fn ($q) => $q->where('slug', $request->category));
    }

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('sku', 'like', "%{$search}%")
              ->orWhere('brand', 'like', "%{$search}%");
        });
    }

    $products = $query->latest()->paginate(12)->withQueryString();

    return view('catalog.index', compact('categories', 'products'));
})->name('catalog');

// Страница отдельного товара
Route::get('/catalog/{slug}', function (string $slug) {
    $product = Product::with('category')
        ->where('slug', $slug)
        ->where('is_active', true)
        ->firstOrFail();

    return view('catalog.show', compact('product'));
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