<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __invoke(Request $request): View
    {
        $q = trim((string) $request->get('q', ''));

        $products = collect();
        $orders = collect();
        $users = collect();
        $categories = collect();

        if ($q !== '') {
            $term = '%'.$q.'%';

            $products = Product::query()
                ->where(function ($w) use ($term) {
                    $w->where('name', 'like', $term)->orWhere('description', 'like', $term);
                })
                ->orderByDesc('id')
                ->limit(40)
                ->get();

            $categories = Category::query()
                ->where(function ($w) use ($term) {
                    $w->where('name', 'like', $term)->orWhere('description', 'like', $term);
                })
                ->orderByDesc('id')
                ->limit(25)
                ->get();

            $users = User::query()
                ->where(function ($w) use ($term) {
                    $w->where('name', 'like', $term)->orWhere('email', 'like', $term);
                })
                ->orderByDesc('id')
                ->limit(25)
                ->get();

            $orders = Order::query()
                ->with('user')
                ->where(function ($w) use ($term, $q) {
                    $w->where('receiver_name', 'like', $term)
                        ->orWhere('phone', 'like', $term)
                        ->orWhere('address', 'like', $term);
                    if (ctype_digit($q)) {
                        $w->orWhere('id', (int) $q);
                    }
                })
                ->orderByDesc('id')
                ->limit(30)
                ->get();
        }

        return view('admin.search', [
            'q' => $q,
            'products' => $products,
            'orders' => $orders,
            'users' => $users,
            'categories' => $categories,
        ]);
    }
}
