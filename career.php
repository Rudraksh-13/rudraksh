<?php
/**
 * Career Opportunities Page
 * Rudraksh Global Company
 */

$pageTitle = "Careers at Rudraksh Global | Join Our Global Export Team";
$pageDescription = "Explore exciting global trade, engineering, quality control, and logistics career opportunities at Rudraksh Global Company.";

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$successMessage = '';
$errorMessage = '';

// Handle Application Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!verifyCSRFToken($token)) {
        $errorMessage = 'Invalid session token. Please try again.';
    } else {
        $jobId = (int)($_POST['job_id'] ?? 0);
        $preferredJobType = sanitize($_POST['preferred_job_type'] ?? '');
        if ($preferredJobType === 'Other' && !empty($_POST['custom_job_type'])) {
            $preferredJobType = sanitize($_POST['custom_job_type']);
        }
        $fullName = sanitize($_POST['full_name'] ?? '');
        $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $phone = sanitize($_POST['phone'] ?? '');
        $experience = sanitize($_POST['experience'] ?? '');
        $currentCompany = sanitize($_POST['current_company'] ?? '');
        $coverNote = sanitize($_POST['cover_note'] ?? '');

        if (!$jobId || !$fullName || !$email || !$phone || !$experience) {
            $errorMessage = 'Please complete all required fields.';
        } elseif (empty($_FILES['resume_file']['name']) || $_FILES['resume_file']['error'] !== UPLOAD_ERR_OK) {
            $errorMessage = 'Please upload your resume in PDF or Word format.';
        } else {
            $allowedExtensions = ['pdf', 'doc', 'docx'];
            $fileInfo = pathinfo($_FILES['resume_file']['name']);
            $ext = strtolower($fileInfo['extension'] ?? '');

            if (!in_array($ext, $allowedExtensions)) {
                $errorMessage = 'Invalid resume format. Only PDF, DOC, and DOCX files are accepted.';
            } elseif ($_FILES['resume_file']['size'] > 5 * 1024 * 1024) {
                $errorMessage = 'Resume file size must not exceed 5MB.';
            } else {
                $resumeName = 'resume_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                $destPath = ROOT_PATH . 'uploads/resumes/' . $resumeName;

                if (move_uploaded_file($_FILES['resume_file']['tmp_name'], $destPath)) {
                    try {
                        $db = getDB();
                        if (empty($preferredJobType) && $jobId > 0) {
                            $jStmt = $db->prepare("SELECT title FROM jobs WHERE id = ?");
                            $jStmt->execute([$jobId]);
                            $preferredJobType = $jStmt->fetchColumn() ?: 'General Position';
                        }
                        $stmt = $db->prepare("
                            INSERT INTO job_applications (
                                job_id, preferred_job_type, name, full_name, email, phone, 
                                experience, current_company, resume_file, resume_path, cover_note
                            ) VALUES (
                                ?, ?, ?, ?, ?, ?, 
                                ?, ?, ?, ?, ?
                            )
                        ");
                        $stmt->execute([
                            $jobId, $preferredJobType, $fullName, $fullName, $email, $phone, 
                            $experience, $currentCompany, $resumeName, 'uploads/resumes/' . $resumeName, $coverNote
                        ]);

                        $successMessage = "Thank you, {$fullName}! Your application for \"{$preferredJobType}\" has been successfully submitted. Our human resources department will review your profile and reach out.";
                    } catch (Exception $e) {
                        $errorMessage = 'Database error: ' . $e->getMessage();
                    }
                } else {
                    $errorMessage = 'Failed to upload resume file. Please try again.';
                }
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';

// Fetch open jobs
try {
    $db = getDB();
    $jobsStmt = $db->query("SELECT * FROM jobs WHERE status = 'Active' ORDER BY id ASC");
    $activeJobs = $jobsStmt->fetchAll();
} catch (Exception $e) {
    $activeJobs = [];
}
?>

<!-- Header Banner -->
<section class="py-5 text-white" style="background: radial-gradient(circle at right, #1f2732 0%, var(--primary-dark) 100%);">
    <div class="container py-3">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark px-3 py-1 rounded-pill mb-2 fw-bold" style="background: var(--copper) !important; color: #FFF !important;">
                    Join Our International Team
                </span>
                <h1 class="display-6 fw-bold text-white mb-2">Build a Global Career with Rudraksh</h1>
                <p class="text-secondary mb-0">
                    We foster high-caliber talent in international trade, metallurgical engineering, advanced composites, and logistics.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Career Culture Overview -->
<section class="py-5 bg-white">
    <div class="container py-3">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="text-uppercase fw-bold text-copper small">Work With Us</span>
                <h2 class="display-6 fw-bold mt-1 mb-3">Shaping the Future of Indian Manufacturing on the World Stage</h2>
                <p class="text-muted lead fs-6">
                    At Rudraksh Global, our people are our cornerstone. Working at our Rajkot facilities and global commercial desks means engaging with leading architecture firms and multinational infrastructure contractors across Europe, the Americas, and the Middle East.
                </p>
                <div class="row g-3 mt-2">
                    <div class="col-6">
                        <div class="border rounded-3 p-3">
                            <h5 class="fw-bold text-copper mb-1">Global Exposure</h5>
                            <p class="small text-muted mb-0">Direct engagement with international trade partners and expos.</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded-3 p-3">
                            <h5 class="fw-bold text-copper mb-1">Advanced Technology</h5>
                            <p class="small text-muted mb-0">Work with state-of-the-art CNC, PVD, and automated pultrusion systems.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="<?= BASE_URL ?>assets/images/products/p31.jpeg" alt="Rudraksh Facility" class="img-fluid rounded-4 shadow-sm w-100" style="height: 340px; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<!-- Open Positions Listing -->
<section class="py-5" style="background-color: var(--background);">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-5">
            <span class="text-uppercase fw-bold text-copper small">Current Openings</span>
            <h2 class="fw-bold mt-1">Available Career Opportunities</h2>
            <p class="text-muted">Apply online below or upload your CV for ongoing consideration.</p>
        </div>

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

        <div class="row g-4">
            <?php foreach ($activeJobs as $job): ?>
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 bg-white p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-light text-copper border fw-bold px-3 py-1"><?= htmlspecialchars($job['department']) ?></span>
                            <span class="badge bg-dark px-2 py-1 small"><?= htmlspecialchars($job['employment_type']) ?></span>
                        </div>
                        <h4 class="fw-bold text-dark mb-2"><?= htmlspecialchars($job['title']) ?></h4>
                        <div class="d-flex flex-wrap gap-3 small text-muted mb-3">
                            <span><i class="fas fa-map-marker-alt text-copper me-1"></i> <?= htmlspecialchars($job['location']) ?></span>
                            <span><i class="fas fa-briefcase text-copper me-1"></i> <?= htmlspecialchars($job['experience']) ?></span>
                            <span><i class="fas fa-user-friends text-copper me-1"></i> <?= htmlspecialchars($job['openings']) ?> Opening(s)</span>
                        </div>
                        <p class="small text-muted mb-3">
                            <?= htmlspecialchars($job['description']) ?>
                        </p>
                        <div class="bg-light p-3 rounded-3 small text-dark mb-4 border">
                            <strong>Key Requirements:</strong> <?= htmlspecialchars($job['requirements']) ?>
                        </div>
                        <div class="mt-auto">
                            <button type="button" class="btn btn-warning rounded-pill px-4 fw-bold text-white" style="background: var(--copper); border-color: var(--copper);" data-bs-toggle="modal" data-bs-target="#applyJobModal" onclick="prepareApplyModal(<?= $job['id'] ?>, '<?= htmlspecialchars(addslashes($job['title'])) ?>')">
                                Apply for this Position <i class="fas fa-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <!-- Open / General Career Application Option -->
            <div class="col-12 mt-4">
                <div class="card border-0 rounded-4 p-4 text-center bg-white shadow-sm border-top border-4" style="border-top-color: var(--copper) !important;">
                    <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle p-3 mb-2 mx-auto" style="width: 60px; height: 60px;">
                        <i class="fas fa-user-tie text-copper fs-4"></i>
                    </div>
                    <h4 class="fw-bold mb-2 text-dark">Don't see your specific role listed above?</h4>
                    <p class="text-muted small mx-auto mb-3" style="max-width: 650px;">
                        Tell us what kind of job you want! Submit an open application by specifying your desired job profile, and our Human Resources team will review your CV for upcoming opportunities.
                    </p>
                    <div>
                        <button type="button" class="btn btn-warning rounded-pill px-4 py-2 fw-bold text-white shadow-sm" style="background: var(--copper); border-color: var(--copper);" data-bs-toggle="modal" data-bs-target="#applyJobModal" onclick="prepareApplyModal(1, 'General / Open Career Application')">
                            <i class="fas fa-paper-plane me-1"></i> Submit Open Application
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Job Application Modal -->
<div class="modal fade" id="applyJobModal" tabindex="-1" aria-labelledby="applyJobModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header text-white p-4" style="background: #041B2F; border-bottom: 2.5px solid #DC844C;">
                <div>
                    <h5 class="modal-title fw-bold text-white" id="applyJobModalLabel">
                        <i class="fas fa-file-signature text-copper me-2"></i>Job Application Form
                    </h5>
                    <small class="text-warning fw-semibold" id="modalJobTitle">Position Title</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASE_URL ?>career.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                <input type="hidden" name="job_id" id="modalJobId" value="1">

                <div class="modal-body p-4 bg-white">
                    <div class="row g-3">
                        <!-- Preferred Job Type / Role -->
                        <div class="col-md-12">
                            <label class="form-label fw-bold text-dark mb-1">
                                What kind of job are you looking for? <span class="text-danger">*</span>
                            </label>
                            <select name="preferred_job_type" id="preferredJobTypeSelect" class="form-select form-select-lg fw-semibold" onchange="toggleCustomJobType(this.value)" required>
                                <option value="">-- Choose what kind of job you want --</option>
                                <option value="International Export Sales & Business Development">International Export Sales &amp; Business Development</option>
                                <option value="Quality Assurance & Metallurgical Inspection">Quality Assurance &amp; Metallurgical Inspection</option>
                                <option value="CNC Machining & Precision Engineering">CNC Machining &amp; Precision Engineering</option>
                                <option value="Freight Logistics, Shipping & Export Documentation">Freight Logistics, Shipping &amp; Export Documentation</option>
                                <option value="Accounts, Commercial Taxation & Finance">Accounts, Commercial Taxation &amp; Finance</option>
                                <option value="Architectural Hardware Design & CAD">Architectural Hardware Design &amp; CAD</option>
                                <option value="Warehouse, Packaging & Dispatch Operations">Warehouse, Packaging &amp; Dispatch Operations</option>
                                <option value="GFRP Composite Rebar & Pultrusion Engineering">GFRP Composite Rebar &amp; Pultrusion Engineering</option>
                                <option value="Office Administration & HR">Office Administration &amp; HR</option>
                                <option value="Other">Other / Custom Job Role (Specify below)</option>
                            </select>
                            <input type="text" name="custom_job_type" id="customJobTypeInput" class="form-control mt-2" placeholder="Write the exact job title/role you want (e.g. Graphic Designer, Store Incharge)..." style="display: none;">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="full_name" class="form-control" required placeholder="e.g. Anand Sharma">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" required placeholder="name@email.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Mobile Phone Number <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" required placeholder="+91 98765 43210">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Total Professional Experience <span class="text-danger">*</span></label>
                            <input type="text" name="experience" class="form-control" required placeholder="e.g. 3-5 Years in Export / Fresher">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-dark">Current Company / Organization</label>
                            <input type="text" name="current_company" class="form-control" placeholder="Company Name & Designation (if currently employed)">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-dark">Upload Resume / CV (PDF or Word) <span class="text-danger">*</span></label>
                            <input type="file" name="resume_file" class="form-control" required accept=".pdf,.doc,.docx">
                            <small class="text-muted">Maximum file size: 5MB. Accepted formats: PDF, DOC, DOCX.</small>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-dark">Cover Note / Key Strengths / Expectations</label>
                            <textarea name="cover_note" class="form-control" rows="3" placeholder="Tell us why you are interested in this type of job, your expected CTC, notice period..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light p-3 border-top">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning rounded-pill px-5 fw-bold text-white shadow-sm" style="background: var(--copper); border-color: var(--copper);">
                        <i class="fas fa-check-circle me-1"></i> Submit Application
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function prepareApplyModal(jobId, jobTitle) {
    document.getElementById('modalJobId').value = jobId;
    document.getElementById('modalJobTitle').textContent = jobTitle;
    const sel = document.getElementById('preferredJobTypeSelect');
    const customInp = document.getElementById('customJobTypeInput');

    if (jobTitle && jobTitle.indexOf('General') === -1) {
        let matched = false;
        for (let i = 0; i < sel.options.length; i++) {
            if (sel.options[i].value.toLowerCase().indexOf(jobTitle.toLowerCase().split(' ')[0]) !== -1) {
                sel.selectedIndex = i;
                matched = true;
                break;
            }
        }
        if (!matched) {
            sel.value = 'Other';
            customInp.style.display = 'block';
            customInp.value = jobTitle;
        } else {
            customInp.style.display = 'none';
        }
    } else {
        sel.value = '';
        customInp.style.display = 'none';
        customInp.value = '';
    }
}

function toggleCustomJobType(val) {
    const inp = document.getElementById('customJobTypeInput');
    if (val === 'Other') {
        inp.style.display = 'block';
        inp.required = true;
        inp.focus();
    } else {
        inp.style.display = 'none';
        inp.required = false;
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
