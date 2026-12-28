<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import { ArrowLeft } from 'lucide-vue-next'
import AuthSidePanel from './AuthSidePanel.vue'
import { home } from '@/wayfinder/routes/web'
import { login } from '@/wayfinder/routes/auth'

defineProps<{
    title: string;
    subtitle: string;
    step?: number;
    signup?: boolean
}>()
</script>

<template>
    <Head :title="title + ' — Realizze'" />
    <div class="auth flex min-h-dvh text-profundo">
        <AuthSidePanel v-if="!signup" :step="step" />

        <aside v-else class="relative hidden w-[39%] max-w-175 flex-col overflow-hidden bg-petroleo px-[4vw] py-12 text-white lg:flex">
            <Link :href="home()" aria-label="Realizze, início">
                <img src="/images/brand/realizze-animated.svg" alt="Realizze" class="h-10" />
            </Link>
            <div class="relative z-10 my-auto py-14">
                <p class="mb-6 text-xs font-semibold tracking-[.16em] text-dourado">FINANÇAS PESSOAIS</p>
                <h2 class="text-[clamp(34px,3.4vw,56px)] leading-[1.12] font-bold tracking-tight text-balance text-white">
                    Suas metas começam aqui.
                </h2>
                <p class="mt-6 max-w-xs leading-7 text-white">
                    Organize suas contas e acompanhe o que sobra no fim do mês.
                </p>
            </div>
            <svg class="pointer-events-none absolute inset-x-0 bottom-0 w-full" viewBox="0 0 600 260" fill="none" aria-hidden="true">
                <path d="M0 228L140 140 225 167 398 58 462 91 600 8V260H0Z" class="fill-floresta" opacity=".22"/>
                <path d="M0 228L140 140 225 167 398 58 462 91 600 8" class="stroke-dourado" stroke-width="2" opacity=".45"/>
                <path d="M0 151L110 195 265 130 365 174 537 86 600 114V260H0Z" class="fill-floresta" opacity=".5"/>
                <circle cx="398" cy="58" r="6" class="fill-dourado"/>
            </svg>
            <p class="relative text-xs text-white">© {{ new Date().getFullYear() }} Realizze</p>
        </aside>
        <main class="flex flex-1 flex-col bg-white px-6 py-9 sm:px-12">
            <Link :href="home()" class="mb-8 lg:hidden">
                <img class="h-9" src="/images/brand/realizze-animated-green.svg" alt="Realizze" />
            </Link>
            <div class="mx-auto my-auto w-full max-w-[460px] py-6">
                <Link v-if="signup || step !== undefined" :href="login()" class="mb-9 inline-flex items-center gap-2 text-sm">
                    <ArrowLeft class="size-4" /> Voltar para o login
                </Link>
                <p class="mb-2 text-xs font-semibold tracking-widest text-floresta uppercase">
                    {{ step ? 'Recuperação · etapa ' + step + ' de 3' : step === 0 ? 'Recuperação de acesso' : signup ? 'Cadastro' : 'Área do cliente' }}
                </p>
                <h1 class="text-[32px] leading-tight font-bold tracking-tight">{{ title }}</h1>
                <p class="mt-2 mb-8 text-[15px] leading-6 text-profundo/80">{{ subtitle }}</p>
                <slot />
            </div>
        </main>
    </div>
</template>

<style scoped>

h1,h2 {font-family: var(--font-sans)}
.auth aside h2 { color: #fff; }
main :deep(form) {display:grid; gap:1.2rem}
main :deep(a) {color:var(--color-floresta); font-weight:600}
main :deep(a:hover) {text-decoration:underline var(--color-floresta); text-underline-offset:3px}
main :deep(button[type=submit]) {border-radius:6px; background:var(--color-primary); color:white; padding:15px; font-size:15px; font-weight:600; cursor:pointer}
main :deep(button[type=submit]:enabled:hover),
main :deep(button[type=submit]:focus-visible) {background:var(--color-primary-hover)}
main :deep(button:focus-visible) {outline:2px solid var(--color-floresta); outline-offset:3px}
main :deep(button:disabled) {opacity:.6; cursor:wait}
main :deep([role=alert]) {font-size:14px; color:var(--color-error)}
</style>
