<?php
/**
 * AKAL CAMPUS CONNECT - Downloadable / Printable Event Report
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

$id = (int)($_GET['id'] ?? 0);
$event = db_fetch("SELECT e.*, d.name AS department_name, d.code AS dept_code, c.name AS club_name 
                   FROM events e 
                   JOIN departments d ON e.department_id = d.id 
                   LEFT JOIN clubs c ON e.club_id = c.id 
                   WHERE e.id = ?", [$id]);

if (!$event) {
    die("Event report not found.");
}

$pageTitle = 'Event Report - ' . e($event['title']);

// Registered / attended count
$totalRegistered = db_count("SELECT COUNT(*) FROM event_registrations WHERE event_id = ?", [$id]);
$totalAttended = db_count("SELECT COUNT(*) FROM event_registrations WHERE event_id = ? AND attended = 1", [$id]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #1e293b; background: #f8fafc; }
        .report-paper { max-width: 860px; margin: 30px auto; background: #ffffff; padding: 50px; border-radius: 8px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        .univ-header { border-bottom: 3px double #0b1e3d; padding-bottom: 20px; margin-bottom: 30px; }
        .meta-table td { padding: 6px 12px; font-size: 0.9rem; }
        @media print {
            body { background: #ffffff; }
            .report-paper { box-shadow: none; margin: 0; padding: 20px; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

<div class="container no-print py-3 text-center">
    <div class="d-inline-flex gap-2">
        <button onclick="window.print()" class="btn btn-primary px-4 fw-bold">
            <i class="fa-solid fa-print me-2"></i> Print / Save as PDF
        </button>
        <a href="<?= url('events/view.php?id=' . $event['id']) ?>" class="btn btn-outline-secondary">
            &larr; Back to Event Page
        </a>
    </div>
</div>

<div class="report-paper">
    <!-- University Letterhead -->
    <div class="univ-header text-center">
        <h2 class="fw-bold mb-1" style="color: #0b1e3d; letter-spacing: 0.5px;"><?= strtoupper(UNIVERSITY_NAME) ?></h2>
        <div class="text-muted small fw-semibold"><?= UNIVERSITY_AFFILIATION ?></div>
        <div class="small text-secondary"><?= UNIVERSITY_LOCATION ?> &bull; <?= UNIVERSITY_EMAIL ?></div>
        <hr class="my-3">
        <div class="d-flex justify-content-between align-items-center">
            <span class="badge bg-dark px-3 py-1.5 text-uppercase fw-bold">Official Activity &amp; Event Report</span>
            <span class="text-muted small"><strong>Doc Ref:</strong> AU-REP-<?= date('Y') ?>-<?= str_pad($event['id'], 4, '0', STR_PAD_LEFT) ?></span>
        </div>
    </div>

    <!-- Event Title -->
    <h3 class="fw-bold text-center mb-4" style="color: #0b1e3d;"><?= e($event['title']) ?></h3>

    <!-- Metadata Table -->
    <div class="table-responsive mb-4">
        <table class="table table-bordered meta-table">
            <tbody>
                <tr>
                    <td class="bg-light fw-bold" style="width: 25%;">Organizing Department</td>
                    <td style="width: 25%;"><?= e($event['department_name']) ?></td>
                    <td class="bg-light fw-bold" style="width: 25%;">Organizing Club</td>
                    <td style="width: 25%;"><?= e($event['club_name'] ?? 'Departmental Direct') ?></td>
                </tr>
                <tr>
                    <td class="bg-light fw-bold">Event Category</td>
                    <td><?= e($event['category']) ?></td>
                    <td class="bg-light fw-bold">Date of Event</td>
                    <td><?= format_date($event['event_date'], 'F d, Y') ?></td>
                </tr>
                <tr>
                    <td class="bg-light fw-bold">Time Duration</td>
                    <td><?= format_time($event['start_time']) ?> to <?= format_time($event['end_time']) ?></td>
                    <td class="bg-light fw-bold">Venue</td>
                    <td><?= e($event['venue']) ?></td>
                </tr>
                <tr>
                    <td class="bg-light fw-bold">Faculty Coordinator</td>
                    <td><?= e($event['faculty_coordinator']) ?></td>
                    <td class="bg-light fw-bold">Chief Guest / Speaker</td>
                    <td><?= e($event['chief_guest'] ?? 'N/A') ?></td>
                </tr>
                <tr>
                    <td class="bg-light fw-bold">Total Registered</td>
                    <td><?= $event['registered_count'] > 0 ? $event['registered_count'] : $totalRegistered ?> Students</td>
                    <td class="bg-light fw-bold">Status</td>
                    <td><span class="badge bg-success"><?= strtoupper($event['status']) ?></span></td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- 1. Executive Summary -->
    <div class="mb-4">
        <h5 class="fw-bold border-bottom pb-2" style="color: #0b1e3d;">1. Executive Summary &amp; Overview</h5>
        <p class="text-secondary small leading-relaxed" style="text-align: justify;">
            <?= nl2br(e($event['description'])) ?>
        </p>
    </div>

    <!-- 2. Activities Conducted -->
    <?php if (!empty($event['activities_conducted'])): ?>
        <div class="mb-4">
            <h5 class="fw-bold border-bottom pb-2" style="color: #0b1e3d;">2. Detailed Activities &amp; Methodology</h5>
            <p class="text-secondary small leading-relaxed" style="text-align: justify;">
                <?= nl2br(e($event['activities_conducted'])) ?>
            </p>
        </div>
    <?php endif; ?>

    <!-- 3. Learning Outcomes & Skills -->
    <?php if (!empty($event['learning_outcomes']) || !empty($event['skills_developed'])): ?>
        <div class="mb-4">
            <h5 class="fw-bold border-bottom pb-2" style="color: #0b1e3d;">3. Learning Outcomes &amp; Skills Acquired</h5>
            <?php if (!empty($event['learning_outcomes'])): ?>
                <div class="mb-2 text-secondary small">
                    <strong>Specific Student Outcomes:</strong><br>
                    <?= nl2br(e($event['learning_outcomes'])) ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($event['skills_developed'])): ?>
                <div class="text-secondary small">
                    <strong>Competencies Fostered:</strong> <?= e($event['skills_developed']) ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- 4. Winners & Rewards -->
    <?php if (!empty($event['winners']) || !empty($event['rewards_certificates'])): ?>
        <div class="mb-4">
            <h5 class="fw-bold border-bottom pb-2" style="color: #0b1e3d;">4. Winners, Honors &amp; Merit Awards</h5>
            <?php if (!empty($event['winners'])): ?>
                <div class="p-3 bg-light rounded border mb-2 small text-secondary">
                    <?= nl2br(e($event['winners'])) ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($event['rewards_certificates'])): ?>
                <div class="small text-muted">
                    <strong>Certificates &amp; Rewards:</strong> <?= e($event['rewards_certificates']) ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Signatures Section -->
    <div class="row pt-5 mt-5">
        <div class="col-4 text-center">
            <div class="border-top pt-2 small fw-bold">
                <?= e($event['faculty_coordinator']) ?><br>
                <span class="text-muted fw-normal">Faculty Coordinator</span>
            </div>
        </div>
        <div class="col-4 text-center">
            <div class="border-top pt-2 small fw-bold">
                Head of Department<br>
                <span class="text-muted fw-normal"><?= e($event['dept_code']) ?> Department</span>
            </div>
        </div>
        <div class="col-4 text-center">
            <div class="border-top pt-2 small fw-bold">
                Dean Student Welfare<br>
                <span class="text-muted fw-normal"><?= UNIVERSITY_NAME ?></span>
            </div>
        </div>
    </div>
</div>

</body>
</html>
