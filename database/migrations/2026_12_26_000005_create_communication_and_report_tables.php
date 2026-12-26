<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mail_queue', function (Blueprint $table) {
            $table->id();
            $table->string('subject');
            $table->text('body');
            $table->string('from_email');
            $table->string('from_name')->nullable();
            $table->string('recipient_email');
            $table->string('recipient_name')->nullable();
            $table->timestamp('sent_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('report_access', function (Blueprint $table) {
            $table->id();
            $table->integer('users')->default(1);
            $table->integer('views')->default(1);
            $table->integer('pages')->default(1);
            $table->index('created_at');
            $table->timestamps();
        });

        Schema::create('report_online', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->index()->constrained()->nullOnDelete();
            $table->ipAddress('ip');
            $table->text('url');
            $table->text('agent')->nullable();
            $table->integer('pages')->default(1);
            $table->index('updated_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_online');
        Schema::dropIfExists('report_access');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('mail_queue');
    }
};
