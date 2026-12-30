<script setup lang="ts">
import { Check } from 'lucide-vue-next'

const features = ['Saldo das contas', 'Faturas dos cartões', 'Contas a pagar', 'Transferências', 'Metas financeiras', 'Gastos por categoria']
const categories = [
    { name: 'Moradia', share: 50 },
    { name: 'Alimentação', share: 30 },
    { name: 'Transporte', share: 15 },
    { name: 'Lazer', share: 5 },
]
const summary = [
    { label: 'Entradas', value: 'R$ 5.800' },
    { label: 'Saídas', value: 'R$ 3.200' },
    { label: 'Saldo do mês', value: 'R$ 2.600' },
]
</script>

<template>
    <section id="recursos" aria-labelledby="features-title" class="bg-white text-profundo">
        <div class="site-wrap grid items-center gap-9 py-14 md:grid-cols-[.94fr_1.06fr] md:gap-10 lg:gap-16 lg:py-24 xl:gap-20">
            <figure class="relative overflow-hidden rounded-2xl">
                <img src="/images/blog/cartoes.jpg" alt="Pessoa conferindo uma compra no computador com o cartão em mãos"
                    width="1280" height="1917" loading="lazy"
                    class="aspect-[5/4] w-full object-cover object-center md:aspect-[9/11] lg:aspect-[10/11]" />
                <figcaption class="absolute top-[7%] left-[7%] w-[78%] max-w-88 rounded-xl bg-white p-4 shadow-xl sm:p-6 md:p-4 lg:p-6">
                    <p class="mb-3 text-sm font-bold tracking-tight lg:text-lg">Gastos por categoria</p>
                    <ul class="grid grid-cols-[auto_1fr_auto] items-center gap-x-3 gap-y-2 text-[11px] font-medium sm:text-sm md:text-xs lg:text-sm">
                        <li v-for="category in categories" :key="category.name" class="col-span-full grid grid-cols-subgrid items-center">
                            {{ category.name }}
                            <div aria-hidden="true" class="h-1.5 overflow-hidden rounded-full bg-brand-100 lg:h-2">
                                <div class="h-full rounded-full bg-primary" :style="{ width: category.share + '%' }"></div>
                            </div>
                            <span class="text-right tabular-nums">{{ category.share }}%</span>
                        </li>
                    </ul>
                </figcaption>
            </figure>
            <div>
                <h2 id="features-title" class="text-3xl leading-[1.12] font-bold tracking-[-.045em] text-balance lg:text-5xl xl:text-[54px]">
                    Seu mês em detalhes, numa só tela.
                </h2>
                <p class="mt-5 max-w-xl leading-relaxed text-slate-600 lg:text-lg">
                    Confira quanto entrou, o que já foi pago e quais contas ainda vão vencer. Veja onde você gastou mais e quanto pode guardar para suas metas.
                </p>
                <ul class="my-8 grid grid-cols-2 gap-x-3 gap-y-4 text-sm font-semibold lg:my-11 lg:text-base">
                    <li v-for="feature in features" :key="feature" class="flex items-center gap-2.5">
                        <Check aria-hidden="true" :stroke-width="3" class="size-5 shrink-0 rounded-full bg-primary p-1 text-white" />
                        {{ feature }}
                    </li>
                </ul>
                <dl aria-label="Exemplo de resumo mensal" class="grid grid-cols-3 gap-2">
                    <div v-for="item in summary" :key="item.label" class="flex flex-col-reverse gap-1.5">
                        <dt class="text-xs text-slate-600 lg:text-sm">{{ item.label }}</dt>
                        <dd class="text-[clamp(1rem,2.3vw,2.25rem)] font-bold tracking-tight whitespace-nowrap">{{ item.value }}</dd>
                    </div>
                </dl>
                <p class="mt-4 text-xs text-slate-500">Valores de demonstração.</p>
            </div>
        </div>
    </section>
</template>
