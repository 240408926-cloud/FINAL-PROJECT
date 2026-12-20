<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$category = $_GET['category'] ?? 'All';

if ($category !== 'All' && $category !== '') {
    $stmt = $pdo->prepare('
        SELECT m.*, c.name AS category_name
        FROM menu_items m
        JOIN categories c ON m.category_id = c.id
        WHERE c.name = ?
        ORDER BY m.id ASC
    ');
    $stmt->execute([$category]);
} else {
    $stmt = $pdo->query('
        SELECT m.*, c.name AS category_name
        FROM menu_items m
        JOIN categories c ON m.category_id = c.id
        ORDER BY c.id ASC, m.id ASC
    ');
}

echo json_encode($stmt->fetchAll());