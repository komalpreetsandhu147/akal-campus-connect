<?php
/**
 * AKAL CAMPUS CONNECT - Club President: Manage Club Profile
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
$pageTitle = 'Manage Club Profile - ' . e($club['name']);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Security verification failed.';
    } else {
        $intro = trim($_POST['introduction'] ?? '');
        $objectives = trim($_POST['objectives'] ?? '');
        $presidentName = trim($_POST['president_name'] ?? '');
        $vpName = trim($_POST['vice_president_name'] ?? '');
        $facultyCoord = trim($_POST['faculty_coordinator'] ?? '');
        $schedule = trim($_POST['meeting_schedule'] ?? '');
        $room = trim($_POST['room_location'] ?? '');
        $email = trim($_POST['contact_email'] ?? '');
        $phone = trim($_POST['contact_phone'] ?? '');

        // Upload logo / banner
        $logo = upload_media('logo', 'clubs');
        $banner = upload_media('banner', 'clubs');

        if (empty($intro) || empty($objectives) || empty($presidentName)) {
            $errors[] = 'Please fill in all core fields.';
        } else {
            $updateSql = "UPDATE clubs SET introduction = ?, objectives = ?, president_name = ?, vice_president_name = ?, 
                          faculty_coordinator = ?, meeting_schedule = ?, room_location = ?, contact_email = ?, contact_phone = ?";
            $params = [$intro, $objectives, $presidentName, $vpName, $facultyCoord, $schedule, $room, $email, $phone];

            if ($logo) {
                $updateSql .= ", logo = ?";
                $params[] = $logo;
            }
            if ($banner) {
                $updateSql .= ", banner = ?";
                $params[] = $banner;
            }

            $updateSql .= " WHERE id = ?";
            $params[] = $clubId;

            db_query($updateSql, $params);
            set_flash('success', 'Club profile details updated successfully!');
            redirect('president/my-club.php');
        }
    }
}

// Refresh club
$club = get_president_club();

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
            <a href="<?= url('president/my-club.php') ?>" class="sidebar-link active"><i class="fa-solid fa-shield-halved"></i> Club Profile</a>
            <a href="<?= url('president/members.php') ?>" class="sidebar-link"><i class="fa-solid fa-users"></i> Member Requests</a>
            <a href="<?= url('president/events.php') ?>" class="sidebar-link"><i class="fa-solid fa-calendar-plus"></i> Club Events</a>
            <a href="<?= url('president/event-reports.php') ?>" class="sidebar-link"><i class="fa-solid fa-file-lines"></i> Event Reports</a>
            <a href="<?= url('president/meetings.php') ?>" class="sidebar-link"><i class="fa-solid fa-handshake"></i> Meetings</a>
            <a href="<?= url('president/achievements.php') ?>" class="sidebar-link"><i class="fa-solid fa-trophy"></i> Achievements</a>
            <a href="<?= url('president/gallery.php') ?>" class="sidebar-link"><i class="fa-solid fa-images"></i> Club Gallery</a>
        </nav>
    </div>

    <!-- Content -->
    <div class="dashboard-content">
        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
            <h4 class="fw-bold text-navy mb-4 d-flex align-items-center gap-2">
                <i class="fa-solid fa-shield-halved text-royal"></i> Edit Club Profile &amp; Contact Info
            </h4>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger rounded-3 small mb-4">
                    <ul class="mb-0 ps-3">
                        <?php foreach ($errors as $e): ?>
                            <li><?= e($e) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= url('president/my-club.php') ?>" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-navy small">Club Name</label>
                        <input type="text" class="form-control bg-light" value="<?= e($club['name']) ?>" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-navy small">Parent Department</label>
                        <input type="text" class="form-control bg-light" value="<?= e($club['department_name']) ?>" readonly>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-navy small">Update Logo</label>
                        <input type="file" name="logo" class="form-control" accept="image/*">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-navy small">Update Banner Cover</label>
                        <input type="file" name="banner" class="form-control" accept="image/*">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold text-navy small">Club Introduction</label>
                    <textarea name="introduction" class="form-control" rows="3" required><?= e($club['introduction']) ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold text-navy small">Club Objectives &amp; Mission</label>
                    <textarea name="objectives" class="form-control" rows="4" required><?= e($club['objectives']) ?></textarea>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-navy small">President Name</label>
                        <input type="text" name="president_name" class="form-control" value="<?= e($club['president_name']) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-navy small">Vice President Name</label>
                        <input type="text" name="vice_president_name" class="form-control" value="<?= e($club['vice_president_name']) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-navy small">Faculty Coordinator</label>
                        <input type="text" name="faculty_coordinator" class="form-control" value="<?= e($club['faculty_coordinator']) ?>" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-navy small">Regular Meeting Schedule</label>
                        <input type="text" name="meeting_schedule" class="form-control" value="<?= e($club['meeting_schedule']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-navy small">Room / Activity Location</label>
                        <input type="text" name="room_location" class="form-control" value="<?= e($club['room_location']) ?>">
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-navy small">Contact Email</label>
                        <input type="email" name="contact_email" class="form-control" value="<?= e($club['contact_email']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-navy small">Contact Phone Number</label>
                        <input type="tel" name="contact_phone" class="form-control" value="<?= e($club['contact_phone']) ?>" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-akal py-2.5 px-4 fw-bold">
                    <i class="fa-solid fa-floppy-disk me-2"></i> Save Profile Details
                </button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
