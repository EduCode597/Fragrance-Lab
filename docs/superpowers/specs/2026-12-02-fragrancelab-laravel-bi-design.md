# FragrancelabPH — Laravel + Inertia + Vue 3 Web UI & MySQL Layer Design

**Date:** 2026-12-02  
**Project:** Elective 4 – Business Intelligence Final Project (PUP Sto. Tomas Campus)  
**Scope:** Phase 1 — Web UI (Storefront + Admin Data Entry Layer) & MySQL Database Schema

---

## 1. Intent & Why

The Elective 4 Business Intelligence Final Project requires three integrated layers:

1. **Web UI (Data Input Layer):** Online forms where users input, update, and manage records.
2. **MySQL Database (Data Storage Layer):** Central single source of truth that enforces data integrity and feeds Power BI via MySQL Connector or ODBC.
3. **Power BI Dashboard (Visualization & Reporting Layer):** Connected to MySQL for ETL (Power Query), relational modeling, DAX measures, 10+ visuals, and interactive controls.

Right now, `Fragrance-Lab` is a static, front-end-only perfume storefront (`index.html`, `script.js`, `style.css`, 82 perfume images, 15 scent-note images, 3 hero images) with hardcoded catalog data and a demo checkout that discards orders. Meanwhile, the team's data analyst is building the final MySQL database schema and Power BI report.

This project converts `FragrancelabPH` into a full-stack **PHP Laravel + Inertia.js + Vue 3 + MySQL** web application so that:
- Admins can **add, edit, update, and remove perfumes** through online forms, immediately updating the live storefront.
- Customers can **browse the live catalog and place real orders** through checkout, saving customer and order records to MySQL.
- Admins can **view, update, and remove customer orders** stored in MySQL.
- The initial MySQL schema is seeded directly from the existing repository data and structured cleanly so it can be adjusted once the data analyst finalizes the Power BI database.

---

## 2. Goals, Non-Goals, and Anti-Goals

### Goals
- Migrate the existing `FragrancelabPH` storefront to **Laravel + Inertia.js + Vue 3**, preserving its visual identity (`Cormorant Garamond` + `Archivo`, warm monochrome + crimson accent palette, light/dark mode toggle, hero carousel, scent-note tiles, search suggestions, filters, cart, and Philippine checkout).
- Serve the entire perfume catalog (82 seeded perfumes, 15 scent notes, 3 bottle sizes) dynamically from MySQL.
- Persist real storefront checkouts into MySQL (`customers`, `orders`, `order_items`) with server-side price, discount, shipping, and stock validation.
- Provide a login-protected **Admin Panel** (`/admin`) for full CRUD on **Perfumes** (including variants/pricing/stock, scent notes, badges, and bottle images) and management of **Orders** (list, filter, inspect, update status/details, delete).
- Keep the MySQL schema clean, normalized, MariaDB 10.4–compatible, and Power BI–ready, with documented adjustment guidance for the data analyst handoff.
- Deliver automated backend (PHPUnit) and frontend (Vitest + Vite production build) tests passing with zero errors.

### Non-Goals
- Building the Power BI `.pbix` file, Power Query ETL scripts, or DAX measures in this phase (handled separately with the data analyst once the Web UI + MySQL layer is complete).
- Integrating real payment gateways (PayMongo, Stripe, GCash/QRPh live APIs) or real email delivery.
- Customer self-service accounts, customer login, wishlists, or order tracking portals (shoppers check out as guests).
- Multi-tenant roles/permissions beyond a single Admin role.

### Anti-Goals (What Would Make This a Failure Even If It Technically Works)
- **Destroying BI history on delete:** Hard-deleting a perfume that appears in past `order_items` and wiping historical sales records or breaking foreign keys.
- **Client-trusted pricing:** Accepting prices, discounts, or totals submitted from the browser without recomputing them from MySQL on the server.
- **Storing sensitive payment data:** Saving demo credit card numbers, expiry dates, or CVV values in the database.
- **Tight schema coupling:** Scattering raw SQL or hardcoded column assumptions across Vue components, making it painful to adjust when the data analyst finalizes the schema.
- **Losing the existing storefront polish:** Replacing the existing FragrancelabPH look and UX with a generic unstyled CRUD template.

---

## 3. Environment & Technical Constraints

Verified on the target Windows workstation:
- **PHP:** `8.2.12` via XAMPP (`C:\xampp\php\php.exe`) with `pdo_mysql`, `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`, `curl`, `bcmath`, `xml`, `tokenizer`, `ctype` enabled.
- **Database:** MariaDB `10.4.32` via XAMPP (`C:\xampp\mysql\bin\mysql.exe`).
  - *Constraint:* All migrations and indexed `VARCHAR` columns must be MariaDB 10.4–compatible (e.g., `string(..., 191)` for indexed UTF8MB4 columns, standard SQL constraints, no MySQL 8–only JSON/check syntax that MariaDB 10.4 rejects).
- **Node.js / npm:** Node `v24.13.0` / npm `11.11.0`.
- **Composer:** Not yet on global `PATH` (setup must either use an installed Composer binary or download a local `composer.phar` executed via `C:\xampp\php\php.exe`).
- **Framework Stack (User Decision):**
  - Backend: **PHP Laravel** (`^12.0` or `^11.0` — compatible with PHP 8.2.12; builder call: **Laravel 12** since it supports PHP `^8.2` and is the current active line, with Laravel 11 as fallback if any PHP 8.2 dependency conflict occurs).
  - Frontend: **Vue 3** (`<script setup>`) + **Inertia.js** (`@inertiajs/vue3` + `inertiajs/inertia-laravel`) + **Vite**.
  - Styling: **Tailwind CSS v4** (`tailwindcss` + `@tailwindcss/vite`, User Decision) configured with `@theme` tokens mapped directly to the `FragrancelabPH` editorial palette (`--bg`, `--card`, `--ink`, `--mute`, `--line`, `--acc`, `--on`, `--soft`, `Archivo` + `Cormorant Garamond`) and `[data-theme="dark"]` dark-mode variant so both Storefront and Admin share a refined, cohesive design system.
  - Testing: **PHPUnit** (Laravel Feature & Unit tests using SQLite in-memory for fast CI/local runs, plus manual/CLI migration verification against XAMPP MariaDB) and **Vitest** (frontend cart/formatting unit tests).

---

## 4. Architecture & User Decisions vs. Builder Calls

### Explicitly Decided by the User
1. **Stack:** Convert `Fragrance-Lab` to **PHP Laravel** (backend) + **Vue.js + Inertia** (frontend) + **Tailwind CSS** (styling) + **MySQL** (database).
2. **Storefront:** Keep the existing `FragrancelabPH` look, dark mode, scent-note filters, search, and Philippine checkout experience intact, powered by MySQL instead of hardcoded JS.
3. **Admin Catalog Management:** Admins can add, edit, update, and remove perfumes, and those changes reflect live on the storefront.
4. **Orders Flow:** Storefront checkout saves real customer orders to MySQL, and admins can manage those orders from the admin panel.
5. **Access Model:** Guests browse and check out without logging in; the admin area is protected behind an admin login.
6. **Database Handoff:** Seed initial data from the existing repository (`script.js` catalog and checkout fields) so it works immediately and can be adapted once the data analyst finalizes the database.

### Sensible Defaults / Builder Calls (For User Review)
- **Soft deletes for perfumes:** Deleting a perfume in Admin uses Laravel `SoftDeletes` (`deleted_at`). It immediately disappears from the storefront and active admin list, while preserving historical `order_items` integrity for Power BI.
- **Per-size variants (`perfume_variants`):** Each perfume has `10ml`, `30ml`, and `50ml` variants storing `price`, optional `unit_cost` (for Power BI gross margin DAX measures), and `stock_qty`. Creating a new perfume pre-fills the repo's default prices (`₱129`, `₱279`, `₱379`) so data entry stays fast while allowing per-perfume overrides.
- **Order creation path:** New orders are created exclusively through the Storefront Checkout form (which already validates all customer, delivery, and payment fields). Admin Order Management focuses on listing, filtering, viewing, updating (status, payment method, shipping details, notes), and deleting orders—no separate `/admin/orders/create` flow.
- **BI view & KPI semantics:**
  - `vw_bi_sales_fact` retains all orders (including `cancelled`) and exposes both `order_status` and `is_cancelled` so the data analyst can build cancellation-rate metrics and demonstrate Power Query / DAX filtering.
  - `vw_bi_sales_fact` allocates order-level `discount_amount` proportionally across line items (`ROUND(CASE WHEN o.subtotal > 0 THEN o.discount_amount * (oi.line_total / o.subtotal) ELSE 0 END, 2)`) and exposes `gross_line_total`, `allocated_discount`, `net_line_revenue`, `line_cost`, and `estimated_profit` (`net_line_revenue - line_cost`) so line-item revenue reconciles with `orders.total - orders.shipping_fee`.
  - Operational KPIs on `Admin/Dashboard.vue` (`total_orders`, `gross_revenue`) and `vw_bi_customers_dim` (`order_count`, `lifetime_spend`) exclude `cancelled` orders so revenue is never overstated; `Admin/Dashboard.vue` also surfaces a separate `cancelled_orders` count.
- **Order status lifecycle:** `pending`, `paid`, `processing`, `shipped`, `delivered`, `cancelled`. Cancelling or deleting a non-cancelled order restores variant `stock_qty`.
- **Card payment handling:** The checkout form keeps the existing `QRPh`, `Credit or debit card`, and `Cash on delivery` options for UI fidelity, with the "Demo store: no payment is taken" notice. Card fields are never persisted to MySQL.
- **Image management:** Existing 82 bottle images, 15 scent-note images, and 3 hero images are served from `public/images/`. When adding or editing a perfume in Admin, the admin can either upload a new image (`.webp`, `.jpg`, `.jpeg`, `.png`, max 2 MB, saved to `public/uploads/perfumes/` or Laravel's public disk) or keep/clear the existing image (falling back to the bottle SVG placeholder).
- **Cart persistence:** Shopping cart remains in `localStorage` (`flph-cart-v2` compatible format) on the client for instant responsiveness, while checkout posts `(perfume_id, size_label, quantity)` to Laravel, which looks up authoritative prices and availability from MySQL.
- **Admin authentication:** Built with standard Laravel session auth + `is_admin` flag on `users` + custom `EnsureUserIsAdmin` middleware (no heavy starter kit bloat). Default seeded admin credentials are configurable via `.env` (`ADMIN_EMAIL=admin@fragrancelab.ph`, `ADMIN_PASSWORD=password`).
- **Repository layout:** The Laravel application lives cleanly at the repository root (replacing the standalone static `index.html`/`script.js`/`style.css`, moving `images/` into `public/images/`), so `php artisan serve` + `npm run dev` runs the entire project directly from this directory.
- **BI-ready SQL views & handoff doc:** Include a dedicated migration/SQL script defining read-only BI views (`vw_bi_sales_fact`, `vw_bi_products_dim`, `vw_bi_customers_dim`) and a `docs/database-handoff.md` mapping guide so the data analyst can connect Power BI immediately or adapt table/column mappings cleanly.

---

## 5. MySQL Database Schema

All monetary columns use `DECIMAL(10, 2)`. All tables use `InnoDB` and `utf8mb4_unicode_ci`.

### 5.1 Tables

| Table | Key Columns | Purpose & BI Role |
|---|---|---|
| `users` | `id`, `name`, `email` (unique, 191), `password`, `is_admin` (bool, default `false`), `remember_token`, `timestamps` | Admin authentication |
| `scent_notes` | `id`, `name` (unique, 60), `slug` (unique, 60), `image_path` (255), `timestamps` | Scent note taxonomy (15 seeded notes) |
| `perfumes` | `id`, `name` (120), `slug` (unique, 140), `gender` (`him`/`her`/`all`, varchar 10), `inspired_by` (180), `image_path` (255, nullable), `description` (text, nullable), `is_best_seller` (bool), `is_new_arrival` (bool), `is_active` (bool, default `true`), `timestamps`, `deleted_at` | Product dimension (`DimProduct`) |
| `perfume_scent_note` | `perfume_id` (FK cascade), `scent_note_id` (FK cascade), PK `(perfume_id, scent_note_id)` | Many-to-many bridge for scent-note analysis |
| `perfume_variants` | `id`, `perfume_id` (FK cascade), `size_label` (varchar 20: `10ml`/`30ml`/`50ml`), `price` (decimal 10,2), `unit_cost` (decimal 10,2, nullable), `stock_qty` (unsigned int, default 50), `sku` (unique, 60, nullable), `timestamps`, unique `(perfume_id, size_label)` | Size pricing, COGS, and inventory |
| `customers` | `id`, `email` (unique, 191), `first_name` (100), `last_name` (100), `phone` (30), `newsletter_opt_in` (bool), `default_region` (120, nullable), `default_city` (120, nullable), `timestamps` | Customer dimension (`DimCustomer`), upserted by email on checkout |
| `orders` | `id`, `order_number` (unique, 40), `customer_id` (FK restrict), `status` (varchar 30), `payment_method` (varchar 50), `discount_code` (varchar 40, nullable), `subtotal` (decimal 10,2), `discount_amount` (decimal 10,2), `shipping_fee` (decimal 10,2), `total` (decimal 10,2), `shipping_address` (255), `shipping_apt` (120, nullable), `shipping_region` (120), `shipping_city` (120), `shipping_postal_code` (20), `billing_same_as_shipping` (bool), `billing_address` (255, nullable), `billing_city` (120, nullable), `billing_postal_code` (20, nullable), `notes` (text, nullable), `placed_at` (timestamp), `timestamps` | Order header & regional delivery data |
| `order_items` | `id`, `order_id` (FK cascade), `perfume_id` (FK set null, nullable), `perfume_variant_id` (FK set null, nullable), `perfume_name` (120), `gender` (10), `size_label` (20), `quantity` (unsigned int), `unit_price` (decimal 10,2), `unit_cost` (decimal 10,2, nullable), `line_total` (decimal 10,2), `timestamps` | Sales line-item fact (`FactSales`) with immutable price/name snapshots |

### 5.2 Seeders
- `ScentNoteSeeder` + `CatalogSeeder`: Seeds all 15 scent notes and all 82 perfumes from the original `script.js` with exact gender categories (`him`: 26, `her`: 33, `all`: 23), inspired-by text, scent notes, `is_best_seller` (9), `is_new_arrival` (6), image paths, and 3 size variants (`10ml`: ₱129 / cost ₱58, `30ml`: ₱279 / cost ₱125, `50ml`: ₱379 / cost ₱170, initial stock 50 each). Idempotent (`updateOrCreate` / `firstOrCreate`) so re-running does not duplicate records.
- `AdminUserSeeder`: Seeds the admin account idempotently.
- `DemoOrderSeeder` *(optional, separate class)*: Seeds ~30 realistic historical Philippine orders spread across regions, payment methods, and past months for immediate testing and BI prototyping without polluting `DatabaseSeeder` if only catalog data is desired.

### 5.3 Read-Only BI Views (MySQL / MariaDB)
Created via a dedicated SQL script (`database/sql/bi_views.sql`, runnable via a Laravel Artisan command `php artisan bi:install-views` or direct MySQL import so SQLite unit tests remain fast and portable):
- `vw_bi_sales_fact`: Joins `order_items`, `orders`, and `customers` for **all** order statuses (including `cancelled`), exposing `order_id`, `order_number`, `order_status`, `is_cancelled` (`1` if `status = 'cancelled'` else `0`), `placed_at`, `customer_id`, `shipping_region`, `shipping_city`, `payment_method`, `discount_code`, `perfume_id`, `perfume_name`, `gender`, `size_label`, `quantity`, `unit_price`, `unit_cost`, `gross_line_total` (`oi.line_total`), `allocated_discount` (`ROUND(CASE WHEN o.subtotal > 0 THEN o.discount_amount * (oi.line_total / o.subtotal) ELSE 0 END, 2)`), `net_line_revenue` (`oi.line_total - allocated_discount`), `line_cost` (`COALESCE(oi.unit_cost, 0) * oi.quantity`), and `estimated_profit` (`net_line_revenue - line_cost`).
- `vw_bi_products_dim`: Perfumes joined with aggregated scent notes (`GROUP_CONCAT`), variant price range (`min_price`, `max_price`), `total_stock`, `is_active`, `is_best_seller`, `is_new_arrival`, and `deleted_at`.
- `vw_bi_customers_dim`: Customers joined with non-cancelled `orders` (`status <> 'cancelled'`), exposing `order_count`, `lifetime_spend` (`COALESCE(SUM(o.total), 0)`), `first_order_at`, and `last_order_at`.

---

## 6. Application Routes & Pages

### 6.1 Storefront (Public — Inertia Vue Pages)
| Method & Route | Controller Action | Vue Page / Behavior |
|---|---|---|
| `GET /` | `StorefrontController@home` | `Storefront/Home.vue` — Hero carousel, Best Sellers, New Arrivals, 15 Scent Note tiles (live DB counts), Perks |
| `GET /shop` | `StorefrontController@shop` | `Storefront/Shop.vue` — Query params `col`, `g`, `note`, `q`, `sort`; server-filtered active perfumes |
| `GET /api/search` | `StorefrontController@search` | JSON search suggestions (top 5 active perfumes matching name, inspired-by, scent note, or gender) |
| `GET /cart` | `StorefrontController@cart` | `Storefront/Cart.vue` — Renders cart items from `localStorage` hydrated with live perfume metadata/prices |
| `GET /checkout` | `CheckoutController@show` | `Storefront/Checkout.vue` — Philippine regions/cities, payment methods, discount code (`FLPH10`), order summary |
| `POST /checkout` | `CheckoutController@store` | Validates inputs, recomputes totals from MySQL, checks/decrements stock in DB transaction, upserts customer, creates order & items, redirects to `/orders/{order_number}/confirmation` |
| `GET /orders/{order:order_number}/confirmation` | `CheckoutController@confirmation` | `Storefront/OrderConfirmation.vue` — Displays confirmation details for the just-placed order (guarded by session flash / order confirmation token so arbitrary order numbers cannot expose other customers' emails) |
| `GET /about` | `StorefrontController@about` | `Storefront/About.vue` — About FragrancelabPH page |

### 6.2 Admin Panel (Protected — Inertia Vue Pages)
| Method & Route | Controller Action | Vue Page / Behavior |
|---|---|---|
| `GET /admin/login` | `Admin\AuthController@showLogin` | `Admin/Login.vue` |
| `POST /admin/login` | `Admin\AuthController@login` | Authenticates admin (`is_admin === true`), regenerates session, redirects to `/admin` |
| `POST /admin/logout` | `Admin\AuthController@logout` | Logs out and redirects to `/admin/login` |
| `GET /admin` | `Admin\DashboardController@index` | `Admin/Dashboard.vue` — Operational KPIs (`active_perfumes`, `low_stock_variants`, `total_orders` excluding cancelled, `cancelled_orders`, `gross_revenue` excluding cancelled) + recent orders + quick links |
| `GET /admin/perfumes` | `Admin\PerfumeController@index` | `Admin/Perfumes/Index.vue` — Paginated, searchable, filterable perfume table with Edit & Delete actions |
| `GET /admin/perfumes/create` | `Admin\PerfumeController@create` | `Admin/Perfumes/Form.vue` — Add perfume form (details, scent notes, badges, image upload, 10ml/30ml/50ml variants) |
| `POST /admin/perfumes` | `Admin\PerfumeController@store` | Validates & creates perfume + variants + scent notes + optional uploaded image |
| `GET /admin/perfumes/{perfume}/edit` | `Admin\PerfumeController@edit` | `Admin/Perfumes/Form.vue` — Edit existing perfume |
| `PUT /admin/perfumes/{perfume}` | `Admin\PerfumeController@update` | Validates & updates perfume, syncs scent notes, updates variants, optionally replaces image |
| `DELETE /admin/perfumes/{perfume}` | `Admin\PerfumeController@destroy` | Soft-deletes perfume (`deleted_at`), immediately hiding it from storefront & active admin list |
| `GET /admin/orders` | `Admin\OrderController@index` | `Admin/Orders/Index.vue` — Paginated, searchable, filterable orders table (status, payment method, region, search) |
| `GET /admin/orders/{order}` | `Admin\OrderController@show` | `Admin/Orders/Show.vue` — Order items, customer info, shipping/billing address, inline update form, delete button |
| `PUT /admin/orders/{order}` | `Admin\OrderController@update` | Updates status, payment method, shipping details, and admin notes; adjusts stock if transitioning to/from `cancelled` |
| `DELETE /admin/orders/{order}` | `Admin\OrderController@destroy` | Deletes order (restoring stock if not already `cancelled`) and redirects to `/admin/orders` |

---

## 7. Business Rules & Data Integrity

1. **Discount & Shipping Rules (server-enforced):**
   - `FREE_SHIP_THRESHOLD = 1500.00`, `SHIPPING_FEE = 99.00`.
   - `DISCOUNT_CODE = 'FLPH10'` (case-insensitive, trimmed), `DISCOUNT_RATE = 0.10` applied to `subtotal`, rounded to nearest peso/cent (`round(subtotal * 0.10, 2)`).
   - `shipping_fee = (subtotal >= 1500.00) ? 0.00 : 99.00`.
   - `total = subtotal - discount_amount + shipping_fee`.
2. **Checkout Integrity:**
   - Must contain at least 1 valid active perfume variant with `quantity >= 1`.
   - Runs inside `DB::transaction()` with row locking (`lockForUpdate()`) on `perfume_variants` so concurrent orders cannot oversell stock; returns a clean validation error if requested quantity exceeds `stock_qty`.
   - Phone validated against Philippine mobile format (`^(\+63|0)9\d{9}$`); postal code validated as 4 digits (`^\d{4}$`); region validated against the 17 Philippine regions list.
   - Card details (`cc`, `ccname`, `exp`, `cvv`) are validated client-side when "Credit or debit card" is selected, never stored in MySQL, and never logged.
3. **Perfume Validation:**
   - `name`: required, string, max 120, unique among non-deleted perfumes (ignoring self on update).
   - `gender`: required, in `['him', 'her', 'all']`.
   - `inspired_by`: required, string, max 180.
   - `scent_note_ids`: required array, min 1, each exists in `scent_notes.id`.
   - `variants`: required array with at least 1 variant; each has `size_label` (`10ml`/`30ml`/`50ml`, unique per perfume), `price >= 1`, `unit_cost >= 0` (nullable), `stock_qty >= 0` (integer).
   - `image`: optional uploaded image (`webp`, `jpg`, `jpeg`, `png`, max 2048 KB).
4. **Order Confirmation Privacy:**
   - After `POST /checkout`, store the newly created `order_number` in the user's session (`last_confirmed_orders` array) so `/orders/{order_number}/confirmation` only displays details to the session that placed the order (or an authenticated admin), returning `404` otherwise.

---

## 8. What Is Left to the Builder

- Exact Laravel & frontend package versions compatible with PHP 8.2.12 and Node 24 (`laravel/framework`, `inertiajs/inertia-laravel`, `@inertiajs/vue3`, `vue`, `@vitejs/plugin-vue`, `tailwindcss`, `@tailwindcss/vite`, `vitest`).
- Exact Vue component decomposition (`StorefrontLayout.vue`, `AdminLayout.vue`, `PerfumeCard.vue`, `ToastNotification.vue`, `CartStore` composable) and Tailwind utility + `@theme` token structure elevating the `FragrancelabPH` storefront and admin aesthetics while keeping full light/dark mode parity.
- Exact pagination page sizes (e.g., 15–20 rows per page in admin tables) and toast/flash message wiring via Inertia shared props.
- Exact `order_number` format (e.g., `FLPH-YYYYMMDD-XXXXXX` using unique uppercase alphanumeric suffix).
- Exact unit/feature test fixture setup and helper traits.
