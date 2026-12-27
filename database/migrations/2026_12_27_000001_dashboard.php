<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wallets', fn (Blueprint $t) => $t->boolean('demo')->default(false));
        Schema::table('invoices', fn (Blueprint $t) => $t->string('card_label', 50)->nullable());
        Schema::create('wallet_transfers', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained();
            foreach (['source', 'destination'] as $key) {
                $t->foreignId($key);
                $t->foreign(['user_id', $key])->references(['user_id', 'id'])->on('wallets');
            }
            $t->decimal('amount', 15, 2);
            $t->date('date');
            $t->index(['user_id', 'date']);
        });
        Schema::create('dashboard_preferences', function (Blueprint $t) {
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->boolean('demo');
            $t->boolean('hidden')->default(false);
            $t->boolean('alerts')->default(true);
            $t->timestamp('read_at')->nullable();
            $t->foreignId('preferred_plan')->nullable()->constrained('plans');
            $t->primary(['user_id', 'demo']);
        });
        Schema::create('saving_goals', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained();
            $t->boolean('demo');
            $t->string('name');
            $t->decimal('target', 15, 2);
            $t->decimal('saved', 15, 2)->default(0);
        });
        Schema::create('monthly_limits', function (Blueprint $t) {
            $t->foreignId('user_id')->constrained();
            $t->boolean('demo');
            $t->foreignId('category_id')->constrained();
            $t->date('month');
            $t->decimal('amount', 15, 2);
            $t->primary(['user_id', 'demo', 'category_id', 'month']);
        });
    }

    public function down(): void
    {
        foreach (['monthly_limits', 'saving_goals', 'dashboard_preferences', 'wallet_transfers'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('invoices', fn (Blueprint $t) => $t->dropColumn('card_label'));
        Schema::table('wallets', fn (Blueprint $t) => $t->dropColumn('demo'));
    }
};
