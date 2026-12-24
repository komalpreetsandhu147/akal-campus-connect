<?php
/**
 * AKAL CAMPUS CONNECT - University Homepage
 * Akal University, Talwandi Sabo, Punjab, India
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

$pageTitle = 'Home - AKAL CAMPUS CONNECT | Akal University';

// Fetch Live Statistics
$totalDepartments = db_count("SELECT COUNT(*) FROM departments");
$totalClubs = db_count("SELECT COUNT(*) FROM clubs WHERE status = 'active'");
$totalStudents = db_count("SELECT COUNT(*) FROM users WHERE role = 'student'");
$totalEventsConducted = db_count("SELECT COUNT(*) FROM events WHERE status = 'completed'");

// Fetch Upcoming Events (Limit 3)
$upcomingEvents = db_fetch_all("SELECT e.*, d.name AS department_name, c.name AS club_name 
                                FROM events e 
                                JOIN departments d ON e.department_id = d.id 
                                LEFT JOIN clubs c ON e.club_id = c.id 
                                WHERE e.status = 'upcoming' 
                                ORDER BY e.event_date ASC LIMIT 3");

// Fetch Completed Events (Limit 3)
$completedEvents = db_fetch_all("SELECT e.*, d.name AS department_name, c.name AS club_name 
                                 FROM events e 
                                 JOIN departments d ON e.department_id = d.id 
                                 LEFT JOIN clubs c ON e.club_id = c.id 
                                 WHERE e.status = 'completed' 
                                 ORDER BY e.event_date DESC LIMIT 3");

// Fetch Top Performing Clubs for Leaderboard highlight (Top 3)
$topClubs = db_fetch_all("SELECT c.*, d.name AS department_name, 
                          (SELECT COUNT(*) FROM club_members cm WHERE cm.club_id = c.id) AS member_count,
                          (SELECT COUNT(*) FROM events ev WHERE ev.club_id = c.id) AS event_count
                          FROM clubs c 
                          JOIN departments d ON c.department_id = d.id 
                          WHERE c.status = 'active' 
                          ORDER BY c.points DESC LIMIT 3");

// Fetch Featured Clubs (Limit 4)
$featuredClubs = db_fetch_all("SELECT c.*, d.name AS department_name, d.code AS dept_code
                               FROM clubs c 
                               JOIN departments d ON c.department_id = d.id 
                               WHERE c.status = 'active' 
                               ORDER BY c.id ASC LIMIT 4");

// Fetch Recent Announcements (Pinned first, then recent)
$announcements = db_fetch_all("SELECT * FROM announcements 
                               WHERE status = 'published' 
                               ORDER BY is_pinned DESC, published_date DESC LIMIT 4");

// Fetch Recent Achievements (Limit 3)
$achievements = db_fetch_all("SELECT a.*, d.name AS department_name, c.name AS club_name 
                              FROM achievements a 
                              LEFT JOIN departments d ON a.department_id = d.id 
                              LEFT JOIN clubs c ON a.club_id = c.id 
                              ORDER BY a.achievement_date DESC LIMIT 3");

// Fetch Testimonials / Feedback (Limit 3)
$testimonials = db_fetch_all("SELECT f.*, c.name AS club_name, u.avatar 
                              FROM club_feedback f 
                              JOIN clubs c ON f.club_id = c.id 
                              LEFT JOIN users u ON f.user_id = u.id 
                              ORDER BY f.id DESC LIMIT 3");

require_once __DIR__ . '/includes/header.php';
?>

<!-- HERO SECTION -->
<section class="hero-gradient py-5 py-lg-6 position-relative">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="hero-badge mb-3">
                    <i class="fa-solid fa-graduation-cap me-2 text-coral"></i> Guru Ki Kashi &bull; Official Student Life &amp; Club Portal
                </div>
                <h1 class="display-4 fw-extrabold text-white mb-3" style="letter-spacing: -1px; line-height: 1.15;">
                    Welcome to Akal University, <br>
                    <span class="text-coral">Campus Connect</span> Ecosystem
                </h1>
                <p class="lead text-light opacity-90 mb-4" style="max-width: 600px; font-size: 1.1rem; line-height: 1.6;">
                    Explore academic departments, join vibrant student societies, participate in national competitions, access verified event reports, and celebrate student excellence at Akal University (<a href="https://auts.ac.in" target="_blank" class="text-coral text-decoration-none fw-semibold">auts.ac.in</a>).
                </p>

                <!-- Hero Search Bar -->
                <div class="card p-2 bg-white rounded-4 shadow-lg border-0 mb-4" style="max-width: 580px;">
                    <form action="<?= url('search.php') ?>" method="GET" class="d-flex align-items-center">
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-0 text-muted ps-3">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </span>
                            <input type="text" name="q" class="form-control border-0 shadow-none ps-2" placeholder="Search departments, clubs, technical events..." required>
                            <button type="submit" class="btn btn-coral rounded-3 px-4 py-2.5">
                                Search
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Quick Action Buttons -->
                <div class="d-flex flex-wrap align-items-center gap-3">
                    <a href="<?= url('clubs/index.php') ?>" class="btn btn-coral px-4 py-2.5">
                        <i class="fa-solid fa-users me-2"></i> Explore All Clubs
                    </a>
                    <a href="<?= url('events/index.php') ?>" class="btn btn-outline-light px-4 py-2.5">
                        <i class="fa-solid fa-calendar-check me-2"></i> Upcoming Events
                    </a>
                    <a href="<?= url('clubs/leaderboard.php') ?>" class="btn btn-link text-white text-decoration-none fw-semibold">
                        <i class="fa-solid fa-trophy text-coral me-1"></i> View Leaderboard &rarr;
                    </a>
                </div>
            </div>

            <!-- Hero Visual Card / Floating Badges -->
            <div class="col-lg-5 d-none d-lg-block">
                <div class="position-relative">
                    <div class="card border-0 shadow-2xl rounded-4 overflow-hidden" style="border: 3px solid rgba(231,165,3,0.4);">
                        <img src="https://auts.ac.in/wp-content/uploads/2023/06/webpage-auts-aboutus-3jun23.png" alt="Akal University Talwandi Sabo" class="img-fluid object-fit-cover" style="height: 380px; background: #ffffff;">
                        <div class="card-img-overlay d-flex flex-column justify-content-end p-4" style="background: linear-gradient(180deg, transparent 40%, rgba(18,88,117,0.95) 100%);">
                            <div class="badge bg-gold text-dark fw-bold mb-2 align-self-start">The First Choice Of Toppers</div>
                            <h4 class="text-white fw-bold mb-1">Akal University Campus Life</h4>
                            <p class="text-white text-opacity-75 small mb-0">Nurturing ethical character alongside scientific &amp; technological mastery.</p>
                        </div>
                    </div>

                    <!-- Floating Badge 1 -->
                    <div class="position-absolute bg-white p-3 rounded-4 shadow-lg d-flex align-items-center gap-3 border" style="bottom: -25px; left: -25px; max-width: 270px; border-left: 4px solid var(--auts-gold) !important;">
                        <div class="bg-primary bg-opacity-10 text-teal p-2.5 rounded-3 fs-4">
                            <i class="fa-solid fa-award"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-teal small">UGC Recognized</div>
                            <div class="text-muted" style="font-size: 0.75rem;">Established by The Kalgidhar Trust</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- LIVE STATS COUNTER BAR -->
<section class="py-4 bg-white border-bottom position-relative" style="margin-top: -20px; z-index: 20;">
    <div class="container">
        <div class="row g-3">
            <div class="col-6 col-lg-3">
                <div class="stat-box d-flex align-items-center gap-3">
                    <div class="stat-icon bg-royal text-white">
                        <i class="fa-solid fa-sitemap"></i>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-extrabold text-navy"><?= $totalDepartments ?></h3>
                        <span class="text-muted small fw-semibold">Academic Departments</span>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-box d-flex align-items-center gap-3">
                    <div class="stat-icon bg-gold text-white">
                        <i class="fa-solid fa-users-gear"></i>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-extrabold text-navy"><?= $totalClubs ?></h3>
                        <span class="text-muted small fw-semibold">Active Student Clubs</span>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-box d-flex align-items-center gap-3">
                    <div class="stat-icon bg-sky text-white">
                        <i class="fa-solid fa-user-graduate"></i>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-extrabold text-navy"><?= $totalStudents > 0 ? $totalStudents : '2,400+' ?></h3>
                        <span class="text-muted small fw-semibold">Registered Students</span>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-box d-flex align-items-center gap-3">
                    <div class="stat-icon bg-success text-white">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-extrabold text-navy"><?= $totalEventsConducted > 0 ? $totalEventsConducted : '48+' ?></h3>
                        <span class="text-muted small fw-semibold">Events Conducted</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- auts.ac.in CAMPUS CONNECT PILLARS (service-details-two) -->
<section class="py-5 bg-soft">
    <div class="container py-2">
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="auts-feature-box">
                    <div class="auts-feature-icon">
                        <i class="fa-solid fa-building-columns"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Academic Departments</h5>
                    <p class="text-secondary small mb-3">Explore university faculties, research laboratories, HOD profiles, and program curriculums.</p>
                    <a href="<?= url('departments/index.php') ?>" class="text-coral fw-bold small text-decoration-none">
                        View Departments &rarr;
                    </a>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="auts-feature-box">
                    <div class="auts-feature-icon">
                        <i class="fa-solid fa-users-viewfinder"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Student Societies &amp; Clubs</h5>
                    <p class="text-secondary small mb-3">Join technical coding clubs, literary forums, cultural wings, and environmental initiatives.</p>
                    <a href="<?= url('clubs/index.php') ?>" class="text-coral fw-bold small text-decoration-none">
                        Explore Clubs &rarr;
                    </a>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="auts-feature-box">
                    <div class="auts-feature-icon">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Seminars &amp; Hackathons</h5>
                    <p class="text-secondary small mb-3">Participate in university events, reserve tickets online, and download post-event activity reports.</p>
                    <a href="<?= url('events/index.php') ?>" class="text-coral fw-bold small text-decoration-none">
                        Check Events &rarr;
                    </a>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="auts-feature-box">
                    <div class="auts-feature-icon">
                        <i class="fa-solid fa-trophy"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Hall of Fame &amp; Awards</h5>
                    <p class="text-secondary small mb-3">Celebrate student triumphs, competition winners, club rankings, and verifiable certificates.</p>
                    <a href="<?= url('achievements/index.php') ?>" class="text-coral fw-bold small text-decoration-none">
                        View Achievements &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- UPCOMING EVENTS SECTION -->
<section class="py-5 bg-white">
    <div class="container py-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
            <div class="section-header mb-md-0">
                <span class="section-subtitle"><i class="fa-solid fa-sparkles"></i> Mark Your Calendar</span>
                <h2 class="display-6 fw-bold text-navy mb-1">Upcoming Events &amp; Hackathons</h2>
                <p class="text-muted mb-0">Join workshops, technical symposiums, and cultural festivals hosted by university clubs.</p>
            </div>
            <a href="<?= url('events/index.php?filter=upcoming') ?>" class="btn btn-outline-akal">
                View All Events <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php if (!empty($upcomingEvents)): ?>
                <?php foreach ($upcomingEvents as $event): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="akal-card">
                            <div class="akal-card-img-wrapper position-relative">
                                <img src="<?= e(upload_url($event['poster'])) ?>" alt="<?= e($event['title']) ?>">
                                <div class="event-date-badge position-absolute" style="top: 12px; left: 12px; z-index: 2;">
                                    <span class="event-date-month"><?= date('M', strtotime($event['event_date'])) ?></span>
                                    <span class="fs-4 fw-bold text-white lh-1 py-1"><?= date('d', strtotime($event['event_date'])) ?></span>
                                </div>
                                <span class="category-tag" style="left: auto; right: 12px; top: 12px;"><i class="fa-solid fa-tag me-1 text-gold"></i> <?= e($event['category']) ?></span>
                                <span class="badge-status badge-upcoming position-absolute" style="bottom: 12px; right: 12px;">Upcoming</span>
                            </div>
                            <div class="card-body p-4 d-flex flex-column">
                                <div class="d-flex align-items-center gap-2 text-royal small fw-semibold mb-2">
                                    <i class="fa-regular fa-calendar-days"></i>
                                    <span><?= format_date($event['event_date']) ?> &bull; <?= format_time($event['start_time']) ?></span>
                                </div>
                                <h5 class="card-title fw-bold text-navy mb-2 line-clamp-2">
                                    <a href="<?= url('events/view.php?id=' . $event['id']) ?>" class="text-navy text-decoration-none hover-royal">
                                        <?= e($event['title']) ?>
                                    </a>
                                </h5>
                                <p class="text-muted small mb-3 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    <?= e(strip_tags($event['description'])) ?>
                                </p>
                                <div class="border-top pt-3 mt-auto">
                                    <div class="d-flex justify-content-between align-items-center small text-muted mb-3">
                                        <span><i class="fa-solid fa-location-dot me-1 text-gold"></i> <?= e($event['venue']) ?></span>
                                        <span><i class="fa-solid fa-users me-1 text-sky"></i> <?= $event['registered_count'] ?>/<?= $event['max_participants'] ?> seats</span>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <a href="<?= url('events/view.php?id=' . $event['id']) ?>" class="btn btn-akal w-100 py-2">
                                            Register / Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted">No upcoming events scheduled at the moment. Check back soon!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- TOP PERFORMING CLUBS (PODIUM / LEADERBOARD TEASER) -->
<section class="py-5 bg-soft border-top border-bottom">
    <div class="container py-3">
        <div class="text-center max-w-700 mx-auto mb-5">
            <span class="section-subtitle justify-content-center"><i class="fa-solid fa-trophy text-gold"></i> Merit &amp; Activity Tracking</span>
            <h2 class="display-6 fw-bold text-navy mb-2">Club Hall of Fame &amp; Rankings</h2>
            <p class="text-muted">Rankings are objectively calculated based on verified events organized, student participation turnout, workshop completions, and competitive trophies won.</p>
        </div>

        <!-- Top 3 Podium Cards -->
        <?php if (count($topClubs) >= 3): ?>
        <div class="row g-4 justify-content-center align-items-end mb-4">
            <!-- Rank 2 -->
            <div class="col-lg-4 col-md-6 order-2 order-lg-1">
                <div class="trophy-card rank-2">
                    <div class="trophy-icon-glow">
                        <i class="fa-solid fa-medal"></i>
                    </div>
                    <span class="badge bg-secondary mb-2 px-3 py-1 text-uppercase fw-bold">Rank #2 &bull; Silver</span>
                    <h4 class="fw-bold text-navy mb-1"><?= e($topClubs[1]['name']) ?></h4>
                    <p class="text-muted small mb-3"><?= e($topClubs[1]['department_name']) ?></p>
                    <div class="points-pill mb-3">
                        <i class="fa-solid fa-star"></i> <?= $topClubs[1]['points'] ?> Activity Points
                    </div>
                    <div class="d-flex justify-content-center gap-3 small text-muted border-top pt-3 mb-3">
                        <span><strong><?= $topClubs[1]['member_count'] ?></strong> Members</span>
                        <span>&bull;</span>
                        <span><strong><?= $topClubs[1]['event_count'] ?></strong> Events</span>
                    </div>
                    <a href="<?= url('clubs/view.php?id=' . $topClubs[1]['id']) ?>" class="btn btn-outline-akal w-100 py-2">
                        View Club Profile
                    </a>
                </div>
            </div>

            <!-- Rank 1 (Gold Winner) -->
            <div class="col-lg-4 col-md-6 order-1 order-lg-2">
                <div class="trophy-card rank-1">
                    <div class="position-absolute top-0 end-0 m-3">
                        <span class="badge bg-warning text-dark fw-bold px-2.5 py-1.5"><i class="fa-solid fa-crown me-1"></i> Defending Champion</span>
                    </div>
                    <div class="trophy-icon-glow">
                        <i class="fa-solid fa-trophy"></i>
                    </div>
                    <span class="badge bg-warning text-dark mb-2 px-3 py-1.5 text-uppercase fw-extrabold" style="letter-spacing: 1px;">Rank #1 &bull; Gold Trophy</span>
                    <h3 class="fw-extrabold text-navy mb-1"><?= e($topClubs[0]['name']) ?></h3>
                    <p class="text-muted small mb-3"><?= e($topClubs[0]['department_name']) ?></p>
                    <div class="points-pill mb-3 fs-6 py-1.5 px-3">
                        <i class="fa-solid fa-star"></i> <?= $topClubs[0]['points'] ?> Activity Points
                    </div>
                    <div class="d-flex justify-content-center gap-4 text-muted border-top pt-3 mb-3">
                        <span><strong><?= $topClubs[0]['member_count'] ?></strong> Members</span>
                        <span>&bull;</span>
                        <span><strong><?= $topClubs[0]['event_count'] ?></strong> Events</span>
                    </div>
                    <a href="<?= url('clubs/view.php?id=' . $topClubs[0]['id']) ?>" class="btn btn-gold w-100 py-2.5">
                        <i class="fa-solid fa-crown me-1"></i> Visit Top Club
                    </a>
                </div>
            </div>

            <!-- Rank 3 -->
            <div class="col-lg-4 col-md-6 order-3 order-lg-3">
                <div class="trophy-card rank-3">
                    <div class="trophy-icon-glow">
                        <i class="fa-solid fa-award"></i>
                    </div>
                    <span class="badge mb-2 px-3 py-1 text-uppercase fw-bold" style="background: #ffedd5; color: #ea580c;">Rank #3 &bull; Bronze</span>
                    <h4 class="fw-bold text-navy mb-1"><?= e($topClubs[2]['name']) ?></h4>
                    <p class="text-muted small mb-3"><?= e($topClubs[2]['department_name']) ?></p>
                    <div class="points-pill mb-3">
                        <i class="fa-solid fa-star"></i> <?= $topClubs[2]['points'] ?> Activity Points
                    </div>
                    <div class="d-flex justify-content-center gap-3 small text-muted border-top pt-3 mb-3">
                        <span><strong><?= $topClubs[2]['member_count'] ?></strong> Members</span>
                        <span>&bull;</span>
                        <span><strong><?= $topClubs[2]['event_count'] ?></strong> Events</span>
                    </div>
                    <a href="<?= url('clubs/view.php?id=' . $topClubs[2]['id']) ?>" class="btn btn-outline-akal w-100 py-2">
                        View Club Profile
                    </a>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="text-center mt-4">
            <a href="<?= url('clubs/leaderboard.php') ?>" class="btn btn-akal px-4 py-2.5">
                <i class="fa-solid fa-chart-simple me-2"></i> View Full University Leaderboard &amp; Points Matrix
            </a>
        </div>
    </div>
</section>

<!-- FEATURED CLUBS DIRECTORY -->
<section class="py-5 bg-white">
    <div class="container py-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
            <div class="section-header mb-md-0">
                <span class="section-subtitle"><i class="fa-solid fa-users"></i> Department-Wise Societies</span>
                <h2 class="display-6 fw-bold text-navy mb-1">Featured Campus Clubs</h2>
                <p class="text-muted mb-0">Join a community of like-minded peers, build hands-on projects, and gain leadership skills.</p>
            </div>
            <a href="<?= url('clubs/index.php') ?>" class="btn btn-outline-akal">
                Browse All Clubs <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php foreach ($featuredClubs as $club): ?>
                <div class="col-lg-3 col-md-6">
                    <div class="akal-card">
                        <div class="akal-card-img-wrapper" style="height: 160px;">
                            <img src="<?= e(upload_url($club['banner'] ?? $club['logo'])) ?>" alt="<?= e($club['name']) ?>">
                            <span class="category-tag"><?= e($club['category']) ?></span>
                            <span class="points-pill position-absolute" style="bottom: 10px; right: 10px;">
                                <i class="fa-solid fa-star"></i> <?= $club['points'] ?> pts
                            </span>
                        </div>
                        <div class="card-body p-3 d-flex flex-column">
                            <span class="badge bg-light text-muted border align-self-start mb-2" style="font-size: 0.7rem;">
                                <?= e($club['dept_code']) ?> &bull; <?= e($club['department_name']) ?>
                            </span>
                            <h6 class="fw-bold text-navy mb-2 line-clamp-1">
                                <a href="<?= url('clubs/view.php?id=' . $club['id']) ?>" class="text-navy text-decoration-none hover-royal">
                                    <?= e($club['name']) ?>
                                </a>
                            </h6>
                            <p class="text-muted small mb-3 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; font-size: 0.8rem;">
                                <?= e($club['introduction']) ?>
                            </p>
                            <div class="small text-muted mb-3">
                                <div><i class="fa-solid fa-user-tie text-royal me-1"></i> Pres: <?= e($club['president_name']) ?></div>
                                <div><i class="fa-regular fa-clock text-gold me-1"></i> <?= e($club['meeting_schedule']) ?></div>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="<?= url('clubs/view.php?id=' . $club['id']) ?>" class="btn btn-sm btn-outline-akal w-50">
                                    View
                                </a>
                                <a href="<?= url('clubs/view.php?id=' . $club['id']) ?>#join-section" class="btn btn-sm btn-akal w-50">
                                    Join Club
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- RECENTLY COMPLETED EVENTS & OUTCOMES -->
<section class="py-5 bg-soft border-top">
    <div class="container py-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
            <div class="section-header mb-md-0">
                <span class="section-subtitle"><i class="fa-solid fa-circle-check text-success"></i> Real Impact &amp; Reports</span>
                <h2 class="display-6 fw-bold text-navy mb-1">Recently Completed Activities</h2>
                <p class="text-muted mb-0">Transparent post-event documentation, student outcomes, winner lists, and official event reports.</p>
            </div>
            <a href="<?= url('events/index.php?filter=completed') ?>" class="btn btn-outline-akal">
                View All Completed Events <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php if (!empty($completedEvents)): ?>
                <?php foreach ($completedEvents as $event): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="akal-card">
                            <div class="akal-card-img-wrapper position-relative">
                                <img src="<?= e(upload_url($event['poster'])) ?>" alt="<?= e($event['title']) ?>">
                                <div class="event-date-badge position-absolute" style="top: 12px; left: 12px; z-index: 2; background: #1e293b; border-color: #64748b;">
                                    <span class="event-date-month" style="background: #475569;"><?= date('M', strtotime($event['event_date'])) ?></span>
                                    <span class="fs-4 fw-bold text-white lh-1 py-1"><?= date('d', strtotime($event['event_date'])) ?></span>
                                </div>
                                <span class="category-tag" style="left: auto; right: 12px; top: 12px;"><?= e($event['category']) ?></span>
                                <span class="badge-status badge-completed position-absolute" style="bottom: 12px; right: 12px;">Completed</span>
                            </div>
                            <div class="card-body p-4 d-flex flex-column">
                                <div class="text-muted small mb-2">
                                    <i class="fa-regular fa-calendar-check me-1 text-success"></i> Conducted on <?= format_date($event['event_date']) ?>
                                </div>
                                <h5 class="fw-bold text-navy mb-2 line-clamp-2">
                                    <a href="<?= url('events/view.php?id=' . $event['id']) ?>" class="text-navy text-decoration-none hover-royal">
                                        <?= e($event['title']) ?>
                                    </a>
                                </h5>
                                
                                <?php if (!empty($event['winners'])): ?>
                                    <div class="p-2.5 rounded-3 bg-warning bg-opacity-10 border border-warning border-opacity-25 mb-3 small">
                                        <div class="fw-bold text-warning text-dark mb-1"><i class="fa-solid fa-trophy text-gold me-1"></i> Winners &amp; Honors:</div>
                                        <div class="text-secondary text-truncate"><?= e($event['winners']) ?></div>
                                    </div>
                                <?php endif; ?>

                                <div class="mt-auto d-flex justify-content-between align-items-center pt-3 border-top">
                                    <a href="<?= url('events/view.php?id=' . $event['id']) ?>" class="btn btn-sm btn-link text-royal p-0 fw-bold text-decoration-none">
                                        Read Event Report &rarr;
                                    </a>
                                    <a href="<?= url('events/report.php?id=' . $event['id']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary py-1 px-2.5">
                                        <i class="fa-solid fa-file-pdf text-danger me-1"></i> PDF Summary
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- RECENT UNIVERSITY ACHIEVEMENTS -->
<section class="py-5 bg-white">
    <div class="container py-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
            <div class="section-header mb-md-0">
                <span class="section-subtitle"><i class="fa-solid fa-award text-gold"></i> Hall of Fame</span>
                <h2 class="display-6 fw-bold text-navy mb-1">Recent Achievements &amp; Laurels</h2>
                <p class="text-muted mb-0">Honoring our exceptional students, clubs, and state competition victors.</p>
            </div>
            <a href="<?= url('achievements/index.php') ?>" class="btn btn-outline-akal">
                Explore All Achievements <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php foreach ($achievements as $ach): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="akal-card">
                        <div class="akal-card-img-wrapper" style="height: 180px;">
                            <img src="<?= e(upload_url($ach['image'])) ?>" alt="<?= e($ach['title']) ?>">
                            <span class="category-tag"><i class="fa-solid fa-trophy text-gold me-1"></i> <?= e($ach['award_position']) ?></span>
                        </div>
                        <div class="card-body p-4 d-flex flex-column">
                            <span class="badge bg-gold-light text-dark fw-bold align-self-start mb-2" style="font-size: 0.72rem;">
                                <?= e($ach['category']) ?> &bull; <?= format_date($ach['achievement_date']) ?>
                            </span>
                            <h5 class="fw-bold text-navy mb-2"><?= e($ach['title']) ?></h5>
                            <p class="text-muted small mb-3 flex-grow-1">
                                <?= e($ach['description']) ?>
                            </p>
                            <div class="border-top pt-3 small text-muted">
                                <div><i class="fa-solid fa-user-graduate text-royal me-1"></i> <strong>Recipient:</strong> <?= e($ach['recipient_name']) ?></div>
                                <div><i class="fa-solid fa-calendar-check text-gold me-1"></i> <strong>Event:</strong> <?= e($ach['event_name']) ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- STUDENT TESTIMONIALS & EXPERIENCES -->
<?php if (!empty($testimonials)): ?>
<section class="py-5 bg-navy text-white">
    <div class="container py-3">
        <div class="text-center max-w-700 mx-auto mb-5">
            <span class="section-subtitle justify-content-center text-warning"><i class="fa-solid fa-quote-left"></i> Voices of Akal</span>
            <h2 class="display-6 fw-bold text-white mb-2">Student Testimonials &amp; Growth</h2>
            <p class="text-light opacity-75">Hear directly from students on how participating in university clubs transformed their campus experience.</p>
        </div>

        <div class="row g-4 justify-content-center">
            <?php foreach ($testimonials as $t): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="p-4 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-10 h-100 d-flex flex-column">
                        <div class="text-warning mb-3">
                            <?php for ($i = 0; $i < $t['rating']; $i++): ?>
                                <i class="fa-solid fa-star"></i>
                            <?php endfor; ?>
                        </div>
                        <p class="text-light opacity-90 fst-italic flex-grow-1 mb-4" style="font-size: 0.95rem; line-height: 1.6;">
                            "<?= e($t['review']) ?>"
                        </p>
                        <div class="d-flex align-items-center gap-3 border-top border-white border-opacity-10 pt-3">
                            <img src="<?= e(upload_url($t['avatar'] ?? '')) ?>" alt="<?= e($t['student_name']) ?>" class="rounded-circle object-fit-cover" style="width: 44px; height: 44px;">
                            <div>
                                <h6 class="mb-0 fw-bold text-white"><?= e($t['student_name']) ?></h6>
                                <span class="small text-warning"><?= e($t['club_name']) ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- UNIVERSITY RECOGNITIONS, ACCREDITATIONS & PARTNERS (auts.ac.in Official Footing) -->
<section class="accreditation-strip">
    <div class="container">
        <div class="text-center mb-4">
            <span class="text-uppercase fw-bold text-coral small" style="letter-spacing: 1.5px;">Accreditations &amp; Institutional Recognitions</span>
            <h4 class="fw-bold text-teal mt-1 mb-0">Affiliated &amp; Recognized by Leading Bodies</h4>
        </div>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-6 g-3 align-items-center justify-content-center text-center">
            <div class="col">
                <div class="p-3 rounded-3 bg-light border h-100 d-flex flex-column align-items-center justify-content-center">
                    <i class="fa-solid fa-building-columns text-teal fs-2 mb-2"></i>
                    <strong class="text-dark small">UGC Approved</strong>
                    <span class="text-muted" style="font-size: 0.72rem;">Sec 2(f) &bull; Est. 2015</span>
                </div>
            </div>
            <div class="col">
                <div class="p-3 rounded-3 bg-light border h-100 d-flex flex-column align-items-center justify-content-center">
                    <i class="fa-solid fa-hands-praying text-coral fs-2 mb-2"></i>
                    <strong class="text-dark small">Kalgidhar Trust</strong>
                    <span class="text-muted" style="font-size: 0.72rem;">Baru Sahib Society</span>
                </div>
            </div>
            <div class="col">
                <div class="p-3 rounded-3 bg-light border h-100 d-flex flex-column align-items-center justify-content-center">
                    <i class="fa-solid fa-graduation-cap text-teal fs-2 mb-2"></i>
                    <strong class="text-dark small">AIU Member</strong>
                    <span class="text-muted" style="font-size: 0.72rem;">Assoc. of Indian Univ.</span>
                </div>
            </div>
            <div class="col">
                <div class="p-3 rounded-3 bg-light border h-100 d-flex flex-column align-items-center justify-content-center">
                    <i class="fa-solid fa-book-bookmark text-gold fs-2 mb-2"></i>
                    <strong class="text-dark small">INFLIBNET</strong>
                    <span class="text-muted" style="font-size: 0.72rem;">Digital Library Network</span>
                </div>
            </div>
            <div class="col">
                <div class="p-3 rounded-3 bg-light border h-100 d-flex flex-column align-items-center justify-content-center">
                    <i class="fa-solid fa-certificate text-teal fs-2 mb-2"></i>
                    <strong class="text-dark small">NAD / DigiLocker</strong>
                    <span class="text-muted" style="font-size: 0.72rem;">Academic Depository</span>
                </div>
            </div>
            <div class="col">
                <div class="p-3 rounded-3 bg-light border h-100 d-flex flex-column align-items-center justify-content-center">
                    <i class="fa-solid fa-globe text-coral fs-2 mb-2"></i>
                    <strong class="text-dark small">Global MoUs</strong>
                    <span class="text-muted" style="font-size: 0.72rem;">International Ties</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CALL TO ACTION FOR STUDENTS -->
<section class="py-5 bg-white">
    <div class="container py-3">
        <div class="p-4 p-md-5 rounded-4 hero-gradient text-white position-relative overflow-hidden shadow-xl">
            <div class="row align-items-center">
                <div class="col-lg-8 mb-4 mb-lg-0">
                    <h2 class="display-6 fw-bold text-white mb-2">Ready to Make Your Mark at Akal University?</h2>
                    <p class="lead text-light opacity-90 mb-0" style="font-size: 1.05rem;">
                        Join thousands of students building projects, organizing state summits, earning certified digital credentials, and leading student committees.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="d-flex flex-column flex-sm-row justify-content-lg-end gap-2">
                        <a href="<?= url('register.php') ?>" class="btn btn-gold btn-lg px-4 py-2.5">
                            <i class="fa-solid fa-user-plus me-1"></i> Register as Student
                        </a>
                        <a href="<?= url('clubs/index.php') ?>" class="btn btn-outline-light btn-lg px-4 py-2.5">
                            Browse Clubs
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
