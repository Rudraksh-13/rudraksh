<?php
/**
 * Book Virtual Factory Meeting / Video Tour
 * Rudraksh Global Company
 */

$pageTitle = "Book a Virtual Meeting | Video Factory Tour | Rudraksh Global";
$pageDescription = "Schedule a one-on-one virtual meeting with our international export trade specialists and engineering directors.";

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

// Authentication Check: Users must log in before booking a virtual meeting
if (!is_user_logged_in() && !isUserLoggedIn()) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? (BASE_URL . 'meeting.php');
    flash_set('warning', 'Please sign in or register before scheduling a virtual meeting.');
    redirect(BASE_URL . 'login.php');
}

$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!verifyCSRFToken($token)) {
        $errorMessage = 'Invalid session token. Please try again.';
    } else {
        $name = sanitize($_POST['name'] ?? '');
        $companyName = sanitize($_POST['company_name'] ?? '');
        $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $phone = sanitize($_POST['phone'] ?? '');
        $country = sanitize($_POST['country'] ?? '');
        $meetingDate = sanitize($_POST['meeting_date'] ?? '');
        $meetingTime = sanitize($_POST['meeting_time'] ?? '');
        $meetingPurpose = sanitize($_POST['meeting_purpose'] ?? '');
        $message = sanitize($_POST['message'] ?? '');

        if (!$name || !$companyName || !$email || !$phone || !$country || !$meetingDate || !$meetingTime || !$meetingPurpose) {
            $errorMessage = 'Please complete all required fields.';
        } elseif (strtotime($meetingDate) < strtotime(date('Y-m-d'))) {
            $errorMessage = 'Please select a future meeting date.';
        } else {
            try {
                $db = getDB();
                $userId = isUserLoggedIn() ? getCurrentUser()['id'] : null;

                $stmt = $db->prepare("
                    INSERT INTO meetings (
                        user_id, name, company_name, email, phone, country,
                        meeting_date, meeting_time, meeting_purpose, message, status
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending')
                ");

                $stmt->execute([
                    $userId, $name, $companyName, $email, $phone, $country,
                    $meetingDate, $meetingTime, $meetingPurpose, $message
                ]);

                $successMessage = "Thank you, {$name}. Your video conference meeting request for {$meetingDate} ({$meetingTime}) has been registered. Our export coordinator will email your Google Meet / Zoom link shortly.";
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
                    Virtual Export Consultation
                </span>
                <h1 class="display-6 fw-bold text-white mb-2">Book a Live Meeting or Factory Tour</h1>
                <p class="text-secondary mb-0">
                    Connect directly with our Rajkot engineering leads and international sales directors via Google Meet or Zoom.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Meeting Booking Form Section -->
<section class="py-5" style="background-color: var(--background);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <?php if (!empty($successMessage)): ?>
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden mb-5">
                        <div class="card-body p-5 text-center bg-white">
                            <div class="mb-4">
                                <i class="far fa-calendar-check text-success" style="font-size: 70px;"></i>
                            </div>
                            <h2 class="fw-bold mb-2 text-dark">Meeting Slot Requested!</h2>
                            <p class="text-muted lead fs-6 max-w-600 mx-auto">
                                <?= $successMessage ?>
                            </p>
                            <div class="d-flex justify-content-center gap-3 mt-4">
                                <a href="<?= BASE_URL ?>" class="btn btn-dark rounded-pill px-4 py-2">
                                    Return to Home
                                </a>
                                <?php if (isUserLoggedIn()): ?>
                                    <a href="<?= BASE_URL ?>user/meetings.php" class="btn btn-warning rounded-pill px-4 py-2 text-white" style="background: var(--copper); border-color: var(--copper);">
                                        View in Dashboard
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
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div class="bg-light p-3 rounded-circle text-copper fs-3">
                                    <i class="far fa-clock"></i>
                                </div>
                                <div>
                                    <h4 class="fw-bold mb-0 text-dark">Schedule Your Video Session</h4>
                                    <small class="text-muted">Choose your preferred date, GMT time zone slot, and meeting focus.</small>
                                </div>
                            </div>

                            <form action="<?= BASE_URL ?>meeting.php" method="POST">
                                <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">

                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($_POST['name'] ?? (isUserLoggedIn() ? getCurrentUser()['full_name'] : '')) ?>" placeholder="e.g. Johnathan Davis">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Company Name <span class="text-danger">*</span></label>
                                        <input type="text" name="company_name" class="form-control" required value="<?= htmlspecialchars($_POST['company_name'] ?? (isUserLoggedIn() ? (getCurrentUser()['company_name'] ?? '') : '')) ?>" placeholder="e.g. EuroBuild GmbH">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Corporate Email <span class="text-danger">*</span></label>
                                        <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($_POST['email'] ?? (isUserLoggedIn() ? getCurrentUser()['email'] : '')) ?>" placeholder="name@company.com">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Phone / WhatsApp Number <span class="text-danger">*</span></label>
                                        <input type="text" name="phone" class="form-control" required value="<?= htmlspecialchars($_POST['phone'] ?? (isUserLoggedIn() ? getCurrentUser()['mobile'] : '')) ?>" placeholder="+44 20 7946 0912">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Your Country <span class="text-danger">*</span></label>
                                        <input type="text" name="country" class="form-control" required value="<?= htmlspecialchars($_POST['country'] ?? (isUserLoggedIn() ? (getCurrentUser()['country'] ?? '') : '')) ?>" placeholder="e.g. United Kingdom">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Meeting Purpose <span class="text-danger">*</span></label>
                                        <select name="meeting_purpose" class="form-select" required>
                                            <option value="">Select Purpose</option>
                                            <option value="Live Virtual Factory Tour">Live Virtual Factory Tour & Plant Inspection</option>
                                            <option value="Product Catalog & Finishes Discussion">Product Catalog & Finishes Discussion</option>
                                            <option value="OEM / Private Label Tooling Discussion">OEM / Private Label Tooling Discussion</option>
                                            <option value="Exclusive Country Dealership Inquiry">Exclusive Country Dealership Inquiry</option>
                                            <option value="Existing Project / Contract Review">Existing Project / Contract Review</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Preferred Date <span class="text-danger">*</span></label>
                                        <input type="date" name="meeting_date" class="form-control" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required value="<?= htmlspecialchars($_POST['meeting_date'] ?? date('Y-m-d', strtotime('+2 days'))) ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Preferred Time Slot (GMT / UTC) <span class="text-danger">*</span></label>
                                        <select name="meeting_time" class="form-select" required>
                                            <option value="09:00 - 09:30 GMT">09:00 - 09:30 GMT (Morning Europe / Middle East)</option>
                                            <option value="11:30 - 12:00 GMT">11:30 - 12:00 GMT (Midday EMEA)</option>
                                            <option value="14:00 - 14:30 GMT">14:00 - 14:30 GMT (Afternoon Europe / Morning US East)</option>
                                            <option value="16:00 - 16:30 GMT">16:00 - 16:30 GMT (Americas Friendly)</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Agenda / Specific Questions</label>
                                        <textarea name="message" class="form-control" rows="3" placeholder="Let us know what products or technical topics you'd like to focus on..."><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                    <small class="text-muted">
                                        <i class="fas fa-video text-copper me-1"></i> Hosted on Google Meet / Zoom with screen sharing.
                                    </small>
                                    <button type="submit" class="btn btn-warning px-5 py-3 fw-bold rounded-pill text-white shadow" style="background: var(--copper); border-color: var(--copper);">
                                        <i class="far fa-calendar-check me-2"></i> Confirm Booking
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
