# Bella Vitta — Sistema de pedidos do restaurante

Sistema de delivery de **um único restaurante** (no estilo iFood), feito em **um só projeto Laravel**:
o site do cliente e o painel administrativo são páginas **Blade** (HTML + CSS), sem JavaScript,
e os dados ficam no **MySQL**.

- Laravel 13 · PHP 8.3+ · MySQL/MariaDB · Blade · Eloquent
- Sem API separada e sem Sanctum: o login usa a sessão do próprio Laravel.
- Sem JavaScript: tudo funciona com formulários enviados ao servidor.

---

## 1. Requisitos (Laragon)

- **PHP 8.3 ou superior** (Laragon: Menu > PHP > Version). O Laravel 13 não roda em PHP 8.2 ou anterior.
- **MySQL** ou MariaDB (já vem no Laragon).
- **Composer** (já vem no Laragon).
- Extensões do PHP: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo` (normalmente já ativas no Laragon).
  Para rodar os testes automatizados, também `pdo_sqlite`.

## 2. Instalação (passo a passo)

1. Extraia o ZIP em `C:\laragon\www\bella-vitta`.
2. No Laragon, clique em **Start All** (liga o MySQL).
3. Crie o banco `restaurante`: no Laragon, **Database** (HeidiSQL) > botão direito > *Criar novo* > *Banco de dados* > nome `restaurante`
   (ou, no terminal: `mysql -u root -e "CREATE DATABASE restaurante CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"`).
4. Abra o **Terminal** do Laragon e rode:

```bash
cd C:\laragon\www\bella-vitta
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve
```

5. Abra no navegador:

| O quê | Endereço |
|---|---|
| Site do cliente | http://127.0.0.1:8000 |
| Painel administrativo | http://127.0.0.1:8000/admin/login |

> Alternativa sem `php artisan serve`: com o Apache do Laragon ligado e a pasta em `C:\laragon\www\bella-vitta`,
> clique em **Menu > Reload** e acesse `http://bella-vitta.test` (o Laragon aponta automaticamente para a pasta `public`).

O `.env.example` já está configurado para o Laragon: banco `restaurante`, usuário `root`, senha vazia,
idioma `pt_BR` e fuso `America/Sao_Paulo`. Se o seu MySQL tiver senha, ajuste `DB_PASSWORD` no `.env`.

### Comandos que NÃO devem ser usados

`php artisan migrate:fresh` e `php artisan db:wipe` **apagam todos os dados**.
Para atualizar o banco use só `php artisan migrate`. O `php artisan db:seed` pode ser rodado várias vezes: ele não duplica nada.

## 3. Contas de teste (criadas pelo seeder)

| Papel | E-mail | Senha | Onde entrar |
|---|---|---|---|
| Administrador | `admin@restaurante.com` | `admin123` | `/admin/login` |
| Cliente | `cliente@teste.com` | `123456` | `/login` |

O cliente de teste já tem 1 endereço. Troque essas senhas antes de qualquer uso real.
Administradores só são criados pelo seeder: o cadastro público sempre cria **cliente**.

## 4. O que o sistema faz

**Cliente**
- Cadastro, login e logout.
- Cardápio por categoria (só produtos disponíveis), vindo do banco.
- Carrinho na sessão: adicionar, alterar quantidade, remover, esvaziar (funciona sem login).
- Vários endereços por cliente (cadastrar, editar, excluir).
- Finalizar pedido escolhendo um endereço salvo **ou** digitando um novo.
- Pagamento **em dinheiro na entrega**: o cliente informa quanto vai entregar e o sistema calcula o troco.
  Valor menor que o total é recusado.
- Página de conclusão e acompanhamento com linha do tempo
  `pendente → confirmado → em preparo → saiu para entrega → entregue` (ou *cancelado*).
  O status atualiza ao abrir/recarregar a página.

**Administrador** (`/admin`)
- Painel com contagem de pedidos por status.
- Categorias: listar, cadastrar, editar, excluir (só se não tiver produtos).
- Produtos: listar todos (inclusive indisponíveis), cadastrar, editar, ativar/desativar, excluir.
- Clientes: consultar lista e detalhes (endereços e pedidos).
- Entregadores: cadastrar, editar, ativar/desativar, excluir (só se nunca fez entregas; senão, desative).
- Pedidos: filtrar por status, ver detalhes, confirmar, cancelar, avançar status, atribuir entregador, confirmar pagamento.

## 5. Regras de negócio

- **Total calculado no servidor**: o preço vem sempre do banco; qualquer valor enviado pelo navegador é ignorado.
  Os cálculos são feitos em centavos para evitar erro de arredondamento.
- **Preço histórico**: cada item do pedido guarda nome e preço do momento da compra.
  Editar ou excluir o produto depois não muda pedidos antigos.
- **Endereço histórico**: o endereço é copiado para o pedido (`entrega_*`).
  Editar ou excluir o endereço depois não muda pedidos antigos.
- **Fluxo de status**: só avança uma etapa por vez; `entregue` e `cancelado` são finais.
- **Entregador**: só pode ser atribuído a pedido já confirmado (e ainda não entregue), e só se estiver ativo.
  Para ir a "saiu para entrega" o pedido precisa ter entregador.
- **Pagamento**: só é confirmado depois que o pedido saiu para entrega (ou foi entregue), e uma única vez.
  Pedido com pagamento confirmado não pode ser cancelado.
- **Carrinho**: fica na sessão; não existe tabela de carrinho.
- **Reservas**: não fazem parte do sistema (não há tabela `reservas`).

## 6. Segurança

- Senhas com hash (bcrypt).
- Proteção CSRF em todos os formulários (`@csrf`).
- Saída escapada pelo Blade (`{{ }}`), evitando XSS.
- Controle de acesso por tipo: middleware `tipo:cliente` / `tipo:admin`. Logins separados.
- Cliente só vê os próprios pedidos e endereços (os de outra pessoa respondem 404).
- Limite de 10 tentativas de login por minuto (por e-mail + IP).
- Proteção contra pedido duplicado (token de uso único na finalização) e redirecionamento após cada POST.

## 7. Estrutura

```
app/
  Http/Controllers/          HomeController, CardapioController, AuthController,
                             CarrinhoController, EnderecoController, PedidoController
  Http/Controllers/Admin/    AuthController, DashboardController, CategoriaController, ProdutoController,
                             ClienteController, EntregadorController, PedidoController
  Http/Middleware/           VerificarTipo (cliente x admin)
  Http/Requests/             EnderecoRequest (validação de endereço)
  Models/                    User, Categoria, Produto, Endereco, Entregador, Pedido, PedidoItem
  Services/                  PedidoService (todas as regras do pedido), Carrinho (sessão)
  Support/Dinheiro.php       cálculos em centavos e conversão de "39,90"
  helpers.php                moeda(), status_rotulo(), data_br(), endereco_texto(), imagem_produto()
database/migrations/         tabelas do sistema
database/seeders/            admin, cliente de teste, cardápio, entregadores
lang/pt_BR/validation.php    mensagens de erro em português
resources/views/             layouts, partials, loja (cliente), admin, errors
routes/web.php               todas as rotas
public/css/style.css         CSS original do Bella Vitta (+ regras acrescentadas no fim)
public/imagen/               banner original
tests/                       testes automatizados
```

O CSS fica em `public/css` (e não em `resources/css`) porque o projeto não usa Node/Vite:
o arquivo é servido direto pelo navegador, como no frontend original.

### Fotos dos produtos

O banco não tem campo de imagem. A foto aparece se existir um arquivo em `public/imagen/`
com o nome do produto em minúsculas, sem acento e com hífens:
`Pudim de Leite` → `public/imagen/pudim-de-leite.jpg` (também aceita `.jpeg`, `.png`, `.webp`).

## 8. Testes automatizados

```bash
php artisan test
```

Os testes usam SQLite em memória (definido no `phpunit.xml`): **não mexem no banco MySQL**.
Precisam da extensão `pdo_sqlite` ativa no PHP.

## 9. Roteiro rápido de demonstração

1. Entre como cliente (`cliente@teste.com` / `123456`).
2. Abra uma categoria, adicione produtos ao carrinho, altere quantidades.
3. **Finalizar pedido** → escolha o endereço, informe o valor em dinheiro (ex.: 100,00) → veja o troco na conclusão.
4. Em outra janela anônima, entre no painel (`admin@restaurante.com` / `admin123`).
5. **Pedidos** → abra o pedido → *Confirmar* → *Em preparo* → atribua um entregador → *Saiu para entrega*
   → *Confirmar recebimento do dinheiro* → *Entregue*.
6. Volte ao cliente e clique em **Atualizar status** em "Meus pedidos": a linha do tempo acompanha cada etapa.

> Cliente e admin usam a mesma sessão do navegador: para ver os dois ao mesmo tempo, use uma janela anônima
> (ou outro navegador) para o admin.
