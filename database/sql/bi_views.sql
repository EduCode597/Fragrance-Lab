-- FragrancelabPH Read-Only Business Intelligence Views
-- Compatible with MariaDB 10.4+, MySQL 8+, and SQLite 3.x

DROP VIEW IF EXISTS vw_bi_sales_fact;
CREATE VIEW vw_bi_sales_fact AS
SELECT
    oi.id AS order_item_id,
    o.id AS order_id,
    o.order_number,
    o.status AS order_status,
    CASE WHEN o.status = 'cancelled' THEN 1 ELSE 0 END AS is_cancelled,
    o.placed_at,
    o.customer_id,
    o.shipping_region,
    o.shipping_city,
    o.payment_method,
    o.discount_code,
    oi.perfume_id,
    oi.perfume_name,
    oi.gender,
    oi.size_label,
    oi.quantity,
    oi.unit_price,
    COALESCE(oi.unit_cost, 0) AS unit_cost,
    oi.line_total AS gross_line_total,
    ROUND(
        CASE
            WHEN o.subtotal > 0 THEN o.discount_amount * (oi.line_total * 1.0 / o.subtotal)
            ELSE 0
        END,
        2
    ) AS allocated_discount,
    ROUND(
        oi.line_total - ROUND(
            CASE
                WHEN o.subtotal > 0 THEN o.discount_amount * (oi.line_total * 1.0 / o.subtotal)
                ELSE 0
            END,
            2
        ),
        2
    ) AS net_line_revenue,
    ROUND(COALESCE(oi.unit_cost, 0) * oi.quantity, 2) AS line_cost,
    ROUND(
        (
            oi.line_total - ROUND(
                CASE
                    WHEN o.subtotal > 0 THEN o.discount_amount * (oi.line_total * 1.0 / o.subtotal)
                    ELSE 0
                END,
                2
            )
        ) - (COALESCE(oi.unit_cost, 0) * oi.quantity),
        2
    ) AS estimated_profit
FROM order_items oi
INNER JOIN orders o ON o.id = oi.order_id;

DROP VIEW IF EXISTS vw_bi_products_dim;
CREATE VIEW vw_bi_products_dim AS
SELECT
    p.id AS perfume_id,
    p.name,
    p.slug,
    p.gender,
    p.inspired_by,
    p.is_best_seller,
    p.is_new_arrival,
    p.is_active,
    p.deleted_at,
    (
        SELECT GROUP_CONCAT(sn.name)
        FROM perfume_scent_note psn
        INNER JOIN scent_notes sn ON sn.id = psn.scent_note_id
        WHERE psn.perfume_id = p.id
    ) AS scent_notes,
    (
        SELECT MIN(pv.price)
        FROM perfume_variants pv
        WHERE pv.perfume_id = p.id
    ) AS min_price,
    (
        SELECT MAX(pv.price)
        FROM perfume_variants pv
        WHERE pv.perfume_id = p.id
    ) AS max_price,
    COALESCE(
        (
            SELECT SUM(pv.stock_qty)
            FROM perfume_variants pv
            WHERE pv.perfume_id = p.id
        ),
        0
    ) AS total_stock
FROM perfumes p;

DROP VIEW IF EXISTS vw_bi_customers_dim;
CREATE VIEW vw_bi_customers_dim AS
SELECT
    c.id AS customer_id,
    c.email,
    c.first_name,
    c.last_name,
    c.phone,
    c.newsletter_opt_in,
    c.default_region,
    c.default_city,
    COUNT(o.id) AS order_count,
    COALESCE(SUM(o.total), 0) AS lifetime_spend,
    MIN(o.placed_at) AS first_order_at,
    MAX(o.placed_at) AS last_order_at
FROM customers c
LEFT JOIN orders o
    ON o.customer_id = c.id
    AND o.status <> 'cancelled'
GROUP BY
    c.id,
    c.email,
    c.first_name,
    c.last_name,
    c.phone,
    c.newsletter_opt_in,
    c.default_region,
    c.default_city;
