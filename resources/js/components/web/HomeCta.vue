<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import { ArrowRight, Sparkles } from 'lucide-vue-next'
import { register } from '@/wayfinder/routes/auth'
</script>

<template>
    <section aria-labelledby="cta-title" class="site-wrap bg-white py-14 lg:py-20">
        <div class="relative isolate grid overflow-hidden rounded-3xl border border-white/15 bg-linear-to-br from-brand-950 to-brand-800 text-white md:grid-cols-[1fr_1.06fr]">
            <svg aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 size-full" viewBox="0 0 1080 420" preserveAspectRatio="none">
                <path v-for="n in 6" :key="n" :transform="'translate(0 ' + n * 18 + ')'"
                    d="M-40 394 C330 470 503 115 1100 186" fill="none" stroke="#97b5ff" stroke-opacity=".1" />
            </svg>
            <div class="self-center px-6 py-9 sm:p-10 lg:p-12">
                <p class="flex items-center gap-2 text-sm font-semibold text-brand-100">
                    <Sparkles class="size-5 text-[#97b5ff]" aria-hidden="true" /> Metas financeiras
                </p>
                <h2 id="cta-title" class="mt-4 text-3xl leading-tight font-bold tracking-tight text-white lg:text-4xl">
                    Quanto você quer guardar este mês?
                </h2>
                <p class="mt-4 max-w-sm leading-relaxed text-brand-50/85">
                    Defina sua meta no Realizze e acompanhe quanto já guardou e quanto falta para chegar lá.
                </p>
                <Link :href="register()" class="group mt-7 inline-flex items-center gap-4 rounded-xl border border-white/75 px-5 py-3 text-sm font-bold text-white transition-colors hover:bg-white hover:text-[#101a41]">
                    Testar grátis por 7 dias
                    <ArrowRight class="size-5 motion-safe:transition-transform motion-safe:group-hover:translate-x-1" aria-hidden="true" />
                </Link>
            </div>
            <div class="relative ml-6 aspect-[1.7] sm:ml-10 md:mt-10 md:ml-0 md:aspect-auto">
                <img src="/images/features/web-monthly-plan.png" width="1280" height="900" loading="lazy"
                    alt="Prévia do painel Meu mês no Realizze"
                    class="absolute inset-0 size-full rounded-tl-2xl border-t border-l border-white/25 object-cover object-left-top shadow-2xl" />
            </div>
        </div>
    </section>
</template>
