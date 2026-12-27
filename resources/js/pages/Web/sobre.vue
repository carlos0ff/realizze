<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import { ArrowRight, CalendarCheck, Target } from 'lucide-vue-next'
import SiteHeader from '@/components/web/SiteHeader.vue'
import { register } from '@/wayfinder/routes/auth'
import { home, recursos, termos } from '@/wayfinder/routes/web'
import { index as blog } from '@/wayfinder/routes/blog'
</script>

<template>
    <Head title="Quem somos — Realizze" />
    <SiteHeader />
    <main class="bg-[#fefdf9] text-profundo">
        <section class="overflow-hidden bg-[#ecfcf3]">
            <div class="mx-auto grid max-w-7xl items-center gap-7 px-5 pt-10 sm:px-10 lg:grid-cols-2 lg:gap-12 lg:pt-0">
                <div class="lg:py-12">
                    <h1 class="text-4xl font-bold tracking-tight sm:text-5xl">Quem somos</h1>
                    <p class="mt-6 max-w-lg leading-relaxed text-slate-700">
                        O Realizze é um app de finanças pessoais. Aqui você anota o que entra e sai, acompanha as contas do mês e planeja o que quer fazer com o dinheiro que sobra.
                    </p>
                    <ul class="mt-7 grid gap-5 sm:grid-cols-2">
                        <li class="flex items-start gap-4">
                            <CalendarCheck class="size-11 shrink-0 rounded-xl bg-white p-2.5 text-floresta shadow-sm" />
                            <div><strong>Contas em dia</strong><p class="mt-1 text-sm text-slate-600">Vencimentos no calendário</p></div>
                        </li>
                        <li class="flex items-start gap-4">
                            <Target class="size-11 shrink-0 rounded-xl bg-white p-2.5 text-floresta shadow-sm" />
                            <div><strong>Metas financeiras</strong><p class="mt-1 text-sm text-slate-600">Sua reserva passo a passo</p></div>
                        </li>
                    </ul>
                </div>
                <div aria-hidden="true" class="relative mx-auto aspect-[5/3] w-full max-w-xl self-end">
                    <img src="/images/features/accounts.png" alt="" class="absolute top-0 right-[7%] w-[41%] rounded-2xl shadow-2xl shadow-petroleo/15" />
                    <svg viewBox="0 0 440 330" class="absolute bottom-0 left-0 w-[80%]" fill="none">
                        <path fill="#b9efd3" d="M42 330C-40 195 65 94 176 138C267 174 246 34 335 77C407 112 344 252 264 330Z"/>
                        <path fill="#073b33" d="M105 117C67 100 73 70 94 57C80 11 132 3 151 23C183 3 219 33 213 63Q242 111 181 136L114 162Z"/>
                        <path fill="#aa573c" d="M142 85L130 141L172 166L190 139L173 93Z"/>
                        <path fill="#d77c54" d="M141 68Q170 78 191 50L209 88L218 99L209 103Q205 143 172 124L145 101C121 108 120 78 141 84Z"/>
                        <path stroke="#073b33" stroke-linecap="round" stroke-width="3" d="M189 87q5 6 10 0m-8 24q7 4 13-1"/>
                        <path stroke="#efb82f" stroke-width="9" d="M121 87C103 17 179 18 194 46"/>
                        <rect x="108" y="71" width="34" height="49" rx="17" fill="#efb82f" transform="rotate(-12 108 71)"/>
                        <path fill="#009b68" d="M63 330Q3 272 88 169L130 134Q157 167 185 138L229 158L272 105Q346 123 302 201Q272 246 227 221L248 330Z"/>
                        <path fill="#014c3c" d="M177 330Q318 193 387 237Q420 256 379 330H329L348 288L271 330Z"/>
                        <path stroke="#004b38" stroke-width="2" d="M98 194L77 253L160 276M181 330L111 310M225 219L209 192M132 111C-11 91 -15 217 101 205S167 252 175 277"/>
                        <path stroke="#97eac0" stroke-width="3" d="M121 142Q147 184 193 146M251 130l24 15m-29-8 23 15M146 270l-14 41"/>
                        <g transform="translate(196 219) skewX(-19)">
                            <rect width="49" height="82" rx="9" fill="#06342e"/>
                            <circle cx="10" cy="10" r="4" fill="#579589"/>
                        </g>
                        <path fill="#d77c54" d="M143 278L179 252Q190 245 195 252L176 269L203 261Q214 260 208 272L186 293L152 303Z"/>
                    </svg>
                </div>
            </div>
        </section>
        <section class="mx-auto grid max-w-7xl items-center gap-8 px-5 py-14 sm:px-10 md:grid-cols-[2fr_3fr] md:gap-14 lg:gap-24 lg:py-16">
            <img src="/images/realizze-hero.jpg" alt="Mulher sorrindo enquanto olha o celular" class="aspect-[5/4] w-full rounded-3xl object-cover object-[50%_35%] md:aspect-[4/5]" />
            <div class="max-w-2xl">
                <p class="font-semibold text-floresta">Nosso manifesto</p>
                <h2 class="mt-3 max-w-lg text-3xl leading-tight font-bold tracking-tight sm:text-4xl">O saldo da conta só conta uma parte da história.</h2>
                <div class="mt-6 space-y-5 leading-relaxed text-slate-700">
                    <p>É sexta-feira. Você olha o saldo antes de combinar um jantar com os amigos. Parece que dá, mas a fatura vence na segunda e ainda falta fazer a compra da semana.</p>
                    <p>É para esses momentos que criamos o Realizze. Quando você vê o que já tem destino, fica mais fácil decidir quanto gastar hoje e quanto guardar para um plano que importa para você.</p>
                    <p>Você escolhe como organizar as despesas e registra cada lançamento sem precisar conectar o banco. Pode começar com uma conta e uma meta, no seu ritmo.</p>
                </div>
                <p class="mt-7 flex items-center gap-3 font-bold">Nós somos o <img src="/images/brand/realizze-green.svg" alt="Realizze" class="w-24" /></p>
            </div>
        </section>
        <section class="bg-brand-50">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-7 px-5 py-14 sm:px-10">
                <div>
                    <h2 class="text-3xl font-bold tracking-tight text-petroleo">Planeje hoje, realize amanhã.</h2>
                    <p class="mt-3 text-slate-700">Explore o painel com dados de exemplo antes de registrar suas contas.</p>
                </div>
                <Link :href="register()" class="flex items-center gap-3 rounded-xl bg-dourado px-6 py-4 font-bold text-petroleo transition-colors hover:bg-gold-400">
                    Testar grátis por 7 dias <ArrowRight class="size-5" />
                </Link>
            </div>
        </section>
    </main>
    <footer class="bg-petroleo text-white">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-6 px-5 py-9 sm:px-10">
            <Link :href="home()"><img src="/images/brand/realizze.svg" alt="Realizze" class="w-28" /></Link>
            <nav aria-label="Rodapé" class="flex flex-wrap gap-5 text-sm">
                <Link :href="recursos()" class="hover:underline">Recursos</Link>
                <Link :href="blog()" class="hover:underline">Blog</Link>
                <Link :href="termos()" class="hover:underline">Termos de uso</Link>
            </nav>
        </div>
    </footer>
</template>
