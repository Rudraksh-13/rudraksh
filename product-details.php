<?php
/**
 * Product Details Page
 * Rudraksh Global Company
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$slug = sanitize($_GET['slug'] ?? '');
$id = (int)($_GET['id'] ?? 0);

$product = null;
if (!empty($slug)) {
    $product = getProductDetail($slug);
} elseif ($id > 0) {
    $product = getProductDetail($id);
}

if (!$product) {
    header("Location: " . BASE_URL . "products.php");
    exit;
}

$pageTitle = htmlspecialchars($product['product_name']) . " | Rudraksh Global Export";
$pageDescription = htmlspecialchars($product['short_description']);

require_once __DIR__ . '/includes/header.php';

$galleryImages = getProductImages($product['id']);
$specifications = getProductSpecifications($product['id']);
$relatedProducts = getRelatedProducts($product['id'], $product['category_id'], 4);
?>



<!-- Product Main Details Section -->
<section class="py-5" style="background-color: var(--background);">
    <div class="container">
        <div class="row g-5">
            <!-- Left Column: Gallery & Thumbnails -->
            <div class="col-lg-6">
                <div class="bg-white p-4 rounded-4 shadow-sm border">
                    <!-- Main Active Image -->
                    <div class="position-relative text-center mb-3 p-3 bg-light rounded-3" style="min-height: 400px; display: flex; align-items: center; justify-content: center;">
                        <span class="badge bg-dark position-absolute top-0 start-0 m-3 px-3 py-2 uppercase">
                            <?= htmlspecialchars($product['category_name']) ?>
                        </span>
                        <img id="mainProductImg" src="<?= getProductImageUrl($product['main_image']) ?>" alt="<?= htmlspecialchars($product['product_name']) ?>" class="img-fluid rounded-3" style="max-height: 380px; object-fit: contain;">
                    </div>

                    <!-- Thumbnail Strip -->
                    <?php if (!empty($galleryImages)): ?>
                        <div class="d-flex gap-2 overflow-auto py-2">
                            <div class="border rounded-2 p-1 cursor-pointer bg-white thumbnail-item active" style="width: 70px; height: 70px; flex-shrink: 0;" onclick="changeMainImage('<?= getProductImageUrl($product['main_image']) ?>', this)">
                                <img src="<?= getProductImageUrl($product['main_image']) ?>" alt="Thumbnail" class="w-100 h-100 object-fit-contain">
                            </div>
                            <?php foreach ($galleryImages as $img): ?>
                                <div class="border rounded-2 p-1 cursor-pointer bg-white thumbnail-item" style="width: 70px; height: 70px; flex-shrink: 0;" onclick="changeMainImage('<?= getProductImageUrl($img['image_name']) ?>', this)">
                                    <img src="<?= getProductImageUrl($img['image_name']) ?>" alt="Thumbnail" class="w-100 h-100 object-fit-contain">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Export Compliance Assurance Box -->
                <div class="p-4 bg-white rounded-4 shadow-sm border mt-4">
                    <h6 class="fw-bold mb-3 text-copper"><i class="fas fa-plane-departure me-2"></i> Export Packaging & Logistics</h6>
                    <ul class="list-unstyled small text-muted mb-0">
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> <strong>Seaworthy Packing:</strong> <?= htmlspecialchars($product['packaging']) ?></li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> <strong>Shipping Terms:</strong> <?= htmlspecialchars($product['export_availability']) ?></li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> <strong>Origin:</strong> Mundra / Kandla Port, Gujarat, India</li>
                        <li><i class="fas fa-check-circle text-success me-2"></i> <strong>Documentation:</strong> Mill Test Certificate (MTC), Certificate of Origin (COO), Commercial Invoice & Packing List.</li>
                    </ul>
                </div>
            </div>

            <!-- Right Column: Specs & Quotation Actions -->
            <div class="col-lg-6">
                <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm border">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-bold mb-2" style="background: var(--copper) !important; color: #FFF !important;">
                                Code: <?= htmlspecialchars($product['product_code']) ?>
                            </span>
                            <h1 class="h2 fw-bold text-dark mb-2"><?= htmlspecialchars($product['product_name']) ?></h1>
                        </div>
                        <button type="button" class="product-wishlist-btn position-relative top-0 right-0 <?= isInWishlist($product['id']) ? 'active' : '' ?>" data-product-id="<?= $product['id'] ?>" title="Add to Wishlist">
                            <i class="<?= isInWishlist($product['id']) ? 'fas fa-heart text-danger' : 'far fa-heart' ?>"></i>
                        </button>
                    </div>

                    <p class="text-muted mt-3 mb-4 lead fs-6">
                        <?= htmlspecialchars($product['short_description']) ?>
                    </p>

                    <!-- Key Spec Summary Table -->
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered table-striped small mb-0">
                            <tbody>
                                <tr>
                                    <th class="bg-light text-dark" style="width: 35%;">Category</th>
                                    <td><?= htmlspecialchars($product['category_name']) ?></td>
                                </tr>
                                <tr>
                                    <th class="bg-light text-dark">Primary Material</th>
                                    <td><?= htmlspecialchars($product['material']) ?></td>
                                </tr>
                                <tr>
                                    <th class="bg-light text-dark">Standard Dimensions / Size</th>
                                    <td><?= htmlspecialchars($product['dimensions'] ?: $product['size']) ?></td>
                                </tr>
                                <tr>
                                    <th class="bg-light text-dark">Surface Finish / Treatment</th>
                                    <td><?= htmlspecialchars($product['finish']) ?></td>
                                </tr>
                                <?php if (!empty($product['color_variants'])): ?>
                                    <tr>
                                        <th class="bg-light text-dark">Available Colors / Plating</th>
                                        <td><?= htmlspecialchars($product['color_variants']) ?></td>
                                    </tr>
                                <?php endif; ?>
                                <tr>
                                    <th class="bg-light text-dark">Minimum Order Quantity (MOQ)</th>
                                    <td class="fw-bold text-copper"><?= htmlspecialchars($product['moq']) ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Action CTAs -->
                    <div class="d-grid gap-3 d-sm-flex mb-4">
                        <a href="<?= BASE_URL ?>quote.php?product=<?= $product['id'] ?>" class="btn btn-get-quote flex-grow-1 justify-content-center py-3 fs-6">
                            <i class="fas fa-file-invoice me-2"></i> Request International Quotation
                        </a>
                        <a href="<?= BASE_URL ?>meeting.php?product=<?= $product['id'] ?>" class="btn btn-outline-dark rounded-pill px-4 py-3 fw-bold">
                            <i class="far fa-calendar-alt me-1"></i> Book Video Meeting
                        </a>
                    </div>

                    <!-- Technical Download Button -->
                    <div class="pt-3 border-top">
                        <a href="javascript:void(0)" onclick="window.print()" class="text-secondary small fw-bold text-decoration-none">
                            <i class="fas fa-file-pdf text-danger me-1"></i> Print / Save Technical Spec Sheet
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Full Product Description & Technical Specs Tabs -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm border">
                    <ul class="nav nav-tabs mb-4" id="productTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-bold" id="desc-tab" data-bs-toggle="tab" data-bs-target="#desc-pane" type="button" role="tab">Detailed Description</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold" id="specs-tab" data-bs-toggle="tab" data-bs-target="#specs-pane" type="button" role="tab">Technical Specifications</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold" id="export-tab" data-bs-toggle="tab" data-bs-target="#export-pane" type="button" role="tab">Global Shipping & Quality Standards</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="productTabsContent">
                        <!-- Description Pane -->
                        <div class="tab-pane fade show active" id="desc-pane" role="tabpanel">
                            <div class="lead fs-6 text-body">
                                <?= nl2br(htmlspecialchars($product['description'])) ?>
                            </div>
                        </div>

                        <!-- Technical Specs Pane -->
                        <div class="tab-pane fade" id="specs-pane" role="tabpanel">
                            <?php if (empty($specifications)): ?>
                                <p class="text-muted">Standard export grade specifications apply. For customized OEM tolerances and mechanical drawings, please submit an RFQ.</p>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="width: 40%;">Parameter</th>
                                                <th>Specification / Compliance Standard</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($specifications as $spec): ?>
                                                <tr>
                                                    <td class="fw-bold"><?= htmlspecialchars($spec['spec_title']) ?></td>
                                                    <td><?= htmlspecialchars($spec['spec_value']) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Export & Quality Pane -->
                        <div class="tab-pane fade" id="export-pane" role="tabpanel">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <h6 class="fw-bold text-copper">Testing & Certification</h6>
                                    <p class="small text-muted">
                                        Every production batch undergoes destructive and non-destructive quality testing according to ASTM, EN, DIN, and ISO specifications. Full lab analysis certificates are supplied alongside dispatch documents.
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="fw-bold text-copper">Custom Labeling & Barcoding</h6>
                                    <p class="small text-muted">
                                        We support custom EAN-13/UPC-A barcode master cartons, customized pallet sizes conforming to Euro-pallet and US-pallet standard specifications, and private label branding.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products Section -->
        <?php if (!empty($relatedProducts)): ?>
            <div class="mt-5">
                <div class="d-flex justify-content-between align-items-end mb-4">
                    <div>
                        <span class="text-uppercase fw-bold text-copper small">Explore More</span>
                        <h3 class="fw-bold mt-1">Related Products in <?= htmlspecialchars($product['category_name']) ?></h3>
                    </div>
                    <a href="<?= BASE_URL ?>products.php?category=<?= htmlspecialchars($product['category_slug']) ?>" class="btn btn-outline-dark rounded-pill px-4 fw-bold">
                        View Category
                    </a>
                </div>

                <div class="row g-4">
                    <?php foreach ($relatedProducts as $rel): ?>
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <div class="product-card">
                                <div class="product-thumb-wrap">
                                    <span class="product-tag"><?= htmlspecialchars($rel['category_name']) ?></span>
                                    <button type="button" class="product-wishlist-btn <?= isInWishlist($rel['id']) ? 'active' : '' ?>" data-product-id="<?= $rel['id'] ?>" title="Add to Wishlist">
                                        <i class="<?= isInWishlist($rel['id']) ? 'fas fa-heart text-danger' : 'far fa-heart' ?>"></i>
                                    </button>
                                    <a href="<?= BASE_URL ?>product-details.php?slug=<?= htmlspecialchars($rel['slug']) ?>" class="d-block w-100 h-100 d-flex align-items-center justify-content-center">
                                        <img src="<?= getProductImageUrl($rel['main_image']) ?>" alt="<?= htmlspecialchars($rel['product_name']) ?>" loading="lazy">
                                    </a>
                                </div>
                                <div class="product-card-body">
                                    <div class="product-sku-badge"><?= htmlspecialchars($rel['product_code']) ?></div>
                                    <h4 class="product-card-title">
                                        <a href="<?= BASE_URL ?>product-details.php?slug=<?= htmlspecialchars($rel['slug']) ?>">
                                            <?= htmlspecialchars($rel['product_name']) ?>
                                        </a>
                                    </h4>
                                    <div class="product-moq-pill">
                                        MOQ: <?= htmlspecialchars($rel['moq']) ?>
                                    </div>
                                    <div class="product-card-actions">
                                        <a href="<?= BASE_URL ?>quote.php?product=<?= $rel['id'] ?>" class="btn-card-quote">
                                            Quote
                                        </a>
                                        <a href="<?= BASE_URL ?>product-details.php?slug=<?= htmlspecialchars($rel['slug']) ?>" class="btn-card-detail">
                                            Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
function changeMainImage(src, thumbElement) {
    document.getElementById('mainProductImg').src = src;
    document.querySelectorAll('.thumbnail-item').forEach(el => el.classList.remove('active', 'border-copper'));
    if (thumbElement) {
        thumbElement.classList.add('active', 'border-copper');
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
