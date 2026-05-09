<?php
// api/clients.php
// GET    → list all clients with totals
// GET    ?id=5 → single client + their orders
// POST   → create client { name, phone, notes, color }
// PUT    → update client { id, name, phone, notes, color }
// DELETE → delete client ?id=5

require_once '../config/db.php';
requireAuth();

$db     = getDB();
$method = $_SERVER['REQUEST_METHOD'];

// ── GET ─────────────────────────────────────────────────────────────────────
if ($method === 'GET') {

    // Single client with orders
    if (!empty($_GET['id'])) {
        $id = (int) $_GET['id'];
        $client = $db->prepare('SELECT * FROM clients WHERE id = ?');
        $client->execute([$id]);
        $c = $client->fetch();
        if (!$c) respond(['error' => 'Client not found'], 404);

        $orders = $db->prepare('
            SELECT * FROM orders WHERE client_id = ? ORDER BY order_date DESC
        ');
        $orders->execute([$id]);
        $c['orders'] = $orders->fetchAll();
        respond($c);
    }

    // All clients with aggregated stats
    $stmt = $db->query("
        SELECT
            c.id, c.name, c.phone, c.notes, c.color, c.created_at,
            COUNT(o.id)                                   AS order_count,
            COALESCE(SUM(o.total), 0)                     AS total_revenue,
            COALESCE(SUM(CASE WHEN o.status='unpaid' THEN o.total ELSE 0 END), 0) AS unpaid_amount,
            MAX(o.order_date)                             AS last_order_date
        FROM clients c
        LEFT JOIN orders o ON o.client_id = c.id
        GROUP BY c.id
        ORDER BY total_revenue DESC
    ");
    respond($stmt->fetchAll());
}

// ── POST ─────────────────────────────────────────────────────────────────────
if ($method === 'POST') {
    $body  = getBody();
    $name  = trim($body['name']  ?? '');
    $phone = trim($body['phone'] ?? '');
    $notes = trim($body['notes'] ?? '');
    $color = trim($body['color'] ?? '#007AFF');

    if (!$name) respond(['error' => 'name is required'], 400);

    // Check duplicate
    $dup = $db->prepare('SELECT id FROM clients WHERE name = ?');
    $dup->execute([$name]);
    if ($dup->fetch()) respond(['error' => 'Client with this name already exists'], 409);

    $stmt = $db->prepare('
        INSERT INTO clients (name, phone, notes, color) VALUES (?, ?, ?, ?)
    ');
    $stmt->execute([$name, $phone, $notes, $color]);
    $newId = $db->lastInsertId();

    $row = $db->prepare('SELECT * FROM clients WHERE id = ?');
    $row->execute([$newId]);
    respond($row->fetch(), 201);
}

// ── PUT ─────────────────────────────────────────────────────────────────────
if ($method === 'PUT') {
    $body = getBody();
    $id   = (int) ($body['id'] ?? 0);
    if (!$id) respond(['error' => 'id required'], 400);

    $fields = [];
    $params = [];

    if (isset($body['name']))  { $fields[] = 'name = ?';  $params[] = trim($body['name']); }
    if (isset($body['phone'])) { $fields[] = 'phone = ?'; $params[] = trim($body['phone']); }
    if (isset($body['notes'])) { $fields[] = 'notes = ?'; $params[] = trim($body['notes']); }
    if (isset($body['color'])) { $fields[] = 'color = ?'; $params[] = trim($body['color']); }

    if (!$fields) respond(['error' => 'Nothing to update'], 400);
    $params[] = $id;

    $db->prepare('UPDATE clients SET ' . implode(', ', $fields) . ' WHERE id = ?')
       ->execute($params);

    $row = $db->prepare('SELECT * FROM clients WHERE id = ?');
    $row->execute([$id]);
    respond($row->fetch());
}

// ── DELETE ───────────────────────────────────────────────────────────────────
if ($method === 'DELETE') {
    $id = (int) ($_GET['id'] ?? 0);
    if (!$id) respond(['error' => 'id required'], 400);
    $db->prepare('DELETE FROM clients WHERE id = ?')->execute([$id]);
    respond(['success' => true, 'deleted_id' => $id]);
}

respond(['error' => 'Method not allowed'], 405);
