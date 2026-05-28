@php echo '<?xml version="1.0" encoding="UTF-8"?>'; @endphp
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @php
        /** @var \Illuminate\Support\Collection<int, \App\Models\Category> $categories */
        /** @var \Illuminate\Support\Collection<int, \App\Models\Product> $products */

        $baseLastmod = now()->toAtomString();
        $lastmod = static fn ($dt) => $dt ? \Illuminate\Support\Carbon::parse($dt)->toAtomString() : $baseLastmod;
        $loc = static fn (string $path) => rtrim(config('app.url'), '/') . $path;
    @endphp

    <url>
        <loc>{{ $loc('/') }}</loc>
        <lastmod>{{ $baseLastmod }}</lastmod>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>

    <url>
        <loc>{{ $loc(route('sitemap.page', absolute: false)) }}</loc>
        <lastmod>{{ $baseLastmod }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.7</priority>
    </url>

    @foreach ($categories as $c)
        <url>
            <loc>{{ $loc(route('home', ['category_id' => $c->id], absolute: false)) }}</loc>
            <lastmod>{{ $lastmod($c->updated_at) }}</lastmod>
            <changefreq>weekly</changefreq>
            <priority>0.6</priority>
        </url>
    @endforeach

    @foreach ($products as $p)
        <url>
            <loc>{{ $loc(route('products.show', $p, absolute: false)) }}</loc>
            <lastmod>{{ $lastmod($p->updated_at) }}</lastmod>
            <changefreq>weekly</changefreq>
            <priority>0.8</priority>
        </url>
    @endforeach
</urlset>

