<script setup lang="ts">
import { computed, ref } from 'vue'
import { Head, Link } from '@inertiajs/vue3'
import { ArrowRight, CalendarDays, CalendarRange, ChartPie, Check, Gift, Plus, Target, Wallet } from 'lucide-vue-next'
import type { PlanOption } from '@/components/PlanTable.vue'
import SiteHeader from '@/components/web/SiteHeader.vue'
import SiteFooter from '@/components/web/SiteFooter.vue'
import { register } from '@/wayfinder/routes/auth'
import { home } from '@/wayfinder/routes/app'

const props = defineProps<{ plans: PlanOption[]; signedIn: boolean }>()
const period = ref('1month')
const currency = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' })
const money = (cents: number) => currency.format(cents / 100)
const cents = (plan: PlanOption) => Math.round(Number(plan.price) * 100)
const options = computed(() => props.plans.map(plan => {
    const annual = plan.period === '1year'
    const monthly = props.plans.find(p => p.name === plan.name && p.period === '1month')
    const total = cents(plan)
    return {
        ...plan, annual, total,
        label: annual ? 'Anual' : plan.period === '1month' ? 'Mensal' : plan.period_label,
        saving: annual && monthly ? Math.max(0, 12 * cents(monthly) - total) : 0,
        month: annual ? total / 12 : total,
    }
}))
const canCompare = computed(() => options.value.some(p => p.period === '1month') &&
    options.value.some(p => p.annual) && options.value.every(p => ['1month', '1year'].includes(p.period)))
const selected = computed(() => options.value.find(p => p.period === period.value) ?? options.value[0])
const cards = computed(() => [
    {
        id: null, title: 'Teste grátis', icon: Gift, saving: 0,
        description: 'Conheça o Realizze por uma semana.',
        price: money(0), unit: '/7 dias', detail: 'Acesso a todos os recursos.',
    },
    ...options.value.map(plan => ({
        id: plan.id, title: plan.name + ' ' + plan.label, saving: plan.saving,
        icon: plan.annual ? CalendarRange : CalendarDays,
        description: plan.annual ? 'Um pagamento para o ano inteiro.' : 'Pague a cada ' + plan.period_label + '.',
        price: money(plan.month), unit: plan.annual ? '/mês em média' : '/' + plan.period_label,
        detail: money(plan.total) + ' por ' + plan.period_label,
    })),
])
const annualSaving = computed(() => options.value.find(plan => plan.saving > 0)?.saving)
const months = ref(12)
const comparison = computed(() => {
    if (!canCompare.value || !selected.value) return null
    const plans = options.value.filter(plan => plan.name === selected.value.name)
    const monthly = plans.find(plan => plan.period === '1month')
    const annual = plans.find(plan => plan.annual)
    if (!monthly || !annual) return null
    const cost = monthly.total * months.value
    const maximum = Math.max(cost, annual.total, 1)
    return {
        difference: Math.abs(cost - annual.total),
        cheaper: cost < annual.total ? monthly : annual,
        rows: [
            { label: 'Mensal', detail: months.value + (months.value === 1 ? ' pagamento' : ' pagamentos') + ' de ' + money(monthly.total), total: cost, width: cost / maximum * 100 },
            { label: 'Anual', detail: 'Pagamento único por 12 meses', total: annual.total, width: annual.total / maximum * 100 },
        ],
    }
})
const steps = [
    ['Adicione uma conta', 'Informe o saldo inicial ou explore o painel com dados de demonstração.'],
    ['Registre uma compra', 'Escolha a categoria e veja como a despesa muda o saldo do mês.'],
    ['Defina uma meta', 'Escolha quanto quer guardar e acompanhe o progresso no painel.'],
]
const features = ['Lançamentos manuais', 'Controle de contas e cartões', 'Limites de gastos por categoria', 'Avisos de vencimento', 'Metas financeiras']
const questions = [
    ['Como funciona o teste grátis?', 'Crie uma conta para experimentar os recursos do Realizze por 7 dias.'],
    ['O que muda entre mensal e anual?', 'Os recursos são os mesmos. No mensal, o preço cobre um mês. No anual, o valor total cobre 12 meses e a média mensal serve apenas para comparação.'],
    ['Como é calculada a economia?', 'Comparamos o valor anual com 12 mensalidades do mesmo plano. Usamos o preço total antes de arredondar a média mensal.'],
    ['Preciso conectar meu banco?', 'Não. Você registra as movimentações manualmente e acompanha os saldos sem informar sua senha bancária.'],
    ['Posso testar sem cadastrar um cartão?', 'Sim. Para criar sua conta, você só precisa de nome, e-mail e senha.'],
    ['Como conheço o painel sem inserir meus dados financeiros?', 'O painel abre com dados fictícios. Para usar suas próprias contas, selecione Acessar meus dados.'],
    ['Posso acessar pelo celular e pelo computador?', 'Sim. Abra o Realizze no navegador e entre com a mesma conta nos dois dispositivos.'],
]
</script>

<template>
    <Head title="Planos — Realizze" />
    <div id="inicio"></div>
    <SiteHeader />
    <main class="text-profundo">
        <section class="bg-[#ffffff] pb-16 text-center">
            <div class="relative isolate overflow-hidden bg-petroleo px-5 pt-14 pb-28 text-white sm:pt-16 sm:pb-28 lg:pt-20">
                <div aria-hidden="true" class="trend trend-left"><span></span></div>
                <div aria-hidden="true" class="trend trend-right"><span></span></div>
                <div aria-hidden="true" class="mb-6 flex items-end justify-center gap-2">
                    <ChartPie class="size-9 -rotate-12 rounded-xl bg-brand-100 p-2 text-petroleo" />
                    <Wallet class="mb-2 size-14 rounded-2xl bg-brand-950 p-3.5 text-white ring-1 ring-white/20" />
                    <Target class="size-9 rotate-12 rounded-xl bg-[#97b5ff] p-2 text-petroleo" />
                </div>
                <h1 class="text-white! text-3xl leading-tight font-bold tracking-tight text-balance sm:text-[40px]">
                    Escolha como pagar pelo <span class="text-brand-200">Realizze</span>
                </h1>
                <p class="mt-4 text-pretty text-brand-50 sm:text-lg">Experimente todos os recursos por 7 dias grátis.</p>
            </div>
            <div v-if="canCompare" class="relative -mt-8">
                <div role="group" aria-label="Período de cobrança" class="inline-flex rounded-full border border-brand-200 bg-white p-1.5 font-bold">
                    <button v-for="cycle in [{ id: '1month', name: 'Mensal' }, { id: '1year', name: 'Anual' }]"
                        :key="cycle.id" type="button" :aria-pressed="period === cycle.id"
                        class="w-28 cursor-pointer rounded-full py-3 transition-colors sm:w-32 sm:py-3.5"
                        :class="period === cycle.id ? 'bg-brand-800 text-white' : 'text-slate-600 hover:bg-brand-50'"
                        @click="period = cycle.id">{{ cycle.name }}</button>
                </div>
                <p v-if="annualSaving" class="mt-4 text-sm font-semibold text-brand-800">
                    Economize {{ money(annualSaving) }} no anual
                </p>
            </div>
            <div v-if="selected" id="comparacao" class="mx-auto mt-12 grid max-w-[1240px] scroll-mt-8 justify-items-center gap-6 px-5 text-left lg:grid-cols-3">
                <article v-for="plan in cards" :key="plan.id ?? 'trial'"
                    class="relative flex w-full max-w-md flex-col rounded-2xl border bg-white p-6 transition-colors sm:p-8 lg:p-6 xl:p-8"
                    :class="plan.id === selected.id ? 'order-first border-brand-700 shadow-[0_12px_40px_#101a4112] ring-1 ring-brand-700 lg:order-none' : 'border-[#dbe3f4]'">
                    <span v-if="plan.saving" class="absolute top-0 right-6 -translate-y-1/2 rounded-full bg-[#97b5ff] px-4 py-1.5 text-xs font-bold text-petroleo">
                        Economize {{ money(plan.saving) }} ao ano
                    </span>
                    <h2 class="flex items-center gap-2 text-xl font-bold">
                        <component :is="plan.icon" aria-hidden="true" class="size-5 text-brand-700" />
                        {{ plan.title }}
                    </h2>
                    <p class="mt-2 text-sm text-slate-600">{{ plan.description }}</p>
                    <p class="mt-6 flex flex-wrap items-baseline gap-2 text-sm text-slate-600">
                        <strong class="text-4xl tracking-tight text-petroleo xl:text-[42px]">{{ plan.price }}</strong>
                        {{ plan.unit }}
                    </p>
                    <p class="mt-2 text-sm text-slate-600">{{ plan.detail }}</p>
                    <ul class="my-6 grid gap-3.5 border-t border-brand-100 pt-6 text-sm">
                        <li v-for="feature in features" :key="feature" class="flex items-center gap-3">
                            <Check aria-hidden="true" class="size-4 shrink-0 text-brand-700" :stroke-width="2.5" />{{ feature }}
                        </li>
                    </ul>
                    <Link :href="!signedIn ? register() : plan.id === null ? home() : home({ query: { compare: plan.id } })"
                        class="mt-auto flex items-center justify-center gap-3 rounded-xl border py-3.5 text-sm font-bold transition-colors"
                        :class="plan.id === selected.id ? 'border-primary text-white bg-primary hover:bg-primary-hover' : 'border-petroleo text-petroleo hover:bg-brand-50'">
                        {{ !signedIn ? 'Testar grátis por 7 dias' : plan.id === null ? 'Acessar painel' : 'Ver na minha assinatura' }}
                        <span class="sr-only">{{ plan.title }}</span><ArrowRight aria-hidden="true" class="size-4" />
                    </Link>
                </article>
            </div>
            <p v-else class="mt-10">Nenhum plano disponível no momento.</p>
        </section>
        <section v-if="comparison" aria-labelledby="simulator-title" class="bg-brand-50">
            <div class="site-wrap grid items-center gap-10 py-16 lg:grid-cols-2 lg:gap-20 lg:py-20">
                <div>
                    <p class="text-sm font-bold text-brand-800">Simulador de custos</p>
                    <h2 id="simulator-title" class="mt-3 text-3xl font-bold tracking-tight text-balance sm:text-4xl">Mensal ou anual? Faça as contas.</h2>
                    <p class="mt-4 max-w-lg leading-relaxed text-slate-600">Compare as mensalidades pelo tempo que pretende usar o Realizze com o pagamento de um ano inteiro.</p>
                    <label for="months" class="mt-8 flex flex-wrap items-center justify-between gap-2 font-semibold">
                        Tempo de uso
                        <span class="rounded-lg bg-white px-4 py-2 text-petroleo">{{ months }} {{ months === 1 ? 'mês' : 'meses' }}</span>
                    </label>
                    <input id="months" v-model.number="months" type="range" min="1" max="12" class="mt-3 h-6 w-full cursor-pointer accent-brand-800" />
                    <div aria-hidden="true" class="flex justify-between text-sm text-slate-600"><span>1 mês</span><span>12 meses</span></div>
                </div>
                <div class="rounded-3xl border border-brand-100 bg-white p-6 shadow-sm sm:p-9">
                    <div v-for="row in comparison.rows" :key="row.label" class="mb-6">
                        <div class="flex items-baseline justify-between gap-2 font-bold">
                            {{ row.label }} <span class="text-xl text-petroleo tabular-nums">{{ money(row.total) }}</span>
                        </div>
                        <div class="my-2 h-3 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full motion-safe:transition-[width]" :class="row.label === 'Mensal' ? 'bg-brand-700' : 'bg-dourado'" :style="{ width: row.width + '%' }"></div>
                        </div>
                        <p class="text-sm text-slate-600">{{ row.detail }}</p>
                    </div>
                    <p aria-live="polite" class="border-t border-brand-100 pt-5 font-bold text-petroleo">
                        <template v-if="comparison.difference">O plano {{ comparison.cheaper.label }} custa {{ money(comparison.difference) }} a menos.</template>
                        <template v-else>As duas opções custam o mesmo nesse período.</template>
                    </p>
                    <a href="#comparacao" class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-brand-800 hover:underline"
                        @click="period = comparison.difference ? comparison.cheaper.period : period">
                        {{ comparison.difference ? 'Ver plano ' + comparison.cheaper.label : 'Ver planos' }} <ArrowRight class="size-4" aria-hidden="true" />
                    </a>
                </div>
            </div>
        </section>
        <section aria-labelledby="trial-title" class="site-wrap grid items-center gap-10 py-16 lg:grid-cols-2 lg:gap-16 lg:py-20">
            <div class="overflow-hidden rounded-3xl bg-petroleo pt-8 pl-6 sm:pt-12 sm:pl-10 lg:order-last">
                <img src="/images/features/web-monthly-plan.png" alt="Exemplo de painel com saldo, gastos por categoria e contas a pagar" width="1280" height="900"
                    loading="lazy" class="w-[112%] max-w-none rounded-tl-2xl shadow-xl" />
            </div>
            <div>
                <p class="text-sm font-bold text-brand-800">Primeiros passos</p>
                <h2 id="trial-title" class="mt-3 text-3xl font-bold tracking-tight text-balance sm:text-4xl">O que experimentar nos 7 dias grátis?</h2>
                <ol class="my-8 space-y-6">
                    <li v-for="([title, text], index) in steps" :key="title" class="flex gap-4">
                        <span aria-hidden="true" class="grid size-10 shrink-0 place-items-center rounded-full bg-brand-100 font-bold text-petroleo">{{ index + 1 }}</span>
                        <div><h3 class="font-bold">{{ title }}</h3><p class="mt-1 leading-relaxed text-slate-600">{{ text }}</p></div>
                    </li>
                </ol>
                <Link :href="signedIn ? home() : register()" class="inline-flex items-center gap-3 rounded-xl bg-primary px-6 py-4 font-bold text-white transition-colors hover:bg-primary-hover">
                    {{ signedIn ? 'Acessar painel' : 'Testar grátis por 7 dias' }} <ArrowRight aria-hidden="true" class="size-5" />
                </Link>
            </div>
        </section>
        <section id="perguntas-frequentes" class="mx-auto max-w-3xl px-5 pt-6 pb-16">
            <h2 class="mb-8 text-center text-3xl font-bold tracking-tight text-petroleo">Dúvidas sobre os planos</h2>
            <details v-for="[title, answer] in questions" :key="title" name="plans-faq" class="group border-b border-brand-100">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 py-5 font-semibold hover:text-petroleo [&::-webkit-details-marker]:hidden">
                    {{ title }}<Plus aria-hidden="true" class="size-5 shrink-0 text-petroleo transition-transform group-open:rotate-45" />
                </summary>
                <p class="pb-6 leading-relaxed text-slate-600">{{ answer }}</p>
            </details>
        </section>
    </main>
    <SiteFooter />
</template>

<style scoped>
.trend {
    position: absolute;
    bottom: 0;
    z-index: -1;
    width: min(26%, 480px);
    aspect-ratio: 2;
    pointer-events: none;
    background: repeating-linear-gradient(to top, transparent 0 calc(25% - 1px), #abc3ff14 calc(25% - 1px) 25%);
}

.trend-left {
    left: 0;
    --points: 0 58%, 23% 29%, 42% 43%, 68% 12%, 100% 44%;
    --x: 68%;
    --y: 12%;
    mask-image: linear-gradient(to right, black 70%, transparent);
}

.trend-right {
    right: 0;
    --points: 0 73%, 28% 42%, 46% 55%, 72% 23%, 82% 33%, 100% 5%;
    --x: 72%;
    --y: 23%;
    mask-image: linear-gradient(to left, black 70%, transparent);
}

.trend::before,
.trend::after {
    content: '';
    position: absolute;
    inset: 0;
    clip-path: polygon(var(--points), 100% 100%, 0 100%);
}

.trend::before {
    background: linear-gradient(#193bbd, #101a41);
}

.trend::after {
    background: #97b5ff99;
    transform: translateY(-2px);
    z-index: -1;
}

.trend span {
    position: absolute;
    top: var(--y);
    left: var(--x);
    width: clamp(6px, .65vw, 11px);
    aspect-ratio: 1;
    border-radius: 50%;
    transform: translate(-50%, -50%);
    background: #97b5ff;
    box-shadow: 0 0 0 6px #97b5ff26;
}

@media (max-width: 640px) {
    .trend { width: 38%; }
}
</style>
