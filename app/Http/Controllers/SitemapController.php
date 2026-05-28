<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function xml(): Response
    {
        $categories = Category::query()
            ->where('status', true)
            ->orderBy('id')
            ->get(['id', 'updated_at']);

        $products = Product::query()
            ->where('status', true)
            ->whereHas('category', fn ($q) => $q->where('status', true))
            ->with('category:id,status')
            ->orderBy('id')
            ->get(['id', 'updated_at', 'category_id', 'status']);

        return response()
            ->view('sitemaps.site_map_xml', [
                'categories' => $categories,
                'products' => $products,
            ])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function page(): View
    {
        $categories = Category::query()
            ->where('status', true)
            ->withCount(['products' => fn ($q) => $q->where('status', true)])
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'icon']);

        return view('sitemaps.site_map_page', [
            'categories' => $categories,
        ]);
    }
}

