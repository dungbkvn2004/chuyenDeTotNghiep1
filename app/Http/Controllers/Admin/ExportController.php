<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function orders(Request $request): StreamedResponse
    {
        $filename = 'orders_'.now()->format('Y-m-d_His').'.csv';

        $query = Order::query()->with('user')->orderByDesc('id');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->string('q')->trim()->isNotEmpty()) {
            $raw = (string) $request->string('q')->trim();
            $term = '%'.$raw.'%';
            $query->where(function ($q) use ($term, $raw) {
                if (ctype_digit($raw)) {
                    $q->where('id', (int) $raw);
                }
                $q->orWhere('receiver_name', 'like', $term)
                    ->orWhere('phone', 'like', $term)
                    ->orWhere('address', 'like', $term)
                    ->orWhereHas('user', function ($uq) use ($term) {
                        $uq->where('name', 'like', $term)->orWhere('email', 'like', $term);
                    });
            });
        }

        return $this->streamCsv($filename, [
            'id',
            'user_email',
            'status',
            'total_price',
            'receiver_name',
            'phone',
            'address',
            'created_at',
        ], function () use ($query) {
            foreach ($query->cursor() as $o) {
                yield [
                    $o->id,
                    $o->user?->email ?? '',
                    $o->status,
                    (string) $o->total_price,
                    $o->receiver_name,
                    $o->phone,
                    str_replace(["\r", "\n", '"'], [' ', ' ', '""'], (string) $o->address),
                    $o->created_at?->toIso8601String() ?? '',
                ];
            }
        });
    }

    public function categories(Request $request): StreamedResponse
    {
        $filename = 'categories_'.now()->format('Y-m-d_His').'.csv';

        $query = Category::query()->orderByDesc('id');

        if ($request->string('q')->trim()->isNotEmpty()) {
            $term = '%'.$request->string('q')->trim().'%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)->orWhere('description', 'like', $term);
            });
        }

        return $this->streamCsv($filename, ['id', 'name', 'description', 'created_at'], function () use ($query) {
            foreach ($query->cursor() as $c) {
                yield [
                    $c->id,
                    str_replace(["\r", "\n", '"'], [' ', ' ', '""'], (string) $c->name),
                    str_replace(["\r", "\n", '"'], [' ', ' ', '""'], (string) ($c->description ?? '')),
                    $c->created_at?->toIso8601String() ?? '',
                ];
            }
        });
    }

    public function users(Request $request): StreamedResponse
    {
        $filename = 'users_'.now()->format('Y-m-d_His').'.csv';

        $query = User::query()->orderByDesc('id');

        if ($request->string('q')->trim()->isNotEmpty()) {
            $term = '%'.$request->string('q')->trim().'%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)->orWhere('email', 'like', $term);
            });
        }

        return $this->streamCsv($filename, [
            'id',
            'name',
            'email',
            'role',
            'phone',
            'address',
            'created_at',
        ], function () use ($query) {
            foreach ($query->cursor() as $u) {
                yield [
                    $u->id,
                    str_replace(["\r", "\n", '"'], [' ', ' ', '""'], (string) $u->name),
                    $u->email,
                    $u->role,
                    (string) ($u->phone ?? ''),
                    str_replace(["\r", "\n", '"'], [' ', ' ', '""'], (string) ($u->address ?? '')),
                    $u->created_at?->toIso8601String() ?? '',
                ];
            }
        });
    }

    /**
     * @param  callable(): iterable<array<int, string|int|float>>  $rowGenerator
     */
    private function streamCsv(string $filename, array $headers, callable $rowGenerator): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rowGenerator) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $headers);
            foreach ($rowGenerator() as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
