<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q')->trim();
        $stock = $request->string('stock')->trim(); // in|low|out
        $lowThreshold = 10;

        $products = Product::query()
            ->with('category')
            ->when($q->isNotEmpty(), function ($query) use ($q) {
                $term = '%'.$q.'%';
                $query->where(function ($sub) use ($term) {
                    $sub->where('name', 'like', $term)->orWhere('description', 'like', $term);
                });
            })
            ->when($request->filled('category_id') && (int) $request->category_id > 0, fn ($query) => $query->where('category_id', $request->integer('category_id')))
            ->when($stock->isNotEmpty(), function ($query) use ($stock, $lowThreshold) {
                $s = $stock->value();
                if ($s === 'in') {
                    $query->where('quantity', '>=', $lowThreshold);
                } elseif ($s === 'low') {
                    $query->whereBetween('quantity', [1, $lowThreshold - 1]);
                } elseif ($s === 'out') {
                    $query->where('quantity', '<=', 0);
                }
            })
            ->when($request->filled('visibility') && in_array($request->visibility, ['1', '0'], true), function ($query) use ($request) {
                $query->where('status', (bool) (int) $request->visibility);
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::query()->orderBy('name')->get();

        $totalProducts = Product::query()->count();
        $inStockCount = Product::query()->where('quantity', '>', 0)->count();
        $stockHealthPct = $totalProducts > 0 ? (int) round(($inStockCount / $totalProducts) * 100) : 0;

        $popular = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', 'completed')
            ->selectRaw('categories.id, categories.name, SUM(order_items.quantity) as sold_qty')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('sold_qty')
            ->limit(4)
            ->get();

        $topCategory = $popular->first();
        $secondCategory = $popular->skip(1)->first();
        $tagCategories = $popular->take(3)->values();

        return view('admin.products.index', compact(
            'products',
            'categories',
            'stockHealthPct',
            'topCategory',
            'secondCategory',
            'tagCategories',
            'lowThreshold',
        ));
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'compare_at_price' => $this->normalizedCompareAtPrice($request),
        ]);

        $data = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'compare_at_price' => ['nullable', 'integer', 'min:0', 'gt:price'],
            'quantity' => ['required', 'integer', 'min:0'],
            'badge_label' => ['nullable', 'string', 'max:64'],
            'rating_average' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'reviews_count' => ['nullable', 'integer', 'min:0', 'max:999999'],
            'highlights_text' => ['nullable', 'string', 'max:8000'],
            'gallery_text' => ['nullable', 'string', 'max:8000'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,gif,webp', 'max:4096'],
            'status' => ['nullable', 'boolean'],
        ]);

        $data['status'] = (bool) ($data['status'] ?? false);
        $data['reviews_count'] = (int) ($data['reviews_count'] ?? 0);
        $data['rating_average'] = $request->filled('rating_average')
            ? round((float) $request->input('rating_average'), 1)
            : null;
        $data['highlights'] = $this->parsedLinesToArray($request->input('highlights_text'));
        $data['gallery'] = $this->parsedLinesToArray($request->input('gallery_text'));
        unset($data['highlights_text'], $data['gallery_text']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        } else {
            unset($data['image']);
        }

        Product::query()->create($data);

        return redirect()->route('admin.products.index')->with('status', 'Đã tạo sản phẩm.');
    }

    public function edit(Product $product): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $request->merge([
            'compare_at_price' => $this->normalizedCompareAtPrice($request),
        ]);

        $data = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'compare_at_price' => ['nullable', 'integer', 'min:0', 'gt:price'],
            'quantity' => ['required', 'integer', 'min:0'],
            'badge_label' => ['nullable', 'string', 'max:64'],
            'rating_average' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'reviews_count' => ['nullable', 'integer', 'min:0', 'max:999999'],
            'highlights_text' => ['nullable', 'string', 'max:8000'],
            'gallery_text' => ['nullable', 'string', 'max:8000'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,gif,webp', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
            'status' => ['nullable', 'boolean'],
        ]);

        $data['status'] = (bool) ($data['status'] ?? false);
        $data['reviews_count'] = (int) ($data['reviews_count'] ?? 0);
        $data['rating_average'] = $request->filled('rating_average')
            ? round((float) $request->input('rating_average'), 1)
            : null;
        $data['highlights'] = $this->parsedLinesToArray($request->input('highlights_text'));
        $data['gallery'] = $this->parsedLinesToArray($request->input('gallery_text'));
        unset($data['highlights_text'], $data['gallery_text']);
        $removeImage = (bool) ($data['remove_image'] ?? false);
        unset($data['remove_image']);

        if ($request->hasFile('image')) {
            if ($product->isStoredImage()) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        } else {
            unset($data['image']);
            if ($removeImage) {
                if ($product->isStoredImage()) {
                    Storage::disk('public')->delete($product->image);
                }
                $data['image'] = null;
            }
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('status', 'Đã cập nhật sản phẩm.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->isStoredImage()) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('status', 'Đã xóa sản phẩm.');
    }

    private function normalizedCompareAtPrice(Request $request): ?int
    {
        $raw = $request->input('compare_at_price');

        if ($raw === null || $raw === '') {
            return null;
        }

        $n = (int) $raw;

        return $n > 0 ? $n : null;
    }

    /**
     * @return list<string>|null
     */
    private function parsedLinesToArray(?string $raw): ?array
    {
        if ($raw === null || trim($raw) === '') {
            return null;
        }

        $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
        $out = collect($lines)
            ->map(fn (mixed $line) => trim((string) $line))
            ->filter()
            ->values()
            ->all();

        return $out === [] ? null : $out;
    }
}
