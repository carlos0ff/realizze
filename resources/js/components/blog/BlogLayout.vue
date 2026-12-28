<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import { Search, X } from 'lucide-vue-next'
import { nextTick, ref } from 'vue'
import { home, recursos, planos, quemSomos, termos } from '@/wayfinder/routes/web'
import { login, register } from '@/wayfinder/routes/auth'
import { index } from '@/wayfinder/routes/blog'

const props = defineProps<{
    query?: string
    category?: string
    categories?: { title: string; slug: string }[]
}>()
const term = ref(props.query ?? '')
const topic = ref(props.category ?? '')
const trigger = ref<HTMLButtonElement>()
const searching = ref(false)
const input = ref<HTMLInputElement>()
async function toggleSearch() {
    searching.value = !searching.value
    await nextTick()
    if (searching.value) input.value?.focus()
    else trigger.value?.focus()
}
</script>

<template>
    <div class="min-h-screen bg-[#fefdf9] text-[#15202e]">
        <header class="relative z-10 bg-[#fefdf9] border-b border-black/10 shadow-xs" @keydown.esc="searching && toggleSearch()">
            <div class="mx-auto flex max-w-315 flex-wrap items-center justify-between gap-3 px-4 py-4 text-sm font-medium sm:px-10 md:min-h-21">
                <Link :href="index()" class="flex items-end gap-2 text-xs">
                    <img
                        src="/images/brand/realizze-green.svg"
                        alt="Realizze"
                        class="w-24 lg:w-40"
                    />
                    <span class="rounded-md bg-[#2D5042] px-2 py-1 text-xs font-medium text-white">
                        blog
                    </span>
                </Link>

                <nav aria-label="Blog" class="order-last flex w-full justify-between gap-2 py-2 text-xs sm:justify-center sm:gap-8 sm:text-sm md:order-0 md:w-auto lg:text-base">
                    <Link :href="index()" class="header-link">
                        <span>Início</span>
                    </Link>
                    <a :href="index.url() + '#temas'" class="header-link">
                        <span>Categorias</span>
                    </a>
                    <a :href="index.url() + '#artigos'" class="header-link">
                        <span>Artigos</span>
                    </a>
                    <a :href="index.url() + '#leituras'" class="header-link font-bold text-floresta">
                        <span>Mais lidos</span>
                    </a>
                </nav>

                <div class="flex items-center gap-2">
                    <button
                        ref="trigger"
                        class="grid size-10 cursor-pointer place-items-center rounded-full transition-colors"
                        :class="searching ? 'bg-petroleo text-white' : 'bg-menta text-petroleo hover:bg-petroleo hover:text-white'"
                        aria-controls="blog-search"
                        :aria-label="searching ? 'Fechar busca' : 'Buscar artigos'"
                        :aria-expanded="searching"
                        @click="toggleSearch"
                    >
                        <component :is="searching ? X : Search" class="size-5" />
                    </button>
                    <Link
                        :href="home()"
                        class="rounded-md bg-[#008344] px-3 py-3 text-xs text-white hover:bg-petroleo sm:px-5 sm:text-base">
                        Conheça o Realizze
                    </Link>
                </div>
            </div>

            <form
                v-show="searching"
                id="blog-search"
                role="search"
                :action="index.url()"
                class="mx-auto max-w-3xl px-4 pt-1 pb-6 sm:px-8"
                @submit="if (!term.trim() && !topic) { $event.preventDefault(); input?.focus() }"
            >
                <div class="flex items-center gap-2 rounded-2xl border border-petroleo/20 bg-white p-1.5 pl-3 shadow-sm transition focus-within:border-floresta focus-within:ring-4 focus-within:ring-floresta/10 sm:gap-3 sm:pl-5">
                    <Search aria-hidden="true" class="size-5 shrink-0 text-floresta" />
                    <input
                        ref="input"
                        v-model="term"
                        name="q"
                        type="search"
                        maxlength="100"
                        aria-label="Termo de busca"
                        placeholder="Buscar artigos"
                        class="min-w-0 flex-1 bg-transparent py-2 text-base outline-none placeholder:text-slate-500"
                    />
                    <button class="cursor-pointer rounded-xl bg-petroleo px-4 py-3 text-sm font-semibold text-white transition-colors hover:bg-floresta sm:px-7">
                        Buscar
                    </button>
                </div>
                <input v-if="topic" type="hidden" name="category" :value="topic" />
                <div v-if="categories?.length" role="group" aria-label="Filtrar por tema" class="mt-4 flex flex-wrap justify-center gap-2">
                    <button
                        v-for="item in [{ title: 'Todos os temas', slug: '' }, ...categories]"
                        :key="item.slug"
                        type="button"
                        :aria-pressed="topic === item.slug"
                        class="cursor-pointer rounded-full border px-3.5 py-2 text-xs font-medium transition-colors sm:text-sm"
                        :class="topic === item.slug ? 'border-petroleo bg-petroleo text-white' : 'border-petroleo/15 bg-white text-petroleo hover:bg-menta'"
                        @click="topic = item.slug"
                    >
                        {{ item.title }}
                    </button>
                </div>
            </form>
        </header>

        <slot />

        <footer class="bg-[#2d5042] text-white">
            <div class="mx-auto grid max-w-278 grid-cols-2 gap-8 px-6 py-12 text-sm md:grid-cols-[2fr_1fr_1fr_1fr]">
                <div class="col-span-2 md:col-span-1">
                    <Link :href="home()">
                        <img
                            class="w-32"
                            src="/images/brand/realizze.svg"
                            alt="Realizze"
                        />
                    </Link>
                    <p class="mt-3 text-white/80">Planeje hoje, realize amanhã.</p>
                </div>
                <div>
                    <strong>Institucional</strong>
                    <Link :href="quemSomos()">Quem somos</Link>
                    <Link :href="index()">Blog</Link>
                </div>
                <div>
                    <strong>Realizze</strong>
                    <Link :href="recursos()">Recursos</Link>
                    <Link :href="planos()">Planos</Link>
                    <Link :href="termos()">Termos de uso</Link>
                </div>
                <div>
                    <strong>Minha conta</strong>
                    <Link :href="login()">Entrar</Link>
                    <Link :href="register()">Criar conta</Link>
                </div>
            </div>
            <p class="pb-7 text-center text-xs text-white/75">
                © {{ new Date().getFullYear() }} Realizze
            </p>
        </footer>
    </div>
</template>

<style scoped>

.header-link > span {
    position: relative;
    display: inline-block;
}

.header-link > span::after {
    content: '';
    position: absolute;
    bottom: -4px;
    left: 0;
    width: 40%;
    height: 2px;
    background: #2D5042;
    transform-origin: left;
    transform: scaleX(0);
    transition: transform 150ms cubic-bezier(0.4, 0, 0.2, 1);
}

.header-link:is(:hover, :focus-visible, [aria-current='page']) > span::after {
    transform: scaleX(1);
}

footer a {
    display: block;
    margin-top: .75rem;
}

footer a:hover {
    text-decoration: underline;
}

@media (prefers-reduced-motion: reduce) {
    .header-link > span::after {
        transition: none;
    }
}
</style>
