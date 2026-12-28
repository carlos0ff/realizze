<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref } from 'vue'
import { Link } from '@inertiajs/vue3'
import { ArrowLeft, ArrowLeftRight, ChartPie, Bell, RotateCw, LayoutDashboard, CalendarDays, CreditCard, Target, Settings, ArrowRight, BriefcaseBusiness, Check, ChevronDown, ListPlus, MousePointer2, ShoppingBasket, Tags, Wallet, Zap } from 'lucide-vue-next'
import { home as dashboard } from '@/wayfinder/routes/app'
import { register } from '@/wayfinder/routes/auth'
import { recursos } from '@/wayfinder/routes/web'

const navigation = [
    [LayoutDashboard, 'Visão geral'], [ArrowLeftRight, 'Movimentações'],
    [Wallet, 'Saldo das contas'], [CreditCard, 'Faturas dos cartões'], [ChartPie, 'Gastos por categoria'],
    [CalendarDays, 'Contas a pagar'], [Target, 'Metas financeiras'], [ArrowLeftRight, 'Transferências'],
    [Bell, 'Notificações'], [Settings, 'Configurações'],
] as const

const steps = [
    { icon: ListPlus, title: 'Registre uma receita ou despesa', text: 'Informe o valor, a data e a conta que você usou.' },
    { icon: Tags, title: 'Escolha uma categoria', text: 'Separe as compras do mercado dos gastos com transporte e moradia.' },
    { icon: Wallet, title: 'Confira o saldo', text: 'Veja quanto sobrou na conta depois de cada lançamento.' },
]

const preview = ref<HTMLElement>()
const time = ref(8000)
const expenses = ['Alimentação', 'Transporte', 'Moradia']
const examples = [
    { name: 'Mercado', icon: ShoppingBasket, cents: -12000, options: expenses, choice: 0 },
    { name: 'Conta de luz', icon: Zap, cents: -18000, options: expenses, choice: 2 },
    { name: 'Freelance', icon: BriefcaseBusiness, cents: 30000, options: ['Salário', 'Renda extra', 'Outros'], choice: 1 },
]
const current = ref(0)
const entry = computed(() => examples[current.value])
const initial = 272000
const balance = ref(initial)
const currency = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' })
const amount = computed(() => {
    const length = Math.max(0, Math.floor((time.value - 1000) / 220))
    const typed = String(Math.abs(entry.value.cents)).slice(0, length)
    return currency.format(Number(typed) / 100)
})
const open = computed(() => time.value >= 3500 && time.value < 4900)
const selected = computed(() => time.value >= 4900)
const saved = computed(() => time.value >= 6650)
const step = computed(() => time.value < 2700 ? 0 : time.value < 5500 ? 1 : 2)
const pressing = computed(() => [850, 3500, 4900, 6500].some(at => time.value >= at && time.value < at + 170))
// Positions relative to the first field, including the dropdown and the return path.
const pointer = computed(() => {
    const t = time.value
    if (t < 2700) return { left: '74%', top: '1.8rem' }
    if (t < 3850) return { left: '92%', top: '5.3rem' }
    if (t < 5500) return { left: '45%', top: (8.2 + entry.value.choice * 2.25) + 'rem' }
    if (t < 7100) return { left: '62%', top: '9.4rem' }
    return { left: '86%', top: '12.7rem' }
})
let visible = false
// Only update Vue at a change of state. CSS interpolates the pointer movement.
const timeline = [0, 850, 1020, 1220, 1440, 1660, 1880, 2100, 2700, 3500, 3670, 3850, 4250, 4900, 5070, 5500, 6500, 6650, 6670, 7100]
let timer: number | undefined
let frame = 0
let observer: IntersectionObserver
let motion: MediaQueryList

function updateBalance() {
    const from = balance.value
    const delta = entry.value.cents
    const start = performance.now()
    function tick(now: number) {
        const progress = Math.min(1, Math.max(0, (now - start) / 850))
        balance.value = from + Math.round(delta * (1 - (1 - progress) ** 3))
        if (progress < 1) frame = requestAnimationFrame(tick)
    }
    frame = requestAnimationFrame(tick)
}

function advance(index: number) {
    time.value = timeline[index]
    if (index === 0) {
        cancelAnimationFrame(frame)
        balance.value = examples.slice(0, current.value).reduce((sum, item) => sum + item.cents, initial)
    }
    if (time.value === 6650) updateBalance()
    const next = (index + 1) % timeline.length
    timer = window.setTimeout(() => {
        if (next === 0) current.value = (current.value + 1) % examples.length
        advance(next)
    }, (timeline[next] || 10000) - time.value)
}

function syncPlayback() {
    window.clearTimeout(timer)
    cancelAnimationFrame(frame)
    current.value = 0
    balance.value = motion.matches ? initial + examples[0].cents : initial
    if (motion.matches) time.value = 8000
    else if (visible) advance(0)
}

onMounted(() => {
    motion = window.matchMedia('(prefers-reduced-motion: reduce)')
    motion.addEventListener('change', syncPlayback)
    if (!motion.matches) time.value = 0
    observer = new IntersectionObserver(([entry]) => {
        visible = entry.isIntersecting
        syncPlayback()
    })
    if (preview.value) observer.observe(preview.value)
})

onUnmounted(() => {
    window.clearTimeout(timer)
    cancelAnimationFrame(frame)
    observer.disconnect()
    motion.removeEventListener('change', syncPlayback)
})
</script>

<template>
    <section aria-labelledby="entries-title" class="overflow-hidden bg-petroleo text-white">
        <div class="site-wrap grid items-center gap-12 py-14 lg:grid-cols-[42%_minmax(0,1fr)] lg:py-20">
            <div>
                <div class="flex items-center gap-3 text-dourado">
                    <ListPlus aria-hidden="true" class="size-6" />
                    <span class="rounded-full bg-white/10 px-4 py-2 text-xs font-bold tracking-widest text-white uppercase">Lançamentos manuais</span>
                </div>
                <h2 id="entries-title" class="mt-6 text-3xl leading-tight font-semibold tracking-tight sm:text-[2.4rem]">Suas contas em dia</h2>
                <p class="mt-3 text-lg leading-relaxed text-brand-100">Anote o que entra e sai da sua conta sem precisar conectar o Realizze ao banco.</p>
                <ol class="my-10 space-y-8">
                    <li v-for="(item, i) in steps" :key="item.title" class="flex gap-4 sm:gap-6">
                        <span class="grid size-12 shrink-0 place-items-center rounded-full bg-white/10 transition-shadow duration-500"
                            :class="{ 'ring-4 ring-white/20 text-dourado': step === i }">
                            <component :is="item.icon" aria-hidden="true" class="size-6" :stroke-width="1.6" />
                        </span>
                        <div>
                            <h3 class="text-lg font-semibold tracking-tight sm:text-xl">{{ item.title }}</h3>
                            <p class="mt-1 max-w-sm leading-6 text-brand-100">{{ item.text }}</p>
                        </div>
                    </li>
                </ol>
                <div class="flex flex-wrap gap-3 text-sm font-semibold text-petroleo sm:text-base">
                    <Link :href="register()" class="inline-flex items-center justify-center gap-3 rounded-xl bg-dourado px-5 py-4 transition-colors hover:bg-gold-400">
                        Testar grátis por 7 dias <ArrowRight aria-hidden="true" class="size-4" />
                    </Link>
                    <Link :href="recursos()" class="rounded-xl border border-white/60 px-5 py-4 text-white transition-colors hover:bg-white hover:text-petroleo">Ver recursos</Link>
                </div>
            </div>

            <figure ref="preview" class="window relative mx-auto w-full max-w-[820px] overflow-hidden rounded-3xl border border-[#dce6e1] bg-white text-[#172f2b] shadow-2xl lg:mx-0">
                <figcaption class="sr-only">Simulação de lançamento no Realizze. O cursor preenche o valor, escolhe a categoria e confirma a atualização do saldo.</figcaption>
                <div>
                    <div aria-hidden="true" class="flex h-9 items-center gap-2 bg-[#eef3f1] pl-6">
                        <span class="size-2.5 rounded-full bg-[#ff5f57]"></span>
                        <span class="size-2.5 rounded-full bg-[#ffbd2e]"></span>
                        <span class="size-2.5 rounded-full bg-[#28c840]"></span>
                    </div>
                    <div class="flex items-center gap-3 border-b border-[#e2e9e6] bg-white px-4 py-2 text-slate-500">
                        <ArrowLeft class="size-4" /><ArrowRight class="size-4" /><RotateCw class="size-3.5" />
                        <Link :href="dashboard()" aria-label="Abrir o painel do Realizze em /app" class="flex-1 rounded-full bg-[#f4f7f6] px-4 py-1 text-xs font-semibold text-petroleo hover:underline">{{ dashboard.url() }}</Link>
                    </div>
                    <div aria-hidden="true" class="flex min-w-0">
                        <div class="hidden shrink-0 flex-col bg-[#073c35] p-3 text-[11px] text-[#d3e7df] sm:flex">
                            <img src="/images/brand/realizze.svg" alt="" class="mb-2 ml-2 mt-3 w-23" />
                            <template v-for="([icon, label], index) in navigation" :key="label">
                                <p v-if="[0, 2, 8].includes(index)" class="mt-4 mb-1 px-2 text-[9px] font-bold tracking-widest text-[#9fc7bb] uppercase">
                                    {{ index === 0 ? 'Principal' : index === 2 ? 'Finanças' : 'Minha conta' }}
                                </p>
                                <div class="flex items-center gap-2 rounded-lg px-2 py-2.5" :class="{ 'bg-[#c5f69e] font-bold text-[#073c35]': label === 'Movimentações' }">
                                    <component :is="icon" class="size-4" />{{ label }}
                                </div>
                            </template>
                        </div>
                        <div class="min-w-0 flex-1 bg-[#f4f7f6] p-3 sm:p-6">
                            <div class="-mx-3 -mt-3 mb-5 flex flex-wrap items-center justify-between gap-2 border-b border-[#e2e9e6] bg-white p-3 sm:-mx-6 sm:-mt-6 sm:px-6 sm:py-4">
                                <span class="text-base font-bold sm:text-xl">Movimentações</span>
                                <span class="rounded-full bg-[#e5f7ef] px-2 py-1 text-[11px] font-semibold text-petroleo">Demonstração</span>
                            </div>
                            <div class="flex gap-6 border-b border-[#dce6e1] text-xs text-slate-500">
                                <span class="border-b-2 border-petroleo pb-3 font-semibold text-emerald-700">Novo lançamento</span>
                                Histórico
                            </div>
                            <div class="mt-5 flex items-start gap-4">
                                <div class="min-w-0 flex-1 rounded-2xl border border-[#dce6e1] bg-white shadow-sm p-3 sm:p-5">
                                    <div :key="entry.name" class="entry-heading flex items-center gap-3">
                                        <span class="grid size-11 place-items-center rounded-full" :class="entry.cents > 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800'"><component :is="entry.icon" class="size-5" /></span>
                                        <div><p class="font-bold">{{ entry.name }}</p><p class="text-xs text-slate-500">Conta corrente</p></div>
                                        <div class="ml-auto flex gap-1">
                                            <span v-for="(item, index) in examples" :key="item.name" class="h-1.5 rounded-full transition-all duration-500 motion-reduce:transition-none" :class="current === index ? 'w-5 bg-emerald-400' : 'w-1.5 bg-slate-200'"></span>
                                        </div>
                                    </div>
                                    <div class="relative mt-6 space-y-3 text-xs sm:text-sm">
                                        <div class="flex h-12 items-center justify-between rounded-lg border px-3 transition-colors" :class="time >= 850 && step === 0 ? 'border-petroleo' : 'border-slate-200'">
                                            <span>{{ entry.cents > 0 ? 'Receita' : 'Despesa' }}</span>
                                            <span class="border-r-2 pr-1 font-semibold tabular-nums" :class="[entry.cents > 0 ? 'text-emerald-700' : 'text-rose-600', time >= 850 && step === 0 ? 'border-petroleo' : 'border-transparent']">{{ amount }}</span>
                                        </div>
                                        <div class="relative flex h-12 items-center justify-between rounded-lg border px-3 transition-colors" :class="open ? 'border-petroleo' : 'border-slate-200'">
                                            <span>Categoria</span>
                                            <span class="flex items-center gap-1 font-semibold">{{ selected ? entry.options[entry.choice] : 'Selecionar' }} <ChevronDown class="size-4 transition-transform" :class="{ 'rotate-180': open }" /></span>
                                            <div class="absolute inset-x-0 top-full z-10 mt-1 origin-top rounded-lg border border-slate-200 bg-white p-1 shadow-lg transition-transform duration-200 motion-reduce:transition-none" :class="open ? 'scale-y-100' : 'scale-y-0'">
                                                <div v-for="(option, index) in entry.options" :key="option" class="flex h-9 items-center justify-between rounded-md px-3 transition-colors" :class="{ 'bg-emerald-100 text-emerald-700': time >= 4250 && index === entry.choice }">
                                                    {{ option }} <Check v-if="index === entry.choice && selected" class="size-4" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex h-12 items-center justify-center gap-2 rounded-lg font-semibold transition-all duration-300"
                                            :class="[saved ? 'bg-emerald-100 text-emerald-700' : 'bg-petroleo text-white', { 'scale-95': pressing && selected && !saved }]">
                                            <Check v-if="saved" class="confirmation size-4" />
                                            {{ saved ? 'Lançamento confirmado' : 'Confirmar lançamento' }}
                                        </div>
                                        <MousePointer2 :style="pointer" class="pointer-events-none absolute z-20 size-7 origin-top-left fill-petroleo text-white drop-shadow-sm transition-[left,top,scale] duration-[650ms,650ms,140ms] ease-in-out motion-reduce:hidden" :class="{ 'scale-75': pressing }" :stroke-width="1.5" />
                                        <div class="mt-5 rounded-xl bg-[#e5f7ef] p-4 text-petroleo">
                                            <p class="text-xs">{{ saved ? 'Saldo atualizado' : 'Saldo anterior' }}</p>
                                            <p class="mt-1 text-xl font-bold tabular-nums">{{ currency.format(balance / 100) }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="history hidden w-48 shrink-0 rounded-xl border border-[#dce6e1] bg-white shadow-sm p-4">
                                    <p class="mb-2 text-sm font-semibold">Neste exemplo</p>
                                    <div v-for="(item, i) in examples" :key="item.name" class="flex items-center gap-2 border-t border-[#dce6e1] py-4 text-xs text-slate-600">
                                        <component :is="item.icon" class="size-4" />
                                        {{ item.name }}
                                        <Check v-if="i < current || (i === current && saved)" class="ml-auto size-4 text-emerald-700"/>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </figure>
        </div>
    </section>
</template>

<style scoped>
.window { container-type: inline-size; }
@media (min-width: 1024px) {
    .window { width: calc(100% + 48px); }
}
@media (min-width: 1200px) {
    .window { width: calc(100% + 206px); max-width: 920px; }
}
@container (min-width: 785px) {
    .history { display: block; }
}
@media (max-width: 1023px) {
    .window { max-width: 760px; }
}
@media (prefers-reduced-motion: no-preference) {
    .entry-heading { animation: slide-in .55s ease-out; }
    .confirmation { animation: confirm .45s ease-out; }
    @keyframes slide-in {
        from { transform: translateX(12px); }
    }
    @keyframes confirm {
        from { transform: scale(.5) rotate(-20deg); }
        65% { transform: scale(1.25); }
    }
}
</style>
