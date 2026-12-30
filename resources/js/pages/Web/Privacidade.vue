<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import { ArrowRight, ArrowUp, Mail, ShieldCheck } from 'lucide-vue-next'
import { termos } from '@/wayfinder/routes/web'
import SiteHeader from '@/components/web/SiteHeader.vue'
import SiteFooter from '@/components/web/SiteFooter.vue'

defineProps<{ sessionName: string; sessionMinutes: number; expireOnClose: boolean }>()

const title = 'Política de Privacidade'
const summary = 'Entenda quais dados o Realizze usa para organizar suas finanças, como protegemos sua conta e quais escolhas você pode fazer.'
const sections = [
    { id: 'sobre', title: 'A quem se aplica' },
    { id: 'dados', title: 'Dados que usamos' },
    { id: 'finalidades', title: 'Finalidades e bases legais' },
    { id: 'navegador', title: 'Cookies e armazenamento' },
    { id: 'compartilhamento', title: 'Serviços de terceiros' },
    { id: 'seguranca', title: 'Segurança e retenção' },
    { id: 'direitos', title: 'Seus direitos' },
    { id: 'alteracoes', title: 'Atualizações da política' },
]
</script>

<template>
    <Head :title="title + ' — Realizze'">
        <meta name="description" :content="summary" />
    </Head>
    <SiteHeader />
    <main id="inicio" class="bg-white text-profundo">
        <header class="bg-petroleo text-white">
            <div class="mx-auto max-w-6xl px-5 py-12 sm:px-10 lg:py-16">
                <div class="flex items-center gap-3 text-xs font-bold tracking-widest uppercase">
                    <ShieldCheck aria-hidden="true" class="size-6 text-dourado" />
                    Realizze · Transparência
                </div>
                <h1 class="mt-5 text-4xl font-bold tracking-tight text-white sm:text-5xl">{{ title }}</h1>
                <p class="mt-5 max-w-2xl text-base leading-relaxed text-brand-100 sm:text-lg">{{ summary }}</p>
                <p class="mt-6 text-sm text-brand-300">Atualizado em <time datetime="2026-12-28">28 de dezembro de 2026</time></p>
            </div>
        </header>
        <div class="mx-auto grid max-w-6xl items-start gap-10 px-5 py-10 sm:px-10 lg:grid-cols-[17rem_minmax(0,1fr)] lg:gap-16 lg:py-16">
            <nav aria-label="Sumário" class="rounded-2xl bg-menta p-6 lg:sticky lg:top-6 lg:max-h-[calc(100dvh-3rem)] lg:overflow-y-auto">
                <p class="mb-4 font-bold text-petroleo">Nesta página</p>
                <ol class="space-y-3 text-sm">
                    <li v-for="(section, i) in sections" :key="section.id">
                        <a :href="'#' + section.id" class="flex gap-3 hover:text-floresta hover:underline">
                            <span aria-hidden="true" class="font-semibold text-floresta">{{ String(i + 1).padStart(2, '0') }}</span>
                            {{ section.title }}
                        </a>
                    </li>
                </ol>
                <a href="#contato" class="mt-5 flex items-center gap-2 border-t border-petroleo/15 pt-4 font-semibold text-petroleo hover:underline">
                    <Mail class="size-4" aria-hidden="true" /> Fale conosco
                </a>
            </nav>
            <article class="min-w-0 space-y-10">
                <section v-for="section in sections" :id="section.id" :key="section.id" class="scroll-mt-8">
                    <h2 class="mb-4 text-2xl font-bold tracking-tight text-petroleo">{{ section.title }}</h2>
                    <div class="copy space-y-4 leading-7 text-slate-700">
                        <template v-if="section.id === 'sobre'">
                            <p>Esta política cobre o site, o blog e o painel financeiro do Realizze. Você pode consultar as páginas públicas sem criar uma conta. Para salvar movimentações, metas e preferências, é preciso entrar.</p>
                            <p>O projeto está em desenvolvimento. O painel abre em modo de demonstração. Para gerenciar suas finanças, escolha <strong>Acessar meus dados</strong>. Os exemplos ficam separados dos lançamentos pessoais e vinculados à sua conta.</p>
                        </template>
                        <ul v-else-if="section.id === 'dados'">
                            <li><strong>Conta.</strong> Nome, e-mail, senha protegida por hash e data do último acesso. Na recuperação de senha, usamos um código temporário e registramos as tentativas de validação.</li>
                            <li><strong>Finanças.</strong> Nomes de contas e cartões, descrições, valores, datas, categorias, pagamentos, transferências, limites e metas que você registra.</li>
                            <li><strong>Preferências.</strong> Organização do painel, visibilidade dos saldos, alertas e plano de interesse.</li>
                            <li><strong>Navegação.</strong> Dados de sessão, endereço IP e informações do navegador podem ser registrados durante o acesso. O blog conta visualizações de artigos e usa o texto pesquisado para filtrar resultados.</li>
                        </ul>
                        <template v-else-if="section.id === 'finalidades'">
                            <p>Para prestar o serviço solicitado, usamos os dados de cadastro e os lançamentos para autenticar você, calcular saldos, exibir o fluxo mensal, acompanhar metas e avisar sobre vencimentos. A base aplicável é a execução do contrato ou de procedimentos solicitados antes da contratação.</p>
                            <p>A prevenção de abusos, como a limitação de tentativas de login, pode se apoiar no legítimo interesse em proteger o serviço, respeitados os seus direitos. Obrigações legais e o exercício regular de direitos também podem exigir o uso de registros específicos.</p>
                            <p>Quando uma atividade depender do seu consentimento, você poderá recusar ou revogar a autorização. A revogação vale para o tratamento que depende dessa escolha.</p>
                        </template>
                        <template v-else-if="section.id === 'navegador'">
                            <p>Cookies são pequenos registros que o navegador armazena e envia ao site. O Realizze usa os seguintes recursos para manter a sessão, proteger formulários e lembrar suas escolhas.</p>
                            <ul>
                                <li><strong>Sessão ({{ sessionName }}).</strong> Identifica sua sessão. O prazo configurado é de {{ sessionMinutes }} minutos de inatividade<span v-if="expireOnClose">, com expiração do cookie ao fechar o navegador</span>.</li>
                                <li><strong>Proteção de formulários (XSRF-TOKEN).</strong> Ajuda o servidor a verificar as solicitações feitas pelo site. O prazo configurado é de {{ sessionMinutes }} minutos e pode ser renovado durante o uso.</li>
                                <li><strong>Lembrar-me.</strong> Ao marcar essa opção, você permite que um cookie com prefixo remember_ mantenha o acesso após fechar o navegador. O prazo padrão é de até 400 dias. Use a opção de sair para encerrar o acesso neste navegador.</li>
                                <li><strong>Menu lateral.</strong> A preferência de menu recolhido fica no armazenamento local do navegador, na chave realizze:rail. Ela permanece até você alterá-la ou apagar os dados do site.</li>
                            </ul>
                            <p>Para limpar esses registros, abra as configurações de privacidade do navegador, procure os dados de sites, localize o endereço do Realizze e remova os dados. Isso pode exigir novo login e redefinir o menu. Os lançamentos salvos na conta continuam disponíveis.</p>
                            <p>Bloquear os cookies de sessão pode impedir o login e o envio de formulários. A versão atual do Realizze não inclui cookies próprios de publicidade.</p>
                        </template>
                        <template v-else-if="section.id === 'compartilhamento'">
                            <p>Conforme o ambiente, serviços de hospedagem, banco de dados e entrega de e-mails podem processar informações para manter a plataforma e enviar códigos de recuperação. Também pode haver compartilhamento para cumprir uma obrigação legal ou ordem válida.</p>
                            <p>Algumas fotos de autores são carregadas do GitHub. Ao solicitar a imagem, seu navegador transmite dados técnicos, como o endereço IP, ao provedor. Serviços externos podem processar esses dados fora do Brasil. Consulte a <a href="https://docs.github.com/pt/site-policy/privacy-policies/github-general-privacy-statement">política do GitHub</a>.</p>
                            <p>Ao abrir links de redes sociais ou compartilhar um artigo, você passa a usar o serviço escolhido, que segue suas próprias regras de privacidade.</p>
                        </template>
                        <template v-else-if="section.id === 'seguranca'">
                            <p>O acesso ao painel exige autenticação. O Realizze limita tentativas de login e vincula os registros financeiros ao usuário. Evite escrever senhas bancárias, números completos de cartões ou dados de terceiros nas descrições.</p>
                            <p>Os registros financeiros e as preferências ficam associados à conta para preservar o histórico. A expiração da sessão não apaga esses registros. Você pode pedir a exclusão pelo canal abaixo. Alguns dados podem ser conservados nas hipóteses previstas em lei, como o cumprimento de obrigação legal.</p>
                            <p>Se suspeitar de acesso indevido, altere sua senha e entre em contato. Nunca envie senhas ou códigos de recuperação por e-mail.</p>
                        </template>
                        <template v-else-if="section.id === 'direitos'">
                            <p>A Lei Geral de Proteção de Dados Pessoais (LGPD) prevê direitos que você pode exercer gratuitamente, conforme as condições de cada caso.</p>
                            <ul>
                                <li>Confirmar o tratamento, acessar seus dados e corrigir informações incompletas, inexatas ou desatualizadas.</li>
                                <li>Solicitar portabilidade, anonimização, bloqueio ou eliminação nas hipóteses legais.</li>
                                <li>Saber com quem seus dados são compartilhados, conhecer as consequências de negar o consentimento e revogá-lo quando aplicável.</li>
                                <li>Contestar tratamentos irregulares e solicitar a revisão de decisões exclusivamente automatizadas que afetem seus interesses.</li>
                            </ul>
                            <p>Use o <a href="#contato">canal de contato</a> e indique o pedido e o e-mail da conta. Para evitar acesso por terceiros, pode ser necessário confirmar sua identidade. Caso a solicitação não seja atendida, você pode recorrer à <a href="https://www.gov.br/anpd/pt-br/assuntos/titular-de-dados/direito-dos-titulares">ANPD</a>.</p>
                        </template>
                        <p v-else>Esta página indica a data da última revisão. Consulte a política quando houver mudanças nos recursos ou no uso de dados. Para mais informações, veja o <a href="https://www.planalto.gov.br/ccivil_03/_ato2015-2018/2018/lei/l13709.htm">texto da LGPD</a> e o <a href="https://www.gov.br/anpd/pt-br/centrais-de-conteudo/materiais-educativos-e-publicacoes/guia_orientativo_cookies_e_protecao_de_dados_pessoais">guia de cookies da ANPD</a>.</p>
                    </div>
                </section>
                <section id="contato" class="rounded-2xl bg-menta p-6 text-petroleo">
                    <h2 class="text-xl font-bold">Fale conosco</h2>
                    <p class="my-3 leading-relaxed">Para tirar dúvidas ou fazer um pedido sobre seus dados, escreva para José Carlos, responsável pelo projeto Realizze.</p>
                    <a href="mailto:carlosiilva66@gmail.com" class="font-semibold underline underline-offset-4">carlosiilva66@gmail.com</a>
                </section>
                <div class="flex flex-wrap justify-between gap-5 text-sm font-semibold text-petroleo">
                    <Link :href="termos()" class="flex items-center gap-2 hover:underline">
                        Termos de uso <ArrowRight aria-hidden="true" class="size-4" />
                    </Link>
                    <a href="#inicio" class="flex items-center gap-2 hover:underline">Voltar ao topo <ArrowUp aria-hidden="true" class="size-4" /></a>
                </div>
            </article>
        </div>
    </main>
    <SiteFooter />
</template>

<style scoped>
.copy :deep(ul) { list-style: disc; padding-left: 1.25rem; }
.copy :deep(li + li) { margin-top: .65rem; }
.copy :deep(a) { color: #193bbd; text-decoration: underline; text-underline-offset: 3px; }
.copy :deep(strong) { color: #101a41; }
</style>
