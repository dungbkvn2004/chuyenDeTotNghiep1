<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;
use App\Support\ShopWishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductCatalogController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::query()->where('status', true)->orderBy('name')->get();

        $isListing = $request->string('q')->trim()->isNotEmpty()
            || $request->integer('category_id') > 0
            || $request->filled('min_price')
            || $request->filled('max_price')
            || $request->filled('sort')
            || $request->integer('mood') > 0;

        $rawMaxPrice = Product::query()->where('status', true)->max('price');
        $maxCatalogPrice = max(1, (int) ($rawMaxPrice ?? 5_000_000));

        $sort = $request->string('sort')->toString();
        if (! in_array($sort, ['newest', 'price_asc', 'price_desc', 'popular'], true)) {
            $sort = 'newest';
        }

        $bestsellerProductIds = OrderItem::query()
            ->select('product_id')
            ->selectRaw('SUM(quantity) as sold')
            ->groupBy('product_id')
            ->orderByDesc('sold')
            ->limit(24)
            ->pluck('product_id');

        $minPriceFilter = $request->filled('min_price')
            ? max(0, $request->integer('min_price'))
            : null;

        $maxPriceFilter = $request->filled('max_price')
            ? min($maxCatalogPrice, max(0, $request->integer('max_price')))
            : null;

        $query = Product::query()
            ->with('category')
            ->where('status', true)
            ->whereHas('category', fn ($q) => $q->where('status', true))
            ->when($request->string('q')->trim()->isNotEmpty(), function ($q) use ($request) {
                $term = '%'.$request->string('q')->trim().'%';
                $q->where('name', 'like', $term);
            })
            ->when($request->integer('category_id') > 0, function ($q) use ($request) {
                $q->where('category_id', $request->integer('category_id'));
            })
            ->when($minPriceFilter !== null, fn ($q) => $q->where('price', '>=', $minPriceFilter))
            ->when($maxPriceFilter !== null, fn ($q) => $q->where('price', '<=', $maxPriceFilter));

        $mood = $request->integer('mood');
        if ($mood >= 1 && $mood <= 5) {
            $query->whereRaw('(products.id % 5) = ?', [($mood - 1) % 5]);
        }

        match ($sort) {
            'price_asc' => $query->orderBy('price')->orderByDesc('id'),
            'price_desc' => $query->orderByDesc('price')->orderByDesc('id'),
            'popular' => $query
                ->withSum('orderItems', 'quantity')
                ->orderByDesc(DB::raw('COALESCE(order_items_sum_quantity, 0)'))
                ->orderByDesc('id'),
            default => $query->orderByDesc('id'),
        };

        $products = $query->paginate(12)->withQueryString();

        $priceSliderMin = $minPriceFilter ?? 0;
        $priceSliderMax = $maxPriceFilter ?? $maxCatalogPrice;

        if (! $isListing) {
            $editorChoice = Product::query()
                ->where('status', true)
                ->orderByDesc('id')
                ->limit(8)
                ->get();

            return view('shop.home', compact('categories', 'editorChoice'));
        }

        return view('shop.listing', compact(
            'categories',
            'products',
            'maxCatalogPrice',
            'sort',
            'bestsellerProductIds',
            'priceSliderMin',
            'priceSliderMax',
        ));
    }

    public function show(Request $request, Product $product)
    {
        $product->load('category');
        abort_unless($product->status && (bool) ($product->category?->status ?? false), 404);

        $relatedProducts = Product::query()
            ->with('category')
            ->where('status', true)
            ->whereHas('category', fn ($q) => $q->where('status', true))
            ->whereKeyNot($product->getKey())
            ->where('category_id', $product->category_id)
            ->inRandomOrder()
            ->limit(4)
            ->get();

        if ($relatedProducts->count() < 4) {
            $need = 4 - $relatedProducts->count();
            $excludeIds = $relatedProducts->pluck('id')->push($product->getKey())->all();
            $fill = Product::query()
                ->with('category')
                ->where('status', true)
                ->whereHas('category', fn ($q) => $q->where('status', true))
                ->whereNotIn('id', $excludeIds)
                ->inRandomOrder()
                ->limit($need)
                ->get();
            $relatedProducts = $relatedProducts->concat($fill);
        }

        $inWishlist = ShopWishlist::has($request, (int) $product->id);

        return view('shop.show', compact('product', 'relatedProducts', 'inWishlist'));
    }
}
