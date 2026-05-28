<?php

namespace App\Support;

final class VietQr
{
    public static function isConfigured(): bool
    {
        return filled(config('vietqr.bank_id'))
            && filled(config('vietqr.account_no'))
            && filled(config('vietqr.account_name'));
    }

    /**
     * URL ảnh QR VietQR (API img.vietqr.io).
     */
    public static function imageUrl(int $amount, string $addInfo): string
    {
        $bankId = (string) config('vietqr.bank_id');
        $accountNo = (string) config('vietqr.account_no');
        $template = (string) config('vietqr.template', 'compact2');
        $accountName = (string) config('vietqr.account_name');

        $base = sprintf(
            'https://img.vietqr.io/image/%s-%s-%s.png',
            rawurlencode($bankId),
            rawurlencode($accountNo),
            rawurlencode($template),
        );

        $query = http_build_query([
            'amount' => max(0, $amount),
            'addInfo' => mb_substr($addInfo, 0, 100),
            'accountName' => $accountName,
        ], '', '&', PHP_QUERY_RFC3986);

        return $base.'?'.$query;
    }

    /** Nội dung chuyển khoản tạm trên trang checkout (trước khi có mã đơn). */
    public static function checkoutTransferNote(int $userId): string
    {
        return 'VPP-U'.str_pad((string) $userId, 5, '0', STR_PAD_LEFT).'-'.now()->format('ymdHis');
    }

    /** Nội dung CK sau khi đã tạo đơn. */
    public static function orderTransferNote(\App\Models\Order $order): string
    {
        return $order->curatorOrderCode();
    }
}
