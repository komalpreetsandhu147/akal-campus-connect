<?php
/**
 * AKAL CAMPUS CONNECT - Club President: Member Management & Applications Review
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
$pageTitle = 'Club Members & Applications - ' . e($club['name']);

// Handle Actions (Approve / Reject)
$action = $_GET['action'] ?? '';
$appId = (int)($_GET['id'] ?? 0);

if ($appId > 0 && ($action === 'approve' || $action === 'reject')) {
    $application = db_fetch("SELECT * FROM club_registrations WHERE id = ? AND club_id = ?", [$appId, $clubId]);
    if ($application) {
        if ($action === 'approve') {
            db_query("UPDATE club_registrations SET status = 'approved', admin_notes = 'Approved by Club President' WHERE id = ?", [$appId]);

            // If user_id exists, add to club_members
            if (!empty($application['user_id'])) {
                $alreadyMember = db_fetch("SELECT id FROM club_members WHERE club_id = ? AND user_id = ?", [$clubId, $application['user_id']]);
                if (!$alreadyMember) {
                    db_query("INSERT INTO club_members (club_id, user_id, role_in_club, joined_at, status) VALUES (?, ?, 'Member', CURRENT_DATE, 'active')", [
                        $clubId, $application['user_id']
                    ]);
                }

                // Notify student
                db_query("INSERT INTO notifications (user_id, title, message, link) VALUES (?, ?, ?, ?)", [
                    $application['user_id'],
                    'Club Membership Approved!',
                    'Congratulations! Your membership request for ' . $club['name'] . ' has been approved. Welcome to the society!',
                    'clubs/view.php?id=' . $clubId
                ]);
            }
            set_flash('success', 'Student membership application approved successfully!');
        } elseif ($action === 'reject') {
            db_query("UPDATE club_registrations SET status = 'rejected', admin_notes = 'Application rejected by committee' WHERE id = ?", [$appId]);

            if (!empty($application['user_id'])) {
                db_query("INSERT INTO notifications (user_id, title, message, link) VALUES (?, ?, ?, ?)", [
                    $application['user_id'],
                    'Club Membership Status Update',
                    'Your application for ' . $club['name'] . ' could not be approved at this time.',
                    'clubs/index.php'
                ]);
            }
            set_flash('info', 'Student application marked as rejected.');
        }
    }
    redirect('president/members.php');
}

// Fetch pending applications
$pendingApps = db_fetch_all("SELECT * FROM club_registrations WHERE club_id = ? AND status = 'pending' ORDER BY id DESC", [$clubId]);

// Fetch approved / active members
$activeMembers = db_fetch_all("SELECT cm.*, u.name, u.email, u.phone, u.avatar 
                               FROM club_members cm 
                               JOIN users u ON cm.user_id = u.id 
                               WHERE cm.club_id = ? AND cm.status = 'active' 
                               ORDER BY cm.joined_at ASC", [$clubId]);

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
            <a href="<?= url('president/members.php') ?>" class="sidebar-link active"><i class="fa-solid fa-users"></i> Member Requests</a>
            <a href="<?= url('president/events.php') ?>" class="sidebar-link"><i class="fa-solid fa-calendar-plus"></i> Club Events</a>
            <a href="<?= url('president/event-reports.php') ?>" class="sidebar-link"><i class="fa-solid fa-file-lines"></i> Event Reports</a>
            <a href="<?= url('president/meetings.php') ?>" class="sidebar-link"><i class="fa-solid fa-handshake"></i> Meetings</a>
            <a href="<?= url('president/achievements.php') ?>" class="sidebar-link"><i class="fa-solid fa-trophy"></i> Achievements</a>
            <a href="<?= url('president/gallery.php') ?>" class="sidebar-link"><i class="fa-solid fa-images"></i> Club Gallery</a>
        </nav>
    </div>

    <!-- Content -->
    <div class="dashboard-content">
        <!-- Section 1: Pending Membership Applications -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-navy mb-0">
                    <i class="fa-solid fa-user-clock text-warning me-2"></i>Pending Membership Requests (<?= count($pendingApps) ?>)
                </h5>
            </div>

            <?php if (!empty($pendingApps)): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light text-muted">
                            <tr>
                                <th>Student Name</th>
                                <th>Reg No &bull; Dept</th>
                                <th>Semester</th>
                                <th>Email &bull; Phone</th>
                                <th>Skills / Reason</th>
                                <th class="text-end">Approve / Reject</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pendingApps as $app): ?>
                                <tr>
                                    <td class="fw-bold text-navy"><?= e($app['student_name']) ?></td>
                                    <td>
                                        <div><code><?= e($app['reg_no']) ?></code></div>
                                        <div class="text-muted" style="font-size: 0.72rem;"><?= e($app['department_name']) ?></div>
                                    </td>
                                    <td><?= e($app['semester']) ?></td>
                                    <td>
                                        <div><?= e($app['email']) ?></div>
                                        <div class="text-muted" style="font-size: 0.72rem;"><?= e($app['phone']) ?></div>
                                    </td>
                                    <td>
                                        <div class="text-truncate" style="max-width: 220px;" title="<?= e($app['reason_for_joining']) ?>">
                                            <?= e($app['reason_for_joining']) ?>
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <a href="<?= url('president/members.php?action=approve&id=' . $app['id']) ?>" class="btn btn-sm btn-success px-2 py-1" title="Approve Student">
                                            <i class="fa-solid fa-check me-1"></i> Approve
                                        </a>
                                        <a href="<?= url('president/members.php?action=reject&id=' . $app['id']) ?>" class="btn btn-sm btn-outline-danger px-2 py-1" title="Reject Application" onclick="return confirm('Reject this student request?')">
                                            <i class="fa-solid fa-xmark"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted small py-3 mb-0">No pending student applications.</p>
            <?php endif; ?>
        </div>

        <!-- Section 2: Active Members List -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <h5 class="fw-bold text-navy mb-3">
                <i class="fa-solid fa-users text-royal me-2"></i>Active Enrolled Club Members (<?= count($activeMembers) ?>)
            </h5>

            <?php if (!empty($activeMembers)): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light text-muted">
                            <tr>
                                <th>Member</th>
                                <th>Role in Club</th>
                                <th>Joined On</th>
                                <th>Contact Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($activeMembers as $m): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="<?= e(upload_url($m['avatar'])) ?>" alt="" class="rounded-circle object-fit-cover shadow-sm" style="width: 32px; height: 32px;">
                                            <span class="fw-bold text-navy"><?= e($m['name']) ?></span>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-royal-light text-royal"><?= e($m['role_in_club']) ?></span></td>
                                    <td><?= format_date($m['joined_at'], 'M d, Y') ?></td>
                                    <td class="text-muted"><?= e($m['email']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted small py-3 mb-0">No active members enrolled yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
