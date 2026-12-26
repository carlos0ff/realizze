# Banco de dados do Realizze

O modelo do arquivo DataModel.sql (MariaDB) foi adaptado para migrations do Laravel. O banco de referência é o PostgreSQL. Em um ambiente configurado com Laravel Sail, aplique as migrations e carregue os dados de referência com os comandos abaixo.

```sh
./vendor/bin/sail artisan migrate
./vendor/bin/sail artisan db:seed --class=FinanceSeeder
```

O FinanceSeeder inclui 14 categorias e 3 planos do arquivo de exemplo. Corrige a grafia de Viagem e preserva preços e nomes já cadastrados quando executado novamente. Os preços são exemplos, não uma definição comercial. Nenhuma conta ou transação do arquivo é importada.

## Correspondência com o arquivo original

| Origem | Destino | Decisão |
| --- | --- | --- |
| users | users | Mantém name, password, email_verified_at e password_reset_tokens do Laravel. Acrescenta dados opcionais de perfil e IDs sociais. |
| address | addresses | Endereços vinculados ao usuário, com cidade, estado e CEP opcionais. |
| app_categories | categories | Categorias financeiras globais. parent_id aponta para uma categoria do mesmo tipo. |
| app_wallets | wallets | Carteiras por usuário. |
| app_invoices | invoices | Lançamentos por carteira. amount é positivo e type distingue income e expense. Parcelas usam installment_number e installment_count. |
| app_credit_cards | credit_cards | Bandeira, últimos quatro dígitos, estado e referência tokenizada do provedor. Sem CVV ou número completo. |
| app_plans | plans | Plano e período identificam uma opção de assinatura. |
| app_subscriptions | subscriptions | Assinatura ligada a usuário, plano e cartão opcional. |
| app_orders | orders | Cobrança com transaction_id único quando informado. |
| categories e posts | post_categories e posts | Categorias do blog separadas das financeiras. Exclusão lógica dos artigos. |
| faq_channels e faq_questions | Mesmos nomes | Perguntas ordenadas por canal. |
| mail_queue | mail_queue | Registro de mensagens separado da fila jobs do Laravel. |
| notifications | notifications | Formato do Laravel. Imagem, título e link podem ser armazenados em data. |
| report_access e report_online | Mesmos nomes | Contadores de acesso e registros de navegação. |

## Uso na aplicação

- google_id e facebook_id são textos opcionais e únicos por provedor. Não são preenchidos em massa pelo modelo User. A autenticação social ainda exige integração com os provedores.
- As chaves compostas vinculam carteira e lançamento, cartão e cobrança, assinatura e cobrança ao mesmo usuário. As consultas da aplicação ainda precisam filtrar pelo usuário autenticado.
- As regras adicionais de valor, parcelas, dígitos do cartão e dia de vencimento são aplicadas no PostgreSQL. O índice de pesquisa dos posts usa português.
- As migrations criam a estrutura. O arquivo SQL legado contém comandos de remoção de tabelas e dados pessoais e não deve ser executado sobre o banco do projeto.
- Para testar, use uma base exclusiva de testes com as migrations aplicadas e execute `php artisan test tests/Feature/FinanceSchemaTest.php`. Os testes usam transações.
