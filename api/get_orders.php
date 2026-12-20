<?php
session_start();
header('Content-Type: application/json');
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$stmt = $pdo->prepare('
    SELECT id, total_price, status, created_at
    FROM orders
    WHERE user_id = ?
    ORDER BY created_at DESC
');
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();

$itemStmt = $pdo->prepare('
    SELECT oi.quantity, oi.unit_price, m.name
    FROM order_items oi
    JOIN menu_items m ON oi.menu_item_id = m.id
    WHERE oi.order_id = ?
');

foreach ($orders as &$order) {
    $itemStmt->execute([$order['id']]);
    $order['items'] = $itemStmt->fetchAll();
}

echo json_encode($orders);