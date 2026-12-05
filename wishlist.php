<?php
/**
 * Wishlist Page
 * Rudraksh Global Company
 */

$pageTitle = "My Wishlist & Saved Products | Rudraksh Global";
$pageDescription = "View and manage your saved export products. Request international quotations in one click.";

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

// Authentication Check: Users must log in before accessing their Wishlist
if (!is_user_logged_in() && !isUserLoggedIn()) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? (BASE_URL . 'wishlist.php');
    flash_set('warning', 'Please sign in or register to access and manage your wishlist.');
    redirect(BASE_URL . 'login.php');
}

// Handle direct item removal
if (isset($_GET['remove'])) {
    $removeId = (int)$_GET['remove'];
    try {
        $db = getDB();
        if (isUserLoggedIn()) {
            $user = getCurrentUser();
            $stmt = $db->prepare("DELETE FROM wishlist WHERE id = ? AND user_id = ?");
            $stmt->execute([$removeId, $user['id']]);
        } else {
            $sessionId = getSessionCartId();
            $stmt = $db->prepare("DELETE FROM wishlist WHERE id = ? AND session_id = ?");
            $stmt->execute([$removeId, $sessionId]);
        }
        setFlash('info', 'Item removed from your wishlist.');
    } catch (Exception $e) {
        setFlash('danger', 'Error removing item.');
    }
    header("Location: " . BASE_URL . "wishlist.php");
    exit;
}

require_once __DIR__ . '/includes/header.php';
$items = getWishlistItems();
?>

<!-- Header Banner -->
<section class="py-5 text-white" style="background: radial-gradient(circle at right, #1f2732 0%, var(--primary-dark) 100%);">
    <div class="container py-3">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark px-3 py-1 rounded-pill mb-2 fw-bold" style="background: var(--copper) !important; color: #FFF !important;">
                    Saved Products
                </span>
                <h1 class="display-6 fw-bold text-white mb-2">My Saved Wishlist</h1>
                <p class="text-secondary mb-0">
                    Review your shortlisted items and submit an integrated RFQ for wholesale containerized dispatch.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Wishlist Items Listing -->
<section class="py-5" style="background-color: var(--background);">
    <div class="container">
        <?php if (empty($items)): ?>
            <div class="text-center py-5 bg-white rounded-4 border shadow-sm p-5">
                <div class="mb-3">
                    <i class="far fa-heart fs-1 text-muted"></i>
                </div>
                <h3 class="fw-bold text-dark">Your Wishlist is Empty</h3>
                <p class="text-muted max-w-500 mx-auto mb-4">
                    Explore our 31+ authentic products across Hardware, Bathware, and Composite Infrastructure and click the heart icon to save items here.
                </p>
                <a href="<?= BASE_URL ?>products.php" class="btn btn-warning rounded-pill px-5 py-3 fw-bold text-white shadow" style="background: var(--copper); border-color: var(--copper);">
                    Explore Products Catalog
                </a>
            </div>
        <?php else: ?>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0">You have <?= count($items) ?> item(s) saved</h4>
                <a href="<?= BASE_URL ?>quote.php" class="btn btn-warning rounded-pill px-4 py-2 fw-bold text-white shadow-sm" style="background: var(--copper); border-color: var(--copper);">
                    <i class="fas fa-file-invoice me-1"></i> Request Quote for All Items
                </a>
            </div>

            <div class="row g-4">
                <?php foreach ($items as $item): ?>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="product-card">
                            <div class="product-thumb-wrap">
                                <span class="product-tag"><?= htmlspecialchars($item['category_name']) ?></span>
                                <a href="<?= BASE_URL ?>wishlist.php?remove=<?= $item['wishlist_id'] ?>" class="product-wishlist-btn active" title="Remove from Wishlist">
                                    <i class="fas fa-times text-danger"></i>
                                </a>
                                <a href="<?= BASE_URL ?>product-details.php?slug=<?= htmlspecialchars($item['slug']) ?>" class="d-block w-100 h-100 d-flex align-items-center justify-content-center">
                                    <img src="<?= getProductImageUrl($item['main_image']) ?>" alt="<?= htmlspecialchars($item['product_name']) ?>">
                                </a>
                            </div>
                            <div class="product-card-body">
                                <div class="product-sku-badge"><?= htmlspecialchars($item['product_code']) ?></div>
                                <h4 class="product-card-title">
                                    <a href="<?= BASE_URL ?>product-details.php?slug=<?= htmlspecialchars($item['slug']) ?>">
                                        <?= htmlspecialchars($item['product_name']) ?>
                                    </a>
                                </h4>
                                <div class="product-specs-snippet">
                                    <div><strong>Material:</strong> <?= htmlspecialchars($item['material']) ?></div>
                                    <div><strong>MOQ:</strong> <?= htmlspecialchars($item['moq']) ?></div>
                                </div>
                                <div class="product-card-actions">
                                    <a href="<?= BASE_URL ?>quote.php?product=<?= $item['id'] ?>" class="btn-card-quote">
                                        <i class="fas fa-file-invoice me-1"></i> Quote
                                    </a>
                                    <a href="<?= BASE_URL ?>product-details.php?slug=<?= htmlspecialchars($item['slug']) ?>" class="btn-card-detail">
                                        Details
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
