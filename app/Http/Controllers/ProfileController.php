<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $tab = $request->string('tab')->toString();
        if (! in_array($tab, ['info', 'wishlist'], true)) {
            $tab = 'info';
        }

        $wishlistProducts = collect();
        if ($tab === 'wishlist') {
            $wishlistProducts = $request->user()
                ->wishlistProducts()
                ->with('category')
                ->orderByPivot('created_at', 'desc')
                ->get();
        }

        return view('shop.profile.edit', [
            'user' => $request->user(),
            'tab' => $tab,
            'wishlistProducts' => $wishlistProducts,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'Đã cập nhật hồ sơ.');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
