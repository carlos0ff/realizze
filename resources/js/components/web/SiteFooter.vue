<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import { home, recursos, planos, quemSomos, termos } from '@/wayfinder/routes/web'
import { index as blog } from '@/wayfinder/routes/blog'

const links = [
    { label: 'Início', href: home() },
    { label: 'Quem somos', href: quemSomos() },
    { label: 'Recursos', href: recursos() },
    { label: 'Planos', href: planos() },
    { label: 'Blog', href: blog() },
    { label: 'Termos de uso', href: termos() },
]
</script>

<template>
    <footer class="border-t border-slate-200 bg-white text-slate-800">
        <div class="mx-auto max-w-[1160px] px-5 sm:px-8">
            <div class="flex flex-col items-center gap-6 border-b border-slate-200 py-9 lg:flex-row lg:gap-8 xl:gap-10">
                <Link :href="home()" aria-label="Realizze, início" class="flex shrink-0 items-center lg:h-24 lg:border-r lg:border-slate-200 lg:pr-8 xl:pr-10">
                    <img src="/images/brand/realizze-green.svg" alt="Realizze" class="w-36" />
                </Link>
                <nav aria-label="Rodapé" class="flex flex-wrap justify-center gap-x-5 gap-y-4 text-sm font-medium sm:gap-x-6 xl:gap-x-8 xl:text-base">
                    <Link v-for="link in links" :key="link.label" :href="link.href">{{ link.label }}</Link>
                    <a :href="home.url() + '#perguntas-frequentes'">Dúvidas</a>
                </nav>
                <div class="flex shrink-0 gap-3.5 lg:ml-auto">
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
            <p class="py-6 text-center text-[13px] text-slate-600">
                © {{ new Date().getFullYear() }} Realizze. Todos os direitos reservados.
            </p>
        </div>
    </footer>
</template>

<style scoped>
nav a:is(:hover, :focus-visible) {
    color: #014c3c;
    text-decoration: underline;
    text-underline-offset: 5px;
}
.social {
    display: grid;
    place-items: center;
    width: 36px;
    height: 36px;
    color: #475569;
    border: 1px solid #cbd5e1;
    border-radius: 50%;
    transition: color .2s, border-color .2s;
}
.social svg { width: 16px; height: 16px; }
.social:is(:hover, :focus-visible) {
    color: #014c3c;
    border-color: currentColor;
}
</style>
