# Bella Vitta

Sistema web desenvolvido com Laravel e SQLite.

## Requisitos

- [Laragon](https://laragon.org/download/)
- [Composer](https://getcomposer.org/download/)
- [Git](https://git-scm.com/downloads)

## Instalação

Clone o repositório dentro da pasta `www` do Laragon:

```bash
cd C:\laragon\www
git clone URL_DO_REPOSITORIO bella-vitta
cd bella-vitta
```

Instale as dependências:

```bash
composer install
```

Crie o arquivo de ambiente e gere a chave da aplicação:

```bash
copy .env.example .env
php artisan key:generate
```

## Banco de dados

O projeto usa SQLite, então não é necessário configurar o MySQL.

Crie o arquivo do banco, caso ainda não exista:

```bash
if not exist database\database.sqlite type nul > database\database.sqlite
```

Confira se o `.env` está com:

```env
DB_CONNECTION=sqlite
```

Execute as migrations e os seeders:

```bash
php artisan migrate --seed
```

## Executando

```bash
php artisan serve
```

A aplicação estará disponível em http://127.0.0.1:8000

## Observações

- Execute os comandos dentro da pasta do projeto.
- O `.env` é local e não deve ser versionado.
- O servidor deve continuar rodando no terminal para acessar o sistema.
