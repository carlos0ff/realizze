<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import { ArrowRight, Check, ChartPie, Wallet } from 'lucide-vue-next'
import { register } from '@/wayfinder/routes/auth'
import FinancePreview from './FinancePreview.vue'
</script>

<template>
    <section aria-labelledby="hero-title" class="bg-petroleo text-white">
        <div class="mx-auto grid max-w-[1360px] items-center gap-10 px-5 py-12 sm:px-8 lg:grid-cols-[45%_55%] lg:gap-0 lg:px-12 lg:py-14">
            <div>
                <h1 id="hero-title" class="text-[clamp(2.4rem,4.5vw,4rem)] leading-[1.08] font-semibold tracking-[-0.05em]">
                    Organize suas<br />finanças com<br />
                    <span class="relative inline-block font-bold text-[#86EFAC]">praticidade.<svg
                        aria-hidden="true"
                        viewBox="0 0 320 14"
                        preserveAspectRatio="none"
                        class="hero-underline pointer-events-none absolute top-full left-0 h-[0.21em] w-full fill-brand-400"
                    >
                        <path d="M1 10C79 3 245-5 313 8Q320 10 316 13C232 4 95 9 3 14Q0 14 1 10Z" />
                    </svg></span>
                </h1>
                <p class="mt-7 max-w-[27rem] text-lg leading-relaxed text-white/90 xl:text-xl">
                    Veja quanto entrou, para onde foi seu dinheiro e quanto sobrou para os seus planos.
                </p>
                <Link :href="register()" class="mt-8 inline-flex items-center gap-3 rounded-xl bg-dourado py-2 pr-2 pl-5 font-semibold text-petroleo transition-colors hover:bg-gold-400 focus-visible:ring-2 focus-visible:ring-white sm:gap-5 sm:pl-6">
                    Testar grátis por 7 dias
                    <span class="grid size-10 place-items-center rounded-lg"><ArrowRight class="size-5" aria-hidden="true" /></span>
                </Link>

                <div class="mt-10 flex flex-wrap gap-5 text-sm sm:gap-8">
                    <div class="flex items-center gap-3">
                        <Wallet class="size-11 rounded-xl border border-dourado/40 bg-dourado/10 p-2.5 text-dourado" aria-hidden="true" />
                        <p>Resumo do<br /><strong>saldo mensal</strong></p>
                    </div>
                    <div class="flex items-center gap-3">
                        <ChartPie class="size-11 rounded-xl border border-dourado/40 bg-dourado/10 p-2.5 text-dourado" aria-hidden="true" />
                        <p>Gastos por<br /><strong>categoria</strong></p>
                    </div>
                </div>
            </div>
            <FinancePreview />
        </div>
    </section>
</template>

<style scoped>
@media (prefers-reduced-motion: no-preference) {
    .hero-underline {
        animation: draw-underline 1.35s cubic-bezier(.3, 0, .2, 1) .25s both;
    }

    @keyframes draw-underline {
        from { clip-path: inset(0 100% 0 0); }
        to { clip-path: inset(0); }
    }
}
</style>
