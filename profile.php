<?php
/**
 * RUDRAKSH - User Profile Update
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_user_auth();

$user = get_logged_in_user();
$pageTitle = 'Edit Company Profile';
$activeNav = 'dashboard';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize($_POST['full_name'] ?? '');
    $mobile = sanitize($_POST['mobile'] ?? '');
    $company_name = sanitize($_POST['company_name'] ?? '');
    $country = sanitize($_POST['country'] ?? '');
    $new_password = $_POST['new_password'] ?? '';

    if (!$full_name || !$mobile || !$company_name || !$country) {
        $error = 'Please fill out all required profile fields.';
    } else {
        try {
            if (!empty($new_password)) {
                $pwdHash = password_hash($new_password, PASSWORD_BCRYPT);
                $stmt = $pdo->prepare("
                    UPDATE users 
                    SET full_name = :name, mobile = :mobile, company_name = :comp, country = :country, password = :pwd 
                    WHERE id = :id
                ");
                $stmt->execute([
                    ':name'    => $full_name,
                    ':mobile'  => $mobile,
                    ':comp'    => $company_name,
                    ':country' => $country,
                    ':pwd'     => $pwdHash,
                    ':id'      => $user['id']
                ]);
            } else {
                $stmt = $pdo->prepare("
                    UPDATE users 
                    SET full_name = :name, mobile = :mobile, company_name = :comp, country = :country 
                    WHERE id = :id
                ");
                $stmt->execute([
                    ':name'    => $full_name,
                    ':mobile'  => $mobile,
                    ':comp'    => $company_name,
                    ':country' => $country,
                    ':id'      => $user['id']
                ]);
            }

            $_SESSION['user_name'] = $full_name;
            if (!empty($_SESSION['user']) && is_array($_SESSION['user'])) {
                $_SESSION['user']['full_name'] = $full_name;
                $_SESSION['user']['mobile'] = $mobile;
                $_SESSION['user']['company_name'] = $company_name;
                $_SESSION['user']['country'] = $country;
            }
            unset($_SESSION['user_reset_email'], $_SESSION['user_reset_step'], $_SESSION['user_reset_verified'], $_SESSION['user_reset_prg'], $_SESSION['user_reset_started_at']);
            flash_set('success', 'Profile information updated successfully.');
            redirect(BASE_URL . 'profile.php');
        } catch (Exception $e) {
            $error = 'Error updating profile: ' . $e->getMessage();
        }
    }
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<section class="py-5" style="background-color: var(--background-color);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="form-card">
                    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                        <div>
                            <h3 class="fw-bold text-primary m-0 dot-heading">Corporate Profile Settings</h3>
                            <p class="text-muted small mb-0">Update your international business contact details</p>
                        </div>
                        <a href="<?= BASE_URL; ?>dashboard.php" class="btn-nx-outline btn-nx-sm">
                            &larr; Back to Dashboard
                        </a>
                    </div>

                    <?php render_flash(); ?>

                    <?php if ($error): ?>
                        <div class="alert alert-danger rounded-4 shadow-sm mb-4">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= e($error); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?= BASE_URL; ?>profile.php">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label-custom">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="full_name" class="form-control form-control-custom" required value="<?= e($user['full_name']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Corporate Email (Read Only)</label>
                                <input type="email" class="form-control form-control-custom bg-light" value="<?= e($user['email']); ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Mobile / WhatsApp Number <span class="text-danger">*</span></label>
                                <input type="text" name="mobile" class="form-control form-control-custom" required value="<?= e($user['mobile']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Company / Trading Entity <span class="text-danger">*</span></label>
                                <input type="text" name="company_name" class="form-control form-control-custom" required value="<?= e($user['company_name']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Country of Operation <span class="text-danger">*</span></label>
                                <input type="text" name="country" class="form-control form-control-custom" required value="<?= e($user['country']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">New Password (Leave blank to keep current)</label>
                                <input type="password" name="new_password" class="form-control form-control-custom" placeholder="New password">
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn-nx-primary btn-nx-lg w-100 justify-content-center">
                                    <i class="bi bi-save2-fill"></i> Save Changes
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
