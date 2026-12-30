<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import SiteHeader from '@/components/web/SiteHeader.vue';
import HomeHero from '@/components/web/HomeHero.vue';
import FinanceGrid from '@/components/web/FinanceGrid.vue';
import FeatureShowcase from '@/components/web/FeatureShowcase.vue';
import ManualEntries from '@/components/web/ManualEntries.vue';
import BlogShowcase from '@/components/web/BlogShowcase.vue';
import HomeFaq from '@/components/web/HomeFaq.vue';
import HomeCta from '@/components/web/HomeCta.vue';
import HomeTestimonials from '@/components/web/HomeTestimonials.vue';
import HomeBenefits from '@/components/web/HomeBenefits.vue';
import SiteFooter from '@/components/web/SiteFooter.vue';
import type { Article } from '@/lib/blog/article';

defineProps<{ articles: Article[] }>();

</script>

<template>
    <Head title="Realizze — Finanças pessoais" />
    <div id="inicio" class="landing">
    <SiteHeader />
    <main>
        <HomeHero />
        <FinanceGrid />
        <FeatureShowcase />
        <ManualEntries />
        <HomeTestimonials />
        <HomeBenefits />
        <BlogShowcase v-if="articles.length" :articles="articles" />
        <HomeFaq />
        <HomeCta />
    </main>
    <SiteFooter />
    </div>
</template>

<style scoped>
.landing { background:var(--color-background) }
.landing :deep([aria-labelledby="hero-title"]) {
    background:radial-gradient(ellipse at 65% 115%, #537aff 0%, #2446e4 32%, transparent 70%), #101a41;
    border-radius:0 0 clamp(24px,5vw,80px) clamp(24px,5vw,80px);
}
</style>
