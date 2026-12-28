<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import PlanTable, { type PlanOption } from '@/components/PlanTable.vue'
import SiteHeader from '@/components/web/SiteHeader.vue'
import { register } from '@/wayfinder/routes/auth'
import { home } from '@/wayfinder/routes/app'

defineProps<{ plans: PlanOption[]; signedIn: boolean }>()
</script>

<template>
    <Head title="Planos — Realizze" />
    <SiteHeader />
    <main class="min-h-[calc(100vh-60px)] bg-menta px-4 py-12 text-center sm:py-16">
        <h1 class="text-3xl font-bold tracking-tight text-petroleo sm:text-5xl">Planos do Realizze</h1>
        <p class="mx-auto mt-4 mb-8 max-w-lg leading-relaxed text-slate-600">
            Escolha como organizar o seu orçamento. Compare o custo mensal e o total de cada período.
        </p>
        <div class="mx-auto max-w-3xl shadow-sm rounded-2xl">
            <PlanTable :plans="plans" v-slot="{ selected }">
                <Link :href="signedIn ? home({ query: { compare: selected.id } }) : register()"
                    class="block rounded-xl bg-dourado px-4 py-4 text-center font-bold text-petroleo hover:bg-gold-400">
                    {{ signedIn ? 'Ver na minha assinatura' : 'Criar conta grátis' }}
                </Link>
            </PlanTable>
        </div>
    </main>
</template>
