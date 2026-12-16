<?php

namespace App\Filament\Widgets;

use App\Models\PageVisit;
use Filament\Widgets\ChartWidget;

class VisitsChartWidget extends ChartWidget
{
    protected ?string $heading = 'Посещаемость сайта';
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 'full';

    public ?string $filter = 'month';

    protected function getFilters(): ?array
    {
        return [
            'week' => 'Неделя (7 дней)',
            'month' => 'Месяц (30 дней)',
            'year' => 'Год (по месяцам)',
        ];
    }

    protected function getData(): array
    {
        return match ($this->filter) {
            'week' => $this->getDailyData(7),
            'year' => $this->getYearlyData(),
            default => $this->getDailyData(30),
        };
    }

    private function getDailyData(int $days): array
    {
        $labels = [];
        $values = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $labels[] = $date->format('d.m');
            $values[] = PageVisit::whereDate('created_at', $date->toDateString())->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Просмотры страниц',
                    'data' => $values,
                    'borderColor' => '#2CA9CB',
                    'backgroundColor' => 'rgba(44, 169, 203, 0.15)',
                    'fill' => true,
                ],
            ],
            'labels' => $labels,
        ];
    }

    private function getYearlyData(): array
    {
        $months = ['Янв', 'Фев', 'Мар', 'Апр', 'Май', 'Июн', 'Июл', 'Авг', 'Сен', 'Окт', 'Ноя', 'Дек'];
        $labels = [];
        $values = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $labels[] = $months[$date->month - 1] . ' ' . $date->format('y');
            $values[] = PageVisit::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Просмотры за месяц',
                    'data' => $values,
                    'borderColor' => '#2CA9CB',
                    'backgroundColor' => 'rgba(44, 169, 203, 0.15)',
                    'fill' => true,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}