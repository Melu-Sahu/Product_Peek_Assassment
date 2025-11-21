<?php
header('Content-Type: application/json');

// Correct paths using __DIR__ to go up one level to src
require_once __DIR__.'/../src/db.php';
require_once __DIR__.'/../src/products.php';

$params = [
    'search'    => $_GET['search'] ?? '',
    'category'  => $_GET['category'] ?? '',
    'min_price' => $_GET['min_price'] ?? '',
    'max_price' => $_GET['max_price'] ?? '',
    'sort'      => $_GET['sort'] ?? 'newest',
    'page'      => $_GET['page'] ?? 1
];

try {
    // We pass the $pdo object created in db.php to the function
    $data = fetch_products($pdo, $params);
    echo json_encode(['success' => true, 'data' => $data]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>