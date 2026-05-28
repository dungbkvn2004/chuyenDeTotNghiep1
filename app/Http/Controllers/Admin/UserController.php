<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Log;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q')->trim();

        $users = User::query()
            ->when($q->isNotEmpty(), function ($query) use ($q) {
                $term = '%'.$q.'%';
                $query->where(function ($sub) use ($term) {
                    $sub->where('name', 'like', $term)->orWhere('email', 'like', $term);
                });
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $totalUsers = User::query()->count();
        $activeAdmins = User::query()->where('role', 'admin')->count();

        $now = now();
        $curStart = (clone $now)->subDays(7)->startOfDay();
        $prevStart = (clone $now)->subDays(14)->startOfDay();
        $prevEnd = (clone $now)->subDays(7)->startOfDay();

        $signupsCur7 = User::query()->where('created_at', '>=', $curStart)->count();
        $signupsPrev7 = User::query()->whereBetween('created_at', [$prevStart, $prevEnd])->count();
        $totalGrowthPct = $signupsPrev7 > 0 ? (($signupsCur7 - $signupsPrev7) / $signupsPrev7) * 100 : ($signupsCur7 > 0 ? 100 : 0);
        $totalGrowthLabel = ($totalGrowthPct >= 0 ? '+' : '').(string) round($totalGrowthPct, 0).'%';

        $newCustomerSignups = User::query()
            ->where('role', 'user')
            ->where('created_at', '>=', $curStart)
            ->count();

        $last7Daily = User::query()
            ->where('role', 'user')
            ->where('created_at', '>=', $curStart)
            ->get(['created_at'])
            ->groupBy(fn ($u) => optional($u->created_at)->format('Y-m-d'))
            ->map(fn ($g) => $g->count());
        $peakIn7 = (int) ($last7Daily->max() ?? 0);

        $monthsStart = (clone $now)->subMonths(11)->startOfMonth();
        $allRecent = User::query()
            ->where('created_at', '>=', $monthsStart)
            ->get(['created_at', 'role']);

        $byMonth = $allRecent
            ->groupBy(fn ($u) => optional($u->created_at)->format('Y-m'))
            ->map(fn ($g) => $g->count());

        $monthLabels = [];
        $monthCounts = [];
        for ($i = 0; $i < 12; $i++) {
            $m = (clone $monthsStart)->addMonths($i);
            $key = $m->format('Y-m');
            $monthLabels[] = $m->format('M');
            $monthCounts[] = (int) ($byMonth[$key] ?? 0);
        }
        $monthMax = max(1, ...$monthCounts);

        $customersCount = User::query()->where('role', 'user')->count();
        $adminsCount = $activeAdmins;
        $roleTotal = max(1, $customersCount + $adminsCount);
        $pctCustomers = (int) round(($customersCount / $roleTotal) * 100);
        $pctAdmins = 100 - $pctCustomers;

        $recentRoleMod = Log::query()
            ->where('action', 'like', '%vai trò%')
            ->where('created_at', '>=', $curStart)
            ->count();
        $recentPwReset = Log::query()
            ->where('action', 'like', '%Đăng nhập%')
            ->where('created_at', '>=', $curStart)
            ->count();
        $securityAlertCount = $recentRoleMod + $recentPwReset;

        if ($request->boolean('partial') && $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return view('admin.users._table', compact('users'));
        }

        return view('admin.users.index', compact(
            'users',
            'totalUsers',
            'activeAdmins',
            'totalGrowthLabel',
            'newCustomerSignups',
            'peakIn7',
            'monthLabels',
            'monthCounts',
            'monthMax',
            'pctCustomers',
            'pctAdmins',
            'securityAlertCount',
            'recentRoleMod',
            'recentPwReset',
        ));
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'string', Rule::in(['admin', 'user'])],
            'phone' => ['nullable', 'string', 'max:32'],
            'address' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:6', 'max:255'],
        ]);

        User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'password' => Hash::make($data['password']),
        ]);

        return redirect()->route('admin.users.index')->with('status', 'Đã tạo người dùng.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse|Response
    {
        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', 'string', Rule::in(['admin', 'user'])],
            'phone' => ['sometimes', 'nullable', 'string', 'max:32'],
            'address' => ['sometimes', 'nullable', 'string', 'max:255'],
            'password' => ['sometimes', 'nullable', 'string', 'min:6', 'max:255'],
        ]);

        $payload = [
            'role' => $data['role'],
        ];
        if (array_key_exists('name', $data)) {
            $payload['name'] = $data['name'];
        }
        if (array_key_exists('email', $data)) {
            $payload['email'] = $data['email'];
        }
        if (array_key_exists('phone', $data)) {
            $payload['phone'] = $data['phone'];
        }
        if (array_key_exists('address', $data)) {
            $payload['address'] = $data['address'];
        }
        if (! empty($data['password'] ?? null)) {
            $payload['password'] = Hash::make($data['password']);
        }

        $user->update($payload);

        if ($request->header('X-Requested-With') === 'XMLHttpRequest') {
            return response()->noContent();
        }

        return back()->with('status', 'Đã cập nhật role.');
    }

    public function destroy(Request $request, User $user): RedirectResponse|Response
    {
        if ((int) $user->id === (int) optional($request->user())->id) {
            return back()->with('status', 'Không thể xóa tài khoản đang đăng nhập.');
        }

        if (in_array($user->email, ['admin@vpp.local', 'user@vpp.local'], true)) {
            return back()->with('status', 'Không thể xóa tài khoản demo cố định.');
        }

        $user->delete();

        if ($request->header('X-Requested-With') === 'XMLHttpRequest') {
            return response()->noContent();
        }

        return back()->with('status', 'Đã xóa người dùng.');
    }
}
