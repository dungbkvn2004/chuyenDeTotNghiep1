<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'total_price',
        'status',
        'receiver_name',
        'phone',
        'address',
        'payment_method',
    ];

    protected function casts(): array
    {
        return [
            'total_price' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /** Mã hiển thị kiểu thiết kế: CD-00042 */
    public function curatorOrderCode(): string
    {
        return 'CD-'.str_pad((string) $this->getKey(), 5, '0', STR_PAD_LEFT);
    }

    /**
     * Tiêu đề dòng trong danh sách (tên SP đầu + phụ nếu nhiều món). Cần eager load items.product.
     */
    public function listPrimaryTitle(): string
    {
        $first = $this->items->first();
        $name = $first?->product?->name ?? 'Đơn hàng';

        $n = $this->items->count();
        if ($n > 1) {
            return $name.' (+'.($n - 1).' món khác)';
        }

        return $name;
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    public function isAwaitingPayment(): bool
    {
        return $this->status === 'awaiting_payment';
    }

    public function awaitingPaymentExpired(): bool
    {
        if (! $this->isAwaitingPayment()) {
            return false;
        }

        return $this->created_at !== null && $this->created_at->lt(now()->subHours(24));
    }
}
