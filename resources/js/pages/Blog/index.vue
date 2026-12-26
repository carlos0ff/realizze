<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import { ArrowRight, Search } from 'lucide-vue-next'
import { ref, watch } from 'vue'
import SiteHeader from '@/components/web/SiteHeader.vue'
import { index, show } from '@/wayfinder/routes/blog'
import ArticleCover from './ArticleCover.vue'
import { articleDate, type Article } from './article'

const props = defineProps<{
    posts: { data: Article[]; current_page: number; last_page: number; prev_page_url: string | null; next_page_url: string | null }
    categories: { title: string; slug: string }[]
    query: string
    category: string
}>()
const term = ref(props.query)
watch(() => props.query, value => term.value = value)
function filter(category: string) {
    router.get(index.url(), { q: term.value.trim() || undefined, category: category || undefined }, { preserveState: false })
}
</script>

<template>
    <Head title="Blog — Realizze" />
    <SiteHeader />
    <main class="min-h-[calc(100dvh-60px)] bg-white text-petroleo">
        <div class="mx-auto max-w-[1200px] px-5 py-10 sm:px-10 lg:py-14">
            <div class="flex flex-wrap items-center justify-between gap-6">
                <h1 class="text-4xl font-bold tracking-tight sm:text-5xl">Blog do Realizze<span class="text-dourado">.</span></h1>
                <form role="search" class="flex w-full items-center rounded-xl border border-petroleo/25 p-1 focus-within:ring-2 focus-within:ring-petroleo sm:w-80" @submit.prevent="filter(category)">
                    <input v-model="term" type="search" aria-label="Buscar artigos" placeholder="Buscar artigos" maxlength="100" class="min-w-0 flex-1 px-3 text-sm outline-none" />
                    <button aria-label="Pesquisar" class="cursor-pointer rounded-lg bg-petroleo p-3 text-white hover:bg-profundo"><Search class="size-4" /></button>
                </form>
            </div>
            <div class="my-7 flex flex-wrap gap-2" role="group" aria-label="Assuntos">
                <button v-for="item in [{slug: '', title: 'Todos'}, ...categories]" :key="item.slug" :aria-pressed="category === item.slug"
                    class="cursor-pointer rounded-full bg-menta px-4 py-2 text-sm font-medium hover:underline aria-pressed:bg-petroleo aria-pressed:text-white"
                    @click="filter(item.slug)">{{ item.title }}</button>
            </div>
            <p v-if="query" class="mb-6 break-words">Resultados para “{{ query }}” · <Link :href="index()" class="underline">Limpar busca</Link></p>
            <div v-if="posts.data.length" class="grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
                <Link v-for="(post, i) in posts.data" :key="post.slug" :href="show(post.slug)"
                    :class="i === 0 ? 'col-span-full grid items-center overflow-hidden rounded-3xl bg-petroleo text-white md:grid-cols-2' : 'rounded-2xl'"
                    class="group min-w-0 focus-visible:outline-offset-4">
                    <div :class="i === 0 ? 'featured-cover aspect-[5/3] md:order-last' : 'aspect-[5/3] overflow-hidden rounded-2xl'">
                        <ArticleCover :post="post" />
                    </div>
                    <div :class="i === 0 ? 'p-6 lg:p-10' : 'pt-5'" class="min-w-0 break-words">
                        <p class="text-xs font-medium" :class="i === 0 ? 'text-menta' : 'text-floresta'">{{ post.category?.title || 'Finanças pessoais' }} · {{ articleDate(post.published_at) }}</p>
                        <h2 class="mt-3 font-semibold tracking-tight" :class="i === 0 ? 'text-3xl lg:text-4xl' : 'text-xl'">{{ post.title }}</h2>
                        <p v-if="post.subtitle" class="mt-3 text-sm leading-relaxed opacity-90">{{ post.subtitle }}</p>
                        <span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold group-hover:underline" :class="i === 0 && 'text-dourado'">
                            Ler artigo <ArrowRight class="size-4 motion-safe:transition-transform group-hover:translate-x-1" />
                        </span>
                    </div>
                </Link>
            </div>
            <div v-else class="rounded-2xl bg-menta p-10">
                <h2 class="text-xl font-semibold">Nenhum artigo encontrado.</h2>
                <Link :href="index()" class="mt-3 inline-block underline">Ver todos os artigos</Link>
            </div>
            <nav v-if="posts.last_page > 1" aria-label="Páginas do blog" class="mt-10 flex justify-center gap-6">
                <Link v-if="posts.prev_page_url" :href="posts.prev_page_url" class="underline">Anterior</Link>
                {{ posts.current_page }} de {{ posts.last_page }}
                <Link v-if="posts.next_page_url" :href="posts.next_page_url" class="underline">Próxima</Link>
            </nav>
        </div>
    </main>
</template>

<style scoped>
@media (min-width: 768px) {
    .featured-cover {
        position: relative;
        align-self: stretch;
        aspect-ratio: auto;
        min-height: clamp(280px, 30vw, 374px);
    }
    .featured-cover img { position: absolute; inset: 0; }
}
</style>
