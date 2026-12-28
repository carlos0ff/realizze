<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import { ArrowUp } from 'lucide-vue-next'
import { home, recursos, planos, quemSomos, termos } from '@/wayfinder/routes/web'
import { login, register } from '@/wayfinder/routes/auth'
import { index as blog } from '@/wayfinder/routes/blog'

const links = [
    { label: 'Início', href: home() },
    { label: 'Quem somos', href: quemSomos() },
    { label: 'Recursos', href: recursos() },
    { label: 'Planos', href: planos() },
    { label: 'Blog', href: blog() },
]
</script>

<template>
    <footer class="border-t border-petroleo/10 bg-[#fdfcf8] text-profundo">
        <div class="site-wrap py-10 lg:py-12">
            <div class="flex flex-col items-center justify-between gap-7 lg:flex-row">
                <Link :href="home()" aria-label="Realizze, início">
                    <img src="/images/brand/realizze-green.svg" alt="Realizze" class="w-40" />
                </Link>
                <nav aria-label="Rodapé" class="flex flex-wrap justify-center gap-x-6 gap-y-4 xl:gap-x-10">
                    <Link v-for="link in links" :key="link.label" :href="link.href">{{ link.label }}</Link>
                    <a href="#perguntas-frequentes">Dúvidas</a>
                </nav>
                <Link :href="register()" class="rounded-lg bg-petroleo px-6 py-3 font-bold text-white transition-colors hover:bg-profundo">
                    Começar agora
                </Link>
            </div>
            <div class="mt-9 flex flex-col items-center gap-5 text-sm text-profundo/80 lg:mt-12 lg:flex-row lg:gap-8">
                <p class="text-center leading-relaxed lg:mr-auto lg:text-left">
                    Controle suas finanças pessoais com o Realizze.<br />
                    © {{ new Date().getFullYear() }} Realizze. Todos os direitos reservados.
                </p>
                <div class="flex gap-1">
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
                <nav aria-label="Conta e informações" class="flex flex-wrap items-center justify-center gap-x-6 gap-y-4">
                    <Link :href="login()">Acessar conta</Link>
                    <Link :href="termos()">Termos de uso</Link>
                    <a href="#inicio" class="inline-flex items-center gap-2">Voltar ao topo <ArrowUp aria-hidden="true" class="size-4" /></a>
                </nav>
            </div>
        </div>
    </footer>
</template>

<style scoped>
nav a:hover {
    color: #014c3c;
    text-decoration: underline;
    text-underline-offset: 5px;
}
.social {
    display: grid;
    place-items: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
}
.social:hover {
    color: #014c3c;
    background: #e7f4ea;
}
</style>
