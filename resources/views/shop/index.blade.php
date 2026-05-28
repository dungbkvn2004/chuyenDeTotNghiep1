<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Sản phẩm
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3">
                    <div class="md:col-span-2">
                        <input name="q" value="{{ request('q') }}" class="w-full rounded-md border-gray-300" placeholder="Tìm theo tên sản phẩm">
                    </div>
                    <div>
                        <select name="category_id" class="w-full rounded-md border-gray-300">
                            <option value="">Tất cả danh mục</option>
                            @foreach ($categories as $c)
                                <option value="{{ $c->id }}" @selected((int) request('category_id') === $c->id)>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <input name="min_price" value="{{ request('min_price') }}" class="w-full rounded-md border-gray-300" placeholder="Giá từ">
                        <input name="max_price" value="{{ request('max_price') }}" class="w-full rounded-md border-gray-300" placeholder="Đến">
                    </div>
                    <div class="md:col-span-4 flex justify-end">
                        <button class="px-4 py-2 bg-gray-900 text-white rounded-md">Lọc</button>
                    </div>
                </form>
            </div>

            @if (session('status'))
                <div class="bg-green-50 border border-green-200 text-green-800 p-4 rounded-md">
                    {{ session('status') }}
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @forelse ($products as $p)
                    <div class="bg-white p-4 shadow sm:rounded-lg flex flex-col">
                        <div class="text-sm text-gray-500">{{ $p->category?->name }}</div>
                        <a class="font-semibold text-gray-900 hover:underline" href="{{ route('products.show', $p) }}">
                            {{ $p->name }}
                        </a>
                        <div class="mt-2 text-gray-700">{{ format_vnd($p->price) }}</div>
                        <div class="mt-2 text-xs text-gray-500">Tồn: {{ $p->quantity }}</div>

                        <div class="mt-4 flex-1"></div>

                        @auth
                            <form method="POST" action="{{ route('cart.add') }}" class="mt-3">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $p->id }}">
                                <button class="w-full px-3 py-2 bg-indigo-600 text-white rounded-md disabled:opacity-60" @disabled($p->quantity === 0)>
                                    Thêm vào giỏ
                                </button>
                            </form>
                        @else
                            <a class="mt-3 text-center px-3 py-2 border rounded-md" href="{{ route('login') }}">Đăng nhập để mua</a>
                        @endauth
                    </div>
                @empty
                    <div class="bg-white p-6 shadow sm:rounded-lg">
                        Không có sản phẩm phù hợp.
                    </div>
                @endforelse
            </div>

            <div>
                {{ $products->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
