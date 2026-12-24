<?php
/**
 * AKAL CAMPUS CONNECT - Student Registered Events
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('student');

$pageTitle = 'My Registered Events - AKAL CAMPUS CONNECT';
$userId = current_user_id();

$events = db_fetch_all("SELECT er.*, e.title, e.event_date, e.start_time, e.end_time, e.venue, e.category, e.status AS event_status, e.poster,
                        d.name AS department_name, c.name AS club_name 
                        FROM event_registrations er 
                        JOIN events e ON er.event_id = e.id 
                        JOIN departments d ON e.department_id = d.id 
                        LEFT JOIN clubs c ON e.club_id = c.id 
                        WHERE er.user_id = ? 
                        ORDER BY e.event_date DESC", [$userId]);

require_once __DIR__ . '/../includes/header.php';
?>

<div class="py-5 bg-soft">
    <div class="container py-2">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-navy mb-1"><i class="fa-solid fa-ticket text-royal me-2"></i>My Registered Events</h3>
                <p class="text-muted small mb-0">Check confirmed event seats, event schedules, and attendance records</p>
            </div>
            <a href="<?= url('events/index.php') ?>" class="btn btn-akal btn-sm">
                <i class="fa-solid fa-plus me-1"></i> Register More Events
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <?php if (!empty($events)): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-muted text-uppercase">
                            <tr>
                                <th>Event Title</th>
                                <th>Date &amp; Time</th>
                                <th>Venue</th>
                                <th>Category</th>
                                <th>Seat Status</th>
                                <th>Attendance</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            <?php foreach ($events as $ev): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold text-navy">
                                            <a href="<?= url('events/view.php?id=' . $ev['event_id']) ?>" class="text-navy text-decoration-none hover-royal">
                                                <?= e($ev['title']) ?>
                                            </a>
                                        </div>
                                        <div class="text-muted" style="font-size: 0.75rem;">
                                            <?= e($ev['department_name']) ?> <?php if ($ev['club_name']): ?> &bull; <?= e($ev['club_name']) ?><?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div><?= format_date($ev['event_date']) ?></div>
                                        <div class="text-muted" style="font-size: 0.72rem;"><?= format_time($ev['start_time']) ?></div>
                                    </td>
                                    <td class="text-secondary"><?= e($ev['venue']) ?></td>
                                    <td><span class="badge bg-light text-navy border"><?= e($ev['category']) ?></span></td>
                                    <td>
                                        <span class="badge bg-success bg-opacity-10 text-success fw-bold">Confirmed</span>
                                    </td>
                                    <td>
                                        <?php if ($ev['attended']): ?>
                                            <span class="badge bg-success"><i class="fa-solid fa-check me-1"></i> Attended</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary text-white">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <a href="<?= url('events/view.php?id=' . $ev['event_id']) ?>" class="btn btn-sm btn-outline-akal">
                                            Details
                                        </a>
                                        <?php if ($ev['event_status'] === 'completed'): ?>
                                            <a href="<?= url('events/report.php?id=' . $ev['event_id']) ?>" target="_blank" class="btn btn-sm btn-outline-danger" title="Event Report">
                                                <i class="fa-solid fa-file-pdf"></i>
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <p class="text-muted">You have not registered for any events yet.</p>
                    <a href="<?= url('events/index.php') ?>" class="btn btn-akal btn-sm">Find Upcoming Events</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
