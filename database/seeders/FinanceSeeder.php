<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FinanceSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $now = now();
            $categories = [
                'income' => ['Salário', 'Investimento', 'Empréstimo', 'Outras receitas'],
                'expense' => ['Alimentação', 'Aluguel', 'Compras', 'Educação', 'Entretenimento',
                    'Impostos e taxas', 'Saúde', 'Serviços', 'Viagem', 'Outras despesas'],
            ];

            foreach ($categories as $type => $names) {
                foreach ($names as $position => $name) {
                    DB::table('categories')->insertOrIgnore([
                        'name' => $name,
                        'type' => $type,
                        'sort_order' => $position,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }

            foreach ([
                ['PRO', '1month', 'mês', '5.00', 'active'],
                ['PRO', '1year', 'ano', '50.00', 'active'],
                ['EXPERT', '1month', 'mês', '75.00', 'inactive'],
            ] as [$name, $period, $label, $price, $status]) {
                DB::table('plans')->insertOrIgnore([
                    'name' => $name,
                    'period' => $period,
                    'period_label' => $label,
                    'price' => $price,
                    'status' => $status,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        });
    }
}
