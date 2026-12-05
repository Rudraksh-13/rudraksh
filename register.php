<?php
/**
 * RUDRAKSH - User Registration
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

if (is_user_logged_in()) {
    redirect(BASE_URL . 'dashboard.php');
}

$pageTitle = 'Register B2B Client Account';
$activeNav = 'register';
$error = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $full_name = sanitize($_POST['full_name'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $mobile = sanitize($_POST['mobile'] ?? '');
    $company_name = sanitize($_POST['company_name'] ?? '');
    $country = sanitize($_POST['country'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (!$full_name || !$email || !$mobile || !$company_name || !$country || !$password) {
        $error = 'Please fill out all registration fields.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match. Please verify and re-type.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters in length.';
    } else {
        // Check if email already exists
        $check = $pdo->prepare("SELECT id FROM users WHERE email = :email");
        $check->execute(['email' => $email]);
        if ($check->fetch()) {
            $error = 'An account with this email address already exists. Please login instead.';
        } else {
            $passwordHash = password_hash($password, PASSWORD_BCRYPT);
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO users (full_name, email, mobile, company_name, country, password, status)
                    VALUES (:name, :email, :mobile, :comp, :country, :pwd, 'Active')
                ");
                $stmt->execute([
                    ':name'    => $full_name,
                    ':email'   => $email,
                    ':mobile'  => $mobile,
                    ':comp'    => $company_name,
                    ':country' => $country,
                    ':pwd'     => $passwordHash
                ]);

                $newId = $pdo->lastInsertId();
                $_SESSION['user_id'] = $newId;
                $_SESSION['user_logged_in'] = true;
                $_SESSION['user'] = [
                    'id'           => $newId,
                    'full_name'    => $full_name,
                    'email'        => $email,
                    'mobile'       => $mobile,
                    'company_name' => $company_name,
                    'country'      => $country,
                    'status'       => 'Active',
                ];
                $_SESSION['user_name'] = $full_name;
                $_SESSION['user_email'] = $email;
                unset($_SESSION['user_reset_email'], $_SESSION['user_reset_step'], $_SESSION['user_reset_verified'], $_SESSION['user_reset_prg'], $_SESSION['user_reset_started_at']);
                if (session_status() === PHP_SESSION_ACTIVE && !headers_sent()) {
                    @session_regenerate_id(true);
                }

                flash_set('success', 'Registration successful! Welcome to the RUDRAKSH B2B portal.');
                redirect(BASE_URL . 'dashboard.php');
            } catch (Exception $e) {
                $error = 'Error registering your account: ' . $e->getMessage();
            }
        }
    }
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<section class="py-5" style="min-height: 80vh; display: flex; align-items: center;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="form-card">
                    <div class="text-center mb-4">
                        <img src="<?= BASE_URL; ?>assets/images/logo/rudraksh_logo.png" alt="RUDRAKSH" style="height: 48px; object-fit: contain;" class="mb-2">
                        <h3 class="fw-bold text-primary mt-2">Open an Export Trading Account</h3>
                        <p class="text-muted small">Access volume pricing, track container shipments, and view proprietary tooling</p>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-danger rounded-4 shadow-sm mb-4">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= e($error); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?= BASE_URL; ?>register.php">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label-custom">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="full_name" class="form-control form-control-custom" placeholder="e.g. David Miller" required value="<?= e($_POST['full_name'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Corporate Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control form-control-custom" placeholder="name@company.com" required value="<?= e($_POST['email'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Mobile / WhatsApp <span class="text-danger">*</span></label>
                                <input type="text" name="mobile" class="form-control form-control-custom" placeholder="+1 (555) 000-0000" required value="<?= e($_POST['mobile'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Company Name <span class="text-danger">*</span></label>
                                <input type="text" name="company_name" class="form-control form-control-custom" placeholder="e.g. Atlantic Trading LLC" required value="<?= e($_POST['company_name'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Country <span class="text-danger">*</span></label>
                                <input type="text" name="country" class="form-control form-control-custom" placeholder="e.g. United States" required value="<?= e($_POST['country'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Password <span class="text-danger">*</span></label>
                                <input type="password" name="password" class="form-control form-control-custom" placeholder="Min. 6 characters" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Confirm Password <span class="text-danger">*</span></label>
                                <input type="password" name="confirm_password" class="form-control form-control-custom" placeholder="Re-type password" required>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn-nx-primary btn-nx-lg w-100 justify-content-center">
                                    <i class="bi bi-person-check-fill"></i> Complete Registration
                                </button>
                            </div>
                            <div class="col-12 text-center small text-muted mt-3">
                                Already registered? <a href="<?= BASE_URL; ?>login.php" class="fw-bold text-teal">Sign In Here</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
