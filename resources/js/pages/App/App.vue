<script setup lang="ts">
import { computed, ref } from "vue";

import { Head, Link, router, useForm } from "@inertiajs/vue3";
import {
    ArrowLeftRight,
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

import AmountIcon from "./AmountIcon.vue";

type Kind = "income" | "expense";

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
    plans: Plan[];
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
    preferences: { hidden: boolean; alerts: boolean; preferred_plan: number | null } | null;
    alerts: { id: number; title: string; date: string; period: string; unread: boolean }[];
}>();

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

const tab = ref(props.activities.current_page > 1 ? 1 : 0);

const menu = ref("");
const hidden = computed(() => props.preferences?.hidden ?? false);
const search = ref(props.search);
const deposit = ref<Record<number, string>>({});
const draft = ref(props.name);
const day = ref("");
const unread = computed(() => props.alerts.filter((a) => a.unread).length);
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
                if (action === "demo") tab.value = 0;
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

    <div class="min-h-screen bg-white text-sm text-[#333a47]" @click="menu = ''" @keydown.esc="menu = ''">
        <header class="bg-[#419529] text-white">
            <div class="mx-auto flex h-14 max-w-280 items-center gap-5 px-5">
                <Link :href="home()" class="mr-auto">
                    <img src="/images/brand/realizze.svg" class="w-28" alt="Realizze" />
                </Link>

                <div class="relative" @click.stop>
                    <button aria-label="Notificações" :aria-expanded="menu === 'alerts'" @click="menu = menu === 'alerts' ? '' : 'alerts'">
                        <Bell class="size-5" /><span v-if="unread" class="absolute -top-2 -right-2 rounded-full bg-red-600 px-1 text-xs">{{
                            unread
                        }}</span>
                    </button>
                    <div
                        v-if="menu === 'alerts'"
                        class="absolute top-9 -right-24 z-10 w-56 rounded-md border border-slate-200 bg-white p-4 text-slate-700 shadow-md"
                    >
                        <p class="font-bold">{{ unread }} novas notificações</p>
                        <button
                            v-for="a in alerts.slice(0, 3)"
                            :key="a.id"
                            class="block py-2 text-left"
                            @click="
                                selectTab(5);
                                visit(a.period);
                            "
                        >
                            {{ a.title }} · {{ a.date }}
                        </button>
                        <button class="py-2 text-green-800" @click="selectTab(8)">Ver notificações</button>
                    </div>
                </div>

                <Link href="/" aria-label="Site do Realizze">
                    <LayoutGrid class="size-4" />
                </Link>

                <div class="relative" @click.stop>
                    <button class="flex items-center gap-2" :aria-expanded="menu === 'profile'" @click="menu = menu === 'profile' ? '' : 'profile'">
                        <UserRound class="size-6 rounded-full bg-white p-1 text-slate-500" />
                        <span class="max-w-32 truncate"> Olá, {{ name.split(" ")[0] }} </span>
                        <ChevronDown class="size-4" />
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

        <div class="mx-auto grid max-w-280 gap-5 px-5 pt-5 pb-14 md:grid-cols-[22%_1fr] md:gap-8">
            <nav aria-label="Painel" class="flex overflow-x-auto md:block">
                <p class="mb-2 hidden pt-2 text-xs text-slate-500 uppercase md:block">Visão geral</p>
                <button
                    v-for="(item, i) in tabs"
                    :key="item.label"
                    :aria-current="tab === i ? 'page' : undefined"
                    class="flex shrink-0 items-center gap-2.5 rounded-sm px-3 py-3 text-[#405e81] hover:bg-slate-50 md:w-full"
                    :class="{ 'bg-green-50 font-semibold text-green-800': tab === i }"
                    @click="selectTab(i)"
                >
                    <component :is="item.icon" class="size-4" />
                    {{ item.label }}
                </button>
            </nav>

            <main class="min-w-0">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-2 text-xs" :class="{ 'rounded bg-amber-50 p-3': demo }">
                    <label v-if="tab < 8 && tab !== 6" class="flex items-center gap-2"
                        >Mês<input type="month" :value="period" @change="visit(($event.target as HTMLInputElement).value)"
                    /></label>
                    <template v-if="demo"
                        ><strong>Demonstração · Dados fictícios</strong><Link :href="home()" class="underline">Voltar aos meus dados</Link></template
                    >
                    <button v-else class="text-green-800 underline" @click="run('demo', { demo: true, period: today.slice(0, 7) })">
                        Explorar com dados de exemplo
                    </button>
                </div>
                <p v-for="e in actionForm.errors" :key="e" role="alert" class="mb-3 text-red-700">{{ e }}</p>
                <p v-if="actionForm.recentlySuccessful" role="status" class="mb-2 text-green-800">Alteração salva.</p>
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 pb-4">
                    <h1 class="text-lg font-medium">{{ tabs[tab].label }}</h1>
                    <div v-if="tab < 2" class="flex gap-3 text-xs font-bold text-white">
                        <button class="flex items-center rounded-sm bg-[#318448] px-3 py-2.5 hover:bg-green-800" @click="openEntry('income')">
                            <Plus class="size-4" />
                            RECEITA
                        </button>
                        <button class="flex items-center rounded-sm bg-[#d72e32] px-3 py-2.5 hover:bg-red-800" @click="openEntry('expense')">
                            <Plus class="size-4" />
                            DESPESA
                        </button>
                    </div>
                </div>

                <template v-if="tab === 0 || tab === 2">
                    <div class="my-8 grid gap-3 sm:grid-cols-3 lg:gap-7">
                        <div
                            v-for="item in summary"
                            :key="item.type"
                            class="flex items-center gap-2 rounded-sm border px-3 py-4"
                            :class="item.type === 'balance' ? 'border-transparent bg-[#419529] text-white' : 'border-[#ddd]'"
                        >
                            <AmountIcon :type="item.type" class="size-10 shrink-0" />
                            <div class="min-w-0">
                                <p class="text-xs">{{ item.label }}</p>
                                <p class="mt-1 text-base font-semibold wrap-break-word">
                                    {{ money(item.value) }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <section class="mb-10 rounded-sm border border-[#ddd]">
                        <div class="flex items-center justify-between border-b border-slate-200 p-4">
                            <h2 class="font-bold">Controle</h2>
                            <span class="text-xs text-slate-500 capitalize">
                                {{ date.toLocaleDateString("pt-BR", { month: "long", year: "numeric" }) }}
                            </span>
                        </div>

                        <div v-if="month.length && !hidden" class="p-5">
                            <div class="mb-4 flex justify-end gap-4 text-xs">
                                <span class="text-emerald-700">● Entradas</span>
                                <span class="text-rose-700">● Saídas</span>
                            </div>
                            <div
                                class="flex h-32 items-end border-b border-slate-200
                                    bg-[repeating-linear-gradient(to_top,#eef2f6_0_1px,transparent_1px_25%)]"
                            >
                                <div v-for="bar in bars" :key="bar.period" class="flex h-full flex-1 items-end justify-center gap-1">
                                    <div
                                        v-for="kind in kinds"
                                        :key="kind"
                                        class="w-1/5 max-w-7 rounded-t-sm"
                                        :class="kind === 'income' ? 'bg-[#00b37e]' : 'bg-[#f75a68]'"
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
                    <h2 v-if="tab === 0" class="mb-3 text-lg">Atividades recentes</h2>
                </template>

                <section v-if="tab < 2" class="rounded-sm border border-[#ddd]" :class="{ 'mt-6': tab === 1 }">
                    <form v-if="tab === 1" class="flex gap-2 p-4" @submit.prevent="visit(period, 1, search)">
                        <input v-model="search" aria-label="Buscar descrição" placeholder="Buscar descrição" /><button class="primary">Buscar</button>
                    </form>
                    <div class="divide-y divide-slate-200 px-4">
                        <div v-for="row in activities.data.slice(0, tab === 0 ? 6 : 15)" :key="row.id" class="flex items-start gap-2 py-5">
                            <AmountIcon :type="row.type" class="size-6 shrink-0" />
                            <div class="min-w-0 flex-1 wrap-break-word">
                                <h3 class="text-base font-medium">
                                    {{ row.description }}
                                </h3>
                                <p class="mt-1 text-xs text-slate-500">{{ row.date }} · {{ row.category }} · {{ row.wallet }}</p>
                            </div>

                            <span class="font-semibold" :class="row.type === 'income' ? 'text-green-700' : 'text-rose-600'">
                                {{ row.type === "income" ? "+" : "−" }} {{ money(row.amount) }}
                            </span>
                            <template v-if="tab === 1"
                                ><button aria-label="Editar" @click="openEntry(row.type, row)"><Pencil class="size-4" /></button
                                ><button aria-label="Excluir" @click="run('delete', { id: row.id })"><Trash2 class="size-4" /></button
                            ></template>
                        </div>
                    </div>

                    <p v-if="!activities.data.length" class="p-6 text-center text-slate-500">Nenhuma movimentação registrada.</p>

                    <button v-if="tab === 0" class="w-full border-t border-slate-200 p-4 text-[#405e81] hover:bg-slate-50" @click="tab = 1">
                        Ver todas as movimentações
                    </button>

                    <div v-else-if="activities.last_page > 1" class="flex justify-center gap-5 border-t border-slate-200 py-4">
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
                <section v-else-if="tab === 3 || tab === 5" class="panel">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <button v-if="tab === 3" class="text-green-800" @click="visit(period.slice(0, 4) + '-06')">
                            Ver junho de {{ period.slice(0, 4) }}
                        </button>
                        <button v-else @click="day = ''">Todos os vencimentos</button>
                        <button class="primary" @click="openEntry('expense')">+ {{ tab === 3 ? "Compra no cartão" : "Conta a pagar" }}</button>
                    </div>
                    <div v-if="tab === 5" class="grid grid-cols-7 gap-1 text-center">
                        <span v-for="d in ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb']" :key="d" class="text-xs text-slate-500">{{ d }}</span>
                        <button
                            v-for="d in calendar.days"
                            :key="d"
                            :style="d === 1 ? { gridColumnStart: calendar.offset + 1 } : {}"
                            class="rounded-md py-3 hover:ring-1"
                            :class="
                                day.endsWith('-' + String(d).padStart(2, '0'))
                                    ? 'bg-green-700 text-white'
                                    : bills.some((b) => Number(b.due_at.slice(-2)) === d)
                                      ? 'bg-green-100 font-bold text-green-900'
                                      : 'bg-slate-50'
                            "
                            @click="day = period + '-' + String(d).padStart(2, '0')"
                        >
                            {{ d }}
                        </button>
                    </div>
                    <template
                        v-for="group in tab === 3 ? groups : [{ label: 'Pendências', open: 0, rows: bills.filter((b) => !day || b.due_at === day) }]"
                        :key="group.label ?? ''"
                    >
                        <h2>
                            {{ group.label }} <span v-if="tab === 3">· Em aberto {{ money(group.open) }}</span>
                        </h2>
                        <div v-for="r in group.rows" :key="r.id" class="line">
                            <div class="flex-1">
                                <strong>{{ r.description }}</strong>
                                <p :class="r.status === 'unpaid' && r.due_at < today ? 'text-red-700' : 'text-slate-500'">
                                    {{ r.date }} · {{ r.category }} · {{ r.wallet }}
                                </p>
                            </div>
                            <strong>{{ money(r.amount) }}</strong>
                            <template v-if="r.status === 'unpaid'">
                                <button class="text-green-800" @click="run('pay', { id: r.id })">Marcar como paga</button>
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
                            :class="Number(spending[c.id]) > Number(limits[c.id]) ? 'accent-red-500' : 'accent-green-600'"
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
                        <progress v-if="!hidden" class="my-3 w-full accent-green-600" :value="Number(g.saved)" :max="Number(g.target)" />
                        <p v-if="Number(g.saved) >= Number(g.target)" class="text-green-800">Meta alcançada!</p>
                        <form v-else @submit.prevent="run('deposit', { id: g.id, amount: deposit[g.id].replace(',', '.') })">
                            <label>Valor guardado (R$)<input required inputmode="decimal" v-model="deposit[g.id]" /></label
                            ><button class="primary">Registrar</button>
                        </form>
                    </div>
                </section>
                <section v-else-if="tab === 7" class="panel">
                    <button v-if="wallets.length < 2" class="text-left text-green-800" @click="selectTab(2)">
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
                    <button v-if="unread" class="text-left text-green-800" @click="run('read')">Marcar todas como lidas</button>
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
                <section v-else-if="tab === 10" class="panel">
                    <h2>{{ plan ? "Plano atual · " + plan.name : "Sem assinatura ativa" }}</h2>
                    <p v-if="plan">
                        {{ money(plan.price) }} por {{ plan.period_label }} · Próximo vencimento
                        {{ plan.next_due_at?.split("-").reverse().join("/") ?? "não informado" }}
                    </p>
                    <p>Salve o plano de sua preferência. Essa escolha não gera cobrança nem altera a assinatura.</p>
                    <div v-for="p in plans" :key="p.id" class="line">
                        <strong>{{ p.name }} · {{ money(p.price) }} / {{ p.period_label }}</strong
                        ><button class="primary" @click="run('plan', { preferred_plan: preferences?.preferred_plan === p.id ? null : p.id })">
                            {{ preferences?.preferred_plan === p.id ? "Remover preferência" : "Escolher plano" }}
                        </button>
                    </div>
                    <Link :href="planos()" class="text-green-800 underline">Conhecer planos</Link>
                </section>
                <section v-else class="panel">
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

        <dialog ref="dialog" aria-labelledby="entry-title" class="m-auto w-[min(92vw,460px)] rounded-xl p-6 text-slate-800 backdrop:bg-slate-950/45">
            <form class="grid gap-4" @submit.prevent="save">
                <div class="flex items-center justify-between">
                    <h2 id="entry-title" class="text-xl font-bold">
                        {{
                            form.id ? "Editar lançamento" : form.type === "income" ? "Nova receita" : tab === 3 ? "Compra no cartão" : "Nova despesa"
                        }}
                    </h2>
                    <button type="button" aria-label="Fechar" @click="dialog?.close()">
                        <X class="size-5" />
                    </button>
                </div>

                <label>
                    Descrição
                    <input v-model.trim="form.description" required maxlength="255" autofocus />
                </label>

                <label>
                    Valor (R$)
                    <input v-model="form.amount" inputmode="decimal" required pattern="[0-9]+([.,][0-9]{1,2})?" placeholder="0,00" />
                </label>

                <label>
                    {{ form.status === "paid" ? "Data" : "Vencimento"
                    }}<input v-model="form.due_at" type="date" required :max="form.status === 'paid' ? today : undefined" />
                </label>
                <label v-if="form.type === 'expense'"
                    >Situação<select v-model="form.status">
                        <option value="paid">Paga</option>
                        <option value="unpaid">A pagar</option>
                    </select></label
                >
                <label v-if="form.type === 'expense'"
                    >Apelido do cartão {{ tab === 3 ? "" : "(opcional)"
                    }}<input v-model.trim="form.card_label" :required="tab === 3" maxlength="50" placeholder="Ex. Cartão virtual" />
                </label>

                <label>
                    Categoria
                    <select v-model="form.category_id" required>
                        <option v-for="category in options" :key="category.id" :value="category.id">
                            {{ category.name }}
                        </option>
                    </select>
                </label>

                <label v-if="wallets.length"
                    >Carteira<select v-model="form.wallet_id" required>
                        <option v-for="wallet in wallets" :key="wallet.id" :value="wallet.id">
                            {{ wallet.name }}
                        </option>
                    </select>
                </label>

                <p v-else>O primeiro lançamento criará sua carteira Principal.</p>
                <p v-if="!options.length" class="text-red-700">Nenhuma categoria cadastrada para este tipo.</p>
                <p v-for="error in form.errors" :key="error" role="alert" class="text-red-700">{{ error }}</p>

                <button class="rounded bg-green-700 p-3 font-bold text-white disabled:opacity-50" :disabled="form.processing || !options.length">
                    Salvar lançamento
                </button>
            </form>
        </dialog>
    </div>
</template>

<style scoped>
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

.panel {
    display: grid;
    gap: 1.25rem;
    margin-top: 1.5rem;
    padding: 1.25rem;
    border: 1px solid #dde4df;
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
    border-bottom: 1px solid #e6ece7;
    padding-bottom: 1rem;
}
.panel input[type="checkbox"] {
    width: 18px;
    height: 18px;
    accent-color: #419529;
}
.primary {
    background: #317322;
    color: white;
    padding: 11px 16px;
    border-radius: 6px;
    font-weight: 600;
}
.primary:hover {
    background: #24571a;
}
</style>
