<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Database\Seeders\FinanceSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use DatabaseTransactions;

    public function test_dashboard_records_paid_entries_and_protects_wallets(): void
    {
        $this->withoutVite();
        $this->artisan('migrate')->assertSuccessful();
        $this->seed(FinanceSeeder::class);
        [$owner, $other] = User::factory()->count(2)->create();
        $entry = [
            'description' => 'Teste',
            'amount' => '150.20',
            'type' => 'income',
            'category_id' => Category::where('type', 'income')->firstOrFail()->id,
            'due_at' => today()->toDateString(),
        ];
        $this->actingAs($owner)->post('/app/movimentacoes', $entry)->assertRedirect('/app');
        $entry['wallet_id'] = $owner->wallets()->sole()->id;
        $entry['type'] = 'expense';
        $this->post('/app/movimentacoes', $entry)->assertSessionHasErrors('category_id');
        $entry['category_id'] = Category::where('type', 'expense')->firstOrFail()->id;
        $entry['amount'] = '10.99';
        $this->post('/app/movimentacoes', $entry)->assertRedirect('/app');
        $this->get('/app')->assertInertia(fn (Assert $page) => $page->component('App/App')
            ->has('activities.data', 2)->has('month', 2)
            ->where('totals.income', fn ($v) => (float) $v === 150.2)
            ->where('totals.expense', fn ($v) => (float) $v === 10.99));
        $this->actingAs($other)->post('/app/movimentacoes', $entry)->assertSessionHasErrors('wallet_id');
        $this->get('/app')->assertInertia(fn (Assert $page) => $page->has('activities.data', 0)->has('month', 0));
    }

    public function test_transfers_goals_limits_and_profile(): void
    {
        $this->withoutVite();
        $this->artisan('migrate')->assertSuccessful();
        $this->seed(FinanceSeeder::class);
        $user = User::factory()->create();
        $this->actingAs($user);
        $post = fn ($action, $fields) => $this->post('/app/movimentacoes', ['action' => $action] + $fields);
        foreach (['Poupança', 'Corrente'] as $name) {
            $post('wallet', compact('name'))->assertSessionHasNoErrors();
        }
        [$a,$b] = $user->wallets()->pluck('id');
        $transfer = ['source' => $a, 'destination' => $b, 'amount' => '12.34', 'date' => today()->toDateString()];
        $post('transfer', ['destination' => $a] + $transfer)->assertSessionHasErrors('destination');
        $post('transfer', $transfer)->assertSessionHasNoErrors();
        $post('goal', ['name' => 'Viagem', 'target' => '500'])->assertSessionHasNoErrors();
        $id = DB::table('saving_goals')->where('user_id', $user->id)->value('id');
        $post('deposit', ['id' => $id, 'amount' => '50'])->assertSessionHasNoErrors();
        $post('limit', ['category_id' => Category::where('type', 'expense')->firstOrFail()->id, 'amount' => '120'])->assertSessionHasNoErrors();
        $post('profile', ['name' => 'Carlos'])->assertSessionHasNoErrors();
        $this->get('/app')->assertInertia(fn (Assert $p) => $p->where('name', 'Carlos')->has('transfers', 1)
            ->has('limits', 1)->where('goals.0.saved', fn ($v) => (float) $v === 50.0)
            ->where("balances.$a", -12.34)->where("balances.$b", 12.34)->has('activities.data', 0));
    }

    public function test_demo_dashboard_is_isolated_and_tracks_expenses(): void
    {
        $this->withoutVite();
        $this->artisan('migrate')->assertSuccessful();
        $this->seed(FinanceSeeder::class);
        $this->actingAs(User::factory()->create());
        $post = fn ($action, $fields = []) => $this->post('/app/movimentacoes', ['demo' => true, 'action' => $action] + $fields);
        $post('demo')->assertRedirect();
        $post('demo')->assertRedirect();
        $this->get('/app')->assertInertia(fn (Assert $p) => $p->has('wallets', 0)->has('activities.data', 0)->has('goals', 0));
        $url = '/app?demo=1';
        $this->get($url)->assertInertia(fn (Assert $p) => $p->has('wallets', 2)->has('activities.data', 8)->has('cards', 2)->has('goals', 1)->has('bills', 3)
            ->where('balances', fn ($v) => collect($v)->sum() == 2600));
        $id = auth()->user()->invoices()->where('description', 'Energia elétrica')->sole()->id;
        $this->post('/app/movimentacoes', ['action' => 'pay', 'id' => $id])->assertNotFound();
        $post('read')->assertRedirect();
        $post('pay', ['id' => $id])->assertRedirect();
        $post('settings', ['hidden' => true, 'alerts' => false])->assertRedirect();
        $this->get($url)->assertInertia(fn (Assert $p) => $p->has('bills', 2)->has('alerts', 0)->where('preferences.hidden', true)
            ->where('balances',fn ($v) => collect($v)->sum() == 2420));
    }
}
