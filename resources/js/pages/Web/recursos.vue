<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import SiteHeader from '@/components/web/SiteHeader.vue'
import FeatureShowcase from '@/components/web/FeatureShowcase.vue'
</script>

<template>
    <Head title="Recursos — Realizze" />
    <SiteHeader />
    <main class="min-h-[calc(100dvh-60px)] bg-white">
        <FeatureShowcase standalone />
    </main>
</template>
