<?php
// api/orders.php
// GET    → list orders (with filters: ?status=paid|unpaid, ?month=2026-01, ?client_id=5)
// POST   → create order   { client_id, order_date, qty, rate, status, notes }
// PUT    → update order   { id, status } or full update
// DELETE → delete order   ?id=123

require_once '../config/db.php';
requireAuth();

$db     = getDB();
$method = $_SERVER['REQUEST_METHOD'];

// ── GET ─────────────────────────────────────────────────────────────────────
if ($method === 'GET') {
    $where  = [];
    $params = [];

    if (!empty($_GET['status'])) {
        $where[]  = 'o.status = ?';
        $params[] = $_GET['status'];
    }
    if (!empty($_GET['month'])) {        // e.g. 2026-01
        $where[]  = "DATE_FORMAT(o.order_date, '%Y-%m') = ?";
        $params[] = $_GET['month'];
    }
    if (!empty($_GET['client_id'])) {
        $where[]  = 'o.client_id = ?';
        $params[] = (int) $_GET['client_id'];
    }

    $sql = "
        SELECT o.id, o.order_date, o.qty, o.rate, o.total, o.status, o.notes,
               c.id AS client_id, c.name AS client_name, c.color
        FROM   orders o
        JOIN   clients c ON c.id = o.client_id
    ";
    if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
    $sql .= ' ORDER BY o.order_date DESC, o.id DESC';

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    respond($stmt->fetchAll());
}

// ── POST ─────────────────────────────────────────────────────────────────────
if ($method === 'POST') {
    $body = getBody();

    $client_id  = (int)   ($body['client_id']  ?? 0);
    $order_date = trim(    $body['order_date']  ?? date('Y-m-d'));
    $qty        = (float) ($body['qty']         ?? 0);
    $rate       = (float) ($body['rate']        ?? 0);
    $status     =          $body['status']      ?? 'unpaid';
    $notes      = trim(    $body['notes']       ?? '');

    if (!$client_id || $qty <= 0 || $rate <= 0) {
        respond(['error' => 'client_id, qty, and rate are required'], 400);
    }
    if (!in_array($status, ['paid', 'unpaid'])) $status = 'unpaid';

    $stmt = $db->prepare('
        INSERT INTO orders (client_id, order_date, qty, rate, status, notes)
        VALUES (?, ?, ?, ?, ?, ?)
    ');
    $stmt->execute([$client_id, $order_date, $qty, $rate, $status, $notes]);
    $newId = $db->lastInsertId();

    // Return the newly created row with client info
    $row = $db->prepare('
        SELECT o.*, c.name AS client_name, c.color
        FROM   orders o JOIN clients c ON c.id = o.client_id
        WHERE  o.id = ?
    ');
    $row->execute([$newId]);
    respond($row->fetch(), 201);
}

// ── PUT ─────────────────────────────────────────────────────────────────────
if ($method === 'PUT') {
    $body = getBody();
    $id   = (int) ($body['id'] ?? 0);
    if (!$id) respond(['error' => 'id required'], 400);

    // Allowed fields to update
    $fields = [];
    $params = [];

    if (isset($body['status'])) {
        if (!in_array($body['status'], ['paid', 'unpaid'])) respond(['error' => 'Invalid status'], 400);
        $fields[] = 'status = ?';
        $params[] = $body['status'];
    }
    if (isset($body['qty']))        { $fields[] = 'qty = ?';        $params[] = (float) $body['qty']; }
    if (isset($body['rate']))       { $fields[] = 'rate = ?';       $params[] = (float) $body['rate']; }
    if (isset($body['order_date'])) { $fields[] = 'order_date = ?'; $params[] = $body['order_date']; }
    if (isset($body['notes']))      { $fields[] = 'notes = ?';      $params[] = trim($body['notes']); }

    if (!$fields) respond(['error' => 'Nothing to update'], 400);

    $params[] = $id;
    $db->prepare('UPDATE orders SET ' . implode(', ', $fields) . ' WHERE id = ?')
       ->execute($params);

    $row = $db->prepare('
        SELECT o.*, c.name AS client_name, c.color
        FROM   orders o JOIN clients c ON c.id = o.client_id
        WHERE  o.id = ?
    ');
    $row->execute([$id]);
    respond($row->fetch());
}

// ── DELETE ───────────────────────────────────────────────────────────────────
if ($method === 'DELETE') {
    $id = (int) ($_GET['id'] ?? 0);
    if (!$id) respond(['error' => 'id required'], 400);
    $db->prepare('DELETE FROM orders WHERE id = ?')->execute([$id]);
    respond(['success' => true, 'deleted_id' => $id]);
}

respond(['error' => 'Method not allowed'], 405);
