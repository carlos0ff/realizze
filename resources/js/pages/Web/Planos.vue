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
const features = ['Lançamentos manuais', 'Controle de contas e cartões', 'Limites de gastos por categoria', 'Avisos de vencimento', 'Metas financeiras']
const questions = [
    ['Como funciona o teste grátis?', 'Crie uma conta para experimentar os recursos do Realizze por 7 dias.'],
    ['O que muda entre mensal e anual?', 'Os recursos são os mesmos. No mensal, o preço cobre um mês. No anual, o valor total cobre 12 meses e a média mensal serve apenas para comparação.'],
    ['Como é calculada a economia?', 'Comparamos o valor anual com 12 mensalidades do mesmo plano. Usamos o preço total antes de arredondar a média mensal.'],
    ['Preciso conectar meu banco?', 'Não. Você registra as movimentações manualmente e acompanha os saldos sem informar sua senha bancária.'],
]
</script>

<template>
    <Head title="Planos — Realizze" />
    <div id="inicio"></div>
    <SiteHeader />
    <main class="text-profundo">
        <section class="bg-[#fdfcf9] pb-16 text-center">
            <div class="relative isolate overflow-hidden bg-petroleo px-5 pt-14 pb-28 text-white sm:pt-16 sm:pb-28 lg:pt-20">
                <div aria-hidden="true" class="trend trend-left"><span></span></div>
                <div aria-hidden="true" class="trend trend-right"><span></span></div>
                <div aria-hidden="true" class="mb-6 flex items-end justify-center gap-2">
                    <ChartPie class="size-9 -rotate-12 rounded-xl bg-brand-100 p-2 text-petroleo" />
                    <Wallet class="mb-2 size-14 rounded-2xl bg-brand-950 p-3.5 text-white ring-1 ring-white/20" />
                    <Target class="size-9 rotate-12 rounded-xl bg-[#F1BE49] p-2 text-petroleo" />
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
                    :class="plan.id === selected.id ? 'order-first border-brand-700 shadow-[0_12px_40px_#014c3c12] ring-1 ring-brand-700 lg:order-none' : 'border-[#dce6e1]'">
                    <span v-if="plan.saving" class="absolute top-0 right-6 -translate-y-1/2 rounded-full bg-[#F1BE49] px-4 py-1.5 text-xs font-bold text-petroleo">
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
                        class="mt-auto flex items-center justify-center gap-3 rounded-xl border py-3.5 text-sm font-bold text-petroleo transition-colors"
                        :class="plan.id === selected.id ? 'border-dourado bg-dourado hover:bg-gold-400' : 'border-petroleo hover:bg-brand-50'">
                        {{ !signedIn ? 'Testar grátis por 7 dias' : plan.id === null ? 'Acessar painel' : 'Ver na minha assinatura' }}
                        <span class="sr-only">{{ plan.title }}</span><ArrowRight aria-hidden="true" class="size-4" />
                    </Link>
                </article>
            </div>
            <p v-else class="mt-10">Nenhum plano disponível no momento.</p>
        </section>
        <section id="perguntas-frequentes" class="mx-auto max-w-3xl px-5 py-16">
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
    background: repeating-linear-gradient(to top, transparent 0 calc(25% - 1px), #b5eccf14 calc(25% - 1px) 25%);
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
    background: linear-gradient(#086851, #014c3c);
}

.trend::after {
    background: #74e4bb99;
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
    background: #f1be49;
    box-shadow: 0 0 0 6px #f1be4926;
}

@media (max-width: 640px) {
    .trend { width: 38%; }
}
</style>
