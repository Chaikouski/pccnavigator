<?php

namespace App\Filament\Widgets;

use App\Models\Lead;
use App\Models\PageVisit;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SiteStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $visitsToday = PageVisit::whereDate('created_at', today())->count();
        $visits30d = PageVisit::where('created_at', '>=', now()->subDays(30))->count();
        $unique30d = PageVisit::where('created_at', '>=', now()->subDays(30))
            ->distinct('ip_hash')
            ->count('ip_hash');

        $leads30d = Lead::where('created_at', '>=', now()->subDays(30))->count();
        $b2bCount = Lead::where('created_at', '>=', now()->subDays(30))->where('type', 'b2b')->count();
        $stmCount = Lead::where('created_at', '>=', now()->subDays(30))->where('type', 'stm')->count();
        $conversion = $unique30d > 0 ? round(($leads30d / $unique30d) * 100, 1) : 0;

        return [
            Stat::make('Просмотры сегодня', $visitsToday)
                ->description("За 30 дней: {$visits30d}")
                ->color('info'),

            Stat::make('Уникальные посетители (30 дн.)', $unique30d)
                ->color('primary'),

            Stat::make('Заявки (30 дн.)', $leads30d)
                ->description("B2B: {$b2bCount} · СТМ: {$stmCount} · Конверсия {$conversion}%")
                ->color('success'),
        ];
    }
}