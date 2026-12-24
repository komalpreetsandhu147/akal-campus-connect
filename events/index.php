<?php
/**
 * AKAL CAMPUS CONNECT - Campus Events Directory
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Campus Events & Workshops - AKAL CAMPUS CONNECT';

$statusFilter = trim($_GET['status'] ?? 'all');
$deptFilter = (int)($_GET['department'] ?? 0);
$catFilter = trim($_GET['category'] ?? '');

$sql = "SELECT e.*, d.name AS department_name, d.code AS dept_code, c.name AS club_name 
        FROM events e 
        JOIN departments d ON e.department_id = d.id 
        LEFT JOIN clubs c ON e.club_id = c.id 
        WHERE 1=1";

$params = [];

if ($statusFilter !== 'all' && in_array($statusFilter, ['upcoming', 'ongoing', 'completed'])) {
    $sql .= " AND e.status = ?";
    $params[] = $statusFilter;
}

if ($deptFilter > 0) {
    $sql .= " AND e.department_id = ?";
    $params[] = $deptFilter;
}

if (!empty($catFilter)) {
    $sql .= " AND e.category = ?";
    $params[] = $catFilter;
}

$sql .= " ORDER BY e.event_date " . ($statusFilter === 'completed' ? 'DESC' : 'ASC');
$events = db_fetch_all($sql, $params);

// Counts for status tabs
$countUpcoming = db_count("SELECT COUNT(*) FROM events WHERE status = 'upcoming'");
$countOngoing = db_count("SELECT COUNT(*) FROM events WHERE status = 'ongoing'");
$countCompleted = db_count("SELECT COUNT(*) FROM events WHERE status = 'completed'");

$categories = [
    'Technical events', 'Cultural events', 'Sports events', 'Workshops',
    'Seminars', 'Competitions', 'Awareness campaigns', 'Social activities', 'Guest lectures'
];
$departments = db_fetch_all("SELECT id, name, code FROM departments ORDER BY name ASC");

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Events Hero -->
<section class="hero-gradient py-5 text-white">
    <div class="container py-3">
        <div class="max-w-700">
            <span class="hero-badge mb-3"><i class="fa-solid fa-calendar-check me-2 text-warning"></i> Campus Life &amp; Innovation</span>
            <h1 class="display-5 fw-extrabold mb-2">University Events &amp; Hackathons</h1>
            <p class="lead text-light opacity-90 mb-0">
                Participate in state-level coding sprints, hands-on cloud labs, cultural heritage festivals, financial summits, and scientific stargazing nights.
            </p>
        </div>
    </div>
</section>

<!-- Filter Navigation Strip -->
<section class="py-4 bg-white border-bottom">
    <div class="container">
        <!-- Status Tabs -->
        <ul class="nav nav-pills mb-4 border-bottom pb-3 gap-2">
            <li class="nav-item">
                <a class="nav-link <?= ($statusFilter === 'all') ? 'active' : '' ?>" href="<?= url('events/index.php') ?>">
                    All Events <span class="badge bg-white text-dark ms-1"><?= $countUpcoming + $countOngoing + $countCompleted ?></span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($statusFilter === 'upcoming') ? 'active' : '' ?>" href="<?= url('events/index.php?status=upcoming') ?>">
                    <i class="fa-solid fa-clock me-1"></i> Upcoming <span class="badge bg-white text-dark ms-1"><?= $countUpcoming ?></span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($statusFilter === 'ongoing') ? 'active' : '' ?>" href="<?= url('events/index.php?status=ongoing') ?>">
                    <i class="fa-solid fa-bolt me-1"></i> Ongoing <span class="badge bg-white text-dark ms-1"><?= $countOngoing ?></span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($statusFilter === 'completed') ? 'active' : '' ?>" href="<?= url('events/index.php?status=completed') ?>">
                    <i class="fa-solid fa-circle-check me-1"></i> Completed <span class="badge bg-white text-dark ms-1"><?= $countCompleted ?></span>
                </a>
            </li>
            <li class="nav-item ms-auto">
                <a class="btn btn-sm btn-outline-akal" href="<?= url('events/calendar.php') ?>">
                    <i class="fa-regular fa-calendar-days text-coral me-1"></i> Calendar View
                </a>
            </li>
        </ul>

        <!-- Search & Filter Controls -->
        <form method="GET" action="<?= url('events/index.php') ?>" class="row align-items-center g-3">
            <?php if ($statusFilter !== 'all'): ?>
                <input type="hidden" name="status" value="<?= e($statusFilter) ?>">
            <?php endif; ?>

            <div class="col-lg-4 col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" class="form-control border-start-0 ps-1" data-filter-input=".event-card-item" placeholder="Search events by title or venue...">
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <select name="category" class="form-select" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= e($cat) ?>" <?= ($catFilter === $cat) ? 'selected' : '' ?>><?= e($cat) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-lg-3 col-md-6">
                <select name="department" class="form-select" onchange="this.form.submit()">
                    <option value="">All Departments</option>
                    <?php foreach ($departments as $d): ?>
                        <option value="<?= $d['id'] ?>" <?= ($deptFilter == $d['id']) ? 'selected' : '' ?>>
                            <?= e($d['name']) ?> (<?= e($d['code']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-lg-2 col-md-6 text-lg-end">
                <?php if ($deptFilter > 0 || !empty($catFilter) || $statusFilter !== 'all'): ?>
                    <a href="<?= url('events/index.php') ?>" class="btn btn-outline-secondary btn-sm">
                        <i class="fa-solid fa-rotate-left me-1"></i> Reset
                    </a>
                <?php else: ?>
                    <span class="text-muted small">Showing <strong data-filter-count><?= count($events) ?></strong> events</span>
                <?php endif; ?>
            </div>
        </form>
    </div>
</section>

<!-- Events Grid -->
<section class="py-5 bg-soft">
    <div class="container py-2">
        <div class="row g-4" id="eventsGrid">
            <?php if (!empty($events)): ?>
                <?php foreach ($events as $event): ?>
                    <div class="col-lg-4 col-md-6 event-card-item">
                        <div class="akal-card">
                            <div class="akal-card-img-wrapper">
                                <img src="<?= e(upload_url($event['poster'])) ?>" alt="<?= e($event['title']) ?>">
                                <span class="category-tag"><i class="fa-solid fa-tag me-1 text-gold"></i> <?= e($event['category']) ?></span>
                                <span class="badge-status badge-<?= e($event['status']) ?> position-absolute" style="bottom: 12px; right: 12px;">
                                    <?= ucfirst($event['status']) ?>
                                </span>
                            </div>
                            <div class="card-body p-4 d-flex flex-column">
                                <div class="d-flex align-items-center gap-2 text-royal small fw-semibold mb-2">
                                    <i class="fa-regular fa-calendar-days"></i>
                                    <span><?= format_date($event['event_date']) ?> &bull; <?= format_time($event['start_time']) ?></span>
                                </div>

                                <h5 class="fw-bold text-navy mb-2 line-clamp-2">
                                    <a href="<?= url('events/view.php?id=' . $event['id']) ?>" class="text-navy text-decoration-none hover-royal">
                                        <?= e($event['title']) ?>
                                    </a>
                                </h5>

                                <p class="text-muted small mb-3 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; font-size: 0.825rem; line-height: 1.5;">
                                    <?= e(strip_tags($event['description'])) ?>
                                </p>

                                <div class="p-2.5 rounded-3 bg-light border small text-secondary mb-3">
                                    <div class="text-truncate mb-1"><i class="fa-solid fa-building-columns text-royal me-1.5"></i> <?= e($event['department_name']) ?></div>
                                    <?php if (!empty($event['club_name'])): ?>
                                        <div class="text-truncate mb-1"><i class="fa-solid fa-users text-sky me-1.5"></i> <?= e($event['club_name']) ?></div>
                                    <?php endif; ?>
                                    <div class="text-truncate"><i class="fa-solid fa-location-dot text-gold me-1.5"></i> <?= e($event['venue']) ?></div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center small text-muted mb-3">
                                    <span><i class="fa-solid fa-user-tie me-1"></i> Coord: <?= e($event['faculty_coordinator']) ?></span>
                                    <span><i class="fa-solid fa-users me-1 text-sky"></i> <?= $event['registered_count'] ?>/<?= $event['max_participants'] ?> seats</span>
                                </div>

                                <div class="mt-auto d-flex gap-2">
                                    <a href="<?= url('events/view.php?id=' . $event['id']) ?>" class="btn btn-akal w-100 py-2">
                                        <?php if ($event['status'] === 'completed'): ?>
                                            Read Report &amp; Outcomes &rarr;
                                        <?php else: ?>
                                            Event Details &amp; Register &rarr;
                                        <?php endif; ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <div class="d-inline-flex p-3 rounded-circle bg-light text-muted mb-3 fs-2">
                        <i class="fa-regular fa-calendar-xmark"></i>
                    </div>
                    <h5 class="fw-bold text-navy">No events found matching your criteria.</h5>
                    <p class="text-muted">Try resetting your filters or check back later for newly announced activities.</p>
                    <a href="<?= url('events/index.php') ?>" class="btn btn-akal">View All Events</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
