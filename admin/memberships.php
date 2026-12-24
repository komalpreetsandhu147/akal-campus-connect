<?php
/**
 * AKAL CAMPUS CONNECT - Admin: Club Membership Applications Approval/Rejection
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$pageTitle = 'Club Applications - AKAL CAMPUS CONNECT';

$action = $_GET['action'] ?? '';
$appId = (int)($_GET['id'] ?? 0);

if ($appId > 0 && ($action === 'approve' || $action === 'reject')) {
    $app = db_fetch("SELECT * FROM club_registrations WHERE id = ?", [$appId]);
    if ($app) {
        if ($action === 'approve') {
            db_query("UPDATE club_registrations SET status = 'approved', admin_notes = 'Approved by Dean Student Welfare' WHERE id = ?", [$appId]);

            // Add to club_members if user_id present
            if (!empty($app['user_id'])) {
                $alreadyMember = db_fetch("SELECT id FROM club_members WHERE club_id = ? AND user_id = ?", [$app['club_id'], $app['user_id']]);
                if (!$alreadyMember) {
                    db_query("INSERT INTO club_members (club_id, user_id, role_in_club, joined_at, status) VALUES (?, ?, 'Member', CURRENT_DATE, 'active')", [
                        $app['club_id'], $app['user_id']
                    ]);
                }
                // Notify student
                db_query("INSERT INTO notifications (user_id, title, message, link) VALUES (?, ?, ?, ?)", [
                    $app['user_id'],
                    'Club Membership Approved by Dean Student Welfare',
                    'Your membership request has been verified and approved!',
                    'clubs/view.php?id=' . $app['club_id']
                ]);
            }
            set_flash('success', 'Application approved and member registered!');
        } elseif ($action === 'reject') {
            db_query("UPDATE club_registrations SET status = 'rejected', admin_notes = 'Rejected by Central Administration' WHERE id = ?", [$appId]);
            if (!empty($app['user_id'])) {
                db_query("INSERT INTO notifications (user_id, title, message, link) VALUES (?, ?, ?, ?)", [
                    $app['user_id'],
                    'Membership Application Update',
                    'Your club membership application was rejected by administrator.',
                    'clubs/index.php'
                ]);
            }
            set_flash('info', 'Application marked as rejected.');
        }
    }
    redirect('admin/memberships.php');
}

$statusFilter = trim($_GET['status'] ?? 'all');
$sql = "SELECT cr.*, c.name AS club_name, c.logo AS club_logo 
        FROM club_registrations cr 
        JOIN clubs c ON cr.club_id = c.id 
        WHERE 1=1";
$params = [];
if ($statusFilter !== 'all' && in_array($statusFilter, ['pending', 'approved', 'rejected'])) {
    $sql .= " AND cr.status = ?";
    $params[] = $statusFilter;
}
$sql .= " ORDER BY cr.created_at DESC";
$applications = db_fetch_all($sql, $params);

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
            <a href="<?= url('admin/memberships.php') ?>" class="sidebar-link active"><i class="fa-solid fa-user-check"></i> Club Applications</a>
            <a href="<?= url('admin/events.php') ?>" class="sidebar-link"><i class="fa-solid fa-calendar-days"></i> Events Management</a>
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
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
                <h5 class="fw-bold text-navy mb-0">
                    <i class="fa-solid fa-user-check text-royal me-2"></i>Club Membership Applications (<?= count($applications) ?>)
                </h5>

                <div class="d-flex gap-2">
                    <a href="<?= url('admin/memberships.php') ?>" class="btn btn-sm <?= ($statusFilter === 'all') ? 'btn-royal' : 'btn-outline-secondary' ?>">All</a>
                    <a href="<?= url('admin/memberships.php?status=pending') ?>" class="btn btn-sm <?= ($statusFilter === 'pending') ? 'btn-warning text-dark' : 'btn-outline-warning' ?>">Pending</a>
                    <a href="<?= url('admin/memberships.php?status=approved') ?>" class="btn btn-sm <?= ($statusFilter === 'approved') ? 'btn-success' : 'btn-outline-success' ?>">Approved</a>
                    <a href="<?= url('admin/memberships.php?status=rejected') ?>" class="btn btn-sm <?= ($statusFilter === 'rejected') ? 'btn-danger' : 'btn-outline-danger' ?>">Rejected</a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light text-muted">
                        <tr>
                            <th>Student</th>
                            <th>Reg. No &bull; Dept</th>
                            <th>Interested Club</th>
                            <th>Reason / Skills</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($applications as $app): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold text-navy"><?= e($app['student_name']) ?></div>
                                    <div class="text-muted" style="font-size: 0.72rem;"><?= e($app['email']) ?> &bull; <?= e($app['phone']) ?></div>
                                </td>
                                <td>
                                    <div><code><?= e($app['reg_no']) ?></code></div>
                                    <div class="text-muted" style="font-size: 0.72rem;"><?= e($app['department_name']) ?> (<?= e($app['semester']) ?>)</div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="<?= e(upload_url($app['club_logo'])) ?>" alt="" class="rounded-circle object-fit-cover shadow-sm" style="width: 24px; height: 24px;">
                                        <span class="fw-semibold text-navy"><?= e($app['club_name']) ?></span>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 220px;" title="<?= e($app['reason_for_joining']) ?>">
                                        <?= e($app['reason_for_joining']) ?>
                                    </div>
                                </td>
                                <td><?= format_date($app['created_at']) ?></td>
                                <td>
                                    <span class="badge-status badge-<?= e($app['status']) ?>">
                                        <?= ucfirst($app['status']) ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <?php if ($app['status'] === 'pending'): ?>
                                        <a href="<?= url('admin/memberships.php?action=approve&id=' . $app['id']) ?>" class="btn btn-sm btn-success py-1 px-2" title="Approve">
                                            <i class="fa-solid fa-check"></i>
                                        </a>
                                        <a href="<?= url('admin/memberships.php?action=reject&id=' . $app['id']) ?>" class="btn btn-sm btn-outline-danger py-1 px-2" title="Reject" onclick="return confirm('Reject this student application?')">
                                            <i class="fa-solid fa-xmark"></i>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small"><?= e($app['admin_notes'] ?? 'Reviewed') ?></span>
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
