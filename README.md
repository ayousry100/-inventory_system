# Inventory Management System API

A production-ready, simplified RESTful API for managing inventory across multiple warehouses, built with Laravel. This project follows SOLID principles, clean architecture, and includes automated testing and Swagger documentation.

## 🚀 Quick Start

### 1. Installation
Clone the repository and install dependencies:
```bash
composer install
npm install
```

### 2. Configuration
Copy the environment file and generate the application key:
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Database Setup
Ensure your database settings in `.env` are correct, then run migrations and seeders:
```bash
php artisan migrate:fresh --seed
```

### 4. Run the Project
Start the local development server:
```bash
php artisan serve
```
The API will be available at `http://127.0.0.1:8000`.

---

## 📖 API Documentation & Swagger

The interactive Swagger documentation is available at:
👉 **[http://127.0.0.1:8000/api/documentation](http://127.0.0.1:8000/api/documentation)**

### How to use Swagger for testing:
1.  **Login**: Go to the **Authentication** category and use the `POST /api/login` endpoint.
2.  **Get Token**: Copy the `access_token` from the response.
3.  **Authorize**: Click the green **Authorize** button at the top of the page.
4.  **Paste Token**: Paste the token (just the alphanumeric string) into the value field and click **Authorize**.
5.  **Execute**: You can now test all protected endpoints (Inventory, Warehouses, Stock Transfers).

---

## 👥 Default Credentials

Use these credentials to log in and obtain an API token:

| Field | Value |
| :--- | :--- |
| **Email** | `admin@example.com` |
| **Password** | `password` |

---

## 🧪 Running Tests

The project includes unit and feature tests covering core business logic and API endpoints.

To run all tests:
```bash
php artisan test
```

### Included Tests:
- **Unit Test**: `StockTransferUnitTest` - Verifies over-transfer protection logic.
- **Feature Test**: `StockTransferFeatureTest` - Ensures successful API stock transfers.
- **Event Test**: `LowStockEventTest` - Verifies that the `LowStockDetected` event is triggered correctly.

---

## 🏗️ Architectural Overview

- **StockTransferService**: Handles the transaction-safe logic for moving items between warehouses.
- **LowStockDetected Event**: Decouples stock management from notification/automation systems.
- **Caching**: Warehouse inventory is cached for 10 minutes to ensure high performance, with automatic invalidation upon transfers.
- **Sanctum Authentication**: Secure token-based access for all destructive API operations.
