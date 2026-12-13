# StockFlow 📦

### Inventory Management System Built with Laravel

StockFlow is a web-based inventory management application developed using Laravel, PHP, SQLite, Bootstrap and Chart.js.

The application helps users manage products, record stock movements, monitor inventory levels and visualize inventory information through a dashboard.

This project was developed as a full-stack web development portfolio project.

## Features

### Dashboard
- Total registered products
- Total available stock
- Low-stock and out-of-stock alerts
- Potential inventory sales value
- Inventory charts by category and stock status

### Product Management
- Add products
- Edit product information
- Delete unused products safely
- Search by name, SKU or category
- Validate product information

### Stock Management
- Record Stock In and Stock Out transactions
- Automatically update stock quantities
- Prevent insufficient-stock transactions
- Prevent repeated processing of the same request ID
- Maintain transaction history

### Transaction History
- View stock movements
- Filter Stock In and Stock Out
- Track quantities, dates and notes

### Authentication
- Administrator login
- Secure password verification
- Protected application routes
- Logout functionality

## Technology Stack

| Component | Technology |
|---|---|
| Backend | Laravel, PHP |
| Frontend | HTML, Blade, Bootstrap 5 |
| Database | SQLite |
| Charts | Chart.js |
| Testing | Laravel Feature Tests |
| Version Control | Git and GitHub |

## Database Design

StockFlow uses two primary inventory tables:

**products**

Stores product names, SKUs, categories, selling prices, quantities and minimum stock thresholds.

**stock_movements**

Stores stock transactions, including product references, transaction types, quantities, notes and unique request identifiers.

A product can have many stock movements.

The application also uses Laravel's users table for authentication.

## Installation

### Requirements
- PHP compatible with the installed Laravel version
- Composer
- SQLite support
- Git

### 1. Clone the repository

```bash
git clone https://github.com/YOUR_USERNAME/stockflow.git
```

### 2. Navigate to the project

```bash
cd stockflow
```

### 3. Install dependencies

```bash
composer install
```

### 4. Configure the environment

Copy `.env.example` to `.env`.

```powershell
Copy-Item .env.example .env
```

Set the database connection:

```ini
DB_CONNECTION=sqlite
```

Create an empty `database/database.sqlite` file if it doesn't exist.

### 5. Generate application key

```bash
php artisan key:generate
```

### 6. Create database tables

```bash
php artisan migrate
```

### 7. Start Laravel

```bash
php artisan serve
```

Visit:

`http://127.0.0.1:8000`

An administrator account must be created locally before logging in. Public user registration is not enabled.

## Testing

Run the automated test suite:

```bash
php artisan test
```

The test suite covers inventory operations, validation, duplicate submission handling, product deletion protection and authentication checks.

## Screenshots

Screenshots will be added for:
- Dashboard
- Product Management
- Stock In / Out
- Transaction History
- Login Page

## Future Improvements

- User roles and permissions
- Product archiving
- CSV export
- Barcode scanning
- Advanced reporting
- Inventory cost tracking

## Project Status

Core features completed. Preparing for public deployment.

## License

This project follows the license included in the repository, if one is provided.