<?php
/**
 * AKAL CAMPUS CONNECT - Administrator Central Dashboard
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$pageTitle = 'Administrator Dashboard - AKAL CAMPUS CONNECT';

// Key Metrics
$totalDepts = db_count("SELECT COUNT(*) FROM departments");
$totalClubs = db_count("SELECT COUNT(*) FROM clubs WHERE status = 'active'");
$totalStudents = db_count("SELECT COUNT(*) FROM users WHERE role = 'student'");
$totalPresidents = db_count("SELECT COUNT(*) FROM users WHERE role = 'president'");
$totalEvents = db_count("SELECT COUNT(*) FROM events");
$pendingMemberships = db_count("SELECT COUNT(*) FROM club_registrations WHERE status = 'pending'");
$totalRegistrations = db_count("SELECT COUNT(*) FROM event_registrations");
$totalAchievements = db_count("SELECT COUNT(*) FROM achievements");

// Recent Club Membership Applications
$recentApplications = db_fetch_all("SELECT cr.*, c.name AS club_name 
                                    FROM club_registrations cr 
                                    JOIN clubs c ON cr.club_id = c.id 
                                    WHERE cr.status = 'pending' 
                                    ORDER BY cr.created_at DESC LIMIT 6");

// Recent Registered Students
$recentStudents = db_fetch_all("SELECT u.name, u.email, u.phone, u.created_at, s.reg_no, d.code AS dept_code 
                                FROM users u 
                                JOIN students s ON s.user_id = u.id 
                                JOIN departments d ON s.department_id = d.id 
                                ORDER BY u.id DESC LIMIT 5");

// Chart.js data: Clubs by Department
$deptsWithClubs = db_fetch_all("SELECT d.code, COUNT(c.id) AS club_count 
                                FROM departments d 
                                LEFT JOIN clubs c ON c.department_id = d.id 
                                GROUP BY d.id, d.code");
$deptLabels = array_column($deptsWithClubs, 'code');
$deptCounts = array_map('intval', array_column($deptsWithClubs, 'club_count'));

// Top 5 Clubs by Points
$topClubs = db_fetch_all("SELECT name, points FROM clubs WHERE status = 'active' ORDER BY points DESC LIMIT 5");
$clubLabels = array_column($topClubs, 'name');
$clubPoints = array_map('intval', array_column($topClubs, 'points'));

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
            <a href="<?= url('admin/index.php') ?>" class="sidebar-link active"><i class="fa-solid fa-gauge-high"></i> Overview</a>
            <a href="<?= url('admin/departments.php') ?>" class="sidebar-link"><i class="fa-solid fa-sitemap"></i> Departments</a>
            <a href="<?= url('admin/clubs.php') ?>" class="sidebar-link"><i class="fa-solid fa-users-gear"></i> Clubs Management</a>
            <a href="<?= url('admin/presidents.php') ?>" class="sidebar-link"><i class="fa-solid fa-crown"></i> Club Presidents</a>
            <a href="<?= url('admin/students.php') ?>" class="sidebar-link"><i class="fa-solid fa-user-graduate"></i> Students Directory</a>
            <a href="<?= url('admin/memberships.php') ?>" class="sidebar-link position-relative">
                <i class="fa-solid fa-user-check"></i> Club Applications
                <?php if ($pendingMemberships > 0): ?>
                    <span class="badge bg-warning text-dark ms-auto"><?= $pendingMemberships ?></span>
                <?php endif; ?>
            </a>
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

    <!-- Main Content Area -->
    <div class="dashboard-content">
        <!-- Top Title Bar -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
            <div>
                <h3 class="fw-bold text-navy mb-1">Central University Control Center</h3>
                <p class="text-muted small mb-0">Akal University &bull; Academic Year 2025–2026</p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= url('admin/announcements.php?action=create') ?>" class="btn btn-akal btn-sm">
                    <i class="fa-solid fa-bullhorn me-1"></i> New Notice
                </a>
                <a href="<?= url('admin/reports.php') ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="fa-solid fa-download me-1"></i> Export Audit
                </a>
            </div>
        </div>

        <!-- 8-Card Stat Grid -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon bg-royal text-white">
                            <i class="fa-solid fa-sitemap"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold text-navy"><?= $totalDepts ?></h3>
                            <span class="text-muted small">Departments</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon bg-gold text-white">
                            <i class="fa-solid fa-users-gear"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold text-navy"><?= $totalClubs ?></h3>
                            <span class="text-muted small">Active Clubs</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon bg-sky text-white">
                            <i class="fa-solid fa-user-graduate"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold text-navy"><?= $totalStudents ?></h3>
                            <span class="text-muted small">Students</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon bg-warning text-dark">
                            <i class="fa-solid fa-user-clock"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold text-navy"><?= $pendingMemberships ?></h3>
                            <span class="text-muted small">Pending Apps</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon bg-success text-white">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold text-navy"><?= $totalEvents ?></h3>
                            <span class="text-muted small">Events</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon bg-secondary text-white">
                            <i class="fa-solid fa-ticket"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold text-navy"><?= $totalRegistrations ?></h3>
                            <span class="text-muted small">Event Seats</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon bg-danger text-white">
                            <i class="fa-solid fa-crown"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold text-navy"><?= $totalPresidents ?></h3>
                            <span class="text-muted small">Club Presidents</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon bg-info text-white">
                            <i class="fa-solid fa-trophy"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold text-navy"><?= $totalAchievements ?></h3>
                            <span class="text-muted small">Honors / Awards</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="row g-4 mb-4">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                    <h5 class="fw-bold text-navy mb-3"><i class="fa-solid fa-chart-bar text-royal me-2"></i>Clubs per Department</h5>
                    <div style="height: 250px;">
                        <canvas id="deptClubsChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                    <h5 class="fw-bold text-navy mb-3"><i class="fa-solid fa-trophy text-gold me-2"></i>Top Club Activity Points</h5>
                    <div style="height: 250px;">
                        <canvas id="clubPointsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tables Row: Pending Applications & Recent Registrations -->
        <div class="row g-4">
            <!-- Pending Applications -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-navy mb-0"><i class="fa-solid fa-user-check text-warning me-2"></i>Latest Club Membership Applications</h5>
                        <a href="<?= url('admin/memberships.php') ?>" class="small text-royal fw-bold text-decoration-none">Manage All &rarr;</a>
                    </div>
                    <?php if (!empty($recentApplications)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-light text-muted">
                                    <tr>
                                        <th>Student</th>
                                        <th>Club</th>
                                        <th>Semester</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentApplications as $ra): ?>
                                        <tr>
                                            <td>
                                                <div class="fw-bold text-navy"><?= e($ra['student_name']) ?></div>
                                                <div class="text-muted" style="font-size: 0.72rem;"><?= e($ra['reg_no']) ?></div>
                                            </td>
                                            <td><?= e($ra['club_name']) ?></td>
                                            <td><?= e($ra['semester']) ?></td>
                                            <td class="text-end">
                                                <a href="<?= url('admin/memberships.php?action=approve&id=' . $ra['id']) ?>" class="btn btn-sm btn-success py-1 px-2" title="Approve">
                                                    <i class="fa-solid fa-check"></i>
                                                </a>
                                                <a href="<?= url('admin/memberships.php?action=reject&id=' . $ra['id']) ?>" class="btn btn-sm btn-outline-danger py-1 px-2" title="Reject" onclick="return confirm('Reject application?')">
                                                    <i class="fa-solid fa-xmark"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted small py-4 text-center mb-0">No pending club applications.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Recent Students -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-navy mb-0"><i class="fa-solid fa-user-graduate text-royal me-2"></i>Recently Registered Students</h5>
                        <a href="<?= url('admin/students.php') ?>" class="small text-royal fw-bold text-decoration-none">View All &rarr;</a>
                    </div>
                    <?php if (!empty($recentStudents)): ?>
                        <div class="d-grid gap-2">
                            <?php foreach ($recentStudents as $rs): ?>
                                <div class="p-2.5 rounded-3 bg-light border small">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="fw-bold text-navy"><?= e($rs['name']) ?></span>
                                        <span class="badge bg-royal-light text-royal"><?= e($rs['dept_code']) ?></span>
                                    </div>
                                    <div class="text-muted" style="font-size: 0.75rem;">
                                        Reg: <code><?= e($rs['reg_no']) ?></code> &bull; <?= e($rs['email']) ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted small py-4 text-center mb-0">No students registered yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Dept clubs chart
    const ctx1 = document.getElementById('deptClubsChart');
    if (ctx1) {
        new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: <?= json_encode($deptLabels) ?>,
                datasets: [{
                    label: 'Clubs',
                    data: <?= json_encode($deptCounts) ?>,
                    backgroundColor: '#125875',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    // Top clubs chart
    const ctx2 = document.getElementById('clubPointsChart');
    if (ctx2) {
        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode($clubLabels) ?>,
                datasets: [{
                    data: <?= json_encode($clubPoints) ?>,
                    backgroundColor: ['#e7a503', '#125875', '#1d3461', '#207297', '#4ea9b4']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 10 } } }
                }
            }
        });
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
