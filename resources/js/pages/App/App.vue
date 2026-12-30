<script setup lang="ts">
import { computed, onMounted, ref } from "vue";

import { Head, Link, router, useForm } from "@inertiajs/vue3";
import {
    Eye, EyeOff, ArrowUpRight, ArrowDownLeft, CirclePlus, Search, TextAlignStart, CircleCheck,
    Menu, PanelLeftClose, PanelLeftOpen, SlidersHorizontal, ArrowUp, ArrowDown, ChevronLeft, ChevronRight,
    ArrowLeftRight,
    ArrowRight,
    Check,
    Clock,
    Bell,
    ChevronDown,
    CreditCard,
    CalendarDays,
    ChartPie,
    Target,
    Wallet,
    Pencil,
    Trash2,
    Landmark,
    LayoutDashboard,
    LayoutGrid,
    LogOut,
    Plus,
    Settings,
    UserRound,
    X,
} from "lucide-vue-next";

import { logout } from "@/wayfinder/routes/auth";
import { home, store } from "@/wayfinder/routes/app";
import { planos } from "@/wayfinder/routes/web";

import PlanTable, { type PlanOption } from "@/components/PlanTable.vue";
import { activityIcon } from "./activityIcon";

type Kind = "income" | "expense";

const months = ["jan", "fev", "mar", "abr", "mai", "jun", "jul", "ago", "set", "out", "nov", "dez"];
function shortDate(iso: string) {
    const [, month, day] = iso.split("-");
    return day + "/" + months[Number(month) - 1];
}

type Activity = {
    id: number;
    type: Kind;
    description: string;
    date: string;
    category: string;
    wallet: string;
    amount: string;
    due_at: string;
    status: "paid" | "unpaid";
    card_label: string | null;
    wallet_id: number;
    category_id: number;
};
type Plan = { id: number; name: string; price: string; period_label: string; next_due_at?: string; payment_status?: string };

const props = defineProps<{
    name: string;
    today: string;
    totals: Partial<Record<Kind, string>>;
    month: { type: Kind; day: number; total: string }[];
    activities: { data: Activity[]; current_page: number; last_page: number };
    wallets: { id: number; name: string }[];
    categories: { id: number; name: string; type: Kind }[];
    plan: Plan | null;
    plans: PlanOption[];
    comparePlan: number | null;
    demo: boolean;
    email: string;
    period: string;
    search: string;
    balances: Record<number, number | string>;
    limits: Record<number, string>;
    spending: Record<number, string>;
    goals: { id: number; name: string; target: string; saved: string }[];
    bills: Activity[];
    cards: Activity[];
    transfers: { id: number; source: number; destination: number; date: string; amount: string }[];
    preferences: { layout?: DashboardLayout | null; hidden: boolean; alerts: boolean; preferred_plan: number | null } | null;
    alerts: { id: number; title: string; date: string; period: string; unread: boolean; due: string; issued: string; category: string; card: string | null }[];
}>();

const preparingDemo = ref(props.demo && !props.wallets.length);
onMounted(() => {
    if (!preparingDemo.value) return;
    router.post(store.url(), { action: "demo", demo: true }, {
        replace: true,
        preserveScroll: true,
        onFinish: () => { preparingDemo.value = false; },
    });
});

const tabs = [
    { label: "Visão geral", icon: LayoutDashboard },
    { label: "Movimentações", icon: ArrowLeftRight },
    { label: "Saldo das contas", icon: Wallet },
    { label: "Faturas dos cartões", icon: CreditCard },
    { label: "Gastos por categoria", icon: ChartPie },
    { label: "Contas a pagar", icon: CalendarDays },
    { label: "Metas financeiras", icon: Target },
    { label: "Transferências", icon: ArrowLeftRight },
    { label: "Notificações", icon: Bell },
    { label: "Perfil", icon: UserRound },
    { label: "Assinatura", icon: Landmark },
    { label: "Configurações", icon: Settings },
];

const tab = ref(props.comparePlan ? 10 : props.activities.current_page > 1 ? 1 : 0);
const planDialog = ref<HTMLDialogElement>();

const menu = ref("");
const hidden = computed(() => props.preferences?.hidden ?? false);
const search = ref(props.search);
const deposit = ref<Record<number, string>>({});
const draft = ref(props.name);
const day = ref("");
const unread = computed(() => props.alerts.filter((a) => a.unread).length);
const bell = ref<HTMLButtonElement>();
function alertDate(issued: string) {
    const day = issued.slice(0, 10);
    const age = (Date.parse(props.today) - Date.parse(day)) / 86400000;
    return age === 0 ? "Hoje" : age === 1 ? "Ontem" : shortDate(day);
}
function openBill(due: string) {
    selectTab(5);
    visit(due.slice(0, 7));
    day.value = due;
}
function dismissAlert(id: number) {
    router.post(store.url(), { action: "dismiss", id, demo: props.demo, period: props.period }, {
        preserveScroll: true, only: ["alerts"],
    });
}
const calendar = computed(() => {
    const d = new Date(props.period + "-01T12:00:00");
    return { offset: d.getDay(), days: new Date(d.getFullYear(), d.getMonth() + 1, 0).getDate() };
});
const walletName = (id: number) => props.wallets.find((w) => w.id === id)?.name;
const expenseCategories = computed(() => props.categories.filter((c) => c.type === "expense"));
const groups = computed(() =>
    Array.from(new Set(props.cards.map((r) => r.card_label))).map((label) => {
        const rows = props.cards.filter((r) => r.card_label === label);
        return { label, rows, open: rows.reduce((n, r) => n + (r.status === "paid" ? 0 : Math.round(Number(r.amount) * 100)), 0) / 100 };
    }),
);
function visit(period = props.period, page = 1, query = "") {
    if (!period) return;
    day.value = "";
    search.value = query;
    router.get(home.url(), { period, page, search: query, demo: Number(props.demo) }, { preserveState: true });
}
function selectTab(index: number) {
    mobileOpen.value = false;
    window.scrollTo(0, 0);
    menu.value = "";
    day.value = "";
    actionForm.reset();
    actionForm.clearErrors();
    tab.value = index;
    if (index === 0 && (props.activities.current_page > 1 || props.search)) visit();
}
const actionForm = useForm({ name: "", amount: "", source: "", destination: "", date: props.today, target: "", category_id: "" });
function run(action: string, fields: Record<string, string | number | boolean | null> = {}) {
    if (actionForm.processing) return;
    if (action === "delete" && !window.confirm("Excluir este lançamento?")) return;
    actionForm
        .transform((data) => ({
            ...data,
            amount: String(data.amount).replace(",", "."),
            target: String(data.target).replace(",", "."),
            action,
            period: action === "transfer" ? data.date.slice(0, 7) : props.period,
            demo: props.demo,
            ...fields,
        }))
        .post(store.url(), {
            preserveScroll: true,
            onSuccess: () => {
                actionForm.reset();
                deposit.value = {};
                search.value = "";
                day.value = "";
            },
        });
}
const dialog = ref<HTMLDialogElement>();
const form = useForm({
    type: "income" as Kind,
    description: "",
    amount: "",
    due_at: props.today,
    wallet_id: props.wallets[0]?.id ?? null,
    category_id: null as number | null,
    id: 0,
    card_label: "",
    status: "paid" as "paid" | "unpaid",
});
const options = computed(() => props.categories.filter((c) => c.type === form.type));
function openEntry(type: Kind, row?: Activity) {
    menu.value = "";
    form.reset();
    form.clearErrors();
    form.type = type;
    form.wallet_id = props.wallets[0]?.id ?? null;
    form.category_id = options.value[0]?.id ?? null;
    if (tab.value === 3 || tab.value === 5) form.status = "unpaid";
    form.due_at = day.value || (props.period === props.today.slice(0, 7) ? props.today : props.period + "-01");
    if (row)
        Object.assign(form, {
            id: row.id,
            description: row.description,
            amount: row.amount,
            due_at: row.due_at,
            category_id: row.category_id,
            wallet_id: row.wallet_id,
            status: row.status,
            card_label: row.card_label ?? "",
        });
    dialog.value?.showModal();
}
function save() {
    form.transform((data) => ({ ...data, amount: String(data.amount).replace(",", "."), demo: props.demo, period: data.due_at.slice(0, 7) })).post(
        store.url(),
        {
            onSuccess: () => {
                dialog.value?.close();
                day.value = "";
            },
        },
    );
}

const currency = new Intl.NumberFormat("pt-BR", { style: "currency", currency: "BRL" });
const money = (v: number | string) => (hidden.value ? "••••••" : currency.format(Number(v)));
const collapsed = ref(typeof window !== "undefined" && localStorage.getItem("realizze:rail") === "1");
const mobileOpen = ref(false);
function toggleRail() {
    collapsed.value = !collapsed.value;
    localStorage.setItem("realizze:rail", collapsed.value ? "1" : "0");
}
const isoDay = (n: number) => props.period + "-" + String(n).padStart(2, "0");
const billDays = computed(() => new Set(props.bills.map(b => b.due_at)));
const selectedBills = computed(() => props.bills.filter(b => !day.value || day.value === b.due_at));
const billStats = computed(() => [
    { label: "Total em aberto", icon: Wallet, rows: props.bills },
    { label: "Em atraso", icon: Clock, rows: props.bills.filter(b => b.due_at < props.today) },
    { label: "A vencer", icon: CalendarDays, rows: props.bills.filter(b => b.due_at >= props.today) },
].map(s => ({ ...s, total: s.rows.reduce((sum, b) => sum + Math.round(Number(b.amount) * 100), 0) / 100 })));
function changeMonth(step: number) {
    const month = new Date(date.value);
    month.setMonth(month.getMonth() + step);
    visit(month.getFullYear() + "-" + String(month.getMonth() + 1).padStart(2, "0"));
}

type DashboardLayout = { cards: string[]; chart: boolean; recent: boolean; compact: boolean };
type Block = { key: string; tab: number; title: string; empty: string;
    rows: { label: string | null; value: number | string; target?: string }[] };
const overview = computed<Block[]>(() => [
    { key: "bills", tab: 5, title: "Despesas a pagar", empty: "Adicionar conta a pagar",
        rows: props.bills.slice(0, 3).map(b => ({ label: shortDate(b.due_at) + " · " + b.description, value: b.amount })) },
    { key: "wallets", tab: 2, title: "Minhas contas", empty: "Adicionar uma conta",
        rows: props.wallets.slice(0, 3).map(w => ({ label: w.name, value: props.balances[w.id] ?? 0 })) },
    { key: "cards", tab: 3, title: "Faturas em aberto", empty: "Ver cartões e compras",
        rows: groups.value.filter(g => g.open > 0).slice(0, 3).map(g => ({ label: g.label, value: g.open })) },
    { key: "spending", tab: 4, title: "Maiores gastos", empty: "Definir limites de gastos",
        rows: expenseCategories.value.map(c => ({ label: c.name, value: Number(props.spending[c.id] ?? 0) }))
            .filter(c => c.value > 0).sort((a, b) => b.value - a.value).slice(0, 3) },
    { key: "goals", tab: 6, title: "Metas financeiras", empty: "Criar uma meta",
        rows: props.goals.slice(0, 3).map(g => ({ label: g.name, value: g.saved, target: g.target })) },
    { key: "limits", tab: 4, title: "Limites por categoria", empty: "Definir um limite",
        rows: expenseCategories.value.filter(c => Number(props.limits[c.id]) > 0).slice(0, 3)
            .map(c => ({ label: c.name, value: props.spending[c.id] ?? 0, target: props.limits[c.id] })) },
]);
const defaults = (): DashboardLayout => ({ cards: overview.value.map(b => b.key), chart: true, recent: true, compact: false });
const layout = computed(() => props.preferences?.layout ?? defaults());
const ordered = (keys: string[]) => overview.value.filter(b => keys.includes(b.key)).sort((a,b) => keys.indexOf(a.key) - keys.indexOf(b.key));
const editor = ref<HTMLDialogElement>();
const draftLayout = useForm(defaults());
function customize() {
    draftLayout.clearErrors();
    Object.assign(draftLayout, layout.value, { cards: [...layout.value.cards] });
    editor.value?.showModal();
}
function moveCard(index: number, step: number) {
    const cards = draftLayout.cards;
    cards.splice(index + step, 0, ...cards.splice(index, 1));
}
function saveLayout() {
    draftLayout.transform(data => ({ ...data, action: "layout", demo: props.demo }))
        .post(store.url(), { preserveScroll: true, onSuccess: () => { editor.value?.close(); } });
}

const summary = computed(() => {
    const income = Number(props.totals.income ?? 0);
    const expense = Number(props.totals.expense ?? 0);

    return [
        {
            type: "income",
            label: "Entradas",
            value: income,
        },
        {
            type: "expense",
            label: "Saídas",
            value: expense,
        },
        {
            type: "balance",
            label: "Saldo geral",
            value: Object.values(props.balances).reduce<number>((sum, b) => sum + Math.round(Number(b) * 100), 0) / 100,
        },
    ] as const;
});

const date = computed(() => new Date(props.period + "-01T12:00:00"));

const bars = computed(() => {
    const days = new Date(date.value.getFullYear(), date.value.getMonth() + 1, 0).getDate();
    const weeks = Array.from({ length: Math.ceil(days / 7) }, (_, i) => ({
        period: i * 7 + 1 + "–" + Math.min(days, i * 7 + 7),
        income: 0,
        expense: 0,
    }));
    for (const row of props.month) weeks[Math.floor((row.day - 1) / 7)][row.type] += Number(row.total);
    return weeks;
});

const max = computed(() => Math.max(0.01, ...bars.value.flatMap((b) => [b.income, b.expense])));
const kinds = ["income", "expense"] as const;
</script>
<template>
    <Head :title="tabs[tab].label + ' — Realizze'" />

    <div class="workspace" :class="{narrow:collapsed}" @click="menu = ''" @keydown.esc="menu = ''; mobileOpen = false">
                    <button v-if="mobileOpen" aria-label="Fechar menu" class="fixed inset-0 z-40 bg-black/35 lg:hidden" @click="mobileOpen = false"></button>
        <nav aria-label="Painel" class="rail" :class="{opened:mobileOpen}">
            <div class="rail-head">
                <Link :href="home()" class="rail-label"><img src="/images/brand/realizze.svg" class="w-28" alt="Realizze"/></Link>
                                    <button class="hidden rounded-md p-1 hover:bg-white/10 lg:block" :aria-label="collapsed ? 'Expandir menu' : 'Recolher menu'" :aria-expanded="!collapsed" @click="toggleRail">
                        <component :is="collapsed ? PanelLeftOpen : PanelLeftClose" class="size-5"/>
                    </button>
                    <button class="lg:hidden" aria-label="Fechar navegação" @click="mobileOpen = false"><X/></button>
            </div>
            <template v-for="(item,i) in tabs" :key="item.label">
                <p v-if="i === 0 || i === 2 || i === 8" class="rail-group">
                    <span class="rail-label">{{ i === 0 ? 'Principal' : i === 2 ? 'Finanças' : 'Minha conta' }}</span>
                </p>
                <button class="rail-item" :aria-current="tab === i ? 'page' : undefined" :title="item.label" :aria-label="item.label" @click="selectTab(i)">
                    <component :is="item.icon" class="size-[19px] shrink-0" :stroke-width="1.7"/>
                    <span class="rail-label">{{ item.label }}</span>
                </button>
            </template>
            <div class="mt-auto pt-7">
                <button aria-label="Comparar planos" class="rail-item bg-white/10" @click="planDialog?.showModal()">
                    <Landmark class="size-5 shrink-0 text-brand-300"/>
                    <span class="rail-label">Comparar planos</span>
                </button>
            </div>
        </nav>
        <header class="border-b border-[#dbe3f4] bg-white">
            <div class="mx-auto flex min-h-18 max-w-[1380px] flex-wrap items-center gap-2 px-4 py-3 sm:gap-4 lg:px-9">
                                <button class="lg:hidden" aria-label="Abrir menu" :aria-expanded="mobileOpen" @click="mobileOpen = true"><Menu /></button>
                <Link :href="home()" class="sm:hidden"><img src="/images/brand/realizze-green.svg" class="w-20" alt="Realizze"/></Link>
                <div v-if="tab < 8 && tab !== 6" class="period">
                    <button aria-label="Voltar um mês" @click="changeMonth(-1)"><ChevronLeft class="size-4"/></button>
                    <input type="month" aria-label="Mês de referência" :value="period" @change="visit(($event.target as HTMLInputElement).value)"/>
                    <button aria-label="Avançar um mês" @click="changeMonth(1)"><ChevronRight class="size-4"/></button>
                </div>
                <span class="mr-auto"></span>
                <button class="grid size-9 place-items-center rounded-full hover:bg-menta" :aria-label="hidden ? 'Mostrar valores' : 'Ocultar valores'" :disabled="actionForm.processing" @click="run('settings', {hidden: !hidden, alerts: preferences?.alerts ?? true})">
                    <component :is="hidden ? EyeOff : Eye" class="size-5"/>
                </button>
                <div class="relative" @click.stop @keydown.esc="menu = ''; bell?.focus()">
                    <button ref="bell" aria-label="Notificações" :aria-expanded="menu === 'alerts'" aria-controls="notifications"
                        class="relative grid size-9 place-items-center rounded-xl transition-colors hover:bg-white/15"
                        :class="{ 'bg-white !text-profundo hover:!bg-white': menu === 'alerts' }"
                        @click="menu = menu === 'alerts' ? '' : 'alerts'">
                        <Bell class="size-5" />
                        <span v-if="unread" class="absolute -top-0.5 -right-0.5 min-w-4 rounded-full bg-red-600 px-1 text-xs text-white">
                            {{ unread }}
                        </span>
                    </button>
                    <section v-if="menu === 'alerts'" id="notifications" aria-label="Notificações"
                        class="fixed inset-x-2 top-14 z-30 flex max-h-[min(390px,calc(100dvh-76px))] flex-col overflow-hidden rounded-[20px] bg-white text-[#252638] shadow-[0_8px_38px_#16244224] sm:absolute sm:inset-x-auto sm:top-12 sm:-right-32 sm:w-[420px]">
                        <div class="flex shrink-0 items-center justify-between py-3 pr-5 pl-4">
                            <h2 class="text-lg font-bold">Notificações</h2>
                            <button aria-label="Configurações de notificações" class="grid size-10 place-items-center rounded-xl bg-[#eaf1ff] text-indigo-600 hover:bg-indigo-100"
                                @click="selectTab(11)">
                                <Settings class="size-[18px]" />
                            </button>
                        </div>
                        <div class="min-h-0 overflow-y-auto overscroll-contain px-3 pb-3 [scrollbar-gutter:stable]">
                            <ul class="space-y-0.5">
                                <li v-for="a in alerts" :key="a.id" class="group relative rounded-lg transition-colors hover:bg-[#edf0f8] focus-within:bg-[#edf0f8]"
                                    :class="a.unread ? 'bg-[#f4f5f9]' : 'bg-white'">
                                    <button class="flex min-h-24 w-full items-center gap-3 py-4 pr-16 pl-3 text-left leading-[1.35]" @click="openBill(a.due)">
                                        <span class="grid size-12 shrink-0 place-items-center rounded-xl border-2 border-[#cfd4ed] bg-white"
                                            :class="a.due < today ? 'text-rose-600' : a.card ? 'text-indigo-600' : 'text-floresta'">
                                            <component :is="a.card ? CreditCard : activityIcon({category:a.category,description:a.title,type:'expense'})" class="size-6" />
                                        </span>
                                        <span class="min-w-0 wrap-anywhere">
                                            <span class="block" :class="a.unread ? 'font-bold' : 'font-medium'">{{ a.title }}</span>
                                            <span class="mt-0.5 block text-slate-700">
                                                {{ a.card ? 'Fatura de ' + a.card : 'Sua conta' }}
                                                {{ a.due === today ? 'vence hoje.' : a.due < today ? 'venceu em ' + a.date + '.' : 'vence em ' + a.date + '.' }}
                                            </span>
                                        </span>
                                    </button>
                                    <time :datetime="a.issued.slice(0,10)" class="pointer-events-none absolute top-4 right-3 text-xs text-[#64698b]">{{ alertDate(a.issued) }}</time>
                                    <button :aria-label="'Dispensar aviso de ' + a.title" title="Dispensar aviso" @click="dismissAlert(a.id)"
                                        class="absolute right-1.5 bottom-2 grid size-9 place-items-center rounded-lg text-[#64698b] transition-opacity hover:bg-white hover:text-red-700 focus-visible:opacity-100 [@media(hover:hover)]:opacity-0 group-hover:opacity-100 group-focus-within:opacity-100">
                                        <Trash2 class="size-4" />
                                    </button>
                                </li>
                            </ul>
                            <p v-if="!alerts.length" class="rounded-lg bg-[#f4f5f9] p-5 text-center text-slate-600">
                                {{ preferences?.alerts === false ? "Avisos desativados nas configurações." : "Nenhuma notificação no momento." }}
                            </p>
                            <button class="w-full pt-4 pb-1 font-semibold text-floresta hover:underline" @click="selectTab(8)">Ver todas as notificações</button>
                        </div>
                    </section>
                </div>

                <Link href="/" class="hidden sm:block" aria-label="Site do Realizze">
                    <LayoutGrid class="size-4" />
                </Link>

                <div class="relative" @click.stop>
                    <button aria-label="Menu do perfil" class="flex items-center gap-2" :aria-expanded="menu === 'profile'" @click="menu = menu === 'profile' ? '' : 'profile'">
                        <span class="grid size-9 place-items-center rounded-full bg-[#e6edff] font-bold text-petroleo">{{ name.slice(0,1).toUpperCase() }}</span>
                        <span class="hidden max-w-32 truncate sm:block"> {{ name.split(" ")[0] }} </span>
                        <ChevronDown class="hidden sm:block size-4" />
                    </button>

                    <div
                        v-if="menu === 'profile'"
                        class="absolute top-10 right-0 z-10 grid w-48 rounded-md border border-slate-200 bg-white p-2 text-slate-700 shadow-md"
                    >
                        <button class="flex items-center gap-2 p-3 hover:bg-slate-50" @click="selectTab(9)">
                            <UserRound class="size-4" />Meu perfil
                        </button>
                        <button class="flex items-center gap-2 p-3 hover:bg-slate-50" @click="selectTab(11)">
                            <Settings class="size-4" />Configurações
                        </button>
                        <Link :href="logout()" as="button" class="flex items-center gap-2 p-3 hover:bg-slate-50"><LogOut class="size-4" />Sair</Link>
                    </div>
                </div>
            </div>
        </header>

        <div class="mx-auto max-w-[1380px] px-4 pt-6 pb-16 lg:px-9 lg:pt-8">
            <p v-if="preparingDemo" role="status" class="py-12 text-center text-petroleo">Preparando sua demonstração…</p>
            <main v-else class="min-w-0">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600">
                    <span class="flex items-center gap-2"><span class="size-2 rounded-full" :class="demo ? 'bg-amber-400' : 'bg-emerald-500'"></span>{{ demo ? 'Demonstração · Dados fictícios' : 'Finanças pessoais' }}</span>
                    <Link v-if="demo" :href="home({ query: { demo: 0 } })" class="font-semibold text-petroleo hover:underline">
                        Acessar meus dados
                    </Link>
                </div>

                <p v-for="e in actionForm.errors" :key="e" role="alert" class="mb-3 text-red-700">{{ e }}</p>
                <p v-if="actionForm.recentlySuccessful" role="status" class="mb-2 text-green-800">Alteração salva.</p>

                <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                    <h1 class="text-[clamp(1.6rem,2.3vw,2.1rem)] font-bold tracking-[-.045em]">{{ tabs[tab].label }}</h1>
                    <div v-if="tab < 2" class="flex flex-wrap items-center gap-2 font-semibold">
                        <button v-if="tab === 0" class="tool" aria-label="Personalizar painel" title="Personalizar painel" @click="customize">
                            <SlidersHorizontal class="size-4"/><span class="hidden sm:inline">Personalizar</span>
                        </button>
                        <button class="tool" @click="openEntry('income')"><CirclePlus class="size-4 text-brand-700"/>Receita</button>
                        <button class="tool solid" @click="openEntry('expense')"><Plus class="size-4"/>Despesa</button>
                    </div>
                    <button v-if="tab === 5" class="tool solid" @click="openEntry('expense')"><Plus class="size-4"/>Nova conta</button>
                </div>

                <template v-if="tab === 0 || tab === 2">
                    <div class="mb-5 grid gap-5" :class="{'xl:grid-cols-2':tab === 2 || layout.chart}">
                        <section class="balance">
                            <svg aria-hidden="true" class="pointer-events-none absolute inset-0 size-full" viewBox="0 0 500 260" preserveAspectRatio="none">
                                <path v-for="n in 22" :key="n" :transform="'translate('+n*5+' '+n*4+')'" d="M165 302 C 208 60 366 226 403 -30" fill="none" stroke="#abc3ff" stroke-opacity=".19" />
                            </svg>
                            <button class="relative flex items-center gap-2 self-start font-medium text-white/90" @click="selectTab(2)">
                                <Wallet class="size-5"/>Saldo geral<ArrowUpRight class="size-4"/>
                            </button>
                            <strong class="relative my-4 text-[clamp(1.8rem,3vw,2.75rem)] tracking-[-.045em] wrap-anywhere">{{ money(summary[2].value) }}</strong>
                            <div class="relative mt-auto flex flex-wrap gap-x-10 gap-y-3 border-t border-white/20 pt-5">
                                <button v-for="item in summary.slice(0,2)" :key="item.type" class="text-left" @click="selectTab(1)">
                                    <span class="mb-1 flex items-center gap-1 text-xs text-white/85">
                                        <ArrowDownLeft v-if="item.type === 'income'" class="size-4 text-[#bcf69b]"/><ArrowUpRight v-else class="size-4 text-[#ffb497]"/>{{ item.label }}
                                    </span>
                                    <strong class="text-base">{{ money(item.value) }}</strong>
                                </button>
                            </div>
                        </section>
                                            <section v-if="tab === 2 || layout.chart" class="surface">
                        <div class="flex items-center justify-between px-5 pt-5">
                            <h2 class="font-bold">Fluxo do mês</h2>
                            <span class="text-xs text-slate-500 first-letter:uppercase">
                                {{ date.toLocaleDateString("pt-BR", { month: "long", year: "numeric" }) }}
                            </span>
                        </div>

                        <div v-if="month.length && !hidden" class="p-5">
                            <div class="mb-4 flex justify-end gap-4 text-xs">
                                <span class="text-emerald-700">● Entradas</span>
                                <span class="text-orange-700">● Saídas</span>
                            </div>
                            <div class="flex h-32 items-end border-b border-slate-200 bg-[repeating-linear-gradient(to_top,#eef2f6_0_1px,transparent_1px_25%)]">
                                <div v-for="bar in bars" :key="bar.period" class="flex h-full flex-1 items-end justify-center gap-1">
                                    <div
                                        v-for="kind in kinds"
                                        :key="kind"
                                        class="w-1/5 max-w-7 rounded-t-md"
                                        :class="kind === 'income' ? 'bg-[#159777]' : 'bg-[#ffac79]'"
                                        :style="{ height: (bar[kind] / max) * 100 + '%' }"
                                        :title="bar.period + ' · ' + (kind === 'income' ? 'Entradas' : 'Saídas') + ' ' + money(bar[kind])"
                                    />
                                </div>
                            </div>
                            <div class="mt-2 flex text-center text-xs text-slate-500">
                                <span v-for="bar in bars" :key="bar.period" class="flex-1">{{ bar.period }}</span>
                            </div>
                        </div>
                        <p v-else class="grid min-h-44 place-items-center p-6 text-center text-slate-500">
                            {{ hidden ? "Valores ocultos" : "Suas entradas e saídas deste mês aparecerão aqui." }}
                        </p>
                    </section>
                    </div>
                                        <div v-if="tab === 0 && layout.cards.length" class="mb-5 grid gap-5 md:grid-cols-2">
                        <button v-for="block in ordered(layout.cards)" :key="block.key" @click="selectTab(block.tab)"
                            class="surface group flex min-w-0 flex-col text-left transition hover:border-brand-400 hover:shadow-sm"
                            :class="layout.compact ? 'p-3' : 'p-5'">
                            <span class="mb-3 flex w-full items-center gap-3 text-base font-bold">
                                <span class="rounded-xl bg-[#e6edff] p-2 text-petroleo"><component :is="tabs[block.tab].icon" class="size-5"/></span>
                                {{ block.title }} <ChevronRight class="ml-auto size-5 text-slate-400 group-hover:text-brand-700"/>
                            </span>
                            <span v-for="(row, i) in block.rows" :key="i" class="w-full border-t border-gray-100" :class="layout.compact ? 'py-1' : 'py-3'">
                                <span class="flex items-center justify-between gap-2">
                                    <span v-if="block.key === 'bills'" class="rounded-md bg-amber-50 px-2 py-1 text-xs font-semibold text-amber-900">{{ shortDate(bills[i].due_at) }}</span>
                                    <span v-else-if="block.key === 'cards'" class="h-4 w-6 rounded bg-gradient-to-tr from-[#152554] to-[#7691ff]"></span>
                                    <span v-else class="size-2 rounded-full" :style="{background:['#294fff','#ffad76','#8191df'][i]}"></span>
                                    <span class="mr-auto truncate text-slate-600">{{ block.key === 'bills' ? bills[i].description : row.label }}</span>
                                    <strong class="tabular-nums">{{ money(row.value) }}<small v-if="row.target && !hidden" class="font-normal text-slate-500"> / {{ money(row.target) }}</small></strong>
                                </span>
                                <span v-if="Number(row.target) > 0 && !hidden" class="mt-2 block h-1.5 overflow-hidden rounded-full bg-gray-100">
                                    <span class="block h-full rounded-full" :class="block.key === 'limits' && Number(row.value) > Number(row.target) ? 'bg-red-500' : 'bg-brand-600'" :style="{width: Math.min(100, Number(row.value) / Number(row.target) * 100) + '%'}"></span>
                                </span>
                            </span>
                            <span v-if="!block.rows.length" class="my-auto py-3 font-semibold text-floresta">{{ block.empty }} →</span>
                        </button>
                    </div>
                    <div v-if="tab === 0 && layout.recent" class="mb-3 flex flex-wrap items-center justify-between gap-2">
                        <h2 class="text-lg font-semibold">Últimas atividades</h2>
                        <button type="button" class="flex items-center gap-1 py-2 text-sm font-semibold text-floresta hover:underline"
                            @click="selectTab(1)">
                            Conferir todas <ArrowRight class="size-4" />
                        </button>
                    </div>
                </template>

                <section v-if="tab === 1 || (tab === 0 && layout.recent)" class="@container rounded-2xl border border-gray-200 bg-white px-3" :class="{ 'mt-6': tab === 1 }" aria-label="Atividades financeiras">
                    <form v-if="tab === 1" class="flex gap-2 p-4" @submit.prevent="visit(period, 1, search)">
                        <input v-model="search" aria-label="Buscar descrição" placeholder="Buscar descrição" /><button class="primary"><Search class="mr-2 inline size-4" aria-hidden="true"/>Buscar</button>
                    </form>
                    <ul class="text-[#303145]">
                        <li v-for="row in activities.data.slice(0, tab === 0 ? 6 : 15)" :key="row.id"
                            class="activity rounded-lg transition-colors hover:bg-slate-50 focus-within:bg-slate-50"
                            :class="{ editable: tab === 1 }">
                            <span class="grid size-10 place-items-center rounded-full border-2 border-[#cfd4ea] [grid-area:icon] @2xl:size-12">
                                <component :is="activityIcon(row)" class="size-5" :stroke-width="1.7" aria-hidden="true" />
                            </span>
                            <div class="min-w-0 wrap-anywhere [grid-area:detail]">
                                <h3 class="font-semibold">{{ row.description }}</h3>
                                <p class="mt-0.5 flex items-baseline gap-1 text-[#666b93]">
                                    <time :datetime="row.due_at" :title="row.date" class="shrink-0">{{ shortDate(row.due_at) }}</time>
                                    <span aria-hidden="true">·</span>
                                    <span class="min-w-0">{{ row.category }}</span>
                                </p>
                            </div>
                            <span class="flex min-w-0 items-center gap-1.5 wrap-anywhere text-[#666b93] [grid-area:account]">
                                <component :is="row.card_label ? CreditCard : Wallet" class="size-4 shrink-0 text-floresta" aria-hidden="true" />
                                {{ row.card_label || row.wallet }}
                            </span>
                            <span class="flex items-center justify-self-end gap-1 font-semibold [grid-area:status] @2xl:justify-self-start"
                                :class="row.status === 'paid' ? 'text-green-700' : 'text-amber-700'">
                                <Check v-if="row.status === 'paid'" class="size-4 rounded-full bg-green-700 p-0.5 text-white" :stroke-width="3" aria-hidden="true" />
                                <Clock v-else class="size-4" aria-hidden="true" />
                                {{ row.status === "unpaid" ? "Pendente" : row.type === "income" ? "Recebido" : "Pago" }}
                            </span>
                            <strong class="text-right font-semibold tabular-nums [grid-area:value]" :class="{ 'text-green-700': row.type === 'income' }">
                                {{ row.type === "income" ? "+" : "−" }} {{ money(row.amount) }}
                            </strong>
                            <div v-if="tab === 1" class="flex justify-end [grid-area:actions]">
                                <button :aria-label="'Editar ' + row.description" class="p-2 hover:text-floresta" @click="openEntry(row.type, row)"><Pencil class="size-4" /></button>
                                <button :aria-label="'Excluir ' + row.description" class="p-2 hover:text-red-700" @click="run('delete', { id: row.id })"><Trash2 class="size-4" /></button>
                            </div>
                        </li>
                    </ul>

                    <p v-if="!activities.data.length" class="p-6 text-center text-slate-500">Nenhuma movimentação registrada.</p>

                    <div v-if="tab === 1 && activities.last_page > 1" class="flex justify-center gap-5 border-t border-slate-200 py-4">
                        <Link
                            v-if="activities.current_page > 1"
                            :href="home({ query: { period, search: props.search, demo: Number(demo), page: activities.current_page - 1 } })"
                            preserve-state
                        >
                            Anterior
                        </Link>
                        {{ activities.current_page }} de {{ activities.last_page }}
                        <Link
                            v-if="activities.current_page < activities.last_page"
                            :href="home({ query: { period, search: props.search, demo: Number(demo), page: activities.current_page + 1 } })"
                            preserve-state
                        >
                            Próxima
                        </Link>
                    </div>
                </section>
                <section v-else-if="tab === 2" class="panel">
                    <h2>Saldo por conta até o fim do mês</h2>
                    <div v-for="w in wallets" :key="w.id" class="line">
                        <span>{{ w.name }}</span><strong>{{ money(balances[w.id] ?? 0) }}</strong>
                    </div>
                    <form @submit.prevent="run('wallet')">
                        <label>Nome da conta<input required maxlength="60" v-model.trim="actionForm.name" placeholder="Ex. Poupança" /></label
                        ><button class="primary">Adicionar conta</button>
                    </form>
                </section>
                <section v-else-if="tab === 5" class="mt-5">
                    <div class="surface bill-summary">
                        <div v-for="(stat,i) in billStats" :key="stat.label" class="flex items-center gap-3 p-5">
                            <span class="grid size-11 shrink-0 place-items-center rounded-full" :class="['bg-white/15','bg-rose-50 text-rose-700','bg-amber-50 text-amber-700'][i]">
                                <component :is="stat.icon" class="size-5"/>
                            </span>
                            <div>
                                <div class="text-xs font-medium">{{ stat.label }} · {{ stat.rows.length }}</div>
                                <strong class="mt-1 block text-xl tabular-nums" :class="{'text-rose-700': i === 1 && stat.rows.length}">{{ money(stat.total) }}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="mt-5 grid items-start gap-5 xl:grid-cols-[1.2fr_1fr]">
                        <div class="surface p-4 sm:p-6 xl:col-start-2 xl:row-start-1">
                            <div class="mb-5 flex items-center justify-between">
                                <button aria-label="Mês anterior" class="rounded-lg p-2 hover:bg-menta" @click="changeMonth(-1)"><ChevronLeft class="size-5"/></button>
                                <h2 class="font-bold first-letter:uppercase">{{ date.toLocaleDateString('pt-BR',{month:'long',year:'numeric'}) }}</h2>
                                <button aria-label="Próximo mês" class="rounded-lg p-2 hover:bg-menta" @click="changeMonth(1)"><ChevronRight class="size-5"/></button>
                            </div>
                            <div class="grid grid-cols-7 gap-1 text-center">
                                <span v-for="d in ['Dom','Seg','Ter','Qua','Qui','Sex','Sáb']" :key="d" class="pb-2 text-xs text-slate-500">{{ d }}</span>
                                <button v-for="d in calendar.days" :key="d" :style="d === 1 ? {gridColumnStart: calendar.offset+1} : {}"
                                    :aria-pressed="day === isoDay(d)" :aria-current="today === isoDay(d) ? 'date' : undefined"
                                    :aria-label="shortDate(isoDay(d)) + (billDays.has(isoDay(d)) ? ', com pendências' : '')"
                                    class="relative h-12 rounded-xl pb-1 transition hover:ring-1 hover:ring-brand-600"
                                    :class="[day === isoDay(d) ? 'bg-petroleo text-white' : billDays.has(isoDay(d)) ? 'bg-menta font-bold' : '', today === isoDay(d) ? 'ring-1 ring-brand-600' : '']"
                                    @click="day = day === isoDay(d) ? '' : isoDay(d)">
                                    {{ d }}
                                    <span v-if="billDays.has(isoDay(d))" class="absolute bottom-1.5 left-1/2 size-1.5 -translate-x-1/2 rounded-full" :class="isoDay(d) < today ? 'bg-rose-500' : 'bg-emerald-500'"></span>
                                </button>
                            </div>
                            <div class="mt-4 flex gap-4 border-t border-gray-100 pt-4 text-xs text-slate-600">
                                <span class="flex items-center gap-2"><i class="size-2 rounded-full bg-rose-500"></i>Em atraso</span>
                                <span class="flex items-center gap-2"><i class="size-2 rounded-full bg-emerald-500"></i>A vencer</span>
                            </div>
                        </div>
                        <div class="surface p-5 sm:p-6 xl:col-start-1 xl:row-start-1">
                                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                <h2 class="text-base font-bold">{{ day ? 'Vencimentos de ' + shortDate(day) : 'Agenda de pagamentos' }}</h2>
                                <button v-if="day" class="text-sm font-semibold text-petroleo hover:underline" @click="day = ''">Ver mês todo</button>
                            </div>
                            <article v-for="r in selectedBills" :key="r.id" class="mt-5 border-t border-gray-100 pt-5">
                                <div class="flex items-center gap-3">
                                    <div class="grid size-12 shrink-0 place-content-center rounded-xl bg-[#eff3ff] text-center">
                                        <strong class="text-lg leading-tight">{{ r.due_at.slice(-2) }}</strong>
                                        <span class="text-[10px] font-bold uppercase">{{ months[Number(r.due_at.slice(5,7))-1] }}</span>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <strong class="wrap-anywhere">{{ r.description }}</strong>
                                        <p class="mt-1 text-xs text-slate-500">{{ r.category }} · {{ r.wallet }}</p>
                                    </div>
                                    <strong class="tabular-nums">{{ money(r.amount) }}</strong>
                                </div>
                                <div class="mt-3 flex flex-wrap items-center gap-2">
                                    <span class="mr-auto rounded-lg px-2 py-1 text-xs font-semibold" :class="r.due_at < today ? 'bg-rose-50 text-rose-700' : 'bg-menta text-petroleo'">
                                        {{ r.due_at === today ? 'Vence hoje' : (r.due_at < today ? 'Venceu em ' : 'Vence em ') + shortDate(r.due_at) }}
                                    </span>
                                    <button class="flex items-center gap-1 rounded-lg bg-menta px-2 py-2 text-xs font-bold text-petroleo hover:bg-brand-100" @click="run('pay',{id:r.id})"><Check class="size-4"/>Marcar como paga</button>
                                    <button :aria-label="'Editar ' + r.description" class="p-1.5" @click="openEntry('expense',r)"><Pencil class="size-4"/></button>
                                    <button :aria-label="'Excluir ' + r.description" class="p-1.5 text-red-700" @click="run('delete',{id:r.id})"><Trash2 class="size-4"/></button>
                                </div>
                            </article>
                            <div v-if="!selectedBills.length" class="py-10 text-center">
                                <CalendarDays class="mx-auto mb-4 text-brand-700"/>
                                <p>Nenhuma conta pendente {{ day ? 'neste dia' : 'neste mês' }}.</p>
                                <button class="mt-3 font-bold text-petroleo hover:underline" @click="openEntry('expense')">Adicionar conta</button>
                            </div>
                        </div>
                    </div>
                </section>
                <section v-else-if="tab === 3" class="panel">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <button class="text-brand-700" @click="visit(period.slice(0, 4) + '-06')">Ver junho de {{ period.slice(0, 4) }}</button>
                        <button class="primary" @click="openEntry('expense')">+ Compra no cartão</button>
                    </div>
                    <template v-for="group in groups" :key="group.label ?? ''">
                        <h2>{{ group.label }} · Em aberto {{ money(group.open) }}</h2>
                        <div v-for="r in group.rows" :key="r.id" class="line">
                            <div class="flex-1">
                                <strong>{{ r.description }}</strong>
                                <p :class="r.status === 'unpaid' && r.due_at < today ? 'text-red-700' : 'text-slate-500'">
                                    {{ r.date }} · {{ r.category }} · {{ r.wallet }}
                                </p>
                            </div>
                            <strong>{{ money(r.amount) }}</strong>
                            <template v-if="r.status === 'unpaid'">
                                <button class="text-brand-700" @click="run('pay', { id: r.id })">Marcar como paga</button>
                                <button aria-label="Editar" @click="openEntry('expense', r)"><Pencil class="size-4" /></button>
                                <button aria-label="Excluir" @click="run('delete', { id: r.id })"><Trash2 class="size-4" /></button> </template
                            ><span v-else class="text-green-800">Paga</span>
                        </div>
                        <p v-if="!group.rows.length">Nenhum vencimento pendente.</p>
                    </template>
                    <p v-if="tab === 3 && !cards.length">Nenhuma compra com vencimento neste mês.</p>
                </section>
                <section v-else-if="tab === 4" class="panel">
                    <p>Despesas pagas e pendentes por mês de vencimento.</p>
                    <form @submit.prevent="run('limit')">
                        <label
                            >Categoria<select v-model="actionForm.category_id" required>
                                <option value="" disabled>Selecione</option>
                                <option v-for="c in expenseCategories" :key="c.id" :value="c.id">{{ c.name }}</option>
                            </select></label
                        ><label>Limite mensal (R$)<input required inputmode="decimal" v-model="actionForm.amount" /></label
                        ><button class="primary">Salvar limite</button>
                    </form>
                    <div v-for="c in expenseCategories" :key="c.id">
                        <div class="flex justify-between gap-2">
                            <strong>{{ c.name }}</strong><span
                                >{{ money(spending[c.id] ?? 0) }} / {{ limits[c.id] ? money(limits[c.id]) : "Sem limite" }}</span
                            >
                        </div>
                        <progress
                            v-if="!hidden && limits[c.id]"
                            class="w-full"
                            :class="Number(spending[c.id]) > Number(limits[c.id]) ? 'accent-red-500' : 'accent-brand-700'"
                            :value="Number(spending[c.id] ?? 0)"
                            :max="Number(limits[c.id])"
                        />
                    </div>
                </section>
                <section v-else-if="tab === 6" class="panel">
                    <form @submit.prevent="run('goal')">
                        <label>Nome da meta<input required v-model="actionForm.name" /></label
                        ><label>Objetivo (R$)<input required inputmode="decimal" v-model="actionForm.target" /></label
                        ><button class="primary">Criar meta</button>
                    </form>
                    <p>Registre quanto já guardou. Esse acompanhamento não movimenta o saldo.</p>
                    <div v-for="g in goals" :key="g.id" class="rounded-lg border border-slate-200 p-4">
                        <h2>{{ g.name }} · {{ money(g.saved) }} de {{ money(g.target) }}</h2>
                        <progress v-if="!hidden" class="my-3 w-full accent-brand-700" :value="Number(g.saved)" :max="Number(g.target)" />
                        <p v-if="Number(g.saved) >= Number(g.target)" class="text-green-800">Meta alcançada!</p>
                        <form v-else @submit.prevent="run('deposit', { id: g.id, amount: deposit[g.id].replace(',', '.') })">
                            <label>Valor guardado (R$)<input required inputmode="decimal" v-model="deposit[g.id]" /></label
                            ><button class="primary">Registrar</button>
                        </form>
                    </div>
                </section>
                <section v-else-if="tab === 7" class="panel">
                    <button v-if="wallets.length < 2" class="text-left text-brand-700" @click="selectTab(2)">
                        Cadastre duas contas para transferir →
                    </button>
                    <form v-else @submit.prevent="run('transfer')">
                        <label
                            >Origem<select required v-model="actionForm.source">
                                <option v-for="w in wallets" :key="w.id" :value="w.id">{{ w.name }}</option>
                            </select></label
                        >
                        <label
                            >Destino<select required v-model="actionForm.destination">
                                <option v-for="w in wallets" :key="w.id" :value="w.id" :disabled="w.id === Number(actionForm.source)">
                                    {{ w.name }}
                                </option>
                            </select></label
                        >
                        <label>Valor (R$)<input required inputmode="decimal" v-model="actionForm.amount" /></label>
                        <label>Data<input required type="date" :max="today" v-model="actionForm.date" /></label>
                        <button class="primary">Registrar transferência</button>
                    </form>
                    <h2>Transferências do mês</h2>
                    <p v-if="!transfers.length">Nenhuma transferência neste mês.</p>
                    <div v-for="t in transfers" :key="t.id" class="line">
                        <span>{{ t.date.split("-").reverse().join("/") }} · {{ walletName(t.source) }} → {{ walletName(t.destination) }}</span
                        ><strong>{{ money(t.amount) }}</strong>
                    </div>
                </section>
                <section v-else-if="tab === 8" class="panel">
                    <h2>Em atraso ou com vencimento nos próximos 7 dias</h2>
                    <button v-if="unread" class="text-left text-brand-700" @click="run('read')">Marcar todas como lidas</button>
                    <button
                        v-for="a in alerts"
                        :key="a.id"
                        class="line text-left"
                        @click="
                            selectTab(5);
                            visit(a.period);
                        "
                    >
                        <span :class="{ 'font-bold': a.unread }">{{ a.title }} · {{ a.date }}</span
                        >Ver conta →
                    </button>
                    <p v-if="!alerts.length">
                        {{ preferences?.alerts === false ? "Avisos desativados nas configurações." : "Nenhuma conta próxima do vencimento." }}
                    </p>
                </section>
                <section v-else-if="tab === 9" class="panel">
                    <p>{{ email }}</p>
                    <p v-if="demo">Volte aos seus dados para editar o perfil.</p>
                    <form v-else @submit.prevent="run('profile', { name: draft })">
                        <label>Nome completo<input required maxlength="100" v-model.trim="draft" /></label
                        ><button class="primary">Salvar perfil</button>
                    </form>
                </section>
                <section v-else-if="tab === 10" class="mt-6 grid min-w-0 gap-4">
                    <h2 class="font-bold">{{ plan ? "Plano atual · " + plan.name : "Sem assinatura ativa" }}</h2>
                    <p v-if="plan">
                        {{ money(plan.price) }} por {{ plan.period_label }} · Próximo vencimento
                        {{ plan.next_due_at?.split("-").reverse().join("/") ?? "não informado" }}
                    </p>
                    <p>Salve o plano de sua preferência. Essa escolha não gera cobrança nem altera a assinatura.</p>
                    <PlanTable :plans="plans" :initial="comparePlan" :preferred="preferences?.preferred_plan" v-slot="{ selected }">
                        <button class="primary w-full" :disabled="actionForm.processing"
                            @click="run('plan', { preferred_plan: preferences?.preferred_plan === selected.id ? null : selected.id })">
                            {{ preferences?.preferred_plan === selected.id ? "Remover preferência" : "Salvar preferência" }}
                        </button>
                    </PlanTable>
                    <Link :href="planos()" class="text-brand-700 underline">Conhecer planos</Link>
                </section>
                <section v-else-if="tab === 11" class="panel">
                    <h2>Privacidade e avisos</h2>
                    <label class="line"
                        >Ocultar valores no painel<input
                            type="checkbox"
                            :checked="hidden"
                            @change="run('settings', { hidden: !hidden, alerts: preferences?.alerts ?? true })"
                    /></label>
                    <label class="line"
                        >Receber avisos de vencimento no painel<input
                            type="checkbox"
                            :checked="preferences?.alerts ?? true"
                            @change="run('settings', { hidden, alerts: !(preferences?.alerts ?? true) })"
                    /></label>
                </section>
            </main>
        </div>

        <dialog ref="editor" aria-label="Personalizar painel" class="m-auto max-h-[90dvh] w-[min(94vw,480px)] rounded-2xl p-6 backdrop:bg-slate-950/40">
            <form class="layout-editor" @submit.prevent="saveLayout">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-bold">Personalizar painel</h2>
                    <button type="button" aria-label="Fechar" @click="editor?.close()"><X class="size-5"/></button>
                </div>
                <p class="my-4 text-slate-600">Escolha os cartões e use as setas para mudar a ordem.</p>
                <div v-for="(block,i) in [...ordered(draftLayout.cards), ...overview.filter(b => !draftLayout.cards.includes(b.key))]" :key="block.key" class="flex min-h-12 items-center border-b border-gray-100">
                    <label class="flex flex-1 items-center gap-3"><input type="checkbox" v-model="draftLayout.cards" :value="block.key"/>{{ block.title }}</label>
                    <template v-if="i < draftLayout.cards.length">
                        <button type="button" :aria-label="'Subir ' + block.title" class="p-2 disabled:opacity-25" :disabled="!i" @click="moveCard(i,-1)"><ArrowUp class="size-4"/></button>
                        <button type="button" :aria-label="'Descer ' + block.title" class="p-2 disabled:opacity-25" :disabled="i === draftLayout.cards.length-1" @click="moveCard(i,1)"><ArrowDown class="size-4"/></button>
                    </template>
                </div>
                <div class="my-5 grid gap-4">
                    <label class="flex gap-3"><input type="checkbox" v-model="draftLayout.chart"/>Gráfico mensal</label>
                    <label class="flex gap-3"><input type="checkbox" v-model="draftLayout.recent"/>Últimas atividades</label>
                    <label class="flex gap-3"><input type="checkbox" v-model="draftLayout.compact"/>Cartões compactos</label>
                </div>
                <p v-for="error in draftLayout.errors" :key="error" role="alert" class="text-red-700">{{ error }}</p>
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <button type="button" class="text-petroleo hover:underline" @click="Object.assign(draftLayout, defaults())">Restaurar padrão</button>
                    <button class="primary" :disabled="draftLayout.processing">Salvar painel</button>
                </div>
            </form>
        </dialog>

        <dialog ref="planDialog" aria-label="Comparar planos" class="m-auto max-h-[90dvh] w-[min(94vw,680px)] rounded-2xl p-5 backdrop:bg-slate-950/45">
            <div class="mb-4 flex items-center justify-between gap-4">
                <h2 class="text-xl font-bold">Planos do Realizze</h2>
                <button aria-label="Fechar planos" class="p-2" @click="planDialog?.close()"><X class="size-5" /></button>
            </div>
            <PlanTable :plans="plans" :preferred="preferences?.preferred_plan" v-slot="{ selected }">
                <Link :href="home({ query: { compare: selected.id, demo: Number(demo), period } })"
                    class="block rounded-xl bg-petroleo p-3 text-center font-bold text-white hover:bg-floresta">
                    Ver na minha assinatura
                </Link>
            </PlanTable>
        </dialog>
        <dialog ref="dialog" aria-labelledby="entry-title" class="entry-dialog m-auto w-[min(94vw,540px)] overflow-hidden p-0 text-brand-950">
            <form class="flex max-h-[90dvh] flex-col" @submit.prevent="save">
                <header class="flex items-center gap-3 border-b border-brand-100 px-5 py-4 sm:px-7 sm:py-5">
                    <span class="grid size-11 place-items-center rounded-2xl"
                        :class="form.type === 'income' ? 'bg-brand-100 text-brand-800' : 'bg-rose-50 text-rose-700'">
                        <component :is="form.type === 'income' ? ArrowDownLeft : tab === 3 ? CreditCard : ArrowUpRight" aria-hidden="true" />
                    </span>
                    <h2 id="entry-title" class="text-xl font-bold tracking-tight">
                        {{ form.id ? "Editar lançamento" : form.type === "income" ? "Nova receita" : tab === 3 ? "Compra no cartão" : "Nova despesa" }}
                    </h2>
                    <button type="button" aria-label="Fechar" class="ml-auto grid size-10 place-items-center rounded-full text-slate-500 hover:bg-brand-50 hover:text-brand-900" @click="dialog?.close()">
                        <X class="size-5" />
                    </button>
                </header>
                <div class="grid grid-cols-1 gap-4 overflow-y-auto overscroll-contain px-5 py-5 sm:grid-cols-2 sm:px-7 sm:py-6">
                    <label class="entry-value col-span-full rounded-2xl px-5 py-4"
                        :class="form.type === 'income' ? 'bg-brand-50 text-brand-800' : 'bg-rose-50 text-rose-800'">
                        {{ form.type === 'income' ? 'Valor da receita' : 'Valor da despesa' }}
                        <span class="mt-1 flex items-baseline gap-2">
                            <span class="text-xl font-bold">R$</span>
                            <input v-model="form.amount" inputmode="decimal" required pattern="[0-9]+([.,][0-9]{1,2})?"
                                placeholder="0,00" title="Informe o valor sem separador de milhar, por exemplo 1250,50" autofocus />
                        </span>
                    </label>
                    <label class="col-span-full">
                        <TextAlignStart class="mr-1 inline size-4 text-brand-800" aria-hidden="true" /> Descrição
                        <input v-model.trim="form.description" required maxlength="255"
                            :placeholder="form.type === 'income' ? 'Ex. Salário ou trabalho freelance' : 'Ex. Mercado ou aluguel'" />
                    </label>
                    <label>
                        <CalendarDays class="mr-1 inline size-4 text-brand-800" aria-hidden="true" /> {{ form.status === "paid" ? "Data" : "Vencimento" }}
                        <input v-model="form.due_at" type="date" required :max="form.status === 'paid' ? today : undefined" />
                    </label>
                    <label>
                        <component :is="activityIcon({ category: options.find(c => c.id === form.category_id)?.name ?? '', description: form.description, type: form.type })" class="mr-1 inline size-4 text-brand-800" aria-hidden="true" /> Categoria
                        <select v-model="form.category_id" required>
                            <option v-for="category in options" :key="category.id" :value="category.id">{{ category.name }}</option>
                        </select>
                    </label>
                    <label v-if="form.type === 'expense'">
                        <component :is="form.status === 'paid' ? CircleCheck : Clock" class="mr-1 inline size-4 text-brand-800" aria-hidden="true" /> Situação
                        <select v-model="form.status">
                            <option value="paid">Paga</option>
                            <option value="unpaid">A pagar</option>
                        </select>
                    </label>
                    <label v-if="form.type === 'expense'">
                        <CreditCard class="mr-1 inline size-4 text-brand-800" aria-hidden="true" /> Apelido do cartão <span v-if="tab !== 3" class="text-xs font-normal text-slate-500">(opcional)</span>
                        <input v-model.trim="form.card_label" :required="tab === 3" maxlength="50" placeholder="Ex. Cartão virtual" />
                    </label>
                    <label v-if="wallets.length" class="col-span-full">
                        <Wallet class="mr-1 inline size-4 text-brand-800" aria-hidden="true" /> Carteira
                        <select v-model="form.wallet_id" required>
                            <option v-for="wallet in wallets" :key="wallet.id" :value="wallet.id">{{ wallet.name }}</option>
                        </select>
                    </label>
                    <p v-else class="col-span-full flex items-center gap-3 rounded-xl bg-slate-50 p-3 text-sm leading-relaxed text-slate-600">
                        <Wallet aria-hidden="true" class="size-5 shrink-0 text-brand-800" />
                        <span>Ao salvar, vamos criar sua carteira <strong>Principal</strong>.</span>
                    </p>
                    <p v-if="!options.length" class="col-span-full text-rose-700">Nenhuma categoria cadastrada para este tipo.</p>
                </div>
                <footer class="border-t border-brand-100 px-5 py-4 sm:px-7 sm:py-5">
                    <p v-for="(error, field) in form.errors" :key="field" role="alert" class="mb-2 text-sm text-rose-700">{{ error }}</p>
                    <div class="flex items-center justify-end gap-2 sm:gap-3">
                        <button type="button" class="rounded-xl px-3 py-3 font-semibold text-slate-600 hover:bg-slate-100 sm:px-5" @click="dialog?.close()">Cancelar</button>
                        <button type="submit" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl bg-brand-800 px-4 py-2 font-bold text-white transition-colors hover:bg-brand-900 disabled:opacity-50 sm:px-6"
                            :disabled="form.processing || !options.length">
                            <Check class="hidden size-5 sm:block" aria-hidden="true" />
                            {{ form.processing ? 'Salvando…' : form.id ? 'Salvar alterações' : form.type === 'income' ? 'Salvar receita' : 'Salvar despesa' }}
                        </button>
                    </div>
                </footer>
            </form>
        </dialog>
    </div>
</template>

<style scoped>
.workspace { --rail: 254px; background:var(--color-brand-50); min-height:100dvh; color:#101631; font-size:14px; }
.rail { position:fixed; inset:0 auto 0 0; z-index:50; width:var(--rail); display:flex; flex-direction:column; overflow-y:auto; padding:0 15px 22px; background:var(--color-petroleo); color:#ccdaff; scrollbar-width:thin; }
.rail-head { display:flex; align-items:center; justify-content:space-between; padding:0 10px; min-height:80px; color:white; }
.rail-group { font-size:10px; font-weight:700; letter-spacing:.14em; text-transform:uppercase; color:#97b5ff; margin:22px 14px 9px; }
.rail-item { display:flex; align-items:center; gap:13px; min-height:44px; border-radius:11px; padding:0 13px; text-align:left; width:100%; transition:background .18s; }
.rail-item:hover { background:#ffffff16 }
.rail { scrollbar-color:#476285 transparent; }
@media(max-height:850px) {
    .rail-head { min-height:62px; }
    .rail-item { min-height:38px; }
    .rail-group { margin:12px 14px 6px; }
}
.rail-item[aria-current] { background:var(--color-primary); color:white; font-weight:700; }
.period,.tool { display:flex; align-items:center; border:1px solid #dbe3f4; border-radius:12px; background:white; font-weight:600; }
.period button { padding:9px; }
.period input { border:0; width:158px; padding:6px 0; margin:0; font-size:13px; }
.tool { padding:11px 14px; gap:7px; }
.tool:hover,.period button:hover { color:#2549ed; }
.tool.solid,.workspace .primary { background:var(--color-primary); color:white; border-color:transparent; border-radius:12px; }
.tool.solid:hover,.workspace .primary:hover { background:var(--color-petroleo); }
.surface,.workspace .panel,.workspace dialog { border:1px solid #dbe3f4; border-radius:20px; background:white; box-shadow:0 3px 8px #10163104; }
.balance { position:relative; display:flex; flex-direction:column; overflow:hidden; border-radius:20px; padding:clamp(20px,2vw,32px); color:white; background:linear-gradient(115deg,var(--color-brand-900),var(--color-primary)); }
.bill-summary { display:grid; overflow:hidden; }
.bill-summary > :first-child { background:var(--color-petroleo); color:white; }
.bill-summary > :last-child { border-top:1px solid #eff3ff; }
@media(min-width:768px) {
    .bill-summary { grid-template-columns:repeat(3,1fr); }
    .bill-summary > :last-child { border-top:0; border-left:1px solid #eff3ff; }
}
@media(min-width:1024px) {
    .workspace { padding-left:var(--rail); }
    .workspace.narrow { --rail:76px; }
    .narrow .rail-label { display:none; }
    .narrow .rail-group { border-top:1px solid #ffffff26; margin:13px 5px; }
}
@media(max-width:1023px) {
    .rail:not(.opened) { display:none; }
}
@media(max-width:480px) {
    .period { order:5; width:100%; justify-content:space-between; }
    .tool { padding:10px; }
}
.activity {
    display: grid;
    align-items: center;
    grid-template-columns: 40px minmax(0, 1fr) minmax(0, max-content);
    grid-template-areas: "icon detail value" ". account status";
    gap: 8px 10px;
    padding: 14px 0;
    font-size: 0.8125rem;
    overflow-wrap: anywhere;
}
.editable {
    grid-template-areas: "icon detail value" ". account status" ". . actions";
}
@container (width < 42rem) {
    .activity + .activity { border-top: 1px solid #ececf2; }
    .activity p { font-size: 0.75rem; }
}
@container (width >= 42rem) {
    .activity {
        grid-template-columns: 48px minmax(0, 1.65fr) minmax(0, 1fr) 96px minmax(110px, auto);
        grid-template-areas: "icon detail account status value";
        padding: 12px 6px;
        font-size: 0.875rem;
    }
    .editable {
        grid-template-columns: 48px minmax(0, 1.65fr) minmax(0, 1fr) 96px minmax(110px, auto) 64px;
        grid-template-areas: "icon detail account status value actions";
    }
}
button {
    cursor: pointer;
}

input,
select {
    display: block;
    width: 100%;
    border: 1px solid #ccd4df;
    border-radius: 6px;
    padding: 10px;
    margin-top: 6px;
}

.layout-editor input[type="checkbox"] {
    width: 18px;
    height: 18px;
    margin: 0;
    accent-color: #101a41;
}
.panel {
    background: white;
    display: grid;
    gap: 1.25rem;
    margin-top: 1.5rem;
    padding: 1.25rem;
    border: 1px solid #dbe3f4;
    border-radius: 10px;
}
.panel h2 {
    font-size: 1rem;
    font-weight: 650;
}
.panel form,
.line {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
    align-items: end;
}
.panel form label {
    flex: 1 1 130px;
    min-width: 0;
}
.line {
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid #dbe3f4;
    padding-bottom: 1rem;
}
.panel input[type="checkbox"] {
    width: 18px;
    height: 18px;
    accent-color: #2549ed;
}
.primary {
    background: #193bbd;
    color: white;
    padding: 11px 16px;
    border-radius: 6px;
    font-weight: 600;
}
.primary:hover {
    background: #1739cf;
}
.workspace .entry-dialog {
    box-shadow: 0 24px 80px #080f2b33;
}
.entry-dialog::backdrop {
    background: rgb(8 15 43 / 48%);
    backdrop-filter: blur(3px);
}
.entry-dialog label {
    min-width: 0;
    font-weight: 600;
}
.entry-dialog :is(input, select) {
    min-width: 0;
    min-height: 46px;
    border-radius: 12px;
    border-color: #dbe3f4;
    padding-inline: 12px;
    font-weight: 500;
    background-color: white;
}
.entry-dialog :is(input, select, button):focus-visible,
.entry-value:focus-within {
    outline: 2px solid var(--color-brand-700);
    outline-offset: 2px;
}
.entry-dialog .entry-value input {
    margin: 0;
    padding: 0;
    background: transparent;
    border: none;
    outline: none;
    font-size: 2rem;
    font-weight: 700;
    letter-spacing: -.04em;
}
.entry-value input::placeholder { color: currentColor; opacity: .65; }
@media (max-width: 639px) {
    .entry-dialog :is(input, select) { font-size: 16px; }
}
</style>
