<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('credit_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->string('brand', 32);
            $table->char('last_digits', 4);
            $table->string('provider_token')->unique();
            $table->string('status', 24)->default('active');
            $table->unique(['user_id', 'id']);
            $table->timestamps();
        });

        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('period', 16);
            $table->string('period_label', 32);
            $table->decimal('price', 15, 2);
            $table->enum('status', ['active', 'inactive']);
            $table->unique(['name', 'period']);
            $table->timestamps();
        });

        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('plan_id')->index()->constrained();
            $table->foreignId('credit_card_id')->nullable();
            $table->string('status', 24)->default('active');
            $table->string('payment_status', 24)->default('active');
            $table->date('started_at');
            $table->smallInteger('due_day');
            $table->date('next_due_at')->nullable();
            $table->date('last_charge_at')->nullable();
            $table->unique(['user_id', 'id']);
            $table->index(['status', 'next_due_at']);
            $table->foreign(['user_id', 'credit_card_id'])->references(['user_id', 'id'])->on('credit_cards');
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('credit_card_id')->nullable();
            $table->foreignId('subscription_id')->nullable();
            $table->string('transaction_id')->nullable()->unique();
            $table->decimal('amount', 15, 2);
            $table->string('status', 24);
            $table->index(['user_id', 'status']);
            $table->foreign(['user_id', 'credit_card_id'])->references(['user_id', 'id'])->on('credit_cards');
            $table->foreign(['user_id', 'subscription_id'])->references(['user_id', 'id'])->on('subscriptions');
            $table->timestamps();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE credit_cards ADD CHECK (last_digits ~ '^[0-9]{4}$')");
            DB::statement("ALTER TABLE plans ADD CHECK (price >= 0)");
            DB::statement("ALTER TABLE subscriptions ADD CHECK (due_day BETWEEN 1 AND 31)");
            DB::statement("ALTER TABLE orders ADD CHECK (amount >= 0)");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
        Schema::dropIfExists('subscriptions');
        Schema::dropIfExists('plans');
        Schema::dropIfExists('credit_cards');
    }
};
