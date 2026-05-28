<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $revenueDays = (int) $request->query('revenue_days', 30);
        if (! in_array($revenueDays, [30, 90], true)) {
            $revenueDays = 30;
        }

        $totalProducts = Product::query()->count();
        $totalOrders = Order::query()->count();
        $totalRevenue = (int) Order::query()->where('status', 'completed')->sum('total_price');

        $curStart = now()->subDays(30)->startOfDay();
        $prevStart = now()->subDays(60)->startOfDay();
        $prevEnd = now()->subDays(30)->startOfDay();

        $productsGrowth = $this->growthPercent(
            Product::query()->where('created_at', '>=', $curStart)->count(),
            Product::query()->whereBetween('created_at', [$prevStart, $prevEnd])->count(),
        );

        $ordersGrowth = $this->growthPercent(
            Order::query()->where('created_at', '>=', $curStart)->count(),
            Order::query()->whereBetween('created_at', [$prevStart, $prevEnd])->count(),
        );

        $revCur = (int) Order::query()->where('status', 'completed')->where('created_at', '>=', $curStart)->sum('total_price');
        $revPrev = (int) Order::query()->where('status', 'completed')->whereBetween('created_at', [$prevStart, $prevEnd])->sum('total_price');
        $revenueGrowth = $this->growthPercent($revCur, $revPrev);

        $newUsersLast30 = User::query()->where('role', 'user')->where('created_at', '>=', $curStart)->count();
        $newUsersPrev30 = User::query()->where('role', 'user')->whereBetween('created_at', [$prevStart, $prevEnd])->count();
        $usersGrowth = $this->growthPercent($newUsersLast30, $newUsersPrev30);

        $statCards = [
            [
                'label' => 'Tổng sản phẩm',
                'value' => number_format($totalProducts),
                'pill' => $productsGrowth,
                'icon' => 'inventory_2',
                'iconWrap' => 'bg-[#a7f3d0]/30',
                'iconText' => 'text-[#006c4e]',
                'pillBg' => 'bg-[#a6f2cf]',
                'pillText' => 'text-[#002115]',
            ],
            [
                'label' => 'Tổng đơn hàng',
                'value' => number_format($totalOrders),
                'pill' => $ordersGrowth,
                'icon' => 'shopping_cart',
                'iconWrap' => 'bg-[#93c5fd]/20',
                'iconText' => 'text-[#2b6193]',
                'pillBg' => 'bg-[#d0e4ff]',
                'pillText' => 'text-[#001d35]',
            ],
            [
                'label' => 'Doanh thu',
                'value' => format_vnd($totalRevenue),
                'pill' => $revenueGrowth,
                'icon' => 'payments',
                'iconWrap' => 'bg-[#e7d177]/20',
                'iconText' => 'text-[#6e5e0d]',
                'pillBg' => 'bg-[#f9e287]',
                'pillText' => 'text-[#221b00]',
            ],
            [
                'label' => 'Người dùng mới (30 ngày)',
                'value' => number_format($newUsersLast30),
                'pill' => $usersGrowth,
                'icon' => 'person_add',
                'iconWrap' => 'bg-[#ffdad6]/80',
                'iconText' => 'text-[#ba1a1a]',
                'pillBg' => 'bg-[#ffdad6]',
                'pillText' => 'text-[#93000a]',
            ],
        ];

        $chart = $this->buildRevenueChart($revenueDays);

        $categoryRows = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', 'completed')
            ->selectRaw('categories.name as name, SUM(order_items.quantity * order_items.price) as rev')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('rev')
            ->limit(4)
            ->get();

        $maxRev = (int) ($categoryRows->max('rev') ?: 1);
        $barColors = [
            ['bg' => 'bg-[#006c4e]', 'text' => 'text-[#006c4e]'],
            ['bg' => 'bg-[#2b6193]', 'text' => 'text-[#2b6193]'],
            ['bg' => 'bg-[#6e5e0d]', 'text' => 'text-[#6e5e0d]'],
            ['bg' => 'bg-[#ba1a1a]/70', 'text' => 'text-[#ba1a1a]'],
        ];

        $categoryBars = $categoryRows->values()->map(function ($row, $idx) use ($maxRev, $barColors) {
            $rev = (int) $row->rev;
            $pct = (int) round(($rev / $maxRev) * 100);
            $c = $barColors[$idx % count($barColors)];

            return [
                'name' => (string) $row->name,
                'pct' => $pct,
                'bg' => $c['bg'],
                'text' => $c['text'],
            ];
        });

        $recentOrders = Order::query()->with('user')->orderByDesc('id')->limit(8)->get();

        return view('admin.dashboard', [
            'statCards' => $statCards,
            'axisLabels' => $chart['axisLabels'],
            'chartLinePath' => $chart['chartLinePath'],
            'chartAreaPath' => $chart['chartAreaPath'],
            'revenueLabels' => $chart['labels'],
            'revenueTotals' => $chart['totals'],
            'revenuePoints' => $chart['points'],
            'revenueMax' => $chart['max'],
            'categoryBars' => $categoryBars,
            'recentOrders' => $recentOrders,
            'revenueDays' => $revenueDays,
        ]);
    }

    public function revenue(Request $request): JsonResponse
    {
        $revenueDays = (int) $request->query('revenue_days', 30);
        if (! in_array($revenueDays, [30, 90], true)) {
            $revenueDays = 30;
        }

        $chart = $this->buildRevenueChart($revenueDays);

        return response()->json([
            'revenue_days' => $revenueDays,
            'axis_labels' => $chart['axisLabels'],
            'chart_line_path' => $chart['chartLinePath'],
            'chart_area_path' => $chart['chartAreaPath'],
            'labels' => $chart['labels'],
            'totals' => $chart['totals'],
            'points' => $chart['points'],
            'max' => $chart['max'],
        ]);
    }

    private function growthPercent(int|float $current, int|float $previous): string
    {
        if ($previous == 0) {
            return $current > 0 ? '+100%' : '0%';
        }

        $pct = (($current - $previous) / $previous) * 100;

        return ($pct >= 0 ? '+' : '').(string) (int) round($pct).'%';
    }

    /**
     * @return array{
     *   axisLabels: list<string>,
     *   chartLinePath: string,
     *   chartAreaPath: string,
     *   labels: list<string>,
     *   totals: list<int>,
     *   points: list<array{x: float, y: float}>,
     *   max: int
     * }
     */
    private function buildRevenueChart(int $revenueDays): array
    {
        $dailyTotals = [];
        $start = now()->subDays($revenueDays - 1)->startOfDay();
        for ($i = 0; $i < $revenueDays; $i++) {
            $day = $start->copy()->addDays($i);
            $sum = (int) Order::query()
                ->where('status', 'completed')
                ->whereDate('created_at', $day->toDateString())
                ->sum('total_price');
            $dailyTotals[] = [
                'label' => $day->format('d/m'),
                'total' => $sum,
            ];
        }

        /** @var list<string> $labels */
        $labels = array_values(array_map(fn ($row) => (string) ($row['label'] ?? ''), $dailyTotals));
        /** @var list<int> $totals */
        $totals = array_values(array_map(fn ($row) => (int) ($row['total'] ?? 0), $dailyTotals));

        $axisLabels = [];
        $len = count($dailyTotals);
        if ($len > 0) {
            $steps = min(5, $len);
            for ($s = 0; $s < $steps; $s++) {
                $idx = $steps <= 1 ? 0 : (int) round($s * ($len - 1) / max($steps - 1, 1));
                $axisLabels[] = $dailyTotals[$idx]['label'];
            }
            $axisLabels = array_values(array_unique($axisLabels));
        }

        $max = max(1, (int) max(array_merge($totals, [0])));
        $n = count($totals);
        $points = [];
        $denominator = max($n - 1, 1);
        foreach ($totals as $i => $v) {
            $x = $n <= 1 ? 50.0 : ($i / $denominator) * 100;
            $y = 36 - ((int) $v / $max) * 30;
            $points[] = ['x' => (float) $x, 'y' => (float) $y];
        }

        $bottomY = 40.0;
        $chartLinePath = $n > 0 ? $this->catmullRomBezierPath($points) : '';
        $chartAreaPath = '';
        if ($chartLinePath !== '') {
            $first = $points[0];
            $last = $points[$n - 1];
            $rest = preg_replace('/^M\s*[\d.]+\s*[\d.]+\s*/', '', $chartLinePath);
            $chartAreaPath = 'M '.round($first['x'], 3).' '.$bottomY
                .' L '.round($first['x'], 3).' '.round($first['y'], 3)
                .' '.$rest
                .' L '.round($last['x'], 3).' '.$bottomY.' Z';
        }

        return [
            'axisLabels' => $axisLabels,
            'chartLinePath' => $chartLinePath,
            'chartAreaPath' => $chartAreaPath,
            'labels' => $labels,
            'totals' => $totals,
            'points' => $points,
            'max' => (int) $max,
        ];
    }

    /**
     * Đường cong mượt (Catmull-Rom → cubic Bézier) cho biểu đồ SVG.
     *
     * @param  array<int, array{x: float, y: float}>  $pts
     */
    private function catmullRomBezierPath(array $pts): string
    {
        $n = count($pts);
        if ($n < 2) {
            return '';
        }
        if ($n === 2) {
            return 'M '.round($pts[0]['x'], 3).' '.round($pts[0]['y'], 3)
                .' L '.round($pts[1]['x'], 3).' '.round($pts[1]['y'], 3);
        }

        $d = 'M '.round($pts[0]['x'], 3).' '.round($pts[0]['y'], 3);
        for ($i = 0; $i < $n - 1; $i++) {
            $p0 = $i > 0 ? $pts[$i - 1] : $pts[$i];
            $p1 = $pts[$i];
            $p2 = $pts[$i + 1];
            $p3 = $i + 2 < $n ? $pts[$i + 2] : $p2;
            $cp1x = $p1['x'] + ($p2['x'] - $p0['x']) / 6;
            $cp1y = $p1['y'] + ($p2['y'] - $p0['y']) / 6;
            $cp2x = $p2['x'] - ($p3['x'] - $p1['x']) / 6;
            $cp2y = $p2['y'] - ($p3['y'] - $p1['y']) / 6;
            $d .= ' C '.round($cp1x, 3).' '.round($cp1y, 3)
                .' '.round($cp2x, 3).' '.round($cp2y, 3)
                .' '.round($p2['x'], 3).' '.round($p2['y'], 3);
        }

        return $d;
    }
}
