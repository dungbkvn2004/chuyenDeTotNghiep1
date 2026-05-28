<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q')->trim();

        $orders = Order::query()
            ->with('user')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($q->isNotEmpty(), function ($query) use ($q) {
                $raw = (string) $q;
                $term = '%'.$raw.'%';
                $query->where(function ($sub) use ($term, $raw) {
                    if (ctype_digit($raw)) {
                        $sub->where('id', (int) $raw);
                    }
                    $sub->orWhere('receiver_name', 'like', $term)
                        ->orWhere('phone', 'like', $term)
                        ->orWhere('address', 'like', $term)
                        ->orWhereHas('user', function ($uq) use ($term) {
                            $uq->where('name', 'like', $term)->orWhere('email', 'like', $term);
                        });
                });
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $totalRevenue = (int) Order::query()->where('status', 'completed')->sum('total_price');

        $activeOrders = Order::query()
            ->whereIn('status', ['pending', 'confirmed', 'shipping'])
            ->count();
        $awaitingShipment = Order::query()->where('status', 'confirmed')->count();

        $avgValue = (int) round((float) Order::query()
            ->whereNotIn('status', ['cancelled'])
            ->avg('total_price'));

        $pendingAction = Order::query()->where('status', 'pending')->count();
        $returnCount = Order::query()->where('status', 'cancelled')->count();

        $now = now();
        $curStart = (clone $now)->subDays(7)->startOfDay();
        $prevStart = (clone $now)->subDays(14)->startOfDay();
        $prevEnd = (clone $now)->subDays(7)->startOfDay();

        $revCur7 = (int) Order::query()
            ->where('status', 'completed')
            ->where('created_at', '>=', $curStart)
            ->sum('total_price');
        $revPrev7 = (int) Order::query()
            ->where('status', 'completed')
            ->whereBetween('created_at', [$prevStart, $prevEnd])
            ->sum('total_price');

        $revenueGrowthPct = $revPrev7 > 0 ? (($revCur7 - $revPrev7) / $revPrev7) * 100 : ($revCur7 > 0 ? 100 : 0);
        $revenueGrowthLabel = ($revenueGrowthPct >= 0 ? '+' : '').(string) round($revenueGrowthPct, 1).'%';

        if ($request->boolean('partial') && $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return view('admin.orders._table', compact('orders'));
        }

        return view('admin.orders.index', compact(
            'orders',
            'totalRevenue',
            'activeOrders',
            'awaitingShipment',
            'avgValue',
            'pendingAction',
            'returnCount',
            'revenueGrowthLabel',
        ));
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items.product']);

        $statuses = ['awaiting_payment', 'pending', 'confirmed', 'shipping', 'completed', 'cancelled'];

        return view('admin.orders.show', compact('order', 'statuses'));
    }

    public function update(Request $request, Order $order): RedirectResponse|Response
    {
        $data = $request->validate([
            'status' => ['required', 'string', Rule::in(['awaiting_payment', 'pending', 'confirmed', 'shipping', 'completed', 'cancelled'])],
        ]);

        $order->update(['status' => $data['status']]);

        if ($request->header('X-Requested-With') === 'XMLHttpRequest') {
            return response()->noContent();
        }

        return back()->with('status', 'Đã cập nhật trạng thái đơn.');
    }
}
