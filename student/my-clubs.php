<?php
/**
 * AKAL CAMPUS CONNECT - My Clubs & Membership Applications
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('student');

$pageTitle = 'My Clubs & Registrations - AKAL CAMPUS CONNECT';
$userId = current_user_id();

// Active Club Memberships
$activeMemberships = db_fetch_all("SELECT cm.*, c.name AS club_name, c.logo, c.category, c.meeting_schedule, c.room_location, d.name AS department_name 
                                  FROM club_members cm 
                                  JOIN clubs c ON cm.club_id = c.id 
                                  JOIN departments d ON c.department_id = d.id 
                                  WHERE cm.user_id = ? AND cm.status = 'active' 
                                  ORDER BY cm.joined_at DESC", [$userId]);

// Submitted Registration Applications
$applications = db_fetch_all("SELECT cr.*, c.name AS club_name, c.logo, c.category 
                              FROM club_registrations cr 
                              JOIN clubs c ON cr.club_id = c.id 
                              WHERE cr.user_id = ? 
                              ORDER BY cr.created_at DESC", [$userId]);

require_once __DIR__ . '/../includes/header.php';
?>

<div class="py-5 bg-soft">
    <div class="container py-2">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-navy mb-1"><i class="fa-solid fa-users text-royal me-2"></i>My Clubs &amp; Society Memberships</h3>
                <p class="text-muted small mb-0">View your active memberships and check review status for submitted applications</p>
            </div>
            <a href="<?= url('clubs/index.php') ?>" class="btn btn-akal btn-sm">
                <i class="fa-solid fa-plus me-1"></i> Explore New Clubs
            </a>
        </div>

        <!-- Section 1: Active Memberships -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-5">
            <h5 class="fw-bold text-navy mb-4 d-flex align-items-center gap-2">
                <i class="fa-solid fa-circle-check text-success"></i> Active Club Memberships (<?= count($activeMemberships) ?>)
            </h5>

            <?php if (!empty($activeMemberships)): ?>
                <div class="row g-4">
                    <?php foreach ($activeMemberships as $m): ?>
                        <div class="col-md-6">
                            <div class="p-3.5 rounded-3 bg-light border h-100 d-flex flex-column">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <img src="<?= e(upload_url($m['logo'])) ?>" alt="" class="rounded-circle object-fit-cover shadow-sm border" style="width: 48px; height: 48px;">
                                    <div class="min-w-0">
                                        <h5 class="fw-bold text-navy mb-0 text-truncate"><?= e($m['club_name']) ?></h5>
                                        <span class="badge bg-royal-light text-royal" style="font-size: 0.75rem;"><?= e($m['role_in_club']) ?></span>
                                    </div>
                                </div>
                                <div class="small text-secondary mb-3">
                                    <div><i class="fa-solid fa-building-columns text-royal me-1.5"></i> <?= e($m['department_name']) ?></div>
                                    <div><i class="fa-regular fa-clock text-gold me-1.5"></i> <?= e($m['meeting_schedule']) ?> &bull; <?= e($m['room_location']) ?></div>
                                    <div><i class="fa-regular fa-calendar-check text-success me-1.5"></i> Joined: <?= format_date($m['joined_at'], 'F Y') ?></div>
                                </div>
                                <div class="mt-auto pt-2 border-top">
                                    <a href="<?= url('clubs/view.php?id=' . $m['club_id']) ?>" class="btn btn-sm btn-akal w-100">
                                        Visit Club Hub &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-muted small mb-0">You currently have no active club memberships.</p>
            <?php endif; ?>
        </div>

        <!-- Section 2: Application Requests Status -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <h5 class="fw-bold text-navy mb-4 d-flex align-items-center gap-2">
                <i class="fa-solid fa-clock-rotate-left text-warning"></i> Membership Applications Status
            </h5>

            <?php if (!empty($applications)): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-muted text-uppercase">
                            <tr>
                                <th>Club Name</th>
                                <th>Submitted On</th>
                                <th>Status</th>
                                <th>Notes / Remarks</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            <?php foreach ($applications as $app): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="<?= e(upload_url($app['logo'])) ?>" alt="" class="rounded-circle object-fit-cover shadow-sm" style="width: 32px; height: 32px;">
                                            <div>
                                                <div class="fw-bold text-navy"><?= e($app['club_name']) ?></div>
                                                <span class="text-muted" style="font-size: 0.72rem;"><?= e($app['category']) ?></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?= format_date($app['created_at']) ?></td>
                                    <td>
                                        <span class="badge-status badge-<?= e($app['status']) ?>">
                                            <?= ucfirst($app['status']) ?>
                                        </span>
                                    </td>
                                    <td class="text-muted">
                                        <?= e($app['admin_notes'] ?? ($app['status'] === 'pending' ? 'Under committee review' : 'Processed')) ?>
                                    </td>
                                    <td class="text-end">
                                        <a href="<?= url('clubs/view.php?id=' . $app['club_id']) ?>" class="btn btn-sm btn-outline-secondary">
                                            View Club
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted small mb-0">You have not submitted any pending membership applications.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
