<?php
require_once __DIR__.'/../src/db.php';
require_once __DIR__.'/../src/products.php';

// Fetch Categories for the sidebar
$categories = fetch_categories($pdo);

// Get Global Min/Max prices for the slider limits
$stmt = $pdo->query("SELECT MIN(price) as min_p, MAX(price) as max_p FROM products");
$price_limits = $stmt->fetch(PDO::FETCH_ASSOC);
$global_min = floor($price_limits['min_p'] ?? 0);
$global_max = ceil($price_limits['max_p'] ?? 1000);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Peek</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/noUiSlider/15.7.1/nouislider.min.css">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

<div class="app-container">
    <header>
        <h1>Product Peek</h1>
    </header>

    <div class="layout">
        <aside class="sidebar">
            <form id="filterForm">
                <input type="hidden" name="page" id="pageInput" value="1">

                <div class="form-group">
                    <label>Search</label>
                    <input type="text" name="search" id="searchInput" placeholder="Search products...">
                </div>

                <div class="form-group">
                    <label>Category</label>
                    <select name="category" id="categoryInput">
                        <option value="">All Categories</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Price Range</label>
                    <div id="priceSlider" style="margin-top: 10px; margin-bottom: 15px;"></div>
                    
                    <div class="row price-inputs">
                        <span id="priceLabel">Loading...</span>
                    </div>
                </div>

                <div class="form-group">
                    <label>Sort By</label>
                    <select name="sort" id="sortInput">
                        <option value="newest">Newest</option>
                        <option value="price_asc">Price: Low to High</option>
                        <option value="price_desc">Price: High to Low</option>
                    </select>
                </div>

                <div class="filter-actions">
                    <button type="button" id="resetBtn" class="btn-secondary">Reset Filters</button>
                </div>
            </form>
        </aside>

        <main class="content-area">
            <div class="results-header">
                <p id="resultsCount">Loading...</p>
            </div>

            <div class="scrollable-grid" id="productGrid">
                </div>

            <div class="pagination-container" id="pagination">
                </div>
        </main>
    </div>
</div>

<script>
    const min_price = <?= $global_min ?>;
    const max_price = <?= $global_max ?>;
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/noUiSlider/15.7.1/nouislider.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>