# FragrancelabPH Updated SQL Database Integration Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Reconnect the FragrancelabPH Laravel + Inertia/Vue storefront and admin panel to the untouched `database/fragrancelab_ph updatedsql.sql` dump, automatically mirror writes to its companion tables (`products`, `product_variants`, `product_scent_notes`, `order_addresses`, `payments`), pass all tests, and verify live XAMPP MySQL CRUD + Power BI views.

**Architecture:** Restore `perfumes`, `perfume_variants`, `perfume_scent_note`, `scent_notes`, `customers`, `orders`, and `order_items` as the application's primary relational schema (matching the 31 demo orders, Vue props, existing migrations/tests, and 3 BI views). Add a dedicated transactional `App\Services\DatabaseMirrorService` guarded by `Schema::hasTable(...)` so every catalog and order write atomically mirrors into the five companion tables using explicit ID allocation to work cleanly without `AUTO_INCREMENT`.

**Tech Stack:** PHP 8.2 (`C:\xampp\php\php.exe`), Laravel 12, Inertia.js + Vue 3, MariaDB/MySQL (`fragrancelab_ph`), PHPUnit 11 (SQLite in-memory), Vitest, Vite.

**Spec:** `docs/superpowers/specs/2026-12-11-updated-sql-integration-design.md`

## Global Constraints

- `database/fragrancelab_ph updatedsql.sql` MUST remain 100% untouched; no `ALTER TABLE` DDL changes may be run on the imported MySQL database.
- Preserve all PR #3 responsiveness fixes (`resources/css/app.css`, `resources/js/Components/HeroCarousel.vue`, `resources/js/Layouts/StorefrontLayout.vue`).
- Application must work both on the imported hybrid MySQL dump (with companion tables present) and on fresh migration-only SQLite/MySQL databases (where companion tables are absent).
- All writes to companion tables must execute inside the caller's existing `DB::transaction(...)` and never rely on `AUTO_INCREMENT` on `products`, `product_variants`, or `payments`.
- Run PHP commands via `C:\xampp\php\php.exe` and MySQL commands via `C:\xampp\mysql\bin\mysql.exe`.

## Review Focus

1. **Sequential inserts without `AUTO_INCREMENT`:** Creating 2+ perfumes or placing 2+ orders sequentially must allocate distinct non-zero primary keys in `products`, `product_variants`, and `payments` with zero duplicate-key errors. *(Pinned in Task 2 & Task 3 tests.)*
2. **Updating pre-existing demo orders missing companion rows:** Updating one of the 31 seeded demo orders (which have rows in `orders` but 0 rows in `order_addresses`/`payments`) must safely upsert `'shipping'` and insert a `payments` row rather than silently doing nothing or failing. *(Pinned in Task 3 test.)*
3. **Variant ID fallback on collision:** If `product_variants` already holds a row with `id = $variant->id` for another product, `DatabaseMirrorService::syncPerfume` must fall back to `max(id) + 1` instead of overwriting or failing with a PK collision. *(Pinned in Task 2 test.)*
4. **Separate billing address & column length safety:** When `billing_same_as_shipping` is `false`, `order_addresses` must persist the distinct billing address fields; `region` and `city` values must be safely truncated to `<= 100` chars to match `order_addresses`'s `varchar(100)` schema. *(Pinned in Task 3 test.)*
5. **Delete-then-recreate with order history preserved:** Deleting a perfume referenced by `order_items` must soft-delete `perfumes` (keeping `order_items` & `vw_bi_products_dim` valid), hard-delete its rows in `products`/`product_variants`/`product_scent_notes`, and allow re-creating a perfume with the same name and a new ID. *(Pinned in Task 2 test.)*

---

### Task 1: Fix PHPUnit Suite Config and Reconnect App to Primary Relational Schema

**Files:**
- Modify: `phpunit.xml`
- Modify: `app/Models/Order.php`, `app/Models/OrderItem.php`, `app/Models/ScentNote.php`
- Delete: `app/Models/Product.php`, `app/Models/ProductVariant.php`, `app/Models/OrderAddress.php`, `app/Models/Payment.php`
- Modify: `app/Http/Middleware/HandleInertiaRequests.php`
- Modify: `app/Http/Requests/CheckoutRequest.php`, `app/Http/Requests/Admin/StorePerfumeRequest.php`, `app/Http/Requests/Admin/UpdatePerfumeRequest.php`, `app/Http/Requests/Admin/UpdateOrderRequest.php`
- Modify: `app/Http/Controllers/StorefrontController.php`, `app/Http/Controllers/CheckoutController.php`, `app/Http/Controllers/Admin/DashboardController.php`, `app/Http/Controllers/Admin/PerfumeController.php`, `app/Http/Controllers/Admin/OrderController.php`
- Modify: `app/Services/PerfumeService.php`, `app/Services/CheckoutService.php`, `app/Services/OrderManagementService.php`
- Test: `tests/Feature/*` (existing 8 feature test files), `resources/js/lib/__tests__/cart.test.js`

**Interfaces:**
- Produces:
  - `Order::STATUSES = ['pending', 'paid', 'processing', 'shipped', 'delivered', 'cancelled']`
  - `Order::PAYMENT_METHODS = ['QRPh', 'Credit or debit card', 'Cash on delivery']`
  - `Perfume::GENDERS = ['him' => 'For Him', 'her' => 'For Her', 'all' => 'For All']`
  - `PerfumeService::create(array $data, ?UploadedFile $image = null): Perfume`
  - `PerfumeService::update(Perfume $perfume, array $data, ?UploadedFile $image = null, bool $removeImage = false): Perfume`
  - `PerfumeService::delete(Perfume $perfume): void`
  - `CheckoutService::placeOrder(array $validated): Order`
  - `OrderManagementService::update(Order $order, array $data): Order`
  - `OrderManagementService::delete(Order $order): void`

- [ ] **Step 1: Verify the current failure baseline**

Run: `C:\xampp\php\php.exe artisan test`
Expected: FAIL — `Test directory ".../tests/Unit" not found` (and running `--testsuite=Feature` fails due to PR #2 querying missing `products` / altered `orders` columns).

- [ ] **Step 2: Fix `phpunit.xml` testsuites**

Remove the non-existent `<testsuite name="Unit">` block from `phpunit.xml` so `php artisan test` executes the `Feature` suite cleanly.

- [ ] **Step 3: Restore primary schema models, requests, middleware, controllers, and services**

Restore the 16 modified PHP files (`Order`, `OrderItem`, `ScentNote`, `HandleInertiaRequests`, 4 FormRequests, 5 Controllers, 3 Services) from the pre-PR-#2 (`1fd1053`) relational implementation matching `perfumes`, `perfume_variants`, `perfume_scent_note`, `customers`, `orders`, and `order_items`, and remove the 4 unused PR #2 model files (`Product.php`, `ProductVariant.php`, `OrderAddress.php`, `Payment.php`). Verify `resources/css/app.css`, `HeroCarousel.vue`, and `StorefrontLayout.vue` remain completely untouched.

- [ ] **Step 4: Run full existing test suites to verify all pass**

Run: `C:\xampp\php\php.exe artisan test`
Expected: PASS — all 8 Feature test files green with 0 failures.

Run: `npx vitest run`
Expected: PASS — all cart unit tests pass.

- [ ] **Step 5: Commit**

```powershell
git add phpunit.xml app/
git commit -m "fix: reconnect models, controllers, and services to primary relational schema"
```

---

### Task 2: Build `DatabaseMirrorService` for Product, Variant, and Scent Note Mirroring (TDD)

**Files:**
- Create: `app/Services/DatabaseMirrorService.php`
- Modify: `app/Services/PerfumeService.php`
- Create: `tests/Feature/DatabaseMirrorTest.php`

**Interfaces:**
- Consumes: `App\Models\Perfume`, `App\Models\PerfumeVariant` (Task 1)
- Produces:
  - `DatabaseMirrorService::syncPerfume(Perfume $perfume): void`
  - `DatabaseMirrorService::deletePerfume(Perfume $perfume): void`
  - `DatabaseMirrorService::syncVariantStock(PerfumeVariant $variant): void`

- [ ] **Step 1: Write failing product mirroring tests in `tests/Feature/DatabaseMirrorTest.php`**

Add a helper `createCompanionTables(): void` using `DB::statement(...)` to create `products`, `product_variants`, `product_scent_notes`, `order_addresses`, and `payments` in SQLite **without** `AUTOINCREMENT` (matching `fragrancelab_ph updatedsql.sql`'s columns and primary keys). Add tests:
- `test_admin_perfume_create_mirrors_multiple_perfumes_to_companion_tables_without_auto_increment`: seeds `DatabaseSeeder`, creates companion tables, mirrors seeded catalog or creates 2 new perfumes via `POST /admin/perfumes` sequentially; asserts both rows exist in `products` (`id = $perfume->id`, `audience = $perfume->gender`, `image_url = $perfume->image_path`, `is_active = 1`), 3 rows each exist in `product_variants` (`size_ml` 10/30/50, matching `price` & `stock_quantity`), and matching rows exist in `product_scent_notes`.
- `test_admin_perfume_update_mirrors_changes_and_prunes_removed_variants`: updates a perfume via `PUT /admin/perfumes/{id}` with new name, audience, notes, prices, stock, and only 2 sizes (`10ml`, `50ml`); asserts `products`, `product_scent_notes`, and `product_variants` reflect the exact updated values and the dropped `30ml` row is deleted from `product_variants`.
- `test_admin_perfume_delete_soft_deletes_perfume_hard_deletes_product_and_allows_recreate`: creates an order for a perfume, deletes the perfume via `DELETE /admin/perfumes/{id}`, asserts `perfumes.deleted_at` is set, `order_items` is intact, `products`/`product_variants`/`product_scent_notes` rows for that ID are gone, and creating a new perfume with the same name succeeds with a new ID in both `perfumes` and `products`.
- `test_sync_perfume_handles_product_variant_id_collision_with_max_id_fallback`: pre-inserts a colliding `product_variants.id` owned by another `product_id`, creates a new perfume, and asserts all 3 mirrored variants insert cleanly with distinct IDs without overwriting the existing row.

- [ ] **Step 2: Run the new tests to verify they fail**

Run: `C:\xampp\php\php.exe artisan test --filter=DatabaseMirrorTest`
Expected: FAIL — companion tables have 0 mirrored rows because `DatabaseMirrorService` does not exist yet.

- [ ] **Step 3: Implement `App\Services\DatabaseMirrorService` (product/variant methods) and wire into `PerfumeService`**

In `app/Services/DatabaseMirrorService.php`, implement:
- `syncPerfume(Perfume $perfume): void`:
  - Loads `scentNotes` and `variants` if not loaded.
  - If `Schema::hasTable('products')`, upserts into `products` by `['id' => $perfume->id]` with `name`, `inspired_by`, `audience => $perfume->gender`, `image_url => $perfume->image_path`, `is_active => $perfume->is_active ? 1 : 0`.
  - If `Schema::hasTable('product_scent_notes')`, deletes `where('product_id', $perfume->id)` and inserts `['product_id' => $perfume->id, 'scent_note_id' => $id]` rows.
  - If `Schema::hasTable('product_variants')`, parses integer `size_ml` from `size_label` (`(int) preg_replace('/\D+/', '', $variant->size_label)`), updates existing `(product_id, size_ml)` row if found, or allocates explicit `id` (`$variant->id` if not already used in `product_variants`, else `((int) DB::table('product_variants')->lockForUpdate()->max('id')) + 1`) and inserts, then deletes any `product_variants` rows for `$perfume->id` whose `size_ml` is not in the kept set.
- `deletePerfume(Perfume $perfume): void`:
  - Deletes rows for `$perfume->id` from `product_scent_notes`, `product_variants`, and `products` (each guarded by `Schema::hasTable(...)`).
- `syncVariantStock(PerfumeVariant $variant): void`:
  - If `Schema::hasTable('product_variants')`, parses `size_ml` and updates `stock_quantity => (int) $variant->stock_qty` where `product_id = $variant->perfume_id` and `size_ml = $sizeMl`.

In `app/Services/PerfumeService.php`:
- Inject `DatabaseMirrorService` via constructor.
- Call `$this->mirror->syncPerfume($perfume)` inside the transaction at the end of `create()` and `update()`.
- Wrap `delete(Perfume $perfume)` in `DB::transaction(...)`, calling `$perfume->delete()` and `$this->mirror->deletePerfume($perfume)`.

- [ ] **Step 4: Run tests to verify they pass**

Run: `C:\xampp\php\php.exe artisan test --filter=DatabaseMirrorTest`
Expected: PASS — all 4 product mirroring tests pass.

Run: `C:\xampp\php\php.exe artisan test`
Expected: PASS — all existing feature tests continue to pass (including default SQLite tests without companion tables).

- [ ] **Step 5: Commit**

```powershell
git add app/Services/DatabaseMirrorService.php app/Services/PerfumeService.php tests/Feature/DatabaseMirrorTest.php
git commit -m "feat: mirror perfume CRUD and variant stock to companion product tables"
```

---

### Task 3: Extend `DatabaseMirrorService` for Checkout and Order Lifecycle Mirroring (TDD)

**Files:**
- Modify: `app/Services/DatabaseMirrorService.php`
- Modify: `app/Services/CheckoutService.php`
- Modify: `app/Services/OrderManagementService.php`
- Modify: `tests/Feature/DatabaseMirrorTest.php`

**Interfaces:**
- Consumes: `DatabaseMirrorService::syncVariantStock(PerfumeVariant $variant): void` (Task 2), `App\Models\Order` (Task 1)
- Produces:
  - `DatabaseMirrorService::syncOrderCreated(Order $order): void`
  - `DatabaseMirrorService::syncOrderUpdated(Order $order): void`
  - `DatabaseMirrorService::deleteOrder(Order $order): void`

- [ ] **Step 1: Add failing checkout & order mirroring tests to `tests/Feature/DatabaseMirrorTest.php`**

Add tests:
- `test_checkout_mirrors_stock_addresses_and_payments_across_multiple_orders`: seeds catalog + creates companion tables + mirrors a perfume; places two sequential orders via `POST /checkout` (first with `billing_same_as_shipping = true` and `payment_method = 'QRPh'`; second with `billing_same_as_shipping = false`, distinct billing address, and `payment_method = 'Credit or debit card'`); asserts `product_variants.stock_quantity` matches `perfume_variants.stock_qty`, both orders have `'shipping'` and `'billing'` rows in `order_addresses` (with distinct billing fields on order 2), and `payments` has 2 rows with distinct positive IDs (`method = 'qrph'` and `'card'`, `status = 'pending'`, exact `amount`).
- `test_admin_order_update_backfills_missing_companion_rows_and_syncs_status_and_stock`: creates an order directly in `orders`/`order_items` (simulating one of the 31 seeded demo orders with NO initial `order_addresses` or `payments` row); updates via `PUT /admin/orders/{id}` to `status = 'delivered'`, `payment_method = 'Cash on delivery'`, new shipping address; asserts `'shipping'` row is upserted in `order_addresses`, `payments` row is created with `method = 'cash_on_delivery'`, `status = 'paid'`, non-null `paid_at`; then cancels the order (`status = 'cancelled'`) and asserts `payments.status = 'cancelled'` and `product_variants.stock_quantity` restores; then un-cancels to `'processing'` and asserts `payments.status = 'paid'` and `product_variants.stock_quantity` re-decrements.
- `test_admin_order_delete_removes_companion_rows_and_restores_product_variant_stock`: places an order, deletes it via `DELETE /admin/orders/{id}`, and asserts `order_addresses` and `payments` have 0 rows for that `order_id` and `product_variants.stock_quantity` is restored.
- `test_order_address_mirror_safely_truncates_city_and_region_to_100_chars`: calls `syncOrderCreated` on an order with a 115-char `shipping_city` and verifies `order_addresses.city` is stored at `<= 100` chars without error.

- [ ] **Step 2: Run the new tests to verify they fail**

Run: `C:\xampp\php\php.exe artisan test --filter=DatabaseMirrorTest`
Expected: FAIL — new order mirroring tests fail because `syncOrderCreated` / `syncOrderUpdated` / `deleteOrder` are not yet implemented or wired.

- [ ] **Step 3: Implement order mirroring in `DatabaseMirrorService` and wire into `CheckoutService` and `OrderManagementService`**

In `app/Services/DatabaseMirrorService.php`, implement:
- `syncOrderCreated(Order $order): void`:
  - Ensures `customer` relation is loaded.
  - If `Schema::hasTable('order_addresses')`, upserts both `'shipping'` and `'billing'` rows keyed by `['order_id' => $order->id, 'address_type' => ...]`, defensively slicing `region` and `city` via `mb_substr(..., 0, 100)` (for `'billing'`, copies shipping fields when `$order->billing_same_as_shipping` is true, else uses `$order->billing_address`, `$order->billing_city`, `$order->billing_postal_code`, `region => null`, `address_line2 => null`).
  - If `Schema::hasTable('payments')`, allocates `id = ((int) DB::table('payments')->lockForUpdate()->max('id')) + 1` and inserts mapped `method` (`'QRPh'`→`'qrph'`, `'Credit or debit card'`→`'card'`, `'Cash on delivery'`→`'cash_on_delivery'`), mapped `status` (`'pending'`→`'pending'`, `'cancelled'`→`'cancelled'`, `'paid'|'processing'|'shipped'|'delivered'`→`'paid'`), `amount => $order->total`, `paid_at => $mappedStatus === 'paid' ? now() : null`.
- `syncOrderUpdated(Order $order): void`:
  - Ensures `customer` relation is loaded.
  - Upserts `'shipping'` in `order_addresses` (and updates `'billing'` too when `$order->billing_same_as_shipping` is true).
  - In `payments`, updates existing row for `order_id = $order->id` (preserving existing `paid_at` if already set and still `'paid'`, setting `now()` when transitioning to `'paid'`, clearing to `null` if `'pending'`/`'cancelled'`); if no row exists yet (pre-existing demo order), inserts one with `max(id) + 1`.
- `deleteOrder(Order $order): void`:
  - Deletes `where('order_id', $order->id)` from `order_addresses` and `payments` (guarded by `Schema::hasTable(...)`).

In `app/Services/CheckoutService.php`:
- Inject `DatabaseMirrorService` via constructor.
- After decrementing each `$line['variant']`, call `$this->mirror->syncVariantStock($line['variant']->refresh())`.
- Before returning `$order`, call `$this->mirror->syncOrderCreated($order->loadMissing('customer'))`.

In `app/Services/OrderManagementService.php`:
- Inject `DatabaseMirrorService` via constructor.
- In `restoreStock()` and `deductStock()`, call `$this->mirror->syncVariantStock($variant->refresh())` after each increment/decrement.
- In `update()`, call `$this->mirror->syncOrderUpdated($lockedOrder->loadMissing('customer'))`.
- In `delete()`, call `$this->mirror->deleteOrder($lockedOrder)` before `$lockedOrder->delete()`.

- [ ] **Step 4: Run all automated test suites**

Run: `C:\xampp\php\php.exe artisan test`
Expected: PASS — all existing Feature tests + all `DatabaseMirrorTest` tests pass.

Run: `npx vitest run`
Expected: PASS — all frontend unit tests pass.

- [ ] **Step 5: Commit**

```powershell
git add app/Services/DatabaseMirrorService.php app/Services/CheckoutService.php app/Services/OrderManagementService.php tests/Feature/DatabaseMirrorTest.php
git commit -m "feat: mirror checkout and order lifecycle writes to companion tables"
```

---

### Task 4: Import Untouched SQL Dump into Local XAMPP MySQL, Smoke-Test Live CRUD & Build

**Files:**
- Verify untouched: `database/fragrancelab_ph updatedsql.sql`, `resources/css/app.css`, `resources/js/Components/HeroCarousel.vue`, `resources/js/Layouts/StorefrontLayout.vue`

- [ ] **Step 1: Drop, recreate, and import `database/fragrancelab_ph updatedsql.sql` into local XAMPP MySQL**

Run:
```powershell
C:\xampp\mysql\bin\mysql.exe -u root -e "DROP DATABASE IF EXISTS fragrancelab_ph; CREATE DATABASE fragrancelab_ph CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
Get-Content -Raw -Encoding UTF8 "database\fragrancelab_ph updatedsql.sql" | C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 fragrancelab_ph
```
Expected: Exit code 0 with no SQL errors.

- [ ] **Step 2: Verify imported table and BI view row counts in MySQL**

Run:
```powershell
C:\xampp\mysql\bin\mysql.exe -u root fragrancelab_ph -e "SELECT 'perfumes' AS tbl, COUNT(*) AS cnt FROM perfumes UNION ALL SELECT 'products', COUNT(*) FROM products UNION ALL SELECT 'perfume_variants', COUNT(*) FROM perfume_variants UNION ALL SELECT 'product_variants', COUNT(*) FROM product_variants UNION ALL SELECT 'orders', COUNT(*) FROM orders UNION ALL SELECT 'vw_bi_products_dim', COUNT(*) FROM vw_bi_products_dim UNION ALL SELECT 'vw_bi_sales_fact', COUNT(*) FROM vw_bi_sales_fact UNION ALL SELECT 'vw_bi_customers_dim', COUNT(*) FROM vw_bi_customers_dim;"
```
Expected: `perfumes=82`, `products=82`, `perfume_variants=246`, `product_variants=246`, `orders=31`, `vw_bi_products_dim=82`, `vw_bi_sales_fact=61`, `vw_bi_customers_dim=12`.

- [ ] **Step 3: Run non-destructive live MySQL CRUD smoke verification and restore clean state**

Run a one-off inline `C:\xampp\php\php.exe artisan tinker --execute="..."` script (or `php -r` booting Laravel) against live MySQL that:
1. Creates a temporary perfume via `PerfumeService::create` and asserts it exists in `perfumes`, `products`, `perfume_variants`, `product_variants`, `perfume_scent_note`, `product_scent_notes`, and `vw_bi_products_dim`.
2. Updates it via `PerfumeService::update` and asserts both `perfumes` and `products` (and variants) reflect the new name/price/stock.
3. Places a temporary order via `CheckoutService::placeOrder`, asserts `orders`, `order_items`, `order_addresses`, `payments`, and decremented stock in both `perfume_variants` & `product_variants`, updates the order via `OrderManagementService::update`, then deletes the order via `OrderManagementService::delete` and asserts stock restored and companion order rows deleted.
4. Deletes the temporary perfume via `PerfumeService::delete`, asserts `perfumes.deleted_at` is non-null and `products` row is gone.
5. Cleans up the soft-deleted smoke perfume + smoke customer + resets `AUTO_INCREMENT` back so the imported demo database stays spotless (82 perfumes, 82 products, 31 orders, 12 customers).
Expected: Prints `LIVE MYSQL CRUD SMOKE OK` and exit code 0.

- [ ] **Step 4: Run final full verification (PHPUnit, Vitest, Vite build, and git integrity check)**

Run:
```powershell
C:\xampp\php\php.exe artisan test
npx vitest run
npm run build
git status -s
```
Expected:
- All PHPUnit Feature tests PASS.
- All Vitest tests PASS.
- `npm run build` completes with exit code 0.
- `database/fragrancelab_ph updatedsql.sql` is untouched and PR #3 files (`resources/css/app.css`, `HeroCarousel.vue`, `StorefrontLayout.vue`) have no unintended edits.
