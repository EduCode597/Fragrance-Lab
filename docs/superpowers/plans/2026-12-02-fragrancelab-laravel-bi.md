# FragrancelabPH Laravel + Inertia + Vue 3 Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Convert the static `FragrancelabPH` storefront into a full-stack PHP Laravel + Inertia.js + Vue 3 + MySQL web application with a live MySQL-backed storefront, real checkout order persistence, a login-protected admin panel for perfume CRUD and order management, and Power BI–ready SQL views.

**Architecture:** Laravel 12 serves Inertia.js responses rendered by Vue 3 (`<script setup>`) via Vite from the repository root, using XAMPP PHP 8.2.12 and MariaDB 10.4.32 (with SQLite in-memory for fast PHPUnit runs). Domain write logic lives in focused service classes (`CheckoutService`, `PerfumeService`, `OrderManagementService`) with MariaDB-safe migrations, soft-deleted perfumes preserving historical `order_items`, and read-only SQL views for the data analyst's Power BI integration.

**Tech Stack:** PHP 8.2.12 (XAMPP), Laravel 12, `inertiajs/inertia-laravel`, MariaDB 10.4.32 (MySQL compatible), Node 24, Vite, Vue 3, `@inertiajs/vue3`, Tailwind CSS v4 (`@tailwindcss/vite`), PHPUnit, Vitest.

**Spec:** `docs/superpowers/specs/2026-12-02-fragrancelab-laravel-bi-design.md`

## Global Constraints

- PHP runtime is `C:\xampp\php\php.exe` (PHP 8.2.12); database server is MariaDB 10.4.32 (`C:\xampp\mysql\bin\mysql.exe`); Node is `v24.13.0` / npm `11.11.0`.
- All indexed `VARCHAR` columns in migrations MUST use length `<= 191` (`utf8mb4_unicode_ci` / `InnoDB`) for MariaDB 10.4 compatibility; no MySQL 8–only JSON/check syntax.
- All monetary columns use `DECIMAL(10, 2)`.
- Server enforces pricing, discount (`FLPH10`, case-insensitive, trimmed, `10%` of `subtotal` rounded to 2 decimals), and shipping (`₱99.00` when `subtotal < 1500.00`, `₱0.00` when `subtotal >= 1500.00`).
- Demo credit card fields (`cc`, `ccname`, `exp`, `cvv`) are NEVER stored in MySQL or logged.
- Deleting a perfume uses `SoftDeletes` (`deleted_at`) so historical `order_items` keep referential integrity and immutable snapshots (`perfume_name`, `gender`, `size_label`, `unit_price`, `unit_cost`).
- Storefront preserves the existing `FragrancelabPH` visual tokens (`Cormorant Garamond` + `Archivo`, `--bg`/`--card`/`--ink`/`--mute`/`--line`/`--acc`/`--soft`), light/dark mode, and Philippine checkout experience.
- All 82 perfume images, 15 scent-note images, and 3 hero images remain preserved under `public/images/`.

## Review Focus

1. **Tampered or stale cart payload at checkout** (soft-deleted/inactive perfume, invalid size, client-supplied fake price, or quantity exceeding `stock_qty`) — must return HTTP 422 validation errors and roll back any DB writes (`Task 4`).
2. **Stock consistency on cancel / un-cancel / delete** — cancelling a non-cancelled order restores variant `stock_qty` once; deleting an already-cancelled order must NOT double-restore stock; un-cancelling re-deducts stock and fails with 422 if stock is insufficient (`Task 6`).
3. **Re-creating a perfume with the name of a soft-deleted perfume** — must succeed (`Rule::unique('perfumes', 'name')->whereNull('deleted_at')`) and generate a non-colliding unique `slug` (`Task 5`).
4. **Order confirmation privacy** — visiting `/orders/{order_number}/confirmation` from a different session (not the checkout session and not an authenticated admin) must return HTTP 404 (`Task 4`).
5. **Discount whitespace/casing and ₱1,500 free-shipping boundary** — `" flph10 "` applies 10% off; `subtotal = 1500.00` qualifies for ₱0 shipping even when `subtotal - discount = 1350.00`, while `subtotal = 1499.00` incurs ₱99 shipping (`Task 4`, `Task 7`).

---

## File Structure

### Backend (Laravel)
- `bootstrap/app.php` — Registers `HandleInertiaRequests` web middleware and `admin` middleware alias (`EnsureUserIsAdmin`).
- `routes/web.php` — All storefront, search API, checkout, admin auth, admin perfume CRUD, and admin order routes.
- `app/Support/CatalogData.php` — Canonical repository data extracted from legacy `script.js` (15 scent notes, 82 perfumes with collections/images, default variant prices/costs, 17 Philippine regions & cities).
- `app/Support/PricingRules.php` — Constants & pure calculation methods (`FREE_SHIP_THRESHOLD`, `SHIPPING_FEE`, `DISCOUNT_CODE`, `DISCOUNT_RATE`, `calculateTotals()`).
- `app/Models/{User,ScentNote,Perfume,PerfumeVariant,Customer,Order,OrderItem}.php` — Eloquent models, casts, scopes (`active`), and relationships.
- `app/Http/Middleware/{HandleInertiaRequests,EnsureUserIsAdmin}.php` — Shared Inertia props (`auth`, `flash`, `scentNotes`) and admin route guard.
- `app/Http/Controllers/{StorefrontController,CheckoutController}.php` — Public storefront & checkout endpoints.
- `app/Http/Controllers/Admin/{AuthController,DashboardController,PerfumeController,OrderController}.php` — Admin auth, KPIs, perfume CRUD, order management.
- `app/Http/Requests/{CheckoutRequest,Admin/StorePerfumeRequest,Admin/UpdatePerfumeRequest,Admin/UpdateOrderRequest}.php` — Form validation rules.
- `app/Services/{CheckoutService,PerfumeService,OrderManagementService}.php` — Transactional business logic (stock locking, image storage, slug generation, status transitions).
- `app/Console/Commands/InstallBiViewsCommand.php` — Artisan command `bi:install-views` installing `database/sql/bi_views.sql`.
- `database/migrations/*` — 8 MariaDB-10.4–compatible migrations.
- `database/seeders/{DatabaseSeeder,ScentNoteSeeder,CatalogSeeder,AdminUserSeeder,DemoOrderSeeder}.php` — Idempotent seeders.
- `database/sql/bi_views.sql` — Read-only BI views (`vw_bi_sales_fact`, `vw_bi_products_dim`, `vw_bi_customers_dim`).

### Frontend (Vue 3 + Inertia + Tailwind CSS v4 + Vite)
- `resources/views/app.blade.php` — Inertia root Blade shell loading Google Fonts (`Archivo`, `Cormorant Garamond`) and Vite entries.
- `resources/css/app.css` — `@import "tailwindcss";` with `@custom-variant dark (&:where([data-theme=dark], [data-theme=dark] *));`, `@theme` tokens mapped to the `FragrancelabPH` palette (`--bg`, `--card`, `--ink`, `--mute`, `--line`, `--acc`, `--on`, `--soft`) and fonts (`Archivo`, `Cormorant Garamond`), plus minimal custom keyframe animations (hero word reveal, checkmark draw).
- `resources/js/app.js` — Inertia + Vue 3 bootstrap.
- `resources/js/lib/{cart.js,format.js,theme.js,regions.js}` — Reactive `localStorage` cart store, peso formatter, light/dark theme toggle, 17 PH regions/cities.
- `resources/js/Layouts/{StorefrontLayout.vue,AdminLayout.vue}` — Shared storefront header/nav/footer/toast and admin sidebar/topbar/flash shells.
- `resources/js/Components/{HeroCarousel.vue,PerfumeCard.vue,ToastNotification.vue}` — Reusable storefront UI components.
- `resources/js/Pages/Storefront/{Home.vue,Shop.vue,Cart.vue,Checkout.vue,OrderConfirmation.vue,About.vue}` — Storefront pages.
- `resources/js/Pages/Admin/{Login.vue,Dashboard.vue,Perfumes/Index.vue,Perfumes/Form.vue,Orders/Index.vue,Orders/Show.vue}` — Admin panel pages.

### Tests & Docs
- `tests/Feature/{HealthTest,CatalogSeederTest,StorefrontTest,CheckoutTest,AdminAuthTest,AdminPerfumeCrudTest,AdminOrderManagementTest,BiViewsTest}.php`
- `resources/js/lib/__tests__/cart.test.js`
- `docs/database-handoff.md` and updated `README.md`.

---

### Task 1: Laravel 12 + Inertia + Vue 3 + Vite Scaffold & Asset Migration

**Files:**
- Create: Laravel 12 root project files (`composer.json`, `artisan`, `bootstrap/app.php`, `config/*`, `phpunit.xml`, `package.json`, `vite.config.js`, `vitest.config.js`, `resources/views/app.blade.php`, `resources/js/app.js`, `resources/css/app.css`, `app/Http/Middleware/HandleInertiaRequests.php`)
- Move: `images/*` -> `public/images/*` (all 85 top-level `.webp` + 15 `notes/*.webp` files)
- Archive/Remove after extracting reference data in Task 2: legacy root `index.html`, `script.js`, `style.css` (keep until Task 2 & Task 7 finish extracting exact data and CSS tokens, then delete cleanly in Task 7)
- Test: `tests/Feature/HealthTest.php`

**Interfaces:**
- Produces: Running Laravel 12 + Inertia + Vue 3 + Vite + PHPUnit (SQLite in-memory) + Vitest baseline; `composer.phar` (gitignored if downloaded locally) runnable via `C:\xampp\php\php.exe`.

- [ ] **Step 1: Verify/prepare Composer and scaffold Laravel 12 into a temporary directory, then copy cleanly into the repo root without overwriting `.git`, `docs/`, `images/`, `index.html`, `script.js`, `style.css`, or `README.md`**

Use `C:\xampp\php\php.exe` to download `composer.phar` into a temp folder if `composer` is not on `PATH`, run `create-project laravel/laravel:^12.0`, install `inertiajs/inertia-laravel`, and install npm dependencies (`vue`, `@vitejs/plugin-vue`, `@inertiajs/vue3`, `tailwindcss`, `@tailwindcss/vite`, `vitest`, `jsdom`). Copy `images/` to `public/images/` (keeping `public/images/` tracked). Ensure `.gitignore` ignores `composer.phar`, `vendor/`, `node_modules/`, `public/build/`, `.env`.

- [ ] **Step 2: Configure Inertia, Vite, Tailwind CSS v4, Vitest, and PHPUnit**

  - Create `resources/views/app.blade.php` with Google Fonts (`Archivo` + `Cormorant Garamond`), `@vite(['resources/css/app.css', 'resources/js/app.js'])`, `@inertiaHead`, and `@inertia`.
  - Create `app/Http/Middleware/HandleInertiaRequests.php` extending `Inertia\Middleware`, sharing `auth.user` (`id`, `name`, `email`, `is_admin`) and `flash` (`success`, `error`). Register it in `bootstrap/app.php` web middleware.
  - Configure `vite.config.js` with `laravel-vite-plugin`, `@tailwindcss/vite`, and `@vitejs/plugin-vue`.
  - Configure `resources/css/app.css` with `@import "tailwindcss";`, `@source "../views";`, `@source "../js/**/*.vue";`, `@custom-variant dark (&:where([data-theme=dark], [data-theme=dark] *));`, and the `FragrancelabPH` `@theme` color/font tokens.
  - Configure `vitest.config.js` (`environment: 'jsdom'`, `@` alias -> `resources/js`).
  - Configure `.env.example` and `.env` for XAMPP MariaDB (`DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=fragrancelab_ph`, `DB_USERNAME=root`, `DB_PASSWORD=`) plus `ADMIN_EMAIL=admin@fragrancelab.ph`, `ADMIN_PASSWORD=password`.
  - Configure `phpunit.xml` with `DB_CONNECTION=sqlite` and `DB_DATABASE=:memory:`.

- [ ] **Step 3: Write the failing smoke test in `tests/Feature/HealthTest.php`**

```php
public function test_application_boots_and_serves_inertia_root(): void
{
    $response = $this->get('/up');
    $response->assertOk();
}
```

- [ ] **Step 4: Run tests and Vite build to verify baseline**

Run:
- `C:\xampp\php\php.exe artisan test tests/Feature/HealthTest.php` — Expected: PASS
- `npm run build` — Expected: exit code 0, `public/build/manifest.json` generated
- `npx vitest run --passWithNoTests` — Expected: exit code 0

- [ ] **Step 5: Commit**

```bash
git add -A
git commit -m "chore: scaffold Laravel 12, Inertia, Vue 3, Vite, and migrate image assets"
```

---

### Task 2: MySQL/MariaDB Schema Migrations, Eloquent Models & Repository Seeders

**Files:**
- Create:
  - `database/migrations/2026_12_02_000001_add_is_admin_to_users_table.php`
  - `database/migrations/2026_12_02_000002_create_scent_notes_table.php`
  - `database/migrations/2026_12_02_000003_create_perfumes_table.php`
  - `database/migrations/2026_12_02_000004_create_perfume_scent_note_table.php`
  - `database/migrations/2026_12_02_000005_create_perfume_variants_table.php`
  - `database/migrations/2026_12_02_000006_create_customers_table.php`
  - `database/migrations/2026_12_02_000007_create_orders_table.php`
  - `database/migrations/2026_12_02_000008_create_order_items_table.php`
  - `app/Support/CatalogData.php`
  - `app/Models/{ScentNote,Perfume,PerfumeVariant,Customer,Order,OrderItem}.php`
  - `database/seeders/{ScentNoteSeeder,CatalogSeeder,AdminUserSeeder,DemoOrderSeeder}.php`
- Modify: `app/Models/User.php`, `database/seeders/DatabaseSeeder.php`, default `users` migration (ensure `email` is `string('email', 191)->unique()` for MariaDB 10.4)
- Test: `tests/Feature/CatalogSeederTest.php`

**Interfaces:**
- Produces:
  - `Perfume::scopeActive($query)` (`where('is_active', true)` — combined automatically with `SoftDeletes`), relationships `scentNotes()`, `variants()`, `orderItems()`.
  - `PerfumeVariant`: relationships `perfume()`, casts `price`, `unit_cost` as `decimal:2`, `stock_qty` as `integer`.
  - `Order`: constants `STATUSES = ['pending', 'paid', 'processing', 'shipped', 'delivered', 'cancelled']`, `PAYMENT_METHODS = ['QRPh', 'Credit or debit card', 'Cash on delivery']`, relationships `customer()`, `items()`.
  - `CatalogData::scentNotes(): array`, `CatalogData::perfumes(): array`, `CatalogData::defaultVariants(): array` (`10ml` => `[129.00, 58.00]`, `30ml` => `[279.00, 125.00]`, `50ml` => `[379.00, 170.00]`), `CatalogData::regions(): array` (17 PH regions).

- [ ] **Step 1: Write the failing test in `tests/Feature/CatalogSeederTest.php`**

```php
public function test_catalog_seeder_populates_exact_repository_catalog_idempotently(): void
{
    $this->seed(\Database\Seeders\DatabaseSeeder::class);
    $this->seed(\Database\Seeders\DatabaseSeeder::class);

    $this->assertDatabaseCount('scent_notes', 15);
    $this->assertDatabaseCount('perfumes', 82);
    $this->assertDatabaseCount('perfume_variants', 246);
    $this->assertSame(26, \App\Models\Perfume::where('gender', 'him')->count());
    $this->assertSame(33, \App\Models\Perfume::where('gender', 'her')->count());
    $this->assertSame(23, \App\Models\Perfume::where('gender', 'all')->count());
    $this->assertSame(9, \App\Models\Perfume::where('is_best_seller', true)->count());
    $this->assertSame(6, \App\Models\Perfume::where('is_new_arrival', true)->count());
    $this->assertDatabaseHas('users', ['email' => 'admin@fragrancelab.ph', 'is_admin' => true]);
}

public function test_demo_order_seeder_creates_orders_across_regions_and_statuses(): void
{
    $this->seed(\Database\Seeders\DatabaseSeeder::class);
    $this->seed(\Database\Seeders\DemoOrderSeeder::class);

    $this->assertGreaterThanOrEqual(25, \App\Models\Order::count());
    $this->assertGreaterThan(0, \App\Models\OrderItem::count());
    $this->assertGreaterThanOrEqual(5, \App\Models\Order::distinct('shipping_region')->count('shipping_region'));
}
```

- [ ] **Step 2: Run test to verify it fails**

Run: `C:\xampp\php\php.exe artisan test tests/Feature/CatalogSeederTest.php`  
Expected: FAIL (missing tables/models/seeders).

- [ ] **Step 3: Create the 8 MariaDB-10.4–compatible migrations matching Spec Section 5.1**

Ensure `string(..., 191)` on indexed `email` columns, `DECIMAL(10, 2)` on all money columns, `softDeletes()` on `perfumes`, composite primary key on `perfume_scent_note`, unique `(perfume_id, size_label)` on `perfume_variants`, `nullOnDelete()` on `order_items.perfume_id` and `order_items.perfume_variant_id`, and `cascadeOnDelete()` on `order_items.order_id`.

- [ ] **Step 4: Create `app/Support/CatalogData.php`, Eloquent models, and seeders (`ScentNoteSeeder`, `CatalogSeeder`, `AdminUserSeeder`, `DemoOrderSeeder`)**

Extract all 15 scent notes, 82 perfumes (exact names, `inspired_by`, scent note arrays, `best`/`new` flags, `/images/*.webp` paths), and 17 Philippine regions with cities verbatim from `script.js`. Wire `DatabaseSeeder` to call `AdminUserSeeder`, `ScentNoteSeeder`, and `CatalogSeeder` (keeping `DemoOrderSeeder` standalone and optional).

- [ ] **Step 5: Run tests to verify they pass**

Run: `C:\xampp\php\php.exe artisan test tests/Feature/CatalogSeederTest.php`  
Expected: PASS (2 tests passing).

- [ ] **Step 6: Commit**

```bash
git add app/ database/ tests/Feature/CatalogSeederTest.php
git commit -m "feat: add MySQL schema migrations, Eloquent models, and catalog seeders"
```

---

### Task 3: Storefront Backend — Catalog, Filters, Live Search & Cart Hydration

**Files:**
- Create: `app/Http/Controllers/StorefrontController.php`
- Modify: `routes/web.php`, `app/Http/Middleware/HandleInertiaRequests.php`
- Test: `tests/Feature/StorefrontTest.php`

**Interfaces:**
- Consumes: `Perfume`, `ScentNote`, `PerfumeVariant`, `CatalogData::regions()`.
- Produces:
  - `GET /` (`storefront.home`) -> Inertia `Storefront/Home` with props: `slides`, `bestSellers`, `newArrivals`, `scentNotes` (with `active_perfumes_count`), `shippingConfig`.
  - `GET /shop` (`storefront.shop`) -> Inertia `Storefront/Shop` with props: `perfumes` (each includes `id`, `name`, `slug`, `gender`, `inspired_by`, `image_path`, `is_best_seller`, `is_new_arrival`, `scent_notes`, `variants`), `filters` (`col`, `g`, `note`, `q`, `sort`), `scentNotes`.
  - `GET /api/search?q=` (`storefront.search`) -> JSON array of up to 5 active perfumes `{ id, name, slug, min_price }`.
  - `GET /cart` (`storefront.cart`) -> Inertia `Storefront/Cart` with props: `catalogIndex` (active perfumes + variants keyed/indexed for hydrating client `localStorage` cart items), `shippingConfig`.
  - `GET /about` (`storefront.about`) -> Inertia `Storefront/About`.

- [ ] **Step 1: Write the failing tests in `tests/Feature/StorefrontTest.php`**

```php
public function test_home_displays_best_sellers_new_arrivals_and_live_scent_note_counts(): void
{
    $this->seed();
    $this->get('/')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('Storefront/Home')
            ->has('bestSellers', 9)
            ->has('newArrivals', 6)
            ->has('scentNotes', 15)
        );
}

public function test_shop_filters_by_gender_note_collection_search_and_excludes_inactive_or_deleted(): void
{
    $this->seed();
    $hidden = \App\Models\Perfume::where('name', 'Savage Man')->firstOrFail();
    $hidden->update(['is_active' => false]);
    \App\Models\Perfume::where('name', 'Eroic')->firstOrFail()->delete();

    $this->get('/shop?g=him')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('Storefront/Shop')
            ->has('perfumes', 24)
        );

    $this->get('/shop?note=Vanilla&q=Black')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->has('perfumes', 1)
            ->where('perfumes.0.name', 'Black Vanilla')
        );
}

public function test_search_api_returns_top_five_active_matches(): void
{
    $this->seed();
    $this->getJson('/api/search?q=floral')
        ->assertOk()
        ->assertJsonCount(5)
        ->assertJsonStructure([['id', 'name', 'slug', 'min_price']]);
}
```

- [ ] **Step 2: Run test to verify it fails**

Run: `C:\xampp\php\php.exe artisan test tests/Feature/StorefrontTest.php`  
Expected: FAIL (404 / controller missing).

- [ ] **Step 3: Implement `StorefrontController`, update `HandleInertiaRequests` (sharing `navScentNotes` with active counts), and register routes in `routes/web.php`**

Filter `Perfume::active()` (which automatically excludes `deleted_at !== null` and `is_active === false`). Sort `low`/`high` by the perfume's default `50ml` variant price (falling back to `min(price)`). Add minimal placeholder Vue page stubs only if Inertia testing asserts page existence, or disable `inertia.testing.ensure_pages_exist` until Task 7 (keep `ensure_pages_exist => false` in `config/inertia.php` during backend TDD, then re-enable `true` in Task 7!).

- [ ] **Step 4: Run tests to verify they pass**

Run: `C:\xampp\php\php.exe artisan test tests/Feature/StorefrontTest.php`  
Expected: PASS.

- [ ] **Step 5: Commit**

```bash
git add app/Http/ config/ routes/web.php tests/Feature/StorefrontTest.php
git commit -m "feat: add MySQL-backed storefront catalog, filtering, and search endpoints"
```

---

### Task 4: Checkout & Order Persistence Service (Server-Enforced Totals, Stock Locking, Confirmation Privacy)

**Files:**
- Create:
  - `app/Support/PricingRules.php`
  - `app/Services/CheckoutService.php`
  - `app/Http/Requests/CheckoutRequest.php`
  - `app/Http/Controllers/CheckoutController.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/CheckoutTest.php`

**Interfaces:**
- Consumes: `Perfume`, `PerfumeVariant`, `Customer`, `Order`, `OrderItem`, `CatalogData::regions()`.
- Produces:
  - `PricingRules::calculate(float $subtotal, ?string $discountCode): array` returning `['subtotal', 'discount_code', 'discount_amount', 'shipping_fee', 'total']`.
  - `CheckoutService::placeOrder(array $validated): Order` (transactional with `lockForUpdate()` on `perfume_variants`).
  - `GET /checkout` (`checkout.show`) -> Inertia `Storefront/Checkout` with `regions`, `paymentMethods`, `catalogIndex`, `shippingConfig`.
  - `POST /checkout` (`checkout.store`) -> validates & persists order, stores `order_number` in session `last_confirmed_orders`, redirects to `/orders/{order_number}/confirmation`.
  - `GET /orders/{order:order_number}/confirmation` (`orders.confirmation`) -> Inertia `Storefront/OrderConfirmation` (404 unless `order_number` in session `last_confirmed_orders` or authenticated admin).

- [ ] **Step 1: Write the failing tests in `tests/Feature/CheckoutTest.php`**

Cover all normal flows AND Review Focus #1, #4, #5:
- `test_checkout_saves_customer_order_and_items_and_decrements_stock()` — submits valid order, verifies `customers`, `orders`, `order_items` rows, stock decremented, `FLPH-` order number, and session allows `GET /orders/{order_number}/confirmation` (`200`).
- `test_checkout_applies_trimmed_case_insensitive_flph10_and_exact_1500_free_shipping_boundary()` — tests `" flph10 "` on exact `subtotal = 1500.00` (asserts `discount_amount = 150.00`, `shipping_fee = 0.00`, `total = 1350.00`) AND tests `subtotal = 1499.00` (asserts `shipping_fee = 99.00`).
- `test_checkout_upserts_existing_customer_by_email()` — placing two orders with the same email creates 2 orders and only 1 `customers` row with updated name/phone/default region.
- `test_checkout_rejects_tampered_inactive_deleted_or_oversold_items_with_rollback()` — sends tampered `unit_price: 1`, quantity exceeding `stock_qty`, and a soft-deleted perfume; asserts 422 and zero `orders`/`order_items` written (and for valid items with tampered client `unit_price`, server ignores client price and uses DB variant price).
- `test_checkout_never_stores_credit_card_fields()` — posts `payment_method: 'Credit or debit card'` with demo `cc`/`cvv`; asserts order succeeds and no card number appears in `orders` or `notes`.
- `test_order_confirmation_returns_404_for_unauthorized_session()` — creates an order without adding `order_number` to session and requests `/orders/{order_number}/confirmation` as a guest -> asserts `404`.

- [ ] **Step 2: Run test to verify it fails**

Run: `C:\xampp\php\php.exe artisan test tests/Feature/CheckoutTest.php`  
Expected: FAIL.

- [ ] **Step 3: Implement `PricingRules`, `CheckoutRequest`, `CheckoutService`, `CheckoutController`, and register routes**

In `CheckoutRequest`, validate:
- `email`, `first_name`, `last_name`, `phone` (`regex:/^(\+63|0)9\d{9}$/`), `newsletter_opt_in` (bool)
- `shipping_address`, `shipping_apt` (nullable), `shipping_region` (`Rule::in(array_keys(CatalogData::regions()))`), `shipping_city`, `shipping_postal_code` (`regex:/^\d{4}$/`)
- `payment_method` (`Rule::in(Order::PAYMENT_METHODS)`)
- `billing_same_as_shipping` (bool) + `required_if:billing_same_as_shipping,false` for `billing_address`, `billing_city`, `billing_postal_code` (`regex:/^\d{4}$/`)
- `discount_code` (nullable string max 40)
- `items` (`required|array|min:1`), `items.*.perfume_id` (`required|integer`), `items.*.size_label` (`required|string`), `items.*.quantity` (`required|integer|min:1|max:99`).
Explicitly never read or persist `cc`, `ccname`, `exp`, `cvv` in `CheckoutService`.

- [ ] **Step 4: Run tests to verify they pass**

Run: `C:\xampp\php\php.exe artisan test tests/Feature/CheckoutTest.php`  
Expected: PASS (all 6 tests passing).

- [ ] **Step 5: Commit**

```bash
git add app/ routes/web.php tests/Feature/CheckoutTest.php
git commit -m "feat: implement server-enforced checkout, stock locking, and order confirmation"
```

---

### Task 5: Admin Authentication & Perfume CRUD (Variants, Scent Notes, Image Upload, Soft Deletes)

**Files:**
- Create:
  - `app/Http/Middleware/EnsureUserIsAdmin.php`
  - `app/Http/Controllers/Admin/AuthController.php`
  - `app/Http/Controllers/Admin/DashboardController.php`
  - `app/Http/Controllers/Admin/PerfumeController.php`
  - `app/Http/Requests/Admin/StorePerfumeRequest.php`
  - `app/Http/Requests/Admin/UpdatePerfumeRequest.php`
  - `app/Services/PerfumeService.php`
- Modify: `bootstrap/app.php`, `routes/web.php`
- Test: `tests/Feature/AdminAuthTest.php`, `tests/Feature/AdminPerfumeCrudTest.php`

**Interfaces:**
- Consumes: `User`, `Perfume`, `PerfumeVariant`, `ScentNote`, `Order`.
- Produces:
  - Middleware alias `admin` -> redirects guests to `/admin/login`, returns `403` for authenticated non-admin users.
  - `PerfumeService::create(array $data, ?UploadedFile $image): Perfume`
  - `PerfumeService::update(Perfume $perfume, array $data, ?UploadedFile $image, bool $removeImage = false): Perfume`
  - `PerfumeService::delete(Perfume $perfume): void` (soft delete)
  - Routes: `/admin/login`, `/admin/logout`, `/admin`, `/admin/perfumes` (`index`, `create`, `store`, `edit`, `update`, `destroy`).

- [ ] **Step 1: Write the failing tests in `tests/Feature/AdminAuthTest.php` and `tests/Feature/AdminPerfumeCrudTest.php`**

Cover auth + full CRUD + Review Focus #3:
- `AdminAuthTest`:
  - `test_guest_is_redirected_from_admin_routes_to_admin_login()`
  - `test_non_admin_user_cannot_access_admin_panel_and_gets_403()`
  - `test_admin_can_login_and_logout()`
- `AdminPerfumeCrudTest`:
  - `test_admin_can_create_perfume_with_variants_scent_notes_and_image_upload()` (`Storage::fake('public')`, verifies uploaded image stored under `perfumes/`, variants created, scent notes attached, and newly created perfume immediately appears on `GET /shop`)
  - `test_admin_can_update_perfume_variants_and_scent_notes()`
  - `test_admin_soft_delete_hides_perfume_from_storefront_while_preserving_order_items()` (creates an order with that perfume, soft-deletes perfume, verifies `GET /shop` omits it AND `order_items` row still retains `perfume_name`, `unit_price`, and `line_total`)
  - `test_admin_can_create_perfume_reusing_name_of_soft_deleted_perfume_with_unique_slug()` (soft-deletes `"Royale"`, creates a new `"Royale"`, asserts HTTP 302, both DB rows exist with distinct unique `slug`s, and the new `"Royale"` appears on `GET /shop`).

- [ ] **Step 2: Run tests to verify they fail**

Run: `C:\xampp\php\php.exe artisan test tests/Feature/AdminAuthTest.php tests/Feature/AdminPerfumeCrudTest.php`  
Expected: FAIL.

- [ ] **Step 3: Implement `EnsureUserIsAdmin`, `AuthController`, `DashboardController`, `PerfumeService`, form requests, `PerfumeController`, and routes**

In `PerfumeService`:
- Generate unique slugs across ALL rows (including `withTrashed()`) by appending `-2`, `-3`, etc. if needed.
- Store uploaded images via `$image->store('perfumes', 'public')` and save `image_path` as `/storage/<path>` (plus run `php artisan storage:link` so `/storage/...` serves directly).
- Sync `scent_note_ids` and upsert/sync `variants` (`10ml`/`30ml`/`50ml`) inside `DB::transaction()`.
- In `DashboardController@index`, return `stats` (`active_perfumes`, `low_stock_variants` where `stock_qty <= 10`, `total_orders` excluding `cancelled`, `cancelled_orders`, `gross_revenue` excluding `cancelled`) and `recentOrders` (latest 8 with customer).

- [ ] **Step 4: Run tests to verify they pass**

Run: `C:\xampp\php\php.exe artisan test tests/Feature/AdminAuthTest.php tests/Feature/AdminPerfumeCrudTest.php`  
Expected: PASS.

- [ ] **Step 5: Commit**

```bash
git add app/ bootstrap/app.php routes/web.php tests/Feature/AdminAuthTest.php tests/Feature/AdminPerfumeCrudTest.php
git commit -m "feat: add admin authentication, operational dashboard, and perfume CRUD"
```

---

### Task 6: Admin Order Management & Stock-Safe Status Transitions

**Files:**
- Create:
  - `app/Services/OrderManagementService.php`
  - `app/Http/Requests/Admin/UpdateOrderRequest.php`
  - `app/Http/Controllers/Admin/OrderController.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/AdminOrderManagementTest.php`

**Interfaces:**
- Consumes: `Order`, `OrderItem`, `PerfumeVariant`, `Customer`, `CatalogData::regions()`.
- Produces:
  - `OrderManagementService::update(Order $order, array $data): Order` (transactional stock adjustment on cancel/un-cancel).
  - `OrderManagementService::delete(Order $order): void` (transactional stock restore only if `$order->status !== 'cancelled'`).
  - Routes: `/admin/orders` (`index`), `/admin/orders/{order}` (`show`, `update`, `destroy`).

- [ ] **Step 1: Write the failing tests in `tests/Feature/AdminOrderManagementTest.php`**

Cover CRUD + Review Focus #2 + Dashboard KPIs:
- `test_admin_can_list_filter_and_view_orders()` (filters by `status`, `payment_method`, `region`, and search `q` matching order number or customer email).
- `test_admin_can_update_order_status_shipping_and_notes()`
- `test_cancelling_order_restores_stock_once_and_deleting_cancelled_order_does_not_double_restore()` (starts with variant `stock_qty = 10`, places order of qty 3 -> stock 7; admin cancels -> stock 10; admin updates notes while still cancelled -> stock stays 10; admin deletes cancelled order -> stock stays 10).
- `test_uncancelling_order_rededucts_stock_and_rejects_when_insufficient()` (cancels order -> stock 10; lowers stock to 1; tries to change status from `cancelled` to `processing` -> asserts 422 validation error and status remains `cancelled`; raises stock to 5 -> change to `processing` succeeds and stock becomes 2).
- `test_deleting_non_cancelled_order_restores_stock()`
- `test_admin_dashboard_kpis_exclude_cancelled_orders_and_report_cancelled_count()` (places 2 orders, cancels 1 -> asserts `stats.total_orders === 1`, `stats.cancelled_orders === 1`, and `stats.gross_revenue` equals only the non-cancelled order's total).

- [ ] **Step 2: Run test to verify it fails**

Run: `C:\xampp\php\php.exe artisan test tests/Feature/AdminOrderManagementTest.php`  
Expected: FAIL.

- [ ] **Step 3: Implement `OrderManagementService`, `UpdateOrderRequest`, `OrderController`, and routes**

Lock affected `perfume_variants` rows with `lockForUpdate()` inside `DB::transaction()` whenever transitioning between `cancelled` and non-`cancelled` or deleting a non-`cancelled` order. If a referenced `perfume_variant_id` is null (deleted), skip stock adjustment gracefully without crashing.

- [ ] **Step 4: Run tests to verify they pass**

Run: `C:\xampp\php\php.exe artisan test tests/Feature/AdminOrderManagementTest.php`  
Expected: PASS.

- [ ] **Step 5: Commit**

```bash
git add app/ routes/web.php tests/Feature/AdminOrderManagementTest.php
git commit -m "feat: add admin order management with stock-safe status transitions"
```

---

### Task 7: Vue 3 + Inertia + Tailwind CSS v4 Storefront & Admin UI

**Files:**
- Create:
  - `resources/js/lib/{cart.js,format.js,theme.js,regions.js}`
  - `resources/js/Layouts/{StorefrontLayout.vue,AdminLayout.vue}`
  - `resources/js/Components/{HeroCarousel.vue,PerfumeCard.vue,ToastNotification.vue}`
  - `resources/js/Pages/Storefront/{Home.vue,Shop.vue,Cart.vue,Checkout.vue,OrderConfirmation.vue,About.vue}`
  - `resources/js/Pages/Admin/{Login.vue,Dashboard.vue,Perfumes/Index.vue,Perfumes/Form.vue,Orders/Index.vue,Orders/Show.vue}`
  - `resources/js/lib/__tests__/cart.test.js`
- Modify: `resources/css/app.css`, `resources/js/app.js`, `config/inertia.php` (set `testing.ensure_pages_exist => true`)
- Remove: legacy static `index.html`, `script.js`, `style.css` (and root `images/` duplicate now that `public/images/` is the canonical asset directory)

**Interfaces:**
- Consumes: All Inertia props from Tasks 3–6 (`StorefrontController`, `CheckoutController`, `Admin\*Controller`) and `GET /api/search`.
- Produces:
  - `cart.js`: `useCart()` composable (`addItem(perfumeId, size)`, `increment(key)`, `decrement(key)`, `remove(key)`, `clear()`, `hydrateItems(catalogIndex)`, `computeSummary(items, discountCode)`).
  - Complete Storefront UI (matching original FragrancelabPH layout, typography, colors, light/dark toggle, categories mega-menu, live search suggestions, hero slider, size selector, checkout form with card/billing toggles and `FLPH10` code, plus a discreet `Admin` link in the footer).
  - Complete Admin UI sharing the same light/dark design tokens (`Dashboard`, `Perfumes/Index`, `Perfumes/Form` with variant editor + scent-note pills + image preview/upload, `Orders/Index`, `Orders/Show`, `Login`).

- [ ] **Step 1: Write the failing Vitest unit tests in `resources/js/lib/__tests__/cart.test.js`**

```js
import { describe, it, expect, beforeEach } from 'vitest';
import { computeSummary, parseCartKey, makeCartKey } from '../cart';

describe('cart pricing helpers', () => {
  it('applies FLPH10 case-insensitively with whitespace and respects exact 1500 free shipping threshold', () => {
    const items = [{ price: 375, quantity: 4 }]; // subtotal 1500
    const res = computeSummary(items, ' flph10 ');
    expect(res.subtotal).toBe(1500);
    expect(res.discountAmount).toBe(150);
    expect(res.shippingFee).toBe(0);
    expect(res.total).toBe(1350);
  });

  it('charges 99 shipping when subtotal is 1499', () => {
    const res = computeSummary([{ price: 1499, quantity: 1 }], '');
    expect(res.shippingFee).toBe(99);
    expect(res.total).toBe(1598);
  });

  it('parses legacy cart keys with default 50ml size', () => {
    expect(parseCartKey('12')).toEqual({ perfumeId: 12, size: '50ml' });
    expect(parseCartKey(makeCartKey(12, '30ml'))).toEqual({ perfumeId: 12, size: '30ml' });
  });
});
```

- [ ] **Step 2: Run Vitest to verify it fails**

Run: `npx vitest run`  
Expected: FAIL (`../cart` not found).

- [ ] **Step 3: Implement `resources/js/lib/*`, Tailwind CSS v4 tokens/animations in `resources/css/app.css`, Layouts, Components, Storefront Pages, and Admin Pages**

Style all Storefront and Admin components using Tailwind CSS v4 utility classes backed by the `FragrancelabPH` `@theme` tokens and `[data-theme="dark"]` dark-mode variant (elevating typography, spacing, responsive grids, hover states, status badges, and form polish across mobile and desktop). Ensure:
- `Perfumes/Form.vue` uses Inertia `router.post` with `_method: 'put'` and `forceFormData: true` on edit so multipart file uploads work cleanly in Laravel/PHP.
- `Checkout.vue` submits only customer, delivery, billing, `payment_method`, `discount_code`, and `items` (never sending `cc`/`ccname`/`exp`/`cvv` to the server) and clears the client cart on successful redirect to `OrderConfirmation.vue`.
- Remove legacy static root `index.html`, `script.js`, `style.css`, and duplicate root `images/` folder once fully ported, and set `config/inertia.php` `testing.ensure_pages_exist => true`.

- [ ] **Step 4: Run Vitest, Vite production build, and full PHPUnit suite**

Run:
- `npx vitest run` — Expected: PASS
- `npm run build` — Expected: exit code 0
- `C:\xampp\php\php.exe artisan test` — Expected: ALL PASS (now with `ensure_pages_exist => true` verifying every Inertia component path resolves to a real `.vue` file!)

- [ ] **Step 5: Commit**

```bash
git add -A
git commit -m "feat: build Vue 3 + Inertia storefront and admin UI preserving FragrancelabPH design"
```

---

### Task 8: Power BI SQL Views, MariaDB Live Verification & Analyst Handoff Docs

**Files:**
- Create:
  - `database/sql/bi_views.sql`
  - `app/Console/Commands/InstallBiViewsCommand.php`
  - `docs/database-handoff.md`
  - `tests/Feature/BiViewsTest.php`
- Modify: `README.md`

**Interfaces:**
- Consumes: `orders`, `order_items`, `perfumes`, `perfume_variants`, `scent_notes`, `perfume_scent_note`, `customers`.
- Produces:
  - `php artisan bi:install-views` command installing `vw_bi_sales_fact`, `vw_bi_products_dim`, `vw_bi_customers_dim`.
  - `docs/database-handoff.md` documenting every table/column, BI view formulas, Power BI ODBC/MySQL setup steps, and where to update Eloquent model mappings if the data analyst renames tables/columns.

- [ ] **Step 1: Write the failing test in `tests/Feature/BiViewsTest.php`**

```php
public function test_bi_views_install_and_compute_reconciled_sales_profit_and_customer_metrics(): void
{
    // Seed catalog, create 1 paid order (2 line items + FLPH10 discount) and 1 cancelled order for the same customer.
    // Run `artisan('bi:install-views')->assertExitCode(0)`.
    // Assert `vw_bi_sales_fact` returns rows for BOTH orders with `is_cancelled` = 0 and 1,
    // SUM(net_line_revenue) for non-cancelled order equals (order.total - order.shipping_fee),
    // and `estimated_profit` equals `net_line_revenue - line_cost`.
    // Assert `vw_bi_customers_dim` excludes the cancelled order from `order_count` (1) and `lifetime_spend`.
    // Assert `vw_bi_products_dim` exposes aggregated scent notes, min_price, max_price, total_stock, and deleted_at.
}
```

- [ ] **Step 2: Run test to verify it fails**

Run: `C:\xampp\php\php.exe artisan test tests/Feature/BiViewsTest.php`  
Expected: FAIL (`bi:install-views` command not defined).

- [ ] **Step 3: Create `database/sql/bi_views.sql`, `InstallBiViewsCommand`, `docs/database-handoff.md`, and update `README.md`**

Ensure `database/sql/bi_views.sql` uses standard SQL (`DROP VIEW IF EXISTS ...; CREATE VIEW ...;`) compatible with both **MariaDB 10.4** and **SQLite** (e.g., `GROUP_CONCAT(sn.name)` works identically in both MariaDB 10.4 and SQLite; `CASE WHEN o.status = 'cancelled' THEN 1 ELSE 0 END AS is_cancelled`; `ROUND(CASE WHEN o.subtotal > 0 THEN o.discount_amount * (oi.line_total / o.subtotal) ELSE 0 END, 2) AS allocated_discount`). In `vw_bi_products_dim`, compute `scent_notes` and variant aggregates (`min_price`, `max_price`, `total_stock`) in separate subqueries (never a flat double-join of `perfume_scent_note` and `perfume_variants`) so `total_stock` is never multiplied by scent-note count.

- [ ] **Step 4: Run full verification suite (PHPUnit, Vitest, Vite build, and MariaDB check if XAMPP MySQL is reachable)**

Run:
- `C:\xampp\php\php.exe artisan test` — Expected: ALL PASS
- `npx vitest run` — Expected: ALL PASS
- `npm run build` — Expected: exit code 0
- Verify `php artisan storage:link` exists and (if XAMPP MariaDB is running) test `migrate:fresh --seed` + `bi:install-views` against `fragrancelab_ph`.

- [ ] **Step 5: Commit**

```bash
git add database/sql/bi_views.sql app/Console/Commands/InstallBiViewsCommand.php docs/database-handoff.md README.md tests/Feature/BiViewsTest.php
git commit -m "feat: add Power BI SQL views, install command, and data analyst handoff docs"
```
