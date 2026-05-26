# Case CPJ Cobrança

Aplicação web para importar, listar, editar e excluir registros de clientes a partir de CSV delimitado por `;`.

## Stack

- Frontend: Vue.js 3 + Vite
- Backend: PHP 5.4 em MVC simples
- Banco: MySQL 5.7
- Ambiente: Docker Compose

## Como rodar

Suba o ambiente:

```bash
docker compose up --build
```

Depois acesse:

- Frontend: http://localhost:5173
- API: http://localhost:8080/api/customers
- MySQL: `localhost:3307`, usuário `root`, senha `root`

## CSV

Há um arquivo de exemplo em `dados_ficticios.csv`.

Cabeçalhos aceitos:

```csv
nome;cpf;email;telefone;endereco;cidade;uf;data_nascimento;valor_divida;vencimento;status
```

O importador também reconhece aliases como `cliente`, `celular`, `estado`, `valor`, `divida` e `data_vencimento`.

## Endpoints

- `GET /api/customers?search=texto`
- `GET /api/customers/{id}`
- `POST /api/customers/import` com multipart `file`
- `PUT /api/customers/{id}`
- `DELETE /api/customers/{id}`

## Estrutura

```text
backend/
  public/index.php
  app/
    Controllers/
    Services/
    Repositories/
    Models/
    Core/
    Validators/
frontend/
  src/pages/
  src/services/
  src/components/
database/init.sql
docker-compose.yml
```

## Observações

- A importação faz upsert por CPF, evitando duplicidade.
- O backend usa `webdevops/php-apache:debian-7`, pois a tag oficial antiga `php:5.4-apache` usa manifesto removido pelo Docker atual.
