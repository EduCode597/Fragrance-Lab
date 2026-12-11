# FragrancelabPH — Updated SQL Database Integration & Live CRUD Design

**Date:** 2026-12-11
**Status:** Draft (Pending User Approval)
**Target Database Dump:** `database/fragrancelab_ph updatedsql.sql` (MUST remain untouched)

---

## 1. Intent & Why

The team updated the project database dump to `database/fragrancelab_ph updatedsql.sql`, which will be used directly during the live project presentation to prove that **FragrancelabPH** connects cleanly to MySQL and supports real end-to-end CRUD (especially admin product creation, updates, and deletion visible immediately on the storefront and inside phpMyAdmin).

Currently the website does not fit this database dump because an earlier refactor (PR #2, `updated-db`) rewrote 20 backend PHP files to target a partially different schema (`products`, `product_variants`, `product_scent_notes`, `order_addresses`, `payments`, and altered `orders`/`order_items` columns). Meanwhile, `database/fragrancelab_ph updatedsql.sql` is a hybrid phpMyAdmin export containing **both**:
1. The complete Laravel relational schema (`perfumes`, `perfume_variants`, `perfume_scent_note`, `scent_notes`, `customers`, `orders`, `order_items`, `users`, `sessions`, plus all 3 Power BI views `vw_bi_sales_fact`, `vw_bi_products_dim`, `vw_bi_customers_dim`) — with `AUTO_INCREMENT`, foreign keys, 82 perfumes, 246 variants, 12 customers, 31 demo orders, and 61 order items.
2. Five companion tables (`products`, `product_variants`, `product_scent_notes`, `order_addresses`, `payments`) — where `products`, `product_variants`, and `payments` have **no `AUTO_INCREMENT`** and **no foreign keys**, and `orders`/`order_items` still use the original column layout (`customer_id`, `payment_method`, `shipping_address`, `perfume_id`, `perfume_variant_id`, `size_label`, `line_total`, etc.).

Because of this mismatch, storefront checkout, admin orders, dashboard metrics, and admin product creation all break against the updated SQL dump, and the PHPUnit test suite fails.

---

## 2. Goals, Non-Goals & Anti-Goals

### Goals
- Import `database/fragrancelab_ph updatedsql.sql` **completely untouched** into local XAMPP MySQL (`fragrancelab_ph`) and connect the Laravel app to it cleanly.
- Make **Admin Product CRUD** (Create, Read, Update, Delete + image upload, scent notes, 10ml/30ml/50ml variants, prices, COGS, stock, active/best-seller/new-arrival toggles) work reliably end-to-end and reflect immediately on the public storefront (`/`, `/shop`, `/api/search`, `/cart`, `/checkout`) and in MySQL.
- Make **Storefront Checkout**, **Admin Dashboard KPIs**, **Admin Order Management** (view, filter, update status/payment/shipping/notes, stock-safe cancel/restore, delete), and **Power BI Views** (`vw_bi_sales_fact`, `vw_bi_products_dim`, `vw_bi_customers_dim`) work cleanly against `database/fragrancelab_ph updatedsql.sql` — including all 31 existing demo orders.
- Keep **both** sets of tables inside `database/fragrancelab_ph updatedsql.sql` synchronized on every write (`perfumes`/`perfume_variants`/`perfume_scent_note` mirrored to `products`/`product_variants`/`product_scent_notes`; `orders` mirrored to `order_addresses` and `payments`) so whichever table is opened in phpMyAdmin during the presentation reflects live CRUD operations accurately.
- Fix the broken test configuration and ensure all backend Feature tests (including new hybrid-schema mirror tests), frontend Vitest tests, and Vite production build pass, plus verify live MySQL CRUD + BI views.

### Non-Goals
- Modifying `database/fragrancelab_ph updatedsql.sql` or altering table DDL in MySQL after importing it.
- Redesigning the Vue UI, storefront styling, or reverting PR #3's responsiveness fixes (`resources/css/app.css`, `HeroCarousel.vue`, `StorefrontLayout.vue`).
- Adding new authentication flows, customer accounts, or live payment gateway integrations.

### Anti-Goals (What Would Count as Failure Even If Code Compiles)
- Any SQL error during live Create/Update/Delete due to missing `AUTO_INCREMENT` on `products`, `product_variants`, or `payments`.
- Admin creating/editing/deleting a fragrance and seeing stale data on the storefront or in either `perfumes` or `products` inside phpMyAdmin.
- Breaking historical `order_items` or Power BI views (`vw_bi_*`) when deleting a perfume.
- Losing or breaking the 31 existing demo orders or PR #3 responsiveness fixes.

---

## 3. Hard Constraints

1. **SQL file untouched:** `database/fragrancelab_ph updatedsql.sql` MUST NOT be edited. No `ALTER TABLE` statements may be run on the imported MySQL database to add `AUTO_INCREMENT`, columns, or constraints.
2. **Preserve PR #3:** Keep `resources/css/app.css`, `resources/js/Components/HeroCarousel.vue`, and `resources/js/Layouts/StorefrontLayout.vue` intact.
3. **Existing stack:** PHP 8.2 (XAMPP `C:\xampp\php\php.exe`), Laravel 12, Inertia.js + Vue 3, Tailwind CSS v4, MariaDB/MySQL (`127.0.0.1:3306`, DB `fragrancelab_ph`, user `root`, blank password), SQLite in-memory for PHPUnit.
4. **Compatibility with both environments:** The app must run cleanly both against the imported hybrid MySQL dump (where the 5 companion tables exist) AND against fresh Laravel migrations / SQLite test DB (where only the migrated tables exist unless a test creates the companion tables).

---

## 4. Architecture & Design Decisions

### 4.1 Primary Relational Schema (Source of Truth)

The application's primary read/write models and services are reconnected to the complete relational tables in `database/fragrancelab_ph updatedsql.sql`:

| Domain | Primary Tables | Models |
|---|---|---|
| Catalog | `perfumes`, `perfume_variants`, `scent_notes`, `perfume_scent_note` | `Perfume`, `PerfumeVariant`, `ScentNote` |
| Orders & Customers | `customers`, `orders`, `order_items` | `Customer`, `Order`, `OrderItem` |
| Auth | `users` | `User` |
| BI Reporting | `vw_bi_sales_fact`, `vw_bi_products_dim`, `vw_bi_customers_dim` | Read via SQL / Power BI |

Key restored behaviors aligned with the Vue frontend and BI views:
- `Perfume` uses `SoftDeletes`, `slug` (unique across `withTrashed()`), `gender` (`him`, `her`, `all`), `description`, `image_path`, `is_best_seller`, `is_new_arrival`, `is_active`.
- `PerfumeVariant` uses `size_label` (`10ml`, `30ml`, `50ml`), `price`, `unit_cost`, `stock_qty`, `sku` (`<= 60` chars, unique).
- `Order` uses `customer_id`, `status` (`pending`, `paid`, `processing`, `shipped`, `delivered`, `cancelled`), `payment_method` (`QRPh`, `Credit or debit card`, `Cash on delivery`), `discount_code`, `shipping_*`, `billing_*`, `notes`, `placed_at`.
- `OrderItem` stores immutable line snapshots (`perfume_id`, `perfume_variant_id`, `perfume_name`, `gender`, `size_label`, `quantity`, `unit_price`, `unit_cost`, `line_total`).
- `StorefrontController`, `CheckoutController`, `HandleInertiaRequests`, `Admin\DashboardController`, `Admin\PerfumeController`, `Admin\OrderController`, and all 4 FormRequest classes use these primary models and return the exact prop shapes the Vue pages expect (e.g., `paymentMethods` as an indexed array of labels `['QRPh', 'Credit or debit card', 'Cash on delivery']`, `genders` as `Perfume::GENDERS`, `statuses` as `Order::STATUSES`, `navScentNotes` including `image_path`).

### 4.2 Companion Table Mirroring (`App\Services\DatabaseMirrorService`)

*(Assistant's design call approved in conversation)*

To ensure **every** table inside `database/fragrancelab_ph updatedsql.sql` reflects live website CRUD without modifying table DDL, a dedicated `DatabaseMirrorService` is invoked inside the same database transaction as every write in `PerfumeService`, `CheckoutService`, and `OrderManagementService`.

Every mirror operation checks `Schema::hasTable(...)` first so it is a safe no-op on fresh migration-only databases (like default SQLite tests) and activates automatically whenever the companion tables exist (like the imported MySQL dump and dedicated hybrid-schema tests).

#### A. Perfume Create / Update → `products`, `product_variants`, `product_scent_notes`
- **`products`** (columns: `id`, `name`, `inspired_by`, `audience`, `image_url`, `is_active`; PK `id` with **no `AUTO_INCREMENT`**):
  - Upsert by `id = $perfume->id` (`updateOrInsert(['id' => $perfume->id], ...)`), mapping:
    - `name` ← `$perfume->name`
    - `inspired_by` ← `$perfume->inspired_by`
    - `audience` ← `$perfume->gender` (`'him' | 'her' | 'all'`)
    - `image_url` ← `$perfume->image_path`
    - `is_active` ← `$perfume->is_active ? 1 : 0`
  - Because `perfumes.id` is auto-incremented (starting at 83 after the 82 seeded rows) and matches `products.id` 1:1, reusing `$perfume->id` guarantees valid non-zero primary keys without needing `AUTO_INCREMENT`.
- **`product_scent_notes`** (columns: `product_id`, `scent_note_id`; PK `(product_id, scent_note_id)`):
  - Delete all rows for `product_id = $perfume->id`, then insert one row per attached `scent_note_id`.
- **`product_variants`** (columns: `id`, `product_id`, `size_ml`, `price`, `stock_quantity`; PK `id` with **no `AUTO_INCREMENT`**, UNIQUE `(product_id, size_ml)`):
  - Parse `size_ml` as integer digits from `size_label` (e.g., `'10ml'` → `10`, `'30ml'` → `30`, `'50ml'` → `50`).
  - For each current `PerfumeVariant` of `$perfume`:
    - If a row already exists in `product_variants` for `(product_id = $perfume->id, size_ml = $sizeMl)`, update its `price` and `stock_quantity`.
    - Otherwise, allocate an explicit `id`: prefer `$variant->id` if unused in `product_variants`, else `((int) DB::table('product_variants')->lockForUpdate()->max('id')) + 1`, and insert.
  - Delete any rows in `product_variants` for `product_id = $perfume->id` whose `size_ml` is no longer present.

#### B. Perfume Delete → Soft-delete `perfumes`, Hard-delete `products` copy
- In `perfumes`: perform `$perfume->delete()` (soft delete, setting `deleted_at`) so historical `order_items` and `vw_bi_products_dim` remain intact for Power BI and tests.
- In companion tables: delete from `product_scent_notes` (`where product_id = $perfume->id`), `product_variants` (`where product_id = $perfume->id`), and `products` (`where id = $perfume->id`). No foreign keys reference `products` or `product_variants`, so this is completely FK-safe and ensures deleting a product in Admin visibly removes it from `products` in phpMyAdmin while marking `deleted_at` in `perfumes`.

#### C. Stock Changes on Checkout / Order Cancel / Un-Cancel / Delete
- Whenever `PerfumeVariant` stock is decremented or incremented (in `CheckoutService` or `OrderManagementService`), mirror the updated `stock_qty` to `product_variants.stock_quantity` where `(product_id = $variant->perfume_id, size_ml = parsed size)`.

#### D. Order Create / Update / Delete → `order_addresses` and `payments`
- **`order_addresses`** (PK `(order_id, address_type)`, `region` max 100 chars, `city` max 100 chars, `postal_code` `char(4)`):
  - On order create: upsert `'shipping'` and `'billing'` rows using the customer's `first_name`/`last_name` and the order's shipping/billing fields (truncating `region` and `city` to 100 chars defensively; if `billing_same_as_shipping` is true, copy shipping fields into billing).
  - On order update: upsert `'shipping'` row with updated shipping fields (keeping existing `first_name`/`last_name` from `$order->customer`), and if `billing_same_as_shipping` is true, update `'billing'` row to match.
  - On order delete: delete all rows in `order_addresses` where `order_id = $order->id`.
- **`payments`** (PK `id` with **no `AUTO_INCREMENT`**, `method` enum `'qrph'|'card'|'cash_on_delivery'`, `status` enum `'pending'|'paid'|'failed'|'refunded'|'cancelled'`):
  - Map `Order.payment_method` → `payments.method`:
    - `'QRPh'` → `'qrph'`
    - `'Credit or debit card'` → `'card'`
    - `'Cash on delivery'` → `'cash_on_delivery'`
  - Map `Order.status` → `payments.status`:
    - `'pending'` → `'pending'`
    - `'paid'`, `'processing'`, `'shipped'`, `'delivered'` → `'paid'` (setting `paid_at = now()` if previously null)
    - `'cancelled'` → `'cancelled'`
  - On order create: allocate `id = ((int) DB::table('payments')->lockForUpdate()->max('id')) + 1` and insert a row with `order_id`, mapped `method`, mapped `status`, `amount = $order->total`.
  - On order update: update existing `payments` row for `order_id = $order->id` (or insert one with next `id` if updating one of the 31 pre-existing demo orders that had no `payments` row yet).
  - On order delete: delete from `payments` where `order_id = $order->id`.

### 4.3 Test Suite & Live MySQL Verification

1. **Fix `phpunit.xml`:** Remove the non-existent `tests/Unit` testsuite entry (or keep only `Feature`, matching the repository's actual `tests/` layout) so `php artisan test` runs cleanly with zero errors.
2. **Existing Feature & Frontend Tests:** All existing Feature tests (`AdminAuthTest`, `AdminPerfumeCrudTest`, `AdminOrderManagementTest`, `BiViewsTest`, `CatalogSeederTest`, `CheckoutTest`, `HealthTest`, `StorefrontTest`) and Vitest (`resources/js/lib/__tests__/cart.test.js`) must pass.
3. **New Hybrid-Schema Mirroring Feature Tests (`tests/Feature/DatabaseMirrorTest.php`):**
   - Create the 5 companion tables in SQLite **without** `AUTOINCREMENT` (matching `fragrancelab_ph updatedsql.sql`'s exact columns/PKs) and assert:
     - Creating a perfume via `/admin/perfumes` inserts into both `perfumes`/`perfume_variants`/`perfume_scent_note` AND `products`/`product_variants`/`product_scent_notes` (including creating multiple perfumes sequentially without ID collisions).
     - Updating a perfume updates both sets of tables (name, audience, image, active flag, notes, variant prices & stock).
     - Deleting a perfume soft-deletes `perfumes` while deleting from `products`, `product_variants`, and `product_scent_notes`, and hides it from `/shop`.
     - Placing an order via `/checkout` decrements stock in both `perfume_variants` and `product_variants`, and creates matching rows in `orders`, `order_items`, `customers`, `order_addresses` (shipping + billing), and `payments` (multiple orders sequentially without payment ID collisions).
     - Updating an order (status, payment method, shipping address, cancel/uncancel) syncs `product_variants.stock_quantity`, `order_addresses`, and `payments` (including updating an existing order that initially had no `order_addresses`/`payments` row, matching the 31 demo orders).
     - Deleting an order removes its `order_addresses` and `payments` rows and restores stock in both `perfume_variants` and `product_variants`.
4. **Live XAMPP MySQL Import & End-to-End Smoke Verification:**
   - Drop & recreate `fragrancelab_ph` in local XAMPP MariaDB (`utf8mb4_unicode_ci`) and import `database/fragrancelab_ph updatedsql.sql` completely untouched.
   - Verify table counts (82 perfumes, 82 products, 246 perfume_variants, 246 product_variants, 31 orders, 3 BI views).
   - Run a clean non-destructive smoke check (create a test perfume via Laravel service/HTTP, verify it appears in both `perfumes` and `products` + variants + `vw_bi_products_dim`, update it, then delete and clean up the test row so the imported demo DB remains spotless for the presentation).
   - Verify `npm run build` succeeds.

---

## 5. Decisions Made by Assistant (For User Review)

1. **Primary tables = `perfumes` / `perfume_variants` / `customers` / `orders` / `order_items`** rather than `products`, because those tables in `fragrancelab_ph updatedsql.sql` already carry `AUTO_INCREMENT`, foreign keys, 31 demo orders, and power all 3 Power BI views.
2. **Automatic mirroring into `products`, `product_variants`, `product_scent_notes`, `order_addresses`, and `payments`** inside the same DB transaction so any table opened in phpMyAdmin during the presentation is live and accurate.
3. **Soft-delete on `perfumes` + hard-delete on `products`** when admin deletes a perfume: preserves Power BI sales history and `order_items` foreign keys while visibly removing the deleted product row from `products`.
4. **Keep unused PR #2 models (`Product`, `ProductVariant`, `OrderAddress`, `Payment`) clean or remove them if unused:** left to the builder — keeping them out of the way (or removing dead unreferenced models) as long as `DatabaseMirrorService` uses explicit query-builder writes that safely bypass missing `AUTO_INCREMENT` and no stale references remain.

---

## 6. Left to the Builder

- Exact internal helper decomposition inside `DatabaseMirrorService`.
- Whether to remove or retain unused PR #2 Eloquent model files (`Product.php`, `ProductVariant.php`, `OrderAddress.php`, `Payment.php`) once `DatabaseMirrorService` handles mirroring directly.
- Exact test helper methods for building the companion schema inside `DatabaseMirrorTest`.
