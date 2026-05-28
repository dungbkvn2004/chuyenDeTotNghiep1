<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Support\ShopOrderTotals;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CartController extends Controller
{
    public function show(Request $request): View
    {
        $initialCart = $this->buildCartPayload((int) $request->user()->id);

        return view('shop.cart', compact('initialCart'));
    }

    public function add(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $qty = (int) ($data['quantity'] ?? 1);

        $product = Product::query()->where('status', true)->findOrFail($data['product_id']);

        DB::transaction(function () use ($request, $product, $qty) {
            $cart = Cart::query()->firstOrCreate(['user_id' => $request->user()->id]);

            $item = CartItem::query()->firstOrNew([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
            ]);

            $newQty = ($item->exists ? $item->quantity : 0) + $qty;
            $item->quantity = min($newQty, (int) $product->quantity);
            $item->save();
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Đã thêm vào giỏ hàng.',
                'cart_item_count' => $this->totalQuantityInCart((int) $request->user()->id),
            ]);
        }

        return back()->with('status', 'Đã thêm vào giỏ hàng.');
    }

    private function totalQuantityInCart(int $userId): int
    {
        return (int) CartItem::query()
            ->whereHas('cart', fn ($q) => $q->where('user_id', $userId))
            ->sum('quantity');
    }

    public function update(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'item_id' => ['required', 'integer', 'exists:cart_items,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $item = CartItem::query()
            ->where('id', $data['item_id'])
            ->whereHas('cart', fn ($q) => $q->where('user_id', $request->user()->id))
            ->with('product')
            ->firstOrFail();

        $item->quantity = min((int) $data['quantity'], (int) $item->product->quantity);
        $item->save();

        if ($request->expectsJson()) {
            return response()->json(array_merge(
                ['message' => 'Đã cập nhật giỏ hàng.'],
                $this->buildCartPayload((int) $request->user()->id)
            ));
        }

        return back()->with('status', 'Đã cập nhật giỏ hàng.');
    }

    public function remove(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'item_id' => ['required', 'integer', 'exists:cart_items,id'],
        ]);

        CartItem::query()
            ->where('id', $data['item_id'])
            ->whereHas('cart', fn ($q) => $q->where('user_id', $request->user()->id))
            ->delete();

        if ($request->expectsJson()) {
            return response()->json(array_merge(
                ['message' => 'Đã xóa sản phẩm khỏi giỏ.'],
                $this->buildCartPayload((int) $request->user()->id)
            ));
        }

        return back()->with('status', 'Đã xóa sản phẩm khỏi giỏ.');
    }

    /**
     * @return array<string, mixed>
     */
    private function buildCartPayload(int $userId): array
    {
        $cart = Cart::query()
            ->where('user_id', $userId)
            ->with(['items.product.category'])
            ->first();

        $items = $cart?->items ?? collect();

        $lines = $items->map(fn (CartItem $i) => $this->serializeCartItem($i))->values()->all();

        $subtotal = ShopOrderTotals::subtotalFromCartItems($items);
        $gift = ShopOrderTotals::giftWrapFee($items->isNotEmpty());
        $tax = $items->isEmpty() ? 0 : ShopOrderTotals::estimatedVatAmount($subtotal, $gift);
        $total = ShopOrderTotals::grandTotalFromCartItems($items);
        $qtySum = (int) $items->sum('quantity');

        return [
            'checkout_url' => route('checkout.create'),
            'items' => $lines,
            'subtotal' => $subtotal,
            'subtotal_formatted' => format_vnd($subtotal),
            'total_item_quantity' => $qtySum,
            'line_count' => $items->count(),
            'shipping_label' => 'Miễn phí',
            'shipping_formatted' => format_vnd(ShopOrderTotals::shippingAmount()),
            'gift_wrap' => $gift,
            'gift_wrap_formatted' => format_vnd($gift),
            'tax_amount' => $tax,
            'tax_formatted' => format_vnd($tax),
            'total' => $total,
            'total_formatted' => format_vnd($total),
            'credits' => $items->isEmpty() ? 0 : max(0, intdiv($subtotal, 1_000)),
            'cart_item_count' => $qtySum,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function serializeCartItem(CartItem $item): array
    {
        $p = $item->product;
        $subtitle = $this->productSubtitle($p);

        return [
            'id' => $item->id,
            'quantity' => (int) $item->quantity,
            'max_quantity' => (int) $p->quantity,
            'line_total' => (int) $p->price * (int) $item->quantity,
            'line_total_formatted' => format_vnd((int) $p->price * (int) $item->quantity),
            'product' => [
                'id' => $p->id,
                'name' => $p->name,
                'price' => (int) $p->price,
                'price_formatted' => format_vnd((int) $p->price),
                'image_url' => $p->image_url,
                'url' => route('products.show', $p),
                'category_name' => mb_strtoupper($p->category?->name ?? 'Sản phẩm'),
                'subtitle' => $subtitle,
            ],
        ];
    }

    private function productSubtitle(Product $p): string
    {
        $lines = $p->highlightLines();
        if ($lines !== []) {
            return $lines[0];
        }

        $d = trim(strip_tags((string) $p->description));

        return $d !== '' ? \Illuminate\Support\Str::limit($d, 72) : ' ';
    }
}
