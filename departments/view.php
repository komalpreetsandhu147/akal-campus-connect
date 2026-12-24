<?php
/**
 * AKAL CAMPUS CONNECT - Individual Department Detail Page
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

$id = (int)($_GET['id'] ?? 0);
$slug = trim($_GET['slug'] ?? '');

if ($id > 0) {
    $department = db_fetch("SELECT * FROM departments WHERE id = ?", [$id]);
} elseif (!empty($slug)) {
    $department = db_fetch("SELECT * FROM departments WHERE slug = ?", [$slug]);
} else {
    redirect('departments/index.php');
}

if (!$department) {
    set_flash('danger', 'Department not found.');
    redirect('departments/index.php');
}

$deptId = $department['id'];
$pageTitle = e($department['name']) . ' - AKAL CAMPUS CONNECT';

// Fetch Faculty members for this department
$facultyList = db_fetch_all("SELECT * FROM faculty WHERE department_id = ? ORDER BY id ASC", [$deptId]);

// Fetch Clubs belonging to this department
$clubs = db_fetch_all("SELECT c.*, 
                       (SELECT COUNT(*) FROM club_members cm WHERE cm.club_id = c.id) AS member_count 
                       FROM clubs c 
                       WHERE c.department_id = ? AND c.status = 'active' 
                       ORDER BY c.points DESC", [$deptId]);

// Fetch Upcoming Events
$upcomingEvents = db_fetch_all("SELECT e.*, c.name AS club_name 
                                FROM events e 
                                LEFT JOIN clubs c ON e.club_id = c.id 
                                WHERE e.department_id = ? AND e.status = 'upcoming' 
                                ORDER BY e.event_date ASC", [$deptId]);

// Fetch Previous Events
$previousEvents = db_fetch_all("SELECT e.*, c.name AS club_name 
                                FROM events e 
                                LEFT JOIN clubs c ON e.club_id = c.id 
                                WHERE e.department_id = ? AND e.status = 'completed' 
                                ORDER BY e.event_date DESC LIMIT 6", [$deptId]);

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Department Hero Banner -->
<section class="position-relative text-white py-5" style="background: linear-gradient(135deg, rgba(7, 19, 38, 0.94) 0%, rgba(15, 43, 92, 0.9) 100%), url('<?= e(upload_url($department['image'])) ?>') center/cover no-repeat;">
    <div class="container py-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb text-light mb-0" style="font-size: 0.85rem;">
                        <li class="breadcrumb-item"><a href="<?= url('index.php') ?>" class="text-light text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?= url('departments/index.php') ?>" class="text-light text-decoration-none">Departments</a></li>
                        <li class="breadcrumb-item active text-warning" aria-current="page"><?= e($department['code']) ?></li>
                    </ol>
                </nav>
                <span class="badge bg-gold text-dark fw-bold px-3 py-1.5 mb-2 text-uppercase"><?= e($department['code']) ?> DEPARTMENT</span>
                <h1 class="display-4 fw-extrabold mb-3 text-white"><?= e($department['name']) ?></h1>
                <p class="lead text-light opacity-90 mb-4" style="max-width: 680px; font-size: 1.1rem;">
                    <?= e($department['introduction']) ?>
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#clubs-section" class="btn btn-gold px-4 py-2">
                        <i class="fa-solid fa-users me-2"></i> Department Clubs (<?= count($clubs) ?>)
                    </a>
                    <a href="#events-section" class="btn btn-outline-light px-4 py-2">
                        <i class="fa-solid fa-calendar-days me-2"></i> Events &amp; Activities
                    </a>
                    <a href="#contact-section" class="btn btn-link text-white text-decoration-none">
                        <i class="fa-solid fa-envelope me-1 text-warning"></i> Contact HOD &rarr;
                    </a>
                </div>
            </div>

            <!-- HOD Spotlight Card on Banner -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white text-navy p-3 p-xl-4 text-center">
                    <img src="<?= e(upload_url($department['hod_photo'])) ?>" alt="<?= e($department['hod_name']) ?>" class="rounded-circle mx-auto object-fit-cover shadow-sm mb-3 border border-4 border-warning" style="width: 110px; height: 110px;">
                    <h5 class="fw-bold mb-1 text-navy"><?= e($department['hod_name']) ?></h5>
                    <span class="badge bg-royal-light text-royal mb-2 align-self-center">Head of Department (HOD)</span>
                    <p class="text-muted small mb-3" style="font-size: 0.82rem; line-height: 1.5;">
                        <?= e($department['hod_profile']) ?>
                    </p>
                    <div class="border-top pt-2 small text-secondary">
                        <i class="fa-solid fa-location-dot text-gold me-1"></i> <?= e($department['office_location']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Content Tabs & Sections -->
<div class="py-5 bg-soft">
    <div class="container">
        <div class="row g-4">
            <!-- Left Main Column -->
            <div class="col-lg-8">
                <!-- Vision & Mission -->
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-4 bg-white">
                    <h3 class="fw-bold text-navy mb-4 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-compass text-royal"></i> Vision &amp; Mission
                    </h3>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="p-3.5 rounded-3 bg-light border-start border-4 border-primary h-100">
                                <h5 class="fw-bold text-navy mb-2"><i class="fa-solid fa-eye text-primary me-2"></i>Department Vision</h5>
                                <p class="text-secondary small mb-0 leading-relaxed"><?= nl2br(e($department['vision'])) ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3.5 rounded-3 bg-light border-start border-4 border-warning h-100">
                                <h5 class="fw-bold text-navy mb-2"><i class="fa-solid fa-bullseye text-warning me-2"></i>Department Mission</h5>
                                <p class="text-secondary small mb-0 leading-relaxed"><?= nl2br(e($department['mission'])) ?></p>
                            </div>
                        </div>
                    </div>

                    <?php if (!empty($department['achievements'])): ?>
                        <div class="mt-4 pt-4 border-top">
                            <h5 class="fw-bold text-navy mb-3"><i class="fa-solid fa-trophy text-gold me-2"></i>Department Honors &amp; Achievements</h5>
                            <div class="p-3 rounded-3 bg-warning bg-opacity-10 border border-warning border-opacity-25 small text-secondary">
                                <?= nl2br(e($department['achievements'])) ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Department Clubs Section -->
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-4 bg-white" id="clubs-section">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="fw-bold text-navy mb-0 d-flex align-items-center gap-2">
                            <i class="fa-solid fa-users text-royal"></i> Department Clubs &amp; Societies (<?= count($clubs) ?>)
                        </h3>
                    </div>

                    <?php if (!empty($clubs)): ?>
                        <div class="row g-4">
                            <?php foreach ($clubs as $c): ?>
                                <div class="col-md-6">
                                    <div class="akal-card">
                                        <div class="akal-card-img-wrapper" style="height: 140px;">
                                            <img src="<?= e(upload_url($c['banner'] ?? $c['logo'])) ?>" alt="<?= e($c['name']) ?>">
                                            <span class="category-tag"><?= e($c['category']) ?></span>
                                            <span class="points-pill position-absolute" style="bottom: 10px; right: 10px;">
                                                <i class="fa-solid fa-star"></i> <?= $c['points'] ?> pts
                                            </span>
                                        </div>
                                        <div class="card-body p-3 d-flex flex-column">
                                            <h6 class="fw-bold text-navy mb-1">
                                                <a href="<?= url('clubs/view.php?id=' . $c['id']) ?>" class="text-navy text-decoration-none hover-royal">
                                                    <?= e($c['name']) ?>
                                                </a>
                                            </h6>
                                            <p class="text-muted small mb-3 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; font-size: 0.8rem;">
                                                <?= e($c['introduction']) ?>
                                            </p>
                                            <div class="small text-muted mb-3">
                                                <div><i class="fa-solid fa-user-tie text-royal me-1"></i> Pres: <?= e($c['president_name']) ?></div>
                                                <div><i class="fa-solid fa-user-group text-sky me-1"></i> <?= $c['member_count'] ?> Active Members</div>
                                            </div>
                                            <div class="d-flex gap-2">
                                                <a href="<?= url('clubs/view.php?id=' . $c['id']) ?>" class="btn btn-sm btn-outline-akal w-50">Profile</a>
                                                <a href="<?= url('clubs/view.php?id=' . $c['id']) ?>#join-section" class="btn btn-sm btn-akal w-50">Join Club</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted mb-0">No active clubs registered under this department yet.</p>
                    <?php endif; ?>
                </div>

                <!-- Events Section: Upcoming & Previous -->
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-4 bg-white" id="events-section">
                    <h3 class="fw-bold text-navy mb-4 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-calendar-days text-royal"></i> Department Activities &amp; Events
                    </h3>

                    <!-- Upcoming Events -->
                    <h5 class="fw-bold text-navy mb-3"><i class="fa-solid fa-clock text-sky me-2"></i>Upcoming Events</h5>
                    <?php if (!empty($upcomingEvents)): ?>
                        <div class="row g-3 mb-4">
                            <?php foreach ($upcomingEvents as $ev): ?>
                                <div class="col-12">
                                    <div class="p-3 rounded-3 border d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 hover-shadow transition">
                                        <div>
                                            <span class="badge bg-sky-light text-sky mb-1"><?= e($ev['category']) ?></span>
                                            <h6 class="fw-bold text-navy mb-1">
                                                <a href="<?= url('events/view.php?id=' . $ev['id']) ?>" class="text-navy text-decoration-none hover-royal">
                                                    <?= e($ev['title']) ?>
                                                </a>
                                            </h6>
                                            <div class="small text-muted">
                                                <i class="fa-regular fa-calendar text-gold me-1"></i> <?= format_date($ev['event_date']) ?> (<?= format_time($ev['start_time']) ?>) &bull; <?= e($ev['venue']) ?>
                                            </div>
                                        </div>
                                        <a href="<?= url('events/view.php?id=' . $ev['id']) ?>" class="btn btn-sm btn-akal flex-shrink-0">
                                            Register Seat &rarr;
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted small mb-4">No upcoming events currently scheduled for this department.</p>
                    <?php endif; ?>

                    <!-- Completed Activities -->
                    <h5 class="fw-bold text-navy mb-3 pt-3 border-top"><i class="fa-solid fa-circle-check text-success me-2"></i>Previous Department Activities</h5>
                    <?php if (!empty($previousEvents)): ?>
                        <div class="row g-3">
                            <?php foreach ($previousEvents as $pev): ?>
                                <div class="col-md-6">
                                    <div class="p-3 rounded-3 border h-100 d-flex flex-column">
                                        <span class="badge bg-secondary mb-1 align-self-start" style="font-size: 0.7rem;"><?= e($pev['category']) ?></span>
                                        <h6 class="fw-bold text-navy mb-1 line-clamp-1">
                                            <a href="<?= url('events/view.php?id=' . $pev['id']) ?>" class="text-navy text-decoration-none hover-royal">
                                                <?= e($pev['title']) ?>
                                            </a>
                                        </h6>
                                        <div class="small text-muted mb-2"><?= format_date($pev['event_date']) ?></div>
                                        <a href="<?= url('events/view.php?id=' . $pev['id']) ?>" class="small text-royal fw-bold text-decoration-none mt-auto">
                                            Read Event Report &rarr;
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted small mb-0">No past activity records found.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right Sidebar: Faculty & Contact Info -->
            <div class="col-lg-4">
                <!-- Faculty Coordinators -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                    <h5 class="fw-bold text-navy mb-3 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-chalkboard-user text-royal"></i> Faculty Members
                    </h5>

                    <?php if (!empty($facultyList)): ?>
                        <div class="d-grid gap-3">
                            <?php foreach ($facultyList as $fac): ?>
                                <div class="d-flex align-items-center gap-3 p-2 rounded-3 bg-light border">
                                    <img src="<?= e(upload_url($fac['photo'])) ?>" alt="<?= e($fac['name']) ?>" class="rounded-circle object-fit-cover" style="width: 48px; height: 48px;">
                                    <div class="flex-grow-1 min-w-0">
                                        <h6 class="fw-bold mb-0 text-truncate text-navy" style="font-size: 0.88rem;"><?= e($fac['name']) ?></h6>
                                        <div class="small text-muted text-truncate" style="font-size: 0.75rem;"><?= e($fac['designation']) ?></div>
                                        <div class="small text-secondary text-truncate" style="font-size: 0.72rem;"><?= e($fac['qualification']) ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted small mb-0">Faculty coordinator details: <?= e($department['faculty_coordinators']) ?></p>
                    <?php endif; ?>
                </div>

                <!-- Contact & Office Details -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-navy text-white mb-4" id="contact-section">
                    <h5 class="fw-bold text-white mb-3 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-address-card text-gold"></i> Department Office
                    </h5>
                    <ul class="list-unstyled small mb-0">
                        <li class="d-flex align-items-start gap-2 mb-3">
                            <i class="fa-solid fa-location-dot text-gold mt-1"></i>
                            <div>
                                <strong>Location:</strong><br>
                                <span class="text-light opacity-75"><?= e($department['office_location']) ?></span>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-2 mb-3">
                            <i class="fa-solid fa-envelope text-gold mt-1"></i>
                            <div>
                                <strong>Email:</strong><br>
                                <a href="mailto:<?= e($department['contact_email']) ?>" class="text-light opacity-75 text-decoration-none"><?= e($department['contact_email']) ?></a>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-2 mb-3">
                            <i class="fa-solid fa-phone text-gold mt-1"></i>
                            <div>
                                <strong>Phone:</strong><br>
                                <a href="tel:<?= e($department['contact_phone']) ?>" class="text-light opacity-75 text-decoration-none"><?= e($department['contact_phone']) ?></a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
