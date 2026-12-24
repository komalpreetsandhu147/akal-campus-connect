<?php
/**
 * AKAL CAMPUS CONNECT - Unified Header & Navigation Bar
 * Styled to seamlessly integrate with Akal University (https://auts.ac.in/)
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/auth.php';

$currentPage = basename($_SERVER['PHP_SELF']);
$currentDir = basename(dirname($_SERVER['PHP_SELF']));
$pageTitle = $pageTitle ?? 'AKAL CAMPUS CONNECT - Akal University (auts.ac.in)';
$loggedInUser = current_user();

// Unread notifications count for students
$unreadCount = 0;
if (is_logged_in() && has_role('student')) {
    $unreadCount = db_count("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0", [current_user_id()]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= asset('images/favicon.png') ?>">
    <!-- Google Fonts: Roboto & Jost (Matching auts.ac.in Theme) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Jost:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6.5 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <!-- Custom Theme Stylesheet Matching auts.ac.in with Cache Buster -->
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>?v=<?= time() ?>">
</head>
<body>

    <!-- Akal University (auts.ac.in) Top Utility Header -->
    <div class="akal-topbar d-none d-md-block no-print">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between py-1.5">
                <div class="d-flex align-items-center gap-3">
                    <div class="header-social d-inline-flex align-items-center gap-1.5">
                        <span class="text-white text-opacity-75 small me-1">Follow us:</span>
                        <a href="https://www.facebook.com/AkalUniversity/" target="_blank" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="https://twitter.com/UniversityAkal" target="_blank" title="Twitter"><i class="fa-brands fa-twitter"></i></a>
                        <a href="https://www.youtube.com/akaluniversityts" target="_blank" title="YouTube"><i class="fa-brands fa-youtube"></i></a>
                        <a href="https://www.instagram.com/akaluniversity/" target="_blank" title="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    </div>
                    <span class="text-white-50">|</span>
                    <span class="small text-white text-opacity-85"><i class="fa-solid fa-graduation-cap text-gold me-1"></i> Guru Ki Kashi &bull; UGC Recognized</span>
                </div>
                <div class="d-flex align-items-center gap-4 text-white small">
                    <div class="d-inline-flex align-items-center gap-1.5">
                        <i class="fa-solid fa-phone text-gold"></i>
                        <span>24x7: <a href="tel:1800-2020-100" class="text-white text-decoration-none fw-bold">1800-2020-100</a></span>
                    </div>
                    <div class="d-inline-flex align-items-center gap-1.5">
                        <i class="fa-solid fa-envelope text-gold"></i>
                        <span><a href="mailto:info@auts.ac.in" class="text-white text-decoration-none">info@auts.ac.in</a></span>
                    </div>
                    <div>
                        <a href="https://auts.ac.in/" target="_blank" class="btn btn-sm btn-outline-light px-2.5 py-0.5 rounded-pill text-nowrap" style="font-size: 0.76rem;" title="Go to main Akal University website">
                            <i class="fa-solid fa-arrow-up-right-from-square me-1 text-gold"></i> auts.ac.in
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <nav class="navbar navbar-expand-xl akal-navbar no-print bg-white shadow-sm sticky-top">
        <div class="container">
            <!-- Brand Logo: Clean, Compact, Matching auts.ac.in -->
            <a class="navbar-brand d-flex align-items-center gap-2 py-1 text-decoration-none" href="<?= url('index.php') ?>">
                <img src="https://auts.ac.in/wp-content/uploads/2023/06/webpage-auts-logo-1June23.png" alt="Akal University" style="height: 48px; width: auto; object-fit: contain;">
                <span class="badge-campus-tag d-none d-sm-inline-block">CAMPUS CONNECT</span>
            </a>

            <!-- Mobile Toggle -->
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMainContent" aria-controls="navbarMainContent" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fa-solid fa-bars fs-3 text-teal"></i>
            </button>

            <!-- Navbar Links -->
            <div class="collapse navbar-collapse" id="navbarMainContent">
                <ul class="navbar-nav mx-auto mb-2 mb-xl-0 align-items-center gap-1">
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentPage === 'index.php' && ($currentDir === 'aublog' || $currentDir === 'akal-campus-connect' || $currentDir === 'htdocs')) ? 'active' : '' ?>" href="<?= url('index.php') ?>">
                            Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentDir === 'departments') ? 'active' : '' ?>" href="<?= url('departments/index.php') ?>">
                            Departments
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentDir === 'clubs' && $currentPage !== 'leaderboard.php') ? 'active' : '' ?>" href="<?= url('clubs/index.php') ?>">
                            Clubs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentDir === 'events') ? 'active' : '' ?>" href="<?= url('events/index.php') ?>">
                            Events
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentDir === 'meetings') ? 'active' : '' ?>" href="<?= url('meetings/index.php') ?>">
                            Meetings
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentDir === 'achievements') ? 'active' : '' ?>" href="<?= url('achievements/index.php') ?>">
                            Achievements
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentPage === 'leaderboard.php') ? 'active' : '' ?>" href="<?= url('clubs/leaderboard.php') ?>">
                            Leaderboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentDir === 'gallery') ? 'active' : '' ?>" href="<?= url('gallery/index.php') ?>">
                            Gallery
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentDir === 'announcements') ? 'active' : '' ?>" href="<?= url('announcements/index.php') ?>">
                            Notices
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentPage === 'contact.php') ? 'active' : '' ?>" href="<?= url('contact.php') ?>">
                            Contact
                        </a>
                    </li>
                </ul>

                <!-- Right Actions: Search + User / Portal Button -->
                <div class="d-flex align-items-center gap-2 mt-3 mt-xl-0">
                    <!-- Search Button -->
                    <a href="<?= url('search.php') ?>" class="btn-nav-icon" title="Search Departments, Clubs & Events">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </a>

                    <?php if (is_logged_in()): ?>
                        <?php 
                            $role = current_user_role();
                            $dashboardUrl = match($role) {
                                'admin' => url('admin/index.php'),
                                'president' => url('president/index.php'),
                                default => url('student/index.php')
                            };
                            $roleBadgeClass = match($role) {
                                'admin' => 'bg-danger',
                                'president' => 'bg-warning text-dark',
                                default => 'bg-teal'
                            };
                        ?>
                        <?php if ($role === 'student'): ?>
                            <!-- Student Notification Bell -->
                            <a href="<?= url('student/notifications.php') ?>" class="btn-nav-icon position-relative" title="Notifications">
                                <i class="fa-regular fa-bell"></i>
                                <?php if ($unreadCount > 0): ?>
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                                        <?= $unreadCount ?>
                                    </span>
                                <?php endif; ?>
                            </a>
                        <?php endif; ?>

                        <!-- User Profile Dropdown -->
                        <div class="dropdown">
                            <button class="btn btn-light border dropdown-toggle d-flex align-items-center gap-2 py-1 px-3 rounded-pill shadow-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="<?= e(upload_url($_SESSION['user_avatar'] ?? '')) ?>" alt="Avatar" class="rounded-circle object-fit-cover" style="width: 26px; height: 26px;">
                                <div class="text-start d-none d-sm-block">
                                    <span class="fw-bold small lh-1 text-truncate" style="max-width: 100px;"><?= e($_SESSION['user_name']) ?></span>
                                    <span class="badge <?= $roleBadgeClass ?> p-0 px-1 font-monospace ms-1" style="font-size: 0.62rem;"><?= strtoupper($role) ?></span>
                                </div>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3 py-2 mt-2" style="min-width: 210px;">
                                <li class="px-3 py-2 border-bottom">
                                    <div class="fw-bold text-teal"><?= e($_SESSION['user_name']) ?></div>
                                    <div class="small text-muted"><?= e($_SESSION['user_email']) ?></div>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 fw-semibold text-teal" href="<?= $dashboardUrl ?>">
                                        <i class="fa-solid fa-gauge-high me-2 text-gold"></i> My Dashboard
                                    </a>
                                </li>
                                <?php if ($role === 'student'): ?>
                                    <li><a class="dropdown-item py-2" href="<?= url('student/my-clubs.php') ?>"><i class="fa-solid fa-users me-2 text-muted"></i> My Clubs</a></li>
                                    <li><a class="dropdown-item py-2" href="<?= url('student/my-events.php') ?>"><i class="fa-solid fa-ticket me-2 text-muted"></i> Registered Events</a></li>
                                    <li><a class="dropdown-item py-2" href="<?= url('student/certificates.php') ?>"><i class="fa-solid fa-award me-2 text-gold"></i> My Certificates</a></li>
                                    <li><a class="dropdown-item py-2" href="<?= url('student/profile.php') ?>"><i class="fa-solid fa-user-gear me-2 text-muted"></i> Profile Settings</a></li>
                                <?php elseif ($role === 'president'): ?>
                                    <li><a class="dropdown-item py-2" href="<?= url('president/my-club.php') ?>"><i class="fa-solid fa-shield-halved me-2 text-muted"></i> Manage Club</a></li>
                                    <li><a class="dropdown-item py-2" href="<?= url('president/members.php') ?>"><i class="fa-solid fa-user-check me-2 text-muted"></i> Member Requests</a></li>
                                    <li><a class="dropdown-item py-2" href="<?= url('president/events.php') ?>"><i class="fa-solid fa-calendar-plus me-2 text-muted"></i> Club Events</a></li>
                                <?php elseif ($role === 'admin'): ?>
                                    <li><a class="dropdown-item py-2" href="<?= url('admin/departments.php') ?>"><i class="fa-solid fa-sitemap me-2 text-muted"></i> Manage Departments</a></li>
                                    <li><a class="dropdown-item py-2" href="<?= url('admin/clubs.php') ?>"><i class="fa-solid fa-users-gear me-2 text-muted"></i> Manage Clubs</a></li>
                                    <li><a class="dropdown-item py-2" href="<?= url('admin/events.php') ?>"><i class="fa-solid fa-calendar-days me-2 text-muted"></i> Manage Events</a></li>
                                    <li><a class="dropdown-item py-2" href="<?= url('admin/memberships.php') ?>"><i class="fa-solid fa-user-check me-2 text-muted"></i> Club Applications</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item py-2 text-danger fw-semibold" href="<?= url('logout.php') ?>">
                                        <i class="fa-solid fa-right-from-bracket me-2"></i> Sign Out
                                    </a>
                                </li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <!-- Login / Register Buttons -->
                        <a href="<?= url('login.php') ?>" class="btn btn-outline-akal btn-sm px-3 py-1.5 fw-semibold">
                            Sign In
                        </a>
                        <a href="<?= url('register.php') ?>" class="btn btn-gold btn-sm px-3 py-1.5 fw-bold shadow-sm">
                            <i class="fa-solid fa-user-graduate me-1"></i> Student Portal
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- auts.ac.in Slim Bulletin Notice Strip (Clean Light University Style) -->
    <?php
    $headerTicker = db_fetch_all("SELECT id, title, category FROM announcements WHERE status = 'published' ORDER BY is_pinned DESC, published_date DESC LIMIT 5");
    ?>
    <?php if (!empty($headerTicker)): ?>
    <div class="auts-ticker-bar no-print py-1.5 bg-light border-bottom">
        <div class="container">
            <div class="d-flex align-items-center gap-3">
                <span class="ticker-badge flex-shrink-0">
                    <i class="fa-solid fa-bullhorn text-teal me-1"></i> Notices
                </span>
                <div class="overflow-hidden flex-grow-1 text-truncate">
                    <div class="d-inline-flex align-items-center gap-3 text-truncate">
                        <?php foreach ($headerTicker as $ht): ?>
                            <a href="<?= url('announcements/index.php') ?>" class="text-dark text-decoration-none small text-truncate fw-medium">
                                <span class="badge bg-teal-subtle text-teal p-0 px-1 font-monospace me-1" style="font-size: 0.7rem;"><?= e($ht['category']) ?></span>
                                <?= e($ht['title']) ?>
                            </a>
                            <span class="text-muted opacity-50">&bull;</span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <a href="<?= url('announcements/index.php') ?>" class="small text-teal fw-bold text-nowrap d-none d-md-inline text-decoration-none">
                    View All &rarr;
                </a>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Global Flash Notification Container -->
    <div class="container no-print mt-2">
        <?php render_flash(); ?>
    </div>
