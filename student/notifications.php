<?php
/**
 * AKAL CAMPUS CONNECT - Student Notifications
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('student');

$pageTitle = 'Notifications - AKAL CAMPUS CONNECT';
$userId = current_user_id();

// Mark all as read if requested
if (isset($_GET['mark_all_read'])) {
    db_query("UPDATE notifications SET is_read = 1 WHERE user_id = ?", [$userId]);
    set_flash('success', 'All notifications marked as read.');
    redirect('student/notifications.php');
}

$notifications = db_fetch_all("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC", [$userId]);

require_once __DIR__ . '/../includes/header.php';
?>

<div class="py-5 bg-soft">
    <div class="container py-2">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="fw-bold text-navy mb-1"><i class="fa-regular fa-bell text-royal me-2"></i>My Notifications</h3>
                        <p class="text-muted small mb-0">Stay updated on your club approvals, event registrations, and campus notices</p>
                    </div>
                    <?php if (!empty($notifications)): ?>
                        <a href="<?= url('student/notifications.php?mark_all_read=1') ?>" class="btn btn-outline-secondary btn-sm">
                            <i class="fa-solid fa-check-double me-1"></i> Mark All as Read
                        </a>
                    <?php endif; ?>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <?php if (!empty($notifications)): ?>
                        <div class="d-grid gap-3">
                            <?php foreach ($notifications as $n): ?>
                                <div class="p-3 rounded-3 border d-flex gap-3 align-items-start <?= $n['is_read'] ? 'bg-white opacity-75' : 'bg-light border-primary' ?>">
                                    <div class="stat-icon bg-royal bg-opacity-10 text-royal flex-shrink-0 mt-1" style="width: 40px; height: 40px; font-size: 1.1rem;">
                                        <i class="fa-regular fa-bell"></i>
                                    </div>
                                    <div class="flex-grow-1 min-w-0">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <h6 class="fw-bold text-navy mb-0"><?= e($n['title']) ?></h6>
                                            <span class="text-muted" style="font-size: 0.72rem;"><?= format_date($n['created_at']) ?></span>
                                        </div>
                                        <p class="text-secondary small mb-2"><?= e($n['message']) ?></p>
                                        <?php if (!empty($n['link'])): ?>
                                            <a href="<?= url($n['link']) ?>" class="small text-royal fw-bold text-decoration-none">
                                                View Details &rarr;
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fa-regular fa-bell-slash fs-2 text-muted mb-2"></i>
                            <p class="text-muted mb-0">You have no notifications at this time.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
