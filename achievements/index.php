<?php
/**
 * AKAL CAMPUS CONNECT - University Achievements & Rewards Hall of Fame
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'University Achievements & Laurels - AKAL CAMPUS CONNECT';

$catFilter = trim($_GET['category'] ?? '');

$sql = "SELECT a.*, d.name AS department_name, c.name AS club_name 
        FROM achievements a 
        LEFT JOIN departments d ON a.department_id = d.id 
        LEFT JOIN clubs c ON a.club_id = c.id 
        WHERE 1=1";

$params = [];
if (!empty($catFilter)) {
    $sql .= " AND a.category = ?";
    $params[] = $catFilter;
}

$sql .= " ORDER BY a.achievement_date DESC";
$achievements = db_fetch_all($sql, $params);

$categories = [
    'Student achievements', 'Club achievements', 'Competition winners',
    'Certificates', 'Trophies', 'Awards', 'Prize distribution', 'Recognition of outstanding members'
];

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Achievements Hero -->
<section class="hero-gradient py-5 text-white">
    <div class="container py-3">
        <div class="max-w-700">
            <span class="hero-badge mb-3"><i class="fa-solid fa-trophy me-2 text-warning"></i> Campus Hall of Fame</span>
            <h1 class="display-5 fw-extrabold mb-2">Achievements, Laurels &amp; Honors</h1>
            <p class="lead text-light opacity-90 mb-0">
                Celebrating outstanding triumphs in national hackathons, state cultural heritage cups, algorithmic trading fests, and research Olympiads.
            </p>
        </div>
    </div>
</section>

<!-- Filter Strip -->
<section class="py-4 bg-white border-bottom">
    <div class="container">
        <form method="GET" action="<?= url('achievements/index.php') ?>" class="row align-items-center g-3">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" class="form-control border-start-0 ps-1" data-filter-input=".achievement-card-item" placeholder="Search by recipient or event name...">
                </div>
            </div>
            <div class="col-md-5">
                <select name="category" class="form-select" onchange="this.form.submit()">
                    <option value="">All Achievement Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= e($cat) ?>" <?= ($catFilter === $cat) ? 'selected' : '' ?>><?= e($cat) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 text-md-end">
                <?php if (!empty($catFilter)): ?>
                    <a href="<?= url('achievements/index.php') ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
                <?php else: ?>
                    <span class="text-muted small">Showing <strong data-filter-count><?= count($achievements) ?></strong> laurels</span>
                <?php endif; ?>
            </div>
        </form>
    </div>
</section>

<!-- Achievements Grid -->
<section class="py-5 bg-soft">
    <div class="container py-2">
        <div class="row g-4" id="achievementsGrid">
            <?php if (!empty($achievements)): ?>
                <?php foreach ($achievements as $ach): ?>
                    <div class="col-lg-4 col-md-6 achievement-card-item">
                        <div class="akal-card">
                            <div class="akal-card-img-wrapper" style="height: 200px;">
                                <img src="<?= e(upload_url($ach['image'])) ?>" alt="<?= e($ach['title']) ?>">
                                <span class="category-tag"><i class="fa-solid fa-trophy text-gold me-1"></i> <?= e($ach['award_position']) ?></span>
                                <span class="badge bg-gold text-dark position-absolute top-0 end-0 m-3 fw-bold" style="font-size: 0.7rem;">
                                    <?= format_date($ach['achievement_date'], 'M Y') ?>
                                </span>
                            </div>
                            <div class="card-body p-4 d-flex flex-column">
                                <span class="badge bg-gold-light text-dark fw-bold align-self-start mb-2" style="font-size: 0.72rem;">
                                    <?= e($ach['category']) ?>
                                </span>

                                <h5 class="fw-bold text-navy mb-2 line-clamp-2">
                                    <?= e($ach['title']) ?>
                                </h5>

                                <p class="text-muted small mb-3 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; font-size: 0.825rem; line-height: 1.5;">
                                    <?= e($ach['description']) ?>
                                </p>

                                <div class="p-2.5 rounded-3 bg-light border small text-secondary mt-auto">
                                    <div class="text-truncate mb-1"><i class="fa-solid fa-user-graduate text-royal me-1.5"></i><strong>Recipient:</strong> <?= e($ach['recipient_name']) ?></div>
                                    <div class="text-truncate mb-1"><i class="fa-solid fa-calendar-check text-gold me-1.5"></i><strong>Event:</strong> <?= e($ach['event_name']) ?></div>
                                    <?php if ($ach['club_name']): ?>
                                        <div class="text-truncate"><i class="fa-solid fa-users text-sky me-1.5"></i><strong>Club:</strong> <?= e($ach['club_name']) ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted">No achievement records found matching your selection.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
