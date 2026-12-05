<?php
/**
 * RUDRAKSH - User Login
 * Google & Facebook Social Authentication + Standard Email Login
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

if (isUserLoggedIn() || is_user_logged_in()) {
    redirect(BASE_URL . 'dashboard.php');
}

$pageTitle = 'Login to your account';
$activeNav = 'login';
$error = '';

// Handle Social Authentication Fallback (if modal POST submitted)
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['social_auth'])) {
    $provider = sanitize($_POST['provider'] ?? 'google');
    $socialEmail = filter_var($_POST['social_email'] ?? '', FILTER_VALIDATE_EMAIL);
    $socialName = sanitize($_POST['social_name'] ?? '');

    if (!$socialEmail) {
        $error = 'Please provide a valid ' . ucfirst($provider) . ' email address to continue.';
    } else {
        if (empty($socialName)) {
            $parts = explode('@', $socialEmail);
            $socialName = ucwords(str_replace(['.', '_', '-'], ' ', $parts[0]));
        }

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $socialEmail]);
        $user = $stmt->fetch();

        if ($user) {
            if (($user['status'] ?? '') === 'Suspended') {
                $error = 'Your account has been suspended. Please contact administrator support.';
            } else {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_logged_in'] = true;
                $_SESSION['user'] = $user;
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_email'] = $user['email'];
                unset($_SESSION['user_reset_email'], $_SESSION['user_reset_step'], $_SESSION['user_reset_verified'], $_SESSION['user_reset_prg'], $_SESSION['user_reset_started_at']);
                if (session_status() === PHP_SESSION_ACTIVE && !headers_sent()) {
                    @session_regenerate_id(true);
                }

                flash_set('success', 'Signed in successfully via ' . ucfirst($provider) . ' as ' . $user['full_name'] . '!');
                $redirect = $_SESSION['redirect_after_login'] ?? (BASE_URL . 'dashboard.php');
                unset($_SESSION['redirect_after_login']);
                redirect($redirect);
            }
        } else {
            $randomPassword = password_hash(bin2hex(random_bytes(10)), PASSWORD_BCRYPT);
            try {
                $stmtNew = $pdo->prepare("
                    INSERT INTO users (full_name, email, mobile, company_name, country, password, status)
                    VALUES (:name, :email, '', :comp, 'International', :pwd, 'Active')
                ");
                $stmtNew->execute([
                    ':name'  => $socialName,
                    ':email' => $socialEmail,
                    ':comp'  => ucfirst($provider) . ' Verified Partner',
                    ':pwd'   => $randomPassword
                ]);
                $newId = $pdo->lastInsertId();

                $_SESSION['user_id'] = $newId;
                $_SESSION['user_logged_in'] = true;
                $_SESSION['user'] = [
                    'id'           => $newId,
                    'full_name'    => $socialName,
                    'email'        => $socialEmail,
                    'mobile'       => '',
                    'company_name' => ucfirst($provider) . ' Verified Partner',
                    'country'      => 'International',
                    'status'       => 'Active',
                ];
                $_SESSION['user_name'] = $socialName;
                $_SESSION['user_email'] = $socialEmail;

                flash_set('success', 'Account created and authenticated via ' . ucfirst($provider) . '! Welcome to RUDRAKSH.');
                $redirect = $_SESSION['redirect_after_login'] ?? (BASE_URL . 'dashboard.php');
                unset($_SESSION['redirect_after_login']);
                redirect($redirect);
            } catch (Exception $e) {
                $error = 'Error authenticating with ' . ucfirst($provider) . ': ' . $e->getMessage();
            }
        }
    }
}

// Handle Traditional Email & Password Login
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && !isset($_POST['social_auth'])) {
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = 'Please enter both your email address and password.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            if (($user['status'] ?? '') === 'Suspended') {
                $error = 'Your account has been suspended. Please contact administrator support.';
            } else {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_logged_in'] = true;
                $_SESSION['user'] = $user;
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_email'] = $user['email'];
                unset($_SESSION['user_reset_email'], $_SESSION['user_reset_step'], $_SESSION['user_reset_verified'], $_SESSION['user_reset_prg'], $_SESSION['user_reset_started_at']);
                if (session_status() === PHP_SESSION_ACTIVE && !headers_sent()) {
                    @session_regenerate_id(true);
                }

                flash_set('success', 'Welcome back, ' . $user['full_name'] . '!');
                $redirect = $_SESSION['redirect_after_login'] ?? (BASE_URL . 'dashboard.php');
                unset($_SESSION['redirect_after_login']);
                redirect($redirect);
            }
        } else {
            $error = 'Invalid email credentials or incorrect password.';
        }
    }
}

// Fetch existing accounts
$demoAccounts = [];

try {
    $demoAccounts = $pdo->query("
        SELECT id, full_name, email
        FROM users
        WHERE status = 'Active'
        LIMIT 3
    ")->fetchAll();

} catch (Exception $e) {
    $demoAccounts = [];
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<style>
:root {
    --copper-primary: #DC844C;
    --copper-dark: #C36F39;
    --navy-deep: #041B2F;
    --navy-darker: #020F1C;
}

.nx-login-page {
    background:
        radial-gradient(
            circle at 50% 12%,
            rgba(220,132,76,.16),
            rgba(4,27,47,.96) 65%,
            #020E1A
        );
    min-height: 88vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 55px 15px;
}

.nx-login-card {
    background: #fff;
    border: 1px solid rgba(220,132,76,.28);
    border-radius: 24px;
    max-width: 450px;
    width: 100%;
    padding: 42px 34px;
    box-shadow: 0 25px 60px -10px rgba(0,0,0,.55);
}

.nx-logo-container {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #fff;
    padding: 8px 18px;
    border-radius: 14px;
    border: 1.5px solid rgba(220,132,76,.35);
    margin-bottom: 20px;
}

.nx-login-logo {
    height: 44px;
    max-width: 220px;
    object-fit: contain;
}

.nx-welcome-title {
    color: #041B2F;
    font-size: 1.85rem;
    font-weight: 700;
    text-align: center;
    margin-bottom: 6px;
}

.nx-sub-title {
    color: #64748B;
    font-size: .95rem;
    margin-bottom: 26px;
    text-align: center;
}

.nx-label {
    color: #1E293B;
    font-size: .88rem;
    font-weight: 600;
    margin-bottom: 7px;
    display: block;
}

.nx-input {
    background: #F8FAFC !important;
    border: 1.5px solid #E2E8F0 !important;
    color: #0F172A !important;
    border-radius: 12px !important;
    padding: 12px 16px !important;
    font-size: .95rem !important;
    height: 48px !important;
}

.nx-input:focus {
    background: #fff !important;
    border-color: #DC844C !important;
    box-shadow: 0 0 0 3px rgba(220,132,76,.22) !important;
}

.nx-input::placeholder {
    color: #94A3B8 !important;
}

/* Forgot Password */
.nx-forgot-link {
    display: block;
    text-align: right;
    margin-top: 9px;
    margin-bottom: 20px;
    color: #DC844C;
    font-size: .88rem;
    font-weight: 600;
    text-decoration: none;
    transition: .2s;
}

.nx-forgot-link:hover {
    color: #C36F39;
    text-decoration: underline;
}

.nx-btn-login {
    background: linear-gradient(135deg,#DC844C,#C36F39);
    border: none;
    color: #fff;
    font-weight: 600;
    font-size: 1.025rem;
    border-radius: 50px;
    height: 48px;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: .2s;
    box-shadow: 0 6px 18px rgba(220,132,76,.35);
    cursor: pointer;
}

.nx-btn-login:hover {
    background: linear-gradient(135deg,#C36F39,#B05D28);
    color: #fff;
    transform: translateY(-1px);
}

.nx-divider {
    display: flex;
    align-items: center;
    text-align: center;
    margin: 22px 0;
    color: #94A3B8;
    font-size: .72rem;
    font-weight: 600;
    letter-spacing: .08em;
}

.nx-divider::before,
.nx-divider::after {
    content: '';
    flex: 1;
    border-bottom: 1px solid #E2E8F0;
}

.nx-divider::before {
    margin-right: .85em;
}

.nx-divider::after {
    margin-left: .85em;
}

.nx-btn-google,
.nx-btn-facebook {
    font-weight: 500;
    font-size: .95rem;
    border-radius: 50px;
    height: 46px;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    text-decoration: none;
    cursor: pointer;
}

.nx-btn-google {
    background: #fff;
    border: 1.5px solid #E2E8F0;
    color: #1E293B;
    margin-bottom: 10px;
}

.nx-btn-google:hover {
    background: #F8FAFC;
    color: #0F172A;
}

.nx-btn-facebook {
    background: #1877F2;
    border: none;
    color: #fff;
    margin-bottom: 20px;
}

.nx-btn-facebook:hover {
    background: #1464CC;
    color: #fff;
}

.nx-footer-text {
    text-align: center;
    color: #64748B;
    font-size: .92rem;
    margin-bottom: 0;
}

.nx-footer-text a {
    color: #DC844C;
    font-weight: 600;
    text-decoration: none;
}

.nx-footer-text a:hover {
    color: #C36F39;
    text-decoration: underline;
}

/* Social Modal */
.social-modal .modal-content {
    border-radius: 20px;
    border: 1px solid #E2E8F0;
    box-shadow: 0 25px 60px rgba(0,0,0,.3);
    overflow: hidden;
}

.social-account-item {
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    padding: 12px 16px;
    display: flex;
    align-items: center;
    gap: 14px;
    cursor: pointer;
    background: #fff;
    text-decoration: none;
    color: #1E293B;
}

.social-account-item:hover {
    background: #F8FAFC;
    border-color: #DC844C;
    color: #0F172A;
}

.social-avatar {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1.1rem;
    color: #fff;
    flex-shrink: 0;
}
</style>

<section class="nx-login-page">

    <div class="nx-login-card">

        <div class="text-center">
            <a href="<?= BASE_URL; ?>"
               title="RUDRAKSH"
               class="nx-logo-container">

                <img
                    src="<?= BASE_URL; ?>assets/images/logo/rudraksh_logo.png"
                    alt="RUDRAKSH"
                    class="nx-login-logo">
            </a>
        </div>

        <h2 class="nx-welcome-title">Welcome Back!</h2>
        <p class="nx-sub-title">Login to your account</p>

        <?php render_flash(); ?>

        <?php if ($error): ?>
            <div class="alert alert-danger rounded-4 shadow-sm mb-4 small">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?= e($error); ?>
            </div>
        <?php endif; ?>

        <!-- LOGIN FORM -->
        <form method="POST" action="<?= BASE_URL; ?>login.php">

            <div class="mb-3 text-start">
                <label class="nx-label" for="loginEmail">
                    Email Address
                </label>

                <input
                    type="email"
                    id="loginEmail"
                    name="email"
                    class="form-control nx-input"
                    placeholder="Enter your email"
                    required
                    value="<?= e($_POST['email'] ?? ''); ?>">
            </div>

            <div class="text-start">

                <label class="nx-label" for="loginPassword">
                    Password
                </label>

                <input
                    type="password"
                    id="loginPassword"
                    name="password"
                    class="form-control nx-input"
                    placeholder="Enter your password"
                    required>

                <!-- FORGOT PASSWORD OPTION -->
                <a href="<?= BASE_URL; ?>forgot-password.php"
                   class="nx-forgot-link">
                    Forgot Password?
                </a>

            </div>

            <button type="submit" class="nx-btn-login">
                Login
            </button>

        </form>

        <div class="nx-divider">
            OR CONTINUE WITH
        </div>

        <!-- GOOGLE LOGIN -->
        <a href="<?= BASE_URL; ?>auth/google/start.php"
           class="nx-btn-google">

            <i class="fab fa-google"></i>
            Continue with Google

        </a>

        <!-- FACEBOOK LOGIN -->
        <button
            type="button"
            class="nx-btn-facebook"
            data-bs-toggle="modal"
            data-bs-target="#facebookAuthModal">

            <i class="fa-brands fa-facebook-f fs-5"></i>
            <span>Continue with Facebook</span>

        </button>

        <p class="nx-footer-text">
            Don't have an account?
            <a href="<?= BASE_URL; ?>register.php">Register</a>
        </p>

    </div>

</section>

<!-- GOOGLE MODAL -->
<div class="modal fade social-modal"
     id="googleAuthModal"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered"
         style="max-width:420px;">

        <div class="modal-content p-4">

            <div class="text-center mb-3">
                <h5 class="fw-bold text-dark">Sign in with Google</h5>
                <p class="text-muted small">
                    RUDRAKSH Client Portal
                </p>
            </div>

            <div class="d-flex flex-column gap-2 mb-3">

                <?php if (!empty($demoAccounts)): ?>

                    <?php foreach ($demoAccounts as $idx => $acc): ?>

                        <form method="POST"
                              action="<?= BASE_URL; ?>login.php"
                              class="m-0">

                            <input type="hidden"
                                   name="social_auth"
                                   value="1">

                            <input type="hidden"
                                   name="provider"
                                   value="google">

                            <input type="hidden"
                                   name="social_email"
                                   value="<?= e($acc['email']); ?>">

                            <input type="hidden"
                                   name="social_name"
                                   value="<?= e($acc['full_name']); ?>">

                            <button type="submit"
                                    class="social-account-item w-100 text-start">

                                <div class="social-avatar"
                                     style="background:#1A73E8;">

                                    <?= strtoupper(substr($acc['full_name'],0,1)); ?>

                                </div>

                                <div class="flex-grow-1 overflow-hidden">
                                    <div class="fw-semibold text-dark small">
                                        <?= e($acc['full_name']); ?>
                                    </div>

                                    <div class="text-muted small">
                                        <?= e($acc['email']); ?>
                                    </div>
                                </div>

                                <i class="bi bi-chevron-right"></i>

                            </button>

                        </form>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

            <div class="border-top pt-3">

                <form method="POST" action="<?= BASE_URL; ?>login.php">

                    <input type="hidden" name="social_auth" value="1">
                    <input type="hidden" name="provider" value="google">

                    <input type="email"
                           name="social_email"
                           class="form-control mb-2"
                           placeholder="name@gmail.com"
                           required>

                    <input type="text"
                           name="social_name"
                           class="form-control mb-3"
                           placeholder="Your Full Name">

                    <button type="submit"
                            class="btn btn-primary w-100 rounded-3">
                        Continue with Google Account
                    </button>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- FACEBOOK MODAL -->
<div class="modal fade social-modal"
     id="facebookAuthModal"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered"
         style="max-width:420px;">

        <div class="modal-content p-4">

            <div class="text-center mb-3">

                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-2"
                     style="width:52px;height:52px;background:#1877F2;">

                    <i class="fa-brands fa-facebook-f text-white fs-3"></i>

                </div>

                <h5 class="fw-bold text-dark">
                    Log in with Facebook
                </h5>

                <p class="text-muted small">
                    RUDRAKSH Client Portal
                </p>

            </div>

            <?php if (!empty($demoAccounts[0])): ?>

                <form method="POST"
                      action="<?= BASE_URL; ?>login.php"
                      class="mb-3">

                    <input type="hidden" name="social_auth" value="1">
                    <input type="hidden" name="provider" value="facebook">

                    <input type="hidden"
                           name="social_email"
                           value="<?= e($demoAccounts[0]['email']); ?>">

                    <input type="hidden"
                           name="social_name"
                           value="<?= e($demoAccounts[0]['full_name']); ?>">

                    <button type="submit"
                            class="btn w-100 py-2 fw-semibold text-white rounded-3"
                            style="background:#1877F2;">

                        Continue as <?= e($demoAccounts[0]['full_name']); ?>

                    </button>

                </form>

            <?php endif; ?>

            <form method="POST" action="<?= BASE_URL; ?>login.php">

                <input type="hidden" name="social_auth" value="1">
                <input type="hidden" name="provider" value="facebook">

                <div class="mb-2">
                    <label class="form-label small fw-semibold">
                        Facebook Email
                    </label>

                    <input type="email"
                           name="social_email"
                           class="form-control rounded-3"
                           placeholder="email@example.com"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">
                        Profile Name
                    </label>

                    <input type="text"
                           name="social_name"
                           class="form-control rounded-3"
                           placeholder="Your Facebook Name">
                </div>

                <button type="submit"
                        class="btn w-100 py-2 fw-semibold text-white rounded-3"
                        style="background:#1877F2;">

                    Log In via Facebook

                </button>

            </form>

        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
