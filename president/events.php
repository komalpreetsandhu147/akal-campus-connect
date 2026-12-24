<?php
/**
 * AKAL CAMPUS CONNECT - Club President: Manage Events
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
$pageTitle = 'Club Events - ' . e($club['name']);

$action = $_GET['action'] ?? 'list';
$eventId = (int)($_GET['id'] ?? 0);
$errors = [];

// Handle Delete Event
if ($action === 'delete' && $eventId > 0) {
    $ev = db_fetch("SELECT id FROM events WHERE id = ? AND club_id = ?", [$eventId, $clubId]);
    if ($ev) {
        db_query("DELETE FROM events WHERE id = ?", [$eventId]);
        set_flash('success', 'Event successfully removed.');
    }
    redirect('president/events.php');
}

// Handle Create / Edit Event POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Invalid security token.';
    } else {
        $title = trim($_POST['title'] ?? '');
        $category = trim($_POST['category'] ?? 'Technical events');
        $eventDate = trim($_POST['event_date'] ?? '');
        $startTime = trim($_POST['start_time'] ?? '');
        $endTime = trim($_POST['end_time'] ?? '');
        $venue = trim($_POST['venue'] ?? '');
        $facultyCoord = trim($_POST['faculty_coordinator'] ?? '');
        $chiefGuest = trim($_POST['chief_guest'] ?? '');
        $maxSeats = (int)($_POST['max_participants'] ?? 100);
        $status = trim($_POST['status'] ?? 'upcoming');
        $description = trim($_POST['description'] ?? '');

        $poster = upload_media('poster', 'events');

        if (empty($title) || empty($eventDate) || empty($venue) || empty($description)) {
            $errors[] = 'Please fill in all mandatory event details.';
        } else {
            $slug = slugify($title);
            $token = 'AU-EV-' . strtoupper(substr(uniqid(), -6));

            if ($eventId > 0) {
                // Update
                $updateSql = "UPDATE events SET title = ?, category = ?, event_date = ?, start_time = ?, end_time = ?, venue = ?, 
                              faculty_coordinator = ?, chief_guest = ?, max_participants = ?, status = ?, description = ?";
                $params = [$title, $category, $eventDate, $startTime, $endTime, $venue, $facultyCoord, $chiefGuest, $maxSeats, $status, $description];
                if ($poster) {
                    $updateSql .= ", poster = ?";
                    $params[] = $poster;
                }
                $updateSql .= " WHERE id = ? AND club_id = ?";
                $params[] = $eventId;
                $params[] = $clubId;
                db_query($updateSql, $params);
                set_flash('success', 'Event details updated successfully!');
            } else {
                // Insert
                $posterPath = $poster ?? 'https://images.unsplash.com/photo-1511578314322-379afb476865?w=1000&auto=format&fit=crop';
                db_query("INSERT INTO events (title, slug, department_id, club_id, category, poster, event_date, start_time, end_time, venue, faculty_coordinator, chief_guest, max_participants, status, description, qr_code_token) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", [
                    $title, $slug, $deptId, $clubId, $category, $posterPath, $eventDate, $startTime, $endTime, $venue, $facultyCoord, $chiefGuest, $maxSeats, $status, $description, $token
                ]);
                set_flash('success', 'New club event created and published successfully!');
            }
            redirect('president/events.php');
        }
    }
}

// Fetch single event for editing
$editEvent = null;
if ($action === 'edit' && $eventId > 0) {
    $editEvent = db_fetch("SELECT * FROM events WHERE id = ? AND club_id = ?", [$eventId, $clubId]);
}

// Fetch all events for this club
$events = db_fetch_all("SELECT * FROM events WHERE club_id = ? ORDER BY event_date DESC", [$clubId]);

$categories = [
    'Technical events', 'Cultural events', 'Sports events', 'Workshops',
    'Seminars', 'Competitions', 'Awareness campaigns', 'Social activities', 'Guest lectures'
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
            <a href="<?= url('president/events.php') ?>" class="sidebar-link active"><i class="fa-solid fa-calendar-plus"></i> Club Events</a>
            <a href="<?= url('president/event-reports.php') ?>" class="sidebar-link"><i class="fa-solid fa-file-lines"></i> Event Reports</a>
            <a href="<?= url('president/meetings.php') ?>" class="sidebar-link"><i class="fa-solid fa-handshake"></i> Meetings</a>
            <a href="<?= url('president/achievements.php') ?>" class="sidebar-link"><i class="fa-solid fa-trophy"></i> Achievements</a>
            <a href="<?= url('president/gallery.php') ?>" class="sidebar-link"><i class="fa-solid fa-images"></i> Club Gallery</a>
        </nav>
    </div>

    <!-- Content -->
    <div class="dashboard-content">
        <?php if ($action === 'create' || $action === 'edit'): ?>
            <!-- Event Form -->
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold text-navy mb-0">
                        <?= ($action === 'edit') ? 'Edit Event: ' . e($editEvent['title']) : 'Schedule New Club Event' ?>
                    </h4>
                    <a href="<?= url('president/events.php') ?>" class="btn btn-outline-secondary btn-sm">Cancel &amp; Back</a>
                </div>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger rounded-3 small mb-4">
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $e): ?>
                                <li><?= e($e) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= url('president/events.php' . ($action === 'edit' ? '?action=edit&id=' . $eventId : '?action=create')) ?>" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold text-navy small">Event Title *</label>
                            <input type="text" name="title" class="form-control" value="<?= e($editEvent['title'] ?? '') ?>" placeholder="e.g. CodeAkal 2026 Winter Sprint" required>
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
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Event Date *</label>
                            <input type="date" name="event_date" class="form-control" value="<?= e($editEvent['event_date'] ?? '') ?>" required>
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
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Venue *</label>
                            <input type="text" name="venue" class="form-control" value="<?= e($editEvent['venue'] ?? '') ?>" placeholder="e.g. Central Auditorium / Lab 3" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Faculty Coordinator</label>
                            <input type="text" name="faculty_coordinator" class="form-control" value="<?= e($editEvent['faculty_coordinator'] ?? $club['faculty_coordinator']) ?>">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Chief Guest / Speaker</label>
                            <input type="text" name="chief_guest" class="form-control" value="<?= e($editEvent['chief_guest'] ?? '') ?>" placeholder="e.g. Dr. Guest Speaker">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Max Participant Capacity</label>
                            <input type="number" name="max_participants" class="form-control" value="<?= e($editEvent['max_participants'] ?? 100) ?>" min="10">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Status</label>
                            <select name="status" class="form-select">
                                <option value="upcoming" <?= (isset($editEvent) && $editEvent['status'] === 'upcoming') ? 'selected' : '' ?>>Upcoming</option>
                                <option value="ongoing" <?= (isset($editEvent) && $editEvent['status'] === 'ongoing') ? 'selected' : '' ?>>Ongoing</option>
                                <option value="completed" <?= (isset($editEvent) && $editEvent['status'] === 'completed') ? 'selected' : '' ?>>Completed</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-navy small">Event Poster Image</label>
                        <input type="file" name="poster" class="form-control" accept="image/*">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-navy small">Full Event Description *</label>
                        <textarea name="description" class="form-control" rows="5" required placeholder="Detailed description of the event agenda, topics covered, guidelines..."><?= e($editEvent['description'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-akal py-2.5 px-4 fw-bold">
                        <i class="fa-solid fa-floppy-disk me-2"></i> Save &amp; Publish Event
                    </button>
                </form>
            </div>
        <?php else: ?>
            <!-- Event List -->
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold text-navy mb-0">
                        <i class="fa-solid fa-calendar-days text-royal me-2"></i>Events Conducted by <?= e($club['name']) ?> (<?= count($events) ?>)
                    </h5>
                    <a href="<?= url('president/events.php?action=create') ?>" class="btn btn-akal btn-sm">
                        <i class="fa-solid fa-plus me-1"></i> New Event
                    </a>
                </div>

                <?php if (!empty($events)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light text-muted">
                                <tr>
                                    <th>Event Title</th>
                                    <th>Date &amp; Time</th>
                                    <th>Category</th>
                                    <th>Venue</th>
                                    <th>Registrations</th>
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
                                            <div><?= format_date($ev['event_date']) ?></div>
                                            <div class="text-muted" style="font-size: 0.72rem;"><?= format_time($ev['start_time']) ?></div>
                                        </td>
                                        <td><span class="badge bg-light text-navy border"><?= e($ev['category']) ?></span></td>
                                        <td><?= e($ev['venue']) ?></td>
                                        <td><strong><?= $ev['registered_count'] ?></strong> / <?= $ev['max_participants'] ?></td>
                                        <td><span class="badge-status badge-<?= e($ev['status']) ?>"><?= ucfirst($ev['status']) ?></span></td>
                                        <td class="text-end">
                                            <a href="<?= url('president/events.php?action=edit&id=' . $ev['id']) ?>" class="btn btn-sm btn-outline-primary py-1 px-2" title="Edit">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>
                                            <a href="<?= url('president/event-reports.php?event_id=' . $ev['id']) ?>" class="btn btn-sm btn-outline-success py-1 px-2" title="Submit/Edit Report">
                                                <i class="fa-solid fa-file-lines"></i>
                                            </a>
                                            <a href="<?= url('president/events.php?action=delete&id=' . $ev['id']) ?>" class="btn btn-sm btn-outline-danger py-1 px-2" title="Delete" onclick="return confirm('Delete this event?')">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted small py-4 text-center mb-0">No events created yet. Click "+ New Event" to publish your first club event!</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
