<?php

namespace App\Providers;

use App\Models\Cart;
use App\Support\ShopNavigation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['components.layouts.shop', 'components.shop.header'], function ($view) {
            $cartItemCount = 0;
            if (Auth::check()) {
                $cart = Cart::query()->where('user_id', Auth::id())->first();
                if ($cart) {
                    $cartItemCount = (int) $cart->items()->sum('quantity');
                }
            }

            $view->with([
                'shopNavLinks' => ShopNavigation::headerLinks(),
                'shopCartItemCount' => $cartItemCount,
            ]);
        });
    }
}
