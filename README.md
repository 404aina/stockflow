# StockFlow

StockFlow helps a sports shop decide what to reorder, record deliveries and sales, and check why a product’s stock level changed.

[Try StockFlow](https://stockflow-k8o9.onrender.com/login) · [Screenshots](#screenshots) · [Architecture](#architecture) · [Local setup](#run-locally) · [Tests](#tests)

![Inventory overview with stock by category, a stock health chart and products needing attention](docs/images/dashboard.webp)

*The dashboard shows 700 units across 25 products, worth RM 101,636 at selling prices. Eight products need attention. Five are low and three are out of stock.*

## Try the demo

Open the [login page](https://stockflow-k8o9.onrender.com/login) and choose **Try Demo** to browse the sample inventory without entering a password. Demo visitors have read-only access. The first visit after a period of inactivity may take about a minute while Render starts the service.

1. Open **Products** and search for `skipping rope` or `fi004`. Both searches find **Skipping Rope**.
2. Open **Transaction History** and select **Stock Out** to review outgoing quantities and notes.
3. On **Dashboard**, compare the amount on hand with the minimum for each product under **Needs attention**.

| Action | Demo | Administrator |
| --- | --- | --- |
| View dashboard, search products and filter history | Yes | Yes |
| Add or edit products | No | Yes |
| Delete a product without transaction history | No | Yes |
| Record stock in or out | No | Yes |

## Screenshots

These screens show the administrator’s view. Select an image to see it at full size.

### Products

[![Product list with search, SKU, category, price, quantity, stock status and administrator actions](docs/images/products.webp)](docs/images/products.webp)

*Search by name, SKU or category. The list shows that Skipping Rope is sold out and Resistance Band Set has six units left.*

### Stock In / Out

<a href="docs/images/stock-management.webp"><img src="docs/images/stock-management.webp" width="665" alt="Stock movement form with product, movement type, quantity and optional notes"></a>

*Choose a product and record a delivery or sale. An optional note explains the change to the next person checking the history.*

### Transaction History

[![Transaction history with a movement filter and dated entries for online orders](docs/images/transactions.webp)](docs/images/transactions.webp)

*Filter by Stock In or Stock Out to trace a change. The first entry shows four Sports Hoodies leaving inventory for an online order.*

### Sign in

<a href="docs/images/login.webp"><img src="docs/images/login.webp" width="410" alt="StockFlow login page with Sign in and Try Demo buttons"></a>

*Choose **Try Demo** to browse sample inventory without a password. Administrators use **Sign in** to manage stock.*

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

### Optional public demo

Only enable this on a database containing sample inventory and public-safe transaction notes. Create a dedicated demo account and set `STOCKFLOW_DEMO_USER_ID` to its numeric ID in the hosting environment. Leave the setting unset for private installations. After configuration changes, restart the service and refresh any cached configuration. StockFlow checks the selected account and its role again on protected requests.

## Tests

The test configuration uses an in-memory SQLite database. Run the suite in a separate local terminal with no production database settings.

```powershell
php artisan test
```

**24 tests passed with 97 assertions** in the latest local run. Six tests cover demo access, including what happens if the demo account is missing, disabled or promoted to administrator. Coverage includes visitor access, role permissions, product deletion, invalid quantities, stock balances, transaction history and duplicate submissions. Live browser checks also covered mobile layouts and case-insensitive search on PostgreSQL.

## Deployment notes

Render builds the root Dockerfile and serves Laravel's public directory on port 10000. The health check is `/up`. Production uses Neon PostgreSQL for inventory, sessions and cache. Set a dedicated `APP_KEY`, the public HTTPS `APP_URL`, `APP_ENV=production`, `APP_DEBUG=false`, `DB_CONNECTION=pgsql` and the private `DB_URL` in Render. Keep credentials out of Git and screenshots.

Database migrations are managed separately from the Docker build. Use a direct Neon connection for migrations. A normal release does not require reloading the sample data.


