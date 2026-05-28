<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PatchVietQrPaymentCommand extends Command
{
    protected $signature = 'db:patch-vietqr';

    protected $description = 'Chuẩn hóa payment_method đơn hàng cũ sang vietqr (không cần mysql CLI)';

    public function handle(): int
    {
        if (! Schema::hasTable('orders')) {
            $this->error('Bảng orders chưa tồn tại. Chạy: php artisan migrate:fresh --seed');

            return self::FAILURE;
        }

        if (! Schema::hasColumn('orders', 'payment_method')) {
            $this->error('Cột payment_method chưa có. Chạy: php artisan migrate');

            return self::FAILURE;
        }

        $legacy = ['card', 'wallet', 'momo', 'zalopay', 'bank_transfer'];

        $updated = DB::table('orders')
            ->where(function ($q) use ($legacy) {
                $q->whereNull('payment_method')
                    ->orWhereIn('payment_method', $legacy);
            })
            ->update(['payment_method' => 'vietqr']);

        $this->info("Đã cập nhật {$updated} đơn hàng sang payment_method = vietqr.");
        $this->line('Tiếp theo: cấu hình VIETQR_* trong .env rồi chạy php artisan config:clear');

        return self::SUCCESS;
    }
}
