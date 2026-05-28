<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
        });

        $assign = function (string $name, string $slug): void {
            if (DB::table('categories')->where('slug', $slug)->exists()) {
                return;
            }
            $id = DB::table('categories')->where('name', $name)->whereNull('slug')->orderBy('id')->value('id');
            if ($id !== null) {
                DB::table('categories')->where('id', $id)->update(['slug' => $slug]);
            }
        };

        $assign('Bút', 'pens');
        $assign('Vở', 'notebooks');

        if (! DB::table('categories')->where('slug', 'gift-sets')->exists()) {
            $giftId = DB::table('categories')->where('name', 'Bộ quà tặng')->whereNull('slug')->orderBy('id')->value('id')
                ?? DB::table('categories')->where('name', 'Dụng cụ học tập')->whereNull('slug')->orderBy('id')->value('id');
            if ($giftId !== null) {
                DB::table('categories')->where('id', $giftId)->update(['slug' => 'gift-sets']);
            }
        }
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
