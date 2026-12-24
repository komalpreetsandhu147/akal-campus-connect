<?php
/**
 * AKAL CAMPUS CONNECT - Admin: Achievements & Rewards Management
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$pageTitle = 'Manage Achievements - AKAL CAMPUS CONNECT';
$action = $_GET['action'] ?? 'list';
$achId = (int)($_GET['id'] ?? 0);
$errors = [];

// Handle Delete
if ($action === 'delete' && $achId > 0) {
    db_query("DELETE FROM achievements WHERE id = ?", [$achId]);
    set_flash('success', 'Achievement record removed.');
    redirect('admin/achievements.php');
}

// Handle Form POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Security token invalid.';
    } else {
        $title = trim($_POST['title'] ?? '');
        $category = trim($_POST['category'] ?? 'Student achievements');
        $deptId = !empty($_POST['department_id']) ? (int)$_POST['department_id'] : null;
        $clubId = !empty($_POST['club_id']) ? (int)$_POST['club_id'] : null;
        $recipient = trim($_POST['recipient_name'] ?? '');
        $event = trim($_POST['event_name'] ?? '');
        $position = trim($_POST['award_position'] ?? 'Winner');
        $date = trim($_POST['achievement_date'] ?? date('Y-m-d'));
        $description = trim($_POST['description'] ?? '');

        $img = upload_media('image', 'achievements');

        if (empty($title) || empty($recipient) || empty($description)) {
            $errors[] = 'Please fill in all mandatory fields.';
        } else {
            if ($achId > 0) {
                $sql = "UPDATE achievements SET title = ?, category = ?, department_id = ?, club_id = ?, recipient_name = ?, event_name = ?, award_position = ?, achievement_date = ?, description = ?";
                $params = [$title, $category, $deptId, $clubId, $recipient, $event, $position, $date, $description];
                if ($img) {
                    $sql .= ", image = ?";
                    $params[] = $img;
                }
                $sql .= " WHERE id = ?";
                $params[] = $achId;
                db_query($sql, $params);
                set_flash('success', 'Achievement updated!');
            } else {
                $imgPath = $img ?? 'https://images.unsplash.com/photo-1531482615713-2afd69097998?w=800&auto=format&fit=crop';
                db_query("INSERT INTO achievements (title, category, department_id, club_id, recipient_name, event_name, award_position, achievement_date, description, image) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", [
                    $title, $category, $deptId, $clubId, $recipient, $event, $position, $date, $description, $imgPath
                ]);

                // Award points if club linked
                if ($clubId) {
                    db_query("UPDATE clubs SET points = points + 60 WHERE id = ?", [$clubId]);
                    db_query("INSERT INTO leaderboard_points (club_id, activity_type, points, description, awarded_date) VALUES (?, 'Achievement Earned', 60, ?, CURRENT_DATE)", [
                        $clubId, 'Achievement: ' . $title
                    ]);
                }

                set_flash('success', 'Achievement added to Hall of Fame!');
            }
            redirect('admin/achievements.php');
        }
    }
}

$editAch = null;
if ($action === 'edit' && $achId > 0) {
    $editAch = db_fetch("SELECT * FROM achievements WHERE id = ?", [$achId]);
}

$achievements = db_fetch_all("SELECT a.*, d.name AS department_name, c.name AS club_name 
                              FROM achievements a 
                              LEFT JOIN departments d ON a.department_id = d.id 
                              LEFT JOIN clubs c ON a.club_id = c.id 
                              ORDER BY a.achievement_date DESC");

$departments = db_fetch_all("SELECT id, name FROM departments ORDER BY name ASC");
$clubs = db_fetch_all("SELECT id, name FROM clubs ORDER BY name ASC");
$categories = [
    'Student achievements', 'Club achievements', 'Competition winners',
    'Certificates', 'Trophies', 'Awards', 'Prize distribution', 'Recognition of outstanding members'
];

require_once __DIR__ . '/../includes/header.php';
?>

<div class="dashboard-container">
    <!-- Admin Sidebar -->
    <div class="dashboard-sidebar no-print">
        <div class="text-center mb-4 pb-3 border-bottom border-secondary border-opacity-25">
            <div class="brand-badge mx-auto mb-2" style="width: 52px; height: 52px; font-size: 1.4rem;">
                <i class="fa-solid fa-user-shield"></i>
            </div>
            <h6 class="fw-bold text-white mb-0">Dean Student Welfare</h6>
            <span class="badge bg-danger mt-1" style="font-size: 0.7rem;">University Administrator</span>
        </div>
        <nav class="d-grid gap-1">
            <a href="<?= url('admin/index.php') ?>" class="sidebar-link"><i class="fa-solid fa-gauge-high"></i> Overview</a>
            <a href="<?= url('admin/departments.php') ?>" class="sidebar-link"><i class="fa-solid fa-sitemap"></i> Departments</a>
            <a href="<?= url('admin/clubs.php') ?>" class="sidebar-link"><i class="fa-solid fa-users-gear"></i> Clubs Management</a>
            <a href="<?= url('admin/presidents.php') ?>" class="sidebar-link"><i class="fa-solid fa-crown"></i> Club Presidents</a>
            <a href="<?= url('admin/students.php') ?>" class="sidebar-link"><i class="fa-solid fa-user-graduate"></i> Students Directory</a>
            <a href="<?= url('admin/memberships.php') ?>" class="sidebar-link"><i class="fa-solid fa-user-check"></i> Club Applications</a>
            <a href="<?= url('admin/events.php') ?>" class="sidebar-link"><i class="fa-solid fa-calendar-days"></i> Events Management</a>
            <a href="<?= url('admin/event-registrations.php') ?>" class="sidebar-link"><i class="fa-solid fa-ticket"></i> Event Registrations</a>
            <a href="<?= url('admin/meetings.php') ?>" class="sidebar-link"><i class="fa-solid fa-handshake"></i> Meetings (MOM)</a>
            <a href="<?= url('admin/achievements.php') ?>" class="sidebar-link active"><i class="fa-solid fa-trophy"></i> Achievements</a>
            <a href="<?= url('admin/announcements.php') ?>" class="sidebar-link"><i class="fa-solid fa-bullhorn"></i> Announcements</a>
            <a href="<?= url('admin/gallery.php') ?>" class="sidebar-link"><i class="fa-solid fa-images"></i> Media Gallery</a>
            <a href="<?= url('admin/leaderboard.php') ?>" class="sidebar-link"><i class="fa-solid fa-chart-line"></i> Manage Rankings</a>
            <a href="<?= url('admin/reports.php') ?>" class="sidebar-link"><i class="fa-solid fa-file-invoice"></i> Reports &amp; Audit</a>
        </nav>
    </div>

    <!-- Content -->
    <div class="dashboard-content">
        <?php if ($action === 'create' || $action === 'edit'): ?>
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold text-navy mb-0">
                        <?= ($action === 'edit') ? 'Edit Achievement Record' : 'Record Achievement / Award' ?>
                    </h4>
                    <a href="<?= url('admin/achievements.php') ?>" class="btn btn-outline-secondary btn-sm">Cancel</a>
                </div>

                <form method="POST" action="<?= url('admin/achievements.php' . ($action === 'edit' ? '?action=edit&id=' . $achId : '?action=create')) ?>" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold text-navy small">Achievement Title *</label>
                            <input type="text" name="title" class="form-control" value="<?= e($editAch['title'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Category *</label>
                            <select name="category" class="form-select" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= e($cat) ?>" <?= (isset($editAch) && $editAch['category'] === $cat) ? 'selected' : '' ?>><?= e($cat) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Department</label>
                            <select name="department_id" class="form-select">
                                <option value="">-- University General --</option>
                                <?php foreach ($departments as $d): ?>
                                    <option value="<?= $d['id'] ?>" <?= (isset($editAch) && $editAch['department_id'] == $d['id']) ? 'selected' : '' ?>><?= e($d['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Club / Society</label>
                            <select name="club_id" class="form-select">
                                <option value="">-- Direct Student / Independent --</option>
                                <?php foreach ($clubs as $c): ?>
                                    <option value="<?= $c['id'] ?>" <?= (isset($editAch) && $editAch['club_id'] == $c['id']) ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Recipient Name *</label>
                            <input type="text" name="recipient_name" class="form-control" value="<?= e($editAch['recipient_name'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Event / Competition Name *</label>
                            <input type="text" name="event_name" class="form-control" value="<?= e($editAch['event_name'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Award Position *</label>
                            <input type="text" name="award_position" class="form-control" value="<?= e($editAch['award_position'] ?? '1st Place') ?>" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Date of Achievement *</label>
                            <input type="date" name="achievement_date" class="form-control" value="<?= e($editAch['achievement_date'] ?? date('Y-m-d')) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Certificate / Trophy Photo</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-navy small">Achievement Description *</label>
                        <textarea name="description" class="form-control" rows="4" required><?= e($editAch['description'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-akal py-2.5 px-4 fw-bold">
                        <i class="fa-solid fa-floppy-disk me-2"></i> Save Achievement
                    </button>
                </form>
            </div>
        <?php else: ?>
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold text-navy mb-0">
                        <i class="fa-solid fa-trophy text-gold me-2"></i>Hall of Fame Achievements (<?= count($achievements) ?>)
                    </h5>
                    <a href="<?= url('admin/achievements.php?action=create') ?>" class="btn btn-akal btn-sm">
                        <i class="fa-solid fa-plus me-1"></i> Add Achievement
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light text-muted">
                            <tr>
                                <th>Title</th>
                                <th>Recipient</th>
                                <th>Event</th>
                                <th>Position</th>
                                <th>Date</th>
                                <th class="text-end">Actions</th>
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
                                        <a href="<?= url('admin/achievements.php?action=edit&id=' . $ach['id']) ?>" class="btn btn-sm btn-outline-primary py-1 px-2" title="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <a href="<?= url('admin/achievements.php?action=delete&id=' . $ach['id']) ?>" class="btn btn-sm btn-outline-danger py-1 px-2" title="Delete" onclick="return confirm('Delete this achievement?')">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
