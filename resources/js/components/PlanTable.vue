<script setup lang="ts">
import { computed, ref } from 'vue'
import { Check, CircleCheck, CreditCard, CalendarDays } from 'lucide-vue-next'

export type PlanOption = {
    id: number
    name: string
    period: string
    period_label: string
    price: string
}

const props = defineProps<{ plans: PlanOption[]; preferred?: number | null; initial?: number | null }>()
const choice = ref(props.initial ?? props.preferred)
const selected = computed(() => props.plans.find(p => p.id === choice.value) ?? props.plans[0])
const price = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' })
const cents = (p: PlanOption) => Math.round(Number(p.price) * 100)
const annual = (p: PlanOption) => p.period === '1year'
const cycle = (p: PlanOption) => annual(p) ? 'Anual' : p.period === '1month' ? 'Mensal' : p.period_label
const equivalent = (p: PlanOption) => price.format(cents(p) / (annual(p) ? 1200 : 100))
function saving(p: PlanOption) {
    const monthly = props.plans.find(other => other.name === p.name && other.period === '1month')
    return annual(p) && monthly ? Math.max(0, 12 * cents(monthly) - cents(p)) : 0
}
</script>

<template>
    <div v-if="selected" class="@container overflow-hidden rounded-2xl border border-brand-200 bg-white text-left text-sm text-profundo">
        <div class="flex flex-wrap items-center justify-between gap-3 bg-brand-50 px-4 py-5 @lg:px-7">
            <h2 class="text-lg font-bold text-petroleo">Compare os planos</h2>
            <span class="inline-flex items-center gap-2 text-xs font-semibold text-floresta">
                <CalendarDays class="size-4" /> Valores em reais
            </span>
        </div>
        <table class="w-full table-fixed border-collapse text-left">
            <caption class="sr-only">Preço por período e valor equivalente por mês</caption>
            <thead class="text-xs text-slate-600">
                <tr>
                    <th scope="col" class="w-[42%] py-4 pl-3 @lg:pl-7">Plano</th>
                    <th scope="col" class="w-[30%]">Por mês</th>
                    <th scope="col" class="pr-3 text-right @lg:pr-7">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="p in plans" :key="p.id" class="cursor-pointer border-t border-brand-100 transition-colors hover:bg-brand-50"
                    :class="{ 'bg-[#eff3ff]': selected.id === p.id }" @click="choice = p.id">
                    <th scope="row" class="py-5 pl-3 @lg:pl-7">
                        <button type="button" class="flex cursor-pointer items-center gap-2 text-left text-petroleo" :aria-pressed="selected.id === p.id">
                            <CircleCheck v-if="selected.id === p.id" class="size-5 shrink-0 fill-floresta text-white" />
                            <span v-else class="mx-0.5 size-4 shrink-0 rounded-full border border-slate-400" />
                            <span>{{ p.name }} <span class="block font-medium @lg:inline">{{ cycle(p) }}</span>
                                <span v-if="preferred === p.id" class="block text-xs text-floresta">Preferido</span>
                            </span>
                        </button>
                    </th>
                    <td class="tabular-nums">
                        {{ equivalent(p) }}
                        <span v-if="saving(p)" class="mt-1 block text-xs font-semibold text-floresta">Poupe {{ price.format(saving(p) / 100) }} ao ano</span>
                    </td>
                    <td class="pr-3 text-right font-bold tabular-nums @lg:pr-7">
                        {{ price.format(Number(p.price)) }}<span class="block text-xs font-normal text-slate-600">por {{ p.period_label }}</span>
                    </td>
                </tr>
            </tbody>
        </table>
        <div class="border-t border-brand-100 p-4 @lg:p-7">
            <p aria-live="polite" class="flex items-start gap-2 font-semibold text-petroleo">
                <CreditCard class="size-5 shrink-0" />
                {{ selected.name }} {{ cycle(selected) }} · {{ price.format(Number(selected.price)) }} por {{ selected.period_label }}
            </p>
            <p v-if="annual(selected)" class="mt-2 text-xs leading-relaxed text-slate-600">
                O equivalente mensal é uma média do valor anual dividido por 12.
            </p>
            <ul class="my-5 grid gap-3 @lg:grid-cols-2">
                <li v-for="feature in ['Lançamentos manuais', 'Contas e faturas', 'Limites por categoria', 'Metas e avisos de vencimento']"
                    :key="feature" class="flex gap-2"><Check class="size-5 shrink-0 text-floresta" />{{ feature }}</li>
            </ul>
            <slot :selected="selected" />
        </div>
    </div>
    <p v-else class="rounded-xl bg-white p-6 text-slate-700">Nenhum plano disponível no momento.</p>
</template>
