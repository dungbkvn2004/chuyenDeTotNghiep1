<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'compare_at_price',
        'quantity',
        'image',
        'badge_label',
        'rating_average',
        'reviews_count',
        'highlights',
        'gallery',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'compare_at_price' => 'integer',
            'reviews_count' => 'integer',
            'rating_average' => 'decimal:1',
            'highlights' => 'array',
            'gallery' => 'array',
            'status' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function wishlistedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'wishlists')->withTimestamps();
    }

    public function isOnSale(): bool
    {
        return $this->compare_at_price !== null && $this->compare_at_price > $this->price;
    }

    public function getImageUrlAttribute(): string
    {
        if (! $this->image) {
            return product_placeholder_image_url();
        }

        if (Str::startsWith($this->image, ['http://', 'https://'])) {
            return $this->image;
        }

        return asset('storage/'.$this->image);
    }

    public function isStoredImage(): bool
    {
        return (bool) $this->image && ! Str::startsWith($this->image, ['http://', 'https://']);
    }

    public function resolveMediaUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        return asset('storage/'.$path);
    }

    /**
     * @return list<string>
     */
    public function mediaUrlsForGallery(): array
    {
        $urls = [];
        $main = $this->image_url;
        $urls[] = $main;

        foreach ($this->gallery ?? [] as $path) {
            if (! is_string($path) || $path === '') {
                continue;
            }
            $u = $this->resolveMediaUrl($path);
            if ($u && ! in_array($u, $urls, true)) {
                $urls[] = $u;
            }
        }

        return $urls;
    }

    /**
     * @return list<string>
     */
    public function highlightLines(): array
    {
        $h = $this->highlights ?? [];

        return collect($h)
            ->filter(fn ($line) => is_string($line) && trim($line) !== '')
            ->map(fn (string $line) => trim($line))
            ->values()
            ->all();
    }
}
