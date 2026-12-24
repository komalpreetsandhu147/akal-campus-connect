<?php
/**
 * AKAL CAMPUS CONNECT - Club President: Submit / Edit Event Reports
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('president');

$club = get_president_club();
if (!$club) {
    die("No club assigned.");
}
$clubId = $club['id'];
$pageTitle = 'Event Reports & Outcomes - ' . e($club['name']);

$eventId = (int)($_GET['event_id'] ?? 0);
$event = null;

if ($eventId > 0) {
    $event = db_fetch("SELECT * FROM events WHERE id = ? AND club_id = ?", [$eventId, $clubId]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $event) {
    if (verify_csrf()) {
        $activities = trim($_POST['activities_conducted'] ?? '');
        $learningOutcomes = trim($_POST['learning_outcomes'] ?? '');
        $skills = trim($_POST['skills_developed'] ?? '');
        $winners = trim($_POST['winners'] ?? '');
        $rewards = trim($_POST['rewards_certificates'] ?? '');
        $markCompleted = isset($_POST['mark_completed']) ? 'completed' : $event['status'];

        db_query("UPDATE events SET activities_conducted = ?, learning_outcomes = ?, skills_developed = ?, winners = ?, rewards_certificates = ?, status = ? WHERE id = ?", [
            $activities, $learningOutcomes, $skills, $winners, $rewards, $markCompleted, $eventId
        ]);

        set_flash('success', 'Event report and outcomes updated successfully!');
        redirect('president/event-reports.php?event_id=' . $eventId);
    }
}

// Fetch all events for dropdown
$clubEvents = db_fetch_all("SELECT id, title, event_date, status FROM events WHERE club_id = ? ORDER BY event_date DESC", [$clubId]);

require_once __DIR__ . '/../includes/header.php';
?>

<div class="dashboard-container">
    <!-- Sidebar -->
    <div class="dashboard-sidebar no-print">
        <div class="text-center mb-4 pb-3 border-bottom border-secondary border-opacity-25">
            <img src="<?= e(upload_url($club['logo'])) ?>" alt="" class="rounded-circle object-fit-cover shadow mb-2" style="width: 60px; height: 60px;">
            <h6 class="fw-bold text-white mb-0 text-truncate"><?= e($club['name']) ?></h6>
            <span class="badge bg-warning text-dark mt-1" style="font-size: 0.7rem;">Club President Portal</span>
        </div>
        <nav class="d-grid gap-1">
            <a href="<?= url('president/index.php') ?>" class="sidebar-link"><i class="fa-solid fa-gauge-high"></i> Dashboard</a>
            <a href="<?= url('president/my-club.php') ?>" class="sidebar-link"><i class="fa-solid fa-shield-halved"></i> Club Profile</a>
            <a href="<?= url('president/members.php') ?>" class="sidebar-link"><i class="fa-solid fa-users"></i> Member Requests</a>
            <a href="<?= url('president/events.php') ?>" class="sidebar-link"><i class="fa-solid fa-calendar-plus"></i> Club Events</a>
            <a href="<?= url('president/event-reports.php') ?>" class="sidebar-link active"><i class="fa-solid fa-file-lines"></i> Event Reports</a>
            <a href="<?= url('president/meetings.php') ?>" class="sidebar-link"><i class="fa-solid fa-handshake"></i> Meetings</a>
            <a href="<?= url('president/achievements.php') ?>" class="sidebar-link"><i class="fa-solid fa-trophy"></i> Achievements</a>
            <a href="<?= url('president/gallery.php') ?>" class="sidebar-link"><i class="fa-solid fa-images"></i> Club Gallery</a>
        </nav>
    </div>

    <!-- Content -->
    <div class="dashboard-content">
        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
            <h4 class="fw-bold text-navy mb-4 d-flex align-items-center gap-2">
                <i class="fa-solid fa-file-lines text-royal"></i> Submit Post-Event Documentation &amp; Report
            </h4>

            <!-- Event Selector -->
            <div class="mb-4 p-3 rounded-3 bg-light border">
                <form method="GET" action="<?= url('president/event-reports.php') ?>" class="d-flex align-items-center gap-2">
                    <label class="fw-bold text-navy small text-nowrap">Select Event:</label>
                    <select name="event_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- Choose an Event to Document --</option>
                        <?php foreach ($clubEvents as $ce): ?>
                            <option value="<?= $ce['id'] ?>" <?= ($eventId == $ce['id']) ? 'selected' : '' ?>>
                                <?= e($ce['title']) ?> (<?= format_date($ce['event_date']) ?>) [<?= ucfirst($ce['status']) ?>]
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>

            <?php if ($event): ?>
                <form method="POST" action="<?= url('president/event-reports.php?event_id=' . $eventId) ?>">
                    <?= csrf_field() ?>

                    <div class="p-3 rounded-3 bg-soft border mb-4">
                        <div class="fw-bold text-navy fs-5"><?= e($event['title']) ?></div>
                        <div class="small text-muted">
                            Conducted on: <?= format_date($event['event_date']) ?> &bull; Venue: <?= e($event['venue']) ?> &bull; Current Status: <span class="badge bg-royal"><?= ucfirst($event['status']) ?></span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-navy small">Activities Conducted (Step-by-step Sessions)</label>
                        <textarea name="activities_conducted" class="form-control" rows="4" placeholder="Detail the schedule, keynote talks, hackathon sprints, jury rounds..."><?= e($event['activities_conducted']) ?></textarea>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Student Learning Outcomes</label>
                            <textarea name="learning_outcomes" class="form-control" rows="3" placeholder="What knowledge or mastery did attendees gain?"><?= e($event['learning_outcomes']) ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Skills Students Developed</label>
                            <textarea name="skills_developed" class="form-control" rows="3" placeholder="e.g. Python API design, Public speaking, Agile team collaboration..."><?= e($event['skills_developed']) ?></textarea>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Competition Winners &amp; Positions</label>
                            <textarea name="winners" class="form-control" rows="3" placeholder="1st Prize: Student A, 2nd Prize: Student B..."><?= e($event['winners']) ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Rewards, Certificates &amp; Prizes Distributed</label>
                            <textarea name="rewards_certificates" class="form-control" rows="3" placeholder="Trophies, merit certificates, cash vouchers..."><?= e($event['rewards_certificates']) ?></textarea>
                        </div>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="mark_completed" id="markCompleted" value="1" <?= ($event['status'] === 'completed') ? 'checked' : '' ?>>
                        <label class="form-check-label fw-semibold text-navy small" for="markCompleted">
                            Mark event status as officially <strong>COMPLETED</strong>
                        </label>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-akal py-2.5 px-4 fw-bold">
                            <i class="fa-solid fa-floppy-disk me-2"></i> Save Event Documentation
                        </button>
                        <a href="<?= url('events/report.php?id=' . $eventId) ?>" target="_blank" class="btn btn-outline-danger py-2.5 px-4">
                            <i class="fa-solid fa-file-pdf me-2"></i> Preview Printable PDF
                        </a>
                    </div>
                </form>
            <?php else: ?>
                <div class="text-center py-5 text-muted">
                    <i class="fa-solid fa-arrow-up fs-2 text-primary mb-2"></i>
                    <p>Select an event from the dropdown above to submit or edit its completion report.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
