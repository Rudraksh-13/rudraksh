<?php
/**
 * RUDRAKSH - User Client Portal Dashboard
 * View Quotes, Scheduled Meetings, Wishlist Items, and Profile Information
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_user_auth();

$user = get_logged_in_user();
$activeTab = $_GET['tab'] ?? 'overview';

$pageTitle = 'Client Dashboard';
$activeNav = 'dashboard';

// Fetch User's Quotes
$stmtQuotes = $pdo->prepare("SELECT * FROM quotes WHERE email = :email ORDER BY id DESC");
$stmtQuotes->execute(['email' => $user['email']]);
$userQuotes = $stmtQuotes->fetchAll();

// Fetch User's Meetings
$stmtMtgs = $pdo->prepare("SELECT * FROM meetings WHERE email = :email ORDER BY id DESC");
$stmtMtgs->execute(['email' => $user['email']]);
$userMeetings = $stmtMtgs->fetchAll();

// Fetch User's Wishlist with product details
$stmtWish = $pdo->prepare("
    SELECT w.id as wish_id, p.*, c.name as category_name 
    FROM wishlist w
    JOIN products p ON w.product_id = p.id
    JOIN categories c ON p.category_id = c.id
    WHERE w.user_id = :uid
    ORDER BY w.id DESC
");
$stmtWish->execute(['uid' => $user['id']]);
$wishlistProducts = $stmtWish->fetchAll();

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<!-- Dashboard Top Bar -->
<section class="py-4 bg-white border-bottom">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <span class="badge bg-light text-teal border px-3 py-1 rounded-pill small mb-1">B2B CLIENT PORTAL</span>
                <h2 class="fw-bold text-primary mb-0">Welcome, <?= e($user['full_name']); ?></h2>
                <div class="small text-muted"><?= e($user['company_name'] ?: 'Corporate Importer'); ?> &bull; <?= e($user['country']); ?></div>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= BASE_URL; ?>quote.php" class="btn-nx-primary btn-nx-sm">
                    <i class="bi bi-plus-circle me-1"></i> New RFQ
                </a>
                <a href="<?= BASE_URL; ?>quote-meet.php" class="btn-nx-outline btn-nx-sm">
                    <i class="bi bi-calendar-plus me-1"></i> Schedule Meeting
                </a>
                <a href="<?= BASE_URL; ?>logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Dashboard Main Content -->
<section class="py-5" style="background-color: var(--background-color);">
    <div class="container">
        <?php render_flash(); ?>

        <div class="row g-4">
            <!-- Sidebar Navigation Tabs -->
            <div class="col-lg-3">
                <div class="card border-0 rounded-4 shadow-sm p-3 bg-white">
                    <div class="nav flex-column nav-pills gap-1" id="v-pills-tab" role="tablist">
                        <a class="nav-link rounded-pill py-2 px-3 fw-semibold <?= $activeTab === 'overview' ? 'active bg-primary text-white' : 'text-dark'; ?>" href="<?= BASE_URL; ?>dashboard.php?tab=overview">
                            <i class="bi bi-speedometer2 me-2"></i> Account Overview
                        </a>
                        <a class="nav-link rounded-pill py-2 px-3 fw-semibold <?= $activeTab === 'quotes' ? 'active bg-primary text-white' : 'text-dark'; ?>" href="<?= BASE_URL; ?>dashboard.php?tab=quotes">
                            <i class="bi bi-file-earmark-text me-2"></i> My RFQs &amp; Quotes (<?= count($userQuotes); ?>)
                        </a>
                        <a class="nav-link rounded-pill py-2 px-3 fw-semibold <?= $activeTab === 'meetings' ? 'active bg-primary text-white' : 'text-dark'; ?>" href="<?= BASE_URL; ?>dashboard.php?tab=meetings">
                            <i class="bi bi-calendar-event me-2"></i> My Meetings (<?= count($userMeetings); ?>)
                        </a>
                        <a class="nav-link rounded-pill py-2 px-3 fw-semibold <?= $activeTab === 'wishlist' ? 'active bg-primary text-white' : 'text-dark'; ?>" href="<?= BASE_URL; ?>dashboard.php?tab=wishlist">
                            <i class="bi bi-heart me-2"></i> My Wishlist (<?= count($wishlistProducts); ?>)
                        </a>
                        <a class="nav-link rounded-pill py-2 px-3 fw-semibold <?= $activeTab === 'profile' ? 'active bg-primary text-white' : 'text-dark'; ?>" href="<?= BASE_URL; ?>profile.php">
                            <i class="bi bi-person-gear me-2"></i> Company Profile
                        </a>
                        <hr class="my-2">
                        <a class="nav-link rounded-pill py-2 px-3 fw-semibold text-danger" href="<?= BASE_URL; ?>logout.php">
                            <i class="bi bi-box-arrow-left me-2"></i> Sign Out
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main Tab Views -->
            <div class="col-lg-9">
                <?php if ($activeTab === 'overview'): ?>
                    <!-- Overview Tab -->
                    <div class="row g-3 mb-4">
                        <div class="col-sm-4">
                            <div class="stat-item bg-white">
                                <div class="stat-number"><?= count($userQuotes); ?></div>
                                <div class="stat-label">Active RFQ Requests</div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="stat-item bg-white">
                                <div class="stat-number"><?= count($userMeetings); ?></div>
                                <div class="stat-label">Scheduled Conferences</div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="stat-item bg-white">
                                <div class="stat-number"><?= count($wishlistProducts); ?></div>
                                <div class="stat-label">Bookmarked Products</div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 rounded-4 shadow-sm p-4 bg-white mb-4">
                        <h4 class="fw-bold text-primary mb-3 dot-heading">Recent Quote Inquiries</h4>
                        <?php if (empty($userQuotes)): ?>
                            <p class="text-muted small">You haven't requested any volume quotations yet. Browse our catalog to request an RFQ.</p>
                            <a href="<?= BASE_URL; ?>products.php" class="btn-nx-outline btn-nx-sm">Browse Products</a>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle small">
                                    <thead class="table-light">
                                        <tr>
                                            <th>RFQ Ref</th>
                                            <th>Product</th>
                                            <th>Quantity</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach (array_slice($userQuotes, 0, 3) as $q): ?>
                                            <tr>
                                                <td><strong class="text-teal"><?= e($q['rfq_code']); ?></strong></td>
                                                <td><?= e($q['product_name']); ?></td>
                                                <td><?= e($q['quantity']); ?></td>
                                                <td>
                                                    <span class="badge bg-primary-subtle text-primary border rounded-pill px-3"><?= e($q['status']); ?></span>
                                                </td>
                                                <td><?= date('M d, Y', strtotime($q['created_at'])); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>

                <?php elseif ($activeTab === 'quotes'): ?>
                    <!-- Quotes Tab -->
                    <div class="card border-0 rounded-4 shadow-sm p-4 bg-white">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="fw-bold text-primary m-0 dot-heading">All Quotation Requests (RFQs)</h4>
                            <a href="<?= BASE_URL; ?>quote.php" class="btn-nx-primary btn-nx-sm">New Quotation</a>
                        </div>
                        <?php if (empty($userQuotes)): ?>
                            <div class="text-center py-5">
                                <i class="bi bi-file-earmark-x text-muted fs-1 mb-2 d-block"></i>
                                <p class="text-muted">No quote inquiries found under this account.</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Tracking Code</th>
                                            <th>Target Product</th>
                                            <th>Quantity</th>
                                            <th>Status</th>
                                            <th>Submitted On</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($userQuotes as $q): ?>
                                            <tr>
                                                <td><span class="badge bg-light text-teal border fs-6"><?= e($q['rfq_code']); ?></span></td>
                                                <td>
                                                    <strong><?= e($q['product_name']); ?></strong>
                                                    <?php if (!empty($q['message'])): ?>
                                                        <div class="text-muted small text-truncate" style="max-width: 250px;"><?= e($q['message']); ?></div>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= e($q['quantity']); ?></td>
                                                <td>
                                                    <span class="badge bg-info-subtle text-info border rounded-pill px-3"><?= e($q['status']); ?></span>
                                                </td>
                                                <td class="small text-muted"><?= date('M d, Y H:i', strtotime($q['created_at'])); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>

                <?php elseif ($activeTab === 'meetings'): ?>
                    <!-- Meetings Tab -->
                    <div class="card border-0 rounded-4 shadow-sm p-4 bg-white">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="fw-bold text-primary m-0 dot-heading">Scheduled Video / Phone Appointments</h4>
                            <a href="<?= BASE_URL; ?>quote-meet.php" class="btn-nx-primary btn-nx-sm">Book New Meeting</a>
                        </div>
                        <?php if (empty($userMeetings)): ?>
                            <div class="text-center py-5">
                                <i class="bi bi-calendar-x text-muted fs-1 mb-2 d-block"></i>
                                <p class="text-muted">You have no upcoming or past scheduled meetings.</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Meeting Code</th>
                                            <th>Date &amp; Slot</th>
                                            <th>Type</th>
                                            <th>Google Meet &amp; Passcode</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($userMeetings as $m): ?>
                                            <tr>
                                                <td><span class="badge bg-light text-teal border fs-6"><?= e($m['meeting_code']); ?></span></td>
                                                <td>
                                                    <strong><?= date('l, M d, Y', strtotime($m['meeting_date'])); ?></strong>
                                                    <div class="text-muted small"><?= e($m['meeting_time']); ?></div>
                                                </td>
                                                <td><?= e($m['meeting_type']); ?></td>
                                                <td>
                                                    <?php if (!empty($m['meeting_link'])): ?>
                                                        <a href="<?= htmlspecialchars($m['meeting_link']); ?>" target="_blank" class="btn btn-sm btn-warning text-dark fw-bold rounded-pill px-3 py-1 mb-1">
                                                            <i class="bi bi-camera-video-fill me-1"></i> Join Google Meet
                                                        </a>
                                                    <?php else: ?>
                                                        <span class="text-muted small">Link pending</span>
                                                    <?php endif; ?>
                                                    <?php if (!empty($m['meeting_password'])): ?>
                                                        <div class="small text-muted font-monospace mt-1">Pass: <strong class="text-dark"><?= e($m['meeting_password']); ?></strong></div>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <span class="badge bg-success-subtle text-success border rounded-pill px-3"><?= e($m['status']); ?></span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>

                <?php elseif ($activeTab === 'wishlist'): ?>
                    <!-- Wishlist Tab -->
                    <div class="card border-0 rounded-4 shadow-sm p-4 bg-white">
                        <h4 class="fw-bold text-primary mb-4 dot-heading">My Saved Wishlist</h4>
                        <?php if (empty($wishlistProducts)): ?>
                            <div class="text-center py-5">
                                <i class="bi bi-heart text-muted fs-1 mb-2 d-block"></i>
                                <p class="text-muted">Your wishlist is currently empty.</p>
                                <a href="<?= BASE_URL; ?>products.php" class="btn-nx-primary btn-nx-sm">Explore Catalog</a>
                            </div>
                        <?php else: ?>
                            <div class="row g-4">
                                <?php foreach ($wishlistProducts as $wp): ?>
                                    <div class="col-md-6 col-xl-4">
                                        <div class="product-card">
                                            <div class="product-img-wrapper" style="height: 200px;">
                                                <button class="product-wishlist-btn active" data-product-id="<?= $wp['id']; ?>" title="Remove from Wishlist">
                                                    <i class="bi bi-heart-fill"></i>
                                                </button>
                                                <img src="<?= BASE_URL; ?>assets/images/products/<?= e($wp['main_image']); ?>" alt="<?= e($wp['product_name']); ?>" class="product-img-main">
                                            </div>
                                            <div class="product-content">
                                                <h5 class="product-title" style="font-size: 0.95rem;">
                                                    <a href="<?= BASE_URL; ?>product-details.php?id=<?= $wp['id']; ?>">
                                                        <?= e($wp['product_name']); ?>
                                                    </a>
                                                </h5>
                                                <div class="product-actions mt-3">
                                                    <a href="<?= BASE_URL; ?>product-details.php?id=<?= $wp['id']; ?>" class="btn btn-sm btn-outline-secondary rounded-pill py-2">
                                                        Details
                                                    </a>
                                                    <a href="<?= BASE_URL; ?>quote.php?product_id=<?= $wp['id']; ?>" class="btn-nx-primary btn-nx-sm justify-content-center">
                                                        Get Quote
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
