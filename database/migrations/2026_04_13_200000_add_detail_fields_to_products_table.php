<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('badge_label', 64)->nullable()->after('image');
            $table->decimal('rating_average', 2, 1)->nullable()->after('badge_label');
            $table->unsignedInteger('reviews_count')->default(0)->after('rating_average');
            $table->json('highlights')->nullable()->after('reviews_count');
            $table->json('gallery')->nullable()->after('highlights');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['badge_label', 'rating_average', 'reviews_count', 'highlights', 'gallery']);
        });
    }
};
