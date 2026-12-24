<?php
/**
 * AKAL CAMPUS CONNECT - University Meetings Directory
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Official Meetings & Proceedings - AKAL CAMPUS CONNECT';

$typeFilter = trim($_GET['type'] ?? '');

$sql = "SELECT m.*, d.name AS department_name, c.name AS club_name 
        FROM meetings m 
        LEFT JOIN departments d ON m.department_id = d.id 
        LEFT JOIN clubs c ON m.club_id = c.id 
        WHERE 1=1";

$params = [];
if (!empty($typeFilter)) {
    $sql .= " AND m.meeting_type = ?";
    $params[] = $typeFilter;
}

$sql .= " ORDER BY m.meeting_date DESC, m.start_time DESC";
$meetings = db_fetch_all($sql, $params);

$meetingTypes = [
    'HOD meetings', 'Faculty meetings', 'Club president meetings',
    'Executive committee meetings', 'Student interaction meetings', 'Planning meetings'
];

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Meetings Hero -->
<section class="hero-gradient py-5 text-white">
    <div class="container py-3">
        <div class="max-w-700">
            <span class="hero-badge mb-3"><i class="fa-solid fa-handshake me-2 text-warning"></i> Institutional Governance &amp; Council</span>
            <h1 class="display-5 fw-extrabold mb-2">University Meetings &amp; Proceedings</h1>
            <p class="lead text-light opacity-90 mb-0">
                Transparent records of HOD deliberations, Club President summits, planning reviews, decisions taken, and action items.
            </p>
        </div>
    </div>
</section>

<!-- Filter Strip -->
<section class="py-4 bg-white border-bottom">
    <div class="container">
        <form method="GET" action="<?= url('meetings/index.php') ?>" class="row align-items-center g-3">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" class="form-control border-start-0 ps-1" data-filter-input=".meeting-card-item" placeholder="Search meeting title, agenda, chair...">
                </div>
            </div>
            <div class="col-md-5">
                <select name="type" class="form-select" onchange="this.form.submit()">
                    <option value="">All Meeting Categories</option>
                    <?php foreach ($meetingTypes as $t): ?>
                        <option value="<?= e($t) ?>" <?= ($typeFilter === $t) ? 'selected' : '' ?>><?= e($t) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 text-md-end">
                <?php if (!empty($typeFilter)): ?>
                    <a href="<?= url('meetings/index.php') ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
                <?php else: ?>
                    <span class="text-muted small">Showing <strong data-filter-count><?= count($meetings) ?></strong> records</span>
                <?php endif; ?>
            </div>
        </form>
    </div>
</section>

<!-- Meetings List -->
<section class="py-5 bg-soft">
    <div class="container py-2">
        <div class="row g-4" id="meetingsGrid">
            <?php if (!empty($meetings)): ?>
                <?php foreach ($meetings as $m): ?>
                    <div class="col-lg-6 meeting-card-item">
                        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100 hover-shadow transition">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-royal-light text-royal fw-bold"><?= e($m['meeting_type']) ?></span>
                                <span class="badge bg-light text-muted border"><?= format_date($m['meeting_date']) ?></span>
                            </div>

                            <h5 class="fw-bold text-navy mb-2">
                                <a href="<?= url('meetings/view.php?id=' . $m['id']) ?>" class="text-navy text-decoration-none hover-royal">
                                    <?= e($m['title']) ?>
                                </a>
                            </h5>

                            <div class="p-2.5 rounded-3 bg-light border small text-secondary mb-3">
                                <div class="mb-1"><i class="fa-solid fa-user-tie text-royal me-1.5"></i><strong>Chaired By:</strong> <?= e($m['chaired_by']) ?></div>
                                <div class="mb-1"><i class="fa-solid fa-location-dot text-gold me-1.5"></i><strong>Venue:</strong> <?= e($m['venue']) ?></div>
                                <div><i class="fa-regular fa-clock text-sky me-1.5"></i><strong>Duration:</strong> <?= format_time($m['start_time']) ?> to <?= format_time($m['end_time']) ?></div>
                            </div>

                            <div class="small text-muted mb-3">
                                <strong>Agenda:</strong><br>
                                <span style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    <?= e($m['agenda']) ?>
                                </span>
                            </div>

                            <?php if (!empty($m['decisions_taken'])): ?>
                                <div class="p-2.5 rounded-3 bg-success bg-opacity-10 border border-success border-opacity-25 small text-secondary mb-3">
                                    <strong class="text-success d-block mb-1"><i class="fa-solid fa-check-double me-1"></i> Key Decisions:</strong>
                                    <div class="text-truncate"><?= e($m['decisions_taken']) ?></div>
                                </div>
                            <?php endif; ?>

                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <span class="small text-muted text-truncate" style="max-width: 250px;">
                                    <i class="fa-solid fa-users me-1 text-royal"></i> <?= e($m['participants']) ?>
                                </span>
                                <a href="<?= url('meetings/view.php?id=' . $m['id']) ?>" class="btn btn-sm btn-akal flex-shrink-0">
                                    Minutes of Meeting &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted">No meeting records found.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
