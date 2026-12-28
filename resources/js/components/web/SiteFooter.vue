<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import { ArrowUp } from 'lucide-vue-next'
import { home, recursos, planos, quemSomos, termos } from '@/wayfinder/routes/web'
import { login, register } from '@/wayfinder/routes/auth'
import { index as blog } from '@/wayfinder/routes/blog'

const groups = [
    { title: 'Realizze', links: [
        { label: 'Recursos', href: recursos() },
        { label: 'Planos', href: planos() },
        { label: 'Quem somos', href: quemSomos() },
    ] },
    { title: 'Aprenda', links: [
        { label: 'Blog', href: blog() },
        { label: 'Temas', href: blog.url() + '#temas' },
        { label: 'Últimos artigos', href: blog.url() + '#artigos' },
    ] },
    { title: 'Sua conta', links: [
        { label: 'Acessar conta', href: login() },
        { label: 'Criar conta grátis', href: register() },
    ] },
]
</script>

<template>
    <footer class="bg-[#014C3C] text-sm text-white">
        <div class="mx-auto max-w-[1176px] px-5 pt-14 sm:px-8 lg:px-12 lg:pt-16">
            <div class="grid grid-cols-2 gap-9 pb-12 sm:grid-cols-3 lg:grid-cols-[2fr_1fr_1fr_1fr]">
                <div class="col-span-full lg:col-span-1">
                    <Link :href="home()" class="inline-block" aria-label="Realizze, início">
                        <img src="/images/brand/realizze.svg" alt="Realizze" class="w-32" />
                    </Link>
                    <p class="mt-4 max-w-64 leading-relaxed text-white/80">Organize suas contas e acompanhe suas metas em um só lugar.</p>
                    <div class="mt-5 flex gap-3">
                        <a href="https://www.instagram.com/carlos0ffs_/" aria-label="Instagram de José Carlos" target="_blank" rel="noopener noreferrer" class="social">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="size-5" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="5" />
                                <circle cx="12" cy="12" r="4" /><circle cx="17.4" cy="6.8" r="1.1" stroke="none" fill="currentColor" />
                            </svg>
                        </a>
                        <a href="https://github.com/carlos0ff/realizze" aria-label="Realizze no GitHub" target="_blank" rel="noopener noreferrer" class="social">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-5" aria-hidden="true">
                                <path d="M9 22v-3c-4 1.3-4-2-6-2.5M15 22v-4a3.5 3.5 0 0 0-1-2.7c3.4-.4 7-1.7 7-7a5.6 5.6 0 0 0-1.5-3.8c.3-1.1.3-2.2-.1-3.3 0 0-1.2-.3-4.1 1.5a14 14 0 0 0-6.6 0C5.8.9 4.6 1.2 4.6 1.2c-.4 1.1-.4 2.2-.1 3.3A5.6 5.6 0 0 0 3 8.3c0 5.3 3.6 6.6 7 7A3.5 3.5 0 0 0 9 18v1" />
                            </svg>
                        </a>
                    </div>
                </div>
                <nav v-for="group in groups" :key="group.title" :aria-label="group.title">
                    <h2 class="mb-5 text-base font-bold text-white">{{ group.title }}</h2>
                    <ul class="grid gap-4 text-white/80">
                        <li v-for="link in group.links" :key="link.label">
                            <Link :href="link.href" class="hover:text-white hover:underline">{{ link.label }}</Link>
                        </li>
                    </ul>
                </nav>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-5 border-t border-white/20 py-6 text-xs text-white/80">
                <span>© {{ new Date().getFullYear() }} Realizze</span>
                <Link :href="termos()" class="hover:underline">Termos de uso</Link>
                <a href="#inicio" class="inline-flex items-center gap-2 hover:text-white">Voltar ao topo <ArrowUp class="size-4" /></a>
            </div>
        </div>
    </footer>
</template>

<style scoped>
.social { display:grid; place-items:center; width:40px; height:40px; border-radius:50%; border:1px solid #ffffff55; }
.social:hover { color:#014c3c; background:white; }
</style>
