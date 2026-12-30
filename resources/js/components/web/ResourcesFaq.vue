<script setup lang="ts">
import { ref } from 'vue'
import { CircleHelp, CircleUserRound, Plus, UsersRound } from 'lucide-vue-next'

const selected = ref(0)
const groups = [
    {
        label: 'Para você',
        icon: CircleUserRound,
        questions: [
            ['O Realizze se conecta automaticamente ao meu banco?', 'Não. Você registra as receitas e despesas manualmente. Para começar, crie uma conta em Saldo das contas e adicione seus lançamentos em Movimentações.'],
            ['Posso importar um extrato bancário?', 'A importação de extratos ainda não está disponível. Para conferir seus registros, selecione o mês e procure pela descrição da compra em Movimentações.'],
            ['Como uso o Realizze no celular?', 'Abra o site no navegador do celular e entre com o mesmo e-mail que usa no computador. Você pode consultar e registrar suas despesas sem instalar nada.'],
            ['Como acompanho as faturas dos meus cartões?', 'Identifique o cartão ao registrar uma compra. Em Faturas dos cartões, confira os lançamentos que você cadastrou e o total de cada cartão.'],
            ['Posso definir um limite para cada categoria?', 'Sim. Entre em Gastos por categoria, escolha o mês e defina um limite. O painel mostra quanto você já gastou em relação ao valor planejado.'],
            ['Preciso cadastrar um cartão para testar?', 'Não. Crie sua conta com nome, e-mail e senha. Ao entrar, você verá o painel com dados fictícios.'],
            ['Como acompanho uma meta de economia?', 'Abra Metas financeiras, dê um nome à meta e informe quanto quer guardar. Registre cada valor reservado para acompanhar seu progresso.'],
        ],
    },
    {
        label: 'Para empresa',
        icon: UsersRound,
        questions: [
            ['Posso organizar as finanças do meu negócio no Realizze?', 'O Realizze é voltado às finanças pessoais. Você pode acompanhar entradas e despesas do trabalho manualmente, mas não há um módulo contábil ou fiscal para empresas.'],
            ['Como separo as despesas pessoais das profissionais?', 'Em Saldo das contas, crie uma conta para cada finalidade. Ao lançar uma despesa, selecione a conta correspondente. O saldo geral reúne todas as contas do perfil.'],
            ['Como registro o pagamento de um cliente?', 'Em Movimentações, selecione Receita. Informe a descrição do serviço, o valor, a data e a conta em que recebeu o pagamento.'],
            ['Como acompanho os vencimentos dos fornecedores?', 'Cadastre cada despesa em Contas a pagar. Consulte as datas no calendário e marque a conta como paga depois de efetuar o pagamento.'],
            ['Como registro uma transferência entre minhas contas?', 'Em Transferências, informe a origem, o destino, a data e o valor. Assim, a movimentação entre contas não entra como uma nova receita ou despesa.'],
            ['Minha equipe pode acessar o mesmo painel?', 'O acesso é individual. A versão atual não oferece permissões por colaborador. Mantenha sua senha e seus códigos de acesso em sigilo.'],
            ['O Realizze emite notas fiscais ou boletos?', 'Não. Você pode acompanhar os valores recebidos e pagos, mas a emissão de documentos fiscais e cobranças deve ser feita em outro serviço.'],
        ],
    },
]
</script>

<template>
    <section id="perguntas-frequentes" aria-labelledby="resources-faq-title" class="site-wrap pt-16 text-profundo lg:pt-24">
        <div class="relative mx-auto max-w-5xl">
            <div class="text-center">
                <span class="inline-flex items-center gap-2 rounded-full bg-blue-50 px-4 py-2 text-xs font-semibold tracking-wider text-blue-800 uppercase">
                    <CircleHelp aria-hidden="true" class="size-4" /> O que você precisa saber
                </span>
                <h2 id="resources-faq-title" class="mx-auto mt-6 max-w-3xl text-3xl leading-tight font-bold tracking-tight text-balance sm:text-[42px]">
                    Ficou em dúvida? Confira as perguntas frequentes sobre o Realizze.
                </h2>
                <div role="group" aria-label="Escolha o público" class="mt-8 inline-flex max-w-full rounded-full border border-slate-200 p-1.5">
                    <button v-for="(group, i) in groups" :key="group.label" type="button"
                        :aria-pressed="selected === i" aria-controls="resources-questions"
                        class="flex min-h-11 cursor-pointer items-center justify-center gap-2 rounded-full px-3 text-sm font-semibold transition-colors sm:min-w-44 sm:py-4 sm:text-base"
                        :class="selected === i ? 'bg-brand-800 text-white' : 'text-slate-600 hover:bg-menta'"
                        @click="selected = i">
                        <component :is="group.icon" class="size-5 max-[360px]:hidden" :class="{ 'text-brand-300': selected === i }" aria-hidden="true" />
                        {{ group.label }}
                    </button>
                </div>
            </div>
            <div id="resources-questions" class="mt-10 space-y-3 sm:mt-14 sm:space-y-4">
                <details v-for="[question, answer] in groups[selected].questions" :key="question" name="resources-faq"
                    class="group rounded-2xl bg-[#f6f6f9] transition-colors open:bg-brand-50 sm:rounded-3xl">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 rounded-2xl px-5 py-5 font-semibold hover:text-floresta focus-visible:outline-petroleo group-open:text-petroleo sm:px-8 sm:py-6 sm:text-lg [&::-webkit-details-marker]:hidden">
                        {{ question }}
                        <span class="grid size-7 shrink-0 place-items-center rounded-full bg-brand-800 text-white">
                            <Plus aria-hidden="true" class="size-4 group-open:rotate-45 motion-safe:transition-transform" />
                        </span>
                    </summary>
                    <p class="px-5 pb-6 leading-relaxed text-slate-700 sm:pr-20 sm:pl-8">{{ answer }}</p>
                </details>
            </div>
        </div>
    </section>
</template>
