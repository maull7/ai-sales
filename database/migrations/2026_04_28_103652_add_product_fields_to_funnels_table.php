<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('funnels', function (Blueprint $table): void {
            $table->string('product_name')->nullable()->after('name');
            $table->json('features')->nullable()->after('product_name');
        });
    }

    public function down(): void
    {
        Schema::table('funnels', function (Blueprint $table): void {
            $table->dropColumn(['product_name', 'features']);
        });
    }
};
