<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\User;
use Database\Seeders\FinanceSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class FinanceSchemaTest extends TestCase
{
    use DatabaseTransactions;

    public function test_reference_data_can_be_loaded_twice(): void
    {
        $this->seed(FinanceSeeder::class);
        $this->seed(FinanceSeeder::class);
        $this->assertDatabaseCount('categories', 14);
        $this->assertDatabaseCount('plans', 3);
        $this->assertFalse(Schema::hasColumn('credit_cards', 'cvv'));
    }

    public static function providers(): array
    {
        return [['google_id'], ['facebook_id']];
    }

    #[DataProvider('providers')]
    public function test_social_ids_are_optional_unique_and_hidden(string $column): void
    {
        [$a, $b] = User::factory()->count(2)->create();
        $a->{$column} = '0012345678901234567890123';
        $a->save();
        $this->assertSame($a->{$column}, $a->fresh()->{$column});
        $this->assertArrayNotHasKey($column, $a->toArray());
        $this->expectException(QueryException::class);
        $b->{$column} = $a->{$column};
        $b->save();
    }

    public function test_invoice_must_belong_to_the_wallet_owner(): void
    {
        [$owner, $other] = User::factory()->count(2)->create();
        $wallet = DB::table('wallets')->insertGetId(['user_id' => $owner->id, 'name' => 'Principal']);
        $category = DB::table('categories')->insertGetId(['type' => 'expense', 'name' => 'Teste']);
        $data = [
            'user_id' => $owner->id, 'wallet_id' => $wallet, 'category_id' => $category,
            'description' => 'Teste', 'type' => 'expense', 'amount' => '19.90', 'due_at' => '2026-12-01',
        ];
        $invoice = Invoice::findOrFail(DB::table('invoices')->insertGetId($data));
        $this->assertSame('19.90', $invoice->amount);
        $this->assertTrue($invoice->wallet->user->is($owner));
        $this->assertSame($category, $invoice->category->id);

        $this->expectException(QueryException::class);
        DB::table('invoices')->insert(['user_id' => $other->id] + $data);
    }

    public function test_an_order_cannot_use_another_users_card(): void
    {
        [$owner, $other] = User::factory()->count(2)->create();
        $card = DB::table('credit_cards')->insertGetId([
            'user_id' => $owner->id, 'brand' => 'test', 'last_digits' => '0123', 'provider_token' => 'test-card',
        ]);
        $this->expectException(QueryException::class);
        DB::table('orders')->insert([
            'user_id' => $other->id, 'credit_card_id' => $card, 'amount' => '10.00', 'status' => 'pending',
        ]);
    }
}
