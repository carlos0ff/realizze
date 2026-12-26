<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import { Check, KeyRound, Mail, ShieldCheck, SquareAsterisk, Wallet } from 'lucide-vue-next'
import { computed } from 'vue'
import { home } from '@/wayfinder/routes/web'

const props = defineProps<{ step?: number }>()
// A solicitação e a confirmação do endereço fazem parte da primeira etapa.
const active = computed(() => Math.max(1, props.step ?? 0))
const steps = [
    { icon: Mail, title: 'Confirme seu e-mail' },
    { icon: SquareAsterisk, title: 'Verifique o código' },
    { icon: KeyRound, title: 'Crie uma nova senha' },
]
</script>

<template>
    <aside class="relative isolate hidden w-[39%] max-w-[700px] flex-col overflow-hidden bg-petroleo px-[4vw] font-sans text-white lg:flex">
        <Link :href="home()" aria-label="Realizze, início" class="self-start">
            <img src="/images/brand/realizze.svg" alt="Realizze" width="128" />
        </Link>
        <div class="intro">
            <template v-if="step === undefined">
                <p class="flex items-center gap-2 text-xs font-semibold tracking-[.14em] text-dourado uppercase">
                    <Wallet class="size-5" aria-hidden="true" /> Finanças pessoais
                </p>
                <h2 class="font-bold text-white">Planeje hoje,<br />realize amanhã<span class="text-dourado">.</span></h2>
                <p class="mt-5 max-w-xs text-[15px] leading-6 text-menta">Organize suas contas e acompanhe o que sobra no fim do mês.</p>
            </template>
            <template v-else>
            <p class="flex items-center gap-2 text-xs font-semibold tracking-[.14em] text-dourado uppercase">
                <ShieldCheck class="size-5" aria-hidden="true" /> Segurança da conta
            </p>
            <h2 class="font-bold text-white">
                De volta à<br />sua conta<span class="text-dourado">.</span>
            </h2>
            <p class="mt-5 text-[15px] leading-6 text-menta">Recupere seu acesso em três passos.</p>
            <ol aria-label="Etapas da recuperação">
                <li v-for="({ icon, title }, i) in steps" :key="title" class="relative flex items-center"
                    :aria-current="active === i + 1 ? 'step' : undefined">
                    <span v-if="i < steps.length - 1" aria-hidden="true" class="connector"
                        :class="{ completed: active > i + 1 }"></span>
                    <span class="grid size-11 shrink-0 place-items-center rounded-full"
                        :class="active === i + 1 ? 'bg-dourado text-petroleo' : active > i + 1 ? 'bg-menta text-petroleo' : 'border border-white/30 text-menta'">
                        <component :is="active > i + 1 ? Check : icon" class="size-5" aria-hidden="true" />
                    </span>
                    <div>
                        <p class="text-[10px] font-semibold tracking-[.14em] uppercase" :class="active === i + 1 ? 'text-dourado' : 'text-menta/75'">
                            {{ active > i + 1 ? 'Concluído' : 'Passo 0' + (i + 1) }}
                        </p>
                        <p class="mt-0.5 text-[15px]" :class="active === i + 1 ? 'font-semibold text-white' : 'text-menta/85'">{{ title }}</p>
                    </div>
                </li>
            </ol>
            </template>
        </div>
        <svg class="pointer-events-none absolute inset-x-0 bottom-0 -z-10 h-[18%] w-full" viewBox="0 0 600 160" preserveAspectRatio="none" fill="none" aria-hidden="true">
            <path d="M0 93Q108 24 252 100T600 41V160H0Z" fill="var(--color-brand-950)"/>
            <path d="M0 133Q160 164 310 92T600 20V160H0Z" fill="var(--color-brand-800)" opacity=".7"/>
            <path d="M0 133Q160 164 310 92T600 20" class="stroke-dourado" stroke-width="1.5" opacity=".7"/>
            <circle cx="310" cy="92" r="5" class="fill-dourado"/>
        </svg>
        <p class="text-xs text-menta">© {{ new Date().getFullYear() }} Realizze</p>
    </aside>
</template>

<style scoped>
aside { padding-block: clamp(28px, 5vh, 56px); }
aside img { width: 128px; }
.intro { margin-block: auto; padding-block: 40px clamp(64px, 10vh, 120px); }
h2 { margin-top: 20px; font-size: clamp(38px, 3.5vw, 60px); line-height: 1.08; letter-spacing: -.045em; }
ol { margin-top: 36px; display: grid; gap: 24px; }
li { gap: 16px; }
.connector { position: absolute; top: 100%; left: 21px; width: 1px; height: 24px; background-color: #ffffff40; }
.connector.completed { background-color: var(--color-dourado); }
aside > svg { height: 18%; }
</style>
