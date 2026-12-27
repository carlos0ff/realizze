<script setup lang="ts">
import { Monitor, RefreshCw, Smartphone } from 'lucide-vue-next'
</script>

<template>
    <figure class="w-full [container-type:inline-size]">
        <div class="relative aspect-[100/98]">
            <img
                src="/images/features/web-monthly-plan.png"
                width="1280"
                height="900"
                alt="Meu mês no Realizze Web com saldo, gastos por categoria e contas a pagar"
                class="absolute top-[3cqw] left-[13%] w-[88%] rounded-[2.5cqw] border-[0.7cqw] border-petroleo/10 shadow-lg"
            />
        </div>
        <figcaption class="flex justify-center gap-[1.5cqw] pt-[5cqw] text-[2.65cqw] font-semibold">
            <span><Smartphone />iOS e Android</span>
            <span><Monitor />Versão web</span>
            <span><RefreshCw />Sincronizado</span>
        </figcaption>
    </figure>
</template>

<style scoped>
figcaption span {
    display: flex;
    align-items: center;
    gap: .4em;
    padding: .75em 1em;
    background: white;
    border-radius: 2rem;
}
figcaption svg { width: 1.3em; height: 1.3em; }
</style>
