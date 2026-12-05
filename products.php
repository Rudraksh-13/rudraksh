<?php
/**
 * Dynamic Product Catalogue
 * Rudraksh Global Company
 */

$pageTitle = "Export Product Catalogue | Hardware, Bathware & Composite | Rudraksh Global";
$pageDescription = "Browse the complete certified export product catalogue of Rudraksh Global Company. High-precision hardware, luxury stainless steel bathware, and structural GFRP composite materials.";

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/header.php';

// Filter inputs
$categoryFilter = sanitize($_GET['category'] ?? '');
$materialFilter = sanitize($_GET['material'] ?? '');
$searchQuery = sanitize($_GET['search'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 12;
$offset = ($page - 1) * $limit;

$filters = [
    'category' => $categoryFilter,
    'material' => $materialFilter,
    'search' => $searchQuery
];

$totalProducts = countCatalogProducts($filters);
$totalPages = ceil($totalProducts / $limit);
$products = getCatalogProducts($filters, $limit, $offset);

// Fetch distinct materials for filter dropdown
try {
    $db = getDB();
    $matStmt = $db->query("SELECT DISTINCT material FROM products WHERE status = 'Active' ORDER BY material ASC LIMIT 15");
    $availableMaterials = $matStmt->fetchAll(PDO::FETCH_COLUMN);
} catch (Exception $e) {
    $availableMaterials = [];
}
?>

<!-- Catalogue Hero Header -->
<section class="py-5 text-white" style="background: radial-gradient(circle at right, #1f2732 0%, var(--primary-dark) 100%);">
    <div class="container py-3">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark px-3 py-1 rounded-pill mb-2 fw-bold" style="background: var(--copper) !important; color: #FFF !important;">
                    ISO 9001:2015 & ASTM / CE Certified
                </span>
                <h1 class="display-6 fw-bold text-white mb-2">Export Product Catalogue</h1>
                <p class="text-secondary mb-0">
                    Explore our 31+ authentic certified export products across Hardware, Bathware, and Composite Infrastructure.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="<?= BASE_URL ?>quote.php" class="btn btn-warning rounded-pill px-4 py-2 fw-bold text-white shadow-sm" style="background: var(--copper); border-color: var(--copper);">
                    <i class="fas fa-file-invoice me-1"></i> Request Bulk RFQ
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Filter & Products Section -->
<section class="py-5" style="background-color: var(--background);">
    <div class="container">
        <!-- Search & Filter Bar -->
        <div class="bg-white p-3 p-md-4 rounded-4 shadow-sm border mb-4">
            <form action="<?= BASE_URL ?>products.php" method="GET" class="row g-3 align-items-center">
                <!-- Category Select -->
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <label class="form-label small fw-bold text-muted mb-1">Category</label>
                    <select name="category" class="form-select" onchange="this.form.submit()">
                        <option value="">All Categories (31)</option>
                        <option value="hardware" <?= $categoryFilter === 'hardware' ? 'selected' : '' ?>>Hardware (15)</option>
                        <option value="bathware" <?= $categoryFilter === 'bathware' ? 'selected' : '' ?>>Bathware (5)</option>
                        <option value="composite" <?= $categoryFilter === 'composite' ? 'selected' : '' ?>>Composite (11)</option>
                    </select>
                </div>

                <!-- Material Select -->
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <label class="form-label small fw-bold text-muted mb-1">Material</label>
                    <select name="material" class="form-select" onchange="this.form.submit()">
                        <option value="">All Materials</option>
                        <?php foreach ($availableMaterials as $mat): ?>
                            <option value="<?= htmlspecialchars($mat) ?>" <?= $materialFilter === $mat ? 'selected' : '' ?>>
                                <?= htmlspecialchars(mb_strimwidth($mat, 0, 32, '...')) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Search Input -->
                <div class="col-lg-4 col-md-4 col-sm-8">
                    <label class="form-label small fw-bold text-muted mb-1">Search Products / SKU</label>
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="e.g. 703, brass knob, towel rail, rebar..." value="<?= htmlspecialchars($searchQuery) ?>">
                        <button class="btn btn-dark" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>

                <!-- Reset Filters -->
                <div class="col-lg-2 col-md-12 col-sm-4 text-sm-end pt-sm-4">
                    <a href="<?= BASE_URL ?>products.php" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-undo me-1"></i> Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Category Quick Filter Pills -->
        <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="<?= BASE_URL ?>products.php" class="btn btn-sm rounded-pill px-3 fw-bold <?= empty($categoryFilter) ? 'btn-dark' : 'btn-outline-secondary bg-white' ?>">
                All Products (31)
            </a>
            <a href="<?= BASE_URL ?>products.php?category=hardware" class="btn btn-sm rounded-pill px-3 fw-bold <?= $categoryFilter === 'hardware' ? 'btn-dark text-warning' : 'btn-outline-secondary bg-white' ?>">
                <i class="fas fa-door-closed me-1"></i> Hardware (15)
            </a>
            <a href="<?= BASE_URL ?>products.php?category=bathware" class="btn btn-sm rounded-pill px-3 fw-bold <?= $categoryFilter === 'bathware' ? 'btn-dark text-warning' : 'btn-outline-secondary bg-white' ?>">
                <i class="fas fa-bath me-1"></i> Bathware (5)
            </a>
            <a href="<?= BASE_URL ?>products.php?category=composite" class="btn btn-sm rounded-pill px-3 fw-bold <?= $categoryFilter === 'composite' ? 'btn-dark text-warning' : 'btn-outline-secondary bg-white' ?>">
                <i class="fas fa-layer-group me-1"></i> Composite Infrastructure (11)
            </a>
        </div>

        <!-- Products Listing -->
        <?php if (empty($products)): ?>
            <div class="text-center py-5 bg-white rounded-4 border shadow-sm">
                <i class="fas fa-search fs-1 text-muted mb-3"></i>
                <h4 class="fw-bold">No Products Found</h4>
                <p class="text-muted">No products matched your active filters or search terms.</p>
                <a href="<?= BASE_URL ?>products.php" class="btn btn-warning rounded-pill px-4 text-white" style="background: var(--copper); border-color: var(--copper);">
                    View All Products
                </a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($products as $prod): ?>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="product-card">
                            <div class="product-thumb-wrap">
                                <span class="product-tag"><?= htmlspecialchars($prod['category_name']) ?></span>
                                <button type="button" class="product-wishlist-btn <?= isInWishlist($prod['id']) ? 'active' : '' ?>" data-product-id="<?= $prod['id'] ?>" title="Add to Wishlist">
                                    <i class="<?= isInWishlist($prod['id']) ? 'fas fa-heart text-danger' : 'far fa-heart' ?>"></i>
                                </button>
                                <a href="<?= BASE_URL ?>product-details.php?slug=<?= htmlspecialchars($prod['slug']) ?>" class="d-block w-100 h-100 d-flex align-items-center justify-content-center">
                                    <img src="<?= getProductImageUrl($prod['main_image']) ?>" alt="<?= htmlspecialchars($prod['product_name']) ?>" loading="lazy">
                                </a>
                            </div>
                            <div class="product-card-body">
                                <div class="product-sku-badge"><?= htmlspecialchars($prod['product_code']) ?></div>
                                <h4 class="product-card-title">
                                    <a href="<?= BASE_URL ?>product-details.php?slug=<?= htmlspecialchars($prod['slug']) ?>">
                                        <?= htmlspecialchars($prod['product_name']) ?>
                                    </a>
                                </h4>
                                <div class="product-specs-snippet">
                                    <div><strong>Material:</strong> <?= htmlspecialchars(mb_strimwidth($prod['material'], 0, 30, '...')) ?></div>
                                    <div><strong>Finish:</strong> <?= htmlspecialchars(mb_strimwidth($prod['finish'], 0, 30, '...')) ?></div>
                                </div>
                                <div class="product-moq-pill">
                                    <i class="fas fa-boxes me-1 text-copper"></i> MOQ: <?= htmlspecialchars($prod['moq']) ?>
                                </div>
                                <div class="product-card-actions">
                                    <a href="<?= BASE_URL ?>quote.php?product=<?= $prod['id'] ?>" class="btn-card-quote">
                                        <i class="fas fa-file-invoice me-1"></i> Quote
                                    </a>
                                    <a href="<?= BASE_URL ?>product-details.php?slug=<?= htmlspecialchars($prod['slug']) ?>" class="btn-card-detail">
                                        Details <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <nav class="mt-5 d-flex justify-content-center">
                    <ul class="pagination">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>">Previous</a>
                            </li>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                                <a class="page-link <?= $i === $page ? 'bg-dark border-dark' : '' ?>" href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($page < $totalPages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>">Next</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
