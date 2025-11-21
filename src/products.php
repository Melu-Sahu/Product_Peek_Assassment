<?php

function fetch_products(PDO $pdo, array $params): array {
    // Defaults
    $page = isset($params['page']) ? max(1, (int)$params['page']) : 1;
    $per_page = 8;
    $offset = ($page - 1) * $per_page;
    
    $search = $params['search'] ?? '';
    $category_id = isset($params['category']) ? (int)$params['category'] : 0;
    $min_price = isset($params['min_price']) && $params['min_price'] !== '' ? (float)$params['min_price'] : null;
    $max_price = isset($params['max_price']) && $params['max_price'] !== '' ? (float)$params['max_price'] : null;
    $sort = $params['sort'] ?? 'newest';

    // Build Query Conditions
    $conditions = [];
    $bindings = [];

    if (!empty($search)) {
        $conditions[] = "(p.name LIKE :search OR p.description LIKE :search)";
        $bindings[':search'] = "%$search%";
    }

    if ($category_id > 0) {
        $conditions[] = "p.category_id = :cat_id";
        $bindings[':cat_id'] = $category_id;
    }

    if ($min_price !== null) {
        $conditions[] = "p.price >= :min_price";
        $bindings[':min_price'] = $min_price;
    }

    if ($max_price !== null) {
        $conditions[] = "p.price <= :max_price";
        $bindings[':max_price'] = $max_price;
    }

    $where_sql = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

    // Get Total Count for Pagination
    $count_sql = "SELECT COUNT(*) FROM products p $where_sql";
    $stmt = $pdo->prepare($count_sql);
    $stmt->execute($bindings);
    $total_items = $stmt->fetchColumn();

    // Sorting by price
    $sort_map = [
        'price_asc' => 'p.price ASC',
        'price_desc' => 'p.price DESC',
        'newest' => 'p.created_at DESC'
    ];
    $order_by = $sort_map[$sort] ?? 'p.created_at DESC';

    // Fetch Items  qyery
    $sql = "SELECT p.*, c.name as category_name FROM products p  JOIN categories c ON p.category_id = c.id  $where_sql ORDER BY $order_by LIMIT :limit OFFSET :offset";

    $stmt = $pdo->prepare($sql);
    foreach ($bindings as $k => $v) $stmt->bindValue($k, $v);
    $stmt->bindValue(':limit', $per_page, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    
    return [
        'items' => $stmt->fetchAll(PDO::FETCH_ASSOC),
        'total' => $total_items,
        'page' => $page,
        'pages' => ceil($total_items / $per_page)
    ];
}

function fetch_categories(PDO $pdo) {
    return $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
}
?>