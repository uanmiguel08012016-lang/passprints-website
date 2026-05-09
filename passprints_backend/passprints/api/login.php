<?php
// api/login.php — POST { username, password } → { token, user }
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') respond(['error' => 'Method not allowed'], 405);

$body = getBody();
$username = trim($body['username'] ?? '');
$password = $body['password'] ?? '';

if (!$username || !$password) respond(['error' => 'Username and password required'], 400);

$db = getDB();
$stmt = $db->prepare('SELECT * FROM users WHERE username = ?');
$stmt->execute([$username]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    respond(['error' => 'Invalid username or password'], 401);
}

$_SESSION['user_id']   = $user['id'];
$_SESSION['user_name'] = $user['full_name'] ?? $user['username'];

respond([
    'success'   => true,
    'user_id'   => $user['id'],
    'full_name' => $user['full_name'],
    'username'  => $user['username'],
]);
