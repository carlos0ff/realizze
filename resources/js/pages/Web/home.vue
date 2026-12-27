<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import SiteHeader from '@/components/web/SiteHeader.vue';
import HomeHero from '@/components/web/HomeHero.vue';
import FeatureShowcase from '@/components/web/FeatureShowcase.vue';
import ManualEntries from '@/components/web/ManualEntries.vue';
import BlogShowcase from '@/components/web/BlogShowcase.vue';
import type { Article } from '@/pages/Blog/article';

defineProps<{ articles: Article[] }>();

</script>

<template>
    <Head title="Realizze — Finanças pessoais" />
    <SiteHeader />
    <main>
        <HomeHero />
        <FeatureShowcase />
        <ManualEntries />
        <BlogShowcase v-if="articles.length" :articles="articles" />
    </main>
</template>
