<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import { ArrowRight, Bell, Check, Smartphone } from 'lucide-vue-next'
import { register } from '@/wayfinder/routes/auth'

const benefits = [
    'Registre receitas e despesas na hora da compra.',
    'Confira o saldo das suas contas em uma só tela.',
    'Acompanhe as faturas dos cartões.',
    'Veja quanto falta para atingir suas metas.',
    'Consulte os vencimentos também pelo computador.',
]
</script>

<template>
    <section id="beneficios" aria-labelledby="benefits-title" class="overflow-hidden bg-[#fffbe9] text-profundo">
        <div class="site-wrap grid items-center gap-10 py-14 lg:grid-cols-2 lg:gap-14 lg:py-20">
            <div>
                <span class="mb-6 grid size-12 place-items-center rounded-xl bg-dourado text-petroleo">
                    <Smartphone aria-hidden="true" />
                </span>
                <h2 id="benefits-title" class="text-3xl leading-tight font-bold tracking-tight sm:text-4xl xl:text-[42px]">
                    Suas finanças no celular
                </h2>
                <p class="mt-3 max-w-lg text-lg leading-relaxed text-slate-700">
                    Abra o Realizze no navegador e organize suas contas de onde estiver, sem instalar nada.
                </p>
                <Link :href="register()" class="mt-7 inline-flex items-center gap-5 rounded-xl bg-petroleo px-6 py-4 font-bold text-white hover:bg-[#102521]">
                    Testar grátis por 7 dias <ArrowRight class="size-5" aria-hidden="true" />
                </Link>
                <ul class="mt-8 grid gap-4 text-slate-700">
                    <li v-for="benefit in benefits" :key="benefit" class="flex items-start gap-3">
                        <Check class="mt-0.5 size-5 shrink-0 rounded-full border-2 border-dourado p-0.5 text-petroleo" aria-hidden="true" />
                        {{ benefit }}
                    </li>
                </ul>
            </div>
            <figure class="relative mx-auto aspect-[1.15] w-full max-w-[610px] [container-type:inline-size]">
                <div class="absolute bottom-0 left-[13%] h-[95%] w-[56%] overflow-hidden rounded-[3cqw] bg-dourado pt-[2cqw]">
                    <img src="/images/realizze-hero.jpg" alt="" loading="lazy" class="size-full rounded-t-[2cqw] object-cover object-top" />
                </div>
                <img src="/images/features/monthly-plan.png" width="375" height="812" loading="lazy"
                    alt="Resumo Meu mês do Realizze no celular"
                    class="absolute top-[9%] right-[7%] w-[33%] rounded-[4.5cqw] border-[0.8cqw] border-petroleo bg-white shadow-2xl" />
                <div aria-hidden="true" class="absolute top-0 right-0 grid size-[15cqw] rotate-12 place-items-center rounded-full bg-dourado text-petroleo shadow-sm">
                    <Smartphone class="size-[7cqw]" />
                </div>
                <figcaption class="absolute bottom-[8%] left-0 w-[38%] rounded-[2cqw] bg-white p-[3cqw] text-[2.4cqw] shadow-xl">
                    <span class="mb-[2cqw] flex items-center gap-[1cqw] font-bold text-petroleo">
                        <Bell class="size-[4.5cqw] rounded-full bg-dourado p-[0.7cqw]" aria-hidden="true" /> Realizze
                    </span>
                    <strong>Contas a vencer</strong>
                    <span class="mt-[1cqw] block text-slate-600">Confira os próximos pagamentos no calendário.</span>
                </figcaption>
            </figure>
        </div>
    </section>
</template>
