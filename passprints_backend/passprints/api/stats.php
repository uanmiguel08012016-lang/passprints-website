<?php
// api/stats.php — GET dashboard summary
// Optional: ?month=2026-01  (defaults to current month)

require_once '../config/db.php';
requireAuth();

$db    = getDB();
$month = trim($_GET['month'] ?? date('Y-m'));

$stmt = $db->prepare("
    SELECT
        COALESCE(SUM(CASE WHEN status='paid'   THEN total ELSE 0 END), 0) AS paid_revenue,
        COALESCE(SUM(CASE WHEN status='unpaid' THEN total ELSE 0 END), 0) AS unpaid_total,
        COALESCE(SUM(total), 0)                                            AS gross_revenue,
        COUNT(*)                                                           AS total_orders,
        COUNT(CASE WHEN status='unpaid' THEN 1 END)                        AS unpaid_orders,
        COALESCE(SUM(qty), 0)                                              AS total_meters
    FROM orders
    WHERE DATE_FORMAT(order_date, '%Y-%m') = ?
");
$stmt->execute([$month]);
$summary = $stmt->fetch();

// Top 5 clients this month
$top = $db->prepare("
    SELECT c.name, c.color,
           COALESCE(SUM(o.total), 0)                                          AS revenue,
           COALESCE(SUM(CASE WHEN o.status='unpaid' THEN o.total ELSE 0 END), 0) AS unpaid
    FROM   orders o
    JOIN   clients c ON c.id = o.client_id
    WHERE  DATE_FORMAT(o.order_date, '%Y-%m') = ?
    GROUP  BY c.id
    ORDER  BY revenue DESC
    LIMIT  5
");
$top->execute([$month]);
$summary['top_clients'] = $top->fetchAll();

// Available months for filter dropdowns
$months = $db->query("
    SELECT DISTINCT DATE_FORMAT(order_date, '%Y-%m') AS month
    FROM   orders
    ORDER  BY month DESC
")->fetchAll(PDO::FETCH_COLUMN);
$summary['available_months'] = $months;

respond($summary);
