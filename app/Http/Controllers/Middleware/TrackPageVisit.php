<?php

namespace App\Http\Middleware;

use App\Models\PageVisit;
use Closure;
use Illuminate\Http\Request;

class TrackPageVisit
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if (
            $request->isMethod('GET') &&
            !$request->is('admin*', 'livewire*', 'api*', 'sitemap.xml', 'robots.txt') &&
            !$request->expectsJson() &&
            $response->getStatusCode() === 200
        ) {
            $ua = strtolower((string) $request->userAgent());
            $isBot = (bool) preg_match('/bot|crawl|spider|slurp|yandex|googlebot|bing/i', $ua);

            if (!$isBot) {
                PageVisit::create([
                    'path' => '/' . ltrim($request->path(), '/'),
                    'ip_hash' => hash('sha256', ($request->ip() ?? '') . '|' . $ua . '|' . date('Y-m-d')),
                    'referrer' => parse_url((string) $request->headers->get('referer'), PHP_URL_HOST),
                    'device' => preg_match('/mobile|android|iphone|ipad/i', $ua) ? 'mobile' : 'desktop',
                    'is_bot' => false,
                    'created_at' => now(),
                ]);
            }
        }

        return $response;
    }
}