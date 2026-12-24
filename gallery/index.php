<?php
/**
 * AKAL CAMPUS CONNECT - University Photo Gallery
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Campus Photo Gallery - AKAL CAMPUS CONNECT';

$catFilter = trim($_GET['category'] ?? '');

$sql = "SELECT g.*, d.name AS department_name, c.name AS club_name, e.title AS event_title 
        FROM gallery g 
        LEFT JOIN departments d ON g.department_id = d.id 
        LEFT JOIN clubs c ON g.club_id = c.id 
        LEFT JOIN events e ON g.event_id = e.id 
        WHERE 1=1";

$params = [];
if (!empty($catFilter)) {
    $sql .= " AND g.category = ?";
    $params[] = $catFilter;
}

$sql .= " ORDER BY g.id DESC";
$photos = db_fetch_all($sql, $params);

$categories = [
    'Departments', 'Clubs', 'Events', 'Meetings', 'Award ceremonies', 'Cultural activities'
];

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Gallery Hero -->
<section class="hero-gradient py-5 text-white">
    <div class="container py-3">
        <div class="max-w-700">
            <span class="hero-badge mb-3"><i class="fa-solid fa-images me-2 text-warning"></i> Campus Moments in Pictures</span>
            <h1 class="display-5 fw-extrabold mb-2">University Photo Gallery</h1>
            <p class="lead text-light opacity-90 mb-0">
                Capturing hackathons, cultural festivals, student symposiums, astronomical observation sessions, and convocation milestones.
            </p>
        </div>
    </div>
</section>

<!-- Filter Navigation Pills -->
<section class="py-4 bg-white border-bottom">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <ul class="nav nav-pills gap-2">
                <li class="nav-item">
                    <a class="nav-link <?= empty($catFilter) ? 'active' : '' ?>" href="<?= url('gallery/index.php') ?>">
                        All Photos
                    </a>
                </li>
                <?php foreach ($categories as $cat): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= ($catFilter === $cat) ? 'active' : '' ?>" href="<?= url('gallery/index.php?category=' . urlencode($cat)) ?>">
                            <?= e($cat) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <span class="text-muted small">Showing <strong><?= count($photos) ?></strong> photographs</span>
        </div>
    </div>
</section>

<!-- Gallery Grid -->
<section class="py-5 bg-soft">
    <div class="container py-2">
        <div class="row g-4">
            <?php if (!empty($photos)): ?>
                <?php foreach ($photos as $p): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 akal-card">
                            <div class="akal-card-img-wrapper" style="height: 240px; cursor: pointer;">
                                <img src="<?= e(upload_url($p['image_path'])) ?>" alt="<?= e($p['title']) ?>" class="gallery-thumb-trigger" data-bs-toggle="modal" data-bs-target="#galleryPreviewModal" data-img-src="<?= e(upload_url($p['image_path'])) ?>" data-img-title="<?= e($p['title']) ?>" data-img-caption="<?= e($p['caption'] ?? '') ?>">
                                <span class="category-tag"><i class="fa-solid fa-tag me-1 text-gold"></i> <?= e($p['category']) ?></span>
                            </div>
                            <div class="card-body p-3.5 d-flex flex-column">
                                <h6 class="fw-bold text-navy mb-1"><?= e($p['title']) ?></h6>
                                <?php if (!empty($p['caption'])): ?>
                                    <p class="text-muted small mb-2 flex-grow-1" style="font-size: 0.82rem;"><?= e($p['caption']) ?></p>
                                <?php endif; ?>
                                <div class="small text-secondary mt-auto pt-2 border-top" style="font-size: 0.75rem;">
                                    <?php if ($p['department_name']): ?>
                                        <i class="fa-solid fa-building-columns text-royal me-1"></i> <?= e($p['department_name']) ?>
                                    <?php elseif ($p['club_name']): ?>
                                        <i class="fa-solid fa-users text-sky me-1"></i> <?= e($p['club_name']) ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted">No photographs in this category yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Modal for Lightbox Zoom -->
<div class="modal fade" id="galleryPreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 bg-navy text-white">
                <h5 class="modal-title fw-bold" id="modalPreviewTitle">Gallery Image</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 text-center bg-dark">
                <img id="modalPreviewImg" src="" alt="Preview" class="img-fluid" style="max-height: 520px; object-fit: contain;">
            </div>
            <div class="modal-footer border-0 bg-white">
                <p id="modalPreviewCaption" class="small text-muted mb-0"></p>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
