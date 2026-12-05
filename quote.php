<?php
/**
 * International Product Quotation Request (RFQ Portal)
 * Rudraksh Global Company
 */

$pageTitle = "Request an International Product Quotation | Rudraksh Global";
$pageDescription = "Submit an international RFQ for precision architectural hardware, stainless steel bathware, or composite GFRP infrastructure rebars. Fast 24-hour quotation turnaround.";

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

// Authentication Check: Users must log in before requesting an RFQ quotation
if (!is_user_logged_in() && !isUserLoggedIn()) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? (BASE_URL . 'quote.php');
    flash_set('warning', 'Please sign in or register before requesting an international quotation (RFQ).');
    redirect(BASE_URL . 'login.php');
}

$successMessage = '';
$errorMessage = '';
$generatedRFQ = '';

$prefillProductId = (int)($_GET['product'] ?? 0);
$prefillProduct = $prefillProductId > 0 ? getProductDetail($prefillProductId) : null;

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!verifyCSRFToken($token)) {
        $errorMessage = 'Invalid security session. Please refresh and try again.';
    } else {
        $fullName = sanitize($_POST['full_name'] ?? '');
        $companyName = sanitize($_POST['company_name'] ?? '');
        $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $phone = sanitize($_POST['phone'] ?? '');
        $country = sanitize($_POST['country'] ?? '');
        $productCategory = sanitize($_POST['product_category'] ?? '');
        $productId = !empty($_POST['product_id']) ? (int)$_POST['product_id'] : null;
        $productName = sanitize($_POST['product_name'] ?? '');
        $quantity = sanitize($_POST['quantity'] ?? '');
        $shippingTerms = sanitize($_POST['shipping_terms'] ?? 'CIF');
        $destinationPort = sanitize($_POST['destination_port'] ?? '');
        $message = sanitize($_POST['message'] ?? '');

        if (!$fullName || !$companyName || !$email || !$phone || !$country || !$quantity || !$message) {
            $errorMessage = 'Please complete all required fields.';
        } else {
            // Handle optional file attachment
            $attachmentFilename = null;
            if (!empty($_FILES['attachment']['name']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
                $allowedExtensions = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'zip'];
                $fileInfo = pathinfo($_FILES['attachment']['name']);
                $ext = strtolower($fileInfo['extension'] ?? '');

                if (in_array($ext, $allowedExtensions)) {
                    if ($_FILES['attachment']['size'] <= 10 * 1024 * 1024) { // 10MB limit
                        $newFilename = 'rfq_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                        $uploadDest = ROOT_PATH . 'uploads/documents/' . $newFilename;
                        if (move_uploaded_file($_FILES['attachment']['tmp_name'], $uploadDest)) {
                            $attachmentFilename = $newFilename;
                        }
                    } else {
                        $errorMessage = 'Attachment size exceeds 10MB limit.';
                    }
                } else {
                    $errorMessage = 'Invalid file format. Allowed: PDF, Word, Images, ZIP.';
                }
            }

            if (empty($errorMessage)) {
                try {
                    $db = getDB();
                    $rfqCode = generateRFQNumber();
                    $userId = isUserLoggedIn() ? getCurrentUser()['id'] : null;

                    $stmt = $db->prepare("
                        INSERT INTO quotes (
                            rfq_code, user_id, full_name, company_name, email, phone, country,
                            product_category, product_id, product_name, quantity, shipping_terms,
                            destination_port, message, attachment, status
                        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'New')
                    ");

                    $stmt->execute([
                        $rfqCode, $userId, $fullName, $companyName, $email, $phone, $country,
                        $productCategory, $productId, $productName, $quantity, $shippingTerms,
                        $destinationPort, $message, $attachmentFilename
                    ]);

                    $generatedRFQ = $rfqCode;
                    $successMessage = "Your quotation inquiry has been successfully lodged under Reference #{$rfqCode}. Our export trade desk will revert within 24 business hours.";
                } catch (Exception $e) {
                    $errorMessage = 'A database error occurred: ' . $e->getMessage();
                }
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';

// Fetch all active products for the dropdown selector
try {
    $db = getDB();
    $prodListStmt = $db->query("SELECT id, product_name, product_code, category_id FROM products WHERE status = 'Active' ORDER BY category_id, product_name ASC");
    $allCatalogProducts = $prodListStmt->fetchAll();
} catch (Exception $e) {
    $allCatalogProducts = [];
}
?>

<!-- Header Banner -->
<section class="py-5 text-white" style="background: radial-gradient(circle at right, #1f2732 0%, var(--primary-dark) 100%);">
    <div class="container py-3">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark px-3 py-1 rounded-pill mb-2 fw-bold" style="background: var(--copper) !important; color: #FFF !important;">
                    Direct Manufacturer Value
                </span>
                <h1 class="display-6 fw-bold text-white mb-2">Request an Export Quotation (RFQ)</h1>
                <p class="text-secondary mb-0">
                    Receive comprehensive FOB or CIF pricing with freight calculations, lead times, and testing data sheets.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="<?= BASE_URL ?>meeting.php" class="btn btn-outline-light rounded-pill px-4 py-2 fw-bold">
                    <i class="far fa-calendar-alt me-1"></i> Prefer a Live Meeting?
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Form Container -->
<section class="py-5" style="background-color: var(--background);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <?php if (!empty($successMessage)): ?>
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden mb-5">
                        <div class="card-body p-5 text-center bg-white">
                            <div class="mb-4">
                                <i class="fas fa-check-circle text-success" style="font-size: 70px;"></i>
                            </div>
                            <h2 class="fw-bold mb-2 text-dark">Quotation Request Received!</h2>
                            <p class="text-muted lead fs-6 max-w-600 mx-auto">
                                <?= $successMessage ?>
                            </p>
                            <div class="bg-light p-3 rounded-3 d-inline-block border my-3">
                                <span class="small text-muted d-block">Your Unique Inquiry Number:</span>
                                <span class="fs-4 fw-bold text-copper font-monospace"><?= htmlspecialchars($generatedRFQ) ?></span>
                            </div>
                            <div class="d-flex justify-content-center gap-3 mt-4">
                                <a href="<?= BASE_URL ?>products.php" class="btn btn-dark rounded-pill px-4 py-2">
                                    Continue Browsing
                                </a>
                                <?php if (isUserLoggedIn()): ?>
                                    <a href="<?= BASE_URL ?>user/inquiries.php" class="btn btn-warning rounded-pill px-4 py-2 text-white" style="background: var(--copper); border-color: var(--copper);">
                                        Track in My Dashboard
                                    </a>
                                <?php else: ?>
                                    <a href="<?= BASE_URL ?>register.php" class="btn btn-outline-secondary rounded-pill px-4 py-2">
                                        Create Account to Track RFQ
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php else: ?>

                    <?php if (!empty($errorMessage)): ?>
                        <div class="alert alert-danger shadow-sm rounded-3 mb-4">
                            <i class="fas fa-exclamation-circle me-2"></i> <?= htmlspecialchars($errorMessage) ?>
                        </div>
                    <?php endif; ?>

                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-body p-4 p-md-5 bg-white">
                            <h3 class="fw-bold text-dark mb-1">Commercial RFQ Details</h3>
                            <p class="text-muted small mb-4">Fill in your requirements below. Required fields are marked with <span class="text-danger">*</span></p>

                            <form action="<?= BASE_URL ?>quote.php" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">

                                <?php $loginUser = isUserLoggedIn() ? getCurrentUser() : null; ?>
                                <h5 class="fw-bold text-copper mb-3 border-bottom pb-2">1. Company & Contact Information</h5>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                        <input type="text" name="full_name" class="form-control" required value="<?= htmlspecialchars($_POST['full_name'] ?? ($loginUser['full_name'] ?? '')) ?>" placeholder="e.g. Robert Smith">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Company / Organization Name <span class="text-danger">*</span></label>
                                        <input type="text" name="company_name" class="form-control" required value="<?= htmlspecialchars($_POST['company_name'] ?? ($loginUser['company_name'] ?? '')) ?>" placeholder="e.g. Smith Architectural Supplies Ltd">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Corporate Email <span class="text-danger">*</span></label>
                                        <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($_POST['email'] ?? ($loginUser['email'] ?? '')) ?>" placeholder="name@company.com">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Phone / WhatsApp Number <span class="text-danger">*</span></label>
                                        <input type="text" name="phone" class="form-control" required value="<?= htmlspecialchars($_POST['phone'] ?? ($loginUser['mobile'] ?? '')) ?>" placeholder="+1 555 123 4567">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Destination Country <span class="text-danger">*</span></label>
                                        <input type="text" name="country" class="form-control" required value="<?= htmlspecialchars($_POST['country'] ?? ($loginUser['country'] ?? '')) ?>" placeholder="e.g. United States, Germany, UAE">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Discharge / Destination Port</label>
                                        <input type="text" name="destination_port" class="form-control" value="<?= htmlspecialchars($_POST['destination_port'] ?? '') ?>" placeholder="e.g. Port of Los Angeles / Jebel Ali / Hamburg">
                                    </div>
                                </div>

                                <h5 class="fw-bold text-copper mb-3 border-bottom pb-2">2. Product Specifications & Volume</h5>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-4">
                                        <label class="form-label">Product Category <span class="text-danger">*</span></label>
                                        <select name="product_category" id="quoteCategorySelect" class="form-select" required>
                                            <option value="">Select Category</option>
                                            <option value="Hardware" <?= ($prefillProduct && $prefillProduct['category_slug'] === 'hardware') ? 'selected' : '' ?>>Hardware</option>
                                            <option value="Bathware" <?= ($prefillProduct && $prefillProduct['category_slug'] === 'bathware') ? 'selected' : '' ?>>Bathware</option>
                                            <option value="Composite" <?= ($prefillProduct && $prefillProduct['category_slug'] === 'composite') ? 'selected' : '' ?>>Composite</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Catalog Product (Optional)</label>
                                        <select name="product_id" id="quoteProductSelect" class="form-select">
                                            <option value="">Choose from catalog...</option>
                                            <?php foreach ($allCatalogProducts as $cp): ?>
                                                <option value="<?= $cp['id'] ?>" <?= ($prefillProduct && $prefillProduct['id'] === $cp['id']) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($cp['product_code']) ?> - <?= htmlspecialchars(mb_strimwidth($cp['product_name'], 0, 35, '...')) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Product Name / Custom Code</label>
                                        <input type="text" name="product_name" id="quoteProductName" class="form-control" value="<?= htmlspecialchars($prefillProduct ? $prefillProduct['product_name'] : '') ?>" placeholder="Specific item or OEM part">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Estimated Order Quantity <span class="text-danger">*</span></label>
                                        <input type="text" name="quantity" class="form-control" required value="<?= htmlspecialchars($_POST['quantity'] ?? '') ?>" placeholder="e.g. 5,000 Pcs / 2 FCL Containers / 10,000 Meters">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Preferred Incoterm</label>
                                        <select name="shipping_terms" class="form-select">
                                            <option value="CIF" selected>CIF (Cost, Insurance & Freight) - Recommended</option>
                                            <option value="FOB">FOB (Free on Board - Mundra/Kandla Port)</option>
                                            <option value="CFR">CFR (Cost and Freight)</option>
                                            <option value="DDP">DDP (Delivered Duty Paid)</option>
                                            <option value="EXW">EXW (Ex-Works Factory Rajkot)</option>
                                        </select>
                                    </div>
                                </div>

                                <h5 class="fw-bold text-copper mb-3 border-bottom pb-2">3. Technical Requirements & Attachments</h5>
                                <div class="row g-3 mb-4">
                                    <div class="col-12">
                                        <label class="form-label">Detailed Requirements & Notes <span class="text-danger">*</span></label>
                                        <textarea name="message" class="form-control" rows="4" required placeholder="Specify dimensions, surface finish, packaging preferences, required delivery timeframe, or testing standards..."><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Attach Drawings / Specification PDF (Optional)</label>
                                        <input type="file" name="attachment" class="form-control">
                                        <small class="text-muted">Accepted formats: PDF, DOC, DOCX, JPG, PNG, ZIP. Max file size: 10MB.</small>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                    <div class="small text-muted">
                                        <i class="fas fa-lock text-success me-1"></i> Your information is protected under international NDA terms.
                                    </div>
                                    <button type="submit" class="btn btn-warning px-5 py-3 fw-bold rounded-pill text-white shadow" style="background: var(--copper); border-color: var(--copper);">
                                        <i class="fas fa-paper-plane me-2"></i> Submit RFQ
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
