<?php
/**
 * AKAL CAMPUS CONNECT - Minutes of Meeting (MOM) Detail View
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

$id = (int)($_GET['id'] ?? 0);
$meeting = db_fetch("SELECT m.*, d.name AS department_name, c.name AS club_name 
                      FROM meetings m 
                      LEFT JOIN departments d ON m.department_id = d.id 
                      LEFT JOIN clubs c ON m.club_id = c.id 
                      WHERE m.id = ?", [$id]);

if (!$meeting) {
    set_flash('danger', 'Meeting record not found.');
    redirect('meetings/index.php');
}

$pageTitle = 'Minutes of Meeting: ' . e($meeting['title']) . ' - AKAL CAMPUS CONNECT';

require_once __DIR__ . '/../includes/header.php';
?>

<div class="py-5 bg-soft">
    <div class="container py-2">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <!-- Top Actions Bar -->
                <div class="d-flex justify-content-between align-items-center mb-4 no-print">
                    <a href="<?= url('meetings/index.php') ?>" class="btn btn-outline-secondary btn-sm">
                        <i class="fa-solid fa-arrow-left me-1"></i> Back to Meetings
                    </a>
                    <button onclick="window.print()" class="btn btn-outline-primary btn-sm">
                        <i class="fa-solid fa-print me-1"></i> Print Minutes
                    </button>
                </div>

                <!-- Meeting Paper Card -->
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                    <div class="d-flex flex-wrap justify-content-between align-items-center border-bottom pb-3 mb-4">
                        <div>
                            <span class="badge bg-royal-light text-royal mb-1"><?= e($meeting['meeting_type']) ?></span>
                            <h2 class="fw-bold text-navy mb-0"><?= e($meeting['title']) ?></h2>
                            <?php if ($meeting['department_name']): ?>
                                <span class="small text-muted"><?= e($meeting['department_name']) ?> <?php if ($meeting['club_name']): ?> &bull; <?= e($meeting['club_name']) ?><?php endif; ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="text-end mt-2 mt-sm-0">
                            <span class="badge bg-navy fs-6 px-3 py-1.5"><?= format_date($meeting['meeting_date'], 'M d, Y') ?></span>
                        </div>
                    </div>

                    <!-- Meta Grid -->
                    <div class="row g-3 p-3 rounded-3 bg-light border mb-4 small text-secondary">
                        <div class="col-sm-4">
                            <strong><i class="fa-regular fa-clock text-gold me-1"></i> Time:</strong><br>
                            <?= format_time($meeting['start_time']) ?> to <?= format_time($meeting['end_time']) ?>
                        </div>
                        <div class="col-sm-4">
                            <strong><i class="fa-solid fa-location-dot text-gold me-1"></i> Venue:</strong><br>
                            <?= e($meeting['venue']) ?>
                        </div>
                        <div class="col-sm-4">
                            <strong><i class="fa-solid fa-user-tie text-royal me-1"></i> Chaired By:</strong><br>
                            <?= e($meeting['chaired_by']) ?>
                        </div>
                    </div>

                    <!-- Participants -->
                    <div class="mb-4">
                        <h5 class="fw-bold text-navy mb-2"><i class="fa-solid fa-users text-royal me-2"></i>Participants &amp; Attendees</h5>
                        <div class="p-3 bg-soft rounded-3 border small text-secondary leading-relaxed">
                            <?= nl2br(e($meeting['participants'])) ?>
                        </div>
                    </div>

                    <!-- Agenda -->
                    <div class="mb-4">
                        <h5 class="fw-bold text-navy mb-2"><i class="fa-solid fa-list-ol text-royal me-2"></i>Meeting Agenda</h5>
                        <div class="p-3 bg-soft rounded-3 border small text-secondary leading-relaxed">
                            <?= nl2br(e($meeting['agenda'])) ?>
                        </div>
                    </div>

                    <!-- Discussion Summary -->
                    <?php if (!empty($meeting['discussion_summary'])): ?>
                        <div class="mb-4">
                            <h5 class="fw-bold text-navy mb-2"><i class="fa-solid fa-comments text-royal me-2"></i>Discussion Summary</h5>
                            <div class="p-3 bg-soft rounded-3 border small text-secondary leading-relaxed">
                                <?= nl2br(e($meeting['discussion_summary'])) ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Decisions Taken -->
                    <?php if (!empty($meeting['decisions_taken'])): ?>
                        <div class="mb-4">
                            <h5 class="fw-bold text-navy mb-2"><i class="fa-solid fa-check-circle text-success me-2"></i>Decisions Taken</h5>
                            <div class="p-3 bg-success bg-opacity-10 border border-success border-opacity-25 rounded-3 small text-secondary leading-relaxed">
                                <?= nl2br(e($meeting['decisions_taken'])) ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Action Items -->
                    <?php if (!empty($meeting['action_items'])): ?>
                        <div class="mb-4">
                            <h5 class="fw-bold text-navy mb-2"><i class="fa-solid fa-list-check text-warning me-2"></i>Action Items &amp; Ownership</h5>
                            <div class="p-3 bg-warning bg-opacity-10 border border-warning border-opacity-25 rounded-3 small text-secondary leading-relaxed">
                                <?= nl2br(e($meeting['action_items'])) ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Sign-off -->
                    <div class="row pt-5 mt-4 border-top">
                        <div class="col-6">
                            <div class="small text-muted">Minutes Prepared By:</div>
                            <div class="fw-bold text-navy mt-1"><?= e($meeting['chaired_by']) ?></div>
                        </div>
                        <div class="col-6 text-end">
                            <div class="small text-muted">Verification Status:</div>
                            <span class="badge bg-success mt-1">Official University Record</span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
