<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowRight, Plus } from 'lucide-vue-next';
import { planos } from '@/wayfinder/routes/web';

const questions = [
    {
        title: 'Preciso conectar meu banco ao Realizze?',
        answer: 'Não. Você registra as receitas e despesas manualmente, sem informar sua senha bancária. Para começar, escolha uma conta e anote o saldo que ela tem hoje.',
    },
    {
        title: 'Como registro uma compra?',
        answer: 'Em Movimentações, escolha Despesa. Informe o valor, a data e a conta usada. Depois, selecione uma categoria, como Alimentação ou Transporte, e confirme o lançamento.',
    },
    {
        title: 'Onde vejo as compras do cartão de crédito?',
        answer: 'Abra Faturas dos cartões e selecione o cartão que quer consultar. Você pode conferir as compras registradas e o total da fatura.',
    },
    {
        title: 'Como acompanho as contas que estão para vencer?',
        answer: 'Em Contas a pagar, consulte o calendário do mês. Selecione uma data para ver as pendências daquele dia. Depois de pagar uma conta, marque-a como paga.',
    },
    {
        title: 'Posso usar o Realizze no celular e no computador?',
        answer: 'Sim. Abra o Realizze no navegador e entre com a mesma conta nos dois dispositivos. Você pode registrar um gasto pelo celular e conferir o resumo do mês no computador.',
    },
    {
        title: 'Quanto custa usar o Realizze?',
        answer: 'Você pode testar o Realizze grátis por 7 dias. Na página de planos, compare o valor mensal e o total de cada período.',
        link: planos(),
    },
];
</script>

<template>
    <section id="perguntas-frequentes" aria-labelledby="faq-title" class="scroll-mt-16 bg-[#f5f9f7] py-14 lg:py-20">
        <div class="site-wrap">
            <h2 id="faq-title" class="mb-9 text-center text-3xl font-bold tracking-tight text-petroleo sm:text-4xl">
                Perguntas frequentes
            </h2>
            <div class="mx-auto max-w-3xl space-y-3">
                <details v-for="question in questions" :key="question.title" name="home-faq"
                    class="group rounded-2xl border border-[#dce6e1] bg-white transition-colors open:border-petroleo/40">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 rounded-2xl p-5 font-semibold text-profundo hover:text-petroleo focus-visible:outline-2 focus-visible:outline-petroleo sm:px-6 sm:text-lg [&::-webkit-details-marker]:hidden">
                        {{ question.title }}
                        <span class="grid size-8 shrink-0 place-items-center rounded-full bg-menta text-petroleo group-open:bg-petroleo group-open:text-white">
                            <Plus aria-hidden="true" class="size-5 transition-transform group-open:rotate-45 motion-reduce:transition-none" />
                        </span>
                    </summary>
                    <div class="px-5 pb-6 leading-relaxed text-slate-600 sm:px-6 sm:pr-16">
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
