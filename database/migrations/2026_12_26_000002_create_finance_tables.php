<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable();
            $table->string('name');
            $table->enum('type', ['income', 'expense']);
            $table->integer('sort_order')->default(0);
            $table->unique(['type', 'name']);
            $table->unique(['id', 'type']);
            $table->foreign(['parent_id', 'type'])->references(['id', 'type'])->on('categories');
            $table->timestamps();
        });

        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->string('name');
            $table->boolean('is_free')->default(false);
            $table->unique(['user_id', 'name']);
            $table->unique(['user_id', 'id']);
            $table->timestamps();
        });

        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('wallet_id');
            $table->foreignId('category_id');
            $table->foreignId('parent_id')->nullable();
            $table->string('description');
            $table->enum('type', ['income', 'expense']);
            $table->decimal('amount', 15, 2);
            $table->char('currency', 3)->default('BRL');
            $table->date('due_at');
            $table->enum('recurrence', ['single', 'fixed', 'installment'])->default('single');
            $table->string('period', 16)->default('month');
            $table->integer('installment_count')->nullable();
            $table->integer('installment_number')->nullable();
            $table->enum('status', ['unpaid', 'paid'])->default('unpaid');
            $table->index(['user_id', 'status', 'due_at']);
            $table->index(['wallet_id', 'due_at']);
            $table->index('category_id');
            $table->unique(['user_id', 'id']);
            $table->foreign(['user_id', 'wallet_id'])->references(['user_id', 'id'])->on('wallets');
            $table->foreign(['category_id', 'type'])->references(['id', 'type'])->on('categories');
            $table->foreign(['user_id', 'parent_id'])->references(['user_id', 'id'])->on('invoices');
            $table->timestamps();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE categories ADD CHECK (parent_id <> id)");
            DB::statement("ALTER TABLE invoices ADD CHECK (amount > 0 AND (parent_id IS NULL OR parent_id <> id)
                AND ((recurrence = 'installment' AND installment_count IS NOT NULL
                    AND installment_number IS NOT NULL AND installment_number BETWEEN 1 AND installment_count)
                OR (recurrence <> 'installment' AND installment_count IS NULL AND installment_number IS NULL)))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('wallets');
        Schema::dropIfExists('categories');
    }
};
