<script setup lang="ts">
import { MessageSquareQuote, Star } from 'lucide-vue-next'

const testimonials = [
    ['ana', 'Ana Lima', 'Contas a pagar', 'Antes eu procurava os boletos no e-mail. Agora abro o calendário e vejo o que vence na semana.'],
    ['bruno', 'Bruno Alves', 'Gastos por categoria', 'Achei que gastava mais com transporte. Quando separei as compras por categoria, vi quanto ia nos pedidos de comida.'],
    ['clara', 'Clara Reis', 'Metas financeiras', 'Guardo um pouco por semana para viajar. Gosto de abrir a meta e ver quanto ainda falta.'],
    ['daniel', 'Daniel Luz', 'Cartões', 'Anoto as compras quando saio da loja. Assim, quando a fatura chega, já sei de onde veio cada valor.'],
    ['elisa', 'Elisa Ramos', 'Saldo das contas', 'No dia de pagar o aluguel, confiro quanto tenho em cada conta sem precisar fazer a soma na calculadora.'],
    ['felipe', 'Felipe Dias', 'Movimentações', 'Trabalho por conta própria e recebo em dias diferentes. No fim do mês, consigo conferir cada entrada.'],
    ['gabriela', 'Gabriela Melo', 'Planejamento', 'Todo domingo eu e meu marido olhamos as contas da semana e combinamos quanto dá para gastar no mercado.'],
    ['hugo', 'Hugo Martins', 'Lançamentos manuais', 'Comecei anotando só as despesas pequenas. Foi aí que percebi quanto gastava com café fora de casa.'],
]
const rows = [testimonials.slice(0, 4), testimonials.slice(4)]
</script>

<template>
    <section aria-labelledby="voices-title" class="voices overflow-hidden py-16 text-white lg:py-24">
        <div class="site-wrap mb-10 grid items-end gap-5 md:grid-cols-[1.2fr_1fr] lg:mb-14">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1.5 text-xs font-semibold">
                    <MessageSquareQuote class="size-4 text-brand-300" aria-hidden="true" /> Depoimentos
                </span>
                <h2 id="voices-title" class="mt-5 scroll-mt-24 text-[clamp(2rem,4vw,3.5rem)] leading-[1.12] font-semibold tracking-[-.05em]">
                    O Realizze na rotina<br>de quem <span class="text-brand-300">usa.</span>
                </h2>
            </div>
            <div class="max-w-md md:justify-self-end">
                    <p class="leading-relaxed text-slate-200">Do café de todo dia à viagem de fim de ano, veja como o Realizze ajuda a organizar as contas.</p>
                    <p class="mt-2 text-sm text-brand-300">Relatos e avaliações ilustrativos de personagens fictícios.</p>
            </div>
        </div>
        <div class="reviews mx-auto grid max-w-[1680px] gap-5">
            <div v-for="(row, i) in rows" :key="i" class="track">
                <ul v-for="copy in 3" :key="copy" :aria-hidden="copy !== 1" class="flex shrink-0 gap-5 pr-5">
                    <li v-for="[photo, name, topic, quote] in row" :key="photo"
                        class="review relative flex w-[min(84vw,410px)] shrink-0 flex-col rounded-2xl border border-white/10 p-5 sm:p-7">
                        <div class="flex items-center gap-3">
                            <img :src="'/images/depoimentos/' + photo + '.jpg'" alt="" width="46" height="46"
                                class="size-11 rounded-full object-cover ring-1 ring-white/20" />
                            <div>
                                <h3 class="font-semibold tracking-tight">{{ name }}</h3>
                                <div class="mt-1.5 flex gap-1 text-amber-400">
                                    <span class="sr-only">5 de 5 estrelas</span>
                                    <Star v-for="n in 5" :key="n" aria-hidden="true" class="size-3.5 fill-current" />
                                </div>
                            </div>
                        </div>
                        <blockquote class="my-5 flex-1 text-[15px] leading-relaxed text-slate-200">“{{ quote }}”</blockquote>
                        <p class="text-sm font-medium text-brand-300">{{ topic }}</p>
                    </li>
                </ul>
            </div>
        </div>
    </section>
</template>

<style scoped>
.voices {
    background: radial-gradient(ellipse at 50% 43%, #2549ed55, transparent 62%), #060a19;
}
.reviews {
    overflow: hidden;
    mask-image: linear-gradient(to right, transparent, black 13%, black 87%, transparent);
}
.review {
    background: linear-gradient(115deg, #ffffff0f, #ffffff04), #10163166;
    box-shadow: inset 0 1px #ffffff08;
}
.track {
    display: flex;
    width: max-content;
    animation: glide 64s linear infinite;
}
.track:nth-child(2) { animation-direction: reverse; animation-delay: -8s; }
@media (hover:hover) {
    .reviews:hover .track { animation-play-state: paused; }
}
@keyframes glide { to { transform: translateX(calc(-100% / 3)); } }
@media (max-width: 767px), (prefers-reduced-motion: reduce) {
    .reviews { mask-image: none; }
    .track { animation: none; width: 100%; overflow-x: auto; scroll-snap-type: x mandatory; scroll-padding-left: 20px; scrollbar-width: thin; }
    ul { padding-left: 20px; }
    ul[aria-hidden="true"] { display: none; }
    .review { scroll-snap-align: start; }
}
</style>
