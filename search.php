<?php
/**
 * AKAL CAMPUS CONNECT - Unified Global Search
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

$query = trim($_GET['q'] ?? '');
$pageTitle = 'Search Results' . ($query ? ' for "' . e($query) . '"' : '') . ' - AKAL CAMPUS CONNECT';

$deptResults = [];
$clubResults = [];
$eventResults = [];
$achievementResults = [];

if (!empty($query)) {
    $searchWild = '%' . $query . '%';

    // Search Departments
    $deptResults = db_fetch_all("SELECT * FROM departments 
                                 WHERE name LIKE ? OR code LIKE ? OR introduction LIKE ? OR hod_name LIKE ? 
                                 ORDER BY name ASC LIMIT 10", 
                                 [$searchWild, $searchWild, $searchWild, $searchWild]);

    // Search Clubs
    $clubResults = db_fetch_all("SELECT c.*, d.name AS department_name 
                                FROM clubs c 
                                JOIN departments d ON c.department_id = d.id 
                                WHERE c.name LIKE ? OR c.category LIKE ? OR c.introduction LIKE ? OR c.president_name LIKE ? 
                                ORDER BY c.points DESC LIMIT 10", 
                                [$searchWild, $searchWild, $searchWild, $searchWild]);

    // Search Events
    $eventResults = db_fetch_all("SELECT e.*, d.name AS department_name, c.name AS club_name 
                                 FROM events e 
                                 JOIN departments d ON e.department_id = d.id 
                                 LEFT JOIN clubs c ON e.club_id = c.id 
                                 WHERE e.title LIKE ? OR e.category LIKE ? OR e.description LIKE ? OR e.venue LIKE ? 
                                 ORDER BY e.event_date DESC LIMIT 10", 
                                 [$searchWild, $searchWild, $searchWild, $searchWild]);

    // Search Achievements
    $achievementResults = db_fetch_all("SELECT * FROM achievements 
                                        WHERE title LIKE ? OR recipient_name LIKE ? OR description LIKE ? 
                                        ORDER BY achievement_date DESC LIMIT 10", 
                                        [$searchWild, $searchWild, $searchWild]);
}

$totalFound = count($deptResults) + count($clubResults) + count($eventResults) + count($achievementResults);

require_once __DIR__ . '/includes/header.php';
?>

<div class="py-5 bg-soft">
    <div class="container py-3">
        <!-- Search Header -->
        <div class="text-center max-w-700 mx-auto mb-5">
            <span class="section-subtitle justify-content-center"><i class="fa-solid fa-magnifying-glass"></i> University Discovery</span>
            <h2 class="display-6 fw-bold text-navy mb-3">Campus Global Search</h2>
            
            <form action="<?= url('search.php') ?>" method="GET" class="card p-2 bg-white rounded-4 shadow-sm border">
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-0 text-muted ps-3">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </span>
                    <input type="text" name="q" class="form-control border-0 shadow-none ps-2 fs-5" value="<?= e($query) ?>" placeholder="Search departments, clubs, technical events, hackathons..." required autofocus>
                    <button type="submit" class="btn btn-akal rounded-3 px-4">
                        Search
                    </button>
                </div>
            </form>

            <?php if (!empty($query)): ?>
                <div class="text-muted small mt-3">
                    Found <strong><?= $totalFound ?></strong> matching results for "<strong><?= e($query) ?></strong>"
                </div>
            <?php endif; ?>
        </div>

        <?php if (!empty($query)): ?>
            <!-- DEPARTMENTS RESULTS -->
            <?php if (!empty($deptResults)): ?>
                <div class="mb-5">
                    <h4 class="fw-bold text-navy mb-3 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-sitemap text-royal"></i> Academic Departments (<?= count($deptResults) ?>)
                    </h4>
                    <div class="row g-3">
                        <?php foreach ($deptResults as $d): ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 border rounded-3 p-3 shadow-sm hover-shadow transition">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <span class="badge bg-royal"><?= e($d['code']) ?></span>
                                        <h6 class="fw-bold mb-0 text-navy">
                                            <a href="<?= url('departments/view.php?id=' . $d['id']) ?>" class="text-navy text-decoration-none hover-royal">
                                                <?= e($d['name']) ?>
                                            </a>
                                        </h6>
                                    </div>
                                    <p class="text-muted small mb-2 text-truncate"><?= e($d['introduction']) ?></p>
                                    <div class="small text-secondary mt-auto pt-2 border-top">
                                        <i class="fa-solid fa-user-tie text-royal me-1"></i> HOD: <?= e($d['hod_name']) ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- CLUBS RESULTS -->
            <?php if (!empty($clubResults)): ?>
                <div class="mb-5">
                    <h4 class="fw-bold text-navy mb-3 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-users text-royal"></i> Student Clubs &amp; Societies (<?= count($clubResults) ?>)
                    </h4>
                    <div class="row g-3">
                        <?php foreach ($clubResults as $c): ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 border rounded-3 p-3 shadow-sm hover-shadow transition">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-light text-navy border"><?= e($c['category']) ?></span>
                                        <span class="points-pill"><i class="fa-solid fa-star"></i> <?= $c['points'] ?> pts</span>
                                    </div>
                                    <h6 class="fw-bold mb-1">
                                        <a href="<?= url('clubs/view.php?id=' . $c['id']) ?>" class="text-navy text-decoration-none hover-royal">
                                            <?= e($c['name']) ?>
                                        </a>
                                    </h6>
                                    <div class="small text-royal mb-2"><?= e($c['department_name']) ?></div>
                                    <p class="text-muted small mb-3 text-truncate"><?= e($c['introduction']) ?></p>
                                    <a href="<?= url('clubs/view.php?id=' . $c['id']) ?>" class="btn btn-sm btn-outline-akal mt-auto">
                                        View Club Details &rarr;
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- EVENTS RESULTS -->
            <?php if (!empty($eventResults)): ?>
                <div class="mb-5">
                    <h4 class="fw-bold text-navy mb-3 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-calendar-days text-royal"></i> Campus Events &amp; Workshops (<?= count($eventResults) ?>)
                    </h4>
                    <div class="row g-3">
                        <?php foreach ($eventResults as $ev): ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 border rounded-3 p-3 shadow-sm hover-shadow transition">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-light text-navy border"><?= e($ev['category']) ?></span>
                                        <span class="badge-status badge-<?= e($ev['status']) ?>"><?= ucfirst($ev['status']) ?></span>
                                    </div>
                                    <h6 class="fw-bold mb-1">
                                        <a href="<?= url('events/view.php?id=' . $ev['id']) ?>" class="text-navy text-decoration-none hover-royal">
                                            <?= e($ev['title']) ?>
                                        </a>
                                    </h6>
                                    <div class="small text-muted mb-2">
                                        <i class="fa-regular fa-calendar me-1 text-gold"></i> <?= format_date($ev['event_date']) ?> &bull; <?= e($ev['venue']) ?>
                                    </div>
                                    <a href="<?= url('events/view.php?id=' . $ev['id']) ?>" class="btn btn-sm btn-akal mt-auto">
                                        Event Details &rarr;
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- ACHIEVEMENTS RESULTS -->
            <?php if (!empty($achievementResults)): ?>
                <div class="mb-5">
                    <h4 class="fw-bold text-navy mb-3 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-trophy text-gold"></i> Achievements &amp; Laurels (<?= count($achievementResults) ?>)
                    </h4>
                    <div class="row g-3">
                        <?php foreach ($achievementResults as $ach): ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 border rounded-3 p-3 shadow-sm">
                                    <span class="badge bg-gold text-dark align-self-start mb-2"><?= e($ach['award_position']) ?></span>
                                    <h6 class="fw-bold text-navy mb-1"><?= e($ach['title']) ?></h6>
                                    <div class="small text-muted mb-2">Recipient: <?= e($ach['recipient_name']) ?> &bull; <?= format_date($ach['achievement_date']) ?></div>
                                    <p class="text-muted small mb-0"><?= e($ach['description']) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($totalFound === 0): ?>
                <div class="text-center py-5">
                    <div class="d-inline-flex p-3 rounded-circle bg-light text-muted mb-3 fs-2">
                        <i class="fa-solid fa-face-frown"></i>
                    </div>
                    <h5 class="fw-bold text-navy">No results found for "<?= e($query) ?>"</h5>
                    <p class="text-muted">Try using different keywords or explore our direct directories below:</p>
                    <div class="d-flex justify-content-center gap-2">
                        <a href="<?= url('departments/index.php') ?>" class="btn btn-outline-akal">All Departments</a>
                        <a href="<?= url('clubs/index.php') ?>" class="btn btn-outline-akal">All Clubs</a>
                        <a href="<?= url('events/index.php') ?>" class="btn btn-outline-akal">All Events</a>
                    </div>
                </div>
            <?php endif; ?>

        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
