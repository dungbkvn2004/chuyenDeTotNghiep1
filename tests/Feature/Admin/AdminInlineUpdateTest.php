<?php

namespace Tests\Feature\Admin;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminInlineUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_user_role_via_ajax(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $target = User::factory()->create(['role' => 'user']);

        $res = $this->actingAs($admin)
            ->withHeader('X-Requested-With', 'XMLHttpRequest')
            ->patch(route('admin.users.update', $target), [
                'role' => 'admin',
            ]);

        $res->assertNoContent();

        $this->assertDatabaseHas('users', [
            'id' => $target->id,
            'role' => 'admin',
        ]);
    }

    public function test_admin_can_update_order_status_via_ajax(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'user']);

        $order = Order::query()->create([
            'user_id' => $customer->id,
            'total_price' => 123_000,
            'status' => 'pending',
            'receiver_name' => 'Nguyễn Văn A',
            'phone' => '0900000000',
            'address' => '1 Test · HCM, HCM 700000',
            'payment_method' => 'vietqr',
        ]);

        $res = $this->actingAs($admin)
            ->withHeader('X-Requested-With', 'XMLHttpRequest')
            ->patch(route('admin.orders.update', $order), [
                'status' => 'confirmed',
            ]);

        $res->assertNoContent();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'confirmed',
        ]);
    }
}

