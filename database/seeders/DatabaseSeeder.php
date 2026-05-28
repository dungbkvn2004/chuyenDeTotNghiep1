<?php

namespace Database\Seeders;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Log;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\Support\VietnameseCatalog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed dữ liệu demo tiếng Việt, khối lượng lớn.
     * Cảnh báo: xóa sản phẩm, đơn, giỏ, wishlist, log và user (trừ 2 tài khoản demo cố định).
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        DB::table('wishlists')->delete();
        DB::table('cart_items')->delete();
        DB::table('carts')->delete();
        DB::table('order_items')->delete();
        DB::table('orders')->delete();
        DB::table('logs')->delete();
        DB::table('products')->delete();
        DB::table('categories')->delete();

        User::query()->whereNotIn('email', ['admin@vpp.local', 'user@vpp.local'])->delete();

        Schema::enableForeignKeyConstraints();

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@vpp.local'],
            [
                'name' => 'Quản trị viên',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'phone' => '0900000000',
                'address' => '123 đường Nguyễn Huệ, Q.1, TP.HCM',
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'user@vpp.local'],
            [
                'name' => 'Khách hàng Demo',
                'password' => Hash::make('user123'),
                'role' => 'user',
                'phone' => '0911111111',
                'address' => '456 đường Lê Lợi, Q.1, TP.HCM',
            ]
        );

        $names = VietnameseCatalog::categoryNames();
        $slugs = VietnameseCatalog::categorySlugs();
        foreach ($names as $i => $name) {
            Category::query()->create([
                'name' => $name,
                'slug' => $slugs[$i] ?? null,
                'icon' => category_default_icon($name),
                'status' => true,
                'description' => fake()->realText(120),
            ]);
        }

        $categoryIds = Category::query()->pluck('id')->all();

        Product::factory()
            ->count(240)
            ->state(fn () => ['category_id' => fake()->randomElement($categoryIds)])
            ->create();

        User::factory()->count(140)->create();
        User::factory()->count(12)->state(['role' => 'admin'])->create();

        $users = User::query()->get();
        $products = Product::query()->where('status', true)->get();

        $this->seedOrders($users, $products);

        $buyers = $users->where('role', 'user')->values();
        if ($buyers->isEmpty()) {
            $buyers = $users->values();
        }

        $wishPairs = [];
        foreach (range(1, 520) as $_) {
            $u = $buyers->random()->id;
            $p = $products->random()->id;
            $key = $u.'-'.$p;
            if (isset($wishPairs[$key])) {
                continue;
            }
            $wishPairs[$key] = true;
            DB::table('wishlists')->insert([
                'user_id' => $u,
                'product_id' => $p,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $nCarts = min(55, $users->count());
        foreach ($users->random($nCarts) as $u) {
            $cart = Cart::query()->firstOrCreate(['user_id' => $u->id]);
            foreach ($products->random(fake()->numberBetween(1, 4)) as $p) {
                CartItem::query()->updateOrCreate(
                    [
                        'cart_id' => $cart->id,
                        'product_id' => $p->id,
                    ],
                    [
                        'quantity' => fake()->numberBetween(1, 3),
                    ]
                );
            }
        }

        foreach (range(1, 280) as $_) {
            $who = fake()->boolean(70) ? $admin->id : $users->random()->id;
            $t = Carbon::instance(fake()->dateTimeBetween(now()->subDays(60), now()));
            $log = new Log([
                'user_id' => $who,
                'action' => fake()->randomElement(VietnameseCatalog::logActions()),
            ]);
            $log->created_at = $t;
            $log->updated_at = $t;
            $log->save();
        }

        $this->command->info('Đã seed: categories='.Category::count().', products='.Product::count().', users='.User::count().', orders='.Order::count().', wishlists='.DB::table('wishlists')->count().', carts='.Cart::count().', logs='.Log::count());
    }

    /**
     * Tạo đơn với ngày gần hiện tại để biểu đồ 30/90 ngày có dữ liệu.
     */
    private function seedOrders($users, $products): void
    {
        $end = now()->endOfDay();
        $from30 = now()->copy()->subDays(29)->startOfDay();
        $from120 = now()->copy()->subDays(119)->startOfDay();

        // Mỗi ngày trong 30 ngày gần nhất có vài đơn hoàn thành (doanh thu trên dashboard).
        for ($day = 0; $day < 30; $day++) {
            $date = $from30->copy()->addDays($day);
            foreach (range(1, fake()->numberBetween(3, 7)) as $_) {
                $created = $date->copy()
                    ->addHours(fake()->numberBetween(8, 21))
                    ->addMinutes(fake()->numberBetween(0, 59));
                if ($created->gt($end)) {
                    $created = $end->copy()->subMinutes(fake()->numberBetween(15, 120));
                }
                $this->createOrder($users, $products, $created, recent: true);
            }
        }

        // Thêm đơn rải rác 30 ngày gần đây và lịch sử 120 ngày.
        foreach (range(1, 220) as $_) {
            if (fake()->boolean(72)) {
                $created = Carbon::instance(fake()->dateTimeBetween($from30, $end));
                $this->createOrder($users, $products, $created, recent: true);
            } else {
                $created = Carbon::instance(fake()->dateTimeBetween($from120, $from30->copy()->subDay()));
                $this->createOrder($users, $products, $created, recent: false);
            }
        }
    }

    private function createOrder($users, $products, Carbon $created, bool $recent): void
    {
        $user = $users->random();

        $order = new Order([
            'user_id' => $user->id,
            'total_price' => 0,
            'status' => $this->randomOrderStatus($recent),
            'receiver_name' => $user->name,
            'phone' => $user->phone ?? '0900000000',
            'address' => $user->address ?? 'Việt Nam',
            'payment_method' => fake()->randomElement(['vietqr', 'vietqr', 'vietqr', 'cod']),
        ]);
        $order->created_at = $created;
        $order->updated_at = $created;
        $order->save();

        $lines = $products->random(min(fake()->numberBetween(1, 5), $products->count()));
        $total = 0;
        foreach ($lines as $p) {
            $qty = fake()->numberBetween(1, 4);
            $price = (int) $p->price;
            OrderItem::query()->create([
                'order_id' => $order->id,
                'product_id' => $p->id,
                'quantity' => $qty,
                'price' => $price,
            ]);
            $total += $price * $qty;
        }
        $order->update(['total_price' => $total]);
    }

    private function randomOrderStatus(bool $recent = false): string
    {
        if ($recent) {
            $r = fake()->numberBetween(1, 100);
            if ($r <= 68) {
                return 'completed';
            }
            if ($r <= 82) {
                return 'confirmed';
            }
            if ($r <= 92) {
                return 'shipping';
            }
            if ($r <= 97) {
                return 'pending';
            }

            return fake()->randomElement(['awaiting_payment', 'cancelled']);
        }

        $r = fake()->numberBetween(1, 100);
        if ($r <= 42) {
            return 'completed';
        }
        if ($r <= 62) {
            return 'confirmed';
        }
        if ($r <= 77) {
            return 'shipping';
        }
        if ($r <= 88) {
            return 'pending';
        }

        return 'cancelled';
    }
}
