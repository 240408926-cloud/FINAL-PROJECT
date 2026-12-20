<?php
session_start();
header('Content-Type: application/json');
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Please log in before placing an order.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$items = $input['items'] ?? [];

if (empty($items)) {
    http_response_code(400);
    echo json_encode(['error' => 'Your cart is empty.']);
    exit;
}

try {
    $pdo->beginTransaction();

    $total = 0;
    $validatedItems = [];
    $priceStmt = $pdo->prepare('SELECT id, price FROM menu_items WHERE id = ?');

    foreach ($items as $item) {
        $id = (int)($item['id'] ?? 0);
        $qty = (int)($item['qty'] ?? 0);
        if ($id <= 0 || $qty <= 0) continue;

        $priceStmt->execute([$id]);
        $dbItem = $priceStmt->fetch();
        if (!$dbItem) continue;

        $total += $dbItem['price'] * $qty;
        $validatedItems[] = ['id' => $dbItem['id'], 'qty' => $qty, 'price' => $dbItem['price']];
    }

    if (empty($validatedItems)) {
        throw new Exception('No valid items in cart.');
    }

    $orderStmt = $pdo->prepare('INSERT INTO orders (user_id, total_price) VALUES (?, ?)');
    $orderStmt->execute([$_SESSION['user_id'], $total]);
    $orderId = $pdo->lastInsertId();

    $itemStmt = $pdo->prepare('INSERT INTO order_items (order_id, menu_item_id, quantity, unit_price) VALUES (?, ?, ?, ?)');
    foreach ($validatedItems as $vi) {
        $itemStmt->execute([$orderId, $vi['id'], $vi['qty'], $vi['price']]);
    }

    $pdo->commit();
    echo json_encode(['success' => true, 'order_id' => $orderId, 'total' => number_format($total, 0, '.', '')]);
} catch (Exception $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['error' => 'Failed to place order.']);
}