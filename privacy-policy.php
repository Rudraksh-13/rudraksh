<?php
/**
 * Privacy Policy
 * Rudraksh Global Company
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/languages.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Privacy Policy';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Header -->
<section class="page-banner py-5 bg-dark text-white text-center position-relative" style="background: linear-gradient(135deg, #101317 0%, #202328 100%);">
    <div class="container py-4">
        <h1 class="fw-bold mb-2 text-white">Privacy Policy</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="<?= BASE_URL ?>" class="text-copper text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active text-white-50" aria-current="page">Privacy Policy</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Content -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="bg-white p-5 rounded-4 shadow-sm">
                    <p class="text-muted mb-4"><strong>Effective Date:</strong> January 1, 2026 | <strong>Last Updated:</strong> February 2026</p>

                    <h4 class="fw-bold text-dark mb-3">1. Overview & Commitment</h4>
                    <p class="text-muted">
                        RUDRAKSH GLOBAL COMPANY ("we", "our", or "us") is dedicated to protecting the confidentiality and privacy of our international trade partners, commercial buyers, importers, and website visitors. This Privacy Policy outlines how we collect, process, utilize, and safeguard information submitted via our export portal (rudrakshglobal.com).
                    </p>

                    <h4 class="fw-bold text-dark mt-4 mb-3">2. Information We Collect</h4>
                    <p class="text-muted">
                        When you interact with our website—such as submitting a Request for Quotation (RFQ), scheduling a virtual meeting, creating a buyer account, or applying for a career opening—we may collect:
                    </p>
                    <ul class="text-muted">
                        <li><strong>Personal & Corporate Identifiers:</strong> Name, corporate email address, business telephone/WhatsApp numbers, company name, designated import port, and country of operation.</li>
                        <li><strong>Commercial Specifications:</strong> Product requirements, bill of quantities (BOQ), technical architectural drawings, and CAD attachments.</li>
                        <li><strong>Technical & Browsing Data:</strong> IP address, browser type, device information, operating system, and geographical country origin (used for regional language and currency customization).</li>
                    </ul>

                    <h4 class="fw-bold text-dark mt-4 mb-3">3. How We Use Your Information</h4>
                    <p class="text-muted">
                        We utilize collected data strictly for legitimate commercial international trade operations, including:
                    </p>
                    <ul class="text-muted">
                        <li>Generating proforma quotations, container shipping freight estimates, and calculating CIF/FOB pricing.</li>
                        <li>Fulfilling technical documentation requests (Material Test Certificates, Mill Certificates, Inspection Reports).</li>
                        <li>Scheduling and hosting virtual business video meetings with our overseas export directors.</li>
                        <li>Managing buyer portal user credentials and order histories.</li>
                        <li>Recruitment review for career applications.</li>
                    </ul>

                    <h4 class="fw-bold text-dark mt-4 mb-3">4. Information Sharing & Third Parties</h4>
                    <p class="text-muted">
                        We do not sell, rent, or lease our commercial client database to any third-party marketing entities. Information is disclosed solely to authorized trade logistics parties strictly as required to fulfill international shipping orders, such as:
                    </p>
                    <ul class="text-muted">
                        <li>Accredited international freight forwarders, container shipping lines, and Customs Clearing Agents (CHA).</li>
                        <li>Independent third-party inspection agencies (e.g., SGS, Bureau Veritas, TUV SUD) upon buyer request.</li>
                        <li>Authorized banking institutions for processing Letters of Credit (L/C) or Bank Wire Transfers (T/T).</li>
                    </ul>

                    <h4 class="fw-bold text-dark mt-4 mb-3">5. Data Security</h4>
                    <p class="text-muted">
                        We implement industry-standard 256-bit SSL encryption across all data transmissions, secure password hashing (BCrypt), and role-based administrative access controls to prevent unauthorized access, loss, or disclosure.
                    </p>

                    <h4 class="fw-bold text-dark mt-4 mb-3">6. Cookies & Multilingual Preferences</h4>
                    <p class="text-muted">
                        Our website utilizes standard session cookies to remember your selected language (English, Gujarati, Hindi, Arabic, French, German, Spanish, Chinese) and your product wishlist preferences during active browsing sessions.
                    </p>

                    <h4 class="fw-bold text-dark mt-4 mb-3">7. Contact the Data Protection Officer</h4>
                    <p class="text-muted mb-0">
                        If you have questions or wish to request data correction or deletion, contact our compliance team:
                        <br><strong>Rudraksh Global Company Private Limited</strong>
                        <br>Plot No. 42-45, GIDC Industrial Estate, Shapar (Veraval), Rajkot - 360024, Gujarat, INDIA
                        <br>Email: <a href="mailto:info@rudrakshglobal.com" class="text-copper">info@rudrakshglobal.com</a> | Tel: +91 98765 43210
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
