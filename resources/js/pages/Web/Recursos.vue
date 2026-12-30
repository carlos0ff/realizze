<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import { ArrowRight, Layers, MonitorSmartphone } from 'lucide-vue-next'
import { register } from '@/wayfinder/routes/auth'
import SiteHeader from '@/components/web/SiteHeader.vue'
import SiteFooter from '@/components/web/SiteFooter.vue'
import ResourcesScene from '@/components/web/ResourcesScene.vue'
import FeatureShowcase from '@/components/web/FeatureShowcase.vue'
import ResourcesFaq from '@/components/web/ResourcesFaq.vue'
import HomeCta from '@/components/web/HomeCta.vue'

const features = [
    { icon: 'accounts', title: 'Controle de contas', text: 'Veja o saldo da conta corrente, da poupança e da carteira em um só lugar.' },
    { icon: 'goals', title: 'Metas financeiras', text: 'Defina quanto quer guardar e acompanhe o que falta para chegar lá.' },
    { icon: 'alerts', title: 'Alertas', text: 'Confira os próximos vencimentos e planeje os pagamentos da semana.' },
    { icon: 'reports', title: 'Relatórios', text: 'Compare entradas e saídas do mês e descubra onde você mais gastou.' },
    { icon: 'transfer', title: 'Transferências', text: 'Registre o dinheiro que passa de uma conta para outra sem contar como despesa.' },
    { icon: 'cards', title: 'Controle de cartões', text: 'Acompanhe as compras de cada cartão e veja quanto vai pagar na próxima fatura.' },
    { icon: 'limits', title: 'Limites de gastos', text: 'Escolha quanto gastar em cada categoria e veja quanto ainda está disponível no mês.' },
    { icon: 'entries', title: 'Lançamentos manuais', text: 'Anote receitas e despesas com valor, data e categoria, sem conectar o banco.' },
]
</script>

<template>
    <Head title="Recursos — Realizze" />
    <SiteHeader />
    <main id="inicio" class="bg-white text-profundo">
        <section class="overflow-hidden bg-petroleo text-white">
            <div class="site-wrap grid items-end gap-4 md:grid-cols-2">
                <div class="intro self-center pt-12 text-center md:py-16 md:text-left lg:py-20">
                    <div class="inline-flex items-center gap-2 text-xs font-bold tracking-wider uppercase">
                        <Layers class="size-5 text-dourado" />
                        <span class="rounded-full bg-black/15 px-4 py-2">Recursos do Realizze</span>
                    </div>
                    <h1 class="mt-6 text-4xl leading-[1.12] font-bold tracking-tight text-balance text-white lg:text-5xl">
                        Suas finanças em ordem, do saldo às metas.
                    </h1>
                    <p class="mt-5 max-w-lg text-base leading-relaxed text-brand-100 max-md:mx-auto lg:text-lg">
                        Registre seus gastos, acompanhe as faturas e veja quanto sobra para os seus planos.
                    </p>
                    <Link :href="register()" class="mt-7 inline-flex items-center gap-3 rounded-xl bg-primary px-6 py-4 font-semibold text-white transition-colors hover:bg-primary-hover">
                        Testar grátis por 7 dias <ArrowRight class="size-5" />
                    </Link>
                </div>
                <ResourcesScene class="mx-auto w-full max-w-md md:w-[112%] md:max-w-none" />
            </div>
        </section>

        <section class="site-wrap py-16 lg:py-24" aria-labelledby="overview-title">
            <h2 id="overview-title" class="reveal max-w-lg text-3xl leading-tight font-bold tracking-tight text-petroleo lg:text-[44px]">
                Conheça os principais recursos do Realizze
            </h2>
            <div class="mt-12 grid gap-x-9 gap-y-10 sm:grid-cols-2 lg:mt-16 lg:grid-cols-4 lg:gap-y-14">
                <article v-for="feature in features" :key="feature.title" class="reveal group">
                    <img :src="`/images/resources/${feature.icon}.svg`" alt="" width="48" height="48"
                        class="motion-safe:transition-transform motion-safe:group-hover:-translate-y-1" />
                    <h3 class="mt-4 text-xl font-semibold text-petroleo">{{ feature.title }}</h3>
                    <p class="mt-3 leading-relaxed text-slate-600">{{ feature.text }}</p>
                </article>
            </div>
        </section>

        <section class="site-wrap text-center" aria-labelledby="devices-title">
            <div class="reveal">
                <span class="inline-flex items-center gap-2 rounded-full bg-brand-100 px-4 py-2 text-xs font-bold tracking-wider text-petroleo uppercase">
                    <MonitorSmartphone class="size-4" /> Explore o Realizze
                </span>
                <h2 id="devices-title" class="mt-5 text-3xl leading-tight font-bold tracking-tight lg:text-[44px]">
                    Comece no celular.<br />Continue no computador.
                </h2>
                <p class="mt-4 text-slate-600">Anote uma compra pelo celular e confira o orçamento pelo computador.</p>
            </div>
            <div class="preview relative mt-10 aspect-[2/1] overflow-hidden rounded-2xl bg-brand-800 sm:aspect-[9/4]">
                <div class="device desktop absolute left-[20%] top-[12%] bottom-0 w-[76%] rounded-t-[2vw] border-[6px] sm:w-[68%] sm:border-[12px]">
                    <img class="scroll-content" src="/images/features/web-monthly-plan.png"
                        alt="Painel Meu mês com saldo, contas e despesas no computador" width="1280" height="900" />
                    <img class="fixed-menu" src="/images/features/web-monthly-plan.png" alt="" width="1280" height="900" />
                </div>
                <div class="device phone absolute top-[26%] bottom-0 left-[6%] w-[26%] rounded-t-[3vw] border-4 sm:left-[9%] sm:w-[19%] sm:rounded-t-[2vw] sm:border-8">
                    <img class="scroll-content" src="/images/features/monthly-plan.png" alt="Resumo do mês no celular" width="375" height="812" />
                    <img class="fixed-menu" src="/images/features/monthly-plan.png" alt="" width="375" height="812" />
                </div>
            </div>
            <div class="mt-10 grid gap-9 text-left md:grid-cols-3 lg:mt-14">
                <article v-for="feature in features.slice(0, 3)" :key="feature.icon" class="reveal group">
                    <img :src="`/images/resources/${feature.icon}.svg`" alt="" width="48" height="48"
                        class="motion-safe:transition-transform motion-safe:group-hover:-translate-y-1" />
                    <h3 class="mt-4 text-xl font-semibold text-petroleo">{{ feature.title }}</h3>
                    <p class="mt-3 leading-relaxed text-slate-600">{{ feature.text }}</p>
                </article>
            </div>
        </section>
        <FeatureShowcase />
        <ResourcesFaq />
        <HomeCta />
    </main>
    <SiteFooter />
</template>

<style scoped>
.preview {
    background-image: radial-gradient(ellipse at 15% 110%, #294fff, transparent 65%),
        radial-gradient(circle at 100% 0, #101a41 22%, transparent 22.1%);
}
.device {
    container-type: size;
    overflow: hidden;
    border-color: var(--color-brand-950);
    border-bottom: 0;
    background: #f1f3f6;
    box-shadow: 0 12px 36px #080f2b70;
}
.device img { display: block; width: 100%; }
/* Keep the navigation and month header stationary over the scrolling content. */
.fixed-menu { position: absolute; inset: 0; }
.desktop .fixed-menu {
    clip-path: polygon(0 0, 100% 0, 100% 12%, 17.97% 12%, 17.97% 100%, 0 100%);
}
.phone .fixed-menu { clip-path: inset(0 0 89%); }
@media (prefers-reduced-motion: no-preference) {
    .scroll-content { animation: device-scroll 10s ease-in-out infinite; }
    .phone .scroll-content { animation-delay: .45s; }
    .intro { animation: enter .65s ease-out; }
    @supports (animation-timeline: view()) {
        .reveal {
            animation: enter linear both;
            animation-timeline: view();
            animation-range: entry 0% entry 55%;
        }
    }
}
@keyframes device-scroll {
    0%, 15%, 100% { transform: translateY(0); }
    48%, 65% { transform: translateY(min(0px, 100cqh - 100%)); }
}
@keyframes enter {
    from { opacity: .25; transform: translateY(24px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
