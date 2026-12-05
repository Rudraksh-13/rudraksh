<?php
/**
 * Blog Listing Page
 * Rudraksh Global Company
 */

$pageTitle = "Export Trade & Engineering Blog | Rudraksh Global Company";
$pageDescription = "Insights, technical analysis, and architectural export trends from Rudraksh Global Company's engineering and export desk.";

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/header.php';

$categoryFilter = sanitize($_GET['category'] ?? '');
$searchQuery = sanitize($_GET['search'] ?? '');

try {
    $db = getDB();
    $where = ["status = 'Published'"];
    $params = [];

    if (!empty($categoryFilter)) {
        $where[] = "category = ?";
        $params[] = $categoryFilter;
    }

    if (!empty($searchQuery)) {
        $where[] = "(title LIKE ? OR content LIKE ? OR short_content LIKE ?)";
        $searchTerm = '%' . $searchQuery . '%';
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }

    $whereClause = implode(" AND ", $where);
    $stmt = $db->prepare("SELECT * FROM blogs WHERE {$whereClause} ORDER BY created_at DESC");
    $stmt->execute($params);
    $blogs = $stmt->fetchAll();

    // Fetch categories
    $catStmt = $db->query("SELECT DISTINCT category FROM blogs WHERE status = 'Published'");
    $blogCategories = $catStmt->fetchAll(PDO::FETCH_COLUMN);
} catch (Exception $e) {
    $blogs = [];
    $blogCategories = [];
}
?>

<!-- Header Banner -->
<section class="py-5 text-white" style="background: radial-gradient(circle at right, #1f2732 0%, var(--primary-dark) 100%);">
    <div class="container py-3">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark px-3 py-1 rounded-pill mb-2 fw-bold" style="background: var(--copper) !important; color: #FFF !important;">
                    Industry Insights & Knowledge Hub
                </span>
                <h1 class="display-6 fw-bold text-white mb-2">Export Insights & Engineering Articles</h1>
                <p class="text-secondary mb-0">
                    Stay updated with metallurgical testing standards, architectural hardware trends, and FRP composite innovations.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Blog Listing & Filter Section -->
<section class="py-5" style="background-color: var(--background);">
    <div class="container">
        <!-- Search & Filter Bar -->
        <div class="bg-white p-3 p-md-4 rounded-4 shadow-sm border mb-5">
            <form action="<?= BASE_URL ?>blog.php" method="GET" class="row g-3 align-items-center">
                <div class="col-md-4">
                    <select name="category" class="form-select" onchange="this.form.submit()">
                        <option value="">All Categories</option>
                        <?php foreach ($blogCategories as $bCat): ?>
                            <option value="<?= htmlspecialchars($bCat) ?>" <?= $categoryFilter === $bCat ? 'selected' : '' ?>>
                                <?= htmlspecialchars($bCat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Search blog topics, standards, or articles..." value="<?= htmlspecialchars($searchQuery) ?>">
                        <button class="btn btn-dark" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-2 text-md-end">
                    <a href="<?= BASE_URL ?>blog.php" class="btn btn-outline-secondary w-100">Reset</a>
                </div>
            </form>
        </div>

        <?php if (empty($blogs)): ?>
            <div class="text-center py-5 bg-white rounded-4 border shadow-sm">
                <i class="fas fa-newspaper fs-1 text-muted mb-3"></i>
                <h4 class="fw-bold">No Blog Posts Found</h4>
                <p class="text-muted">No articles matched your selected category or search keyword.</p>
                <a href="<?= BASE_URL ?>blog.php" class="btn btn-warning rounded-pill px-4 text-white" style="background: var(--copper); border-color: var(--copper);">
                    View All Articles
                </a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($blogs as $blog): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                            <div class="position-relative">
                                <img src="<?= getProductImageUrl($blog['image']) ?>" alt="<?= htmlspecialchars($blog['title']) ?>" class="card-img-top" style="height: 240px; object-fit: cover;">
                                <span class="badge bg-dark position-absolute top-0 start-0 m-3 px-3 py-2">
                                    <?= htmlspecialchars($blog['category']) ?>
                                </span>
                            </div>
                            <div class="card-body p-4 d-flex flex-column">
                                <div class="d-flex justify-content-between small text-muted mb-2">
                                    <span><i class="far fa-calendar-alt text-copper me-1"></i> <?= date('M d, Y', strtotime($blog['created_at'])) ?></span>
                                    <span><i class="far fa-clock text-copper me-1"></i> <?= htmlspecialchars($blog['read_time']) ?></span>
                                </div>
                                <h4 class="fw-bold fs-5 mb-2">
                                    <a href="<?= BASE_URL ?>blog-details.php?slug=<?= htmlspecialchars($blog['slug']) ?>" class="text-dark">
                                        <?= htmlspecialchars($blog['title']) ?>
                                    </a>
                                </h4>
                                <p class="small text-muted mb-4 flex-grow-1">
                                    <?= htmlspecialchars($blog['short_content']) ?>
                                </p>
                                <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top">
                                    <span class="small text-muted">By <?= htmlspecialchars($blog['author']) ?></span>
                                    <a href="<?= BASE_URL ?>blog-details.php?slug=<?= htmlspecialchars($blog['slug']) ?>" class="fw-bold text-copper">
                                        Read More <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
