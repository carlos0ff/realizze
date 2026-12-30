<script setup lang="ts">
import { ArrowRight, BadgeCheck, ArrowLeftRight, CalendarDays, Car, ChartPie, CreditCard, House, LayoutDashboard, Plane, ShieldCheck, Target, Wallet } from 'lucide-vue-next'

import dashboard from '../../../../docs/screenshots/app.png'

const goals = [
    [ShieldCheck, 'Reserva', 65],
    [Plane, 'Viagem', 40],
    [Car, 'Carro', 25],
] as const
const navigation = [
    [LayoutDashboard, 'Visão geral'], [ArrowLeftRight, 'Movimentações'],
    [Wallet, 'Saldo das contas'], [CreditCard, 'Faturas dos cartões'],
    [ChartPie, 'Gastos por categoria'], [CalendarDays, 'Contas a pagar'], [Target, 'Metas financeiras'],
] as const
</script>

<template>
    <figure aria-hidden="true" class="preview">
        <div class="screen">
            <div class="bg-[#101a41] px-[.8cqw] py-[1.5cqw]">
                <img src="/images/brand/realizze.svg" alt="" class="mb-[2.4cqw] ml-[.8cqw] w-[7cqw]" />
                <div v-for="([icon, label], i) in navigation" :key="label"
                    class="flex items-center gap-[.6cqw] rounded-[.5cqw] px-[.7cqw] py-[.8cqw] text-[.87cqw]"
                    :class="{ 'bg-[#ccdaff] font-semibold text-brand-950': i === 0 }">
                    <component :is="icon" />{{ label }}
                </div>
            </div>
            <!-- Só a área web da captura de demonstração, sem a moldura e o celular do README. -->
            <div class="relative overflow-hidden bg-brand-50">
                <img :src="dashboard" alt="" loading="lazy" width="1900" height="1016"
                    class="absolute top-0 left-0 w-[157%] max-w-none -translate-x-[30.85%] -translate-y-[9.85%]" />
            </div>
        </div>

        <div class="panel calendar">
            <strong class="flex items-center gap-[.6cqw]"><CalendarDays class="text-dourado" /> Dezembro de 2026</strong>
            <div class="mt-[.8cqw] grid grid-cols-2 gap-[1cqw]">
                <div class="grid grid-cols-7 place-items-center text-[.75cqw]">
                    <span v-for="(day, i) in 'DSTQQSS'" :key="'day'+i">{{ day }}</span>
                    <span></span><span></span>
                    <span v-for="day in 31" :key="day" class="grid size-[1.65cqw] place-items-center rounded-full"
                        :class="{ 'bg-dourado text-brand-950': day === 15, 'bg-brand-700': [3, 9, 19, 24].includes(day) }">{{ day }}</span>
                </div>
                <div class="grid grid-cols-2 gap-[.5cqw] text-center text-[.8cqw]">
                    <div class="rounded-[.5cqw] bg-white/5 py-[.6cqw]"><b class="block text-[1.3cqw]">12</b>Pagas</div>
                    <div class="rounded-[.5cqw] bg-white/5 py-[.6cqw]"><b class="block text-[1.3cqw]">3</b>A vencer</div>
                    <div class="grid size-[5cqw] place-items-center self-center justify-self-center rounded-full bg-[conic-gradient(#97b5ff_80%,#ffffff15_0)]">
                        <b class="grid size-[4cqw] place-items-center rounded-full bg-brand-950">80%</b>
                    </div>
                    <div class="flex h-[5cqw] items-end justify-around self-center">
                        <span v-for="h in [35,65,45,90,72]" :key="h" class="w-[.65cqw] rounded-full bg-brand-500 last:bg-dourado" :style="{height: h + '%'}"></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="panel goals">
            <strong>Progresso das metas</strong>
            <div v-for="[icon, name, progress] in goals" :key="name" class="flex items-center gap-[.7cqw]">
                <component :is="icon" class="text-brand-500" /> {{ name }} · {{ progress }}%
                <div class="ml-auto h-[.38cqw] w-[12cqw] rounded-full bg-white/10">
                    <div class="h-full rounded-full bg-brand-400" :style="{width: progress + '%'}"></div>
                </div>
            </div>
            <div class="flex items-center justify-center gap-[1cqw] rounded-[.5cqw] bg-dourado py-[.9cqw] font-bold text-brand-950">Ver minhas metas <ArrowRight /></div>
        </div>

        <div class="panel profile text-center">
            <div class="-m-[1.5cqw] mb-0 h-[7.5cqw] bg-linear-to-br from-brand-800 via-brand-600 to-brand-400"></div>
            <img src="/images/depoimentos/ana.jpg" alt="" class="mx-auto -mt-[4cqw] size-[7.5cqw] rounded-full object-cover" />
            <strong class="mt-[1cqw] flex items-center justify-center gap-[.5cqw]">Ana Lima <BadgeCheck class="text-brand-500" /></strong>
            <p class="mt-[.4cqw] text-[.9cqw] text-brand-300">Finanças pessoais</p>
            <div class="mt-[1.4cqw] flex justify-center gap-[.6cqw]">
                <span v-for="icon in [Wallet, House, Target, Plane]" :key="icon.name" class="rounded-[.4cqw] bg-white/10 p-[.5cqw] text-brand-200"><component :is="icon" /></span>
            </div>
        </div>
    </figure>
</template>

<style scoped>
.preview {
    position: relative;
    container-type: inline-size;
    align-self: center;
    width: 100%;
    max-width: 1160px;
    margin-inline: auto;
    aspect-ratio: 1.6;
    margin-bottom: max(-15%, -174px);
    color: var(--color-brand-100);
}
.screen, .panel {
    position: absolute;
    overflow: hidden;
    font-size: 1.08cqw;
}
.screen {
    inset: 17% 9% 0;
    display: grid;
    grid-template-columns: 16% 84%;
    background: #101a41;
    border-radius: 1.5cqw;
    box-shadow: 0 1cqw 4cqw #080f2b80;
    mask-image: linear-gradient(to bottom, black 59%, transparent 71%);
}
.panel {
    padding: 1.5cqw;
    background: linear-gradient(135deg, #152554, #152554);
    border-radius: 1cqw;
    box-shadow: 0 .9cqw 3cqw #080f2baa;
}
.panel { transform: scale(.8); }
.calendar { top: 5%; left: 42%; width: 33%; transform-origin: top center; }
.goals { top: 42%; left: 0; width: 29%; height: 30%; display: grid; align-content: space-between; transform-origin: left center; }
.profile { top: 38%; right: 0; width: 18%; transform-origin: right center; }
.lucide { width: 1.4cqw; height: 1.4cqw; }
</style>
