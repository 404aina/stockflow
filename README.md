# StockFlow

A Laravel inventory app for a small sports shop. Staff can check what needs restocking, record deliveries and sales, and trace each stock change back to its product.

[Open StockFlow](https://stockflow-k8o9.onrender.com/) · [Local setup](#run-locally) · [Tests](#tests)

The hosted app requires a StockFlow account. Visitors with a demo account have read-only access. The first visit after a period of inactivity may take about a minute while Render starts the service.

![StockFlow dashboard showing stock by category, inventory value in RM and products below their minimum level](docs/images/dashboard.webp)

*Local development screenshot. The online demo started with 25 products, 700 units and 75 stock movements. The screenshot includes three additional products.*

## Try the demo

1. Open **Products** and search for `skipping rope` or `fi004`. Both searches find **Skipping Rope**.
2. Open **Transaction History** and select **Stock Out** to review outgoing quantities and notes.
3. On **Dashboard**, compare the amount on hand with the minimum for each product under **Needs attention**.

| Action | Demo | Administrator |
| --- | --- | --- |
| View dashboard, search products and filter history | Yes | Yes |
| Add or edit products | No | Yes |
| Delete a product without transaction history | No | Yes |
| Record stock in or out | No | Yes |

## How stock changes work

If a product has 10 units and an administrator records a sale of 3, StockFlow saves the new quantity of 7 and adds one outgoing movement. A request for 11 units would leave the original quantity and history unchanged.

```mermaid
flowchart TD
    A[Administrator submits a movement] --> B[Validate product, type and quantity]
    B -->|Invalid| C[Show an error]
    B -->|Valid| D[Lock the product while updating]
    D --> E{Already processed?}
    E -->|Yes| F[Skip duplicate]
    E -->|No| G{Enough stock for this change?}
    G -->|No| C
    G -->|Yes| H[Save quantity and movement together]
```

Each submission carries a unique request ID. Replaying the same submission cannot count the delivery twice. The product update and history entry share one database transaction, so they succeed or fail together. Products with history cannot be deleted.

## Architecture

```mermaid
flowchart TD
    V[Visitor or administrator] -->|HTTPS| R[Render]
    R --> A[Apache and PHP 8.4 in Docker]
    A --> L[Laravel 13]
    L --> B[Blade views and CSS]
    L --> N[(Neon PostgreSQL)]
    G[GitHub main branch] -->|Build from Dockerfile| R
```

The dashboard shows stock by category, low-stock alerts and the total selling value of inventory in Malaysian ringgit. StockFlow calculates that value by multiplying each product's selling price by its quantity and adding the results.

## Database

```mermaid
erDiagram
    PRODUCTS ||--o{ STOCK_MOVEMENTS : has
    PRODUCTS {
        bigint id PK
        string sku UK
        string name
        string category
        decimal price
        int quantity
        int min_stock
    }
    STOCK_MOVEMENTS {
        bigint id PK
        bigint product_id FK
        string type
        int quantity
        string notes
        uuid request_id UK
        timestamp created_at
    }
```

One product can have many movements. Each movement's `product_id` identifies the product shown in history. The separate `users` table stores login details and roles. StockFlow checks permissions on the server before accepting changes.

## Run locally

Use Git, Composer 2 and PHP 8.4 with PDO SQLite and the standard Laravel extensions. The Docker deployment also uses PDO PostgreSQL. These commands assume a new checkout in Windows PowerShell.

```powershell
git clone https://github.com/404aina/stockflow.git
Set-Location stockflow
Copy-Item .env.example .env
New-Item -ItemType File -Path database/database.sqlite
composer install
php artisan key:generate
```

In the local `.env`, set `DB_CONNECTION=sqlite`. Leave `DB_URL` and `DB_DATABASE` unset so the app uses the local SQLite file. Start from a fresh terminal without cloud database overrides.

```powershell
php artisan migrate
php artisan db:seed --class=InventorySeeder
php artisan stockflow:create-user
php artisan serve
```

Choose **admin** when prompted to try stock changes or **demo** for read-only access. The command asks for a password privately. To add a second account, run the command again with another email. Open [localhost](http://127.0.0.1:8000) while the server is running.

## Tests

The test configuration uses an in-memory SQLite database. Run the suite in a separate local terminal with no production database settings.

```powershell
php artisan test
```

The pre-deployment run passed 18 tests with 64 assertions. Coverage includes visitor access, role permissions, product deletion, invalid quantities, stock balances, transaction history and duplicate submissions. Live browser checks also covered mobile layouts and case-insensitive search on PostgreSQL.

## Deployment notes

Render builds the root Dockerfile and serves Laravel's public directory on port 10000. The health check is `/up`. Production uses Neon PostgreSQL for inventory, sessions and cache. Set a dedicated `APP_KEY`, the public HTTPS `APP_URL`, `APP_ENV=production`, `APP_DEBUG=false`, `DB_CONNECTION=pgsql` and the private `DB_URL` in Render. Keep credentials out of Git and screenshots.

Database migrations are managed separately from the Docker build. Use a direct Neon connection for migrations. A normal release does not require reloading the sample data.
