<?php
/**
 * RUDRAKSH User - Email OTP Password Reset
 */

$pageTitle = "Reset Password | Rudraksh Global Company";

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/otp_functions.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$successMessage = '';
$errorMessage = '';

$db = getDB();

// Helper to clear all password reset state cleanly
function clear_user_reset_session() {
    unset(
        $_SESSION['user_reset_email'],
        $_SESSION['user_reset_step'],
        $_SESSION['user_reset_verified'],
        $_SESSION['user_reset_prg'],
        $_SESSION['user_reset_started_at']
    );
}

if (isset($_GET['action']) && $_GET['action'] === 'restart') {
    clear_user_reset_session();
    header('Location: ' . BASE_URL . 'forgot-password.php');
    exit;
}

// If an already-logged-in user visits forgot-password, clear any leftover reset session
if (isUserLoggedIn() || is_user_logged_in()) {
    clear_user_reset_session();
    flash_set('info', 'You are already signed in. You can update your password below from your profile.');
    redirect(BASE_URL . 'profile.php');
}

// On normal GET visits (when user left midway and returned, or navigated from another page),
// reset stale step 2/3 state unless this GET immediately follows a POST-Redirect-GET step transition
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $isPrg = !empty($_SESSION['user_reset_prg']);
    unset($_SESSION['user_reset_prg']);
    $startedAt = (int)($_SESSION['user_reset_started_at'] ?? 0);
    $isExpired = ($startedAt > 0 && (time() - $startedAt) > 600);

    if (!$isPrg || $isExpired) {
        clear_user_reset_session();
    }
}

$step = (int)($_SESSION['user_reset_step'] ?? 1);

/* STEP 1: SEND OTP */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'send_otp') {

    $email = strtolower(trim($_POST['email'] ?? ''));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = 'Please enter a valid email address.';
    } else {
        try {
            $stmt = $db->prepare("
                SELECT id, full_name, email
                FROM users
                WHERE email = ?
                LIMIT 1
            ");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user) {
                $errorMessage = 'No registered account found with this email address.';
            } else {
                $otp = generateRudrakshOTP();
                $purpose = 'user_forgot_password';

                if (!saveRudrakshOTP($email, $otp, $purpose)) {
                    $errorMessage = 'Unable to generate OTP. Please try again.';
                } elseif (!sendRudrakshOTP($email, $user['full_name'], $otp)) {

                    $delete = $db->prepare("
                        DELETE FROM otp_verifications
                        WHERE email = ? AND purpose = ?
                    ");
                    $delete->execute([$email, $purpose]);

                    $errorMessage = 'Unable to send email. Please try again.';
                } else {
                    $_SESSION['user_reset_email'] = $email;
                    $_SESSION['user_reset_step'] = 2;
                    $_SESSION['user_reset_verified'] = false;
                    $_SESSION['user_reset_prg'] = true;
                    $_SESSION['user_reset_started_at'] = time();

                    header('Location: ' . BASE_URL . 'forgot-password.php');
                    exit;
                }
            }
        } catch (Exception $e) {
            error_log('User OTP Error: ' . $e->getMessage());
            $errorMessage = 'Something went wrong. Please try again.';
        }
    }
}

/* STEP 2: VERIFY OTP */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'verify_otp') {

    $email = $_SESSION['user_reset_email'] ?? '';
    $otp = trim($_POST['otp'] ?? '');

    if (empty($email)) {
        $errorMessage = 'Session expired. Please start again.';
        clear_user_reset_session();
        $step = 1;
    } elseif (!preg_match('/^[0-9]{6}$/', $otp)) {
        $errorMessage = 'Please enter a valid 6-digit OTP.';
        $_SESSION['user_reset_step'] = 2;
    } elseif (verifyRudrakshOTP($email, $otp, 'user_forgot_password')) {

        $_SESSION['user_reset_verified'] = true;
        $_SESSION['user_reset_step'] = 3;
        $_SESSION['user_reset_prg'] = true;
        $_SESSION['user_reset_started_at'] = time();

        header('Location: ' . BASE_URL . 'forgot-password.php');
        exit;

    } else {
        $errorMessage = 'Invalid OTP. Please enter the correct OTP.';
        $_SESSION['user_reset_step'] = 2;
    }
}

/* STEP 3: RESET PASSWORD */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'reset_password') {

    $email = $_SESSION['user_reset_email'] ?? '';
    $verified = $_SESSION['user_reset_verified'] ?? false;

    $password = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (empty($email) || !$verified) {
        $errorMessage = 'Please verify your email OTP first.';
        clear_user_reset_session();
        $step = 1;
    } elseif (strlen($password) < 8) {
        $errorMessage = 'Password must contain at least 8 characters.';
        $_SESSION['user_reset_step'] = 3;
    } elseif ($password !== $confirmPassword) {
        $errorMessage = 'Passwords do not match.';
        $_SESSION['user_reset_step'] = 3;
    } else {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $db->prepare("
                UPDATE users
                SET password = ?
                WHERE email = ?
                LIMIT 1
            ");
            $stmt->execute([$hash, $email]);

            clear_user_reset_session();

            $successMessage = 'Password updated successfully. Please sign in.';
            $step = 1;

        } catch (Exception $e) {
            error_log('User Password Reset Error: ' . $e->getMessage());
            $errorMessage = 'Unable to update password. Please try again.';
        }
    }
}

$step = (int)($_SESSION['user_reset_step'] ?? $step);
$activeEmail = $_SESSION['user_reset_email'] ?? '';

require_once __DIR__ . '/includes/header.php';
?>

<section class="py-5" style="background-color:var(--background); min-height:80vh;">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-8">

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                    <div class="card-body p-4 p-md-5">

                        <div class="text-center mb-4">
                            <h2 class="fw-bold text-dark">Reset Password</h2>
                            <p class="text-muted small">
                                Secure Email OTP Verification
                            </p>
                        </div>

                        <div class="d-flex justify-content-center align-items-center gap-3 mb-4">
                            <span class="badge rounded-pill <?= $step === 1 ? 'bg-warning text-dark' : 'bg-success' ?>">1. Email</span>
                            <span class="badge rounded-pill <?= $step === 2 ? 'bg-warning text-dark' : ($step > 2 ? 'bg-success' : 'bg-secondary') ?>">2. OTP</span>
                            <span class="badge rounded-pill <?= $step === 3 ? 'bg-warning text-dark' : 'bg-secondary' ?>">3. Password</span>
                        </div>

                        <?php if ($successMessage): ?>
                            <div class="alert alert-success rounded-3">
                                <i class="fas fa-check-circle me-2"></i>
                                <?= htmlspecialchars($successMessage) ?>
                                <div class="mt-2">
                                    <a href="<?= BASE_URL ?>login.php" class="fw-bold">Sign In</a>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if ($errorMessage): ?>
                            <div class="alert alert-danger rounded-3">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <?= htmlspecialchars($errorMessage) ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($step === 1 && !$successMessage): ?>

                            <form method="POST" action="<?= BASE_URL ?>forgot-password.php">
                                <input type="hidden" name="action" value="send_otp">

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Registered Email Address</label>
                                    <input
                                        type="email"
                                        name="email"
                                        class="form-control rounded-3 py-3"
                                        placeholder="name@company.com"
                                        required
                                    >
                                </div>

                                <button type="submit"
                                    class="btn btn-warning w-100 py-3 fw-bold rounded-pill text-white"
                                    style="background:var(--copper);border-color:var(--copper);">
                                    <i class="fas fa-envelope me-2"></i> Send Email OTP
                                </button>
                            </form>

                        <?php elseif ($step === 2): ?>

                            <div class="alert alert-info text-center rounded-3">
                                <i class="fas fa-envelope-open-text me-2"></i>
                                OTP sent to
                                <strong><?= htmlspecialchars($activeEmail) ?></strong>
                            </div>

                            <form method="POST">
                                <input type="hidden" name="action" value="verify_otp">

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Enter 6-Digit OTP</label>
                                    <input
                                        type="text"
                                        name="otp"
                                        class="form-control text-center fw-bold fs-4 rounded-3 py-3"
                                        placeholder="000000"
                                        maxlength="6"
                                        pattern="[0-9]{6}"
                                        inputmode="numeric"
                                        autocomplete="one-time-code"
                                        required
                                    >
                                </div>

                                <button type="submit"
                                    class="btn btn-warning w-100 py-3 fw-bold rounded-pill text-white"
                                    style="background:var(--copper);border-color:var(--copper);">
                                    <i class="fas fa-shield-alt me-2"></i> Verify OTP
                                </button>
                            </form>

                            <div class="text-center mt-3">
                                <a href="<?= BASE_URL ?>forgot-password.php?action=restart"
                                   class="small text-decoration-none">
                                    Change Email
                                </a>
                            </div>

                        <?php elseif ($step === 3 && ($_SESSION['user_reset_verified'] ?? false)): ?>

                            <div class="alert alert-success rounded-3">
                                <i class="fas fa-check-circle me-2"></i>
                                Email OTP verified for <strong><?= htmlspecialchars($activeEmail) ?></strong>.
                            </div>

                            <form method="POST">
                                <input type="hidden" name="action" value="reset_password">

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">New Password</label>
                                    <input
                                        type="password"
                                        name="new_password"
                                        class="form-control rounded-3 py-3"
                                        minlength="8"
                                        required
                                    >
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Confirm New Password</label>
                                    <input
                                        type="password"
                                        name="confirm_password"
                                        class="form-control rounded-3 py-3"
                                        minlength="8"
                                        required
                                    >
                                </div>

                                <button type="submit"
                                    class="btn btn-warning w-100 py-3 fw-bold rounded-pill text-white"
                                    style="background:var(--copper);border-color:var(--copper);">
                                    <i class="fas fa-lock me-2"></i> Update Password
                                </button>
                            </form>

                            <div class="text-center mt-3">
                                <a href="<?= BASE_URL ?>forgot-password.php?action=restart" class="small text-decoration-none">
                                    Start Over / Change Email
                                </a>
                            </div>

                        <?php endif; ?>

                        <div class="text-center mt-4 pt-3 border-top small text-muted">
                            Remember your password?
                            <a href="<?= BASE_URL ?>login.php" class="text-copper fw-bold">Sign In</a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
