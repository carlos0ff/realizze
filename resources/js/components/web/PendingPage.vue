<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import SiteFooter from './SiteFooter.vue'
import SiteHeader from './SiteHeader.vue'

defineProps<{ title: string }>()
</script>

<template>
    <Head :title="title + ' — Realizze'" />
    <div class="flex min-h-dvh flex-col">
        <SiteHeader />
        <main class="mx-auto w-full flex-1 max-w-[1360px] px-4 py-14 sm:px-8 lg:px-12">
            <h1 class="text-4xl font-semibold text-profundo">{{ title }}</h1>
            <p class="mt-4 text-body">Esta página está em desenvolvimento.</p>
        </main>
        <SiteFooter />
    </div>
</template>
