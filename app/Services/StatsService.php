<?php

namespace App\Services;

use App\Models\Category;
use App\Models\GroupGift;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Store;
use App\Models\User;
use App\Support\Money;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

// Dashboard figures, all read from the database. Grouping happens in PHP to stay database-neutral.
class StatsService
{
    public const RANGES = ['7d' => 'Last 7 days', '30d' => 'Last 30 days', '90d' => 'Last 90 days', '12m' => 'Last 12 months'];

    private const SOLD = ['paid', 'preparing', 'ready', 'out_for_delivery', 'delivered'];

    /**
     * @return array{key: string, label: string, from: Carbon, monthly: bool}
     */
    public function range(?string $key): array
    {
        $key = array_key_exists((string) $key, self::RANGES) ? $key : '30d';

        $from = match ($key) {
            '7d' => now()->subDays(6),
            '90d' => now()->subDays(89),
            '12m' => now()->subMonths(11)->startOfMonth(),
            default => now()->subDays(29),
        };

        return ['key' => $key, 'label' => self::RANGES[$key], 'from' => $from->startOfDay(), 'monthly' => $key === '12m'];
    }

    public function forStore(Store $store, array $range): array
    {
        $orders = Order::whereHas('product', fn ($q) => $q->where('store_id', $store->id))
            ->whereIn('status', self::SOLD)->with('product:id,name')->get(['id', 'product_id', 'product_price', 'status', 'paid_at', 'group_gift_id']);

        $inRange = $orders->filter(fn ($o) => $o->paid_at?->gte($range['from']));
        $previous = $this->previousPeriod($orders, $range);

        return [
            'kpis' => [
                $this->kpi('Gift sales', Money::fromFils($inRange->sum(fn ($o) => Money::toFils($o->product_price))), 'JOD',
                    Money::fromFils($previous->sum(fn ($o) => Money::toFils($o->product_price)))),
                $this->kpi('Gifts sold', $inRange->count(), null, $previous->count()),
                $this->kpi('To prepare', $orders->where('status', 'paid')->count(), null),
                $this->kpi('Live gifts', $store->products()->where('status', 'active')->count(), null),
            ],
            'series' => $this->series($inRange, $range, fn ($group) => round($group->sum(fn ($o) => (float) $o->product_price), 3)),
            'countSeries' => $this->series($inRange, $range, fn ($group) => $group->count()),
            'topProducts' => $inRange->groupBy('product_id')
                ->map(fn ($g) => ['name' => $g->first()->product->name, 'count' => $g->count()])
                ->sortByDesc('count')->take(5)->values(),
            'statuses' => collect(['paid', 'preparing', 'ready', 'out_for_delivery', 'delivered'])
                ->mapWithKeys(fn ($s) => [$s => $orders->where('status', $s)->count()]),
            'groupShare' => $inRange->count() ? round($inRange->whereNotNull('group_gift_id')->count() / $inRange->count() * 100) : 0,
        ];
    }

    public function forAdmin(array $range): array
    {
        $orders = Order::whereIn('status', self::SOLD)->with('product:id,name,category_id')
            ->get(['id', 'product_id', 'product_price', 'delivery_fee', 'status', 'paid_at', 'group_gift_id']);

        $inRange = $orders->filter(fn ($o) => $o->paid_at?->gte($range['from']));
        $previous = $this->previousPeriod($orders, $range);
        $categories = Category::pluck('name', 'id');

        $subscriptions = Payment::where('type', 'subscription')->where('status', 'paid')->where('paid_at', '>=', $range['from'])->sum('amount');

        return [
            'kpis' => [
                $this->kpi('Registered users', User::where('role', 'user')->count(), null),
                $this->kpi('Approved stores', Store::where('status', 'approved')->count(), null),
                $this->kpi('Pending applications', Store::where('status', 'pending')->count(), null),
                $this->kpi('Gifts delivered', $orders->where('status', 'delivered')->count(), null),
                $this->kpi('Active group gifts', GroupGift::where('status', 'funding')->count(), null),
                $this->kpi('Gift volume', Money::fromFils($inRange->sum(fn ($o) => Money::toFils($o->product_price) + Money::toFils($o->delivery_fee))), 'JOD',
                    Money::fromFils($previous->sum(fn ($o) => Money::toFils($o->product_price) + Money::toFils($o->delivery_fee)))),
                $this->kpi('Subscription revenue', Money::fromFils(Money::toFils($subscriptions)), 'JOD'),
            ],
            'series' => [
                'individual' => $this->series($inRange->whereNull('group_gift_id'), $range, fn ($g) => $g->count()),
                'group' => $this->series($inRange->whereNotNull('group_gift_id'), $range, fn ($g) => $g->count()),
            ],
            'categories' => $inRange->groupBy(fn ($o) => $categories[$o->product->category_id] ?? 'Other')
                ->map(fn ($g, $name) => ['name' => $name, 'count' => $g->count()])->sortByDesc('count')->values(),
            'topProducts' => $inRange->groupBy('product_id')
                ->map(fn ($g) => ['name' => $g->first()->product->name, 'count' => $g->count()])
                ->sortByDesc('count')->take(5)->values(),
            'seasonal' => $this->seasonal($orders),
        ];
    }

    private function kpi(string $label, string|int $value, ?string $unit, string|int|null $previous = null): array
    {
        $change = null;
        if ($previous !== null && (float) $previous > 0) {
            $change = round(((float) $value - (float) $previous) / (float) $previous * 100);
        }

        return ['label' => $label, 'value' => $value, 'unit' => $unit, 'change' => $change];
    }

    private function previousPeriod(Collection $orders, array $range): Collection
    {
        $length = $range['from']->diffInSeconds(now());
        $start = $range['from']->copy()->subSeconds($length);

        return $orders->filter(fn ($o) => $o->paid_at?->gte($start) && $o->paid_at->lt($range['from']));
    }

    /**
     * @return array{labels: array<int, string>, values: array<int, int|float>}
     */
    private function series(Collection $orders, array $range, callable $reduce): array
    {
        $format = $range['monthly'] ? 'Y-m' : 'Y-m-d';
        $grouped = $orders->groupBy(fn ($o) => $o->paid_at->format($format));

        $labels = [];
        $values = [];
        for ($cursor = $range['from']->copy(); $cursor->lte(now()); $range['monthly'] ? $cursor->addMonth() : $cursor->addDay()) {
            $labels[] = $cursor->format($range['monthly'] ? 'M Y' : 'j M');
            $values[] = $reduce($grouped->get($cursor->format($format), collect()));
        }

        return ['labels' => $labels, 'values' => $values];
    }

    // Gifts by calendar month over the last two years, to show seasonal peaks.
    private function seasonal(Collection $orders): array
    {
        $recent = $orders->filter(fn ($o) => $o->paid_at?->gte(now()->subYears(2)));
        $byMonth = $recent->groupBy(fn ($o) => (int) $o->paid_at->format('n'));

        return [
            'labels' => collect(range(1, 12))->map(fn ($m) => Carbon::create(2000, $m)->format('M'))->all(),
            'values' => collect(range(1, 12))->map(fn ($m) => $byMonth->get($m, collect())->count())->all(),
        ];
    }
}
