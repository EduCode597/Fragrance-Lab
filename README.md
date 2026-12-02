# FragrancelabPH — Perfume Store & Business Intelligence Data Entry Layer

Full-stack **PHP Laravel 12 + Inertia.js + Vue 3 + Tailwind CSS v4 + MySQL/MariaDB** web application built for **Elective 4 – Business Intelligence**.

## Architecture

1. **Public Storefront (`/`, `/shop`, `/cart`, `/checkout`, `/about`)**
   - Serves the live perfume catalog (82 seeded perfumes, 15 scent notes, `10ml` / `30ml` / `50ml` variants) directly from MySQL.
   - Real Philippine checkout persisting `customers`, `orders`, and `order_items` with server-enforced pricing, `FLPH10` (10% discount), free shipping at ₱1,500+, and transactional stock locking.
2. **Admin Data Entry Panel (`/admin`)**
   - Login-protected operational dashboard (`admin@fragrancelab.ph` / `password` by default, configurable via `.env`).
   - **Perfume CRUD (`/admin/perfumes`)**: Add, edit, update, and soft-delete perfumes (preserving historical `order_items` for Power BI), manage 10ml/30ml/50ml pricing, COGS (`unit_cost`), stock quantities, scent notes, collections, and bottle image uploads.
   - **Order Management (`/admin/orders`)**: Search, filter, inspect, update status/payment/shipping/notes, and delete orders with stock-safe cancel/restore transitions.
3. **Power BI Ready SQL Views (`database/sql/bi_views.sql`)**
   - Installs `vw_bi_sales_fact`, `vw_bi_products_dim`, and `vw_bi_customers_dim` via `php artisan bi:install-views`.
   - See [docs/database-handoff.md](docs/database-handoff.md) for Power BI MySQL/ODBC setup and schema mapping.

---

## Local Setup (Windows / XAMPP)

1. Start **MySQL** in XAMPP Control Panel and create database `fragrancelab_ph`:

   ```powershell
   C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS fragrancelab_ph CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```

2. Ensure `.env` points to your local MySQL instance (copied from `.env.example`):

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=fragrancelab_ph
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. Run migrations, seed catalog + admin user, install Power BI views, and link storage:

   ```powershell
   C:\xampp\php\php.exe artisan migrate --seed
   C:\xampp\php\php.exe artisan bi:install-views
   C:\xampp\php\php.exe artisan storage:link
   ```

   *(Optional)* Seed 30 realistic Philippine demo orders across regions and months:

   ```powershell
   C:\xampp\php\php.exe artisan db:seed --class=DemoOrderSeeder
   ```

4. Start the Laravel server and Vite frontend:

   ```powershell
   C:\xampp\php\php.exe artisan serve
   npm run dev
   ```

5. Visit `http://127.0.0.1:8000` (Storefront) or `http://127.0.0.1:8000/admin/login` (Admin Portal).

---

## Running Tests

```powershell
# Backend Feature Tests (SQLite in-memory)
C:\xampp\php\php.exe artisan test

# Frontend Unit Tests (Vitest)
npx vitest run

# Production Asset Build (Vite + Tailwind CSS v4 + Vue 3)
npm run build
```
