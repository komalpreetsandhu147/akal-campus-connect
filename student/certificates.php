<?php
/**
 * AKAL CAMPUS CONNECT - Student Digital Certificates & Awards
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('student');

$pageTitle = 'Digital Certificates & Credentials - AKAL CAMPUS CONNECT';
$userId = current_user_id();

$certificates = db_fetch_all("SELECT cert.*, e.title AS event_title, c.name AS club_name 
                              FROM certificates cert 
                              LEFT JOIN events e ON cert.event_id = e.id 
                              LEFT JOIN clubs c ON cert.club_id = c.id 
                              WHERE cert.user_id = ? 
                              ORDER BY cert.issue_date DESC", [$userId]);

$viewCertId = (int)($_GET['view'] ?? 0);
$selectedCert = null;
if ($viewCertId > 0) {
    $selectedCert = db_fetch("SELECT cert.*, e.title AS event_title, c.name AS club_name, u.name AS user_name 
                              FROM certificates cert 
                              LEFT JOIN events e ON cert.event_id = e.id 
                              LEFT JOIN clubs c ON cert.club_id = c.id 
                              JOIN users u ON cert.user_id = u.id 
                              WHERE cert.id = ? AND cert.user_id = ?", [$viewCertId, $userId]);
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="py-5 bg-soft">
    <div class="container py-2">
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <div>
                <h3 class="fw-bold text-navy mb-1"><i class="fa-solid fa-award text-gold me-2"></i>My Digital Certificates</h3>
                <p class="text-muted small mb-0">Official verified credentials issued by Akal University academic councils and student clubs</p>
            </div>
            <?php if ($selectedCert): ?>
                <button onclick="window.print()" class="btn btn-akal btn-sm">
                    <i class="fa-solid fa-print me-1"></i> Print / Download PDF
                </button>
            <?php endif; ?>
        </div>

        <?php if ($selectedCert): ?>
            <!-- PRINTABLE CERTIFICATE VIEW -->
            <div class="row justify-content-center mb-5">
                <div class="col-lg-10">
                    <div class="card border-0 shadow-lg printable-certificate">
                        <!-- Top University Brand -->
                        <div class="text-center mb-4">
                            <h2 class="fw-bold text-navy mb-1" style="letter-spacing: 1px; font-family: 'Playfair Display', serif;"><?= strtoupper(UNIVERSITY_NAME) ?></h2>
                            <div class="text-muted small text-uppercase" style="letter-spacing: 2px;">Talwandi Sabo, Bathinda, Punjab &bull; Established by The Kalgidhar Trust</div>
                            <hr class="my-3 mx-auto" style="width: 60%; border-top: 2px solid #f59e0b;">
                            <h4 class="text-uppercase fw-bold text-royal" style="letter-spacing: 3px;">Certificate of Appreciation &amp; Excellence</h4>
                        </div>

                        <!-- Body Prose -->
                        <div class="text-center my-4 py-2">
                            <p class="text-muted fst-italic mb-2" style="font-size: 1.1rem;">This is proudly presented to</p>
                            <h2 class="display-6 fw-extrabold text-navy mb-2 font-serif" style="text-decoration: underline; text-underline-offset: 6px;">
                                <?= e($selectedCert['student_name']) ?>
                            </h2>
                            <p class="text-muted small mb-4">For active co-curricular engagement and distinguished performance in</p>
                            <h4 class="fw-bold text-navy mb-3">
                                "<?= e($selectedCert['title']) ?>"
                            </h4>
                            <p class="text-secondary small max-w-700 mx-auto leading-relaxed" style="line-height: 1.8;">
                                <?= e($selectedCert['remarks']) ?>. Under the auspices of <strong><?= e($selectedCert['club_name'] ?? 'University Department Council') ?></strong> at Akal University.
                            </p>
                        </div>

                        <!-- Footer Details: Issue Date, QR Code Simulation, Signatures -->
                        <div class="row align-items-end mt-4 pt-4 border-top">
                            <div class="col-4 text-center">
                                <div class="border-top border-dark pt-2 small fw-bold">
                                    Faculty Coordinator<br>
                                    <span class="text-muted fw-normal">Club / Department</span>
                                </div>
                            </div>
                            <div class="col-4 text-center">
                                <div class="cert-gold-seal mx-auto mb-2">
                                    <i class="fa-solid fa-crown me-1"></i> AKAL<br>VERIFIED
                                </div>
                                <div class="text-muted font-monospace" style="font-size: 0.68rem;">
                                    Cert No: <?= e($selectedCert['certificate_no']) ?>
                                </div>
                            </div>
                            <div class="col-4 text-center">
                                <div class="border-top border-dark pt-2 small fw-bold">
                                    Dean Student Welfare<br>
                                    <span class="text-muted fw-normal">Akal University</span>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-4 small text-muted" style="font-size: 0.72rem;">
                            Issued on: <?= format_date($selectedCert['issue_date'], 'F d, Y') ?> &bull; Document verification available on campus connect portal.
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Certificates List Table -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white no-print">
            <h5 class="fw-bold text-navy mb-3"><i class="fa-solid fa-folder-open text-royal me-2"></i>Issued Credentials &amp; Certifications</h5>
            <?php if (!empty($certificates)): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-muted text-uppercase">
                            <tr>
                                <th>Certificate No.</th>
                                <th>Award Title</th>
                                <th>Event / Society</th>
                                <th>Issue Date</th>
                                <th class="text-end">View Document</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            <?php foreach ($certificates as $c): ?>
                                <tr>
                                    <td><code><?= e($c['certificate_no']) ?></code></td>
                                    <td class="fw-bold text-navy"><?= e($c['title']) ?></td>
                                    <td><?= e($c['event_title'] ?? $c['club_name'] ?? 'University Wide') ?></td>
                                    <td class="text-muted"><?= format_date($c['issue_date']) ?></td>
                                    <td class="text-end">
                                        <a href="<?= url('student/certificates.php?view=' . $c['id']) ?>" class="btn btn-sm btn-akal">
                                            <i class="fa-solid fa-eye me-1"></i> View / Print
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <p class="text-muted">No digital certificates have been issued yet. Participate in campus events to earn verified credentials!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
