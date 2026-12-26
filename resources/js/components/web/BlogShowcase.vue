<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import { ArrowRight, ChevronLeft, ChevronRight } from 'lucide-vue-next'
import { onMounted, onUnmounted, ref } from 'vue'
import ArticleCover from '@/pages/Blog/ArticleCover.vue'
import type { Article } from '@/pages/Blog/article'
import { index, show } from '@/wayfinder/routes/blog'

defineProps<{ articles: Article[] }>()
const list = ref<HTMLElement>()
const canBack = ref(false)
const canNext = ref(false)
let observer: ResizeObserver

function updateControls() {
    const el = list.value
    if (!el) return
    canBack.value = el.scrollLeft > 1
    canNext.value = el.scrollWidth - el.clientWidth - el.scrollLeft > 1
}

function move(direction: number) {
    const el = list.value
    if (!el || el.children.length < 2) return
    const [first, second] = Array.from(el.children)
    const distance = second.getBoundingClientRect().left - first.getBoundingClientRect().left
    el.scrollBy({ left: direction * distance })
}

onMounted(() => {
    observer = new ResizeObserver(updateControls)
    if (list.value) observer.observe(list.value)
})
onUnmounted(() => observer.disconnect())
</script>

<template>
    <section aria-labelledby="blog-heading" class="overflow-hidden bg-white text-profundo">
        <div class="mx-auto max-w-[1176px] px-5 pb-20 sm:px-8 lg:px-12">
            <div class="flex flex-wrap items-center justify-between gap-5">
                <div>
                    <span aria-hidden="true" class="text-4xl">🤑</span>
                    <h2 id="blog-heading" class="mt-3 text-3xl font-bold tracking-tight text-petroleo sm:text-4xl">Aprenda sobre finanças</h2>
                    <p class="mt-3 max-w-md leading-relaxed text-profundo/75">Dicas para organizar as contas, entender a fatura do cartão e economizar no dia a dia.</p>
                </div>
                <Link :href="index()" class="blog-link rounded-xl bg-petroleo text-sm font-semibold text-white transition-colors hover:bg-profundo">
                    Ler mais no blog
                </Link>
            </div>
            <div class="relative mt-10">
                <ul ref="list" id="blog-articles" aria-label="Artigos recentes" @scroll.passive="updateControls"
                    class="flex overflow-x-auto pb-2">
                    <li v-for="article in articles" :key="article.slug">
                        <Link :href="show(article.slug)" class="group flex h-full flex-col rounded-2xl focus-visible:outline-offset-[-3px]">
                            <div class="cover overflow-hidden rounded-2xl">
                                <ArticleCover :post="article" class="motion-safe:transition-transform motion-safe:duration-500 motion-safe:group-hover:scale-105" />
                            </div>
                            <h3 class="mt-5 text-xl leading-snug font-semibold tracking-tight text-petroleo">{{ article.title }}</h3>
                            <p class="mt-3 mb-5 text-sm leading-relaxed text-profundo/75">{{ article.subtitle }}</p>
                            <span class="mt-auto inline-flex items-center gap-2 font-semibold text-petroleo group-hover:underline">
                                Ler mais <ArrowRight class="size-4" aria-hidden="true" />
                            </span>
                        </Link>
                    </li>
                </ul>
                <button v-for="direction in [-1, 1]" :key="direction" type="button" aria-controls="blog-articles"
                    :aria-label="direction === 1 ? 'Próximo artigo' : 'Artigo anterior'"
                    :disabled="direction === 1 ? !canNext : !canBack" @click="move(direction)"
                    :class="direction === 1 ? 'right-0' : 'left-0'"
                    class="arrow absolute grid cursor-pointer place-items-center rounded-full bg-petroleo text-white hover:bg-profundo">
                    <component :is="direction === 1 ? ChevronRight : ChevronLeft" aria-hidden="true" class="size-7" />
                </button>
            </div>
        </div>
    </section>
</template>

<style scoped>
.blog-link { padding: 14px 24px; }
h2 + p { max-width: 28rem; }
ul {
    display: flex;
    gap: clamp(20px, 2.5vw, 32px);
    overflow-x: auto;
    scrollbar-width: none;
    scroll-snap-type: x mandatory;
}
li { flex: 0 0 86%; min-width: 0; scroll-snap-align: start; }
li a { display: flex; height: 100%; flex-direction: column; }
li a > span { margin-top: auto; }
.cover { aspect-ratio: 3/2; }
.arrow {
    top: 28%;
    transform: translateY(-50%);
    width: 48px;
    height: 48px;
    box-shadow: 0 0 0 3px white, 0 4px 14px #014c3c26;
}
.arrow:disabled { visibility: hidden; }
@media (min-width: 640px) { li { flex-basis: 46%; } }
@media (min-width: 1024px) { li { flex-basis: 29%; } }
@media (prefers-reduced-motion: no-preference) { ul { scroll-behavior: smooth; } }
</style>
