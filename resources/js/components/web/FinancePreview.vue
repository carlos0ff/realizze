<script setup lang="ts">
import { Check, PiggyBank, Wallet } from 'lucide-vue-next';

const categories = [
    { name: 'Moradia', share: 50, color: 'var(--color-floresta)' },
    { name: 'Alimentação', share: 30, color: 'var(--color-dourado)' },
    { name: 'Transporte', share: 20, color: 'var(--color-profundo)' },
];

const chart = 'conic-gradient(' + categories.map((item, index) => {
    const start = categories.slice(0, index).reduce((sum, entry) => sum + entry.share, 0)
    return item.color + ' ' + start + '% ' + (start + item.share) + '%'
}).join(', ') + ')';

</script>

<template>
    <figure class="relative mx-auto w-full max-w-[660px] text-profundo [container-type:inline-size]">
        <img
            src="/images/realizze-hero.jpg"
            alt="Mulher sorrindo ao consultar o celular"
            width="1122" height="1402"
            fetchpriority="high"
            class="mx-auto aspect-[5/6] w-[76%] rounded-[5cqw] object-cover object-top"
            />
        <figcaption class="text-[clamp(9px,1.95cqw,13px)]">
            <span class="sr-only">Exemplo com dados fictícios.</span>
            <div class="card -top-[3%] right-0 flex items-center gap-[1.6cqw] sm:top-[13%]">
                <span class="grid size-[5.5cqw] place-items-center rounded-full bg-dourado/20 text-floresta">
                    <PiggyBank class="size-[3.5cqw]" aria-hidden="true" />
                </span>
                <div>
                    <strong>Reserva de emergência</strong>
                    <p class="mt-1 flex items-center gap-1 text-floresta"><Check class="size-[2.6cqw]" /> R$ 350,00 guardados</p>
                </div>
            </div>
            <div class="card bottom-[12%] left-0 w-[36%]">
                <div class="flex items-center justify-between text-profundo/80">Saldo do mês <Wallet class="size-[3cqw]" /></div>
                <strong class="text-[3.5cqw]">R$ 2.600,00</strong>
                <div class="mt-[2cqw] space-y-[1.5cqw] border-t border-floresta/10 pt-[2cqw]">
                    <p class="flex justify-between">Receitas <span class="text-floresta">5.800,00</span></p>
                    <p class="flex justify-between">Despesas <span class="text-profundo">3.200,00</span></p>
                </div>
            </div>
            <div class="card right-[2%] -bottom-[2%] w-[39%]">
                <strong>Gastos por categoria</strong>
                <div class="mt-[2cqw] flex items-center gap-[2cqw]">
                    <div class="donut grid size-[10cqw] shrink-0 place-items-center rounded-full" :style="{ background: chart }">
                        <div class="size-[6cqw] rounded-full bg-white"></div>
                    </div>
                    <div class="flex-1 space-y-[.65cqw] text-[1.65cqw]">
                        <p v-for="item in categories" :key="item.name" class="flex items-center gap-[.7cqw]">
                            <span class="size-[1.1cqw] rounded-full" :style="{ backgroundColor: item.color }"></span>
                            {{ item.name }} <span class="ml-auto">{{ item.share }}%</span>
                        </p>
                    </div>
                </div>
            </div>
        </figcaption>
    </figure>
</template>

<style scoped>
.card {
    position: absolute;
    padding: 2.4cqw;
    border-radius: 2.5cqw;
    background: white;
    box-shadow: 0 12px 32px #10163124, 0 2px 5px #10163108;
}

@media (prefers-reduced-motion: no-preference) {
    .card {
        --delay: 100ms;
        animation: arrive 650ms cubic-bezier(.2,.8,.2,1) var(--delay) backwards,
                   drift 5s ease-in-out calc(var(--delay) + 650ms) infinite;
    }
    .card:nth-of-type(2) { --delay: 320ms; animation-duration: 650ms, 6s; }
    .card:nth-of-type(3) { --delay: 540ms; animation-duration: 650ms, 7s; }
    figure:hover .card { animation-play-state: running, paused; }
    .donut { animation: draw 1s ease-out 650ms backwards; }
}

@keyframes arrive {
    from { opacity: 0; transform: translateY(3cqw) scale(.96); }
}

@keyframes drift {
    50% { transform: translateY(-1cqw); }
}

@keyframes draw {
    from { transform: scale(.65) rotate(-120deg); }
}

</style>
