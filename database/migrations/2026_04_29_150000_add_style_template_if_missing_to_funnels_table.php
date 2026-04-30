<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('funnels', 'style_template')) {
            Schema::table('funnels', function (Blueprint $table): void {
                $table->string('style_template')->default('minimalist')->after('description');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('funnels', 'style_template')) {
            Schema::table('funnels', function (Blueprint $table): void {
                $table->dropColumn('style_template');
            });
        }
    }
};
