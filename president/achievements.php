<?php
/**
 * AKAL CAMPUS CONNECT - Club President: Submit Achievements & Laurels
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('president');

$club = get_president_club();
if (!$club) {
    die("No club assigned.");
}
$clubId = $club['id'];
$deptId = $club['department_id'];
$pageTitle = 'Club Achievements - ' . e($club['name']);

$action = $_GET['action'] ?? 'list';
$achId = (int)($_GET['id'] ?? 0);

if ($action === 'delete' && $achId > 0) {
    db_query("DELETE FROM achievements WHERE id = ? AND club_id = ?", [$achId, $clubId]);
    set_flash('success', 'Achievement record removed.');
    redirect('president/achievements.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (verify_csrf()) {
        $title = trim($_POST['title'] ?? '');
        $category = trim($_POST['category'] ?? 'Club achievements');
        $recipient = trim($_POST['recipient_name'] ?? '');
        $event = trim($_POST['event_name'] ?? '');
        $position = trim($_POST['award_position'] ?? 'Winner');
        $date = trim($_POST['achievement_date'] ?? date('Y-m-d'));
        $description = trim($_POST['description'] ?? '');

        $image = upload_media('image', 'achievements');
        $imgPath = $image ?? 'https://images.unsplash.com/photo-1531482615713-2afd69097998?w=800&auto=format&fit=crop';

        db_query("INSERT INTO achievements (title, category, department_id, club_id, recipient_name, event_name, award_position, achievement_date, description, image) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", [
            $title, $category, $deptId, $clubId, $recipient, $event, $position, $date, $description, $imgPath
        ]);

        // Award bonus points to the club
        db_query("UPDATE clubs SET points = points + 50 WHERE id = ?", [$clubId]);
        db_query("INSERT INTO leaderboard_points (club_id, activity_type, points, description, awarded_date) 
                  VALUES (?, 'Achievement Earned', 50, ?, CURRENT_DATE)", [$clubId, 'Achievement: ' . $title]);

        set_flash('success', 'Achievement submitted successfully! +50 Activity Points awarded to your club.');
        redirect('president/achievements.php');
    }
}

$achievements = db_fetch_all("SELECT * FROM achievements WHERE club_id = ? ORDER BY achievement_date DESC", [$clubId]);

$categories = [
    'Student achievements', 'Club achievements', 'Competition winners', 'Certificates', 'Trophies', 'Awards', 'Prize distribution', 'Recognition of outstanding members'
];

require_once __DIR__ . '/../includes/header.php';
?>

<div class="dashboard-container">
    <!-- Sidebar -->
    <div class="dashboard-sidebar no-print">
        <div class="text-center mb-4 pb-3 border-bottom border-secondary border-opacity-25">
            <img src="<?= e(upload_url($club['logo'])) ?>" alt="" class="rounded-circle object-fit-cover shadow mb-2" style="width: 60px; height: 60px;">
            <h6 class="fw-bold text-white mb-0 text-truncate"><?= e($club['name']) ?></h6>
            <span class="badge bg-warning text-dark mt-1" style="font-size: 0.7rem;">Club President Portal</span>
        </div>
        <nav class="d-grid gap-1">
            <a href="<?= url('president/index.php') ?>" class="sidebar-link"><i class="fa-solid fa-gauge-high"></i> Dashboard</a>
            <a href="<?= url('president/my-club.php') ?>" class="sidebar-link"><i class="fa-solid fa-shield-halved"></i> Club Profile</a>
            <a href="<?= url('president/members.php') ?>" class="sidebar-link"><i class="fa-solid fa-users"></i> Member Requests</a>
            <a href="<?= url('president/events.php') ?>" class="sidebar-link"><i class="fa-solid fa-calendar-plus"></i> Club Events</a>
            <a href="<?= url('president/event-reports.php') ?>" class="sidebar-link"><i class="fa-solid fa-file-lines"></i> Event Reports</a>
            <a href="<?= url('president/meetings.php') ?>" class="sidebar-link"><i class="fa-solid fa-handshake"></i> Meetings</a>
            <a href="<?= url('president/achievements.php') ?>" class="sidebar-link active"><i class="fa-solid fa-trophy"></i> Achievements</a>
            <a href="<?= url('president/gallery.php') ?>" class="sidebar-link"><i class="fa-solid fa-images"></i> Club Gallery</a>
        </nav>
    </div>

    <!-- Content -->
    <div class="dashboard-content">
        <?php if ($action === 'create'): ?>
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold text-navy mb-0">Submit New Achievement / Laurels</h4>
                    <a href="<?= url('president/achievements.php') ?>" class="btn btn-outline-secondary btn-sm">Cancel</a>
                </div>

                <form method="POST" action="<?= url('president/achievements.php?action=create') ?>" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold text-navy small">Achievement Title *</label>
                            <input type="text" name="title" class="form-control" placeholder="e.g. 1st Prize in State Robotics Challenge" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Category *</label>
                            <select name="category" class="form-select" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= e($cat) ?>"><?= e($cat) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Recipient Name *</label>
                            <input type="text" name="recipient_name" class="form-control" placeholder="Student name or Club Team" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Competition / Event Name *</label>
                            <input type="text" name="event_name" class="form-control" placeholder="e.g. North India Youth Festival" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Award Position *</label>
                            <input type="text" name="award_position" class="form-control" placeholder="e.g. 1st Place / State Champion" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Achievement Date *</label>
                            <input type="date" name="achievement_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Certificate or Trophy Photograph</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-navy small">Achievement Description *</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Briefly describe the competition, scope, and triumph..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-akal py-2.5 px-4 fw-bold">
                        <i class="fa-solid fa-trophy me-2"></i> Submit Achievement &amp; Claim Points
                    </button>
                </form>
            </div>
        <?php else: ?>
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold text-navy mb-0">
                        <i class="fa-solid fa-trophy text-gold me-2"></i>Achievements Recorded for <?= e($club['name']) ?> (<?= count($achievements) ?>)
                    </h5>
                    <a href="<?= url('president/achievements.php?action=create') ?>" class="btn btn-akal btn-sm">
                        <i class="fa-solid fa-plus me-1"></i> Add Achievement
                    </a>
                </div>

                <?php if (!empty($achievements)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light text-muted">
                                <tr>
                                    <th>Achievement</th>
                                    <th>Recipient</th>
                                    <th>Event</th>
                                    <th>Award</th>
                                    <th>Date</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($achievements as $ach): ?>
                                    <tr>
                                        <td class="fw-bold text-navy"><?= e($ach['title']) ?></td>
                                        <td><?= e($ach['recipient_name']) ?></td>
                                        <td><?= e($ach['event_name']) ?></td>
                                        <td><span class="badge bg-gold text-dark"><?= e($ach['award_position']) ?></span></td>
                                        <td><?= format_date($ach['achievement_date']) ?></td>
                                        <td class="text-end">
                                            <a href="<?= url('president/achievements.php?action=delete&id=' . $ach['id']) ?>" class="btn btn-sm btn-outline-danger py-1 px-2" title="Delete" onclick="return confirm('Delete this achievement record?')">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted small py-4 text-center mb-0">No achievements recorded yet.</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
