<?php
/**
 * AKAL CAMPUS CONNECT - Club President: Meeting Records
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
$deptId = $club['department_id'];
$pageTitle = 'Club Meetings - ' . e($club['name']);

$action = $_GET['action'] ?? 'list';
$meetingId = (int)($_GET['id'] ?? 0);
$errors = [];

// Handle Delete
if ($action === 'delete' && $meetingId > 0) {
    db_query("DELETE FROM meetings WHERE id = ? AND club_id = ?", [$meetingId, $clubId]);
    set_flash('success', 'Meeting record removed.');
    redirect('president/meetings.php');
}

// Handle Form POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Security token invalid.';
    } else {
        $title = trim($_POST['title'] ?? '');
        $meetingType = trim($_POST['meeting_type'] ?? 'Executive committee meetings');
        $date = trim($_POST['meeting_date'] ?? '');
        $startTime = trim($_POST['start_time'] ?? '');
        $endTime = trim($_POST['end_time'] ?? '');
        $venue = trim($_POST['venue'] ?? '');
        $chairedBy = trim($_POST['chaired_by'] ?? '');
        $participants = trim($_POST['participants'] ?? '');
        $agenda = trim($_POST['agenda'] ?? '');
        $summary = trim($_POST['discussion_summary'] ?? '');
        $decisions = trim($_POST['decisions_taken'] ?? '');
        $actionItems = trim($_POST['action_items'] ?? '');

        if (empty($title) || empty($date) || empty($venue) || empty($agenda)) {
            $errors[] = 'Please fill in all mandatory fields.';
        } else {
            if ($meetingId > 0) {
                db_query("UPDATE meetings SET title = ?, meeting_type = ?, meeting_date = ?, start_time = ?, end_time = ?, venue = ?, 
                          chaired_by = ?, participants = ?, agenda = ?, discussion_summary = ?, decisions_taken = ?, action_items = ? 
                          WHERE id = ? AND club_id = ?", [
                    $title, $meetingType, $date, $startTime, $endTime, $venue, $chairedBy, $participants, $agenda, $summary, $decisions, $actionItems, $meetingId, $clubId
                ]);
                set_flash('success', 'Meeting record updated!');
            } else {
                db_query("INSERT INTO meetings (title, meeting_type, department_id, club_id, meeting_date, start_time, end_time, venue, chaired_by, participants, agenda, discussion_summary, decisions_taken, action_items, created_by) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", [
                    $title, $meetingType, $deptId, $clubId, $date, $startTime, $endTime, $venue, $chairedBy, $participants, $agenda, $summary, $decisions, $actionItems, current_user_id()
                ]);
                set_flash('success', 'Meeting record logged successfully!');
            }
            redirect('president/meetings.php');
        }
    }
}

$editMeeting = null;
if ($action === 'edit' && $meetingId > 0) {
    $editMeeting = db_fetch("SELECT * FROM meetings WHERE id = ? AND club_id = ?", [$meetingId, $clubId]);
}

$meetings = db_fetch_all("SELECT * FROM meetings WHERE club_id = ? ORDER BY meeting_date DESC", [$clubId]);

$meetingTypes = [
    'Club president meetings', 'Executive committee meetings', 'Student interaction meetings', 'Planning meetings'
];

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
            <a href="<?= url('president/event-reports.php') ?>" class="sidebar-link"><i class="fa-solid fa-file-lines"></i> Event Reports</a>
            <a href="<?= url('president/meetings.php') ?>" class="sidebar-link active"><i class="fa-solid fa-handshake"></i> Meetings</a>
            <a href="<?= url('president/achievements.php') ?>" class="sidebar-link"><i class="fa-solid fa-trophy"></i> Achievements</a>
            <a href="<?= url('president/gallery.php') ?>" class="sidebar-link"><i class="fa-solid fa-images"></i> Club Gallery</a>
        </nav>
    </div>

    <!-- Content -->
    <div class="dashboard-content">
        <?php if ($action === 'create' || $action === 'edit'): ?>
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold text-navy mb-0">
                        <?= ($action === 'edit') ? 'Edit Meeting Record' : 'Record New Club Meeting' ?>
                    </h4>
                    <a href="<?= url('president/meetings.php') ?>" class="btn btn-outline-secondary btn-sm">Cancel</a>
                </div>

                <form method="POST" action="<?= url('president/meetings.php' . ($action === 'edit' ? '?action=edit&id=' . $meetingId : '?action=create')) ?>">
                    <?= csrf_field() ?>

                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold text-navy small">Meeting Title *</label>
                            <input type="text" name="title" class="form-control" value="<?= e($editMeeting['title'] ?? '') ?>" placeholder="e.g. Weekly Club Committee Planning Session" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Meeting Type *</label>
                            <select name="meeting_type" class="form-select" required>
                                <?php foreach ($meetingTypes as $mt): ?>
                                    <option value="<?= e($mt) ?>" <?= (isset($editMeeting) && $editMeeting['meeting_type'] === $mt) ? 'selected' : '' ?>><?= e($mt) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Meeting Date *</label>
                            <input type="date" name="meeting_date" class="form-control" value="<?= e($editMeeting['meeting_date'] ?? date('Y-m-d')) ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Start Time *</label>
                            <input type="time" name="start_time" class="form-control" value="<?= e($editMeeting['start_time'] ?? '16:00') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">End Time *</label>
                            <input type="time" name="end_time" class="form-control" value="<?= e($editMeeting['end_time'] ?? '17:00') ?>" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Venue *</label>
                            <input type="text" name="venue" class="form-control" value="<?= e($editMeeting['venue'] ?? $club['room_location']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Chaired By *</label>
                            <input type="text" name="chaired_by" class="form-control" value="<?= e($editMeeting['chaired_by'] ?? $club['president_name']) ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-navy small">Participants List *</label>
                        <textarea name="participants" class="form-control" rows="2" placeholder="Names of student members and faculty in attendance..." required><?= e($editMeeting['participants'] ?? '') ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-navy small">Agenda Discussed *</label>
                        <textarea name="agenda" class="form-control" rows="3" placeholder="Point 1, Point 2..." required><?= e($editMeeting['agenda'] ?? '') ?></textarea>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Discussion Summary</label>
                            <textarea name="discussion_summary" class="form-control" rows="3"><?= e($editMeeting['discussion_summary'] ?? '') ?></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Decisions Taken</label>
                            <textarea name="decisions_taken" class="form-control" rows="3"><?= e($editMeeting['decisions_taken'] ?? '') ?></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Action Items &amp; Deadlines</label>
                            <textarea name="action_items" class="form-control" rows="3"><?= e($editMeeting['action_items'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-akal py-2.5 px-4 fw-bold">
                        <i class="fa-solid fa-floppy-disk me-2"></i> Save Meeting Record
                    </button>
                </form>
            </div>
        <?php else: ?>
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold text-navy mb-0">
                        <i class="fa-solid fa-handshake text-royal me-2"></i>Logged Meeting Records (<?= count($meetings) ?>)
                    </h5>
                    <a href="<?= url('president/meetings.php?action=create') ?>" class="btn btn-akal btn-sm">
                        <i class="fa-solid fa-plus me-1"></i> Log Meeting
                    </a>
                </div>

                <?php if (!empty($meetings)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light text-muted">
                                <tr>
                                    <th>Meeting Title</th>
                                    <th>Type</th>
                                    <th>Date</th>
                                    <th>Venue</th>
                                    <th>Chaired By</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($meetings as $m): ?>
                                    <tr>
                                        <td class="fw-bold text-navy"><?= e($m['title']) ?></td>
                                        <td><span class="badge bg-royal-light text-royal"><?= e($m['meeting_type']) ?></span></td>
                                        <td><?= format_date($m['meeting_date']) ?></td>
                                        <td><?= e($m['venue']) ?></td>
                                        <td><?= e($m['chaired_by']) ?></td>
                                        <td class="text-end">
                                            <a href="<?= url('president/meetings.php?action=edit&id=' . $m['id']) ?>" class="btn btn-sm btn-outline-primary py-1 px-2" title="Edit">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>
                                            <a href="<?= url('president/meetings.php?action=delete&id=' . $m['id']) ?>" class="btn btn-sm btn-outline-danger py-1 px-2" title="Delete" onclick="return confirm('Delete this meeting record?')">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted small py-4 text-center mb-0">No meetings logged yet.</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
