<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $this->article('Planejamento', 'Como organizar o orçamento do mês',
                'Um roteiro para juntar as contas, separar os compromissos e descobrir quanto ainda dá para gastar.',
                'Comece pelo que entrou',
                'Abra o extrato e marque as entradas do mês. Se você transferiu dinheiro de uma conta sua para outra, marque a movimentação como transferência. Assim, o mesmo dinheiro não aparece duas vezes na soma.',
                'Separe o que já tem destino',
                'Anote o aluguel, as contas da casa e as faturas que vencem antes do próximo pagamento. Risque o que já foi pago. Se uma compra entrou na fatura, evite somar a compra e a fatura como duas despesas diferentes.',
                'Faça uma revisão curta',
                'No fim da semana, compare os valores previstos com o extrato. Atualize o que mudou e veja quais despesas ainda precisam caber no saldo disponível.');
            $this->article('Metas', 'Uma meta de cada vez',
                'Transforme um plano distante em pequenas etapas que você consegue acompanhar.',
                'Dê um nome ao plano',
                'Trocar o computador é mais concreto do que guardar dinheiro. Pesquise quanto custa o modelo que você pretende comprar e inclua os acessórios necessários.',
                'Calcule o que falta',
                'Imagine que o conjunto custa R$ 3.000 e você já separou R$ 600. Restam R$ 2.400. Dividindo esse valor em doze partes iguais, cada etapa fica em R$ 200.',
                'Revise o prazo',
                'Se uma etapa ficou pesada, recalcule as próximas com o saldo que falta. Ajustar a data também é uma forma de manter a meta possível.');
            $this->article('Cartões', 'Fechamento e vencimento da fatura',
                'Entenda as duas datas que aparecem no aplicativo do cartão e o que conferir em cada uma.',
                'Fechamento',
                'É quando a emissora encerra a apuração das compras daquela fatura. Confira em qual ciclo cada lançamento apareceu, especialmente se a compra aconteceu perto do fechamento.',
                'Vencimento',
                'É a data limite indicada para o pagamento. Registre essa data no calendário e confira o valor da fatura fechada antes de agendar o pagamento.',
                'Parcelas futuras',
                'Uma parcela marcada como 2 de 5 ainda deixa três parcelas para os próximos ciclos. Anotar essas parcelas ajuda a enxergar os compromissos dos meses seguintes.');
            $this->article('Organização', 'Para onde foi o dinheiro da semana?',
                'Use o extrato para separar os gastos por categoria sem criar uma lista interminável.',
                'Escolha uma semana',
                'Pegue sete dias completos no extrato. Comece com poucas categorias, como alimentação, transporte, casa e lazer. Separe as transferências entre suas contas.',
                'Use o mesmo critério',
                'Um café com amigos pode entrar em alimentação ou lazer. Escolha o critério que responde à sua dúvida e repita a escolha quando esse gasto aparecer de novo.',
                'Compare semanas parecidas',
                'Antes de concluir que uma categoria aumentou, veja se houve um evento pontual, como uma compra grande de mercado. Uma anotação curta ajuda a lembrar o motivo depois.');
        });
    }

    private function article(string $topic, string $title, string $subtitle, string ...$blocks): void
    {
        $category = PostCategory::firstOrCreate(['slug' => Str::slug($topic)], ['title' => $topic]);
        Post::withTrashed()->firstOrCreate(['slug' => Str::slug($title)], [
            'post_category_id' => $category->id,
            'title' => $title,
            'subtitle' => $subtitle,
            'content' => collect(array_chunk($blocks, 2))->map(fn ($pair) => "## {$pair[0]}\n\n{$pair[1]}")->implode("\n\n"),
            'published_at' => now(),
            'status' => 'published',
        ]);
    }
}
