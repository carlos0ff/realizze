<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import { computed } from 'vue'
import { index, show } from '@/wayfinder/routes/blog'
import BlogLayout from '@/components/blog/BlogLayout.vue'
import ArticleCard from '@/components/blog/ArticleCard.vue'
import ArticleCover from '@/components/blog/ArticleCover.vue'
import type { Article } from '@/lib/blog/article'

const props = defineProps<{
    posts: {
        data: Article[];
        total: number;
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

const front = computed(() => !props.query && !props.category && props.posts.current_page === 1)
const latest = computed(() => front.value ? props.posts.data.slice(0, 4) : [])

const illustratedTopics = new Set(['cartoes', 'metas', 'organizacao', 'planejamento'])

const more = computed(() => props.posts.data.slice(latest.value.length))

const subject = computed(() => props.categories.find(c => c.slug === props.category)?.title)

</script>

<template>
    <Head title="Blog — Realizze" />
    <BlogLayout :categories="categories" :query="query" :category="category">
        <main class="mx-auto min-h-[65vh] max-w-7xl px-4 pt-8 pb-20 lg:px-18">
            <section v-if="latest.length" id="artigos" aria-labelledby="latest-title" class="scroll-mt-6 lg:-mx-15.5">
                <h1 id="latest-title" class="sr-only">Últimos artigos</h1>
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
                        }"
                    >
                        <ArticleCover :post="post" class="absolute inset-0 -z-20 motion-safe:transition-transform motion-safe:duration-500 motion-safe:group-hover:scale-105" />
                        <div aria-hidden="true" class="absolute inset-0 -z-10 bg-linear-to-t from-black/85 via-black/30 to-black/5"></div>
                        <div :class="i === 0 ? 'p-6 md:p-8' : 'p-4'">
                            <h2 class="line-clamp-3 font-bold tracking-tight text-white" :class="i === 0 ? 'text-2xl leading-tight md:text-3xl' : 'text-base leading-snug'">
                                {{ post.title }}
                            </h2>
                            <p v-if="post.subtitle" class="text-white/90" :class="i === 0 ? 'mt-3 line-clamp-3 text-sm leading-relaxed md:text-base' : 'mt-1.5 line-clamp-2 text-sm'">
                                {{ post.subtitle }}
                            </p>
                        </div>
                    </Link>
                </div>
            </section>

            <!-- Temas  -->
            <section v-if="front" id="temas" class="my-12 grid scroll-mt-6 gap-7 md:my-20 md:grid-cols-[1fr_3.7fr] lg:-mx-5 lg:gap-16">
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

            <section v-if="more.length || !latest.length || posts.last_page > 1" :id="latest.length ? undefined : 'artigos'" class="scroll-mt-6">
                <div v-if="query || category" class="flex flex-wrap items-center justify-between gap-4 border-b border-petroleo/15 pb-6">
                    <div class="min-w-0">
                        <h1 class="text-2xl font-bold wrap-anywhere text-petroleo sm:text-3xl">
                            {{ query ? 'Resultados para “' + query + '”' : subject || 'Artigos' }}
                        </h1>
                        <p class="mt-2 text-sm text-slate-600">
                            {{ posts.total }} {{ posts.total === 1 ? 'artigo' : 'artigos' }}
                            <span v-if="query && subject"> em {{ subject }}</span>
                        </p>
                    </div>
                    <Link :href="index()" class="rounded-full bg-menta px-4 py-2 text-sm font-semibold text-petroleo hover:underline">
                        Limpar filtros
                    </Link>
                </div>
                <h2 v-else class="text-xl font-medium uppercase">Mais artigos</h2>

                <div v-if="more.length" class="mt-7 grid gap-10 sm:grid-cols-2 lg:grid-cols-3">
                    <ArticleCard v-for="post in more" :key="post.slug" :post="post" />
                </div>

                <p v-else-if="!posts.data.length" class="mt-6">
                    Nenhum artigo encontrado. Tente outra palavra ou escolha outro tema.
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
