<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowRight, MessagesSquare, Plus } from 'lucide-vue-next';
import { planos, recursos } from '@/wayfinder/routes/web';

const questions = [
    {
        title: 'Preciso conectar minha conta bancária?',
        answer: 'Não. No Realizze, você registra o que entra e sai da conta. Basta informar o saldo inicial e anotar as movimentações, sem compartilhar sua senha bancária.',
    },
    {
        title: 'Como registro uma despesa?',
        answer: 'Em Movimentações, selecione Despesa. Informe o valor, a data e a conta usada. Escolha uma categoria, como Alimentação ou Transporte, e confirme.',
    },
    {
        title: 'Onde confiro o valor da minha fatura?',
        answer: 'Em Faturas dos cartões, escolha o cartão para ver as compras que você registrou e o total da fatura.',
    },
    {
        title: 'Como vejo quais contas vencem esta semana?',
        answer: 'Abra Contas a pagar e selecione os dias destacados no calendário para conferir cada vencimento. Quando pagar uma conta, marque-a como paga.',
    },
    {
        title: 'Posso usar a mesma conta no celular e no computador?',
        answer: 'Sim. Acesse o Realizze pelo navegador com o mesmo e-mail nos dois dispositivos. Assim, você pode anotar uma compra no celular e conferir o resumo do mês no computador.',
    },
    {
        title: 'Posso testar o Realizze antes de assinar?',
        answer: 'Sim. Você tem 7 dias grátis para experimentar o Realizze. Consulte os planos para comparar os preços e os períodos de assinatura.',
        link: planos(),
    },
];
</script>

<template>
    <section id="perguntas-frequentes" aria-labelledby="faq-title" class="scroll-mt-16 bg-[#f4f7ff] text-profundo">
        <div class="site-wrap grid gap-9 py-14 lg:grid-cols-[2fr_3fr] lg:gap-16 lg:py-24">
            <div>
                <div class="mb-5 inline-flex items-center gap-2 text-sm font-semibold text-petroleo">
                    <MessagesSquare aria-hidden="true" class="size-5" /> Dúvidas sobre o Realizze
                </div>
                <h2 id="faq-title" class="text-4xl font-bold tracking-tight lg:text-5xl lg:leading-[1.1]">
                    Perguntas <span class="text-petroleo lg:block">frequentes</span>
                </h2>
                <Link :href="recursos()" class="group mt-6 inline-flex items-center gap-3 text-sm font-bold text-petroleo">
                    Conheça os recursos
                    <ArrowRight aria-hidden="true" class="size-4 motion-safe:transition-transform group-hover:translate-x-1" />
                </Link>
            </div>
            <div class="divide-y divide-petroleo/15 border-y border-petroleo/15">
                <details v-for="(question, index) in questions" :key="question.title" name="home-faq" :open="index === 0" class="group">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 py-5 font-semibold hover:text-petroleo focus-visible:outline-petroleo group-open:text-petroleo sm:text-lg [&::-webkit-details-marker]:hidden">
                        {{ question.title }}
                        <span class="grid size-8 shrink-0 place-items-center rounded-full border border-petroleo/20 text-petroleo group-open:bg-petroleo group-open:text-white">
                            <Plus aria-hidden="true" class="size-4 transition-transform group-open:rotate-45 motion-reduce:transition-none" />
                        </span>
                    </summary>
                    <div class="max-w-prose pb-6 leading-relaxed text-slate-600 sm:pr-10">
                        <p>{{ question.answer }}</p>
                        <Link v-if="question.link" :href="question.link" class="mt-3 inline-flex items-center gap-2 font-semibold text-petroleo hover:underline">
                            Comparar planos <ArrowRight aria-hidden="true" class="size-4" />
                        </Link>
                    </div>
                </details>
            </div>
        </div>
    </section>
</template>
