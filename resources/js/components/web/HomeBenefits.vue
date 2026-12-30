<script setup lang="ts">
import { ChevronRight, Sparkles } from 'lucide-vue-next'
import GoalsPreview from './GoalsPreview.vue'
</script>

<template>
    <section id="beneficios" aria-labelledby="benefits-title" class="overflow-hidden bg-brand-900 pt-8 text-white lg:pt-10">
        <div class="site-wrap">
            <div class="relative isolate">
                <svg aria-hidden="true" class="absolute inset-0 -z-10 size-full" viewBox="0 0 1200 470" preserveAspectRatio="none">
                    <path v-for="i in 5" :key="i" :transform="'translate(0 ' + i * 26 + ')'"
                        d="M0 467 C430 467 500 218 930 218" stroke="#abc3ff" opacity=".07" fill="none" />
                </svg>
                <div class="mx-auto mb-6 max-w-3xl text-center">
                    <p class="flex items-center justify-center gap-2 text-sm text-brand-300">
                        <Sparkles class="size-5 fill-dourado text-dourado" aria-hidden="true" />
                        Metas financeiras
                    </p>
                    <h2 id="benefits-title" class="mt-3 text-3xl leading-snug font-bold tracking-tight text-balance text-white lg:text-4xl">
                        Comece hoje a tirar seus planos do papel
                    </h2>
                    <p class="mx-auto mt-2 max-w-xl leading-relaxed text-brand-100">
                        Quer montar uma reserva ou fazer uma viagem? Defina quanto quer guardar e acompanhe cada depósito no Realizze.
                    </p>
                    <div class="mt-5 flex flex-col items-center justify-center gap-4 sm:flex-row sm:gap-6">
                        <a href="#voices-title" class="flex flex-wrap items-center justify-center gap-3 text-sm text-brand-100 hover:text-white hover:underline">
                            <span class="flex -space-x-2">
                                <img v-for="name in ['bruno', 'ana', 'clara', 'daniel']" :key="name" :src="'/images/depoimentos/' + name + '.jpg'"
                                    alt="" loading="lazy" class="size-8 rounded-full object-cover" />
                            </span>
                            Ver depoimentos ilustrativos
                        </a>
                        <a href="mailto:carlosiilva66@gmail.com?subject=Metas%20no%20Realizze"
                            class="inline-flex items-center gap-3 rounded-xl bg-primary text-white px-6 py-3 font-semibold transition-colors hover:bg-primary-hover">
                            Fale com a gente <ChevronRight class="size-5" aria-hidden="true" />
                        </a>
                    </div>
                </div>

                <GoalsPreview />
            </div>
        </div>
    </section>
</template>
