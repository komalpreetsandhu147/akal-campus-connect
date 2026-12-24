<?php
/**
 * AKAL CAMPUS CONNECT - Admin: Club Rankings & Points Management
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$pageTitle = 'Manage Club Rankings - AKAL CAMPUS CONNECT';

// Handle Award Bonus Points
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['award_points'])) {
    if (verify_csrf()) {
        $clubId = (int)($_POST['club_id'] ?? 0);
        $points = (int)($_POST['points'] ?? 0);
        $activityType = trim($_POST['activity_type'] ?? 'Admin Adjustment');
        $description = trim($_POST['description'] ?? '');

        if ($clubId > 0 && $points != 0) {
            db_query("UPDATE clubs SET points = points + ? WHERE id = ?", [$points, $clubId]);
            db_query("INSERT INTO leaderboard_points (club_id, activity_type, points, description, awarded_date) 
                      VALUES (?, ?, ?, ?, CURRENT_DATE)", [
                $clubId, $activityType, $points, $description
            ]);
            set_flash('success', "Updated {$points} points for selected club!");
            redirect('admin/leaderboard.php');
        }
    }
}

$clubs = db_fetch_all("SELECT c.*, d.name AS department_name, d.code AS dept_code 
                       FROM clubs c 
                       JOIN departments d ON c.department_id = d.id 
                       ORDER BY c.points DESC");

$recentPoints = db_fetch_all("SELECT lp.*, c.name AS club_name 
                              FROM leaderboard_points lp 
                              JOIN clubs c ON lp.club_id = c.id 
                              ORDER BY lp.id DESC LIMIT 15");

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
            <a href="<?= url('admin/meetings.php') ?>" class="sidebar-link"><i class="fa-solid fa-handshake"></i> Meetings (MOM)</a>
            <a href="<?= url('admin/achievements.php') ?>" class="sidebar-link"><i class="fa-solid fa-trophy"></i> Achievements</a>
            <a href="<?= url('admin/announcements.php') ?>" class="sidebar-link"><i class="fa-solid fa-bullhorn"></i> Announcements</a>
            <a href="<?= url('admin/gallery.php') ?>" class="sidebar-link"><i class="fa-solid fa-images"></i> Media Gallery</a>
            <a href="<?= url('admin/leaderboard.php') ?>" class="sidebar-link active"><i class="fa-solid fa-chart-line"></i> Manage Rankings</a>
            <a href="<?= url('admin/reports.php') ?>" class="sidebar-link"><i class="fa-solid fa-file-invoice"></i> Reports &amp; Audit</a>
        </nav>
    </div>

    <!-- Content -->
    <div class="dashboard-content">
        <!-- Award Points Form -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
            <h5 class="fw-bold text-navy mb-3">
                <i class="fa-solid fa-award text-gold me-2"></i>Award / Adjust Club Merit Points
            </h5>
            <form method="POST" action="<?= url('admin/leaderboard.php') ?>" class="row g-3">
                <?= csrf_field() ?>
                <input type="hidden" name="award_points" value="1">

                <div class="col-md-4">
                    <label class="form-label small fw-semibold text-navy">Select Club *</label>
                    <select name="club_id" class="form-select form-select-sm" required>
                        <option value="">-- Choose Society --</option>
                        <?php foreach ($clubs as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= e($c['name']) ?> (Current: <?= $c['points'] ?> pts)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-navy">Points (+/-) *</label>
                    <input type="number" name="points" class="form-control form-control-sm" value="50" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-navy">Activity Type</label>
                    <select name="activity_type" class="form-select form-select-sm">
                        <option value="National Hackathon">National Hackathon (+100)</option>
                        <option value="Hands-on Workshop">Hands-on Workshop (+75)</option>
                        <option value="State Trophy Triumph">State Trophy Triumph (+80)</option>
                        <option value="Community Engagement">Community Engagement (+50)</option>
                        <option value="Admin Merit Adjustment">Admin Merit Adjustment</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-navy">Description / Justification</label>
                    <input type="text" name="description" class="form-control form-control-sm" placeholder="Reason for award" required>
                </div>
                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-akal btn-sm px-4">
                        <i class="fa-solid fa-check me-1"></i> Confirm &amp; Credit Points
                    </button>
                </div>
            </form>
        </div>

        <!-- Standings Table -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
            <h5 class="fw-bold text-navy mb-3"><i class="fa-solid fa-list-ol text-royal me-2"></i>Current Official Club Standings</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light text-muted">
                        <tr>
                            <th>Rank</th>
                            <th>Club Name</th>
                            <th>Department</th>
                            <th>President</th>
                            <th>Total Points</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clubs as $idx => $c): ?>
                            <tr>
                                <td>
                                    <?php if ($idx === 0): ?>
                                        <span class="badge bg-warning text-dark fw-bold"><i class="fa-solid fa-crown me-1"></i> #1 Gold</span>
                                    <?php elseif ($idx === 1): ?>
                                        <span class="badge bg-secondary fw-bold">#2 Silver</span>
                                    <?php elseif ($idx === 2): ?>
                                        <span class="badge bg-danger fw-bold" style="background:#ea580c !important;">#3 Bronze</span>
                                    <?php else: ?>
                                        <span class="fw-bold text-muted ps-2">#<?= $idx + 1 ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold text-navy"><?= e($c['name']) ?></td>
                                <td><?= e($c['dept_code']) ?> &bull; <?= e($c['department_name']) ?></td>
                                <td><?= e($c['president_name']) ?></td>
                                <td><span class="points-pill fs-6 py-0.5 px-2.5"><?= $c['points'] ?> pts</span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Audit Log -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <h5 class="fw-bold text-navy mb-3"><i class="fa-solid fa-clock-rotate-left text-royal me-2"></i>Points Audit Log</h5>
            <div class="table-responsive">
                <table class="table table-sm table-borderless align-middle mb-0 small">
                    <thead class="text-muted border-bottom">
                        <tr>
                            <th>Date</th>
                            <th>Club</th>
                            <th>Activity Type</th>
                            <th>Description</th>
                            <th>Points</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentPoints as $rp): ?>
                            <tr class="border-bottom">
                                <td class="text-muted py-2"><?= format_date($rp['awarded_date']) ?></td>
                                <td class="fw-bold text-navy py-2"><?= e($rp['club_name']) ?></td>
                                <td class="py-2"><span class="badge bg-light text-dark border"><?= e($rp['activity_type']) ?></span></td>
                                <td class="py-2"><?= e($rp['description']) ?></td>
                                <td class="py-2"><span class="badge bg-success bg-opacity-10 text-success fw-bold">+<?= $rp['points'] ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
