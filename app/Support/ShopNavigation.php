<?php

namespace App\Support;

use App\Models\Category;
use Illuminate\Http\Request;

class ShopNavigation
{
    /**
     * @return list<array{label: string, href: string, active: bool}>
     */
    public static function headerLinks(?Request $request = null): array
    {
        $request ??= request();
        $items = config('shop_nav.items', []);
        $out = [];

        foreach ($items as $item) {
            $label = (string) ($item['label'] ?? '');
            $type = (string) ($item['type'] ?? 'home');
            $href = route('home');
            $active = false;

            match ($type) {
                'home' => self::fillHome($request, $href, $active),
                'listing' => self::fillListing($request, $item, $href, $active),
                'category' => self::fillCategory($request, $item, $href, $active),
                default => null,
            };

            $out[] = [
                'label' => $label,
                'href' => $href,
                'active' => $active,
            ];
        }

        return $out;
    }

    private static function fillHome(Request $request, string &$href, bool &$active): void
    {
        $href = route('home');
        $active = self::isEditorialHome($request);
    }

    /**
     * @param  array<string, mixed>  $item
     */
    private static function fillListing(Request $request, array $item, string &$href, bool &$active): void
    {
        $query = $item['query'] ?? [];
        $href = route('home', is_array($query) ? $query : []);

        $expectedSort = is_array($query) ? (string) ($query['sort'] ?? '') : '';
        $active = $expectedSort !== '' && self::onlySortFilter($request, $expectedSort);
    }

    /**
     * @param  array<string, mixed>  $item
     */
    private static function fillCategory(Request $request, array $item, string &$href, bool &$active): void
    {
        $slug = (string) ($item['slug'] ?? '');
        $names = $item['match_names'] ?? [];
        if (! is_array($names)) {
            $names = [];
        }

        $category = self::resolveCategory($slug, $names);
        if ($category !== null) {
            $href = route('home', ['category_id' => $category->id]);
            $active = $request->routeIs('home')
                && $request->integer('category_id') === (int) $category->id;
        }
    }

    /**
     * @param  list<string>|array<int, string>  $matchNames
     */
    public static function resolveCategory(string $slug, array $matchNames): ?Category
    {
        if ($slug !== '') {
            $bySlug = Category::query()->where('slug', $slug)->first();
            if ($bySlug !== null) {
                return $bySlug;
            }
        }

        foreach ($matchNames as $name) {
            $name = (string) $name;
            if ($name === '') {
                continue;
            }
            $c = Category::query()->where('name', $name)->first();
            if ($c !== null) {
                return $c;
            }
        }

        return null;
    }

    public static function isEditorialHome(Request $request): bool
    {
        if (! $request->routeIs('home')) {
            return false;
        }

        return ! $request->string('q')->trim()->isNotEmpty()
            && $request->integer('category_id') < 1
            && ! $request->filled('min_price')
            && ! $request->filled('max_price')
            && ! $request->filled('sort')
            && $request->integer('mood') < 1;
    }

    private static function onlySortFilter(Request $request, string $expectedSort): bool
    {
        if (! $request->routeIs('home')) {
            return false;
        }

        return ! $request->string('q')->trim()->isNotEmpty()
            && $request->integer('category_id') < 1
            && ! $request->filled('min_price')
            && ! $request->filled('max_price')
            && $request->string('sort')->toString() === $expectedSort
            && $request->integer('mood') < 1;
    }
}
