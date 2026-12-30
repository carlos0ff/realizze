<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import { ArrowRight, CalendarDays, Clock, Link2, Mail } from 'lucide-vue-next'
import { computed, ref } from 'vue'
import { index } from '@/wayfinder/routes/blog'
import { register } from '@/wayfinder/routes/auth'
import BlogLayout from '@/components/blog/BlogLayout.vue'
import ArticleCard from '@/components/blog/ArticleCard.vue'
import ArticleCover from '@/components/blog/ArticleCover.vue'
import ArticleAuthor from '@/components/blog/ArticleAuthor.vue'
import { articleDate, type Article } from '@/lib/blog/article'

const props = defineProps<{ post: Article & { content: string }; related: Article[] }>()
const minutes = computed(() => Math.max(1, Math.ceil(props.post.content.trim().split(/\s+/).length / 200)))
const message = ref('')

/**
 *
 */
async function copyLink()
{
    try {
        await navigator.clipboard.writeText(location.href)
        message.value = 'Link copiado!'
    } catch {
        message.value = location.href
    }
}

/**
 *
 */
function emailArticle()
{
    location.href = 'mailto:?subject=' + encodeURIComponent(props.post.title) + '&body=' + encodeURIComponent(location.href)
}

</script>

<template>
    <Head :title="post.title + ' — Blog do Realizze'" />

    <BlogLayout>
        <main class="mx-auto max-w-225 px-5 py-10 wrap-break-word sm:px-8 sm:py-14">
            <article>
                <div class="aspect-[2.15] overflow-hidden rounded-xl">
                    <ArticleCover :post="post" />
                </div>

                <Link
                    v-if="post.category"
                    :href="index({ query: { category: post.category.slug } })"
                    class="mt-7 inline-block rounded-full bg-[#101a41] px-3 py-1 text-xs font-semibold text-white">
                    {{ post.category.title }}
                </Link>

                <h1 class="mt-4 text-3xl leading-tight font-extrabold tracking-tight sm:text-5xl">
                    {{ post.title }}
                </h1>

                <div class="mt-6 flex flex-wrap items-center gap-5 border-b border-black/10 pb-7 text-sm text-slate-600">
                    <div class="flex min-w-0 items-center gap-3 sm:gap-5">
                        <ArticleAuthor :author="post.author" class="text-profundo"/>
                        <span class="flex shrink-0 items-center gap-1.5 text-xs sm:text-sm">
                            <Clock class="size-4" aria-hidden="true" />
                            {{ minutes }} min de leitura
                        </span>
                    </div>
                    <time class="flex items-center gap-2">
                        <CalendarDays class="size-4" />
                        {{ articleDate(post.published_at) }}
                    </time>
                </div>

                <p v-if="post.subtitle" class="mt-5 text-lg leading-relaxed text-slate-700">{{ post.subtitle }}</p>

                <template v-for="(block, i) in post.content.split(/\r?\n\r?\n/)" :key="i">
                    <h2 v-if="block.startsWith('## ')" class="mt-9 text-2xl font-bold tracking-tight">
                        {{ block.slice(3) }}
                    </h2>
                    <p v-else class="mt-4 leading-8 whitespace-pre-line text-slate-700">
                        {{ block }}
                    </p>
                </template>

                <section class="my-12 border-y border-black/10 py-8">
                    <h2 class="font-bold">Compartilhe este artigo</h2>
                    <div class="mt-4 flex items-center gap-3 text-sm">
                        <button class="flex cursor-pointer items-center gap-2 rounded-full bg-brand-100 px-4 py-3 font-semibold text-petroleo" @click="copyLink">
                            <Link2 class="size-4" />
                            Copiar link
                        </button>
                        <button class="flex cursor-pointer items-center gap-2 rounded-full bg-white px-4 py-3 font-semibold" @click="emailArticle">
                            <Mail class="size-4" />
                            E-mail
                        </button>
                    </div>
                    <p role="status" class="mt-2 text-sm text-floresta">{{ message }}</p>
                </section>
            </article>

            <section v-if="related.length">
                <h2 class="mb-6 text-3xl font-bold tracking-tight">Artigos relacionados</h2>
                <div class="grid gap-4 md:grid-cols-3">
                    <ArticleCard v-for="item in related" :key="item.slug" :post="item" />
                </div>
            </section>

            <aside class="mt-12 flex flex-wrap items-center justify-between gap-5 rounded-xl bg-brand-100/75 p-7">
                <div>
                    <h2 class="text-lg font-bold">
                        Organize suas finanças com o Realizze</h2>
                        <p class="mt-2 text-sm">Acompanhe suas contas, seus gastos e suas metas.</p>
                    </div>
                <Link
                    :href="register()"
                    class="flex items-center gap-2 rounded-md bg-brand-700 px-5 py-3 text-sm font-bold text-white hover:bg-petroleo">
                    Começar agora
                    <ArrowRight class="size-4" />
                </Link>
            </aside>
        </main>
    </BlogLayout>
</template>
