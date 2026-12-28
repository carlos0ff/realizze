<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'

import { ChevronLeft, ChevronRight, Clock } from 'lucide-vue-next'

import { computed, ref } from 'vue'
import { index, show } from '@/wayfinder/routes/blog'
import BlogLayout from './BlogLayout.vue'
import ArticleCard from './ArticleCard.vue'
import ArticleCover from './ArticleCover.vue'
import ArticleAuthor from './ArticleAuthor.vue'
import type { Article } from './article'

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
const latest = computed(() => front.value ? props.posts.data.slice(0, 5) : [])

const illustratedTopics = new Set(['cartoes', 'metas', 'organizacao', 'planejamento'])

const more = computed(() => props.posts.data.slice(latest.value.length))

const subject = computed(() => props.categories.find(c => c.slug === props.category)?.title)

</script>

<template>
    <Head title="Blog — Realizze" />
    <BlogLayout :query="query" :category="category">
        <main class="mx-auto min-h-[65vh] max-w-7xl px-4 pt-8 pb-20 lg:px-18">
            
            <section v-if="front && featured.length"  aria-label="Destaques" aria-roledescription="carrossel" class="relative grid overflow-hidden rounded bg-[#2d5042] text-white lg:-mx-15.5">
                <Link
                    v-for="(item, i) in featured"
                    :key="item.slug"
                    :href="show(item.slug)"
                    :inert="slide !== i"
                    :aria-hidden="slide !== i"
                    :class="slide === i ? 'opacity-100' : 'pointer-events-none opacity-0'"
                    class="group col-start-1 row-start-1 grid grid-rows-[auto_1fr] motion-safe:transition-opacity motion-safe:duration-500 md:grid-cols-[1.3fr_1fr] md:grid-rows-1 lg:grid-cols-[2fr_1fr]" >
                    <div class="relative aspect-video w-full overflow-hidden md:aspect-auto md:min-h-80 lg:before:block lg:before:aspect-video">
                        <ArticleCover
                            :post="item"
                            class="absolute inset-0 motion-safe:transition-transform motion-safe:duration-500 motion-safe:group-hover:scale-105"
                        />

                        <span class="absolute top-4 right-4 rounded-full bg-[#244638] px-3 py-1 text-xs font-semibold">
                            {{ item.category?.title ?? 'Destaque' }}
                        </span>
                    </div>

                    <div class="min-w-0 self-center px-6 pt-7 pb-12 lg:px-8 lg:pt-10 xl:px-10">
                        <h2 class="wrap-anywhere text-2xl leading-[1.16] font-bold tracking-tight lg:text-[30px] xl:text-[34px]">
                            {{ item.title }}
                        </h2>

                        <p v-if="item.subtitle"class="mt-3 wrap-anywhere text-xs leading-relaxed text-emerald-100 opacity-90 xl:text-sm">
                            {{ item.subtitle }}
                        </p>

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
                    <button
                        v-for="step in [-1, 1]"
                        :key="step"
                        type="button"
                        :aria-label="step === 1 ? 'Próximo destaque' : 'Destaque anterior'"
                        class="absolute top-[27vw] grid size-10 -translate-y-1/2 cursor-pointer place-items-center rounded-full bg-black/40 hover:bg-black/70 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white md:top-1/2 lg:size-14"
                        :class="step === 1 ? 'right-3 md:right-[46%] lg:right-[35%]' : 'left-3'"
                        @click="slide = (slide + step + featured.length) % featured.length" >
                        <component
                            :is="step === 1 ? ChevronRight : ChevronLeft"
                            class="size-5"
                            aria-hidden="true"
                        />
                    </button>

                    <div class="absolute bottom-2 left-1/2 z-10 flex -translate-x-1/2 md:left-[28.26%] lg:left-[33.33%]" aria-label="Escolher destaque">
                        <button v-for="(item, i) in featured" :key="item.slug" type="button" :aria-label="`Mostrar destaque: ${item.title}`" :aria-pressed="slide === i" class="grid h-7 w-6 cursor-pointer place-items-center focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-white" @click="slide = i">
                            <span class="h-2 rounded-full" :class="slide === i ? 'w-5 bg-[#567267]' : 'w-2 bg-white/45'"aria-hidden="true"/>
                        </button>
                    </div>
                </template>
            </section>

            <!-- Temas  -->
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
                            <img
                                v-if="illustratedTopics.has(topic.slug)"
                                :src="'/images/blog/temas/' + topic.slug + '.jpg'"
                                alt=""
                                width="560"
                                height="420"
                                class="block size-full object-cover motion-safe:transition-transform motion-safe:duration-300 motion-safe:group-hover:scale-105"
                            />
                            <ArticleCover v-else :post="{ category: topic }" />
                        </div>

                        <strong class="pt-3 text-sm group-hover:text-floresta">
                            {{ topic.title }}
                        </strong>
                    </Link>
                </div>
            </section>

            <section v-if="latest.length" id="artigos" aria-labelledby="latest-title" class="mb-16 scroll-mt-6 md:mb-20">
                <h2 id="latest-title" class="mb-7 text-center text-3xl font-bold tracking-tight text-slate-900 md:mb-11 md:text-4xl">
                    Últimos artigos
                </h2>
                <div class="grid gap-5 sm:grid-cols-2 lg:gap-7" :class="{ 'lg:grid-cols-4': latest.length >= 4 }">
                    <Link
                        v-for="(post, i) in latest"
                        :key="post.slug"
                        :href="show(post.slug)"
                        class="group relative isolate flex min-h-56 items-end overflow-hidden rounded-xl bg-[#15342e] text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-petroleo"
                        :class="{
                            'min-h-80 sm:col-span-2 sm:min-h-96': i === 0,
                            'lg:row-span-2': i === 0 && latest.length >= 4,
                            'sm:col-span-2': i > 0 && i === latest.length - 1 && latest.length % 2 === 0,
                            'lg:h-[clamp(14rem,20vw,16rem)]': i > 0 && latest.length === 5,
                        }"
                    >
                        <ArticleCover :post="post" class="absolute inset-0 -z-20 motion-safe:transition-transform motion-safe:duration-500 motion-safe:group-hover:scale-105" />
                        <div aria-hidden="true" class="absolute inset-0 -z-10 bg-linear-to-t from-black/85 via-black/30 to-black/5"></div>
                        <div :class="i === 0 ? 'p-6 md:p-8' : 'p-4'">
                            <h3 class="line-clamp-3 font-bold tracking-tight text-white" :class="i === 0 ? 'text-2xl leading-tight md:text-3xl' : 'text-base leading-snug'">
                                {{ post.title }}
                            </h3>
                            <p v-if="post.subtitle" class="text-white/90" :class="i === 0 ? 'mt-3 line-clamp-3 text-sm leading-relaxed md:text-base' : 'mt-1.5 line-clamp-2 text-sm'">
                                {{ post.subtitle }}
                            </p>
                        </div>
                    </Link>
                </div>
            </section>

            <section v-if="more.length || !latest.length || posts.last_page > 1" :id="latest.length ? undefined : 'artigos'" class="scroll-mt-6">
                <h2 class="text-xl font-medium uppercase">
                    {{ subject || (query ? 'Resultados da busca' : 'Mais artigos') }}
                </h2>

                <p v-if="!front" class="mt-2 text-slate-600">{{ query ? 'Busca por “' + query + '” · ' : '' }}
                    <Link :href="index()" class="text-floresta underline">
                        Voltar ao blog
                    </Link>
                </p>

                <div v-if="more.length" class="mt-7 grid gap-10 sm:grid-cols-2 lg:grid-cols-3">
                    <ArticleCard v-for="post in more" :key="post.slug" :post="post" />
                </div>

                <p v-else-if="!posts.data.length" class="mt-6">
                    Nenhum artigo encontrado.
                </p>
                <nav v-if="posts.last_page > 1" aria-label="Páginas do blog" class="mt-10 flex justify-center gap-6">
                    <Link
                        v-if="posts.prev_page_url"
                        :href="posts.prev_page_url"
                        class="underline">
                        Anterior
                    </Link>
                    {{ posts.current_page }} de {{ posts.last_page }}
                    <Link v-if="posts.next_page_url" :href="posts.next_page_url" class="underline">Próxima</Link>
                </nav>
            </section>
        </main>
    </BlogLayout>
</template>
