<p align="center">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="./.github/realizze-banner-dark.svg">
    <img src="./.github/realizze-banner.svg" width="100%" alt="Realizze — Gestão financeira pessoal">
  </picture>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-E43627?style=flat-square&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/Inertia.js-7651C8?style=flat-square&logo=inertia&logoColor=white" alt="Inertia.js">
  <img src="https://img.shields.io/badge/Vue.js-24765D?style=flat-square&logo=vuedotjs&logoColor=white" alt="Vue.js">
  <img src="https://img.shields.io/badge/TypeScript-3178C6?style=flat-square&logo=typescript&logoColor=white" alt="TypeScript">
  <img src="https://img.shields.io/badge/Tailwind%20CSS-155E75?style=flat-square&logo=tailwindcss&logoColor=white" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/PostgreSQL-365985?style=flat-square&logo=postgresql&logoColor=white" alt="PostgreSQL">
</p>

<p align="center">
  <a href="#primeiro-acesso">Primeiro acesso</a> ·
  <a href="#execução-local">Execução local</a> ·
  <a href="#rotas">Rotas</a> ·
  <a href="#arquitetura">Arquitetura</a> ·
  <a href="#próximas-etapas">Próximas etapas</a> ·
  <a href="#como-contribuir">Contribuir</a>
</p>

O **Realizze** é um projeto de gestão financeira pessoal. A proposta é reunir receitas e despesas para responder a duas perguntas do dia a dia. Quanto ainda posso gastar este mês? Quanto falta para alcançar minha meta?

**Em desenvolvimento.** A versão atual permite entrar com e-mail e senha, manter a sessão e acessar uma área protegida. A página inicial e o painel ainda são telas provisórias.

## Primeiro acesso

Depois de [iniciar o projeto](#execução-local) com o banco de demonstração, teste o fluxo em uma janela anônima.

1. Abra [a área privada](http://localhost:8000/app). O Realizze deve levar você à tela de login.
2. Use o e-mail `test@example.com` e a senha `myeggs` definidos no [DatabaseSeeder](database/seeders/DatabaseSeeder.php).
3. Após o login, confira se o navegador voltou para `/app`. A tela provisória exibe **Vue funcionando!**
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
| [Página inicial](resources/js/pages/Landing/home.vue) | Apresentação pública |
| [Área privada](resources/js/pages/App/app.vue) | Base do painel financeiro |

## Próximas etapas

- [ ] Criar a página de apresentação do Realizze.
- [ ] Registrar receitas e despesas por categoria.
- [ ] Comparar gastos mensais com o orçamento definido.
- [ ] Mostrar a evolução do saldo e o progresso das metas.

## Como contribuir

Consulte as [issues abertas](https://github.com/carlos0ff/realizze/issues) ou descreva uma melhoria. Ao abrir um pull request, inclua os passos para testar a mudança e, se alterar a interface, uma captura de tela.

<p align="center">
  <a href="https://github.com/carlos0ff/realizze/stargazers">
    <img src="https://img.shields.io/github/stars/carlos0ff/realizze?style=flat-square&logo=github&logoColor=white&labelColor=18181B&color=EAB308&label=Stars" alt="Stars" />
  </a>
  <a href="https://github.com/carlos0ff/realizze/network/members">
    <img src="https://img.shields.io/github/forks/carlos0ff/realizze?style=flat-square&logo=git&logoColor=white&labelColor=18181B&color=3B82F6&label=Forks" alt="Forks" />
  </a>
  <a href="https://github.com/carlos0ff/realizze/issues">
    <img src="https://img.shields.io/github/issues/carlos0ff/realizze?style=flat-square&logo=github&logoColor=white&labelColor=18181B&color=22C55E&label=Issues" alt="Issues" />
  </a>
  <a href="https://github.com/carlos0ff/realizze/commits/main">
    <img src="https://img.shields.io/github/last-commit/carlos0ff/realizze?style=flat-square&logo=github&logoColor=white&labelColor=18181B&color=15803D&label=%C3%9Altimo%20commit" alt="Last Commit" />
  </a>
</p>
