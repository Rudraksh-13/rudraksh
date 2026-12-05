<?php
/**
 * Contact Us Page
 * Rudraksh Global Company
 */

$pageTitle = "Contact Rudraksh Global Company | Rajkot HQ & Global Trade Desk";
$pageDescription = "Get in touch with Rudraksh Global Company. Direct factory contact, corporate emails, WhatsApp hotline, and interactive map of our Rajkot manufacturing facilities.";

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$successMessage = '';
$errorMessage = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!verifyCSRFToken($token)) {
        $errorMessage = 'Invalid session token. Please try again.';
    } else {
        $name = sanitize($_POST['name'] ?? '');
        $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $phone = sanitize($_POST['phone'] ?? '');
        $companyName = sanitize($_POST['company_name'] ?? '');
        $country = sanitize($_POST['country'] ?? '');
        $subject = sanitize($_POST['subject'] ?? '');
        $message = sanitize($_POST['message'] ?? '');

        if (!$name || !$email || !$subject || !$message) {
            $errorMessage = 'Please complete all required fields.';
        } else {
            try {
                $db = getDB();
                $stmt = $db->prepare("
                    INSERT INTO contact_messages (name, email, phone, company, company_name, country, subject, message)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$name, $email, $phone, $companyName, $companyName, $country, $subject, $message]);

                $successMessage = "Thank you for reaching out, {$name}. Your message has been sent to our export management team. We will respond promptly.";
            } catch (Exception $e) {
                $errorMessage = 'Database error: ' . $e->getMessage();
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- Header Banner -->
<section class="py-5 text-white" style="background: radial-gradient(circle at right, #1f2732 0%, var(--primary-dark) 100%);">
    <div class="container py-3">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark px-3 py-1 rounded-pill mb-2 fw-bold" style="background: var(--copper) !important; color: #FFF !important;">
                    <?= htmlspecialchars(getSetting('contact_banner_badge', 'We are Here to Help')) ?>
                </span>
                <h1 class="display-6 fw-bold text-white mb-2"><?= htmlspecialchars(getSetting('contact_banner_title', 'Contact Rudraksh Global')) ?></h1>
                <p class="text-secondary mb-0">
                    <?= htmlspecialchars(getSetting('contact_banner_sub', 'Connect with our export desk, schedule a visit to our Rajkot manufacturing plant, or send an inquiry.')) ?>
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Info Cards & Form Section -->
<section class="py-5" style="background-color: var(--background);">
    <div class="container">
        <!-- 3 Contact Information Cards -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm border text-center h-100">
                    <div class="feature-icon-circle mx-auto">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Corporate Headquarters &amp; Factory</h5>
                    <p class="text-muted small mb-1">
                        <?= htmlspecialchars(getSetting('company_address', COMPANY_ADDRESS)) ?>
                    </p>
                    <?php $factoryAddr = getSetting('factory_address', ''); if (!empty($factoryAddr) && $factoryAddr !== getSetting('company_address', '')): ?>
                        <p class="text-muted small mb-0 mt-2 pt-2 border-top">
                            <strong>Plant:</strong> <?= htmlspecialchars($factoryAddr) ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm border text-center h-100">
                    <div class="feature-icon-circle mx-auto">
                        <i class="fas fa-envelope-open-text"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Direct Export Inquiries</h5>
                    <p class="text-muted small mb-1">
                        General: <a href="mailto:<?= getSetting('company_email', COMPANY_EMAIL) ?>"><?= getSetting('company_email', COMPANY_EMAIL) ?></a>
                    </p>
                    <p class="text-muted small mb-0">
                        Sales Desk: <a href="mailto:<?= getSetting('sales_email', COMPANY_SALES_EMAIL) ?>" class="text-copper fw-bold"><?= getSetting('sales_email', COMPANY_SALES_EMAIL) ?></a>
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm border text-center h-100">
                    <div class="feature-icon-circle mx-auto">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Phone &amp; WhatsApp Support</h5>
                    <p class="text-muted small mb-1">
                        Voice: <a href="tel:<?= getSetting('company_phone', COMPANY_PHONE) ?>"><?= getSetting('company_phone', COMPANY_PHONE) ?></a>
                    </p>
                    <p class="text-muted small mb-0">
                        WhatsApp: <a href="https://wa.me/<?= str_replace(['+', ' '], '', getSetting('company_whatsapp', COMPANY_WHATSAPP)) ?>" target="_blank" class="text-success fw-bold"><?= getSetting('company_whatsapp', COMPANY_WHATSAPP) ?></a>
                    </p>
                    <?php $bizHours = getSetting('business_hours', ''); if (!empty($bizHours)): ?>
                        <p class="text-muted small mb-0 mt-2 pt-2 border-top" style="font-size: 11px;">
                            <i class="far fa-clock text-copper me-1"></i><?= htmlspecialchars($bizHours) ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php
        // Render additional dynamic contact cards added from Admin Panel
        $extraCardsRaw = getSetting('contact_extra_cards', '');
        $extraCards = !empty($extraCardsRaw) ? json_decode($extraCardsRaw, true) : [];
        if (is_array($extraCards)) {
            $extraCards = array_filter($extraCards, fn($c) => ($c['status'] ?? 'Active') === 'Active');
        } else {
            $extraCards = [];
        }
        if (!empty($extraCards)):
        ?>
            <div class="row g-4 mb-5">
                <?php foreach ($extraCards as $ec): ?>
                    <div class="col-md-4">
                        <div class="p-4 bg-white rounded-4 shadow-sm border text-center h-100">
                            <div class="feature-icon-circle mx-auto">
                                <i class="<?= htmlspecialchars($ec['icon'] ?? 'fas fa-building') ?>"></i>
                            </div>
                            <h5 class="fw-bold mb-1"><?= htmlspecialchars($ec['title'] ?? '') ?></h5>
                            <?php if (!empty($ec['role'])): ?>
                                <p class="text-copper small fw-semibold mb-2"><?= htmlspecialchars($ec['role']) ?></p>
                            <?php endif; ?>
                            <?php if (!empty($ec['address'])): ?>
                                <p class="text-muted small mb-2"><?= htmlspecialchars($ec['address']) ?></p>
                            <?php endif; ?>
                            <?php if (!empty($ec['phone'])): ?>
                                <p class="text-muted small mb-1">
                                    <i class="fas fa-phone-alt text-copper me-1"></i>
                                    <a href="tel:<?= htmlspecialchars($ec['phone']) ?>"><?= htmlspecialchars($ec['phone']) ?></a>
                                </p>
                            <?php endif; ?>
                            <?php if (!empty($ec['email'])): ?>
                                <p class="text-muted small mb-0">
                                    <i class="fas fa-envelope text-primary me-1"></i>
                                    <a href="mailto:<?= htmlspecialchars($ec['email']) ?>"><?= htmlspecialchars($ec['email']) ?></a>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php
            $showPlantSection = getSetting('contact_show_plant_map', '1') !== '0';
            $showPortBox      = getSetting('contact_show_port_box', '1') !== '0';
        ?>
        <div class="row g-5">
            <!-- Contact Form -->
            <div class="<?= $showPlantSection ? 'col-lg-7' : 'col-12' ?>">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                    <div class="card-body p-4 p-md-5 bg-white">
                        <h3 class="fw-bold text-dark mb-1">Send Us a Direct Message</h3>
                        <p class="text-muted small mb-4">Our international export officers typically respond within 6-12 hours.</p>

                        <?php if (!empty($successMessage)): ?>
                            <div class="alert alert-success shadow-sm rounded-3 mb-4">
                                <i class="fas fa-check-circle me-2"></i> <?= htmlspecialchars($successMessage) ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($errorMessage)): ?>
                            <div class="alert alert-danger shadow-sm rounded-3 mb-4">
                                <i class="fas fa-exclamation-circle me-2"></i> <?= htmlspecialchars($errorMessage) ?>
                            </div>
                        <?php endif; ?>

                        <form action="<?= BASE_URL ?>contact.php" method="POST">
                            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($_POST['name'] ?? (isUserLoggedIn() ? getCurrentUser()['full_name'] : '')) ?>" placeholder="e.g. Michael Chen">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($_POST['email'] ?? (isUserLoggedIn() ? getCurrentUser()['email'] : '')) ?>" placeholder="chen@company.com">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Phone / WhatsApp</label>
                                    <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($_POST['phone'] ?? (isUserLoggedIn() ? getCurrentUser()['mobile'] : '')) ?>" placeholder="+65 6789 0123">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Company Name</label>
                                    <input type="text" name="company_name" class="form-control" value="<?= htmlspecialchars($_POST['company_name'] ?? (isUserLoggedIn() ? (getCurrentUser()['company_name'] ?? '') : '')) ?>" placeholder="Company Ltd">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Country</label>
                                    <input type="text" name="country" class="form-control" value="<?= htmlspecialchars($_POST['country'] ?? (isUserLoggedIn() ? (getCurrentUser()['country'] ?? '') : '')) ?>" placeholder="e.g. Singapore">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Subject <span class="text-danger">*</span></label>
                                    <input type="text" name="subject" class="form-control" required value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>" placeholder="e.g. Dealership Inquiry / Product Samples">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Message <span class="text-danger">*</span></label>
                                    <textarea name="message" class="form-control" rows="4" required placeholder="How can our export team assist your business?"><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-warning px-5 py-3 fw-bold rounded-pill text-white shadow" style="background: var(--copper); border-color: var(--copper);">
                                        <i class="fas fa-paper-plane me-2"></i> Send Message
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <?php if ($showPlantSection): ?>
            <!-- Map & Factory Details -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                    <div class="card-body p-4 bg-white d-flex flex-column">
                        <h4 class="fw-bold mb-3 text-dark"><?= htmlspecialchars(getSetting('contact_plant_title', 'Manufacturing Plant Location')) ?></h4>
                        <?php 
                        $mapEmbed = getSetting('google_maps_embed', '');
                        if (preg_match('/src=["\']([^"\']+)["\']/', $mapEmbed, $m)) {
                            $mapSrc = $m[1];
                        } elseif (strpos($mapEmbed, 'http') === 0) {
                            $mapSrc = $mapEmbed;
                        } else {
                            $mapSrc = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d118228.98926978434!2d70.7388939!3d22.2736308!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3959c98ac71cdf0f%3A0x76dd15cfbe93ad3b!2sRajkot%2C%20Gujarat!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin';
                        }
                        ?>
                        <div class="ratio ratio-4x3 rounded-3 overflow-hidden border <?= $showPortBox ? 'mb-3' : 'mb-0' ?> flex-grow-1">
                            <iframe 
                                src="<?= htmlspecialchars($mapSrc) ?>" 
                                style="border:0;" 
                                allowfullscreen="" 
                                loading="lazy" 
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>

                        <?php if ($showPortBox): ?>
                        <div class="bg-light p-3 rounded-3 border">
                            <h6 class="fw-bold mb-1"><i class="fas fa-truck-loading text-copper me-2"></i> <?= htmlspecialchars(getSetting('contact_port_title', 'Inland Port Connectivity')) ?></h6>
                            <p class="small text-muted mb-0">
                                <?= htmlspecialchars(getSetting('contact_port_desc', 'Direct expressway access to Mundra Port (320 km) and Kandla Port (260 km). Inland container depot (ICD) rail connectivity located right in Rajkot.')) ?>
                            </p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
