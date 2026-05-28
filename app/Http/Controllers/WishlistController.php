<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use App\Support\ShopWishlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function toggle(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $id = (int) $data['product_id'];

        if ($request->user() instanceof User) {
            /** @var User $user */
            $user = $request->user();

            $onList = $user->wishlistProducts()->where('product_id', $id)->exists();

            if ($onList) {
                $user->wishlistProducts()->detach($id);
                $message = 'Đã bỏ sản phẩm khỏi danh sách yêu thích.';
                $inWishlist = false;
            } else {
                Product::query()->where('status', true)->findOrFail($id);
                $user->wishlistProducts()->attach($id);
                $message = 'Đã thêm vào danh sách yêu thích.';
                $inWishlist = true;
            }

            ShopWishlist::syncSessionFromUser($user, $request);
        } else {
            $wishlist = $request->session()->get('wishlist', []);
            $onList = in_array($id, $wishlist, true);

            if ($onList) {
                $wishlist = array_values(array_diff($wishlist, [$id]));
                $request->session()->put('wishlist', $wishlist);
                $message = 'Đã bỏ sản phẩm khỏi danh sách yêu thích.';
                $inWishlist = false;
            } else {
                Product::query()->where('status', true)->findOrFail($id);
                $wishlist[] = $id;
                $request->session()->put('wishlist', $wishlist);
                $message = 'Đã thêm vào danh sách yêu thích.';
                $inWishlist = true;
            }
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'in_wishlist' => $inWishlist,
            ]);
        }

        return back()->with('status', $message);
    }
}
