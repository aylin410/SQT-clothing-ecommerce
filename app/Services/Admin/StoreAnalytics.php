<?php

namespace App\Services\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class StoreAnalytics
{
    public const LOW_STOCK_THRESHOLD = 5;

    /**
     * @return array<string, mixed>
     */
    public function dashboard(): array
    {
        $from = now()->subDays(13)->startOfDay();
        $to = now()->endOfDay();

        return [
            ...$this->summary(null, null),
            'pendingOrders' => Order::query()->where('status', OrderStatus::Pending)->count(),
            'lowStockCount' => $this->lowStockQuery()->count(),
            'lowStockVariants' => $this->lowStockQuery()->with(['product', 'size', 'color'])->orderBy('stock_quantity')->limit(8)->get(),
            'recentOrders' => Order::query()->with('items')->latest()->limit(8)->get(),
            'salesTrend' => $this->salesByDay($from, $to),
            'statusDistribution' => $this->statusDistribution(null, null),
            'bestSellers' => $this->bestSellers(null, null, 5),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function reports(?CarbonInterface $from, ?CarbonInterface $to): array
    {
        return [
            ...$this->summary($from, $to),
            'salesTrend' => $this->salesByDay($from ?? now()->subDays(29)->startOfDay(), $to ?? now()->endOfDay()),
            'statusDistribution' => $this->statusDistribution($from, $to),
            'bestSellers' => $this->bestSellers($from, $to, 8),
            'lowStockVariants' => $this->lowStockQuery()->with(['product', 'size', 'color'])->orderBy('stock_quantity')->limit(12)->get(),
        ];
    }

    /**
     * @return array{revenue: float, orderCount: int, averageOrderValue: float, customerCount: int, activeProducts: int}
     */
    public function summary(?CarbonInterface $from, ?CarbonInterface $to): array
    {
        $query = $this->successfulOrders($from, $to);
        $orderCount = (clone $query)->count();
        $revenue = (float) (clone $query)->sum('total');

        return [
            'revenue' => round($revenue, 2),
            'orderCount' => $orderCount,
            'averageOrderValue' => $orderCount > 0 ? round($revenue / $orderCount, 2) : 0.0,
            'customerCount' => User::query()->where('role', UserRole::Customer)->count(),
            'activeProducts' => Product::query()->where('is_active', true)->count(),
            'totalOrders' => Order::query()->count(),
        ];
    }

    /**
     * @return Collection<int, object{date: string, revenue: float, orders: int}>
     */
    public function salesByDay(CarbonInterface $from, CarbonInterface $to): Collection
    {
        $rows = $this->successfulOrders($from, $to)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as orders, SUM(total) as revenue')
            ->groupBy('day')
            ->orderBy('day')
            ->get()
            ->keyBy('day');

        $points = collect();
        $cursor = Carbon::parse($from)->startOfDay();
        $end = Carbon::parse($to)->startOfDay();

        while ($cursor->lte($end)) {
            $key = $cursor->toDateString();
            $row = $rows->get($key);
            $points->push((object) [
                'date' => $key,
                'orders' => (int) ($row->orders ?? 0),
                'revenue' => round((float) ($row->revenue ?? 0), 2),
            ]);
            $cursor->addDay();
        }

        return $points;
    }

    /**
     * @return Collection<int, object{status: string, total: int}>
     */
    public function statusDistribution(?CarbonInterface $from, ?CarbonInterface $to): Collection
    {
        $counts = $this->scopedOrders($from, $to)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return collect(OrderStatus::cases())->map(fn (OrderStatus $status): object => (object) [
            'status' => $status->value,
            'label' => $status->name,
            'total' => (int) ($counts[$status->value] ?? 0),
        ]);
    }

    /**
     * @return Collection<int, object>
     */
    public function bestSellers(?CarbonInterface $from, ?CarbonInterface $to, int $limit): Collection
    {
        $query = OrderItem::query()
            ->select('product_name', DB::raw('SUM(quantity) as units'), DB::raw('SUM(line_total) as revenue'))
            ->whereHas('order', function ($order) use ($from, $to): void {
                $this->applySuccessful($order, $from, $to);
            })
            ->groupBy('product_name')
            ->orderByDesc('units')
            ->limit($limit);

        return $query->get();
    }

    private function successfulOrders(?CarbonInterface $from, ?CarbonInterface $to)
    {
        $query = Order::query();
        $this->applySuccessful($query, $from, $to);

        return $query;
    }

    private function scopedOrders(?CarbonInterface $from, ?CarbonInterface $to)
    {
        $query = Order::query();

        if ($from !== null) {
            $query->where('created_at', '>=', $from);
        }

        if ($to !== null) {
            $query->where('created_at', '<=', $to);
        }

        return $query;
    }

    private function applySuccessful($query, ?CarbonInterface $from, ?CarbonInterface $to): void
    {
        $query
            ->where('status', '!=', OrderStatus::Cancelled)
            ->where('payment_status', PaymentStatus::Paid);

        if ($from !== null) {
            $query->where('created_at', '>=', $from);
        }

        if ($to !== null) {
            $query->where('created_at', '<=', $to);
        }
    }

    private function lowStockQuery()
    {
        return ProductVariant::query()->where('stock_quantity', '<', self::LOW_STOCK_THRESHOLD);
    }
}
