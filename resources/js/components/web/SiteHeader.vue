<script setup lang="ts">
import { ref } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import { Menu, X } from 'lucide-vue-next'
import LoginIcon from './LoginIcon.vue'
import { home, planos, quemSomos, recursos } from '@/wayfinder/routes/web'
import { index as blog } from '@/wayfinder/routes/blog'
import { login, register } from '@/wayfinder/routes/auth'

const page = usePage()
const links = [
    { label: 'Recursos', href: recursos.url() },
    { label: 'Planos', href: planos.url() },
    { label: 'Blog', href: blog.url() },
    { label: 'Quem somos', href: quemSomos.url() },
]
const menuOpen = ref(false)
</script>

<template>
    <header class="relative z-20 bg-petroleo text-sm text-white" @keydown.esc="menuOpen = false">
        <div class="mx-auto flex h-[60px] max-w-[1360px] items-center justify-between gap-2 px-4 sm:px-8 lg:px-12">
            <Link :href="home()" aria-label="Realizze, página inicial" class="shrink-0">
                <img
                    src="/images/brand/realizze.svg"
                    alt="Realizze"
                    width="2172"
                    height="724"
                    class="h-auto w-[clamp(84px,26vw,100px)] sm:w-32"
                />
            </Link>
            <nav id="principal" aria-label="Principal" :class="menuOpen ? 'flex' : 'hidden'"
                class="absolute inset-x-0 top-full flex-col gap-1 border-t border-white/10 bg-petroleo px-5 py-4 font-medium lg:static lg:flex lg:flex-row lg:gap-6 lg:border-0 lg:p-0 xl:gap-10">
                <Link v-for="item in links" :key="item.href" :href="item.href" @click="menuOpen = false"
                    :aria-current="page.url.split('?')[0] === item.href ? 'page' : undefined"
                    class="header-link py-3">
                    <span>{{ item.label }}</span>
                </Link>
                <Link :href="login()" class="header-link flex items-center gap-3 py-3 sm:hidden"><LoginIcon /> <span>Acessar conta</span></Link>
            </nav>

            <div class="flex items-center gap-1 sm:gap-7">
                <Link :href="login()" class="header-link hidden min-h-11 items-center gap-3 font-medium sm:flex">
                    <LoginIcon /> <span>Acessar conta</span>
                </Link>
                <Link :href="register()" class="inline-flex h-10 items-center rounded-xl bg-dourado px-3 text-xs font-semibold text-petroleo whitespace-nowrap transition-colors hover:bg-gold-400 focus-visible:ring-2 focus-visible:ring-white max-[360px]:px-2 max-[360px]:text-[11px] sm:px-[18px] sm:text-sm">
                    Testar grátis por 7 dias
                </Link>
                <button type="button" aria-controls="principal" :aria-expanded="menuOpen" :aria-label="menuOpen ? 'Fechar menu' : 'Abrir menu'"
                    class="grid size-9 cursor-pointer place-items-center lg:hidden" @click="menuOpen = !menuOpen">
                    <X v-if="menuOpen" /><Menu v-else />
                </button>
            </div>
        </div>
    </header>
</template>

<style scoped src="../../../css/header-link.css"></style>
