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
        Schema::create('generations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('prompt_id')->nullable()->constrained('prompts')->nullOnDelete();
            $table->text('custom_prompt')->nullable();
            $table->json('style_options')->nullable();
            $table->enum('platform', ['youtube', 'fiverr', 'upwork', 'instagram', 'generic'])->default('generic');
            $table->enum('status', ['pending', 'processing', 'completed', 'failed'])->default('pending');
            $table->json('images')->nullable(); // [{size: 'thumbnail', url: '', type: 'webp'}]
            $table->integer('cost_credits')->default(0);
            $table->string('job_id')->nullable();
            $table->json('generation_params')->nullable();
            $table->json('error_details')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            
            $table->index(['user_id', 'status']);
            $table->index(['status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('generations');
    }
};