<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref, watch } from 'vue'
import { ArrowLeftRight, CalendarDays, ChartPie, ChevronRight, CreditCard, Eye, MonitorSmartphone, Target, Wallet } from 'lucide-vue-next'

import DevicePair from './DevicePair.vue'
import PreviewIcons from './PreviewIcons.vue'

defineProps<{ standalone?: boolean }>()

const features = [
    { icon: Wallet, title: 'Saldo das contas', description: 'Veja o saldo e o resumo do mês.', views: [
        ['accounts', 'Saldo das contas'], ['monthly-plan', 'Meu mês'],
    ] },
    { icon: CreditCard, title: 'Faturas dos cartões', description: 'Confira as compras da fatura de junho.', views: [
        ['card-history', 'Fatura do cartão'],
    ] },
    { icon: ChartPie, title: 'Gastos por categoria', description: 'Compare os gastos com seus limites.', views: [
        ['budget-limits', 'Limites de gastos'], ['category-details', 'Gastos com alimentação'], ['category-new', 'Nova categoria'],
    ] },
    { icon: CalendarDays, title: 'Contas a pagar', description: 'Organize os vencimentos no calendário.', views: [
        ['bill-calendar', 'Calendário de contas'], ['bill-details', 'Detalhes da conta'], ['new-bill', 'Lançar uma conta'],
    ] },
    { icon: Target, title: 'Metas financeiras', description: 'Acompanhe o progresso da sua reserva.', views: [
        ['goal-edit', 'Metas financeiras'],
    ] },
    { icon: ArrowLeftRight, title: 'Transferências', description: 'Registre valores entre suas contas.', views: [
        ['transfer', 'Transferência'], ['transfer-receipt', 'Confirmação'],
    ] },
    { icon: MonitorSmartphone, title: 'No celular e no computador', description: 'Confira o resumo nos dois dispositivos.', views: [
        ['', 'Celular e computador'],
    ] },
]
const screens = features.flatMap((feature, group) => feature.views.map(([file, title]) => ({ file, title, group })))
const selected = ref(0)
const current = computed(() => screens[selected.value])
const displayed = ref(0)
const paired = computed(() => !screens[displayed.value].file)
const visibleFile = computed(() => screens[displayed.value].file || 'monthly-plan')
const ready = new Set<string>()

function loaded(index: number) {
    ready.add(screens[index].file)
    if (screens[index].file === (current.value.file || 'monthly-plan')) displayed.value = selected.value
}

watch(selected, index => {
    if (ready.has(screens[index].file || 'monthly-plan')) displayed.value = index
})

const track = ref<HTMLElement>()
const panel = ref<HTMLElement>()
let frame = 0
let lastWheel = 0
let lockedUntil = 0
let direction = 0

function scrollStep() {
    if (!track.value || !panel.value) return 0
    return track.value.querySelector<HTMLElement>('.stop')?.offsetHeight ?? 0
}

function distanceToStart() {
    if (!track.value || !panel.value) return 0
    return track.value.getBoundingClientRect().top - parseFloat(getComputedStyle(panel.value).top)
}

function syncSelection() {
    frame = 0
    const step = scrollStep()
    if (!track.value || step <= 0) return
    const index = Math.round(-distanceToStart() / step)
    selected.value = Math.max(0, Math.min(screens.length - 1, index))
}

function scheduleSync() {
    if (!frame) frame = requestAnimationFrame(syncSelection)
}

// Trackpads emit a series of events, including inertia, for one gesture.
function handleWheel(event: WheelEvent) {
    if (!event.cancelable || event.ctrlKey || event.shiftKey || Math.abs(event.deltaY) <= Math.abs(event.deltaX)) return
    const step = scrollStep()
    if (!step) return
    const now = performance.now()
    const sign = Math.sign(event.deltaY)
    const inertia = now - lastWheel < 145 && Math.abs(event.deltaY) < 40 && now < lockedUntil + 400
    const continuing = sign === direction && (now < lockedUntil || inertia)
    lastWheel = now
    if (continuing) {
        event.preventDefault()
        return
    }
    direction = 0
    const position = -distanceToStart()
    const end = step * (screens.length - 1)
    const delta = event.deltaY * (event.deltaMode === 1 ? 16 : event.deltaMode === 2 ? window.innerHeight : 1)
    if (sign > 0 ? position >= end - 1 || position + delta < -1 : position <= 1 || position + delta > end + 1) return

    event.preventDefault()
    direction = sign
    lockedUntil = now + 400
    const target = position < -1 ? 0 : position > end + 1 ? end : (Math.round(position / step) + sign) * step
    window.scrollBy({
        top: target - position,
        behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth',
    })
}

onMounted(() => {
    window.addEventListener('wheel', handleWheel, { passive: false })
    window.addEventListener('scroll', scheduleSync, { passive: true })
    window.addEventListener('resize', scheduleSync)
    scheduleSync()
})

onUnmounted(() => {
    window.removeEventListener('wheel', handleWheel)
    window.removeEventListener('scroll', scheduleSync)
    window.removeEventListener('resize', scheduleSync)
    cancelAnimationFrame(frame)
})

function selectFeature(index: number) {
    direction = 0
    selected.value = index
    const step = scrollStep()
    if (step && track.value) {
        window.scrollTo({ top: window.scrollY + distanceToStart() + index * step, behavior: 'instant' })
    } else {
        panel.value?.scrollIntoView({ block: 'start' })
    }
}
</script>

<template>
    <section id="recursos" aria-labelledby="features-title" class="bg-white text-profundo">
        <div class="mx-auto max-w-[1176px] px-5 py-16 sm:px-8 lg:px-12 lg:py-22">
            <div ref="track" class="track">
            <div ref="panel" class="panel">
            <p class="mb-3 text-sm font-semibold text-floresta">Recursos do Realizze</p>
            <component :is="standalone ? 'h1' : 'h2'" id="features-title"
                class="mb-7 max-w-[22ch] text-3xl leading-tight font-semibold tracking-tight text-balance sm:text-4xl">
                Seu mês em detalhes, numa só tela.
            </component>
            <div class="grid gap-3 md:grid-cols-2 md:gap-6 lg:gap-12">
                <div id="feature-preview" class="preview relative grid min-w-0 place-items-center overflow-hidden rounded-3xl bg-menta px-3 py-7 text-petroleo">
                    <span class="sr-only" aria-live="polite">{{ screens[displayed].title }}</span>
                    <div class="stage" :class="{ paired }">
                        <DevicePair class="desktop-preview" :aria-hidden="!paired" />
                        <div class="device">
                            <div class="display" aria-hidden="true">
                                <template v-for="(screen, index) in screens" :key="screen.title">
                                    <div v-if="screen.file" class="screen" :class="{ active: visibleFile === screen.file }">
                                        <img :src="`/images/features/${screen.file}.png`" alt=""
                                            width="375" height="812" class="size-full" @load="loaded(index)" />
                                        <PreviewIcons :file="screen.file" />
                                    </div>
                                </template>
                            </div>
                            <img src="/images/features/iphone-x.png" width="597" height="909" class="frame" alt="" />
                        </div>
                    </div>
                </div>
                <div class="choices space-y-3">
                    <p class="flex justify-between text-sm text-profundo/75">
                        Role ou escolha um recurso
                        <span class="font-semibold text-floresta">{{ selected + 1 }} de {{ screens.length }}</span>
                    </p>
                    <select aria-label="Escolha um recurso para visualizar" aria-controls="feature-preview"
                        :value="selected" @change="selectFeature(Number(($event.target as HTMLSelectElement).value))"
                        class="w-full rounded-xl border border-petroleo bg-white p-3 font-semibold text-petroleo md:hidden">
                        <option v-for="(screen, index) in screens" :key="screen.title" :value="index">{{ screen.title }}</option>
                    </select>
                    <button v-for="(feature, index) in features" :key="feature.title" type="button"
                        :aria-pressed="current.group === index" aria-controls="feature-preview" @click="selectFeature(screens.findIndex(screen => screen.group === index))"
                        class="hidden w-full cursor-pointer items-center gap-3 rounded-2xl border border-petroleo/15 p-4 text-left text-petroleo transition-colors hover:border-petroleo focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-petroleo aria-pressed:border-petroleo aria-pressed:bg-menta md:flex lg:gap-4 lg:p-5">
                        <component :is="feature.icon" aria-hidden="true" class="size-10 shrink-0 rounded-xl p-2.5"
                            :class="current.group === index ? 'bg-petroleo text-white' : 'bg-menta text-petroleo'" />
                        <span class="flex-1">
                            <strong class="block font-semibold">{{ feature.title }}</strong>
                            <span class="mt-1 block text-sm text-profundo/75">{{ feature.description }}</span>
                        </span>
                        <component :is="current.group === index ? Eye : ChevronRight" aria-hidden="true" class="size-8 shrink-0 rounded-full p-1.5" :class="current.group === index && 'bg-petroleo text-white'" />
                    </button>
                </div>
            </div>
            </div>
            <div class="stops" aria-hidden="true">
                <div v-for="feature in screens" :key="feature.title" class="stop"></div>
            </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
@media (min-height: 600px) {
    :global(html:has(#recursos .stops)) { scroll-snap-type: y proximity; }
    .track {
        --inset: clamp(12px, 2.5svh, 32px);
        --step: clamp(180px, 30svh, 320px);
        display: grid;
        grid-template-columns: minmax(0, 1fr);
    }
    .panel { grid-area: 1 / 1; align-self: start; position: sticky; top: var(--inset); }
    .stops { grid-area: 1 / 1; padding-bottom: calc(100svh - 2 * var(--inset)); pointer-events: none; }
    .stop {
        height: var(--step);
        scroll-snap-align: start;
        scroll-snap-stop: always;
        scroll-margin-top: var(--inset);
    }
    .stop:last-child { height: 1px; }
    .preview { height: min(720px, 95svh - 150px); padding-block: 0; }
    .choices { align-self: center; }
}
@media (min-width: 768px) and (max-height: 900px), (min-width: 768px) and (max-width: 1023px) {
    .choices > button { padding: 10px; gap: 8px; }
    .choices { --spacing: 3px; }
    .choices > button span span { font-size: 13px; line-height: 17px; }
}
@media (max-width: 767px) {
    .preview { padding-block: 0; }
    .choices p { font-size: 12px; }
}
@media (max-height: 800px), (max-width: 767px) {
    #features-title { font-size: 26px; line-height: 1.1; margin-bottom: 16px; }
    .panel > p { margin-bottom: 4px; }
    .preview { height: min(640px, 95svh - 100px); }
    .choices > button { padding-block: 6px; }
}
@media (max-height: 690px) {
    .choices > button span span { display: none; }
}
@media (max-width: 767px) {
    .preview { height: clamp(360px, 95svh - 210px, 640px); }
}
@media (max-height: 599px) {
    .preview { height: 510px; }
}
.preview {
    padding: 16px 12px;
    container-type: size;
    grid-template-rows: minmax(0, 1fr);
}
.stage {
    position: relative;
    width: min(100cqw, 81cqh);
    height: 100%;
    max-height: 640px;
    container-type: inline-size;
}
.desktop-preview {
    position: absolute;
    inset-block: 0;
    height: fit-content;
    margin-block: auto;
    opacity: 0;
    transform: translateX(6%);
}
.paired .desktop-preview { opacity: 1; transform: translateX(0); }
.device {
    position: absolute;
    top: 50%;
    left: 50%;
    translate: -50% -50%;
    height: min(100%, 200cqw);
    aspect-ratio: 417 / 864;
}
.paired .device {
    left: 15%;
    top: calc(50% + 9cqw);
    height: 61cqw;
}
@media (prefers-reduced-motion: no-preference) {
    .device { transition: left .5s ease, top .5s ease, height .5s ease; }
    .desktop-preview { transition: opacity .35s ease, transform .5s ease; }
}
.frame {
    position: absolute;
    width: 143.165%;
    max-width: none;
    left: -21.583%;
    top: -2.662%;
    pointer-events: none;
}
.display {
    position: absolute;
    isolation: isolate;
    inset: 3.01% 5.036%;
    border-radius: 10.4% / 4.8%;
    overflow: hidden;
    background: #f2f4f7;
}
.display .screen { position: absolute; inset: 0; opacity: 0; }
.display .active { z-index: 1; opacity: 1; }
@media (prefers-reduced-motion: no-preference) {
    .display .screen { transition: opacity 0s 350ms; }
    .display .active { transition: opacity 350ms cubic-bezier(.22, 1, .36, 1); }
}
@media (min-width: 768px) and (min-height: 801px) {
    .choices > button { padding-block: 10px; }
}
</style>
