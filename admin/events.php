<?php
/**
 * AKAL CAMPUS CONNECT - Admin: Events Management (CRUD)
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$pageTitle = 'Manage Events - AKAL CAMPUS CONNECT';
$action = $_GET['action'] ?? 'list';
$eventId = (int)($_GET['id'] ?? 0);
$errors = [];

// Handle Delete
if ($action === 'delete' && $eventId > 0) {
    db_query("DELETE FROM events WHERE id = ?", [$eventId]);
    set_flash('success', 'Event successfully removed.');
    redirect('admin/events.php');
}

// Handle Form POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Security token invalid.';
    } else {
        $title = trim($_POST['title'] ?? '');
        $deptId = (int)($_POST['department_id'] ?? 0);
        $clubId = !empty($_POST['club_id']) ? (int)$_POST['club_id'] : null;
        $category = trim($_POST['category'] ?? 'Technical events');
        $date = trim($_POST['event_date'] ?? '');
        $startTime = trim($_POST['start_time'] ?? '');
        $endTime = trim($_POST['end_time'] ?? '');
        $venue = trim($_POST['venue'] ?? '');
        $coordinator = trim($_POST['faculty_coordinator'] ?? '');
        $chiefGuest = trim($_POST['chief_guest'] ?? '');
        $maxSeats = (int)($_POST['max_participants'] ?? 100);
        $status = trim($_POST['status'] ?? 'upcoming');
        $description = trim($_POST['description'] ?? '');
        $activities = trim($_POST['activities_conducted'] ?? '');
        $outcomes = trim($_POST['learning_outcomes'] ?? '');
        $skills = trim($_POST['skills_developed'] ?? '');
        $winners = trim($_POST['winners'] ?? '');
        $rewards = trim($_POST['rewards_certificates'] ?? '');

        $poster = upload_media('poster', 'events');

        if (empty($title) || empty($deptId) || empty($date) || empty($venue) || empty($description)) {
            $errors[] = 'Please fill in all mandatory event fields.';
        } else {
            $slug = slugify($title);
            $token = 'AU-EV-' . strtoupper(substr(uniqid(), -6));

            if ($eventId > 0) {
                // Update
                $sql = "UPDATE events SET title = ?, slug = ?, department_id = ?, club_id = ?, category = ?, event_date = ?, 
                        start_time = ?, end_time = ?, venue = ?, faculty_coordinator = ?, chief_guest = ?, max_participants = ?, 
                        status = ?, description = ?, activities_conducted = ?, learning_outcomes = ?, skills_developed = ?, winners = ?, rewards_certificates = ?";
                $params = [$title, $slug, $deptId, $clubId, $category, $date, $startTime, $endTime, $venue, $coordinator, $chiefGuest, $maxSeats, $status, $description, $activities, $outcomes, $skills, $winners, $rewards];

                if ($poster) {
                    $sql .= ", poster = ?";
                    $params[] = $poster;
                }
                $sql .= " WHERE id = ?";
                $params[] = $eventId;

                db_query($sql, $params);
                set_flash('success', 'Event updated successfully!');
            } else {
                // Insert
                $posterPath = $poster ?? 'https://images.unsplash.com/photo-1511578314322-379afb476865?w=1000&auto=format&fit=crop';
                db_query("INSERT INTO events (title, slug, department_id, club_id, category, poster, event_date, start_time, end_time, venue, faculty_coordinator, chief_guest, max_participants, status, description, activities_conducted, learning_outcomes, skills_developed, winners, rewards_certificates, qr_code_token) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", [
                    $title, $slug, $deptId, $clubId, $category, $posterPath, $date, $startTime, $endTime, $venue, $coordinator, $chiefGuest, $maxSeats, $status, $description, $activities, $outcomes, $skills, $winners, $rewards, $token
                ]);
                set_flash('success', 'New university event published successfully!');
            }
            redirect('admin/events.php');
        }
    }
}

$editEvent = null;
if ($action === 'edit' && $eventId > 0) {
    $editEvent = db_fetch("SELECT * FROM events WHERE id = ?", [$eventId]);
}

$events = db_fetch_all("SELECT e.*, d.name AS department_name, c.name AS club_name 
                        FROM events e 
                        JOIN departments d ON e.department_id = d.id 
                        LEFT JOIN clubs c ON e.club_id = c.id 
                        ORDER BY e.event_date DESC");

$departments = db_fetch_all("SELECT id, name FROM departments ORDER BY name ASC");
$clubs = db_fetch_all("SELECT id, name FROM clubs ORDER BY name ASC");
$categories = [
    'Technical events', 'Cultural events', 'Sports events', 'Workshops',
    'Seminars', 'Competitions', 'Awareness campaigns', 'Social activities', 'Guest lectures'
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
            <a href="<?= url('admin/events.php') ?>" class="sidebar-link active"><i class="fa-solid fa-calendar-days"></i> Events Management</a>
            <a href="<?= url('admin/event-registrations.php') ?>" class="sidebar-link"><i class="fa-solid fa-ticket"></i> Event Registrations</a>
            <a href="<?= url('admin/meetings.php') ?>" class="sidebar-link"><i class="fa-solid fa-handshake"></i> Meetings (MOM)</a>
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
                        <?= ($action === 'edit') ? 'Edit Event: ' . e($editEvent['title']) : 'Schedule New Event / Hackathon' ?>
                    </h4>
                    <a href="<?= url('admin/events.php') ?>" class="btn btn-outline-secondary btn-sm">Cancel</a>
                </div>

                <form method="POST" action="<?= url('admin/events.php' . ($action === 'edit' ? '?action=edit&id=' . $eventId : '?action=create')) ?>" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold text-navy small">Event Title *</label>
                            <input type="text" name="title" class="form-control" value="<?= e($editEvent['title'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Category *</label>
                            <select name="category" class="form-select" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= e($cat) ?>" <?= (isset($editEvent) && $editEvent['category'] === $cat) ? 'selected' : '' ?>><?= e($cat) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Organizing Department *</label>
                            <select name="department_id" class="form-select" required>
                                <option value="">Select Department</option>
                                <?php foreach ($departments as $d): ?>
                                    <option value="<?= $d['id'] ?>" <?= (isset($editEvent) && $editEvent['department_id'] == $d['id']) ? 'selected' : '' ?>><?= e($d['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Organizing Club (Optional)</label>
                            <select name="club_id" class="form-select">
                                <option value="">-- Direct Department Activity --</option>
                                <?php foreach ($clubs as $c): ?>
                                    <option value="<?= $c['id'] ?>" <?= (isset($editEvent) && $editEvent['club_id'] == $c['id']) ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Event Date *</label>
                            <input type="date" name="event_date" class="form-control" value="<?= e($editEvent['event_date'] ?? date('Y-m-d')) ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Start Time *</label>
                            <input type="time" name="start_time" class="form-control" value="<?= e($editEvent['start_time'] ?? '10:00') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">End Time *</label>
                            <input type="time" name="end_time" class="form-control" value="<?= e($editEvent['end_time'] ?? '16:00') ?>" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Venue *</label>
                            <input type="text" name="venue" class="form-control" value="<?= e($editEvent['venue'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Faculty Coordinator</label>
                            <input type="text" name="faculty_coordinator" class="form-control" value="<?= e($editEvent['faculty_coordinator'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Chief Guest / Speaker</label>
                            <input type="text" name="chief_guest" class="form-control" value="<?= e($editEvent['chief_guest'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Max Participant Capacity</label>
                            <input type="number" name="max_participants" class="form-control" value="<?= e($editEvent['max_participants'] ?? 120) ?>" min="10">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Status</label>
                            <select name="status" class="form-select">
                                <option value="upcoming" <?= (isset($editEvent) && $editEvent['status'] === 'upcoming') ? 'selected' : '' ?>>Upcoming</option>
                                <option value="ongoing" <?= (isset($editEvent) && $editEvent['status'] === 'ongoing') ? 'selected' : '' ?>>Ongoing</option>
                                <option value="completed" <?= (isset($editEvent) && $editEvent['status'] === 'completed') ? 'selected' : '' ?>>Completed</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Poster Image</label>
                            <input type="file" name="poster" class="form-control" accept="image/*">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-navy small">Event Description *</label>
                        <textarea name="description" class="form-control" rows="4" required><?= e($editEvent['description'] ?? '') ?></textarea>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Activities Conducted</label>
                            <textarea name="activities_conducted" class="form-control" rows="3"><?= e($editEvent['activities_conducted'] ?? '') ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Learning Outcomes &amp; Skills</label>
                            <textarea name="learning_outcomes" class="form-control" rows="3"><?= e($editEvent['learning_outcomes'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Winners &amp; Ranking</label>
                            <textarea name="winners" class="form-control" rows="3"><?= e($editEvent['winners'] ?? '') ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Rewards &amp; Prizes Distributed</label>
                            <textarea name="rewards_certificates" class="form-control" rows="3"><?= e($editEvent['rewards_certificates'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-akal py-2.5 px-4 fw-bold">
                        <i class="fa-solid fa-floppy-disk me-2"></i> Save Event Details
                    </button>
                </form>
            </div>
        <?php else: ?>
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold text-navy mb-0">
                        <i class="fa-solid fa-calendar-days text-royal me-2"></i>All Campus Events (<?= count($events) ?>)
                    </h5>
                    <a href="<?= url('admin/events.php?action=create') ?>" class="btn btn-akal btn-sm">
                        <i class="fa-solid fa-plus me-1"></i> New Event
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light text-muted">
                            <tr>
                                <th>Event Title</th>
                                <th>Department &bull; Club</th>
                                <th>Category</th>
                                <th>Date &amp; Time</th>
                                <th>Venue</th>
                                <th>Seats</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($events as $ev): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold text-navy"><?= e($ev['title']) ?></div>
                                        <div class="text-muted" style="font-size: 0.72rem;">Token: <code><?= e($ev['qr_code_token']) ?></code></div>
                                    </td>
                                    <td>
                                        <div class="text-navy"><?= e($ev['department_name']) ?></div>
                                        <div class="text-muted" style="font-size: 0.72rem;"><?= e($ev['club_name'] ?? 'Direct') ?></div>
                                    </td>
                                    <td><span class="badge bg-light text-navy border"><?= e($ev['category']) ?></span></td>
                                    <td>
                                        <div><?= format_date($ev['event_date']) ?></div>
                                        <div class="text-muted" style="font-size: 0.72rem;"><?= format_time($ev['start_time']) ?></div>
                                    </td>
                                    <td><?= e($ev['venue']) ?></td>
                                    <td><strong><?= $ev['registered_count'] ?></strong> / <?= $ev['max_participants'] ?></td>
                                    <td><span class="badge-status badge-<?= e($ev['status']) ?>"><?= ucfirst($ev['status']) ?></span></td>
                                    <td class="text-end">
                                        <a href="<?= url('events/view.php?id=' . $ev['id']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary py-1 px-2" title="View Public Page">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                        <a href="<?= url('admin/events.php?action=edit&id=' . $ev['id']) ?>" class="btn btn-sm btn-outline-primary py-1 px-2" title="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <a href="<?= url('admin/events.php?action=delete&id=' . $ev['id']) ?>" class="btn btn-sm btn-outline-danger py-1 px-2" title="Delete" onclick="return confirm('Delete this event?')">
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
