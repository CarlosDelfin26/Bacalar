<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subpage_sections', function (Blueprint $table) {
            $table->id();
            $table->string('page_slug', 64);
            $table->string('section_slug', 64);
            $table->string('name', 120);
            $table->string('eyebrow', 120)->nullable();
            $table->string('title', 255)->nullable();
            $table->text('subtitle')->nullable();
            $table->jsonb('content')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['page_slug', 'section_slug']);
            $table->index(['page_slug', 'is_visible', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subpage_sections');
    }
};
