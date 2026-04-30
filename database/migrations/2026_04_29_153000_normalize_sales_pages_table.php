<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales_pages', function (Blueprint $table): void {
            if (! Schema::hasColumn('sales_pages', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete()->after('id');
            }

            if (! Schema::hasColumn('sales_pages', 'product_name')) {
                $table->string('product_name')->nullable()->after('user_id');
            }

            if (! Schema::hasColumn('sales_pages', 'style_template')) {
                $table->string('style_template')->default('minimalist')->after('product_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('sales_pages', function (Blueprint $table): void {
            if (Schema::hasColumn('sales_pages', 'style_template')) {
                $table->dropColumn('style_template');
            }

            if (Schema::hasColumn('sales_pages', 'product_name')) {
                $table->dropColumn('product_name');
            }

            if (Schema::hasColumn('sales_pages', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }
        });
    }
};
