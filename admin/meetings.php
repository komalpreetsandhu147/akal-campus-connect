<?php
/**
 * AKAL CAMPUS CONNECT - Admin: Meetings & Minutes Management
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$pageTitle = 'Manage Meetings - AKAL CAMPUS CONNECT';
$action = $_GET['action'] ?? 'list';
$meetingId = (int)($_GET['id'] ?? 0);
$errors = [];

// Handle Delete
if ($action === 'delete' && $meetingId > 0) {
    db_query("DELETE FROM meetings WHERE id = ?", [$meetingId]);
    set_flash('success', 'Meeting record removed.');
    redirect('admin/meetings.php');
}

// Handle Form POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Security token invalid.';
    } else {
        $title = trim($_POST['title'] ?? '');
        $meetingType = trim($_POST['meeting_type'] ?? 'HOD meetings');
        $deptId = !empty($_POST['department_id']) ? (int)$_POST['department_id'] : null;
        $clubId = !empty($_POST['club_id']) ? (int)$_POST['club_id'] : null;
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

        if (empty($title) || empty($date) || empty($venue) || empty($chairedBy)) {
            $errors[] = 'Please fill in all mandatory fields.';
        } else {
            if ($meetingId > 0) {
                db_query("UPDATE meetings SET title = ?, meeting_type = ?, department_id = ?, club_id = ?, meeting_date = ?, start_time = ?, end_time = ?, venue = ?, chaired_by = ?, participants = ?, agenda = ?, discussion_summary = ?, decisions_taken = ?, action_items = ? WHERE id = ?", [
                    $title, $meetingType, $deptId, $clubId, $date, $startTime, $endTime, $venue, $chairedBy, $participants, $agenda, $summary, $decisions, $actionItems, $meetingId
                ]);
                set_flash('success', 'Meeting record updated successfully!');
            } else {
                db_query("INSERT INTO meetings (title, meeting_type, department_id, club_id, meeting_date, start_time, end_time, venue, chaired_by, participants, agenda, discussion_summary, decisions_taken, action_items, created_by) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", [
                    $title, $meetingType, $deptId, $clubId, $date, $startTime, $endTime, $venue, $chairedBy, $participants, $agenda, $summary, $decisions, $actionItems, current_user_id()
                ]);
                set_flash('success', 'New official meeting record published!');
            }
            redirect('admin/meetings.php');
        }
    }
}

$editMeeting = null;
if ($action === 'edit' && $meetingId > 0) {
    $editMeeting = db_fetch("SELECT * FROM meetings WHERE id = ?", [$meetingId]);
}

$meetings = db_fetch_all("SELECT m.*, d.name AS department_name, c.name AS club_name 
                          FROM meetings m 
                          LEFT JOIN departments d ON m.department_id = d.id 
                          LEFT JOIN clubs c ON m.club_id = c.id 
                          ORDER BY m.meeting_date DESC");

$departments = db_fetch_all("SELECT id, name FROM departments ORDER BY name ASC");
$clubs = db_fetch_all("SELECT id, name FROM clubs ORDER BY name ASC");
$meetingTypes = [
    'HOD meetings', 'Faculty meetings', 'Club president meetings',
    'Executive committee meetings', 'Student interaction meetings', 'Planning meetings'
];

require_once __DIR__ . '/../includes/header.php';
?>

<div class="dashboard-container">
    <!-- Admin Sidebar -->
    <div class="dashboard-sidebar no-print">
        <div class="text-center mb-4 pb-3 border-bottom border-secondary border-opacity-25">
            <div class="brand-badge mx-auto mb-2" style="width: 52px; height: 52px; font-size: 1.4rem;">
                <i class="fa-solid fa-user-shield"></i>
            </div>
            <h6 class="fw-bold text-white mb-0">Dean Student Welfare</h6>
            <span class="badge bg-danger mt-1" style="font-size: 0.7rem;">University Administrator</span>
        </div>
        <nav class="d-grid gap-1">
            <a href="<?= url('admin/index.php') ?>" class="sidebar-link"><i class="fa-solid fa-gauge-high"></i> Overview</a>
            <a href="<?= url('admin/departments.php') ?>" class="sidebar-link"><i class="fa-solid fa-sitemap"></i> Departments</a>
            <a href="<?= url('admin/clubs.php') ?>" class="sidebar-link"><i class="fa-solid fa-users-gear"></i> Clubs Management</a>
            <a href="<?= url('admin/presidents.php') ?>" class="sidebar-link"><i class="fa-solid fa-crown"></i> Club Presidents</a>
            <a href="<?= url('admin/students.php') ?>" class="sidebar-link"><i class="fa-solid fa-user-graduate"></i> Students Directory</a>
            <a href="<?= url('admin/memberships.php') ?>" class="sidebar-link"><i class="fa-solid fa-user-check"></i> Club Applications</a>
            <a href="<?= url('admin/events.php') ?>" class="sidebar-link"><i class="fa-solid fa-calendar-days"></i> Events Management</a>
            <a href="<?= url('admin/event-registrations.php') ?>" class="sidebar-link"><i class="fa-solid fa-ticket"></i> Event Registrations</a>
            <a href="<?= url('admin/meetings.php') ?>" class="sidebar-link active"><i class="fa-solid fa-handshake"></i> Meetings (MOM)</a>
            <a href="<?= url('admin/achievements.php') ?>" class="sidebar-link"><i class="fa-solid fa-trophy"></i> Achievements</a>
            <a href="<?= url('admin/announcements.php') ?>" class="sidebar-link"><i class="fa-solid fa-bullhorn"></i> Announcements</a>
            <a href="<?= url('admin/gallery.php') ?>" class="sidebar-link"><i class="fa-solid fa-images"></i> Media Gallery</a>
            <a href="<?= url('admin/leaderboard.php') ?>" class="sidebar-link"><i class="fa-solid fa-chart-line"></i> Manage Rankings</a>
            <a href="<?= url('admin/reports.php') ?>" class="sidebar-link"><i class="fa-solid fa-file-invoice"></i> Reports &amp; Audit</a>
        </nav>
    </div>

    <!-- Content -->
    <div class="dashboard-content">
        <?php if ($action === 'create' || $action === 'edit'): ?>
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold text-navy mb-0">
                        <?= ($action === 'edit') ? 'Edit Meeting Proceedings' : 'Record Official University Meeting' ?>
                    </h4>
                    <a href="<?= url('admin/meetings.php') ?>" class="btn btn-outline-secondary btn-sm">Cancel</a>
                </div>

                <form method="POST" action="<?= url('admin/meetings.php' . ($action === 'edit' ? '?action=edit&id=' . $meetingId : '?action=create')) ?>">
                    <?= csrf_field() ?>

                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold text-navy small">Meeting Title *</label>
                            <input type="text" name="title" class="form-control" value="<?= e($editMeeting['title'] ?? '') ?>" required>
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
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Department (Optional)</label>
                            <select name="department_id" class="form-select">
                                <option value="">-- Central / University-wide --</option>
                                <?php foreach ($departments as $d): ?>
                                    <option value="<?= $d['id'] ?>" <?= (isset($editMeeting) && $editMeeting['department_id'] == $d['id']) ? 'selected' : '' ?>><?= e($d['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Club / Society (Optional)</label>
                            <select name="club_id" class="form-select">
                                <option value="">-- None / All Clubs --</option>
                                <?php foreach ($clubs as $c): ?>
                                    <option value="<?= $c['id'] ?>" <?= (isset($editMeeting) && $editMeeting['club_id'] == $c['id']) ? 'selected' : '' ?>><?= e($c['name']) ?></option>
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
                            <input type="time" name="start_time" class="form-control" value="<?= e($editMeeting['start_time'] ?? '11:00') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">End Time *</label>
                            <input type="time" name="end_time" class="form-control" value="<?= e($editMeeting['end_time'] ?? '12:30') ?>" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Venue *</label>
                            <input type="text" name="venue" class="form-control" value="<?= e($editMeeting['venue'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Chaired By *</label>
                            <input type="text" name="chaired_by" class="form-control" value="<?= e($editMeeting['chaired_by'] ?? 'Prof. Baljit Singh (Admin)') ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-navy small">Participants &amp; Attendees *</label>
                        <textarea name="participants" class="form-control" rows="2" required><?= e($editMeeting['participants'] ?? '') ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-navy small">Meeting Agenda *</label>
                        <textarea name="agenda" class="form-control" rows="3" required><?= e($editMeeting['agenda'] ?? '') ?></textarea>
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
                            <label class="form-label fw-semibold text-navy small">Action Items</label>
                            <textarea name="action_items" class="form-control" rows="3"><?= e($editMeeting['action_items'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-akal py-2.5 px-4 fw-bold">
                        <i class="fa-solid fa-floppy-disk me-2"></i> Save Meeting Minutes
                    </button>
                </form>
            </div>
        <?php else: ?>
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold text-navy mb-0">
                        <i class="fa-solid fa-handshake text-royal me-2"></i>Official University Meeting Records (<?= count($meetings) ?>)
                    </h5>
                    <a href="<?= url('admin/meetings.php?action=create') ?>" class="btn btn-akal btn-sm">
                        <i class="fa-solid fa-plus me-1"></i> Log Meeting
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light text-muted">
                            <tr>
                                <th>Meeting Title</th>
                                <th>Category</th>
                                <th>Date &amp; Time</th>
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
                                        <a href="<?= url('meetings/view.php?id=' . $m['id']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary py-1 px-2" title="View MOM">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                        <a href="<?= url('admin/meetings.php?action=edit&id=' . $m['id']) ?>" class="btn btn-sm btn-outline-primary py-1 px-2" title="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <a href="<?= url('admin/meetings.php?action=delete&id=' . $m['id']) ?>" class="btn btn-sm btn-outline-danger py-1 px-2" title="Delete" onclick="return confirm('Delete this meeting?')">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
