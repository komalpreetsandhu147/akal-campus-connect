<?php
/**
 * AKAL CAMPUS CONNECT - Admin: Comprehensive University Audit & Reports
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$pageTitle = 'Institutional Reports & Audit - AKAL CAMPUS CONNECT';

// Club Performance Data
$clubReport = db_fetch_all("SELECT c.*, d.name AS department_name, d.code AS dept_code,
                            (SELECT COUNT(*) FROM club_members cm WHERE cm.club_id = c.id) AS member_count,
                            (SELECT COUNT(*) FROM events ev WHERE ev.club_id = c.id) AS event_count,
                            (SELECT COUNT(*) FROM achievements ach WHERE ach.club_id = c.id) AS achievement_count 
                            FROM clubs c 
                            JOIN departments d ON c.department_id = d.id 
                            ORDER BY c.points DESC");

// Department summary
$deptSummary = db_fetch_all("SELECT d.*, 
                             (SELECT COUNT(*) FROM clubs c WHERE c.department_id = d.id) AS total_clubs,
                             (SELECT COUNT(*) FROM events e WHERE e.department_id = d.id) AS total_events,
                             (SELECT COUNT(*) FROM students s WHERE s.department_id = d.id) AS total_students 
                             FROM departments d 
                             ORDER BY d.name ASC");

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
            <a href="<?= url('admin/leaderboard.php') ?>" class="sidebar-link"><i class="fa-solid fa-chart-line"></i> Manage Rankings</a>
            <a href="<?= url('admin/reports.php') ?>" class="sidebar-link active"><i class="fa-solid fa-file-invoice"></i> Reports &amp; Audit</a>
        </nav>
    </div>

    <!-- Content -->
    <div class="dashboard-content">
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <div>
                <h3 class="fw-bold text-navy mb-0">University Performance &amp; Club Audit Report</h3>
                <p class="text-muted small mb-0">Dean Student Welfare Office &bull; Official Annual Co-Curricular Report</p>
            </div>
            <button onclick="window.print()" class="btn btn-akal btn-sm">
                <i class="fa-solid fa-print me-1"></i> Print / Export Report
            </button>
        </div>

        <!-- Printable Document Container -->
        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white mb-4">
            <!-- University Header for Print -->
            <div class="text-center pb-4 mb-4 border-bottom">
                <h2 class="fw-bold text-navy mb-1"><?= strtoupper(UNIVERSITY_NAME) ?></h2>
                <div class="text-muted small"><?= UNIVERSITY_AFFILIATION ?></div>
                <div class="small text-secondary"><?= UNIVERSITY_LOCATION ?> &bull; <?= UNIVERSITY_EMAIL ?></div>
                <hr class="my-3">
                <div class="d-flex justify-content-between align-items-center small text-muted">
                    <span><strong>Report:</strong> University Club Performance &amp; Activity Audit</span>
                    <span><strong>Generated:</strong> <?= date('F d, Y h:i A') ?></span>
                </div>
            </div>

            <!-- Table 1: Club Performance Summary -->
            <h5 class="fw-bold text-navy mb-3">1. Student Societies Performance Audit</h5>
            <div class="table-responsive mb-5">
                <table class="table table-bordered align-middle small">
                    <thead class="table-light">
                        <tr>
                            <th>Rank</th>
                            <th>Club / Society</th>
                            <th>Department</th>
                            <th>President</th>
                            <th class="text-center">Enrolled Members</th>
                            <th class="text-center">Events Conducted</th>
                            <th class="text-center">Achievements</th>
                            <th class="text-end">Merit Score</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clubReport as $i => $cr): ?>
                            <tr>
                                <td class="fw-bold text-center">#<?= $i + 1 ?></td>
                                <td class="fw-bold text-navy"><?= e($cr['name']) ?></td>
                                <td><?= e($cr['dept_code']) ?> &bull; <?= e($cr['department_name']) ?></td>
                                <td><?= e($cr['president_name']) ?></td>
                                <td class="text-center"><?= $cr['member_count'] ?></td>
                                <td class="text-center"><?= $cr['event_count'] ?></td>
                                <td class="text-center"><?= $cr['achievement_count'] ?></td>
                                <td class="text-end fw-bold text-primary"><?= $cr['points'] ?> pts</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Table 2: Department Summary -->
            <h5 class="fw-bold text-navy mb-3">2. Departmental Engagement Summary</h5>
            <div class="table-responsive mb-5">
                <table class="table table-bordered align-middle small">
                    <thead class="table-light">
                        <tr>
                            <th>Department</th>
                            <th>Code</th>
                            <th>HOD</th>
                            <th class="text-center">Active Clubs</th>
                            <th class="text-center">Events Conducted</th>
                            <th class="text-center">Registered Students</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($deptSummary as $ds): ?>
                            <tr>
                                <td class="fw-bold text-navy"><?= e($ds['name']) ?></td>
                                <td><span class="badge bg-royal-light text-royal"><?= e($ds['code']) ?></span></td>
                                <td><?= e($ds['hod_name']) ?></td>
                                <td class="text-center"><?= $ds['total_clubs'] ?></td>
                                <td class="text-center"><?= $ds['total_events'] ?></td>
                                <td class="text-center"><?= $ds['total_students'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Signatures Section -->
            <div class="row pt-5 mt-5">
                <div class="col-4 text-center">
                    <div class="border-top border-dark pt-2 small fw-bold">
                        Internal Quality Assurance Cell (IQAC)<br>
                        <span class="text-muted fw-normal">Akal University</span>
                    </div>
                </div>
                <div class="col-4 text-center">
                    <div class="border-top border-dark pt-2 small fw-bold">
                        Dean Academic Affairs<br>
                        <span class="text-muted fw-normal">Akal University</span>
                    </div>
                </div>
                <div class="col-4 text-center">
                    <div class="border-top border-dark pt-2 small fw-bold">
                        Dean Student Welfare<br>
                        <span class="text-muted fw-normal">Akal University</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
