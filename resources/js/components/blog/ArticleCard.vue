<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import { Clock } from 'lucide-vue-next'
import { show } from '@/wayfinder/routes/blog'
import ArticleCover from './ArticleCover.vue'
import ArticleAuthor from './ArticleAuthor.vue'
import { articleDate, type Article } from '@/lib/blog/article'

defineProps<{ post: Article }>()

</script>

<template>
    <Link :href="show(post.slug)" class="group flex min-w-0 flex-col overflow-hidden rounded">
        <div class="relative aspect-[1.75] overflow-hidden rounded">
            <ArticleCover :post="post" class="motion-safe:transition-transform motion-safe:duration-500 group-hover:scale-105" />
            <span class="absolute bottom-3 left-4 rounded-full bg-floresta px-3 py-1 text-xs font-semibold text-white">
                {{ post.category?.title || 'Finanças pessoais' }}
            </span>
        </div>
        <div class="flex flex-1 flex-col py-4">
            <h3 class="text-xl leading-snug font-bold group-hover:text-floresta">
                {{ post.title }}
            </h3>
            <p v-if="post.subtitle" class="mt-2 line-clamp-3 text-sm leading-relaxed text-slate-600">
                {{ post.subtitle }}
            </p>
            <div class="mt-auto flex items-center gap-3 pt-4">
                <ArticleAuthor :author="post.author" />
                <span v-if="post.reading_minutes" class="flex shrink-0 items-center gap-1.5 text-xs text-slate-600">
                    <Clock class="size-4" aria-hidden="true" />
                    {{ post.reading_minutes }} min de leitura
                </span>
            </div>
            <p v-if="!post.reading_minutes" class="pt-2 text-xs text-slate-600">
                {{ articleDate(post.published_at) }}
            </p>
        </div>
    </Link>
</template>
