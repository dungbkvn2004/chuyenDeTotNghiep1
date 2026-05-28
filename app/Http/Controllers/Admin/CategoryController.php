<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q')->trim();

        $categoriesQuery = Category::query()
            ->withCount('products')
            ->when($q->isNotEmpty(), function ($query) use ($q) {
                $term = '%'.$q.'%';
                $query->where(function ($sub) use ($term) {
                    $sub->where('name', 'like', $term)->orWhere('description', 'like', $term);
                });
            })
            ->orderByDesc('id');

        $categories = (clone $categoriesQuery)
            ->paginate(5)
            ->withQueryString();

        $topCards = Category::query()
            ->withCount('products')
            ->orderByDesc('products_count')
            ->limit(5)
            ->get();

        $lowest = Category::query()
            ->withCount('products')
            ->orderBy('products_count')
            ->first();

        $topSold = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', 'completed')
            ->selectRaw('categories.id, categories.name, SUM(order_items.quantity) as sold_qty')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('sold_qty')
            ->first();

        if ($request->boolean('partial')) {
            return view('admin.categories._table', compact('categories'));
        }

        return view('admin.categories.index', compact('categories', 'topCards', 'lowest', 'topSold'));
    }

    public function create(): View
    {
        $iconOptions = $this->iconOptions();

        return view('admin.categories.create', compact('iconOptions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'string', Rule::in(array_keys($this->iconOptions()))],
            'status' => ['nullable', 'boolean'],
        ]);

        $data['icon'] = $data['icon'] ?? category_default_icon($data['name']);
        $data['status'] = (bool) ($data['status'] ?? true);

        Category::query()->create($data);

        return redirect()->route('admin.categories.index')->with('status', 'Đã tạo danh mục.');
    }

    public function edit(Category $category): View
    {
        $iconOptions = $this->iconOptions();

        return view('admin.categories.edit', compact('category', 'iconOptions'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'string', Rule::in(array_keys($this->iconOptions()))],
            'status' => ['nullable', 'boolean'],
        ]);

        $data['icon'] = $data['icon'] ?? category_default_icon($data['name']);
        $data['status'] = (bool) ($data['status'] ?? false);

        $wasPublic = (bool) $category->status;
        $nextPublic = (bool) $data['status'];

        DB::transaction(function () use ($category, $data, $wasPublic, $nextPublic) {
            $category->update($data);

            if ($wasPublic && ! $nextPublic) {
                Product::query()->where('category_id', $category->id)->update(['status' => false]);
            }
        });

        return redirect()->route('admin.categories.index')->with('status', 'Đã cập nhật danh mục.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        return redirect()->route('admin.categories.index')->with('status', 'Đã xóa danh mục.');
    }

    public function toggleStatus(Request $request, Category $category): RedirectResponse
    {
        $next = ! (bool) $category->status;

        DB::transaction(function () use ($category, $next) {
            $category->update(['status' => $next]);

            // Khi khóa (draft) thì ẩn toàn bộ sản phẩm thuộc danh mục.
            if (! $next) {
                Product::query()->where('category_id', $category->id)->update(['status' => false]);
            }
        });

        return back()->with('status', $next ? 'Đã mở danh mục.' : 'Đã khóa danh mục.');
    }

    /**
     * Chỉ cho phép chọn các icon mặc định (Material Symbols) trong danh sách này.
     *
     * @return array<string, string> key=icon_name, value=label
     */
    private function iconOptions(): array
    {
        return [
            'edit_note' => 'Bút / viết',
            'menu_book' => 'Vở / sổ',
            'description' => 'Giấy / tài liệu',
            'folder' => 'File / kẹp',
            'stylus' => 'Mực / ruột bút',
            'content_cut' => 'Kéo / dao / bấm ghim',
            'straighten' => 'Thước / compa',
            'inventory_2' => 'Lưu trữ / hộp đựng',
            'sticky_note_2' => 'Băng keo / keo dán',
            'devices' => 'Thiết bị',
            'palette' => 'Màu / mỹ thuật',
            'redeem' => 'Quà / combo',
            'grid_view' => 'Tổ chức / sắp xếp',
            'desktop_mac' => 'Phụ kiện bàn',
            'category' => 'Mặc định',
        ];
    }
}
