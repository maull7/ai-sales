<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('funnels', function (Blueprint $table): void {
            if (! Schema::hasColumn('funnels', 'product_name')) {
                $table->string('product_name')->nullable()->after('name');
            }

            if (! Schema::hasColumn('funnels', 'features')) {
                $table->json('features')->nullable()->after('product_name');
            }

            if (! Schema::hasColumn('funnels', 'style_template')) {
                $table->string('style_template')->default('minimalist')->after('description');
            }
        });
    }

    public function down(): void
    {
        Schema::table('funnels', function (Blueprint $table): void {
            if (Schema::hasColumn('funnels', 'features')) {
                $table->dropColumn('features');
            }

            if (Schema::hasColumn('funnels', 'product_name')) {
                $table->dropColumn('product_name');
            }

            if (Schema::hasColumn('funnels', 'style_template')) {
                $table->dropColumn('style_template');
            }
        });
    }
};
