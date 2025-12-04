<?php
require_once '../init.php';

header('Content-Type: application/json');

try {
    $stmt = $pdo->prepare("SELECT id, name, price, quantity FROM products WHERE status = 1");
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($products);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => $e->getMessage()
    ]);
}