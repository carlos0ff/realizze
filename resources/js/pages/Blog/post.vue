<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import { ArrowLeft } from 'lucide-vue-next'
import SiteHeader from '@/components/web/SiteHeader.vue'
import { index } from '@/wayfinder/routes/blog'
import ArticleCover from './ArticleCover.vue'
import { articleDate, type Article } from './article'

defineProps<{ post: Article & { content: string } }>()
</script>

<template>
    <Head :title="post.title + ' — Blog do Realizze'" />
    <SiteHeader />
    <main class="min-h-screen bg-white text-profundo">
        <article class="mx-auto max-w-3xl px-5 py-10 break-words sm:px-10">
            <Link :href="index()" class="inline-flex items-center gap-2 text-sm font-semibold text-petroleo hover:underline">
                <ArrowLeft class="size-4" /> Blog do Realizze
            </Link>
            <p class="mt-10 text-sm text-floresta">{{ post.category?.title || 'Finanças pessoais' }} · {{ articleDate(post.published_at) }}</p>
            <h1 class="mt-4 text-4xl leading-tight font-bold tracking-tight text-petroleo sm:text-5xl">{{ post.title }}</h1>
            <p class="my-6 text-lg leading-relaxed">{{ post.subtitle }}</p>
            <div class="aspect-[5/3] overflow-hidden rounded-3xl"><ArticleCover :post="post" /></div>
            <template v-for="(block, i) in post.content.split(/\r?\n\r?\n/)" :key="i">
                <h2 v-if="block.startsWith('## ')" class="mt-10 text-2xl font-semibold text-petroleo">{{ block.slice(3) }}</h2>
                <p v-else class="mt-4 leading-8 whitespace-pre-line">{{ block }}</p>
            </template>
            <Link :href="index()" class="mt-10 inline-block font-semibold text-petroleo underline">Ver todos os artigos</Link>
        </article>
    </main>
</template>
