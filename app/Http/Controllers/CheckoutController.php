<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Support\ShopOrderTotals;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        $cart = Cart::query()
            ->where('user_id', $request->user()->id)
            ->with(['items.product.category'])
            ->first();

        $items = $cart?->items ?? collect();

        if ($items->isEmpty()) {
            return redirect()->route('cart.show')->with('status', 'Giỏ hàng đang trống.');
        }

        $subtotal = ShopOrderTotals::subtotalFromCartItems($items);
        $giftWrap = ShopOrderTotals::giftWrapFee(true);
        $shipping = ShopOrderTotals::shippingAmount();
        $taxAmount = ShopOrderTotals::estimatedVatAmount($subtotal, $giftWrap);
        $total = ShopOrderTotals::grandTotalFromCartItems($items);

        $isFirstOrder = ! Order::query()->where('user_id', $request->user()->id)->exists();

        $user = $request->user();

        return view('shop.checkout', compact(
            'cart',
            'items',
            'subtotal',
            'giftWrap',
            'shipping',
            'taxAmount',
            'total',
            'user',
            'isFirstOrder',
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'receiver_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'street_address' => ['required', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:80'],
            'province' => ['required', 'string', 'max:80'],
            'payment_method' => ['required', 'string', 'in:vietqr'],
        ]);

        $addressLine = $data['street_address'].' · '.$data['district'].', '.$data['province'];

        $order = DB::transaction(function () use ($request, $data, $addressLine) {
            $cart = Cart::query()
                ->where('user_id', $request->user()->id)
                ->with(['items.product'])
                ->lockForUpdate()
                ->first();

            if (! $cart || $cart->items->isEmpty()) {
                abort(422, 'Giỏ hàng đang trống.');
            }

            $subtotal = 0;
            foreach ($cart->items as $item) {
                $product = Product::query()->lockForUpdate()->findOrFail($item->product_id);
                if (! $product->status) {
                    abort(422, "Sản phẩm {$product->name} hiện không khả dụng.");
                }
                if ($product->quantity < $item->quantity) {
                    abort(422, "Sản phẩm {$product->name} không đủ tồn kho.");
                }
                $subtotal += ((float) $product->price) * $item->quantity;
            }

            $gift = ShopOrderTotals::giftWrapFee(true);
            $grandTotal = $subtotal + $gift + ShopOrderTotals::estimatedVatAmount($subtotal, $gift);

            $order = Order::query()->create([
                'user_id' => $request->user()->id,
                'total_price' => (int) $grandTotal,
                'status' => 'awaiting_payment',
                'receiver_name' => $data['receiver_name'],
                'phone' => $data['phone'],
                'address' => $addressLine,
                'payment_method' => $data['payment_method'],
            ]);

            foreach ($cart->items as $item) {
                $product = Product::query()->lockForUpdate()->findOrFail($item->product_id);

                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item->quantity,
                    'price' => $product->price,
                ]);

                $product->decrement('quantity', $item->quantity);
            }

            CartItem::query()->where('cart_id', $cart->id)->delete();

            return $order;
        });

        return redirect()->route('orders.payment', $order);
    }
}
