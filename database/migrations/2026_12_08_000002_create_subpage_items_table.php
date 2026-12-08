<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subpage_items', function (Blueprint $table) {
            $table->id();
            $table->string('page_slug', 64);
            $table->string('collection_key', 64);
            $table->string('slug', 120);
            $table->string('title', 255);
            $table->string('subtitle', 255)->nullable();
            $table->string('category', 120)->nullable();
            $table->text('description')->nullable();
            $table->string('image_path', 500)->nullable();
            $table->string('link_url', 500)->nullable();
            $table->jsonb('meta')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['page_slug', 'collection_key', 'is_active', 'sort_order'], 'subpage_items_lookup_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subpage_items');
    }
};
