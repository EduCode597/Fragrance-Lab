# FragrancelabPH — Database & Power BI Handoff Guide

This document is for the data analyst connecting **Power BI** to the `fragrancelab_ph` MySQL/MariaDB database and adapting the Laravel application if final table or column names change.

---

## 1. Connecting Power BI to XAMPP MySQL / MariaDB

1. Start **MySQL** in XAMPP Control Panel (`127.0.0.1:3306`, database `fragrancelab_ph`).
2. Run migrations, seeders, and install BI views:
   ```powershell
   C:\xampp\php\php.exe artisan migrate --seed
   C:\xampp\php\php.exe artisan db:seed --class=DemoOrderSeeder
   C:\xampp\php\php.exe artisan bi:install-views
   ```
3. In **Power BI Desktop**, choose **Get Data → MySQL database** (or **ODBC** with MariaDB/MySQL ODBC Driver):
   - **Server:** `127.0.0.1:3306`
   - **Database:** `fragrancelab_ph`
4. Import either the normalized base tables (`perfumes`, `perfume_variants`, `scent_notes`, `perfume_scent_note`, `customers`, `orders`, `order_items`) **and/or** the ready-to-model BI views:
   - `vw_bi_sales_fact`
   - `vw_bi_products_dim`
   - `vw_bi_customers_dim`

---

## 2. BI View Definitions & Accounting Semantics

### `vw_bi_sales_fact` (Line-Item Fact Table)
- **Grain:** 1 row per `order_items` row.
- **Cancelled orders:** **Retained** with `order_status` and `is_cancelled` (`1` = cancelled, `0` = active) so Power BI can compute **Cancellation Rate %** while filtering `is_cancelled = 0` for Net Sales.
- **Discount allocation (`FLPH10`):** Order-level `orders.discount_amount` is allocated proportionally across line items:
  ```sql
  allocated_discount = ROUND(CASE WHEN o.subtotal > 0 THEN o.discount_amount * (oi.line_total / o.subtotal) ELSE 0 END, 2)
  net_line_revenue   = gross_line_total - allocated_discount
  line_cost          = COALESCE(unit_cost, 0) * quantity
  estimated_profit   = net_line_revenue - line_cost
  ```
- **Reconciliation:** `SUM(net_line_revenue)` for an order equals `orders.total - orders.shipping_fee`.

### `vw_bi_products_dim` (Product Dimension)
- Includes soft-deleted perfumes (`deleted_at IS NOT NULL`) so historical sales never orphan in Power BI star schemas.
- Aggregates `scent_notes` (`GROUP_CONCAT`) and `min_price`, `max_price`, `total_stock` in independent subqueries so stock is never multiplied by scent-note count.

### `vw_bi_customers_dim` (Customer Dimension)
- Aggregates `order_count`, `lifetime_spend`, `first_order_at`, and `last_order_at` over **non-cancelled** orders only (`status <> 'cancelled'`).

---

## 3. Adapting Laravel If the Final Analyst Schema Changes

All table/column knowledge is centralized so adjustments are isolated:

| If the analyst renames… | Where to update in Laravel |
|---|---|
| Table name | `protected $table = '...';` in `app/Models/{Perfume,PerfumeVariant,ScentNote,Customer,Order,OrderItem}.php` and `database/migrations/*` |
| Column names | `$fillable` / `$casts` in the corresponding `app/Models/*.php`, plus `CheckoutService`, `PerfumeService`, `OrderManagementService`, and `database/sql/bi_views.sql` |
| Perfume sizes or default prices | `app/Support/CatalogData.php` (`defaultVariants()`) and `app/Models/PerfumeVariant.php` (`SIZES`) |
| Shipping fee / discount rules | `app/Support/PricingRules.php` |
| Order statuses / payment methods | `app/Models/Order.php` (`STATUSES`, `PAYMENT_METHODS`) |
