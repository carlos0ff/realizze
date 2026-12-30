<script setup lang="ts">
import { Mail } from 'lucide-vue-next'
import { Link } from '@inertiajs/vue3'
import { home, recursos, planos, quemSomos, termos, privacidade } from '@/wayfinder/routes/web'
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
    <footer class="w-full bg-[#f4f7ff] text-slate-800">
        <div class="border-b border-slate-200">
            <div class="site-wrap flex flex-col items-center justify-between gap-6 py-8 lg:flex-row lg:py-10">
                <Link :href="home()" aria-label="Realizze, início" class="shrink-0">
                    <img src="/images/brand/realizze-green.svg" alt="Realizze" class="w-36" />
                </Link>
                <nav aria-label="Rodapé" class="flex flex-wrap justify-center gap-x-5 gap-y-4 text-sm font-medium sm:gap-x-7 lg:text-base xl:gap-x-10">
                    <Link v-for="link in links" :key="link.label" :href="link.href" class="footer-link">{{ link.label }}</Link>
                </nav>
            </div>
        </div>
        <div class="site-wrap grid items-center justify-items-center gap-5 py-6 text-center text-[13px] text-slate-600 lg:grid-cols-[1fr_auto_1fr]">
            <nav aria-label="Informações legais" class="flex flex-wrap justify-center gap-x-5 gap-y-3 lg:justify-self-start">
                <Link :href="termos()">Termos de uso</Link>
                <Link :href="privacidade()">Política de Privacidade</Link>
            </nav>
            <p>© {{ new Date().getFullYear() }} Realizze. Todos os direitos reservados.</p>
            <div class="flex gap-3.5 lg:justify-self-end">
                <a href="https://www.linkedin.com/in/josecarlossjr/" aria-label="LinkedIn de José Carlos" target="_blank" rel="noopener noreferrer" class="social">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <circle cx="5" cy="5" r="2.3" />
                        <path d="M3 9h4v12H3zm6 0h4v1.7c.7-1.2 2-2 3.9-2 3.2 0 4.6 2 4.6 5.6V21h-4v-6.2c0-1.9-.6-2.7-2.1-2.7S13 13.2 13 15v6H9Z" />
                    </svg>
                </a>
                <a href="https://github.com/carlos0ff/realizze" aria-label="Realizze no GitHub" target="_blank" rel="noopener noreferrer" class="social">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-5" aria-hidden="true">
                        <path d="M9 22v-3c-4 1.3-4-2-6-2.5M15 22v-4a3.5 3.5 0 0 0-1-2.7c3.4-.4 7-1.7 7-7a5.6 5.6 0 0 0-1.5-3.8c.3-1.1.3-2.2-.1-3.3 0 0-1.2-.3-4.1 1.5a14 14 0 0 0-6.6 0C5.8.9 4.6 1.2 4.6 1.2c-.4 1.1-.4 2.2-.1 3.3A5.6 5.6 0 0 0 3 8.3c0 5.3 3.6 6.6 7 7A3.5 3.5 0 0 0 9 18v1" />
                    </svg>
                </a>
                <a href="mailto:carlosiilva66@gmail.com" aria-label="Enviar e-mail para José Carlos" class="social">
                    <Mail aria-hidden="true" />
                </a>
                <a href="https://www.instagram.com/carlos0ffs_/" aria-label="Instagram de José Carlos" target="_blank" rel="noopener noreferrer" class="social">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="size-5" aria-hidden="true">
                        <rect x="3" y="3" width="18" height="18" rx="5" />
                        <circle cx="12" cy="12" r="4" /><circle cx="17.4" cy="6.8" r="1.1" stroke="none" fill="currentColor" />
                    </svg>
                </a>
            </div>
        </div>
    </footer>
</template>

<style scoped>
.footer-link {
    position: relative;
    transition: color .2s ease;
}
.footer-link::after {
    content: '';
    position: absolute;
    inset: auto 0 -5px;
    height: 2px;
    background: #2549ed;
    border-radius: 2px;
    transform: scaleX(0);
    transform-origin: left;
    transition: transform .25s ease-out;
}
.footer-link:is(:hover, :focus-visible) { color: #193bbd; }
.footer-link:is(:hover, :focus-visible)::after { transform: scaleX(1); }
@media (prefers-reduced-motion: reduce) {
    .footer-link, .footer-link::after { transition: none; }
}
nav a:not(.footer-link):is(:hover, :focus-visible) {
    color: #101a41;
    text-decoration: underline;
    text-underline-offset: 5px;
}
.social {
    display: grid;
    place-items: center;
    width: 34px;
    height: 34px;
    color: #475569;
    border: 1px solid #cbd5e1;
    border-radius: 50%;
    transition: color .2s, border-color .2s, background-color .2s, transform .2s, box-shadow .2s;
}
.social svg { width: 16px; height: 16px; }
.social:is(:hover, :focus-visible) {
    color: white;
    background-color: #101a41;
    border-color: #101a41;
    box-shadow: 0 5px 12px #101a4126;
}
@media (prefers-reduced-motion: no-preference) {
    .social:is(:hover, :focus-visible) { transform: translateY(-3px); }
}
@media (prefers-reduced-motion: reduce) {
    .social { transition: none; }
}
</style>
