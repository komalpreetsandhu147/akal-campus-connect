<?php
/**
 * AKAL CAMPUS CONNECT - Clubs Directory & Discovery
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Student Clubs & Societies - AKAL CAMPUS CONNECT';

$deptFilter = (int)($_GET['department'] ?? 0);
$catFilter = trim($_GET['category'] ?? '');

$sql = "SELECT c.*, d.name AS department_name, d.code AS dept_code,
        (SELECT COUNT(*) FROM club_members cm WHERE cm.club_id = c.id) AS member_count,
        (SELECT COUNT(*) FROM events ev WHERE ev.club_id = c.id) AS event_count
        FROM clubs c 
        JOIN departments d ON c.department_id = d.id 
        WHERE c.status = 'active'";

$params = [];

if ($deptFilter > 0) {
    $sql .= " AND c.department_id = ?";
    $params[] = $deptFilter;
}

if (!empty($catFilter)) {
    $sql .= " AND c.category = ?";
    $params[] = $catFilter;
}

$sql .= " ORDER BY c.points DESC";
$clubs = db_fetch_all($sql, $params);

// Fetch categories and departments for filter pills
$categories = db_fetch_all("SELECT DISTINCT category FROM clubs WHERE status = 'active' ORDER BY category ASC");
$departments = db_fetch_all("SELECT id, name, code FROM departments ORDER BY name ASC");

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Clubs Hero -->
<section class="hero-gradient py-5 text-white">
    <div class="container py-3">
        <div class="max-w-700">
            <span class="hero-badge mb-3"><i class="fa-solid fa-users me-2 text-warning"></i> Student Societies &amp; Communities</span>
            <h1 class="display-5 fw-extrabold mb-2">Explore University Clubs</h1>
            <p class="lead text-light opacity-90 mb-0">
                Join our student-led engineering circles, cultural troupes, fintech guilds, and astronomy societies to build projects, compete in hackathons, and expand your horizons.
            </p>
        </div>
    </div>
</section>

<!-- Filter Section -->
<section class="py-4 bg-white border-bottom">
    <div class="container">
        <form method="GET" action="<?= url('clubs/index.php') ?>" class="row align-items-center g-3">
            <!-- Search Filter -->
            <div class="col-lg-4 col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" class="form-control border-start-0 ps-1" data-filter-input=".club-card-item" placeholder="Filter clubs by title, president...">
                </div>
            </div>

            <!-- Department Filter -->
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

            <!-- Category Filter -->
            <div class="col-lg-3 col-md-6">
                <select name="category" class="form-select" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= e($cat['category']) ?>" <?= ($catFilter === $cat['category']) ? 'selected' : '' ?>>
                            <?= e($cat['category']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Reset / Total -->
            <div class="col-lg-2 col-md-6 text-lg-end">
                <?php if ($deptFilter > 0 || !empty($catFilter)): ?>
                    <a href="<?= url('clubs/index.php') ?>" class="btn btn-outline-secondary btn-sm">
                        <i class="fa-solid fa-rotate-left me-1"></i> Reset Filters
                    </a>
                <?php else: ?>
                    <span class="text-muted small">Showing <strong data-filter-count><?= count($clubs) ?></strong> clubs</span>
                <?php endif; ?>
            </div>
        </form>
    </div>
</section>

<!-- Clubs Cards Grid -->
<section class="py-5 bg-soft">
    <div class="container py-2">
        <div class="row g-4" id="clubsGrid">
            <?php if (!empty($clubs)): ?>
                <?php foreach ($clubs as $club): ?>
                    <div class="col-lg-4 col-md-6 club-card-item">
                        <div class="akal-card">
                            <div class="akal-card-img-wrapper" style="height: 180px;">
                                <img src="<?= e(upload_url($club['banner'] ?? $club['logo'])) ?>" alt="<?= e($club['name']) ?>">
                                <span class="category-tag"><?= e($club['category']) ?></span>
                                <span class="points-pill position-absolute" style="bottom: 12px; right: 12px;">
                                    <i class="fa-solid fa-star"></i> <?= $club['points'] ?> pts
                                </span>
                            </div>
                            <div class="card-body p-4 d-flex flex-column">
                                <span class="badge bg-light text-navy border align-self-start mb-2" style="font-size: 0.72rem;">
                                    <?= e($club['dept_code']) ?> &bull; <?= e($club['department_name']) ?>
                                </span>
                                
                                <h5 class="fw-bold text-navy mb-2 line-clamp-1">
                                    <a href="<?= url('clubs/view.php?id=' . $club['id']) ?>" class="text-navy text-decoration-none hover-royal">
                                        <?= e($club['name']) ?>
                                    </a>
                                </h5>

                                <p class="text-muted small mb-3 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; font-size: 0.825rem; line-height: 1.5;">
                                    <?= e($club['introduction']) ?>
                                </p>

                                <div class="p-2.5 rounded-3 bg-light border small text-secondary mb-3">
                                    <div class="mb-1"><i class="fa-solid fa-user-tie text-royal me-1.5"></i><strong>President:</strong> <?= e($club['president_name']) ?></div>
                                    <div><i class="fa-regular fa-clock text-gold me-1.5"></i><strong>Meets:</strong> <?= e($club['meeting_schedule']) ?></div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center small text-muted mb-3">
                                    <span><i class="fa-solid fa-users text-sky me-1"></i> <?= $club['member_count'] ?> Members</span>
                                    <span><i class="fa-solid fa-calendar-check text-gold me-1"></i> <?= $club['event_count'] ?> Events</span>
                                </div>

                                <div class="d-flex gap-2">
                                    <a href="<?= url('clubs/view.php?id=' . $club['id']) ?>" class="btn btn-outline-akal w-50 py-2">
                                        Profile
                                    </a>
                                    <a href="<?= url('clubs/view.php?id=' . $club['id']) ?>#join-section" class="btn btn-akal w-50 py-2">
                                        Join Club
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <div class="d-inline-flex p-3 rounded-circle bg-light text-muted mb-3 fs-2">
                        <i class="fa-solid fa-filter"></i>
                    </div>
                    <h5 class="fw-bold text-navy">No clubs match your selected filters.</h5>
                    <p class="text-muted">Try resetting filters to view all active university clubs.</p>
                    <a href="<?= url('clubs/index.php') ?>" class="btn btn-akal">Clear Filters</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
