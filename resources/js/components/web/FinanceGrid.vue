<script setup lang="ts">
import { ArrowUpRight, Landmark, Plane, ShoppingBasket, Wallet } from 'lucide-vue-next'
import { planos } from '@/wayfinder/routes/web'
</script>

<template>
    <section class="site-wrap py-14 lg:pt-20" aria-labelledby="overview-title">
        <h2 id="overview-title" class="mb-10 text-center text-3xl font-bold tracking-tight text-profundo lg:text-5xl">
            Seu dinheiro, <span class="text-brand-700">em detalhes.</span>
        </h2>
        <div class="mosaic">
            <article class="month">
                <h3>Planeje seu mês<br>passo a passo</h3>
                <p>Registre o que entra, acompanhe os gastos e veja quanto sobrou.</p>
                <div class="phone" aria-hidden="true">
                    <b>Meu mês</b>
                    <small>Saldo disponível</small>
                    <strong>R$ 2.600,00</strong>
                    <div class="bars">
                        <i v-for="h in [24,39,32,52,43,65,54,72,84,66,98]" :key="h" :style="{height:h+'%'}"></i>
                    </div>
                    <div class="movement"><Wallet /> Salário <b>+ R$ 5.800</b></div>
                    <div class="movement"><ShoppingBasket /> Mercado <b>− R$ 125</b></div>
                </div>
            </article>
            <article class="accounts">
                <h3>Suas contas</h3>
                <p>Confira os saldos da conta corrente e da reserva em um só lugar.</p>
                <div class="phone" aria-hidden="true">
                    <b>Minhas contas</b>
                    <div class="movement"><Landmark /> Corrente</div>
                    <div class="balance">Saldo total<strong>R$ 2.600,00</strong></div>
                </div>
            </article>
            <a class="people" href="#voices-title">
                <h3>Quem usa<br>o Realizze</h3>
                <div class="flex justify-center -space-x-2" aria-hidden="true">
                    <img v-for="name in ['ana','bruno','clara','daniel']" :key="name" :src="'/images/depoimentos/'+name+'.jpg'" alt="" loading="lazy" class="size-11 rounded-full border-2 border-white object-cover">
                </div>
                <span>Relatos ilustrativos <ArrowUpRight /></span>
            </a>
            <article class="credit">
                <h3>Cartões de crédito</h3>
                <p>Acompanhe suas compras e a data de vencimento de cada fatura.</p>
                <div aria-hidden="true" class="plastic">Realizze <small>•••• 0426</small></div>
            </article>
            <a class="goals" :href="planos.url()">
                <h3>Metas com<br>o Realizze PRO</h3>
                <p>Veja quanto falta para a próxima viagem.</p>
                <span>Ver planos <ArrowUpRight /></span>
                <aside aria-hidden="true"><Plane /> Viagem<strong>R$ 1.500</strong><progress value="75" max="100"></progress></aside>
            </a>
            <article class="expenses">
                <h3>Gastos por categoria</h3>
                <p>Descubra o que pesa mais no orçamento.</p>
                <aside aria-hidden="true">Gastos do mês<div>R$ 3.200</div></aside>
            </article>
        </div>
    </section>
</template>

<style scoped>
.mosaic {
    display:grid;
    gap:18px;
    grid-template-columns:repeat(12,minmax(0,1fr));
    color:#101631;
}
.mosaic > * {
    position:relative;
    isolation:isolate;
    overflow:hidden;
    padding:clamp(24px,2.5vw,40px);
    border-radius:22px;
    background:#ebf0ff;
    min-height:245px;
}
.mosaic h3 { font-size:clamp(22px,2vw,30px); font-weight:700; letter-spacing:-.04em; line-height:1.17 }
.mosaic p { margin-top:12px; font-size:15px; line-height:1.55; opacity:.89 }
.mosaic span { display:inline-flex; align-items:center; gap:5px; font-weight:700; font-size:14px }
.mosaic span svg { width:18px }
.mosaic a:hover span { text-decoration:underline }
.mosaic .month,.mosaic .credit { background:radial-gradient(ellipse at 90% 120%,#375ffb,transparent 68%),#101b44; color:white }
.month { grid-column:span 4; grid-row:span 2; text-align:center }
.phone {
    position:absolute; top:39%; left:50%; transform:translateX(-50%);
    width:min(76%,278px); height:470px; padding:45px 16px 0;
    background:linear-gradient(#fff,#e4eaff); color:#101631;
    border:7px solid #0a0e1c; border-radius:38px; box-shadow:0 0 0 2px #98a3c0,0 20px 42px #06144940;
    text-align:left;
}
.phone::before { content:''; position:absolute; top:9px; left:50%; transform:translateX(-50%); width:34%; height:17px; background:#0a0e1c; border-radius:18px }
.phone small,.plastic small { display:block; margin-top:20px }
.mosaic strong { display:block; font-size:23px; letter-spacing:-.04em }
.bars { height:85px; display:flex; align-items:end; gap:4px; margin:12px 0 18px }
.bars i { flex:1; background:#acbeff; border-radius:5px }
.bars i:last-child { background:#294fff }
.movement { display:flex; align-items:center; gap:6px; margin:9px 0; padding:10px; border-radius:12px; background:white; font-size:12px }
.movement svg { color:#294fff; width:17px }
.movement b { margin-left:auto }
.month::after { content:''; position:absolute; inset:80% 0 0; background:linear-gradient(transparent,#101b44dd) }
.mosaic .accounts { grid-column:span 8; padding-right:46%; background:repeating-radial-gradient(circle at 73% 102%,transparent 0 45px,#284df411 46px 47px),#ebf0ff }
.accounts .phone { left:73%; top:16%; width:clamp(166px,16vw,212px); padding:34px 12px; font-size:14px }
.balance { margin:6px -43px; padding:10px 20px; border-radius:12px; background:#2549ed; color:white; font-size:12px; box-shadow:0 8px 20px #122b9433 }
.balance strong { font-size:19px }
.mosaic .people { grid-column:span 3; display:grid; place-items:center; gap:16px; text-align:center; padding-inline:10px; background:linear-gradient(145deg,#d4deff,#f2f5ff 55%,#dbe4ff) }
.people span { color:#193bbd }
.credit { grid-column:span 5 }
.credit p { width:60% }
.plastic { position:absolute; right:-14px; bottom:-26px; padding:18px; width:42%; height:146px; background:linear-gradient(120deg,#fff,#a9c1ff); color:#101a41; font-weight:800; border-radius:14px; transform:rotate(-10deg); box-shadow:-18px 20px 0 #698aff }
.plastic::after { content:''; position:absolute; top:50px; left:18px; width:28px; height:20px; border-radius:5px; background:linear-gradient(45deg,#bc9039,#ffeac1) }
.plastic small { margin-top:49px }
.mosaic .goals,.mosaic .expenses { grid-column:span 6; padding-right:47% }
.mosaic .goals { color:white; background:linear-gradient(115deg,#183cd6,#4267ff) }
.goals span { margin-top:17px }
aside { position:absolute; background:white; padding:20px; top:17%; right:5%; width:39%; border-radius:16px; font-size:14px; font-weight:600; box-shadow:0 16px 45px #0c207425 }
.goals aside { background:#101b44; transform:rotate(-7deg); right:-2%; width:45%; top:24% }
.goals svg { display:inline; margin-right:5px }
.goals strong { margin:12px 0 }
progress { width:90%; height:9px; accent-color:#81caff; border-radius:8px; overflow:hidden }
progress::-webkit-progress-bar { background:#394a79 }
progress::-webkit-progress-value { background:#81caff }
.expenses aside div { display:grid; place-items:center; margin:18px auto 0; width:min(100%,155px); aspect-ratio:1; border-radius:50%; background:radial-gradient(closest-side,white 80%,transparent 82%),conic-gradient(#294fff 49%,white 49% 50%,#8d78ff 50% 79%,white 79% 80%,#6acbff 80% 99%,white 99%) }
@media(max-width:960px){
    .mosaic { grid-template-columns:repeat(2,minmax(0,1fr)); grid-auto-flow:dense }
    .mosaic > *, .mosaic .people { grid-column:span 1 }
    .mosaic .accounts,.mosaic .goals,.mosaic .expenses { grid-column:span 2 }
    .month { min-height:535px }
    .credit { min-height:290px }
    .credit p { width:100% }
    .plastic { width:52%; bottom:-50px }
}
@media(max-width:640px){
    .mosaic { display:flex; flex-direction:column; gap:14px }
    .mosaic .accounts { min-height:355px; padding-right:24px }
    .accounts .phone { top:44%; left:50% }
    .mosaic .credit { min-height:280px }
    .plastic { width:48%; right:-10px; bottom:-40px }
    .mosaic .expenses, .mosaic .goals { padding-left:18px }
    .expenses h3 { font-size:20px }
    aside { padding:13px; font-size:12px }
    .mosaic strong { font-size:18px }
    .mosaic .expenses { min-height:215px }
}
</style>
