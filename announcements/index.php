<?php
/**
 * AKAL CAMPUS CONNECT - University Announcements & Bulletins
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Notices & Announcements - AKAL CAMPUS CONNECT';

$catFilter = trim($_GET['category'] ?? '');

$sql = "SELECT a.*, d.name AS department_name, c.name AS club_name 
        FROM announcements a 
        LEFT JOIN departments d ON a.department_id = d.id 
        LEFT JOIN clubs c ON a.club_id = c.id 
        WHERE a.status = 'published'";

$params = [];
if (!empty($catFilter)) {
    $sql .= " AND a.category = ?";
    $params[] = $catFilter;
}

$sql .= " ORDER BY a.is_pinned DESC, a.published_date DESC";
$announcements = db_fetch_all($sql, $params);

$categories = [
    'Upcoming registrations', 'New club openings', 'Event announcements',
    'Meeting notices', 'Results', 'Important university updates'
];

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Announcements Hero -->
<section class="hero-gradient py-5 text-white">
    <div class="container py-3">
        <div class="max-w-700">
            <span class="hero-badge mb-3"><i class="fa-solid fa-bullhorn me-2 text-warning"></i> Campus Notices</span>
            <h1 class="display-5 fw-extrabold mb-2">Announcements &amp; Bulletins</h1>
            <p class="lead text-light opacity-90 mb-0">
                Official notices regarding club registrations, upcoming competitions, meeting proceedings, and university circulars.
            </p>
        </div>
    </div>
</section>

<!-- Filter Strip -->
<section class="py-4 bg-white border-bottom">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <ul class="nav nav-pills gap-2">
                <li class="nav-item">
                    <a class="nav-link <?= empty($catFilter) ? 'active' : '' ?>" href="<?= url('announcements/index.php') ?>">
                        All Notices
                    </a>
                </li>
                <?php foreach ($categories as $cat): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= ($catFilter === $cat) ? 'active' : '' ?>" href="<?= url('announcements/index.php?category=' . urlencode($cat)) ?>">
                            <?= e($cat) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <span class="text-muted small">Showing <strong><?= count($announcements) ?></strong> bulletins</span>
        </div>
    </div>
</section>

<!-- Announcements List -->
<section class="py-5 bg-soft">
    <div class="container py-2">
        <div class="row g-4 justify-content-center">
            <div class="col-lg-9">
                <?php if (!empty($announcements)): ?>
                    <div class="d-grid gap-4">
                        <?php foreach ($announcements as $notice): ?>
                            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white position-relative" id="notice-<?= $notice['id'] ?>">
                                <?php if ($notice['is_pinned']): ?>
                                    <div class="position-absolute top-0 end-0 m-4">
                                        <span class="badge bg-warning text-dark fw-bold px-2.5 py-1.5"><i class="fa-solid fa-thumbtack me-1"></i> Pinned Notice</span>
                                    </div>
                                <?php endif; ?>

                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <span class="badge bg-royal-light text-royal fw-bold"><?= e($notice['category']) ?></span>
                                    <span class="text-muted small">&bull; Published on <?= format_date($notice['published_date'], 'F d, Y') ?></span>
                                </div>

                                <h4 class="fw-bold text-navy mb-3 pe-md-5"><?= e($notice['title']) ?></h4>

                                <div class="text-secondary small leading-relaxed mb-3">
                                    <?= nl2br(e($notice['content'])) ?>
                                </div>

                                <?php if ($notice['department_name'] || $notice['club_name']): ?>
                                    <div class="pt-3 border-top small text-muted">
                                        <i class="fa-solid fa-building-columns text-royal me-1"></i>
                                        Issued by: <?= e($notice['department_name'] ?? 'University Student Council') ?>
                                        <?php if ($notice['club_name']): ?>
                                            &bull; <?= e($notice['club_name']) ?>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <p class="text-muted">No notices in this category at present.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
