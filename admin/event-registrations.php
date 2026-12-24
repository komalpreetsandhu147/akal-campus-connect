<?php
/**
 * AKAL CAMPUS CONNECT - Admin: Event Registrations & QR Attendance Check
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$pageTitle = 'Event Registrations - AKAL CAMPUS CONNECT';

// Handle Attendance Toggle
$action = $_GET['action'] ?? '';
$regId = (int)($_GET['id'] ?? 0);

if ($regId > 0 && in_array($action, ['mark_attended', 'mark_unattended'])) {
    $attendedVal = ($action === 'mark_attended') ? 1 : 0;
    $timeVal = ($attendedVal) ? date('Y-m-d H:i:s') : null;
    db_query("UPDATE event_registrations SET attended = ?, attendance_time = ?, status = ? WHERE id = ?", [
        $attendedVal, $timeVal, ($attendedVal ? 'attended' : 'confirmed'), $regId
    ]);
    set_flash('success', 'Attendance record updated.');
    redirect($_SERVER['HTTP_REFERER'] ?? 'admin/event-registrations.php');
}

// QR Code token search / check-in simulation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['qr_token_scan'])) {
    if (verify_csrf()) {
        $token = trim($_POST['token'] ?? '');
        $eventFound = db_fetch("SELECT id, title FROM events WHERE qr_code_token = ?", [$token]);
        if ($eventFound) {
            set_flash('success', 'Event QR Token verified: "' . e($eventFound['title']) . '". All attendees can be checked in.');
        } else {
            set_flash('danger', 'Invalid QR code token scanned.');
        }
    }
}

$selectedEventId = (int)($_GET['event_id'] ?? 0);

$sql = "SELECT er.*, e.title AS event_title, e.event_date, e.venue 
        FROM event_registrations er 
        JOIN events e ON er.event_id = e.id 
        WHERE 1=1";
$params = [];

if ($selectedEventId > 0) {
    $sql .= " AND er.event_id = ?";
    $params[] = $selectedEventId;
}

$sql .= " ORDER BY er.created_at DESC";
$registrations = db_fetch_all($sql, $params);

// Events list for filter
$allEvents = db_fetch_all("SELECT id, title, event_date FROM events ORDER BY event_date DESC");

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
            <a href="<?= url('admin/event-registrations.php') ?>" class="sidebar-link active"><i class="fa-solid fa-ticket"></i> Event Registrations</a>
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
        <!-- QR Code Check-in Utility Bar -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
            <h5 class="fw-bold text-navy mb-3"><i class="fa-solid fa-qrcode text-royal me-2"></i>QR Code Event Pass Verification &amp; Check-In</h5>
            <form method="POST" action="<?= url('admin/event-registrations.php') ?>" class="row g-2">
                <?= csrf_field() ?>
                <input type="hidden" name="qr_token_scan" value="1">
                <div class="col-md-6">
                    <input type="text" name="token" class="form-control form-control-sm" placeholder="Scan or enter QR Pass Token (e.g. AU-EV-TECH-2026-001)" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-sm btn-akal w-100">
                        <i class="fa-solid fa-barcode-read me-1"></i> Verify Attendance Token
                    </button>
                </div>
            </form>
        </div>

        <!-- Event Attendees List -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
                <h5 class="fw-bold text-navy mb-0">
                    <i class="fa-solid fa-ticket text-royal me-2"></i>Event Attendee Registrations (<?= count($registrations) ?>)
                </h5>

                <form method="GET" action="<?= url('admin/event-registrations.php') ?>" class="d-flex gap-2">
                    <select name="event_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Events</option>
                        <?php foreach ($allEvents as $aev): ?>
                            <option value="<?= $aev['id'] ?>" <?= ($selectedEventId == $aev['id']) ? 'selected' : '' ?>>
                                <?= e($aev['title']) ?> (<?= format_date($aev['event_date']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light text-muted">
                        <tr>
                            <th>Student Name</th>
                            <th>Reg. No &bull; Dept</th>
                            <th>Event Name</th>
                            <th>Registered On</th>
                            <th>Attendance</th>
                            <th class="text-end">Toggle Attendance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($registrations as $r): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold text-navy"><?= e($r['student_name']) ?></div>
                                    <div class="text-muted" style="font-size: 0.72rem;"><?= e($r['email']) ?></div>
                                </td>
                                <td>
                                    <code><?= e($r['reg_no']) ?></code>
                                    <div class="text-muted" style="font-size: 0.72rem;"><?= e($r['department'] ?? 'Akal University') ?></div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-navy"><?= e($r['event_title']) ?></div>
                                    <div class="text-muted" style="font-size: 0.72rem;"><?= format_date($r['event_date']) ?> &bull; <?= e($r['venue']) ?></div>
                                </td>
                                <td><?= format_date($r['created_at']) ?></td>
                                <td>
                                    <?php if ($r['attended']): ?>
                                        <span class="badge bg-success"><i class="fa-solid fa-check me-1"></i> Attended</span>
                                        <?php if ($r['attendance_time']): ?>
                                            <div class="text-muted" style="font-size: 0.68rem;"><?= format_date($r['attendance_time'], 'h:i A') ?></div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Registered</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <?php if ($r['attended']): ?>
                                        <a href="<?= url('admin/event-registrations.php?action=mark_unattended&id=' . $r['id']) ?>" class="btn btn-sm btn-outline-warning py-0 px-2" title="Mark Absent">
                                            Mark Absent
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= url('admin/event-registrations.php?action=mark_attended&id=' . $r['id']) ?>" class="btn btn-sm btn-outline-success py-0 px-2" title="Mark Present">
                                            <i class="fa-solid fa-check me-1"></i> Check-in Present
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
