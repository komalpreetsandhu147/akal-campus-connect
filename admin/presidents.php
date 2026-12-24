<?php
/**
 * AKAL CAMPUS CONNECT - Admin: Manage Club Presidents
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$pageTitle = 'Manage Club Presidents - AKAL CAMPUS CONNECT';
$errors = [];

// Create New President Account
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_president'])) {
    if (verify_csrf()) {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? 'president123';
        $assignedClubId = (int)($_POST['club_id'] ?? 0);

        if (empty($name) || empty($email)) {
            $errors[] = 'Name and email are required.';
        } else {
            $existing = db_fetch("SELECT id FROM users WHERE email = ?", [$email]);
            if ($existing) {
                $errors[] = 'A user with this email already exists.';
            } else {
                $hash = password_hash($password, PASSWORD_BCRYPT);
                db_query("INSERT INTO users (name, email, password, role, phone, avatar, status) VALUES (?, ?, ?, 'president', ?, 'assets/images/default-avatar.png', 'active')", [
                    $name, $email, $hash, $phone
                ]);
                $newUserId = db_last_id();

                if ($assignedClubId > 0) {
                    db_query("UPDATE clubs SET president_user_id = ? WHERE id = ?", [$newUserId, $assignedClubId]);
                }

                set_flash('success', 'President account created successfully!');
                redirect('admin/presidents.php');
            }
        }
    }
}

// Fetch all presidents
$presidents = db_fetch_all("SELECT u.*, c.id AS club_id, c.name AS club_name 
                            FROM users u 
                            LEFT JOIN clubs c ON c.president_user_id = u.id 
                            WHERE u.role = 'president' 
                            ORDER BY u.name ASC");

// Clubs for assignment
$clubs = db_fetch_all("SELECT id, name FROM clubs ORDER BY name ASC");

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
            <a href="<?= url('admin/presidents.php') ?>" class="sidebar-link active"><i class="fa-solid fa-crown"></i> Club Presidents</a>
            <a href="<?= url('admin/students.php') ?>" class="sidebar-link"><i class="fa-solid fa-user-graduate"></i> Students Directory</a>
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
        <!-- Create Form -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
            <h5 class="fw-bold text-navy mb-3"><i class="fa-solid fa-user-plus text-royal me-2"></i>Create Authorized President Account</h5>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger small py-2 mb-3">
                    <ul class="mb-0 ps-3">
                        <?php foreach ($errors as $e): ?>
                            <li><?= e($e) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= url('admin/presidents.php') ?>" class="row g-3">
                <?= csrf_field() ?>
                <input type="hidden" name="create_president" value="1">

                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-navy">Full Name *</label>
                    <input type="text" name="name" class="form-control form-control-sm" placeholder="e.g. Simranjit Kaur" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-navy">Institutional Email *</label>
                    <input type="email" name="email" class="form-control form-control-sm" placeholder="president.club@akal.edu.in" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-navy">Initial Password</label>
                    <input type="text" name="password" class="form-control form-control-sm" value="president123" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-navy">Assign Club</label>
                    <select name="club_id" class="form-select form-select-sm">
                        <option value="">-- None --</option>
                        <?php foreach ($clubs as $cl): ?>
                            <option value="<?= $cl['id'] ?>"><?= e($cl['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-akal btn-sm w-100 py-2">
                        <i class="fa-solid fa-check me-1"></i> Create Account
                    </button>
                </div>
            </form>
        </div>

        <!-- Presidents Table -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <h5 class="fw-bold text-navy mb-3"><i class="fa-solid fa-crown text-warning me-2"></i>Authorized Club Presidents (<?= count($presidents) ?>)</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light text-muted">
                        <tr>
                            <th>President Name</th>
                            <th>Email Address</th>
                            <th>Contact Phone</th>
                            <th>Assigned Society / Club</th>
                            <th>Account Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($presidents as $p): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="<?= e(upload_url($p['avatar'])) ?>" alt="" class="rounded-circle object-fit-cover shadow-sm" style="width: 32px; height: 32px;">
                                        <span class="fw-bold text-navy"><?= e($p['name']) ?></span>
                                    </div>
                                </td>
                                <td><code><?= e($p['email']) ?></code></td>
                                <td><?= e($p['phone'] ?? 'N/A') ?></td>
                                <td>
                                    <?php if ($p['club_name']): ?>
                                        <span class="badge bg-royal-light text-royal fw-bold"><?= e($p['club_name']) ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted border">Unassigned</span>
                                    <?php endif; ?>
                                </td>
                                <td><span class="badge bg-success"><?= ucfirst($p['status']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
