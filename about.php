<?php
/**
 * Company Profile / About Us Page
 * Rudraksh Global Company
 */

$pageTitle = "Company Profile & Export Heritage | Rudraksh Global Company";
$pageDescription = "Discover the story, vision, manufacturing capabilities, and global export infrastructure of Rudraksh Global Company.";

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/header.php';

$certificates = getCertificates();
$companyBrochure = getSetting('company_brochure_pdf', '');
?>

<!-- 1. Hero Page Banner -->
<section class="py-5 text-white" style="background: radial-gradient(circle at right, #1f2732 0%, var(--primary-dark) 100%);">
    <div class="container py-4">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark px-3 py-1 rounded-pill mb-2 fw-bold" style="background: var(--copper) !important; color: #FFF !important;">
                    <?= htmlspecialchars(getSetting('about_badge', 'Established 2008 • Rajkot, Gujarat, India')) ?>
                </span>
                <h1 class="display-5 fw-bold text-white mb-2">
                    <?= htmlspecialchars(getSetting('about_title', 'Company Profile & Export Infrastructure')) ?>
                </h1>
                <p class="lead text-secondary mb-0">
                    <?= htmlspecialchars(getSetting('about_subtitle', 'A premier Indian export manufacturer bridging industrial precision with global trade reliability.')) ?>
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-4 mt-lg-0 d-flex flex-wrap gap-2 justify-content-lg-end">
                <?php if ($companyBrochure && file_exists(__DIR__ . '/assets/uploads/brochures/' . $companyBrochure)): ?>
                    <a href="<?= BASE_URL ?>assets/uploads/brochures/<?= htmlspecialchars($companyBrochure) ?>" target="_blank" class="btn btn-outline-light rounded-pill px-3 py-2 fw-bold">
                        <i class="fas fa-file-pdf me-1 text-danger"></i> Brochure PDF
                    </a>
                <?php endif; ?>
                <a href="<?= BASE_URL ?><?= htmlspecialchars(getSetting('about_hero_btn_url', 'quote.php')) ?>" class="btn btn-warning rounded-pill px-4 py-2 fw-bold text-white" style="background: var(--copper); border-color: var(--copper);">
                    <i class="fas fa-file-invoice me-1"></i> <?= htmlspecialchars(getSetting('about_hero_btn_text', 'Request Quote')) ?>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 2. Company Introduction & Our Story -->
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="text-uppercase fw-bold text-copper small"><?= htmlspecialchars(getSetting('about_story_badge', 'Our Heritage')) ?></span>
                <h2 class="display-6 fw-bold mt-1 mb-3"><?= htmlspecialchars(getSetting('about_story_heading', 'Our Story of Continuous Innovation')) ?></h2>
                <p class="text-body lead fs-6">
                    <?= nl2br(htmlspecialchars(getSetting('our_story', getSetting('about_content_1', 'Established in 2008 in the vibrant engineering hub of Rajkot, Gujarat, Rudraksh Global began as a specialized precision hardware facility. Over nearly two decades of continuous innovation and technological advancement, we expanded our footprint into luxury commercial bathware and cutting-edge structural composite engineering (GFRP).')))) ?>
                </p>
                <p class="text-muted small">
                    <?= nl2br(htmlspecialchars(getSetting('about_content_2', 'Today, our export infrastructure spans three integrated production facilities in Shapar (Veraval) GIDC Industrial Estate, Rajkot. Combining German-precision CNC turn-mill stations, automated continuous pultrusion machines, high-purity brass casting foundries, and eco-compliant PVD electroplating chambers, we supply top architectural firms, construction conglomerates, and import distributors across 50+ countries.'))) ?>
                </p>
            </div>
            <div class="col-lg-6">
                <div class="position-relative">
                    <?php 
                    $aboutImg = getSetting('about_image', 'p31.jpeg');
                    $imgPath = (strpos($aboutImg, '/') !== false || strpos($aboutImg, 'http') === 0) ? $aboutImg : BASE_URL . 'assets/images/products/' . $aboutImg;
                    ?>
                    <img src="<?= htmlspecialchars($imgPath) ?>" alt="Rudraksh Facility" class="img-fluid rounded-4 shadow-md w-100" style="height: 380px; object-fit: cover;" onerror="this.src='<?= BASE_URL ?>assets/images/products/p31.jpeg'">
                    <div class="position-absolute top-0 start-0 m-3 p-3 bg-white rounded-3 shadow-sm border border-light">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-award text-copper fs-2"></i>
                            <div>
                                <h6 class="mb-0 fw-bold"><?= htmlspecialchars(getSetting('about_story_award_title', 'Star Export House')) ?></h6>
                                <small class="text-muted"><?= htmlspecialchars(getSetting('about_story_award_sub', 'Govt. of India Recognized')) ?></small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. Vision, Mission & Company Values -->
<section class="py-5" style="background-color: var(--background);">
    <div class="container py-4">
        <div class="row g-4">
            <!-- Vision -->
            <div class="col-lg-4">
                <div class="p-4 bg-white rounded-4 shadow-sm border h-100">
                    <div class="feature-icon-circle">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3 class="fw-bold mb-3">Our Vision</h3>
                    <p class="text-muted mb-0">
                        <?= nl2br(htmlspecialchars(getSetting('vision', getSetting('about_vision', 'To be the most trusted and preferred international manufacturing partner for hardware, bathware, and composite engineering solutions, distinguished by exceptional quality, ethical trade practices, and sustainable innovation.')))) ?>
                    </p>
                </div>
            </div>

            <!-- Mission -->
            <div class="col-lg-4">
                <div class="p-4 bg-white rounded-4 shadow-sm border h-100">
                    <div class="feature-icon-circle">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3 class="fw-bold mb-3">Our Mission</h3>
                    <p class="text-muted mb-0">
                        <?= nl2br(htmlspecialchars(getSetting('mission', getSetting('about_mission', 'To manufacture and deliver zero-defect precision products that meet and exceed international specifications (ASTM, EN, CE, ISO), ensuring seamless global supply chains, direct manufacturer value, and long-term client relationships across all continents.')))) ?>
                    </p>
                </div>
            </div>

            <!-- Core Values -->
            <div class="col-lg-4">
                <div class="p-4 bg-white rounded-4 shadow-sm border h-100">
                    <div class="feature-icon-circle">
                        <i class="fas fa-gem"></i>
                    </div>
                    <h3 class="fw-bold mb-3">Core Values</h3>
                    <ul class="list-unstyled text-muted mb-0 small">
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-copper me-2"></i> 
                            <strong><?= htmlspecialchars(getSetting('about_val_1_title', 'Integrity')) ?>:</strong> 
                            <?= htmlspecialchars(getSetting('about_val_1_desc', '100% transparent trade contracts & clear specs.')) ?>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-copper me-2"></i> 
                            <strong><?= htmlspecialchars(getSetting('about_val_2_title', 'Zero-Defect Quality')) ?>:</strong> 
                            <?= htmlspecialchars(getSetting('about_val_2_desc', 'Strict inline optical & lab testing.')) ?>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-copper me-2"></i> 
                            <strong><?= htmlspecialchars(getSetting('about_val_3_title', 'Punctuality')) ?>:</strong> 
                            <?= htmlspecialchars(getSetting('about_val_3_desc', 'Strict dispatch deadlines honoring LC terms.')) ?>
                        </li>
                        <li>
                            <i class="fas fa-check-circle text-copper me-2"></i> 
                            <strong><?= htmlspecialchars(getSetting('about_val_4_title', 'Client Partnership')) ?>:</strong> 
                            <?= htmlspecialchars(getSetting('about_val_4_desc', 'Proactive OEM custom design collaboration.')) ?>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. Manufacturing Capabilities & Production Prowess -->
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="text-center max-w-700 mx-auto mb-5">
            <span class="text-uppercase fw-bold text-copper small"><?= htmlspecialchars(getSetting('about_mfg_badge', 'Our Production Prowess')) ?></span>
            <h2 class="fw-bold mt-1"><?= htmlspecialchars(getSetting('about_mfg_title', 'Manufacturing & Technical Capabilities')) ?></h2>
            <p class="text-muted"><?= htmlspecialchars(getSetting('about_mfg_subtitle', 'Vertical integration from raw alloy ingot to finished export palletization.')) ?></p>
        </div>

        <div class="row g-4">
            <!-- Division 1 -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                    <img src="<?= BASE_URL ?>assets/images/products/<?= htmlspecialchars(getSetting('about_mfg_d1_img', 'p8.jpeg')) ?>" alt="Hardware Division" style="height: 220px; object-fit: cover;" onerror="this.src='<?= BASE_URL ?>assets/images/products/p8.jpeg'">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-2"><?= htmlspecialchars(getSetting('about_mfg_d1_title', 'Hardware Fabrication')) ?></h4>
                        <p class="small text-muted mb-3">
                            <?= htmlspecialchars(getSetting('about_mfg_d1_desc', 'Equipped with high-tonnage pressure die-casting, high-speed multi-axis CNC turn mills, robotic buffing machines, and automated multi-layer electroplating lines.')) ?>
                        </p>
                        <div class="small fw-bold text-copper"><?= htmlspecialchars(getSetting('about_mfg_d1_cap', 'Capacity: 450,000 units/month')) ?></div>
                    </div>
                </div>
            </div>

            <!-- Division 2 -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                    <img src="<?= BASE_URL ?>assets/images/products/<?= htmlspecialchars(getSetting('about_mfg_d2_img', 'p1.jpeg')) ?>" alt="Bathware Division" style="height: 220px; object-fit: cover;" onerror="this.src='<?= BASE_URL ?>assets/images/products/p1.jpeg'">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-2"><?= htmlspecialchars(getSetting('about_mfg_d2_title', 'Bathware & Sanitary Suite')) ?></h4>
                        <p class="small text-muted mb-3">
                            <?= htmlspecialchars(getSetting('about_mfg_d2_desc', 'Specialized in cold drawing, high-frequency TIG welding of AISI 304/316 tubes, vacuum Physical Vapor Deposition (PVD) coating, and 100% pneumatic leak testing.')) ?>
                        </p>
                        <div class="small fw-bold text-copper"><?= htmlspecialchars(getSetting('about_mfg_d2_cap', 'Capacity: 120,000 units/month')) ?></div>
                    </div>
                </div>
            </div>

            <!-- Division 3 -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                    <img src="<?= BASE_URL ?>assets/images/products/<?= htmlspecialchars(getSetting('about_mfg_d3_img', 'p22.jpeg')) ?>" alt="Composite Division" style="height: 220px; object-fit: cover;" onerror="this.src='<?= BASE_URL ?>assets/images/products/p22.jpeg'">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-2"><?= htmlspecialchars(getSetting('about_mfg_d3_title', 'Structural GFRP Composites')) ?></h4>
                        <p class="small text-muted mb-3">
                            <?= htmlspecialchars(getSetting('about_mfg_d3_desc', 'High-speed automated continuous pultrusion lines producing corrosion-proof glass fiber reinforced polymer rebar coils, wire mesh grids, and solid construction tendons.')) ?>
                        </p>
                        <div class="small fw-bold text-copper"><?= htmlspecialchars(getSetting('about_mfg_d3_cap', 'Capacity: 1,000 Tonnes/month')) ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. Company Milestones Timeline -->
<section class="py-5" style="background-color: var(--background);">
    <div class="container py-4">
        <div class="text-center max-w-700 mx-auto mb-5">
            <span class="text-uppercase fw-bold text-copper small"><?= htmlspecialchars(getSetting('about_milestones_badge', 'Our Evolution')) ?></span>
            <h2 class="fw-bold mt-1"><?= htmlspecialchars(getSetting('about_milestones_title', 'Key Company Milestones')) ?></h2>
            <p class="text-muted"><?= htmlspecialchars(getSetting('about_milestones_subtitle', 'A timeline of steady expansion and international trade triumphs.')) ?></p>
        </div>

        <div class="row g-4">
            <div class="col-md-3 col-6">
                <div class="p-3 bg-white rounded-4 shadow-sm border text-center h-100">
                    <div class="display-6 fw-bold text-copper mb-2"><?= htmlspecialchars(getSetting('about_ms1_year', '2008')) ?></div>
                    <h6 class="fw-bold mb-1"><?= htmlspecialchars(getSetting('about_ms1_title', 'Company Founded')) ?></h6>
                    <p class="small text-muted mb-0"><?= htmlspecialchars(getSetting('about_ms1_desc', 'Began precision hardware manufacturing with 12 CNC stations in Rajkot.')) ?></p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3 bg-white rounded-4 shadow-sm border text-center h-100">
                    <div class="display-6 fw-bold text-copper mb-2"><?= htmlspecialchars(getSetting('about_ms2_year', '2014')) ?></div>
                    <h6 class="fw-bold mb-1"><?= htmlspecialchars(getSetting('about_ms2_title', 'First Export Consignment')) ?></h6>
                    <p class="small text-muted mb-0"><?= htmlspecialchars(getSetting('about_ms2_desc', 'Dispatched full container load (FCL) of luxury bathware to the United Kingdom.')) ?></p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3 bg-white rounded-4 shadow-sm border text-center h-100">
                    <div class="display-6 fw-bold text-copper mb-2"><?= htmlspecialchars(getSetting('about_ms3_year', '2019')) ?></div>
                    <h6 class="fw-bold mb-1"><?= htmlspecialchars(getSetting('about_ms3_title', 'GFRP Composite Plant')) ?></h6>
                    <p class="small text-muted mb-0"><?= htmlspecialchars(getSetting('about_ms3_desc', 'Commissioned state-of-the-art pultrusion lines for structural infrastructure rebars.')) ?></p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3 bg-white rounded-4 shadow-sm border text-center h-100">
                    <div class="display-6 fw-bold text-copper mb-2"><?= htmlspecialchars(getSetting('about_ms4_year', '2026')) ?></div>
                    <h6 class="fw-bold mb-1"><?= htmlspecialchars(getSetting('about_ms4_title', 'Global Trade Network')) ?></h6>
                    <p class="small text-muted mb-0"><?= htmlspecialchars(getSetting('about_ms4_desc', 'Supplying 50+ countries with recognized Star Export House government status.')) ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6. Quality Accreditations & Certificates -->
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="text-center max-w-700 mx-auto mb-4">
            <span class="text-uppercase fw-bold text-copper small"><?= htmlspecialchars(getSetting('about_certs_badge', 'Compliance')) ?></span>
            <h2 class="fw-bold mt-1"><?= htmlspecialchars(getSetting('about_certs_title', 'Certificates of Quality Assurance')) ?></h2>
        </div>

        <div class="row g-4 justify-content-center">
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

<!-- 7. Corporate Profile Brochure Download Banner -->
<?php if ($companyBrochure && file_exists(__DIR__ . '/assets/uploads/brochures/' . $companyBrochure)): ?>
<section class="py-5 text-white" style="background: linear-gradient(135deg, #041B2F 0%, #1f2732 100%);">
    <div class="container py-3">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge px-3 py-1 rounded-pill mb-2 fw-bold" style="background: var(--copper) !important; color: #FFF !important;">
                    <i class="fas fa-file-pdf me-1"></i> Corporate Profile Dossier
                </span>
                <h3 class="fw-bold text-white mb-2"><?= htmlspecialchars(getSetting('company_brochure_title', 'Download Comprehensive Corporate Brochure')) ?></h3>
                <p class="text-secondary mb-0" style="color: #cbd5e1 !important;">
                    <?= htmlspecialchars(getSetting('company_brochure_desc', 'Get full technical data, complete export specifications, machine capacities, and alloy grades in one unified document.')) ?>
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="<?= BASE_URL ?>assets/uploads/brochures/<?= htmlspecialchars($companyBrochure) ?>" target="_blank" class="btn btn-warning rounded-pill px-4 py-3 fw-bold text-white shadow-sm" style="background: var(--copper); border-color: var(--copper);">
                    <i class="fas fa-cloud-download-alt me-2"></i> Download Profile (PDF)
                </a>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
