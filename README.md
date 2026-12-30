<p align="center">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="./.github/wordmark-dark.svg">
    <img src="./.github/wordmark.svg" width="540" alt="Realizze — Planeje hoje, realize amanhã.">
  </picture>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <a href="https://github.com/carlos0ff/realizze/stargazers"><img src="https://img.shields.io/github/stars/carlos0ff/realizze?labelColor=1f2328&style=for-the-badge&color=e3b341&label=STARS&logo=github" alt="Stars"></a>
  <img src="https://img.shields.io/badge/Vue.js-35495E?style=for-the-badge&logo=vuedotjs&logoColor=white" alt="Vue.js">
  <a href="https://github.com/carlos0ff/realizze/network/members"><img src="https://img.shields.io/github/forks/carlos0ff/realizze?labelColor=1f2328&style=for-the-badge&color=2f81f7&label=FORKS&logo=git" alt="Forks"></a>
  <img src="https://img.shields.io/badge/Inertia.js-7554CA?style=for-the-badge&logo=inertia&logoColor=white" alt="Inertia.js">
  <a href="https://github.com/carlos0ff/realizze/issues"><img src="https://img.shields.io/github/issues/carlos0ff/realizze?labelColor=1f2328&style=for-the-badge&color=3fb950&label=ISSUES&logo=github" alt="Issues"></a>
  <img src="https://img.shields.io/badge/TypeScript-3178C6?style=for-the-badge&logo=typescript&logoColor=white" alt="TypeScript">
  <a href="https://github.com/carlos0ff/realizze/blob/main/composer.json"><img src="https://img.shields.io/badge/License-MIT-f0883e?style=for-the-badge&labelColor=1f2328&label=License&logo=opensourceinitiative&logoColor=26843e&color=f0883e" alt="License MIT"></a>
  <img src="https://img.shields.io/badge/Tailwind_CSS-0F7289?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/PostgreSQL-4169E1?style=for-the-badge&logo=postgresql&logoColor=white" alt="PostgreSQL">
</p>

# Realizze

O **Realizze** é um projeto de gestão financeira pessoal. A proposta é reunir receitas e despesas para responder a duas perguntas do dia a dia. Quanto ainda posso gastar este mês? Quanto falta para alcançar minha meta?

**Em desenvolvimento.** A página inicial apresenta os recursos do Realizze. Após o login, o painel reúne o saldo das contas, as despesas, as faturas e as metas do mês.

> **Uso de IA** — Desenvolvo o código do projeto sem IA. Usei IA para criar as imagens e editar este README.

## Conheça o Realizze

### Página inicial

![Página inicial do Realizze com resumo do saldo mensal, reserva de emergência e gastos por categoria](./docs/screenshots/landing-page.jpg)

### Painel com dados de demonstração

![Visão geral do Realizze com saldo fictício de R$ 2.600,00, gráfico de entradas e saídas, despesas a pagar e contas](./docs/screenshots/app.jpg)

## Primeiro acesso

Depois de [iniciar o projeto](#execução-local) com o banco de demonstração, teste o fluxo em uma janela anônima.

1. Abra [a área privada](http://localhost:8000/app). O Realizze deve levar você à tela de login.
2. Use o e-mail `test@example.com` e a senha `myeggs` definidos no [DatabaseSeeder](database/seeders/DatabaseSeeder.php).
3. Após o login, confira se o navegador voltou para `/app` e exibiu a **Visão geral** do painel.
4. Com a sessão ativa, abra [a página de login](http://localhost:8000/auth/entrar). Você deve voltar à área privada.

> [!NOTE]
> A conta de demonstração é exclusiva para desenvolvimento local. Se você já usou o navegador para entrar, uma sessão ativa pode levar você diretamente ao painel.

## Execução local

Use PHP 8.4.1 ou superior com PDO SQLite, Composer, Node.js 22.12 ou superior e npm. O [ambiente de exemplo](.env.example) usa SQLite. O [Laravel Sail](compose.yaml) também inclui PostgreSQL, MySQL e Redis.

### 1. Prepare uma cópia local

Os comandos abaixo são para uma instalação nova no Linux, macOS ou WSL.

```bash
git clone https://github.com/carlos0ff/realizze.git
cd realizze
cp .env.example .env
composer install
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
```

### 2. Inicie o Laravel

```bash
php artisan serve --port=8000
```

### 3. Inicie o Vite

Em outro terminal, na raiz do projeto, gere as ações que o formulário de login importa e inicie o frontend.

```bash
npm install
php artisan wayfinder:generate
npm run dev
```

Abra [localhost:8000/app](http://localhost:8000/app) e siga o roteiro de [primeiro acesso](#primeiro-acesso).

<details>
<summary><strong>Comandos úteis</strong></summary>

| Comando | Finalidade |
| --- | --- |
| `php artisan route:list --except-vendor` | Conferir as rotas da aplicação |
| `php artisan migrate:status` | Consultar o estado das migrações |
| `php artisan wayfinder:generate` | Atualizar as ações TypeScript após mudanças nas rotas |
| `npm run prettier:analyse` | Verificar a formatação do frontend |
| `npm run build` | Gerar os arquivos de produção |

</details>

## Rotas

| Método | Caminho | Acesso | Comportamento |
| --- | --- | --- | --- |
| GET | `/` | Público | Exibe a página inicial |
| GET | `/auth/entrar` | Visitante | Exibe o formulário de login |
| POST | `/auth/entrar` | Visitante | Valida as credenciais e inicia a sessão |
| GET | `/app` | Autenticado | Exibe a área privada |
| POST | `/auth/sair` | Autenticado | Encerra a sessão e retorna ao login |

O [controlador de login](app/Http/Controllers/Auth/LoginController.php) limita tentativas por combinação de e-mail e IP. Após cinco falhas, o formulário informa o tempo de espera. Quando o login funciona, o Laravel regenera a sessão e redireciona para a página solicitada ou para `/app`.

## Arquitetura

O Laravel controla as rotas e a sessão. O Inertia conecta cada rota à página Vue correspondente. O Wayfinder gera as funções TypeScript usadas para enviar o formulário.

| Onde começar | Responsabilidade |
| --- | --- |
| [Rotas web](routes/web.php) | URLs públicas e protegidas |
| [Configuração da aplicação](bootstrap/app.php) | Redirecionamentos de visitantes e usuários autenticados |
| [Entrada do frontend](resources/js/app.ts) | Inicialização do Vue, Inertia e notificações |
| [Login](resources/js/pages/Auth/entrar.vue) | Formulário, opção de lembrar a sessão e erros |
| [Página inicial](resources/js/pages/Web/Home.vue) | Apresentação pública |
| [Área privada](resources/js/pages/App/App.vue) | Painel financeiro |

## Próximas etapas

- [ ] Criar a página de apresentação do Realizze.
- [ ] Registrar receitas e despesas por categoria.
- [ ] Comparar gastos mensais com o orçamento definido.
- [ ] Mostrar a evolução do saldo e o progresso das metas.

## Como contribuir

Consulte as [issues abertas](https://github.com/carlos0ff/realizze/issues) ou descreva uma melhoria. Ao abrir um pull request, inclua os passos para testar a mudança e, se alterar a interface, uma captura de tela.


