<?php
/**
 * AKAL CAMPUS CONNECT - Event Calendar Schedule
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Campus Events Calendar - AKAL CAMPUS CONNECT';

$events = db_fetch_all("SELECT e.*, d.name AS department_name, c.name AS club_name 
                        FROM events e 
                        JOIN departments d ON e.department_id = d.id 
                        LEFT JOIN clubs c ON e.club_id = c.id 
                        ORDER BY e.event_date ASC");

// Group events by Month & Year
$groupedEvents = [];
foreach ($events as $ev) {
    $monthKey = date('F Y', strtotime($ev['event_date']));
    $groupedEvents[$monthKey][] = $ev;
}

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Calendar Hero -->
<section class="hero-gradient py-5 text-white">
    <div class="container py-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <span class="hero-badge mb-3"><i class="fa-regular fa-calendar-days me-2 text-warning"></i> Master Schedule</span>
                <h1 class="display-5 fw-extrabold mb-1">University Events Calendar</h1>
                <p class="lead text-light opacity-90 mb-0">Timeline view of hackathons, cultural festivals, seminars, and club summits.</p>
            </div>
            <a href="<?= url('events/index.php') ?>" class="btn btn-outline-light align-self-md-start">
                <i class="fa-solid fa-list me-1"></i> Grid View
            </a>
        </div>
    </div>
</section>

<!-- Calendar Schedule Timeline -->
<section class="py-5 bg-soft">
    <div class="container py-2">
        <?php if (!empty($groupedEvents)): ?>
            <?php foreach ($groupedEvents as $month => $monthList): ?>
                <div class="mb-5">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <span class="badge bg-navy fs-6 py-2 px-3 fw-bold rounded-pill"><?= $month ?></span>
                        <hr class="flex-grow-1 my-0">
                    </div>

                    <div class="row g-4">
                        <?php foreach ($monthList as $item): ?>
                            <div class="col-lg-6">
                                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100 hover-shadow transition">
                                    <div class="d-flex gap-3">
                                        <!-- Date Box -->
                                        <div class="text-center rounded-3 p-3 flex-shrink-0 d-flex flex-column justify-content-center" style="width: 72px; height: 78px; background: #e0f2fe; color: #0369a1;">
                                            <div class="fw-bold small text-uppercase" style="font-size: 0.72rem;"><?= date('M', strtotime($item['event_date'])) ?></div>
                                            <div class="fw-extrabold fs-3 lh-1"><?= date('d', strtotime($item['event_date'])) ?></div>
                                        </div>

                                        <!-- Details -->
                                        <div class="flex-grow-1 min-w-0">
                                            <div class="d-flex justify-content-between align-items-start mb-1">
                                                <span class="badge bg-light text-navy border" style="font-size: 0.72rem;"><?= e($item['category']) ?></span>
                                                <span class="badge-status badge-<?= e($item['status']) ?>" style="font-size: 0.68rem;"><?= ucfirst($item['status']) ?></span>
                                            </div>
                                            <h5 class="fw-bold text-navy mb-1 line-clamp-1">
                                                <a href="<?= url('events/view.php?id=' . $item['id']) ?>" class="text-navy text-decoration-none hover-royal">
                                                    <?= e($item['title']) ?>
                                                </a>
                                            </h5>
                                            <div class="small text-muted mb-2">
                                                <i class="fa-regular fa-clock text-gold me-1"></i> <?= format_time($item['start_time']) ?> &bull; <i class="fa-solid fa-location-dot text-gold me-1"></i> <?= e($item['venue']) ?>
                                            </div>
                                            <div class="small text-secondary mb-3 text-truncate">
                                                <?= e($item['department_name']) ?> <?php if ($item['club_name']): ?> &bull; <strong><?= e($item['club_name']) ?></strong><?php endif; ?>
                                            </div>
                                            <div class="d-flex gap-2">
                                                <a href="<?= url('events/view.php?id=' . $item['id']) ?>" class="btn btn-sm btn-outline-akal">
                                                    Details &amp; Register &rarr;
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="text-center py-5">
                <p class="text-muted">No scheduled activities found.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
