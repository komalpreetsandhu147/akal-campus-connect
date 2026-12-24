<?php
/**
 * AKAL CAMPUS CONNECT - Admin: Clubs Management (CRUD)
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$pageTitle = 'Manage Clubs - AKAL CAMPUS CONNECT';
$action = $_GET['action'] ?? 'list';
$clubId = (int)($_GET['id'] ?? 0);
$errors = [];

// Handle Delete
if ($action === 'delete' && $clubId > 0) {
    db_query("DELETE FROM clubs WHERE id = ?", [$clubId]);
    set_flash('success', 'Club removed successfully.');
    redirect('admin/clubs.php');
}

// Handle Form POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Security token invalid.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $deptId = (int)($_POST['department_id'] ?? 0);
        $presidentUserId = !empty($_POST['president_user_id']) ? (int)$_POST['president_user_id'] : null;
        $category = trim($_POST['category'] ?? 'Technical');
        $intro = trim($_POST['introduction'] ?? '');
        $objectives = trim($_POST['objectives'] ?? '');
        $presName = trim($_POST['president_name'] ?? '');
        $vpName = trim($_POST['vice_president_name'] ?? '');
        $facultyCoord = trim($_POST['faculty_coordinator'] ?? '');
        $email = trim($_POST['contact_email'] ?? '');
        $phone = trim($_POST['contact_phone'] ?? '');
        $schedule = trim($_POST['meeting_schedule'] ?? '');
        $room = trim($_POST['room_location'] ?? '');
        $points = (int)($_POST['points'] ?? 100);
        $status = trim($_POST['status'] ?? 'active');

        $logo = upload_media('logo', 'clubs');
        $banner = upload_media('banner', 'clubs');

        if (empty($name) || empty($deptId) || empty($intro) || empty($presName)) {
            $errors[] = 'Please fill in all mandatory fields.';
        } else {
            $slug = slugify($name);

            if ($clubId > 0) {
                // Update
                $sql = "UPDATE clubs SET name = ?, slug = ?, department_id = ?, president_user_id = ?, category = ?, 
                        introduction = ?, objectives = ?, president_name = ?, vice_president_name = ?, faculty_coordinator = ?, 
                        contact_email = ?, contact_phone = ?, meeting_schedule = ?, room_location = ?, points = ?, status = ?";
                $params = [$name, $slug, $deptId, $presidentUserId, $category, $intro, $objectives, $presName, $vpName, $facultyCoord, $email, $phone, $schedule, $room, $points, $status];

                if ($logo) {
                    $sql .= ", logo = ?";
                    $params[] = $logo;
                }
                if ($banner) {
                    $sql .= ", banner = ?";
                    $params[] = $banner;
                }
                $sql .= " WHERE id = ?";
                $params[] = $clubId;

                db_query($sql, $params);
                set_flash('success', 'Club details updated successfully!');
            } else {
                // Insert
                $logoPath = $logo ?? 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=400&auto=format&fit=crop';
                $bannerPath = $banner ?? 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?w=1200&auto=format&fit=crop';

                db_query("INSERT INTO clubs (name, slug, department_id, president_user_id, logo, banner, category, introduction, objectives, president_name, vice_president_name, faculty_coordinator, contact_email, contact_phone, meeting_schedule, room_location, points, status) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", [
                    $name, $slug, $deptId, $presidentUserId, $logoPath, $bannerPath, $category, $intro, $objectives, $presName, $vpName, $facultyCoord, $email, $phone, $schedule, $room, $points, $status
                ]);
                set_flash('success', 'New club successfully added!');
            }
            redirect('admin/clubs.php');
        }
    }
}

$editClub = null;
if ($action === 'edit' && $clubId > 0) {
    $editClub = db_fetch("SELECT * FROM clubs WHERE id = ?", [$clubId]);
}

$clubs = db_fetch_all("SELECT c.*, d.name AS department_name, d.code AS dept_code 
                       FROM clubs c 
                       JOIN departments d ON c.department_id = d.id 
                       ORDER BY c.points DESC");

$departments = db_fetch_all("SELECT id, name, code FROM departments ORDER BY name ASC");
$presidents = db_fetch_all("SELECT id, name, email FROM users WHERE role = 'president' ORDER BY name ASC");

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
            <a href="<?= url('admin/clubs.php') ?>" class="sidebar-link active"><i class="fa-solid fa-users-gear"></i> Clubs Management</a>
            <a href="<?= url('admin/presidents.php') ?>" class="sidebar-link"><i class="fa-solid fa-crown"></i> Club Presidents</a>
            <a href="<?= url('admin/students.php') ?>" class="sidebar-link"><i class="fa-solid fa-user-graduate"></i> Students Directory</a>
            <a href="<?= url('admin/memberships.php') ?>" class="sidebar-link"><i class="fa-solid fa-user-check"></i> Club Applications</a>
            <a href="<?= url('admin/events.php') ?>" class="sidebar-link"><i class="fa-solid fa-calendar-days"></i> Events Management</a>
            <a href="<?= url('admin/event-registrations.php') ?>" class="sidebar-link"><i class="fa-solid fa-ticket"></i> Event Registrations</a>
            <a href="<?= url('admin/meetings.php') ?>" class="sidebar-link"><i class="fa-solid fa-handshake"></i> Meetings (MOM)</a>
            <a href="<?= url('admin/achievements.php') ?>" class="sidebar-link"><i class="fa-solid fa-trophy"></i> Achievements</a>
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
                        <?= ($action === 'edit') ? 'Edit Club: ' . e($editClub['name']) : 'Register New Student Club' ?>
                    </h4>
                    <a href="<?= url('admin/clubs.php') ?>" class="btn btn-outline-secondary btn-sm">Cancel</a>
                </div>

                <form method="POST" action="<?= url('admin/clubs.php' . ($action === 'edit' ? '?action=edit&id=' . $clubId : '?action=create')) ?>" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Club Name *</label>
                            <input type="text" name="name" class="form-control" value="<?= e($editClub['name'] ?? '') ?>" placeholder="e.g. CodeAkal Tech & Coding Society" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Parent Department *</label>
                            <select name="department_id" class="form-select" required>
                                <option value="">Select Department</option>
                                <?php foreach ($departments as $d): ?>
                                    <option value="<?= $d['id'] ?>" <?= (isset($editClub) && $editClub['department_id'] == $d['id']) ? 'selected' : '' ?>>
                                        <?= e($d['name']) ?> (<?= e($d['code']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Category *</label>
                            <select name="category" class="form-select" required>
                                <option value="Technical" <?= (isset($editClub) && $editClub['category'] === 'Technical') ? 'selected' : '' ?>>Technical</option>
                                <option value="Cultural" <?= (isset($editClub) && $editClub['category'] === 'Cultural') ? 'selected' : '' ?>>Cultural</option>
                                <option value="Business" <?= (isset($editClub) && $editClub['category'] === 'Business') ? 'selected' : '' ?>>Business</option>
                                <option value="Science" <?= (isset($editClub) && $editClub['category'] === 'Science') ? 'selected' : '' ?>>Science</option>
                                <option value="Academic" <?= (isset($editClub) && $editClub['category'] === 'Academic') ? 'selected' : '' ?>>Academic</option>
                                <option value="Sports" <?= (isset($editClub) && $editClub['category'] === 'Sports') ? 'selected' : '' ?>>Sports</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Assign President Account</label>
                            <select name="president_user_id" class="form-select">
                                <option value="">-- No President Account Assigned --</option>
                                <?php foreach ($presidents as $p): ?>
                                    <option value="<?= $p['id'] ?>" <?= (isset($editClub) && $editClub['president_user_id'] == $p['id']) ? 'selected' : '' ?>>
                                        <?= e($p['name']) ?> (<?= e($p['email']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Initial Merit Points</label>
                            <input type="number" name="points" class="form-control" value="<?= e($editClub['points'] ?? 100) ?>">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Club Logo</label>
                            <input type="file" name="logo" class="form-control" accept="image/*">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Cover Banner</label>
                            <input type="file" name="banner" class="form-control" accept="image/*">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-navy small">Club Introduction *</label>
                        <textarea name="introduction" class="form-control" rows="3" required><?= e($editClub['introduction'] ?? '') ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-navy small">Club Objectives *</label>
                        <textarea name="objectives" class="form-control" rows="3" required><?= e($editClub['objectives'] ?? '') ?></textarea>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">President Display Name *</label>
                            <input type="text" name="president_name" class="form-control" value="<?= e($editClub['president_name'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Vice President Name</label>
                            <input type="text" name="vice_president_name" class="form-control" value="<?= e($editClub['vice_president_name'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Faculty Coordinator</label>
                            <input type="text" name="faculty_coordinator" class="form-control" value="<?= e($editClub['faculty_coordinator'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Contact Email</label>
                            <input type="email" name="contact_email" class="form-control" value="<?= e($editClub['contact_email'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Contact Phone</label>
                            <input type="tel" name="contact_phone" class="form-control" value="<?= e($editClub['contact_phone'] ?? '') ?>" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Meeting Schedule</label>
                            <input type="text" name="meeting_schedule" class="form-control" value="<?= e($editClub['meeting_schedule'] ?? 'Every Wednesday 4:00 PM') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Room Location</label>
                            <input type="text" name="room_location" class="form-control" value="<?= e($editClub['room_location'] ?? 'Block A, Activity Hub') ?>">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-akal py-2.5 px-4 fw-bold">
                        <i class="fa-solid fa-floppy-disk me-2"></i> Save Club Information
                    </button>
                </form>
            </div>
        <?php else: ?>
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold text-navy mb-0">
                        <i class="fa-solid fa-users-gear text-royal me-2"></i>Registered Student Clubs (<?= count($clubs) ?>)
                    </h5>
                    <a href="<?= url('admin/clubs.php?action=create') ?>" class="btn btn-akal btn-sm">
                        <i class="fa-solid fa-plus me-1"></i> New Club
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light text-muted">
                            <tr>
                                <th>Club Name</th>
                                <th>Department</th>
                                <th>Category</th>
                                <th>President</th>
                                <th>Points</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($clubs as $c): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="<?= e(upload_url($c['logo'])) ?>" alt="" class="rounded-circle object-fit-cover shadow-sm" style="width: 36px; height: 36px;">
                                            <span class="fw-bold text-navy"><?= e($c['name']) ?></span>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-royal-light text-royal"><?= e($c['dept_code']) ?></span></td>
                                    <td><span class="badge bg-light text-dark border"><?= e($c['category']) ?></span></td>
                                    <td><?= e($c['president_name']) ?></td>
                                    <td><span class="points-pill py-0.5 px-2"><?= $c['points'] ?> pts</span></td>
                                    <td><span class="badge bg-success"><?= ucfirst($c['status']) ?></span></td>
                                    <td class="text-end">
                                        <a href="<?= url('clubs/view.php?id=' . $c['id']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary py-1 px-2" title="Public Profile">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                        <a href="<?= url('admin/clubs.php?action=edit&id=' . $c['id']) ?>" class="btn btn-sm btn-outline-primary py-1 px-2" title="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <a href="<?= url('admin/clubs.php?action=delete&id=' . $c['id']) ?>" class="btn btn-sm btn-outline-danger py-1 px-2" title="Delete" onclick="return confirm('Delete this club?')">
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
