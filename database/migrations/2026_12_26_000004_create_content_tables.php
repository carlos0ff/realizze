<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('post_categories', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('cover')->nullable();
            $table->string('type', 50)->default('post');
            $table->timestamps();
        });

        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('author_id')->nullable()->index()->constrained('users')->nullOnDelete();
            $table->foreignId('post_category_id')->nullable()->index()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('subtitle')->nullable();
            $table->text('content');
            $table->string('cover')->nullable();
            $table->string('video')->nullable();
            $table->bigInteger('views')->default(0);
            $table->string('status', 20)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->index(['status', 'published_at']);
            $table->softDeletes();
            if (Schema::getConnection()->getDriverName() === 'pgsql') {
                $table->fullText(['title', 'subtitle'])->language('portuguese');
            }
            $table->timestamps();
        });

        Schema::create('faq_channels', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('faq_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faq_channel_id')->constrained()->cascadeOnDelete();
            $table->string('question');
            $table->text('response');
            $table->integer('sort_order')->default(0);
            $table->index(['faq_channel_id', 'sort_order']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faq_questions');
        Schema::dropIfExists('faq_channels');
        Schema::dropIfExists('posts');
        Schema::dropIfExists('post_categories');
    }
};
