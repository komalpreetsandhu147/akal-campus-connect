<?php
/**
 * AKAL CAMPUS CONNECT - Student Dashboard Overview
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('student');

$pageTitle = 'Student Dashboard - AKAL CAMPUS CONNECT';
$userId = current_user_id();
$student = get_student_profile($userId);

// Stats
$myClubsCount = db_count("SELECT COUNT(*) FROM club_members WHERE user_id = ? AND status = 'active'", [$userId]);
$myApplicationsCount = db_count("SELECT COUNT(*) FROM club_registrations WHERE user_id = ? AND status = 'pending'", [$userId]);
$myEventsCount = db_count("SELECT COUNT(*) FROM event_registrations WHERE user_id = ?", [$userId]);
$myCertificatesCount = db_count("SELECT COUNT(*) FROM certificates WHERE user_id = ?", [$userId]);

// My Active Clubs
$myClubs = db_fetch_all("SELECT cm.*, c.name, c.logo, c.category, c.meeting_schedule, d.name AS department_name 
                         FROM club_members cm 
                         JOIN clubs c ON cm.club_id = c.id 
                         JOIN departments d ON c.department_id = d.id 
                         WHERE cm.user_id = ? AND cm.status = 'active'", [$userId]);

// My Registered Upcoming Events
$myEvents = db_fetch_all("SELECT er.*, e.title, e.event_date, e.start_time, e.venue, e.category 
                          FROM event_registrations er 
                          JOIN events e ON er.event_id = e.id 
                          WHERE er.user_id = ? AND e.status = 'upcoming' 
                          ORDER BY e.event_date ASC LIMIT 3", [$userId]);

// Recent Notifications
$notifications = db_fetch_all("SELECT * FROM notifications WHERE user_id = ? ORDER BY id DESC LIMIT 5", [$userId]);

require_once __DIR__ . '/../includes/header.php';
?>

<div class="py-5 bg-soft">
    <div class="container py-2">
        <!-- Welcome Banner -->
        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 hero-gradient text-white mb-4">
            <div class="row align-items-center g-4">
                <div class="col-md-8">
                    <span class="badge bg-gold text-dark fw-bold mb-2 text-uppercase">Student Portal</span>
                    <h2 class="display-6 fw-extrabold text-white mb-2">Welcome, <?= e($student['name'] ?? $_SESSION['user_name']) ?>!</h2>
                    <p class="text-light opacity-90 small mb-3">
                        Registration No: <strong><?= e($student['reg_no'] ?? 'AU2024') ?></strong> &bull; <?= e($student['department_name'] ?? 'Akal University') ?> (<?= e($student['semester'] ?? 'Semester') ?>)
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="<?= url('clubs/index.php') ?>" class="btn btn-gold btn-sm px-3 py-2 fw-semibold">
                            <i class="fa-solid fa-users me-1"></i> Browse Clubs
                        </a>
                        <a href="<?= url('events/index.php') ?>" class="btn btn-outline-light btn-sm px-3 py-2">
                            <i class="fa-solid fa-calendar-check me-1"></i> View Events
                        </a>
                        <a href="<?= url('student/profile.php') ?>" class="btn btn-link text-white btn-sm text-decoration-none">
                            <i class="fa-solid fa-user-gear me-1"></i> Edit Profile &rarr;
                        </a>
                    </div>
                </div>
                <div class="col-md-4 text-md-end">
                    <img src="<?= e(upload_url($_SESSION['user_avatar'] ?? '')) ?>" alt="Avatar" class="rounded-circle object-fit-cover shadow-lg border border-4 border-warning" style="width: 100px; height: 100px;">
                </div>
            </div>
        </div>

        <!-- Metric Stat Boxes -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon bg-royal text-white">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold text-navy"><?= $myClubsCount ?></h3>
                            <span class="text-muted small">Joined Clubs</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon bg-warning text-dark">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold text-navy"><?= $myApplicationsCount ?></h3>
                            <span class="text-muted small">Pending Requests</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon bg-sky text-white">
                            <i class="fa-solid fa-ticket"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold text-navy"><?= $myEventsCount ?></h3>
                            <span class="text-muted small">Registered Events</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon bg-gold text-white">
                            <i class="fa-solid fa-award"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold text-navy"><?= $myCertificatesCount ?></h3>
                            <span class="text-muted small">Certificates</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Dashboard Row -->
        <div class="row g-4">
            <!-- Left Main Column -->
            <div class="col-lg-8">
                <!-- My Clubs Section -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-navy mb-0"><i class="fa-solid fa-users text-royal me-2"></i>My Active Clubs</h5>
                        <a href="<?= url('student/my-clubs.php') ?>" class="small text-royal fw-bold text-decoration-none">Manage All &rarr;</a>
                    </div>
                    <?php if (!empty($myClubs)): ?>
                        <div class="row g-3">
                            <?php foreach ($myClubs as $club): ?>
                                <div class="col-md-6">
                                    <div class="p-3 rounded-3 bg-light border h-100 d-flex flex-column">
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <img src="<?= e(upload_url($club['logo'])) ?>" alt="" class="rounded-circle object-fit-cover shadow-sm" style="width: 36px; height: 36px;">
                                            <div class="min-w-0">
                                                <h6 class="fw-bold text-navy mb-0 text-truncate"><?= e($club['name']) ?></h6>
                                                <span class="badge bg-royal-light text-royal" style="font-size: 0.7rem;"><?= e($club['role_in_club']) ?></span>
                                            </div>
                                        </div>
                                        <div class="small text-muted mb-2">
                                            <i class="fa-regular fa-clock me-1 text-gold"></i> <?= e($club['meeting_schedule']) ?>
                                        </div>
                                        <div class="mt-auto pt-2 border-top">
                                            <a href="<?= url('clubs/view.php?id=' . $club['club_id']) ?>" class="btn btn-sm btn-outline-akal w-100">
                                                Club Hub &rarr;
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4 text-muted small">
                            You haven't joined any clubs yet.<br>
                            <a href="<?= url('clubs/index.php') ?>" class="btn btn-sm btn-akal mt-2">Explore Clubs &amp; Apply</a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- My Upcoming Registered Events -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-navy mb-0"><i class="fa-solid fa-calendar-check text-royal me-2"></i>Upcoming Registered Events</h5>
                        <a href="<?= url('student/my-events.php') ?>" class="small text-royal fw-bold text-decoration-none">All Events &rarr;</a>
                    </div>
                    <?php if (!empty($myEvents)): ?>
                        <div class="d-grid gap-2.5">
                            <?php foreach ($myEvents as $mev): ?>
                                <div class="p-3 rounded-3 bg-light border d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                                    <div>
                                        <span class="badge bg-sky-light text-sky mb-1" style="font-size: 0.7rem;"><?= e($mev['category']) ?></span>
                                        <h6 class="fw-bold text-navy mb-1"><?= e($mev['title']) ?></h6>
                                        <div class="small text-muted">
                                            <i class="fa-regular fa-calendar text-gold me-1"></i> <?= format_date($mev['event_date']) ?> (<?= format_time($mev['start_time']) ?>) &bull; <?= e($mev['venue']) ?>
                                        </div>
                                    </div>
                                    <span class="badge bg-success bg-opacity-10 text-success fw-bold px-3 py-2 align-self-start align-self-sm-center">
                                        <i class="fa-solid fa-circle-check me-1"></i> Confirmed
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4 text-muted small">
                            No upcoming event registrations.<br>
                            <a href="<?= url('events/index.php?status=upcoming') ?>" class="btn btn-sm btn-outline-akal mt-2">Find Events to Join</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right Sidebar Column -->
            <div class="col-lg-4">
                <!-- Notifications Card -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold text-navy mb-0"><i class="fa-regular fa-bell text-royal me-2"></i>Recent Notifications</h6>
                        <a href="<?= url('student/notifications.php') ?>" class="small text-muted">View all</a>
                    </div>
                    <?php if (!empty($notifications)): ?>
                        <div class="d-grid gap-2">
                            <?php foreach ($notifications as $n): ?>
                                <div class="p-2.5 rounded-3 bg-light border small <?= $n['is_read'] ? 'opacity-75' : '' ?>">
                                    <div class="fw-bold text-navy mb-1"><?= e($n['title']) ?></div>
                                    <div class="text-secondary small mb-1"><?= e($n['message']) ?></div>
                                    <span class="text-muted" style="font-size: 0.7rem;"><?= format_date($n['created_at']) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted small mb-0">No notifications at present.</p>
                    <?php endif; ?>
                </div>

                <!-- Digital Certificate Shortcut -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-navy text-white text-center">
                    <div class="stat-icon bg-gold text-dark mx-auto mb-2" style="width: 52px; height: 52px;">
                        <i class="fa-solid fa-award"></i>
                    </div>
                    <h6 class="fw-bold text-white mb-1">Digital Certificates</h6>
                    <p class="text-light opacity-75 small mb-3">View and download your official university verified credentials and contest awards.</p>
                    <a href="<?= url('student/certificates.php') ?>" class="btn btn-gold btn-sm w-100 py-2 fw-semibold">
                        Access My Certificates (<?= $myCertificatesCount ?>)
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
