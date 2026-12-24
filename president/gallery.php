<?php
/**
 * AKAL CAMPUS CONNECT - Club President: Upload Photos to Gallery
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
$pageTitle = 'Club Gallery - ' . e($club['name']);

$action = $_GET['action'] ?? 'list';
$photoId = (int)($_GET['id'] ?? 0);

if ($action === 'delete' && $photoId > 0) {
    db_query("DELETE FROM gallery WHERE id = ? AND club_id = ?", [$photoId, $clubId]);
    set_flash('success', 'Photograph deleted from gallery.');
    redirect('president/gallery.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (verify_csrf()) {
        $title = trim($_POST['title'] ?? '');
        $caption = trim($_POST['caption'] ?? '');
        $category = 'Clubs';

        $img = upload_media('photo', 'gallery');

        if (empty($title) || !$img) {
            set_flash('danger', 'Please provide a title and select a valid image file.');
        } else {
            db_query("INSERT INTO gallery (title, image_path, category, department_id, club_id, caption) 
                      VALUES (?, ?, ?, ?, ?, ?)", [
                $title, $img, $category, $deptId, $clubId, $caption
            ]);
            set_flash('success', 'Photograph uploaded to gallery!');
            redirect('president/gallery.php');
        }
    }
}

$photos = db_fetch_all("SELECT * FROM gallery WHERE club_id = ? ORDER BY id DESC", [$clubId]);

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
            <a href="<?= url('president/achievements.php') ?>" class="sidebar-link"><i class="fa-solid fa-trophy"></i> Achievements</a>
            <a href="<?= url('president/gallery.php') ?>" class="sidebar-link active"><i class="fa-solid fa-images"></i> Club Gallery</a>
        </nav>
    </div>

    <!-- Content -->
    <div class="dashboard-content">
        <!-- Upload Form -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
            <h5 class="fw-bold text-navy mb-3">
                <i class="fa-solid fa-cloud-arrow-up text-royal me-2"></i>Upload Club Photographs
            </h5>
            <form method="POST" action="<?= url('president/gallery.php') ?>" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold text-navy">Photo Title *</label>
                        <input type="text" name="title" class="form-control form-control-sm" placeholder="e.g. Workshop Session with Er. Amanpreet" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-navy">Image File *</label>
                        <input type="file" name="photo" class="form-control form-control-sm" accept="image/*" required>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-akal btn-sm w-100 py-2">
                            <i class="fa-solid fa-upload me-1"></i> Upload
                        </button>
                    </div>
                </div>
                <div class="mt-2">
                    <input type="text" name="caption" class="form-control form-control-sm" placeholder="Short description or caption (optional)">
                </div>
            </form>
        </div>

        <!-- Photos Grid -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <h5 class="fw-bold text-navy mb-4">
                <i class="fa-solid fa-images text-royal me-2"></i>Club Photo Gallery (<?= count($photos) ?>)
            </h5>

            <?php if (!empty($photos)): ?>
                <div class="row g-3">
                    <?php foreach ($photos as $p): ?>
                        <div class="col-sm-6 col-md-4 col-lg-3">
                            <div class="card border rounded-3 overflow-hidden h-100 shadow-sm">
                                <img src="<?= e(upload_url($p['image_path'])) ?>" alt="<?= e($p['title']) ?>" class="w-100 object-fit-cover" style="height: 140px;">
                                <div class="p-2.5 d-flex flex-column flex-grow-1">
                                    <div class="fw-bold text-navy small text-truncate mb-1"><?= e($p['title']) ?></div>
                                    <div class="text-muted small text-truncate flex-grow-1" style="font-size: 0.72rem;"><?= e($p['caption'] ?? '') ?></div>
                                    <div class="pt-2 mt-2 border-top text-end">
                                        <a href="<?= url('president/gallery.php?action=delete&id=' . $p['id']) ?>" class="btn btn-sm btn-outline-danger py-0 px-2" style="font-size: 0.75rem;" onclick="return confirm('Delete this image?')">
                                            <i class="fa-solid fa-trash"></i> Delete
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-muted small py-4 text-center mb-0">No photos uploaded for this club yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
