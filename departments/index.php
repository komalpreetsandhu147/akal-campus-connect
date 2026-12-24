<?php
/**
 * AKAL CAMPUS CONNECT - Academic Departments Directory
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Academic Departments - AKAL CAMPUS CONNECT';

$departments = db_fetch_all("SELECT d.*, 
                             (SELECT COUNT(*) FROM clubs c WHERE c.department_id = d.id AND c.status = 'active') AS club_count,
                             (SELECT COUNT(*) FROM events e WHERE e.department_id = d.id) AS event_count
                             FROM departments d 
                             ORDER BY d.name ASC");

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Header Banner -->
<section class="hero-gradient py-5 text-white">
    <div class="container py-3">
        <div class="max-w-700">
            <span class="hero-badge mb-3"><i class="fa-solid fa-sitemap me-2 text-warning"></i> Academic Ecosystem</span>
            <h1 class="display-5 fw-extrabold mb-2">University Departments Directory</h1>
            <p class="lead text-light opacity-90 mb-0">
                Explore our accredited faculties, visionary Department Heads, research innovations, and student-led clubs driving academic excellence.
            </p>
        </div>
    </div>
</section>

<!-- Filter & Search Bar -->
<section class="py-4 bg-white border-bottom">
    <div class="container">
        <div class="row align-items-center justify-content-between g-3">
            <div class="col-md-6 col-lg-5">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" class="form-control border-start-0 ps-1" data-filter-input=".department-card-item" placeholder="Search departments by name, code or HOD...">
                </div>
            </div>
            <div class="col-md-auto text-muted small">
                Showing <strong data-filter-count><?= count($departments) ?></strong> Academic Departments
            </div>
        </div>
    </div>
</section>

<!-- Departments Grid -->
<section class="py-5 bg-soft">
    <div class="container py-2">
        <div class="row g-4" id="departmentsGrid">
            <?php foreach ($departments as $dept): ?>
                <div class="col-lg-6 department-card-item">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden akal-card">
                        <div class="row g-0 h-100">
                            <!-- Image Left -->
                            <div class="col-sm-5 position-relative">
                                <img src="<?= e(upload_url($dept['image'])) ?>" alt="<?= e($dept['name']) ?>" class="w-100 h-100 object-fit-cover" style="min-height: 220px;">
                                <span class="badge bg-navy position-absolute top-0 start-0 m-3 px-2.5 py-1.5 fw-bold" style="border: 1px solid rgba(255,255,255,0.2);">
                                    <?= e($dept['code']) ?>
                                </span>
                            </div>
                            <!-- Details Right -->
                            <div class="col-sm-7">
                                <div class="card-body p-4 d-flex flex-column h-100">
                                    <h5 class="fw-bold text-navy mb-2">
                                        <a href="<?= url('departments/view.php?id=' . $dept['id']) ?>" class="text-navy text-decoration-none hover-royal">
                                            <?= e($dept['name']) ?>
                                        </a>
                                    </h5>
                                    
                                    <p class="text-muted small mb-3 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; font-size: 0.85rem; line-height: 1.5;">
                                        <?= e($dept['introduction']) ?>
                                    </p>

                                    <!-- HOD & Counts Info -->
                                    <div class="border-top pt-2.5 mt-auto">
                                        <div class="d-flex align-items-center gap-2 mb-2 small text-secondary">
                                            <i class="fa-solid fa-user-tie text-royal"></i>
                                            <span><strong>HOD:</strong> <?= e($dept['hod_name']) ?></span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center pt-2">
                                            <div class="d-flex gap-2">
                                                <span class="badge bg-royal-light text-royal border fw-semibold" style="font-size: 0.75rem;">
                                                    <i class="fa-solid fa-users-gear me-1"></i> <?= $dept['club_count'] ?> Clubs
                                                </span>
                                                <span class="badge bg-gold-light text-dark border fw-semibold" style="font-size: 0.75rem;">
                                                    <i class="fa-solid fa-calendar-check me-1"></i> <?= $dept['event_count'] ?> Events
                                                </span>
                                            </div>
                                            <a href="<?= url('departments/view.php?id=' . $dept['id']) ?>" class="btn btn-sm btn-akal px-3">
                                                Explore &rarr;
                                            </a>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
