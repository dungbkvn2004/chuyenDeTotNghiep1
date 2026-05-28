<?php

namespace App\Support;

use Illuminate\Support\Collection;

final class ShopOrderTotals
{
    /** Phí gói quà cố định (VND), chỉ tính khi giỏ có sản phẩm. */
    public const GIFT_WRAP_FEE = 30_000;

    /** Thuế GTGT ước tính (8% trên tạm tính + gói quà). */
    public const VAT_RATE = 0.08;

    public static function giftWrapFee(bool $hasItems): int
    {
        return $hasItems ? self::GIFT_WRAP_FEE : 0;
    }

    public static function shippingAmount(): int
    {
        return 0;
    }

    public static function estimatedVatAmount(int $subtotal, int $giftWrap): int
    {
        if ($subtotal <= 0 && $giftWrap <= 0) {
            return 0;
        }

        return (int) round(($subtotal + $giftWrap) * self::VAT_RATE);
    }

    /**
     * @param  Collection<int, \App\Models\CartItem>  $items
     */
    public static function subtotalFromCartItems(Collection $items): int
    {
        return (int) $items->sum(fn ($i) => (int) $i->product->price * (int) $i->quantity);
    }

    /**
     * @param  Collection<int, \App\Models\CartItem>  $items
     */
    public static function grandTotalFromCartItems(Collection $items): int
    {
        if ($items->isEmpty()) {
            return 0;
        }

        $sub = self::subtotalFromCartItems($items);
        $gift = self::giftWrapFee(true);
        $vat = self::estimatedVatAmount($sub, $gift);

        return $sub + $gift + $vat;
    }
}
