<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('funnels', function (Blueprint $table) {
            $table->string('target_audience')->nullable()->after('description');
            $table->string('price')->nullable()->after('target_audience');
            $table->json('unique_selling_points')->nullable()->after('price');
        });
    }

    public function down(): void
    {
        Schema::table('funnels', function (Blueprint $table) {
            $table->dropColumn(['target_audience', 'price', 'unique_selling_points']);
        });
    }
};
