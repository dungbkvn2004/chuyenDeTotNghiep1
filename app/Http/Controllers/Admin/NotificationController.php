<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Log;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        $lowThreshold = 10;

        $orders = [
            'pending' => (int) Order::query()->where('status', 'pending')->count(),
            'confirmed' => (int) Order::query()->where('status', 'confirmed')->count(),
            'shipping' => (int) Order::query()->where('status', 'shipping')->count(),
            'completed' => (int) Order::query()->where('status', 'completed')->count(),
            'cancelled' => (int) Order::query()->where('status', 'cancelled')->count(),
        ];

        $inventory = [
            'out_of_stock' => (int) Product::query()->where('quantity', '<=', 0)->count(),
            'low_stock' => (int) Product::query()->whereBetween('quantity', [1, $lowThreshold - 1])->count(),
            'hidden_products' => (int) Product::query()->where('status', false)->count(),
            'hidden_categories' => (int) Category::query()->where('status', false)->count(),
        ];

        $users = [
            'new_last_7_days' => (int) User::query()->where('created_at', '>=', now()->subDays(7)->startOfDay())->count(),
        ];

        $revenue = [
            'today' => (int) Order::query()
                ->where('status', 'completed')
                ->whereDate('created_at', now()->toDateString())
                ->sum('total_price'),
            'last_7_days' => (int) Order::query()
                ->where('status', 'completed')
                ->where('created_at', '>=', now()->subDays(7)->startOfDay())
                ->sum('total_price'),
        ];

        $queue = [
            'jobs' => (int) (DB::table('jobs')->count() ?? 0),
        ];

        $recentLogs = Log::query()
            ->with('user')
            ->orderByDesc('id')
            ->limit(18)
            ->get();

        $alerts = [
            [
                'key' => 'pending_orders',
                'level' => $orders['pending'] > 0 ? 'warning' : 'ok',
                'label' => 'Đơn hàng chờ xác nhận',
                'value' => $orders['pending'],
                'hint' => $orders['pending'] > 0 ? 'Cần xử lý để tránh trễ đơn.' : 'Không có đơn chờ.',
                'link' => route('admin.orders.index', ['status' => 'pending']),
            ],
            [
                'key' => 'out_of_stock',
                'level' => $inventory['out_of_stock'] > 0 ? 'danger' : 'ok',
                'label' => 'Sản phẩm hết hàng',
                'value' => $inventory['out_of_stock'],
                'hint' => $inventory['out_of_stock'] > 0 ? 'Cân nhắc nhập thêm hoặc ẩn sản phẩm.' : 'Tồn kho ổn.',
                'link' => route('admin.products.index', ['stock' => 'out']),
            ],
            [
                'key' => 'low_stock',
                'level' => $inventory['low_stock'] > 0 ? 'warning' : 'ok',
                'label' => 'Sản phẩm tồn kho thấp',
                'value' => $inventory['low_stock'],
                'hint' => $inventory['low_stock'] > 0 ? 'Một số sản phẩm sắp hết.' : 'Không có sản phẩm sắp hết.',
                'link' => route('admin.products.index', ['stock' => 'low']),
            ],
            [
                'key' => 'queue_jobs',
                'level' => $queue['jobs'] > 0 ? 'warning' : 'ok',
                'label' => 'Hàng đợi (jobs)',
                'value' => $queue['jobs'],
                'hint' => $queue['jobs'] > 0 ? 'Đang có job chờ xử lý.' : 'Không có job đang chờ.',
                'link' => route('admin.dashboard'),
            ],
        ];

        return view('admin.notifications.index', compact(
            'orders',
            'inventory',
            'users',
            'revenue',
            'queue',
            'recentLogs',
            'alerts',
            'lowThreshold',
        ));
    }
}

