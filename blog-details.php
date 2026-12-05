<?php
/**
 * Blog Article Details Page
 * Rudraksh Global Company
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$slug = sanitize($_GET['slug'] ?? '');
$id = (int)($_GET['id'] ?? 0);

$blog = null;
try {
    $db = getDB();
    if (!empty($slug)) {
        $stmt = $db->prepare("SELECT * FROM blogs WHERE slug = ? AND status = 'Published'");
        $stmt->execute([$slug]);
    } elseif ($id > 0) {
        $stmt = $db->prepare("SELECT * FROM blogs WHERE id = ? AND status = 'Published'");
        $stmt->execute([$id]);
    }
    $blog = $stmt ? $stmt->fetch() : null;
} catch (Exception $e) {
    $blog = null;
}

if (!$blog) {
    header("Location: " . BASE_URL . "blog.php");
    exit;
}

$pageTitle = htmlspecialchars($blog['title']) . " | Rudraksh Global Blog";
$pageDescription = htmlspecialchars($blog['short_content']);

require_once __DIR__ . '/includes/header.php';

// Fetch related blogs
try {
    $relStmt = $db->prepare("SELECT * FROM blogs WHERE id != ? AND status = 'Published' ORDER BY created_at DESC LIMIT 3");
    $relStmt->execute([$blog['id']]);
    $relatedBlogs = $relStmt->fetchAll();
} catch (Exception $e) {
    $relatedBlogs = [];
}
?>

<!-- Breadcrumbs -->
<div class="bg-white border-bottom py-3">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="<?= BASE_URL ?>"><i class="fas fa-home me-1"></i> Home</a></li>
                <li class="breadcrumb-item"><a href="<?= BASE_URL ?>blog.php">Blog</a></li>
                <li class="breadcrumb-item"><a href="<?= BASE_URL ?>blog.php?category=<?= urlencode($blog['category']) ?>"><?= htmlspecialchars($blog['category']) ?></a></li>
                <li class="breadcrumb-item active text-truncate" style="max-width: 300px;"><?= htmlspecialchars($blog['title']) ?></li>
            </ol>
        </nav>
    </div>
</div>

<!-- Article Content Section -->
<section class="py-5" style="background-color: var(--background);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <article class="bg-white p-4 p-md-5 rounded-4 shadow-sm border">
                    <div class="mb-3">
                        <span class="badge bg-dark px-3 py-1"><?= htmlspecialchars($blog['category']) ?></span>
                        <span class="text-muted small ms-3"><i class="far fa-calendar-alt text-copper me-1"></i> <?= date('F d, Y', strtotime($blog['created_at'])) ?></span>
                        <span class="text-muted small ms-3"><i class="far fa-clock text-copper me-1"></i> <?= htmlspecialchars($blog['read_time']) ?></span>
                    </div>

                    <h1 class="display-6 fw-bold text-dark mb-4 leading-tight">
                        <?= htmlspecialchars($blog['title']) ?>
                    </h1>

                    <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3 mb-4 border">
                        <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                            <i class="fas fa-user-tie text-copper"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark small"><?= htmlspecialchars($blog['author']) ?></div>
                            <small class="text-muted">Technical Trade & Engineering Advisory Desk</small>
                        </div>
                    </div>

                    <div class="mb-4">
                        <img src="<?= getProductImageUrl($blog['image']) ?>" alt="<?= htmlspecialchars($blog['title']) ?>" class="img-fluid rounded-4 w-100 shadow-sm" style="max-height: 480px; object-fit: cover;">
                    </div>

                    <div class="article-body fs-6 lead text-body leading-relaxed mb-5">
                        <?= $blog['content'] ?>
                    </div>

                    <!-- Share Section -->
                    <div class="p-3 bg-light rounded-3 border d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <span class="fw-bold small text-dark"><i class="fas fa-share-alt text-copper me-2"></i> Share this article:</span>
                        <div class="d-flex gap-2">
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode(BASE_URL . 'blog-details.php?slug=' . $blog['slug']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                <i class="fab fa-linkedin me-1 text-primary"></i> LinkedIn
                            </a>
                            <a href="https://twitter.com/intent/tweet?text=<?= urlencode($blog['title']) ?>&url=<?= urlencode(BASE_URL . 'blog-details.php?slug=' . $blog['slug']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                <i class="fab fa-twitter me-1 text-info"></i> Twitter
                            </a>
                            <a href="https://api.whatsapp.com/send?text=<?= urlencode($blog['title'] . ' ' . BASE_URL . 'blog-details.php?slug=' . $blog['slug']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                <i class="fab fa-whatsapp me-1 text-success"></i> WhatsApp
                            </a>
                        </div>
                    </div>
                </article>

                <!-- RFQ Callout inside article -->
                <div class="p-4 bg-dark text-white rounded-4 shadow-sm border border-secondary border-opacity-25 mt-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div>
                        <h5 class="fw-bold text-warning mb-1">Require Engineering Specifications or Samples?</h5>
                        <p class="small text-secondary mb-0">Our export technical team provides CAD drawings, sample shipments, and test reports.</p>
                    </div>
                    <a href="<?= BASE_URL ?>quote.php" class="btn btn-warning rounded-pill px-4 py-2 fw-bold text-white text-nowrap" style="background: var(--copper); border-color: var(--copper);">
                        Request Quote
                    </a>
                </div>
            </div>
        </div>

        <!-- Related Blogs -->
        <?php if (!empty($relatedBlogs)): ?>
            <div class="mt-5">
                <h3 class="fw-bold mb-4 text-center">Related Industry Articles</h3>
                <div class="row g-4">
                    <?php foreach ($relatedBlogs as $rb): ?>
                        <div class="col-md-4">
                            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                                <img src="<?= getProductImageUrl($rb['image']) ?>" alt="<?= htmlspecialchars($rb['title']) ?>" class="card-img-top" style="height: 180px; object-fit: cover;">
                                <div class="card-body p-4 d-flex flex-column">
                                    <span class="badge bg-light text-copper border mb-2 d-inline-block align-self-start"><?= htmlspecialchars($rb['category']) ?></span>
                                    <h6 class="fw-bold mb-2">
                                        <a href="<?= BASE_URL ?>blog-details.php?slug=<?= htmlspecialchars($rb['slug']) ?>" class="text-dark">
                                            <?= htmlspecialchars($rb['title']) ?>
                                        </a>
                                    </h6>
                                    <a href="<?= BASE_URL ?>blog-details.php?slug=<?= htmlspecialchars($rb['slug']) ?>" class="fw-bold text-copper small mt-auto">
                                        Read More <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
