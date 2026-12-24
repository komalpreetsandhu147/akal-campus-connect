<?php
/**
 * AKAL CAMPUS CONNECT - Club President Dashboard Overview
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('president');

$club = get_president_club();
if (!$club) {
    die("Access error: No club is assigned to your presidential account. Please contact the administrator.");
}

$clubId = $club['id'];
$pageTitle = 'President Dashboard - ' . e($club['name']);

// Statistics for assigned club
$memberCount = db_count("SELECT COUNT(*) FROM club_members WHERE club_id = ? AND status = 'active'", [$clubId]);
$pendingCount = db_count("SELECT COUNT(*) FROM club_registrations WHERE club_id = ? AND status = 'pending'", [$clubId]);
$eventsCount = db_count("SELECT COUNT(*) FROM events WHERE club_id = ?", [$clubId]);
$meetingsCount = db_count("SELECT COUNT(*) FROM meetings WHERE club_id = ?", [$clubId]);

// Pending membership applications
$pendingApps = db_fetch_all("SELECT * FROM club_registrations WHERE club_id = ? AND status = 'pending' ORDER BY id DESC LIMIT 5", [$clubId]);

// Upcoming events
$upcomingEvents = db_fetch_all("SELECT * FROM events WHERE club_id = ? AND status = 'upcoming' ORDER BY event_date ASC LIMIT 3", [$clubId]);

require_once __DIR__ . '/../includes/header.php';
?>

<div class="dashboard-container">
    <!-- President Sidebar -->
    <div class="dashboard-sidebar no-print">
        <div class="text-center mb-4 pb-3 border-bottom border-secondary border-opacity-25">
            <img src="<?= e(upload_url($club['logo'])) ?>" alt="" class="rounded-circle object-fit-cover shadow mb-2" style="width: 60px; height: 60px;">
            <h6 class="fw-bold text-white mb-0 text-truncate"><?= e($club['name']) ?></h6>
            <span class="badge bg-warning text-dark mt-1" style="font-size: 0.7rem;">Club President Portal</span>
        </div>

        <nav class="d-grid gap-1">
            <a href="<?= url('president/index.php') ?>" class="sidebar-link active">
                <i class="fa-solid fa-gauge-high"></i> Dashboard
            </a>
            <a href="<?= url('president/my-club.php') ?>" class="sidebar-link">
                <i class="fa-solid fa-shield-halved"></i> Club Profile
            </a>
            <a href="<?= url('president/members.php') ?>" class="sidebar-link position-relative">
                <i class="fa-solid fa-users"></i> Member Requests
                <?php if ($pendingCount > 0): ?>
                    <span class="badge bg-danger ms-auto"><?= $pendingCount ?></span>
                <?php endif; ?>
            </a>
            <a href="<?= url('president/events.php') ?>" class="sidebar-link">
                <i class="fa-solid fa-calendar-plus"></i> Club Events
            </a>
            <a href="<?= url('president/event-reports.php') ?>" class="sidebar-link">
                <i class="fa-solid fa-file-lines"></i> Event Reports
            </a>
            <a href="<?= url('president/meetings.php') ?>" class="sidebar-link">
                <i class="fa-solid fa-handshake"></i> Meetings
            </a>
            <a href="<?= url('president/achievements.php') ?>" class="sidebar-link">
                <i class="fa-solid fa-trophy"></i> Achievements
            </a>
            <a href="<?= url('president/gallery.php') ?>" class="sidebar-link">
                <i class="fa-solid fa-images"></i> Club Gallery
            </a>
            <a href="<?= url('clubs/view.php?id=' . $clubId) ?>" target="_blank" class="sidebar-link mt-4 text-warning">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> Public Page
            </a>
        </nav>
    </div>

    <!-- Main Content Area -->
    <div class="dashboard-content">
        <!-- Top Title Bar -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
            <div>
                <h3 class="fw-bold text-navy mb-1"><?= e($club['name']) ?> &bull; President Workspace</h3>
                <p class="text-muted small mb-0">Department: <strong><?= e($club['department_name']) ?></strong> &bull; Total Activity Points: <strong><?= $club['points'] ?> pts</strong></p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= url('president/events.php?action=create') ?>" class="btn btn-akal btn-sm">
                    <i class="fa-solid fa-plus me-1"></i> Create Club Event
                </a>
                <a href="<?= url('president/meetings.php?action=create') ?>" class="btn btn-outline-akal btn-sm">
                    <i class="fa-solid fa-handshake me-1"></i> Log Meeting
                </a>
            </div>
        </div>

        <!-- Metric Cards -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon bg-royal text-white">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold text-navy"><?= $memberCount ?></h3>
                            <span class="text-muted small">Active Members</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon bg-warning text-dark">
                            <i class="fa-solid fa-user-clock"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold text-navy"><?= $pendingCount ?></h3>
                            <span class="text-muted small">Pending Requests</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon bg-sky text-white">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold text-navy"><?= $eventsCount ?></h3>
                            <span class="text-muted small">Total Events</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon bg-gold text-white">
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold text-navy"><?= $club['points'] ?></h3>
                            <span class="text-muted small">Merit Points</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row: Pending Applications & Upcoming Events -->
        <div class="row g-4">
            <!-- Col 1: Pending Member Applications -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-navy mb-0"><i class="fa-solid fa-user-check text-royal me-2"></i>Pending Membership Requests</h5>
                        <a href="<?= url('president/members.php') ?>" class="small text-royal fw-bold text-decoration-none">View All &rarr;</a>
                    </div>

                    <?php if (!empty($pendingApps)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-light text-muted">
                                    <tr>
                                        <th>Student</th>
                                        <th>Reg No / Sem</th>
                                        <th>Applied</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($pendingApps as $app): ?>
                                        <tr>
                                            <td>
                                                <div class="fw-bold text-navy"><?= e($app['student_name']) ?></div>
                                                <div class="text-muted" style="font-size: 0.72rem;"><?= e($app['email']) ?></div>
                                            </td>
                                            <td><?= e($app['reg_no']) ?> &bull; <?= e($app['semester']) ?></td>
                                            <td class="text-muted"><?= format_date($app['created_at'], 'M d') ?></td>
                                            <td class="text-end">
                                                <a href="<?= url('president/members.php?action=approve&id=' . $app['id']) ?>" class="btn btn-sm btn-success py-1 px-2" title="Approve">
                                                    <i class="fa-solid fa-check"></i>
                                                </a>
                                                <a href="<?= url('president/members.php?action=reject&id=' . $app['id']) ?>" class="btn btn-sm btn-danger py-1 px-2" title="Reject" onclick="return confirm('Reject this student application?')">
                                                    <i class="fa-solid fa-xmark"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted small py-4 text-center mb-0">No pending student membership requests.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Col 2: Upcoming Club Activities -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-navy mb-0"><i class="fa-solid fa-clock text-sky me-2"></i>Upcoming Events</h5>
                        <a href="<?= url('president/events.php') ?>" class="small text-royal fw-bold text-decoration-none">Manage &rarr;</a>
                    </div>

                    <?php if (!empty($upcomingEvents)): ?>
                        <div class="d-grid gap-2.5">
                            <?php foreach ($upcomingEvents as $ev): ?>
                                <div class="p-2.5 rounded-3 bg-light border small">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <span class="badge bg-royal-light text-royal" style="font-size: 0.7rem;"><?= e($ev['category']) ?></span>
                                        <span class="text-muted" style="font-size: 0.7rem;"><?= format_date($ev['event_date']) ?></span>
                                    </div>
                                    <h6 class="fw-bold text-navy mb-1"><?= e($ev['title']) ?></h6>
                                    <div class="text-muted" style="font-size: 0.75rem;"><i class="fa-solid fa-location-dot text-gold me-1"></i> <?= e($ev['venue']) ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted small py-4 text-center mb-0">No upcoming events scheduled.<br><a href="<?= url('president/events.php?action=create') ?>" class="btn btn-sm btn-outline-akal mt-2">Schedule An Event</a></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
