# Desafio Fênix - Fullstack

Este repositório contém uma aplicação de prova com frontend em Vue 3 + Vite e backend em Laravel usando PostgreSQL e Redis.

## Estrutura do projeto

- `backend/` - aplicação Laravel PHP
- `frontend/` - aplicação Vue 3 + Vite
- `docker-compose.yml` - orquestração do backend, frontend, PostgreSQL e Redis

## Pré-requisitos

- Docker
- Docker Compose

## Rodando a aplicação

No diretório raiz do projeto:

```bash
cd '/home/samuelrbatista/Área de trabalho/Projetos/teste-fenix-fullstack'

docker compose build --no-cache
docker compose up -d
```

Isso iniciará:

- backend Laravel em `http://localhost:9000`
- frontend Vue em `http://localhost:5173`
- PostgreSQL em `localhost:5432`
- Redis em `localhost:6379`

### Verificando se está rodando

```bash
docker compose ps
```

### Visualizando logs

```bash
docker compose logs -f backend
```

## Acessando a aplicação

- Frontend: `http://localhost:5173`
- API backend: `http://localhost:9000/api`

## Acesso ao banco de dados

Para abrir o console do PostgreSQL dentro do container:

```bash
docker exec -it teste-fenix-postgres psql -U fenix -d fenix
```

Comandos úteis no `psql`:

```sql
\dt
SELECT * FROM exams LIMIT 10;
SELECT * FROM questions LIMIT 10;
SELECT * FROM options LIMIT 10;
```

## Reconstruindo o ambiente

Use este fluxo se alterar o Dockerfile ou precisar limpar volumes:

```bash
docker compose down -v
docker compose build --no-cache
docker compose up -d
```

## Observações

- O backend já está configurado para usar `postgres` como host do banco e `redis` como cache.
- O frontend se comunica com o backend via `VITE_API_URL` definido em `docker-compose.yml`.

## Tecnologias

- Laravel 11
- PHP 8.4
- Vue 3
- Vite
- PostgreSQL
- Redis
- Docker Compose

## Licença

Open source.
