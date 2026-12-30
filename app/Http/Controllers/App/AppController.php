<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Invoice;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class AppController extends Controller
{
    private function scope(Request $request): array
    {
        return ['user_id' => $request->user()->id, 'demo' => $request->boolean('demo', $request->isMethod('GET'))];
    }

    private function entries(Request $request)
    {
        return $request->user()->invoices()->where('currency', 'BRL')
            ->whereIn('wallet_id', DB::table('wallets')->where($this->scope($request))->select('id'));
    }

    public function home(Request $request)
    {
        $request->validate(['period' => 'sometimes|date_format:Y-m', 'search' => 'nullable|string|max:100']);
        $scope = $this->scope($request);
        $user = $request->user();
        $entries = $this->entries($request);
        $period = $request->input('period');
        if ($scope['demo'] && ! $period) {
            $period = (clone $entries)->where('status', 'paid')->latest('due_at')->first()?->due_at->format('Y-m');
        }
        $start = now()->parse(($period ?? today()->format('Y-m')).'-01');
        $range = [$start->toDateString(), $start->copy()->endOfMonth()->toDateString()];
        $paid = (clone $entries)->where('status', 'paid')->where('due_at', '<=', $range[1]);
        $monthly = (clone $paid)->whereBetween('due_at', $range);
        $totals = (clone $monthly)->selectRaw('type, sum(amount) as total')->groupBy('type')->pluck('total', 'type');
        $month = (clone $monthly)->selectRaw('type,due_at,sum(amount) as total')->groupBy('type', 'due_at')->get();
        $wallets = DB::table('wallets')->where($scope)->orderBy('id')->get(['id', 'name']);
        $transfers = DB::table('wallet_transfers')->where('user_id', $user->id)->whereIn('source', $wallets->pluck('id'))->where('date', '<=', $range[1]);
        $balances = (clone $paid)->selectRaw("wallet_id,sum(case when type='income' then amount else -amount end) as balance")->groupBy('wallet_id')->pluck('balance', 'wallet_id');
        foreach (['destination' => 1, 'source' => -1] as $key => $sign) {
            foreach ((clone $transfers)->selectRaw("$key,sum(amount) as total")->groupBy($key)->pluck('total', $key) as $id => $amount) {
                $balances[$id] = round(($balances[$id] ?? 0) + $sign * $amount, 2);
            }
        }
        $present = fn (Invoice $i) => [
            'id' => $i->id, 'description' => $i->description, 'type' => $i->type, 'amount' => $i->amount,
            'date' => $i->due_at->format('d/m/Y'), 'due_at' => $i->due_at->toDateString(),
            'category' => $i->category->name, 'category_id' => $i->category_id, 'wallet' => $i->wallet->name,
            'wallet_id' => $i->wallet_id, 'status' => $i->status, 'card_label' => $i->card_label,
        ];
        $relations = ['wallet:id,name', 'category:id,name'];
        $prefs = DB::table('dashboard_preferences')->where($scope)->first();
        if ($prefs?->layout) {
            $prefs->layout = json_decode($prefs->layout, true, flags: JSON_THROW_ON_ERROR);
        }
        $pending = (clone $entries)->where('status', 'unpaid')->where('type', 'expense');
        $alerts = (clone $pending)->whereNull('alert_dismissed_at')->where('due_at', '<=', today()->addDays(7))
            ->with('category:id,name')->get()->map(function (Invoice $i) use ($prefs) {
                $start = $i->due_at->copy()->subDays(7);
                $issued = $start->max($i->updated_at ?? $start);

                return [
                    'id' => $i->id, 'title' => $i->description, 'date' => $i->due_at->format('d/m/Y'),
                    'period' => $i->due_at->format('Y-m'), 'due' => $i->due_at->toDateString(),
                    'category' => $i->category->name, 'card' => $i->card_label,
                    'issued' => $issued->toDateTimeString(),
                    'unread' => ! $prefs?->read_at || $issued->gt($prefs->read_at),
                ];
            })->sortByDesc('issued')->values();

        return Inertia::render('App/App', [
            'name' => $user->name, 'email' => $user->email, 'today' => today()->toDateString(),
            'demo' => $scope['demo'], 'period' => $start->format('Y-m'), 'search' => $request->input('search', ''),
            'totals' => $totals, 'balances' => $balances,
            'month' => $month->map(fn ($i) => ['day' => $i->due_at->day, 'type' => $i->type, 'total' => $i->total]),
            'activities' => $monthly->with($relations)->when($request->filled('search'), fn ($q) => $q->whereLike('description', '%'.$request->input('search').'%'))
                ->latest('due_at')->latest('id')->paginate(15)->withQueryString()->through($present),
            'wallets' => $wallets, 'categories' => Category::orderBy('sort_order')->get(['id', 'type', 'name']),
            'bills' => $pending->with($relations)->whereBetween('due_at', $range)->orderBy('due_at')->get()->map($present),
            'cards' => (clone $entries)->with($relations)->whereBetween('due_at', $range)->whereNotNull('card_label')->orderBy('due_at')->get()->map($present),
            'spending' => $entries->where('type', 'expense')->whereBetween('due_at', $range)->selectRaw('category_id,sum(amount) as total')->groupBy('category_id')->pluck('total', 'category_id'),
            'limits' => DB::table('monthly_limits')->where($scope)->where('month', $range[0])->pluck('amount', 'category_id'),
            'goals' => DB::table('saving_goals')->where($scope)->orderBy('id')->get(),
            'transfers' => $transfers->whereBetween('date', $range)->latest('date')->get(),
            'preferences' => $prefs, 'alerts' => ($prefs->alerts ?? true) ? $alerts : [],
            'plans' => Plan::available(),
            'comparePlan' => $request->integer('compare') ?: null,
            'plan' => DB::table('subscriptions')->join('plans', 'plans.id', '=', 'subscriptions.plan_id')->where('subscriptions.user_id', $user->id)
                ->where('subscriptions.status', 'active')->latest('subscriptions.started_at')->first(['plans.name', 'plans.price', 'plans.period_label', 'subscriptions.next_due_at', 'subscriptions.payment_status']),
        ]);
    }

    public function store(Request $request)
    {
        $scope = $this->scope($request);
        $user = $request->user();
        $wallet = Rule::exists('wallets', 'id')->where(fn ($query) => $query->where($scope));
        $money = 'required|numeric|decimal:0,2|gt:0|max:9999999999999.99';
        $expense = Rule::exists('categories', 'id')->where('type', 'expense');
        $action = $request->input('action', 'entry');
        $request->validate(['period' => 'nullable|date_format:Y-m', 'action' => 'sometimes|string']);
        $period = $request->input('period') ?: today()->format('Y-m');
        DB::transaction(function () use ($request, $scope, $user, $wallet, $money, $expense, $action, $period) {
            DB::table('users')->where('id', $user->id)->lockForUpdate()->first();
            $entries = $this->entries($request);
            $id = $request->integer('id');
            $prefs = DB::table('dashboard_preferences');
            switch ($action) {
                case 'layout':
                    $layout = $request->validate([
                        'cards' => 'present|array|list|max:6',
                        'cards.*' => 'string|distinct|in:bills,wallets,cards,spending,goals,limits',
                        'chart' => 'required|boolean',
                        'recent' => 'required|boolean',
                        'compact' => 'required|boolean',
                    ]);
                    $prefs->updateOrInsert($scope, ['layout' => json_encode($layout, JSON_THROW_ON_ERROR)]);
                    break;
                case 'demo':
                    abort_unless($scope['demo'], 422);
                    $this->examples($request);
                    break;
                case 'profile':
                    abort_if($scope['demo'], 403);
                    $user->update($request->validate(['name' => 'required|string|max:100']));
                    break;
                case 'settings':
                    $prefs->updateOrInsert($scope, $request->validate(['hidden' => 'required|boolean', 'alerts' => 'required|boolean']));
                    break;
                case 'read':
                    $prefs->updateOrInsert($scope, ['read_at' => now()]);
                    break;
                case 'dismiss':
                    $invoice = $entries->where('type', 'expense')->where('status', 'unpaid')
                        ->where('due_at', '<=', today()->addDays(7))->findOrFail($id);
                    DB::table('invoices')->where('id', $invoice->id)->update(['alert_dismissed_at' => now()]);
                    break;
                case 'plan':
                    $prefs->updateOrInsert($scope, $request->validate(['preferred_plan' => ['present', 'nullable', 'integer', Rule::exists('plans', 'id')->where('status', 'active')]]));
                    break;
                case 'wallet':
                    $data = $request->validate(['name' => ['required', 'string', 'max:60', Rule::unique('wallets')->where('user_id', $user->id)]]);
                    DB::table('wallets')->insert($scope + $data + ['created_at' => now(), 'updated_at' => now()]);
                    break;
                case 'transfer':
                    $data = $request->validate(['source' => ['required', 'integer', $wallet], 'destination' => ['required', 'integer', $wallet, 'different:source'], 'amount' => $money, 'date' => 'required|date_format:Y-m-d|before_or_equal:today']);
                    DB::table('wallet_transfers')->insert(['user_id' => $user->id] + $data);
                    break;
                case 'limit':
                    $data = $request->validate(['category_id' => ['required', 'integer', $expense], 'amount' => $money]);
                    DB::table('monthly_limits')->updateOrInsert($scope + ['month' => $period.'-01', 'category_id' => $data['category_id']], ['amount' => $data['amount']]);
                    break;
                case 'goal':
                    DB::table('saving_goals')->insert($scope + $request->validate(['name' => 'required|string|max:80', 'target' => $money]));
                    break;
                case 'deposit':
                    $goal = DB::table('saving_goals')->where($scope)->where('id', $id);
                    $goal->firstOrFail();
                    $amount = $request->validate(['amount' => $money])['amount'];
                    $goal->increment('saved', $amount);
                    break;
                case 'pay':
                    $entries->where('status', 'unpaid')->where('type', 'expense')->findOrFail($id)->forceFill(['status' => 'paid'])->save();
                    break;
                case 'delete':
                    $entries->where('recurrence', 'single')->whereNull('parent_id')->findOrFail($id)->delete();
                    break;
                case 'entry':
                    $pending = $request->input('status') === 'unpaid';
                    $data = $request->validate([
                        'type' => $pending ? 'required|in:expense' : 'required|in:expense,income',
                        'status' => 'sometimes|in:paid,unpaid', 'description' => 'required|string|max:255', 'amount' => $money,
                        'card_label' => 'nullable|string|max:50|prohibited_if:type,income',
                        'due_at' => 'required|date_format:Y-m-d'.($pending ? '' : '|before_or_equal:today'),
                        'category_id' => ['required', 'integer', Rule::exists('categories', 'id')->where('type', $request->string('type')->toString())],
                        'wallet_id' => [Rule::requiredIf(DB::table('wallets')->where($scope)->exists()), 'nullable', 'integer', $wallet],
                    ]);
                    $data['wallet_id'] ??= DB::table('wallets')->insertGetId($scope + ['name' => $scope['demo'] ? 'Principal • Exemplo' : 'Principal', 'is_free' => true, 'created_at' => now(), 'updated_at' => now()]);
                    $item = $id ? $entries->where('recurrence', 'single')->whereNull('parent_id')->findOrFail($id) : new Invoice;
                    $user->invoices()->save($item->forceFill($data + ['status' => 'paid', 'alert_dismissed_at' => null]));
                    break;
                default: abort(422);
            }
        });

        if (in_array($action, ['demo', 'dismiss', 'layout'], true)) {
            return back();
        }

        return to_route('app.home', ['demo' => (int) $scope['demo'], 'period' => $request->input('period')]);
    }

    private function examples(Request $request): void
    {
        $scope = $this->scope($request);
        if (DB::table('wallets')->where($scope)->exists()) {
            return;
        }
        $wallets = [];
        foreach (['Corrente', 'Reserva'] as $label) {
            $name = $label.' • Exemplo';
            while (DB::table('wallets')->where('user_id', $scope['user_id'])->where('name', $name)->exists()) {
                $name = $label.' • Exemplo '.str()->random(4);
            }
            $wallets[] = DB::table('wallets')->insertGetId($scope + ['name' => $name, 'created_at' => now(), 'updated_at' => now()]);
        }
        $categories = Category::where('type', 'expense')->pluck('id', 'name');
        $salary = Category::where('type', 'income')->orderBy('sort_order')->firstOrFail();
        $rows = [
            ['Salário', 5800, null, 0], ['Aluguel', 1600, 'Aluguel', 1], ['Supermercado', 720, 'Alimentação', 3],
            ['Internet', 120, 'Serviços', 5], ['Restaurante', 240, 'Alimentação', 7], ['Farmácia', 180, 'Saúde', 10],
            ['Cinema', 60, 'Entretenimento', 12], ['Curso de inglês', 280, 'Educação', 15],
        ];
        $add = function ($label, $amount, $category, $date, $card = null, $status = 'paid') use ($wallets, $categories, $salary, $scope) {
            DB::table('invoices')->insert(['user_id' => $scope['user_id'], 'wallet_id' => $wallets[0], 'category_id' => $category ? $categories[$category] : $salary->id,
                'type' => $category ? 'expense' : 'income', 'description' => $label, 'amount' => $amount, 'due_at' => $date,
                'card_label' => $card, 'status' => $status, 'created_at' => now(), 'updated_at' => now()]);
        };
        foreach ($rows as [$label,$value,$category,$offset]) {
            $add($label, $value, $category, today()->subDays($offset)->max(today()->startOfMonth()));
        }
        $add('Energia elétrica', 180, 'Serviços', today()->addDays(2)->min(today()->endOfMonth()), null, 'unpaid');
        foreach (array_unique([today()->format('Y-m'), today()->format('Y').'-06']) as $period) {
            $add('Mercado', 125, 'Alimentação', $period.'-28', 'Cartão virtual', 'unpaid');
            $add('Streaming', 39.90, 'Entretenimento', $period.'-28', 'Cartão virtual', 'unpaid');
        }
        DB::table('wallet_transfers')->insert(['user_id' => $scope['user_id'], 'source' => $wallets[0], 'destination' => $wallets[1], 'amount' => 500, 'date' => today()]);
        DB::table('saving_goals')->insert($scope + ['name' => 'Reserva de emergência', 'target' => 5000, 'saved' => 3500]);
        foreach (['Alimentação' => 1200, 'Serviços' => 400, 'Saúde' => 250] as $category => $amount) {
            DB::table('monthly_limits')->insert($scope + ['category_id' => $categories[$category], 'month' => today()->startOfMonth(), 'amount' => $amount]);
        }
    }
}
