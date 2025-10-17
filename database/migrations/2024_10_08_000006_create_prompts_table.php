<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('prompts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('language', 5)->default('en');
            $table->text('template_text');
            $table->string('category')->nullable();
            $table->json('default_style')->nullable();
            $table->string('thumbnail_preview')->nullable();
            $table->enum('platform', ['youtube', 'fiverr', 'upwork', 'instagram', 'generic'])->default('generic');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('public')->default(true);
            $table->boolean('featured')->default(false);
            $table->integer('usage_count')->default(0);
            $table->json('tags')->nullable();
            $table->timestamps();
            
            $table->index(['category', 'public']);
            $table->index(['platform', 'public']);
            $table->index('featured');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prompts');
    }
};