<script setup lang="ts">
import { Quote } from 'lucide-vue-next'

const rows = [
    [
        ['ana', 'Ana Lima', 'Contas a pagar', 'Antes eu procurava os boletos no e-mail. Agora abro o calendário e vejo o que vence na semana.'],
        ['bruno', 'Bruno Alves', 'Gastos por categoria', 'Achei que gastava mais com transporte. Quando separei as compras por categoria, vi quanto ia nos pedidos de comida.'],
        ['clara', 'Clara Reis', 'Metas financeiras', 'Guardo um pouco por semana para viajar. Gosto de abrir a meta e ver quanto ainda falta.'],
        ['daniel', 'Daniel Luz', 'Cartões', 'Anoto as compras quando saio da loja. Assim, quando a fatura chega, já sei de onde veio cada valor.'],
    ],
    [
        ['elisa', 'Elisa Ramos', 'Saldo das contas', 'No dia de pagar o aluguel, confiro quanto tenho em cada conta sem precisar fazer a soma na calculadora.'],
        ['felipe', 'Felipe Dias', 'Movimentações', 'Trabalho por conta própria e recebo em dias diferentes. No fim do mês, consigo conferir cada entrada.'],
        ['gabriela', 'Gabriela Melo', 'Planejamento', 'Todo domingo eu e meu marido olhamos as contas da semana e combinamos quanto dá para gastar no mercado.'],
        ['hugo', 'Hugo Martins', 'Lançamentos manuais', 'Comecei anotando só as despesas pequenas. Foi aí que percebi quanto gastava com café fora de casa.'],
    ],
]
</script>

<template>
    <section aria-labelledby="voices-title" class="overflow-hidden bg-[#f5f9f7] py-14 lg:py-20">
        <div class="mx-auto mb-9 max-w-xl px-5 text-center">
            <h2 id="voices-title" class="text-3xl leading-tight font-bold tracking-tight text-profundo sm:text-4xl">
                O Realizze no dia a dia
                <span class="block text-[#014C3C]">de quem cuida das contas</span>
            </h2>
            <p class="mt-3 text-sm text-slate-600">Depoimentos ilustrativos com personagens fictícios</p>
        </div>
        <div class="site-wrap">
            <div class="voices grid grid-cols-1 gap-5">
                <div v-for="(row, i) in rows" :key="i" class="track">
                    <ul v-for="copy in 2" :key="copy" :aria-hidden="copy === 2" class="flex gap-5 pr-5">
                        <li v-for="[photo, name, topic, quote] in row" :key="name" class="flex w-[min(82vw,380px)] flex-col rounded-2xl border border-[#dce6e1] bg-white p-6">
                            <div class="mb-4 flex items-center justify-between gap-3 text-sm font-semibold text-[#014C3C]">
                                {{ topic }} <Quote class="size-5 text-emerald-700" aria-hidden="true" />
                            </div>
                            <blockquote class="mb-5 flex-1 text-[15px] leading-relaxed text-slate-700">{{ quote }}</blockquote>
                            <div class="flex items-center gap-3 font-bold text-profundo">
                                <img :src="'/images/depoimentos/' + photo + '.jpg'" alt="" width="44" height="44"
                                    class="size-11 shrink-0 rounded-full object-cover" />
                                {{ name }}
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
.voices { overflow: hidden; }
.track { display: flex; width: max-content; will-change: transform; animation: glide 56s linear infinite; }
.track:nth-child(2) { animation-direction: reverse; animation-delay: -7s; }
@keyframes glide { to { transform: translate3d(-50%, 0, 0); } }
@media (prefers-reduced-motion: reduce) {
    .track { animation: none; will-change: auto; width: auto; overflow-x: auto; }
    ul[aria-hidden="true"] { display: none; }
}
</style>
