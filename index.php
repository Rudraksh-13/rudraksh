<?php
/**
 * Home Page
 * Rudraksh Global Company
 */

$pageTitle = "Rudraksh Global Company | Premier Manufacturer & International Exporter";
$pageDescription = "Connecting Quality Products to Global Markets. Leading manufacturer and exporter of architectural hardware, luxury bathware, and high-performance composite GFRP rebar.";

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/header.php';

$featuredProducts = getFeaturedProducts(8);
$certificates = getCertificates();
$latestBlogs = getLatestBlogs(3);

// Dynamic Hero & Section Settings from Admin Console
$heroBadge    = get_setting('home_hero_badge', __('hero_badge'));
$heroTitle    = get_setting('home_hero_title', __('hero_title'));
$heroSubtitle = get_setting('home_hero_lead', __('hero_subtitle'));
$heroBtn1Text = get_setting('home_hero_btn1_text', __('hero_btn_explore'));
$heroBtn1Link = get_setting('home_hero_btn1_link', 'products.php');
$heroBtn2Text = get_setting('home_hero_btn2_text', __('hero_btn_quote'));
$heroBtn2Link = get_setting('home_hero_btn2_link', 'quote.php');
$heroCatText  = get_setting('home_catalogue_btn_text', 'Catalogue');
$heroCatPdf   = get_setting('home_catalogue_pdf', '');
$heroImage    = get_setting('home_hero_image', 'p6.jpeg');

// Dynamic Home Features (Why Choose Us)
try {
    $db = getDB();
    $featStmt = $db->query("SELECT * FROM home_features WHERE status = 'Active' ORDER BY display_order ASC, id ASC");
    $homeFeatures = $featStmt->fetchAll();
} catch (Exception $e) {
    $homeFeatures = [];
}

// Dynamic Export Continents (Global Reach)
try {
    $contStmt = $db->query("SELECT * FROM home_continents WHERE status = 'Active' ORDER BY display_order ASC, id ASC");
    $homeContinents = $contStmt->fetchAll();
} catch (Exception $e) {
    $homeContinents = [];
}

try {
    $testStmt = $db->query("SELECT * FROM testimonials WHERE status = 'Active' ORDER BY id ASC LIMIT 4");
    $testimonials = $testStmt->fetchAll();
} catch (Exception $e) {
    $testimonials = [];
}
?>

<!-- 1. Hero Section -->
<section class="hero-section">
    <div class="hero-overlay-grid"></div>
    <div class="container position-relative" style="z-index: 2;">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="hero-badge-pill">
                    <i class="fas fa-award"></i> <?= e($heroBadge) ?>
                </div>
                <h1 class="hero-title">
                    <?= $heroTitle ?>
                </h1>
                <p class="hero-subtitle">
                    <?= e($heroSubtitle) ?>
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?= BASE_URL . ltrim($heroBtn1Link, '/') ?>" class="btn btn-warning px-4 py-3 fw-bold rounded-pill text-white shadow-lg" style="background: var(--copper); border-color: var(--copper);">
                        <i class="fas fa-boxes me-2"></i> <?= e($heroBtn1Text) ?>
                    </a>
                    <a href="<?= BASE_URL . ltrim($heroBtn2Link, '/') ?>" class="btn btn-outline-light px-4 py-3 fw-bold rounded-pill border-2">
                        <i class="fas fa-file-invoice me-2"></i> <?= e($heroBtn2Text) ?>
                    </a>
                    <?php 
                    $heroCatalogues = function_exists('getActiveCatalogues') ? getActiveCatalogues() : [];
                    $catBtnLabel = get_setting('home_catalogue_btn_text', 'Product Catalogues');
                    ?>
                    <?php if (!empty($heroCatalogues)): ?>
                        <button type="button" class="btn btn-outline-light px-4 py-3 fw-bold rounded-pill border-2 d-inline-flex align-items-center gap-2 hero-catalogue-btn shadow-sm" data-bs-toggle="modal" data-bs-target="#cataloguesModal">
                            <i class="fas fa-file-pdf text-danger fs-5"></i>
                            <span><?= htmlspecialchars($catBtnLabel) ?></span>
                            <span class="badge bg-danger rounded-pill px-2 py-1 ms-1" style="font-size: 11px;"><?= count($heroCatalogues) ?> PDFs</span>
                            <i class="fas fa-chevron-down small opacity-75 ms-1"></i>
                        </button>
                    <?php elseif (!empty($heroCatPdf) && file_exists(__DIR__ . '/assets/uploads/catalogues/' . $heroCatPdf)): ?>
                        <a href="<?= BASE_URL ?>assets/uploads/catalogues/<?= e($heroCatPdf) ?>" target="_blank" class="btn btn-danger px-4 py-3 fw-bold rounded-pill shadow-lg d-inline-flex align-items-center gap-2">
                            <i class="fas fa-file-pdf me-2"></i> <?= e($heroCatText) ?>
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Live Key Stats Counter Bar (Dynamic from Database with Admin CRUD) -->
                <?php
                try {
                    $activeHomeStats = $pdo->query("SELECT * FROM home_stats WHERE status = 'Active' ORDER BY display_order ASC, id ASC")->fetchAll();
                } catch (Exception $e) {
                    $activeHomeStats = [];
                }
                if (empty($activeHomeStats)) {
                    $activeHomeStats = [
                        ['stat_number' => '50+', 'stat_label' => 'EXPORT COUNTRIES'],
                        ['stat_number' => '1,000+', 'stat_label' => 'MONTHLY CAPACITY'],
                        ['stat_number' => 'ISO', 'stat_label' => 'ISO 9001 CERTIFIED'],
                        ['stat_number' => '100%', 'stat_label' => 'QUALITY INSPECTED'],
                    ];
                }
                ?>
                <?php if (!empty($activeHomeStats)): ?>
                    <div class="hero-stats-row">
                        <?php foreach ($activeHomeStats as $st): ?>
                            <div class="stat-box">
                                <h3><?= htmlspecialchars($st['stat_number']) ?></h3>
                                <p><?= htmlspecialchars($st['stat_label']) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Hero Visual Showcase -->
            <div class="col-lg-5">
                <div class="hero-visual-card">
                    <img src="<?= BASE_URL ?>assets/images/products/<?= e($heroImage) ?>" alt="Rudraksh Premium Architectural Products" class="img-fluid rounded-4 shadow-sm" style="height: 380px; width: 100%; object-fit: cover;" onerror="this.src='<?= BASE_URL ?>assets/images/products/p6.jpeg'">
                    <div class="hero-floating-badge">
                        <i class="fas fa-globe-americas"></i>
                        <div>
                            <h6 class="mb-0 fw-bold"><?= htmlspecialchars(get_setting('home_hero_award_text', 'Worldwide Supply')) ?></h6>
                            <small class="text-muted"><?= htmlspecialchars(get_setting('home_hero_award_sub', 'FOB, CIF, CFR & DDP Global Logistics')) ?></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Company Introduction & International Business Overview -->
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="position-relative">
                    <img src="<?= BASE_URL ?>assets/images/products/<?= htmlspecialchars(get_setting('home_about_image', 'p31.jpeg')) ?>" alt="Industrial Manufacturing Plant" class="img-fluid rounded-4 shadow-md w-100" style="height: 420px; object-fit: cover;" onerror="this.src='<?= BASE_URL ?>assets/images/products/p31.jpeg'">
                </div>
            </div>
            <div class="col-lg-6">
                <span class="text-uppercase fw-bold text-copper small letter-spacing-2"><?= htmlspecialchars(get_setting('home_about_badge', 'Who We Are')) ?></span>
                <h2 class="display-6 fw-bold mt-2 mb-3"><?= htmlspecialchars(get_setting('home_about_title', 'Empowering Global Construction With Precision Craftsmanship')) ?></h2>
                <p class="text-muted lead fs-6 mb-3">
                    <?= nl2br(htmlspecialchars(get_setting('home_about_content_1', get_setting('about_company', 'RUDRAKSH GLOBAL COMPANY is a premier Indian manufacturer, supplier, and international exporter specializing in high-precision Architectural Hardware, Luxury Bathware accessories, and High-Performance Composite Materials.')))) ?>
                </p>
                <?php if ($homeAboutC2 = get_setting('home_about_content_2')): ?>
                    <p class="text-muted small mb-4"><?= nl2br(htmlspecialchars($homeAboutC2)) ?></p>
                <?php endif; ?>
                <div class="pt-2">
                    <a href="<?= BASE_URL ?>about.php" class="btn btn-dark rounded-pill px-4 py-2 fw-bold">
                        Read Our Full Story <i class="fas fa-arrow-right ms-2 text-warning"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. Product Categories Showcase -->
<section class="py-5" style="background-color: var(--background);">
    <div class="container py-4">
        <div class="text-center max-w-700 mx-auto mb-5">
            <span class="text-uppercase fw-bold text-copper small"><?= htmlspecialchars(getSetting('home_divisions_badge', 'Our Divisions')) ?></span>
            <h2 class="fw-bold mt-1"><?= htmlspecialchars(getSetting('home_divisions_title', __('sec_categories_title'))) ?></h2>
            <p class="text-muted"><?= htmlspecialchars(getSetting('home_divisions_sub', __('sec_categories_sub'))) ?></p>
        </div>

        <div class="row g-4">
            <!-- Hardware -->
            <div class="col-lg-4 col-md-6">
                <div class="category-card">
                    <div class="cat-card-media">
                        <span class="cat-card-badge"><?= htmlspecialchars(get_setting('home_div1_badge', 'Precision Metal')) ?></span>
                        <img src="<?= BASE_URL ?>assets/images/products/<?= htmlspecialchars(get_setting('home_div1_img', 'p6.jpeg')) ?>" alt="Hardware Division" onerror="this.src='<?= BASE_URL ?>assets/images/products/p6.jpeg'">
                    </div>
                    <div class="cat-card-body">
                        <h3 class="cat-card-title"><?= htmlspecialchars(get_setting('home_div1_title', __('nav_hardware'))) ?></h3>
                        <p class="cat-card-desc">
                            <?= htmlspecialchars(get_setting('home_div1_desc', 'High-end solid brass cabinet knobs, architectural pull handles, zinc alloy fittings, and luxury wardrobe joinery hardware manufactured for premier global millwork.')) ?>
                        </p>
                        <a href="<?= BASE_URL ?>products.php?category=hardware" class="cat-card-link">
                            Explore Hardware Range <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Bathware -->
            <div class="col-lg-4 col-md-6">
                <div class="category-card">
                    <div class="cat-card-media">
                        <span class="cat-card-badge"><?= htmlspecialchars(get_setting('home_div2_badge', 'Sanitary Solutions')) ?></span>
                        <img src="<?= BASE_URL ?>assets/images/products/<?= htmlspecialchars(get_setting('home_div2_img', 'p1.jpeg')) ?>" alt="Bathware Division" onerror="this.src='<?= BASE_URL ?>assets/images/products/p1.jpeg'">
                    </div>
                    <div class="cat-card-body">
                        <h3 class="cat-card-title"><?= htmlspecialchars(get_setting('home_div2_title', __('nav_bathware'))) ?></h3>
                        <p class="cat-card-desc">
                            <?= htmlspecialchars(get_setting('home_div2_desc', 'Luxury AISI 304/316 grade stainless steel towel bars, designer soap dishes, tumbler holders, and commercial hospitality accessories engineered for zero rust.')) ?>
                        </p>
                        <a href="<?= BASE_URL ?>products.php?category=bathware" class="cat-card-link">
                            Explore Bathware Range <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Composite -->
            <div class="col-lg-4 col-md-12">
                <div class="category-card">
                    <div class="cat-card-media">
                        <span class="cat-card-badge"><?= htmlspecialchars(get_setting('home_div3_badge', 'Infrastructure GFRP')) ?></span>
                        <img src="<?= BASE_URL ?>assets/images/products/<?= htmlspecialchars(get_setting('home_div3_img', 'p22.jpeg')) ?>" alt="Composite Division" onerror="this.src='<?= BASE_URL ?>assets/images/products/p22.jpeg'">
                    </div>
                    <div class="cat-card-body">
                        <h3 class="cat-card-title"><?= htmlspecialchars(get_setting('home_div3_title', __('nav_composite'))) ?></h3>
                        <p class="cat-card-desc">
                            <?= htmlspecialchars(get_setting('home_div3_desc', 'Cutting-edge Glass Fiber Reinforced Polymer (GFRP) structural rebar coils, reinforcement mesh, and continuous composite rods exceeding ASTM D7957 for bridges and marine ports.')) ?>
                        </p>
                        <a href="<?= BASE_URL ?>products.php?category=composite" class="cat-card-link">
                            Explore Composite Range <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. Featured International Products (Actual Products From Project) -->
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
            <div>
                <span class="text-uppercase fw-bold text-copper small"><?= htmlspecialchars(get_setting('home_products_badge', 'Global Catalog')) ?></span>
                <h2 class="fw-bold mt-1"><?= htmlspecialchars(get_setting('home_products_title', __('sec_featured_title'))) ?></h2>
                <p class="text-muted mb-0"><?= htmlspecialchars(get_setting('home_products_sub', __('sec_featured_sub'))) ?></p>
            </div>
            <div class="mt-3 mt-md-0">
                <a href="<?= BASE_URL ?>products.php" class="btn btn-outline-dark rounded-pill px-4 fw-bold">
                    <?= __('view_all') ?> (31) <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($featuredProducts as $prod): ?>
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="product-card">
                        <div class="product-thumb-wrap">
                            <span class="product-tag"><?= htmlspecialchars($prod['category_name']) ?></span>
                            <button type="button" class="product-wishlist-btn <?= isInWishlist($prod['id']) ? 'active' : '' ?>" data-product-id="<?= $prod['id'] ?>" title="<?= __('add_to_wishlist') ?>">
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
                                <div><strong>Material:</strong> <?= htmlspecialchars($prod['material']) ?></div>
                                <div><strong>Finish:</strong> <?= htmlspecialchars($prod['finish']) ?></div>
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
    </div>
</section>

<!-- 5. Why Choose Rudraksh Global -->
<section class="py-5" style="background-color: var(--background);">
    <div class="container py-4">
        <div class="text-center max-w-700 mx-auto mb-5">
            <span class="text-uppercase fw-bold text-copper small"><?= htmlspecialchars(get_setting('home_features_badge', 'Our Distinct Edge')) ?></span>
            <h2 class="fw-bold mt-1"><?= htmlspecialchars(get_setting('home_features_title', __('sec_why_title'))) ?></h2>
            <p class="text-muted"><?= htmlspecialchars(get_setting('home_features_sub', __('sec_why_sub'))) ?></p>
        </div>

        <div class="row g-4">
            <?php if (!empty($homeFeatures)): ?>
                <?php foreach ($homeFeatures as $hf): ?>
                    <div class="col-lg-3 col-md-6">
                        <div class="feature-box h-100">
                            <div class="feature-icon-circle">
                                <i class="<?= e($hf['icon'] ?: 'fas fa-industry') ?>"></i>
                            </div>
                            <h4 class="feature-title"><?= e($hf['title']) ?></h4>
                            <p class="text-muted small mb-0">
                                <?= e($hf['description']) ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-box">
                        <div class="feature-icon-circle">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4 class="feature-title">Certified Global Standards</h4>
                        <p class="text-muted small mb-0">
                            Products adhere to ASTM, EN, CE, and ISO 9001:2015 frameworks with full mill test certificates (MTC) provided per consignment.
                        </p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-box">
                        <div class="feature-icon-circle">
                            <i class="fas fa-hand-holding-usd"></i>
                        </div>
                        <h4 class="feature-title">Direct Factory Pricing</h4>
                        <p class="text-muted small mb-0">
                            Bypass middlemen. Enjoy transparent FOB/CIF pricing directly from our Gujarat industrial manufacturing plants.
                        </p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-box">
                        <div class="feature-icon-circle">
                            <i class="fas fa-drafting-compass"></i>
                        </div>
                        <h4 class="feature-title">Bespoke OEM / ODM</h4>
                        <p class="text-muted small mb-0">
                            Custom tooling, laser brand marking, customized master carton barcodes, and private label packaging tailored for overseas distributors.
                        </p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-box">
                        <div class="feature-icon-circle">
                            <i class="fas fa-shipping-fast"></i>
                        </div>
                        <h4 class="feature-title">Strategic Port Proximity</h4>
                        <p class="text-muted small mb-0">
                            Strategically located within hours of Mundra and Kandla deep-sea ports, ensuring lowest inland haulage and expedited container sailing.
                        </p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- 6. Manufacturing & Quality Assurance -->
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 order-lg-2">
                <span class="text-uppercase fw-bold text-copper small"><?= htmlspecialchars(getSetting('home_quality_badge', 'Precision Quality')) ?></span>
                <h2 class="display-6 fw-bold mt-1 mb-3"><?= htmlspecialchars(getSetting('home_quality_title', __('sec_quality_title'))) ?></h2>
                <p class="text-muted">
                    <?= htmlspecialchars(getSetting('home_quality_sub', __('sec_quality_sub'))) ?>
                </p>

                <div class="d-flex flex-column gap-3 mt-4">
                    <div class="d-flex gap-3">
                        <div class="bg-light p-3 rounded-circle text-copper fs-4" style="width: 54px; height: 54px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-microscope"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1"><?= htmlspecialchars(getSetting('home_qa1_title', 'Optical Spectrometry & Metallurgy')) ?></h5>
                            <p class="text-muted small mb-0"><?= htmlspecialchars(getSetting('home_qa1_desc', 'Every raw brass billet and stainless steel heat is tested for exact chemical composition before casting.')) ?></p>
                        </div>
                    </div>
                    <div class="d-flex gap-3">
                        <div class="bg-light p-3 rounded-circle text-copper fs-4" style="width: 54px; height: 54px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-water"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1"><?= htmlspecialchars(getSetting('home_qa2_title', 'Accelerated Neutral Salt Spray (NSS)')) ?></h5>
                            <p class="text-muted small mb-0"><?= htmlspecialchars(getSetting('home_qa2_desc', 'Bathware and hardware finishes endure 96+ hours of NSS chambers without microscopic pitting.')) ?></p>
                        </div>
                    </div>
                    <div class="d-flex gap-3">
                        <div class="bg-light p-3 rounded-circle text-copper fs-4" style="width: 54px; height: 54px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-weight-hanging"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1"><?= htmlspecialchars(getSetting('home_qa3_title', 'Tensile & Shear Testing')) ?></h5>
                            <p class="text-muted small mb-0"><?= htmlspecialchars(getSetting('home_qa3_desc', 'GFRP composite rebars undergo computerized UTM tensile testing verifying load bearing > 1000 MPa.')) ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 order-lg-1">
                <div class="row g-3">
                    <div class="col-6">
                        <img src="<?= BASE_URL ?>assets/images/products/<?= htmlspecialchars(get_setting('home_qa_img1', 'p26.jpeg')) ?>" alt="Quality inspection" class="img-fluid rounded-4 shadow-sm w-100" style="height: 240px; object-fit: cover;" onerror="this.src='<?= BASE_URL ?>assets/images/products/p26.jpeg'">
                    </div>
                    <div class="col-6">
                        <img src="<?= BASE_URL ?>assets/images/products/<?= htmlspecialchars(get_setting('home_qa_img2', 'p8.jpeg')) ?>" alt="Precision Hardware" class="img-fluid rounded-4 shadow-sm w-100" style="height: 240px; object-fit: cover;" onerror="this.src='<?= BASE_URL ?>assets/images/products/p8.jpeg'">
                    </div>
                    <div class="col-12">
                        <img src="<?= BASE_URL ?>assets/images/products/<?= htmlspecialchars(get_setting('home_qa_img3', 'p21.jpeg')) ?>" alt="Composite Rebar Factory" class="img-fluid rounded-4 shadow-sm w-100" style="height: 200px; object-fit: cover;" onerror="this.src='<?= BASE_URL ?>assets/images/products/p21.jpeg'">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 7. Global Export & Shipping Reach -->
<section class="export-stats-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="text-uppercase fw-bold text-copper small letter-spacing-1"><?= htmlspecialchars(get_setting('home_export_badge', 'Worldwide Logistics Network')) ?></span>
                <h2 class="display-6 fw-bold mt-2 text-white"><?= htmlspecialchars(get_setting('home_export_title', __('sec_export_title'))) ?></h2>
                <p class="text-secondary mt-3">
                    <?= htmlspecialchars(get_setting('home_export_sub', __('sec_export_sub'))) ?>
                </p>
                <div class="mt-4">
                    <h6 class="text-warning fw-bold mb-2">Primary Export Gateway Ports:</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <?php 
                        $rawPorts = get_setting('home_shipping_ports', 'Mundra Port (GJ), Kandla Port (GJ), Pipavav Port (GJ), JNPT Nhava Sheva (MH)');
                        $portsList = array_filter(array_map('trim', explode(',', $rawPorts)));
                        foreach ($portsList as $p): ?>
                            <span class="export-port-pill mb-1"><i class="fas fa-anchor"></i> <?= htmlspecialchars($p) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="mt-4 pt-2">
                    <a href="<?= BASE_URL ?>quote.php" class="btn btn-warning px-4 py-2 fw-bold text-white rounded-pill" style="background: var(--copper); border-color: var(--copper);">
                        Check Shipping Rates to Your Port <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="p-4 rounded-4 bg-dark bg-opacity-50 border border-secondary border-opacity-25">
                    <h5 class="fw-bold text-white mb-3"><i class="fas fa-map-marked-alt text-copper me-2"></i> Key Export Destinations</h5>
                    <?php if (!empty($homeContinents)): ?>
                        <div class="row g-3 small">
                            <?php foreach (array_chunk($homeContinents, ceil(count($homeContinents) / 2)) as $contCol): ?>
                                <div class="col-6">
                                    <ul class="list-unstyled text-secondary mb-0">
                                        <?php foreach ($contCol as $hc): ?>
                                            <li class="mb-2">
                                                <i class="fas fa-check text-warning me-2"></i>
                                                <strong class="text-white"><?= e($hc['continent_name']) ?>:</strong>
                                                <span><?= e($hc['countries_list']) ?></span>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="row g-3 small">
                            <div class="col-6">
                                <ul class="list-unstyled text-secondary mb-0">
                                    <li class="mb-2"><i class="fas fa-check text-warning me-2"></i> <strong>North America:</strong> USA, Canada, Mexico</li>
                                    <li class="mb-2"><i class="fas fa-check text-warning me-2"></i> <strong>Europe:</strong> UK, Germany, France, Sweden, Netherlands</li>
                                    <li class="mb-2"><i class="fas fa-check text-warning me-2"></i> <strong>Middle East:</strong> UAE, Saudi Arabia, Qatar, Oman</li>
                                </ul>
                            </div>
                            <div class="col-6">
                                <ul class="list-unstyled text-secondary mb-0">
                                    <li class="mb-2"><i class="fas fa-check text-warning me-2"></i> <strong>Asia-Pacific:</strong> Singapore, Malaysia, Australia</li>
                                    <li class="mb-2"><i class="fas fa-check text-warning me-2"></i> <strong>Africa:</strong> South Africa, Kenya, Nigeria</li>
                                    <li class="mb-2"><i class="fas fa-check text-warning me-2"></i> <strong>Latin America:</strong> Brazil, Chile, Panama</li>
                                </ul>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 8. Certificates and Quality Assurance -->
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="text-center max-w-700 mx-auto mb-5">
            <span class="text-uppercase fw-bold text-copper small"><?= htmlspecialchars(get_setting('home_certs_badge', 'Global Compliance')) ?></span>
            <h2 class="fw-bold mt-1"><?= htmlspecialchars(get_setting('home_certs_title', 'International Accreditations & Certifications')) ?></h2>
            <p class="text-muted"><?= htmlspecialchars(get_setting('home_certs_sub', 'Rigorous third-party certifications safeguarding your supply chain peace of mind.')) ?></p>
        </div>

        <div class="row g-4">
            <?php foreach ($certificates as $cert): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="cert-card">
                        <div class="cert-icon-badge">
                            <i class="fas fa-stamp"></i>
                        </div>
                        <h5 class="fw-bold mb-2"><?= htmlspecialchars($cert['title']) ?></h5>
                        <div class="cert-number-badge"><?= htmlspecialchars($cert['certificate_number']) ?></div>
                        <p class="small text-muted mb-2"><?= htmlspecialchars($cert['description']) ?></p>
                        <small class="text-copper fw-bold mt-auto"><?= htmlspecialchars($cert['issuing_organization']) ?></small>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>





<?php require_once __DIR__ . '/includes/footer.php'; ?>
