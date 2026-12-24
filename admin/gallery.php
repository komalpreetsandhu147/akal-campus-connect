<?php
/**
 * AKAL CAMPUS CONNECT - Admin: Media & Photo Gallery Management
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$pageTitle = 'Manage Gallery - AKAL CAMPUS CONNECT';
$action = $_GET['action'] ?? 'list';
$photoId = (int)($_GET['id'] ?? 0);

if ($action === 'delete' && $photoId > 0) {
    db_query("DELETE FROM gallery WHERE id = ?", [$photoId]);
    set_flash('success', 'Photograph deleted from gallery.');
    redirect('admin/gallery.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (verify_csrf()) {
        $title = trim($_POST['title'] ?? '');
        $category = trim($_POST['category'] ?? 'Events');
        $deptId = !empty($_POST['department_id']) ? (int)$_POST['department_id'] : null;
        $clubId = !empty($_POST['club_id']) ? (int)$_POST['club_id'] : null;
        $caption = trim($_POST['caption'] ?? '');

        $img = upload_media('photo', 'gallery');

        if (empty($title) || !$img) {
            set_flash('danger', 'Please provide a title and select a photo file.');
        } else {
            db_query("INSERT INTO gallery (title, image_path, category, department_id, club_id, caption) 
                      VALUES (?, ?, ?, ?, ?, ?)", [
                $title, $img, $category, $deptId, $clubId, $caption
            ]);
            set_flash('success', 'Photograph uploaded successfully to university gallery!');
            redirect('admin/gallery.php');
        }
    }
}

$photos = db_fetch_all("SELECT g.*, d.name AS department_name, c.name AS club_name 
                        FROM gallery g 
                        LEFT JOIN departments d ON g.department_id = d.id 
                        LEFT JOIN clubs c ON g.club_id = c.id 
                        ORDER BY g.id DESC");

$departments = db_fetch_all("SELECT id, name FROM departments ORDER BY name ASC");
$clubs = db_fetch_all("SELECT id, name FROM clubs ORDER BY name ASC");
$categories = [
    'Departments', 'Clubs', 'Events', 'Meetings', 'Award ceremonies', 'Cultural activities'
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
            <a href="<?= url('admin/achievements.php') ?>" class="sidebar-link"><i class="fa-solid fa-trophy"></i> Achievements</a>
            <a href="<?= url('admin/announcements.php') ?>" class="sidebar-link"><i class="fa-solid fa-bullhorn"></i> Announcements</a>
            <a href="<?= url('admin/gallery.php') ?>" class="sidebar-link active"><i class="fa-solid fa-images"></i> Media Gallery</a>
            <a href="<?= url('admin/leaderboard.php') ?>" class="sidebar-link"><i class="fa-solid fa-chart-line"></i> Manage Rankings</a>
            <a href="<?= url('admin/reports.php') ?>" class="sidebar-link"><i class="fa-solid fa-file-invoice"></i> Reports &amp; Audit</a>
        </nav>
    </div>

    <!-- Content -->
    <div class="dashboard-content">
        <!-- Upload Form -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
            <h5 class="fw-bold text-navy mb-3"><i class="fa-solid fa-cloud-arrow-up text-royal me-2"></i>Upload Photo to University Gallery</h5>
            <form method="POST" action="<?= url('admin/gallery.php') ?>" enctype="multipart/form-data" class="row g-3">
                <?= csrf_field() ?>

                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-navy">Photo Title *</label>
                    <input type="text" name="title" class="form-control form-control-sm" required placeholder="e.g. Science Day Lab Exhibition">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-navy">Category *</label>
                    <select name="category" class="form-select form-select-sm" required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= e($cat) ?>"><?= e($cat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-navy">Department</label>
                    <select name="department_id" class="form-select form-select-sm">
                        <option value="">-- None --</option>
                        <?php foreach ($departments as $d): ?>
                            <option value="<?= $d['id'] ?>"><?= e($d['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-navy">Club</label>
                    <select name="club_id" class="form-select form-select-sm">
                        <option value="">-- None --</option>
                        <?php foreach ($clubs as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= e($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-navy">Image File *</label>
                    <input type="file" name="photo" class="form-control form-control-sm" accept="image/*" required>
                </div>
                <div class="col-md-9">
                    <input type="text" name="caption" class="form-control form-control-sm" placeholder="Caption description (optional)">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-akal btn-sm w-100">
                        <i class="fa-solid fa-upload me-1"></i> Upload Image
                    </button>
                </div>
            </form>
        </div>

        <!-- Gallery Grid -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <h5 class="fw-bold text-navy mb-4"><i class="fa-solid fa-images text-royal me-2"></i>Campus Media Repository (<?= count($photos) ?>)</h5>
            <div class="row g-3">
                <?php foreach ($photos as $p): ?>
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <div class="card border rounded-3 overflow-hidden h-100 shadow-sm">
                            <img src="<?= e(upload_url($p['image_path'])) ?>" alt="" class="w-100 object-fit-cover" style="height: 140px;">
                            <div class="p-2.5 d-flex flex-column flex-grow-1">
                                <span class="badge bg-royal-light text-royal align-self-start mb-1" style="font-size: 0.68rem;"><?= e($p['category']) ?></span>
                                <div class="fw-bold text-navy small text-truncate mb-1"><?= e($p['title']) ?></div>
                                <div class="text-muted small text-truncate flex-grow-1" style="font-size: 0.72rem;"><?= e($p['caption'] ?? '') ?></div>
                                <div class="pt-2 mt-2 border-top text-end">
                                    <a href="<?= url('admin/gallery.php?action=delete&id=' . $p['id']) ?>" class="btn btn-sm btn-outline-danger py-0 px-2" style="font-size: 0.75rem;" onclick="return confirm('Delete this photograph?')">
                                        <i class="fa-solid fa-trash"></i> Delete
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
