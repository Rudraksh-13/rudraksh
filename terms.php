<?php
/**
 * Terms and Conditions
 * Rudraksh Global Company
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/languages.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Terms & Conditions';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Header -->
<section class="page-banner py-5 bg-dark text-white text-center position-relative" style="background: linear-gradient(135deg, #101317 0%, #202328 100%);">
    <div class="container py-4">
        <h1 class="fw-bold mb-2 text-white">Export Terms & Commercial Conditions</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="<?= BASE_URL ?>" class="text-copper text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active text-white-50" aria-current="page">Terms & Conditions</li>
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
                    <p class="text-muted mb-4"><strong>Effective Date:</strong> January 1, 2026</p>

                    <h4 class="fw-bold text-dark mb-3">1. Scope of Agreement</h4>
                    <p class="text-muted">
                        These Commercial Terms & Conditions govern all quotations, proforma invoices, sales contracts, manufacturing orders, and export shipments executed by RUDRAKSH GLOBAL COMPANY ("Seller / Manufacturer") to international buyers, distributors, contractors, and procurement organizations ("Buyer").
                    </p>

                    <h4 class="fw-bold text-dark mt-4 mb-3">2. Quotation Validity & Pricing</h4>
                    <ul class="text-muted">
                        <li>All export quotations generated on our portal or issued directly by our sales desk remain valid for the period specified on the formal Proforma Invoice (standard: 30 calendar days).</li>
                        <li>Pricing is quoted in United States Dollars (USD), Euros (EUR), British Pounds (GBP), or Indian Rupees (INR) as agreed in writing.</li>
                        <li>Prices are subject to revision prior to final contract signing in cases of severe raw material index fluctuations (e.g., LME copper/zinc indices or virgin polymer resin benchmarks).</li>
                    </ul>

                    <h4 class="fw-bold text-dark mt-4 mb-3">3. International Commercial Incoterms 2020</h4>
                    <p class="text-muted">
                        All export transactions are executed strictly in accordance with Incoterms 2020:
                    </p>
                    <ul class="text-muted">
                        <li><strong>FOB (Free on Board):</strong> Seller delivers goods loaded onto the buyer-nominated vessel at designated Indian gateway ports (Mundra, Kandla, Pipavav, or JNPT Mumbai). Ocean freight and marine insurance are the Buyer's responsibility.</li>
                        <li><strong>CIF (Cost, Insurance & Freight):</strong> Seller delivers cargo to the designated overseas destination port, including ocean carriage and Institute Cargo Clauses (A) marine transit insurance.</li>
                        <li><strong>CFR (Cost & Freight):</strong> Seller covers carriage to destination port; cargo insurance is secured by Buyer.</li>
                    </ul>

                    <h4 class="fw-bold text-dark mt-4 mb-3">4. Commercial Payment Terms</h4>
                    <p class="text-muted">
                        Unless formally agreed otherwise in a signed bilateral framework agreement, standard international trade payment terms include:
                    </p>
                    <ul class="text-muted">
                        <li><strong>Telegraphic Transfer (T/T):</strong> 30% advance deposit upon order confirmation and PI issuance; 70% balance payable against scanned copy of clean on-board Bill of Lading (B/L) and commercial shipping invoice.</li>
                        <li><strong>Letter of Credit (L/C):</strong> 100% Irrevocable, Confirmed Letter of Credit at Sight opened through a prime international tier-1 bank, allowing transshipment and partial shipments unless mutually restricted.</li>
                    </ul>

                    <h4 class="fw-bold text-dark mt-4 mb-3">5. Manufacturing Tolerances & Quality Inspection</h4>
                    <ul class="text-muted">
                        <li>All products are manufactured under ISO 9001:2015 quality assurance protocols. Dimensional tolerances, surface finishes (PVD, brushed, antique), and material test certificates conform to standard international norms (ASTM, EN, DIN, IS).</li>
                        <li>The Buyer has the full contractual right to inspect goods at our manufacturing plants in Rajkot, Gujarat prior to container stuffing, either personally or through independent inspection authorities (SGS, TUV, Bureau Veritas, Intertek).</li>
                    </ul>

                    <h4 class="fw-bold text-dark mt-4 mb-3">6. Packaging & Export Labeling</h4>
                    <p class="text-muted">
                        All goods are packaged for extreme ocean transit conditions: moisture-barrier poly-wrapping, heavy-duty seaworthy 7-ply corrugated cartons, barcode labeling, edge protectors, and fumigated ISPM-15 heat-treated wooden pallets.
                    </p>

                    <h4 class="fw-bold text-dark mt-4 mb-3">7. Force Majeure & Jurisdiction</h4>
                    <p class="text-muted mb-0">
                        Neither party shall be liable for non-performance or shipping delays caused by acts of God, maritime blockades, war, strikes, epidemics, or port embargos. In the event of dispute, the parties shall endeavor to resolve matters via amicable commercial negotiation, failing which arbitration shall take place under the jurisdiction of courts in Rajkot, Gujarat, India.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
