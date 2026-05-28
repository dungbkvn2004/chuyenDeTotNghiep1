<?php

if (! function_exists('format_vnd')) {
    /**
     * Định dạng tiền VND: 1.250.000 ₫
     */
    function format_vnd(int|float|string|null $amount): string
    {
        $n = (int) round((float) $amount);

        return number_format($n, 0, ',', '.').' ₫';
    }
}

if (! function_exists('product_placeholder_image_url')) {
    function product_placeholder_image_url(): string
    {
        return asset('images/AnhMacDinh.png');
    }
}

if (! function_exists('category_default_icon')) {
    /**
     * Gợi ý icon theo tên danh mục (Material Symbols).
     */
    function category_default_icon(?string $name): string
    {
        $n = mb_strtolower(trim((string) $name));

        return match (true) {
            str_contains($n, 'bút') => 'edit_note',
            str_contains($n, 'vở') || str_contains($n, 'sổ') => 'menu_book',
            str_contains($n, 'giấy') => 'description',
            str_contains($n, 'file') || str_contains($n, 'kẹp') => 'folder',
            str_contains($n, 'mực') || str_contains($n, 'ruột') => 'stylus',
            str_contains($n, 'kéo') || str_contains($n, 'dao') || str_contains($n, 'ghim') => 'content_cut',
            str_contains($n, 'thước') || str_contains($n, 'compa') => 'straighten',
            str_contains($n, 'hộp') || str_contains($n, 'lưu trữ') => 'inventory_2',
            str_contains($n, 'băng keo') || str_contains($n, 'keo') => 'sticky_note_2',
            str_contains($n, 'thiết bị') => 'devices',
            str_contains($n, 'quà') || str_contains($n, 'combo') => 'redeem',
            default => 'category',
        };
    }
}

if (! function_exists('category_allowed_icons')) {
    /**
     * Danh sách icon hợp lệ (Material Symbols) dùng trong admin.
     *
     * @return list<string>
     */
    function category_allowed_icons(): array
    {
        return [
            'edit_note',
            'menu_book',
            'description',
            'folder',
            'stylus',
            'content_cut',
            'straighten',
            'inventory_2',
            'sticky_note_2',
            'devices',
            'palette',
            'redeem',
            'grid_view',
            'desktop_mac',
            'category',
        ];
    }
}

if (! function_exists('category_resolved_icon')) {
    /**
     * Nếu icon trong DB không hợp lệ thì fallback về icon gợi ý theo tên.
     */
    function category_resolved_icon(?string $name, ?string $icon): string
    {
        $icon = trim((string) $icon);
        if ($icon !== '' && in_array($icon, category_allowed_icons(), true)) {
            return $icon;
        }

        $fallback = category_default_icon($name);

        return in_array($fallback, category_allowed_icons(), true) ? $fallback : 'category';
    }
}

if (! function_exists('order_status_label')) {
    function order_status_label(?string $status): string
    {
        return match ($status) {
            'awaiting_payment' => 'Chờ thanh toán',
            'pending' => 'Chờ xác nhận',
            'confirmed' => 'Đang xử lý',
            'shipping' => 'Đang giao',
            'completed' => 'Hoàn thành',
            'cancelled' => 'Đã hủy',
            default => $status ? ucfirst($status) : '—',
        };
    }
}

if (! function_exists('payment_method_label')) {
    function payment_method_label(?string $method): string
    {
        return match ($method) {
            'vietqr' => 'Chuyển khoản VietQR',
            'cod' => 'Thanh toán khi nhận hàng',
            'wallet' => 'Ví điện tử',
            'card' => 'Thẻ ngân hàng',
            'bank_transfer' => 'Chuyển khoản',
            'momo' => 'MoMo',
            'zalopay' => 'ZaloPay',
            default => $method ? ucfirst($method) : '—',
        };
    }
}

if (! function_exists('admin_user_initials')) {
    /**
     * Hai chữ cái đầu từ họ tên (UTF-8).
     */
    function admin_user_initials(?string $name): string
    {
        $name = trim((string) $name);
        if ($name === '') {
            return '?';
        }

        $parts = preg_split('/\s+/u', $name, -1, PREG_SPLIT_NO_EMPTY);
        if ($parts === false || count($parts) === 0) {
            return mb_strtoupper(mb_substr($name, 0, min(2, mb_strlen($name))));
        }

        if (count($parts) >= 2) {
            $a = mb_substr($parts[0], 0, 1);
            $b = mb_substr($parts[count($parts) - 1], 0, 1);

            return mb_strtoupper($a.$b);
        }

        return mb_strtoupper(mb_substr($name, 0, min(2, mb_strlen($name))));
    }
}
