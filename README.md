# Super Gestão

Aplicação Laravel de estudo para gestão empresarial: site institucional + área autenticada com fornecedores, produtos, clientes e pedidos.

Projeto de prática de Eloquent (relacionamentos, soft delete), middleware de autenticação, formulários e resources.

## Funcionalidades

- **Site público** — home, sobre nós e formulário de contato (com motivos de contato)
- **Login** e área `/app` protegida por middleware
- **Fornecedores** — listagem, cadastro, edição e exclusão (soft delete)
- **Produtos** e detalhes de produto (resources)
- **Clientes**, **pedidos** e itens do pedido (pedido-produto)
- **Log de acessos** via middleware

## Stack

| Camada | Tecnologia |
|--------|------------|
| Backend | PHP 8.2+, Laravel 12 |
| Frontend | Blade, Vite |
| Banco | SQLite (padrão) ou MySQL |

## Instalação

```bash
git clone https://github.com/juiehelenba/app-super-gestao.git
cd app-super-gestao

composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

App em `http://localhost:8000`.

## Observação

Projeto de **curso/estudo** — focado em praticar recursos do Laravel (não é um ERP de produção).

## Licença

MIT.
