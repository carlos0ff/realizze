<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'

import { ArrowRight, ChevronLeft, ChevronRight, Clock } from 'lucide-vue-next'

import { computed, ref } from 'vue'
import { index, show } from '@/wayfinder/routes/blog'
import BlogLayout from './BlogLayout.vue'
import ArticleCard from './ArticleCard.vue'
import ArticleCover from './ArticleCover.vue'
import ArticleAuthor from './ArticleAuthor.vue'
import { articleDate, type Article } from './article'

const props = defineProps<{
    posts: {
        data: Article[];
        current_page: number;
        last_page: number;
        prev_page_url: string | null;
        next_page_url: string | null
    }
    categories: { title: string; slug: string }[]
    popular: Article[]
    query: string
    category: string
}>()

const slide = ref(0)
const featured = computed(() => props.posts.data.slice(0, 4))

const front = computed(() => !props.query && !props.category && props.posts.current_page === 1)
const spotlight = computed(() => props.posts.data[1])

const illustratedTopics = new Set(['cartoes', 'metas', 'organizacao', 'planejamento'])

const more = computed(() =>
    front.value ? props.posts.data.slice(Math.min(4, Math.max(1, props.posts.data.length - 3))) : props.posts.data
)

const subject = computed(() => props.categories.find(c => c.slug === props.category)?.title)

</script>

<template>
    <Head title="Blog — Realizze" />
    <BlogLayout :query="query" :category="category">
        <main class="mx-auto min-h-[65vh] max-w-7xl px-4 pt-8 pb-20 lg:px-18">

            <h1 class="sr-only">Blog do Realizze</h1>

            <section v-if="front && featured.length" aria-label="Destaques" class="relative grid overflow-hidden rounded bg-[#2d5042] text-white lg:-mx-15.5">
                <Link v-for="(item, i) in featured" :key="item.slug" :href="show(item.slug)" :inert="slide !== i"
                    :class="slide === i ? 'opacity-100' : 'pointer-events-none opacity-0'"
                    class="group col-start-1 row-start-1 grid grid-rows-[auto_1fr] motion-safe:transition-opacity motion-safe:duration-500 md:grid-cols-[1.3fr_1fr] md:grid-rows-1 lg:grid-cols-[2fr_1fr]">
                    <div class="relative aspect-video w-full overflow-hidden md:aspect-auto md:min-h-80 lg:before:block lg:before:aspect-video">
                        <ArticleCover :post="item" class="absolute inset-0 motion-safe:transition-transform motion-safe:duration-500 motion-safe:group-hover:scale-105" />
                        <span class="absolute bottom-4 left-4 rounded-full bg-[#244638] px-3 py-1 text-xs font-semibold">
                            {{ item.category?.title }}
                        </span>
                    </div>

                    <div class="min-w-0 self-center px-6 pt-7 pb-12 lg:px-8 lg:pt-10 xl:px-10">
                        <h2 class="text-2xl leading-[1.16] font-bold tracking-tight wrap-anywhere lg:text-[30px] xl:text-[34px]">{{ item.title }}</h2>
                        <p v-if="item.subtitle" class="mt-3 text-base leading-relaxed wrap-anywhere text-emerald-50">{{ item.subtitle }}</p>
                        <div class="mt-5 flex items-center gap-3 xl:gap-5">
                            <ArticleAuthor :author="item.author" />
                            <span class="flex shrink-0 items-center gap-1.5 text-xs text-emerald-100 xl:text-sm">
                                <Clock class="size-4" aria-hidden="true" />
                                {{ item.reading_minutes }} min de leitura
                            </span>
                        </div>
                    </div>
                </Link>

                <template v-if="featured.length > 1">
                    <button v-for="step in [-1, 1]" :key="step" :aria-label="step === 1 ? 'Próximo destaque' : 'Destaque anterior'"
                        class="absolute top-[27vw] grid size-10 -translate-y-1/2 cursor-pointer place-items-center rounded-full bg-black/40 hover:bg-black/70 md:top-1/2 lg:size-14"
                        :class="step === 1 ? 'right-3 md:right-[46%] lg:right-[35%]' : 'left-3'"
                        @click="slide = (slide + step + featured.length) % featured.length">
                        <component :is="step === 1 ? ChevronRight : ChevronLeft" class="size-5" />
                    </button>
                </template>

                <div v-if="featured.length > 1" class="absolute right-4 bottom-2 flex">
                    <button
                        v-for="(item, i) in featured" :key="item.slug" :aria-label="'Mostrar ' + item.title"
                        :aria-pressed="slide === i" class="grid h-7 w-6 cursor-pointer place-items-center" @click="slide = i">
                        <span class="h-2 rounded-full" :class="slide === i ? 'w-5 bg-emerald-200' : 'w-2 bg-white/45'" />
                    </button>
                </div>
            </section>

            <section id="temas" class="my-12 grid scroll-mt-6 gap-7 md:mt-20 md:mb-28 md:grid-cols-[1fr_3.7fr] lg:-mx-5 lg:gap-16">
                <div>
                    <h2 class="text-xl font-medium uppercase">
                        Temas
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">
                        Escolha um assunto para encontrar dicas sobre o seu dinheiro e as contas do mês.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-5 sm:grid-cols-4 lg:gap-12">
                    <Link v-for="topic in categories" :key="topic.slug" :href="index({ query: { category: topic.slug, q: query || undefined } })"
                        class="group flex flex-col text-center">
                        <div class="aspect-4/3 overflow-hidden rounded">
                            <img v-if="illustratedTopics.has(topic.slug)" :src="'/images/blog/temas/' + topic.slug + '.jpg'"
                                alt="" width="560" height="420" class="block size-full object-cover motion-safe:transition-transform motion-safe:duration-300 motion-safe:group-hover:scale-105" />
                            <ArticleCover v-else :post="{ category: topic }" />
                        </div>
                        <strong class="pt-3 text-sm group-hover:text-floresta">{{ topic.title }}</strong>
                    </Link>
                </div>
            </section>

            <section v-if="front && spotlight" class="mb-20 grid gap-10 md:grid-cols-[2.15fr_1fr]">
                <div>
                    <Link :href="show(spotlight.slug)" class="relative flex min-h-80 overflow-hidden rounded bg-profundo text-white lg:min-h-[450px]">
                        <ArticleCover :post="spotlight" class="absolute inset-0" />
                        <div class="relative flex w-full flex-col justify-end bg-linear-to-t from-black/90 via-black/35 to-transparent p-6 lg:p-10">
                            <span class="self-start rounded-full bg-floresta px-3 py-1 text-xs">{{ spotlight.category?.title }}</span>
                            <h2 class="mt-2 text-2xl font-bold tracking-tight sm:text-[34px] sm:leading-tight">{{ spotlight.title }}</h2>
                            <p class="mt-3 text-sm leading-relaxed">{{ spotlight.subtitle }}</p>
                            <div class="mt-5 flex items-center justify-between text-xs">{{ articleDate(spotlight.published_at) }} <span class="flex items-center gap-2">Leia mais <ArrowRight class="size-4" /></span></div>
                        </div>
                    </Link>
                    <div class="mt-10 grid gap-6 sm:grid-cols-2">
                        <Link v-for="item in posts.data.slice(2,4)" :key="item.slug" :href="show(item.slug)" class="flex items-center gap-5 hover:text-floresta">
                            <div class="aspect-square w-1/3 shrink-0 overflow-hidden rounded"><ArticleCover :post="item" /></div>
                            <div><span class="text-xs text-floresta">{{ item.category?.title }}</span><h3 class="text-base font-bold">{{ item.title }}</h3></div>
                        </Link>
                    </div>
                </div>
                <aside id="leituras" class="scroll-mt-6 self-start">
                    <h2 class="mb-6 text-xl font-medium uppercase">{{ popular.length ? 'Mais lidos' : 'Sugestões de leitura' }}</h2>
                    <Link v-for="item in popular.length ? popular : posts.data.slice(0,4)" :key="item.slug" :href="show(item.slug)" class="block border-b border-black/10 py-5 hover:text-floresta">
                        <span class="text-base text-neutral-700">{{ item.category?.title }}</span>
                        <h3 class="mt-1 text-xl leading-tight font-semibold">{{ item.title }}</h3>

                    </Link>
                </aside>
            </section>

            <section id="artigos" class="scroll-mt-6">
                <h2 class="text-xl font-medium uppercase">{{ subject || (query ? 'Resultados da busca' : 'Mais artigos') }}</h2>
                <p v-if="!front" class="mt-2 text-slate-600">{{ query ? 'Busca por “' + query + '” · ' : '' }}<Link :href="index()" class="text-floresta underline">Voltar ao blog</Link></p>

                <div v-if="more.length" class="mt-7 grid gap-10 sm:grid-cols-2 lg:grid-cols-3">
                    <ArticleCard v-for="post in more" :key="post.slug" :post="post" />
                </div>
                <p v-else-if="!posts.data.length" class="mt-6">Nenhum artigo encontrado.</p>
                <nav v-if="posts.last_page > 1" aria-label="Páginas do blog" class="mt-10 flex justify-center gap-6">
                    <Link v-if="posts.prev_page_url" :href="posts.prev_page_url" class="underline">Anterior</Link>
                    {{ posts.current_page }} de {{ posts.last_page }}
                    <Link v-if="posts.next_page_url" :href="posts.next_page_url" class="underline">Próxima</Link>
                </nav>
            </section>
        </main>
    </BlogLayout>
</template>
