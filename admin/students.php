<?php
/**
 * AKAL CAMPUS CONNECT - Admin: Students Directory Management
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$pageTitle = 'Students Directory - AKAL CAMPUS CONNECT';

// Toggle Status (active / banned)
$action = $_GET['action'] ?? '';
$userId = (int)($_GET['id'] ?? 0);

if ($userId > 0 && in_array($action, ['ban', 'activate'])) {
    $newStatus = ($action === 'ban') ? 'banned' : 'active';
    db_query("UPDATE users SET status = ? WHERE id = ? AND role = 'student'", [$newStatus, $userId]);
    set_flash('success', 'Student status updated to ' . $newStatus . '.');
    redirect('admin/students.php');
}

$students = db_fetch_all("SELECT u.*, s.reg_no, s.semester, s.skills, d.name AS department_name, d.code AS dept_code,
                          (SELECT COUNT(*) FROM club_members cm WHERE cm.user_id = u.id) AS club_count,
                          (SELECT COUNT(*) FROM event_registrations er WHERE er.user_id = u.id) AS event_count 
                          FROM users u 
                          JOIN students s ON s.user_id = u.id 
                          JOIN departments d ON s.department_id = d.id 
                          WHERE u.role = 'student' 
                          ORDER BY u.id DESC");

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
            <a href="<?= url('admin/students.php') ?>" class="sidebar-link active"><i class="fa-solid fa-user-graduate"></i> Students Directory</a>
            <a href="<?= url('admin/memberships.php') ?>" class="sidebar-link"><i class="fa-solid fa-user-check"></i> Club Applications</a>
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
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold text-navy mb-0">
                    <i class="fa-solid fa-user-graduate text-royal me-2"></i>Registered University Students (<?= count($students) ?>)
                </h5>
                <input type="text" class="form-control form-control-sm w-auto" data-filter-input=".student-row" placeholder="Search student by name, reg no...">
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light text-muted">
                        <tr>
                            <th>Student</th>
                            <th>Reg. Number</th>
                            <th>Department &bull; Sem</th>
                            <th>Email &bull; Phone</th>
                            <th>Clubs</th>
                            <th>Events</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $s): ?>
                            <tr class="student-row">
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="<?= e(upload_url($s['avatar'])) ?>" alt="" class="rounded-circle object-fit-cover shadow-sm" style="width: 32px; height: 32px;">
                                        <span class="fw-bold text-navy"><?= e($s['name']) ?></span>
                                    </div>
                                </td>
                                <td><code><?= e($s['reg_no']) ?></code></td>
                                <td><?= e($s['dept_code']) ?> &bull; <?= e($s['semester']) ?></td>
                                <td>
                                    <div><?= e($s['email']) ?></div>
                                    <div class="text-muted" style="font-size: 0.72rem;"><?= e($s['phone'] ?? 'N/A') ?></div>
                                </td>
                                <td><span class="badge bg-royal-light text-royal"><?= $s['club_count'] ?></span></td>
                                <td><span class="badge bg-gold-light text-dark"><?= $s['event_count'] ?></span></td>
                                <td>
                                    <span class="badge bg-<?= ($s['status'] === 'active') ? 'success' : 'danger' ?>">
                                        <?= ucfirst($s['status']) ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <?php if ($s['status'] === 'active'): ?>
                                        <a href="<?= url('admin/students.php?action=ban&id=' . $s['id']) ?>" class="btn btn-sm btn-outline-danger py-0 px-2" title="Deactivate" onclick="return confirm('Suspend this student account?')">
                                            Suspend
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= url('admin/students.php?action=activate&id=' . $s['id']) ?>" class="btn btn-sm btn-outline-success py-0 px-2" title="Activate">
                                            Activate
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
