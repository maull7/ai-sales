<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('funnel_pages', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('funnel_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('slug');
            $table->unsignedInteger('position')->default(1);
            $table->json('content')->nullable();
            $table->timestamps();

            $table->unique(['funnel_id', 'slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('funnel_pages');
    }
};
