<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import { ArrowLeft, ArrowRight } from 'lucide-vue-next'
import { computed, onMounted, onUnmounted, ref } from 'vue'
import ArticleCover from '@/pages/Blog/ArticleCover.vue'
import type { Article } from '@/pages/Blog/article'
import { index, show } from '@/wayfinder/routes/blog'

const props = defineProps<{ articles: Article[] }>()
const list = ref<HTMLElement>()
const looping = ref(false)
const slides = computed(() => looping.value ? [...props.articles, ...props.articles] : props.articles)
let resize: ResizeObserver
let visibility: IntersectionObserver
let motion: MediaQueryList
let timer: number | undefined
let settled: number | undefined
let visible = false
let hovered = false
let touching = false

function schedule() {
    window.clearTimeout(timer)
    if (!looping.value || !visible || hovered || touching || document.hidden || motion.matches ||
        list.value?.matches(':focus-within')) return
    timer = window.setTimeout(() => move(1), 5000)
}

function step(el: HTMLElement) {
    return el.children[1].getBoundingClientRect().left - el.children[0].getBoundingClientRect().left
}

function updateControls() {
    const el = list.value
    if (!el) return
    const last = el.children[props.articles.length - 1]
    looping.value = props.articles.length > 1 && last.getBoundingClientRect().right - el.children[0].getBoundingClientRect().left > el.clientWidth + 1
    schedule()
}

// Reposiciona na sequência original só depois que a rolagem termina.
function onScroll() {
    window.clearTimeout(settled)
    window.clearTimeout(timer)
    settled = window.setTimeout(() => {
        const el = list.value
        if (!el || !looping.value || touching) return
        const cycle = step(el) * props.articles.length
        if (el.scrollLeft >= cycle - 1) {
            el.scrollTo({ left: Math.max(0, el.scrollLeft - cycle), behavior: 'instant' })
        }
        schedule()
    }, 150)
}

function move(direction: number) {
    const el = list.value
    if (!el || !looping.value) return
    const distance = step(el)
    let position = Math.round(el.scrollLeft / distance)
    if (position === 0 && direction < 0) {
        position = props.articles.length
        el.scrollTo({ left: position * distance, behavior: 'instant' })
    }
    el.scrollTo({ left: (position + direction) * distance, behavior: motion.matches ? 'instant' : 'smooth' })
    schedule()
}

onMounted(() => {
    motion = window.matchMedia('(prefers-reduced-motion: reduce)')
    motion.addEventListener('change', schedule)
    document.addEventListener('visibilitychange', schedule)
    resize = new ResizeObserver(updateControls)
    visibility = new IntersectionObserver(([entry]) => {
        visible = entry.isIntersecting
        schedule()
    })
    if (list.value) {
        resize.observe(list.value)
        visibility.observe(list.value)
    }
})
onUnmounted(() => {
    resize.disconnect()
    visibility.disconnect()
    motion.removeEventListener('change', schedule)
    document.removeEventListener('visibilitychange', schedule)
    window.clearTimeout(timer)
    window.clearTimeout(settled)
})
</script>

<template>
    <section id="blog" aria-labelledby="blog-heading" aria-roledescription="carrossel" class="overflow-hidden bg-white">
        <div class="mx-auto max-w-[1176px] px-5 py-14 sm:px-8 lg:px-12 lg:py-20">
            <div class="mb-9 flex flex-wrap items-center justify-between gap-5">
                <div class="max-w-xl">
                    <h2 id="blog-heading" class="text-3xl font-bold tracking-tight text-[#014C3C] sm:text-[34px]">
                        <Link :href="index()">Aprenda sobre finanças</Link>
                    </h2>
                    <p class="mt-4 text-base leading-relaxed text-slate-600">
                        Dicas para organizar as contas, entender a fatura do cartão e economizar no dia a dia.
                    </p>
                </div>
                <div v-if="looping" class="flex gap-4">
                    <button v-for="direction in [-1, 1]" :key="direction" type="button" aria-controls="blog-articles"
                        :aria-label="direction === 1 ? 'Próximo artigo' : 'Artigo anterior'"
                        @click="move(direction)"
                        :class="direction === 1 ? 'bg-[#014C3C] text-white hover:bg-[#014C3C]/90' : 'bg-white text-[#014C3C] hover:bg-menta'"
                        class="grid size-12 cursor-pointer place-items-center rounded-full border border-[#014C3C] transition-colors">
                        <component :is="direction === 1 ? ArrowRight : ArrowLeft" aria-hidden="true" class="size-5" />
                    </button>
                </div>
            </div>
            <ul ref="list" id="blog-articles" aria-label="Artigos recentes" @scroll.passive="onScroll"
                @pointerenter="hovered = $event.pointerType === 'mouse'; schedule()" @pointerleave="hovered = false; schedule()"
                @focusin="schedule" @focusout="schedule"
                @touchstart.passive="touching = true; schedule()" @touchend.passive="touching = false; onScroll()"
                @touchcancel.passive="touching = false; onScroll()"
                class="flex snap-x snap-mandatory gap-5 overflow-x-auto lg:gap-7">
                <li v-for="(article,i) in slides" :key="article.slug + '-' + i" :aria-hidden="i >= articles.length" class="min-w-0 shrink-0 snap-start">
                    <Link :href="show(article.slug)" :tabindex="i >= articles.length ? -1 : undefined"
                        class="group relative isolate flex aspect-[4/5] min-h-80 items-end overflow-hidden rounded-2xl bg-slate-900 p-4 text-white focus-visible:outline-2 focus-visible:-outline-offset-4 focus-visible:outline-white">
                        <ArticleCover :post="article" class="absolute inset-0 -z-20 motion-safe:transition-transform motion-safe:duration-500 motion-safe:group-hover:scale-105" />
                        <div aria-hidden="true" class="absolute inset-0 -z-10 bg-linear-to-t from-slate-950/90 via-slate-950/35 to-black/5"></div>
                        <div class="pb-1">
                            <h3 class="line-clamp-3 text-lg leading-snug font-bold tracking-tight text-white">{{ article.title }}</h3>
                            <p v-if="article.subtitle" class="mt-2 line-clamp-2 text-sm leading-relaxed text-white/95">{{ article.subtitle }}</p>
                            <span class="mt-4 flex items-center gap-2 text-sm font-semibold">
                                Ler mais <ArrowRight aria-hidden="true" class="size-4 motion-safe:transition-transform motion-safe:group-hover:translate-x-1" />
                            </span>
                        </div>
                    </Link>
                </li>
            </ul>
        </div>
    </section>
</template>

<style scoped>
ul {
    margin-right: -1.25rem;
    padding-right: 1.25rem;
    scrollbar-width: none;
}
li { flex-basis: min(86%, 340px); }
@media (min-width: 640px) {
    ul { margin-right: -2rem; padding-right: 2rem; }
    li { flex-basis: 45%; }
}
@media (min-width: 1024px) {
    ul { margin-right: clamp(-10rem, 540px - 50vw, -3rem); padding-right: 3rem; }
    li { flex-basis: min(29%, 324px); }
}
</style>
