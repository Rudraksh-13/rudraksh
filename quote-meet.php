<?php
/**
 * 
 * RUDRAKSH - B2B Meeting Scheduling Portal
 * Book confidential video, phone, or business discussions with export directors
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

// Authentication Check: Users must log in before booking a B2B meeting
if (!is_user_logged_in() && !isUserLoggedIn()) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? (BASE_URL . 'quote-meet.php');
    flash_set('warning', 'Please sign in or register before scheduling a B2B business meeting.');
    redirect(BASE_URL . 'login.php');
}

$pageTitle = 'Schedule a B2B Business Meeting';
$pageDesc = 'Schedule a video conference or phone discussion with RUDRAKSH export executives to discuss private labeling, container orders, and distributor agreements.';
$activeNav = 'quote-meet';

// Dynamic meeting options managed from Admin Panel
$meetingFormats     = get_meeting_formats();
$meetingTimeSlots   = get_meeting_time_slots();
$meetingMinDate     = get_meeting_min_date();
$meetingAdvanceDays = get_meeting_advance_days();
$blockedDateKeys    = get_blocked_meeting_date_keys();

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $company = sanitize($_POST['company'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $phone = sanitize($_POST['phone'] ?? '');
    $country = sanitize($_POST['country'] ?? '');
    $meeting_date = sanitize($_POST['meeting_date'] ?? '');
    $meeting_time = sanitize($_POST['meeting_time'] ?? '');
    $meeting_type = sanitize($_POST['meeting_type'] ?? 'Online Meeting');
    $message = sanitize($_POST['message'] ?? '');

    if (!$name || !$company || !$email || !$phone || !$country || !$meeting_date || !$meeting_time) {
        $error = 'Please complete all required fields including your contact information and scheduled time.';
    } elseif ($meeting_date < $meetingMinDate) {
        $earliestReadable = date('F d, Y', strtotime($meetingMinDate));
        $error = "The requested meeting date (" . htmlspecialchars($meeting_date) . ") is earlier than our required advance notice. Please select {$earliestReadable} or a later date.";
    } elseif (in_array($meeting_date, $blockedDateKeys, true)) {
        $blockedReadable = date('F d, Y', strtotime($meeting_date));
        $error = "The selected date ({$blockedReadable}) is currently fully booked or unavailable for appointments. Please choose another date.";
    } else {
        $meetingCode = 'MTG-' . strtoupper(bin2hex(random_bytes(3))) . '-' . date('y');
        try {
            $stmt = $pdo->prepare("
                INSERT INTO meetings (meeting_code, name, company, email, phone, country, meeting_date, meeting_time, meeting_type, message, status, email_status)
                VALUES (:code, :name, :company, :email, :phone, :country, :mdate, :mtime, :mtype, :message, 'PENDING', 'NOT_SENT')
            ");
            $stmt->execute([
                ':code'    => $meetingCode,
                ':name'    => $name,
                ':company' => $company,
                ':email'   => $email,
                ':phone'   => $phone,
                ':country' => $country,
                ':mdate'   => $meeting_date,
                ':mtime'   => $meeting_time,
                ':mtype'   => $meeting_type,
                ':message' => $message,
            ]);
            $success = true;
        } catch (Exception $e) {
            $error = 'An error occurred while saving your appointment. Please try again: ' . $e->getMessage();
        }
    }
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<!-- Banner -->
<section class="py-5" style="background: linear-gradient(135deg, #F0F7F9 0%, #FFFFFF 100%); border-bottom: 1px solid var(--border-color);">
    <div class="container text-center">
        <div class="section-badge">
            <i class="bi bi-calendar2-week-fill"></i>
            <span>EXECUTIVE CONSULTATION</span>
        </div>
        <h1 class="section-title">Schedule a B2B Business Meeting</h1>
        <p class="section-subtitle">
            Connect directly with our international export managers and tooling engineers to negotiate contract terms, review product samples, and structure sea container shipments.
        </p>
    </div>
</section>

<!-- Meeting Booking Form Section -->
<section class="py-5">
    <div class="container">
        <div class="row g-5 justify-content-center">
            <div class="col-lg-8">
                <div class="form-card">
                    <?php if ($success): ?>
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="bi bi-calendar-check-fill text-success" style="font-size: 4.5rem;"></i>
                            </div>
                            <h2 class="fw-bold text-primary mb-3">Meeting Request Submitted!</h2>
                            <div class="alert alert-success border-0 rounded-4 p-4 shadow-sm text-start mb-4">
                                <div class="d-flex align-items-start gap-3">
                                    <i class="bi bi-check-circle-fill text-success fs-3 mt-1 flex-shrink-0"></i>
                                    <div>
                                        <h5 class="fw-bold text-success mb-1">Request Received</h5>
                                        <p class="mb-0 text-dark" style="font-size: 1.05rem; line-height: 1.6;">
                                            Thank you for scheduling a business meeting with RUDRAKSH GLOBAL COMPANY Your meeting request has been submitted successfully. Our team will review your request and notify you via email.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <p class="text-muted lead mb-4">
                                Your meeting request reference is <strong class="text-teal"><?= e($meetingCode); ?></strong>.
                            </p>
                            <div class="p-4 rounded-4 mb-4 border text-start" style="background-color: var(--light-color);">
                                <div class="row g-3 small">
                                    <div class="col-sm-6"><strong>Representative:</strong> <?= e($name); ?> (<?= e($company); ?>)</div>
                                    <div class="col-sm-6"><strong>Corporate Email:</strong> <?= e($email); ?></div>
                                    <div class="col-sm-6"><strong>Scheduled Date:</strong> <?= date('l, F d, Y', strtotime($meeting_date)); ?></div>
                                    <div class="col-sm-6"><strong>Selected Time Slot:</strong> <?= e($meeting_time); ?></div>
                                    <div class="col-sm-6"><strong>Meeting Channel:</strong> <?= e($meeting_type); ?></div>
                                    <div class="col-sm-6"><strong>Initial Status:</strong> <span class="badge bg-warning text-dark px-3 py-1 rounded-pill">PENDING</span></div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-center gap-3 mt-4">
                                <a href="<?= BASE_URL; ?>" class="btn-nx-outline">Return to Home</a>
                                <a href="<?= BASE_URL; ?>products.php" class="btn-nx-primary">Explore Products</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php if ($error): ?>
                            <div class="alert alert-danger rounded-4 shadow-sm mb-4">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= e($error); ?>
                            </div>
                        <?php endif; ?>

                        <h3 class="fw-bold text-primary mb-2 dot-heading">Meeting Details &amp; Preferred Time Slot</h3>
                        <p class="text-muted small mb-4">
                            All meetings are conducted with our senior export executives and technical production managers.
                        </p>

                        <form method="POST" action="<?= BASE_URL; ?>quote-meet.php" class="needs-validation">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label-custom">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control form-control-custom" placeholder="e.g. Johnathan Smith" required value="<?= e($_POST['name'] ?? ''); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label-custom">Company / Trading Entity <span class="text-danger">*</span></label>
                                    <input type="text" name="company" class="form-control form-control-custom" placeholder="e.g. Global Kitchen Supplies Ltd" required value="<?= e($_POST['company'] ?? ''); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label-custom">Corporate Email Address <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control form-control-custom" placeholder="john@company.com" required value="<?= e($_POST['email'] ?? ''); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label-custom">Phone / WhatsApp Number <span class="text-danger">*</span></label>
                                    <input type="text" name="phone" class="form-control form-control-custom" placeholder="+1 (555) 000-0000" required value="<?= e($_POST['phone'] ?? ''); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label-custom">Country of Operation <span class="text-danger">*</span></label>
                                    <input type="text" name="country" class="form-control form-control-custom" placeholder="e.g. United Kingdom, Germany, USA" required value="<?= e($_POST['country'] ?? ''); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label-custom">Meeting Format <span class="text-danger">*</span></label>
                                    <select name="meeting_type" class="form-select form-select-custom" required>
                                        <?php foreach ($meetingFormats as $fmt): ?>
                                            <option value="<?= e($fmt); ?>" <?= (($_POST['meeting_type'] ?? '') === $fmt) ? 'selected' : ''; ?>>
                                                <?= e($fmt); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label-custom">Preferred Meeting Date <span class="text-danger">*</span></label>
                                    <input type="date" name="meeting_date" id="customer_meeting_date" class="form-control form-control-custom" min="<?= $meetingMinDate; ?>" required value="<?= e($_POST['meeting_date'] ?? $meetingMinDate); ?>">
                                    <div class="mt-1" style="font-size: 0.8rem;">
                                        <?php if ($meetingAdvanceDays === 0): ?>
                                            <span class="text-success fw-semibold"><i class="bi bi-lightning-charge-fill me-1"></i> Same-day bookings available starting today (<?= date('M d, Y', strtotime($meetingMinDate)); ?>)</span>
                                        <?php elseif ($meetingAdvanceDays === 1): ?>
                                            <span class="text-muted"><i class="bi bi-calendar-event me-1"></i> Bookings open starting tomorrow (<?= date('M d, Y', strtotime($meetingMinDate)); ?>)</span>
                                        <?php else: ?>
                                            <span class="text-muted"><i class="bi bi-clock-history me-1"></i> Requires <?= $meetingAdvanceDays; ?> days advance notice. Earliest: <strong><?= date('M d, Y', strtotime($meetingMinDate)); ?></strong></span>
                                        <?php endif; ?>

                                        <?php if (!empty($blockedDateKeys)): ?>
                                            <div class="mt-1 text-danger small fw-semibold" style="font-size: 0.76rem;">
                                                <i class="bi bi-calendar-x me-1"></i> Unavailable / Booked dates: 
                                                <span><?= implode(', ', array_map(function($d){ return date('M d', strtotime($d)); }, array_slice($blockedDateKeys, 0, 5))); ?><?= count($blockedDateKeys) > 5 ? ' (+' . (count($blockedDateKeys) - 5) . ' more)' : ''; ?></span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label-custom">Preferred Time Slot (UTC / GMT) <span class="text-danger">*</span></label>
                                    <select name="meeting_time" class="form-select form-select-custom" required>
                                        <?php foreach ($meetingTimeSlots as $slot): ?>
                                            <option value="<?= e($slot); ?>" <?= (($_POST['meeting_time'] ?? '') === $slot) ? 'selected' : ''; ?>>
                                                <?= e($slot); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label-custom">Discussion Agenda / Product Requirements</label>
                                    <textarea name="message" rows="4" class="form-control form-control-custom" placeholder="Specify any specific products, estimated container volume, port of delivery, or private label tooling questions..."><?= e($_POST['message'] ?? ''); ?></textarea>
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn-nx-primary btn-nx-lg w-100 justify-content-center">
                                        <i class="bi bi-calendar-check-fill"></i> Confirm &amp; Schedule Business Meeting
                                    </button>
                                </div>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right Info Column -->
            <div class="col-lg-4">
                <div class="card border-0 rounded-4 shadow-sm p-4 bg-white mb-4">
                    <h5 class="fw-bold text-primary mb-3 dot-heading">What We Cover in Meetings</h5>
                    <ul class="list-unstyled mb-0">
                        <li class="d-flex align-items-start gap-2 mb-3">
                            <i class="bi bi-check-circle-fill text-teal mt-1"></i>
                            <span class="small text-muted"><strong>Factory FOB / CIF Pricing:</strong> Real-time ocean freight cost calculation to your destination port.</span>
                        </li>
                        <li class="d-flex align-items-start gap-2 mb-3">
                            <i class="bi bi-check-circle-fill text-teal mt-1"></i>
                            <span class="small text-muted"><strong>Sample Dispatch:</strong> Expedited air courier dispatch of production samples for evaluation.</span>
                        </li>
                        <li class="d-flex align-items-start gap-2 mb-3">
                            <i class="bi bi-check-circle-fill text-teal mt-1"></i>
                            <span class="small text-muted"><strong>Custom Tooling &amp; Mold CAD:</strong> Review 3D CAD blueprints for proprietary kitchenware shapes.</span>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-teal mt-1"></i>
                            <span class="small text-muted"><strong>Territory Exclusivity:</strong> Discussion of minimum annual volume for sole distributor rights.</span>
                        </li>
                    </ul>
                </div>

                <div class="card border-0 rounded-4 shadow-sm p-4 text-white" style="background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 100%);">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <i class="bi bi-headset fs-1 text-teal"></i>
                        <div>
                            <h5 class="fw-bold m-0 text-white">Need Immediate Help?</h5>
                            <span class="small text-white-50">Speak to an export agent right now</span>
                        </div>
                    </div>
                    <p class="small text-white-50 mb-3">
                        Our WhatsApp business desk is staffed around the clock to support overseas time zones.
                    </p>
                    <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', get_setting('whatsapp_number', '+91 92748 47058')); ?>" target="_blank" class="btn btn-light rounded-pill w-100 fw-bold text-primary">
                        <i class="bi bi-whatsapp text-success me-1"></i> Chat on WhatsApp (<?= e(get_setting('whatsapp_number', '+91 92748 47058')); ?>)
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Calendar Date Validation Script (Client-Side Protection) -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const dateInput = document.getElementById('customer_meeting_date');
    const blockedDates = <?= json_encode($blockedDateKeys); ?>;
    const minDate = "<?= $meetingMinDate; ?>";

    if (dateInput) {
        dateInput.addEventListener('change', function() {
            const chosen = this.value;
            if (!chosen) return;

            if (chosen < minDate) {
                alert('Notice: The earliest date available for booking is ' + minDate + '. Your selection has been reset to the earliest allowed date.');
                this.value = minDate;
                return;
            }

            if (blockedDates.includes(chosen)) {
                alert('Notice: The selected date (' + chosen + ') is FULLY BOOKED or unavailable for appointments. Please choose another date from the calendar.');
                this.value = minDate;
            }
        });
    }
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
