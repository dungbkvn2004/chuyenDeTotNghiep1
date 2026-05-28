<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Support\VietQr;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function show(Request $request, Order $order): View|RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        if (! $order->isAwaitingPayment()) {
            return redirect()->route('orders.show', $order);
        }

        $order->load(['items.product']);

        $transferNote = VietQr::orderTransferNote($order);
        $vietqrConfigured = VietQr::isConfigured();
        $vietqrUrl = $vietqrConfigured
            ? VietQr::imageUrl((int) $order->total_price, $transferNote)
            : null;

        return view('shop.payment', compact('order', 'transferNote', 'vietqrConfigured', 'vietqrUrl'));
    }

    public function confirm(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        abort_unless($order->isAwaitingPayment(), 404);

        if (! VietQr::isConfigured()) {
            return back()->withErrors([
                'payment' => 'Chưa cấu hình tài khoản VietQR. Liên hệ quản trị hoặc cập nhật VIETQR_* trong file .env.',
            ]);
        }

        $request->validate([
            'payment_confirmed' => ['accepted'],
        ], [
            'payment_confirmed.accepted' => 'Vui lòng xác nhận bạn đã chuyển khoản thành công.',
        ]);

        $order->update(['status' => 'pending']);

        return redirect()
            ->route('orders.show', $order)
            ->with('status', 'Đã ghi nhận thanh toán. Đơn hàng đang chờ cửa hàng xác nhận.');
    }
}
