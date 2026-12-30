<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import { ArrowRight, CalendarDays, Target, Wallet } from 'lucide-vue-next'
import { register } from '@/wayfinder/routes/auth'
import dashboard from '../../../../docs/screenshots/app.jpg'
</script>

<template>
    <section aria-labelledby="hero-title" class="hero overflow-hidden text-center text-white">
        <div class="site-wrap pt-12 sm:pt-16 lg:pt-20">
            <p class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-4 py-2 text-xs font-semibold text-brand-200">
                <Wallet class="size-4" aria-hidden="true" /> Finanças pessoais
            </p>
            <h1 id="hero-title" class="mt-5 text-[clamp(1.8rem,6.6vw,4.75rem)] leading-[1.08] font-semibold tracking-[-.055em]">
                Suas finanças em ordem.<br>
                <span>Seus planos mais perto.</span>
            </h1>
            <p class="mx-auto mt-5 max-w-xl text-base leading-relaxed text-brand-100 sm:text-lg">
                Acompanhe seus gastos, organize as contas e descubra quanto pode guardar todo mês com o Realizze.
            </p>
            <Link :href="register()" class="group mt-7 inline-flex items-center gap-4 rounded-xl bg-white px-5 py-4 font-bold text-brand-900 shadow-lg transition-colors hover:bg-brand-100">
                Testar grátis por 7 dias
                <ArrowRight class="size-5 text-primary motion-safe:transition-transform group-hover:translate-x-1" aria-hidden="true" />
            </Link>
            <figure class="showcase">
                <div class="sheet left" aria-hidden="true">
                    <CalendarDays /> Vencimentos
                    <b>Hoje</b><i></i><i></i>
                    <b>Amanhã</b><i></i>
                </div>
                <div class="sheet right" aria-hidden="true">
                    <Target /> Metas
                    <b>Reserva</b><i></i>
                    <b>Viagem</b><i></i>
                </div>
                <img :src="dashboard" width="1248" height="690" fetchpriority="high"
                    alt="Painel de demonstração do Realizze com saldo de R$ 2.600, entradas, saídas e contas a pagar" />
            </figure>
        </div>
    </section>
</template>

<style scoped>
.hero {
    background:
        linear-gradient(var(--color-brand-900), transparent 32%),
        radial-gradient(ellipse at 88% 60%, #2855ef 0%, transparent 54%),
        radial-gradient(ellipse at 10% 100%, #375ef3, transparent 46%),
        #080f2b;
}
h1 span {
    background: linear-gradient(100deg, #d7eaff, #87baff);
    background-clip: text;
    color: transparent;
}
.showcase {
    position: relative;
    container-type: inline-size;
    max-width: 1120px;
    margin: clamp(40px, 5vw, 68px) auto 0;
    aspect-ratio: 3.05;
}
.showcase img, .sheet {
    position: absolute;
    border-radius: 1.7cqw;
    background: white;
    box-shadow: 0 0 0 1px #ffffff70, 0 1.8cqw 5cqw #02072450;
}
.showcase img {
    width: 79%;
    left: 10.5%;
    border: .48cqw solid white;
}
.sheet {
    top: 20%;
    width: 36%;
    height: 100%;
    padding: 2cqw 1.25cqw;
    color: var(--color-brand-900);
    font-size: 1.05cqw;
    font-weight: 700;
    text-align: left;
}
.left { left: 1%; transform: rotate(-6deg) }
.right { right: 1%; transform: rotate(6deg); padding-left: 27cqw }
.sheet svg { width: 2.7cqw; height: 2.7cqw; padding: .6cqw; border-radius: .7cqw; color: var(--color-primary); background: var(--color-brand-100); margin-bottom: .8cqw }
.sheet b { display: block; margin: 1.7cqw 0 .7cqw; font-size: .95cqw; color: #556181 }
.sheet i { display: block; margin-bottom: .65cqw; width: 7cqw; height: .6cqw; border-radius: 1cqw; background: linear-gradient(to right, #5277ff 60%, #e6edff 60%) }
.sheet i:last-child { background: linear-gradient(to right, #907aff 38%, #e6edff 38%) }
@media (max-width: 640px) {
    .showcase { margin-inline: -12px; aspect-ratio: 2.4 }
    .showcase img { width: 90%; left: 5% }
    .left { left: 0 }
    .right { right: 0 }
}
@media (prefers-reduced-motion: no-preference) {
    .showcase { animation: rise .65s ease-out both }
    @keyframes rise { from { opacity: 0; transform: translateY(24px) } }
}
@media (forced-colors: active) {
    h1 span { color: CanvasText }
}
</style>
