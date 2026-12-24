<?php
/**
 * AKAL CAMPUS CONNECT - Admin: Departments Management (CRUD)
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$pageTitle = 'Manage Departments - AKAL CAMPUS CONNECT';
$action = $_GET['action'] ?? 'list';
$deptId = (int)($_GET['id'] ?? 0);
$errors = [];

// Handle Delete
if ($action === 'delete' && $deptId > 0) {
    db_query("DELETE FROM departments WHERE id = ?", [$deptId]);
    set_flash('success', 'Department deleted successfully.');
    redirect('admin/departments.php');
}

// Handle Form POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Security token invalid.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $code = strtoupper(trim($_POST['code'] ?? ''));
        $hodName = trim($_POST['hod_name'] ?? '');
        $hodProfile = trim($_POST['hod_profile'] ?? '');
        $facultyCoords = trim($_POST['faculty_coordinators'] ?? '');
        $email = trim($_POST['contact_email'] ?? '');
        $phone = trim($_POST['contact_phone'] ?? '');
        $office = trim($_POST['office_location'] ?? '');
        $intro = trim($_POST['introduction'] ?? '');
        $vision = trim($_POST['vision'] ?? '');
        $mission = trim($_POST['mission'] ?? '');
        $achievements = trim($_POST['achievements'] ?? '');

        $image = upload_media('image', 'departments');
        $hodPhoto = upload_media('hod_photo', 'departments');

        if (empty($name) || empty($code) || empty($hodName) || empty($intro)) {
            $errors[] = 'Please fill in all mandatory fields.';
        } else {
            $slug = slugify($name);

            if ($deptId > 0) {
                // Update
                $sql = "UPDATE departments SET name = ?, code = ?, slug = ?, hod_name = ?, hod_profile = ?, 
                        faculty_coordinators = ?, contact_email = ?, contact_phone = ?, office_location = ?, 
                        introduction = ?, vision = ?, mission = ?, achievements = ?";
                $params = [$name, $code, $slug, $hodName, $hodProfile, $facultyCoords, $email, $phone, $office, $intro, $vision, $mission, $achievements];

                if ($image) {
                    $sql .= ", image = ?";
                    $params[] = $image;
                }
                if ($hodPhoto) {
                    $sql .= ", hod_photo = ?";
                    $params[] = $hodPhoto;
                }
                $sql .= " WHERE id = ?";
                $params[] = $deptId;

                db_query($sql, $params);
                set_flash('success', 'Department details updated successfully!');
            } else {
                // Insert
                $imgPath = $image ?? 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=1000&auto=format&fit=crop';
                $hodPath = $hodPhoto ?? 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=500&auto=format&fit=crop';

                db_query("INSERT INTO departments (name, code, slug, image, introduction, vision, mission, hod_name, hod_photo, hod_profile, faculty_coordinators, contact_email, contact_phone, office_location, achievements) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", [
                    $name, $code, $slug, $imgPath, $intro, $vision, $mission, $hodName, $hodPath, $hodProfile, $facultyCoords, $email, $phone, $office, $achievements
                ]);
                set_flash('success', 'New academic department created successfully!');
            }
            redirect('admin/departments.php');
        }
    }
}

$editDept = null;
if ($action === 'edit' && $deptId > 0) {
    $editDept = db_fetch("SELECT * FROM departments WHERE id = ?", [$deptId]);
}

$departments = db_fetch_all("SELECT d.*, 
                             (SELECT COUNT(*) FROM clubs c WHERE c.department_id = d.id) AS club_count 
                             FROM departments d ORDER BY d.name ASC");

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
            <a href="<?= url('admin/departments.php') ?>" class="sidebar-link active"><i class="fa-solid fa-sitemap"></i> Departments</a>
            <a href="<?= url('admin/clubs.php') ?>" class="sidebar-link"><i class="fa-solid fa-users-gear"></i> Clubs Management</a>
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
                        <?= ($action === 'edit') ? 'Edit Department: ' . e($editDept['name']) : 'Create New Academic Department' ?>
                    </h4>
                    <a href="<?= url('admin/departments.php') ?>" class="btn btn-outline-secondary btn-sm">Cancel</a>
                </div>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger rounded-3 small mb-4">
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $e): ?>
                                <li><?= e($e) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= url('admin/departments.php' . ($action === 'edit' ? '?action=edit&id=' . $deptId : '?action=create')) ?>" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold text-navy small">Department Name *</label>
                            <input type="text" name="name" class="form-control" value="<?= e($editDept['name'] ?? '') ?>" placeholder="e.g. Department of Mechanical Engineering" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Department Code *</label>
                            <input type="text" name="code" class="form-control" value="<?= e($editDept['code'] ?? '') ?>" placeholder="e.g. MECH" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Department Banner Photo</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">HOD Photograph</label>
                            <input type="file" name="hod_photo" class="form-control" accept="image/*">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-navy small">Introduction *</label>
                        <textarea name="introduction" class="form-control" rows="3" required><?= e($editDept['introduction'] ?? '') ?></textarea>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Vision Statement</label>
                            <textarea name="vision" class="form-control" rows="3"><?= e($editDept['vision'] ?? '') ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Mission Statement</label>
                            <textarea name="mission" class="form-control" rows="3"><?= e($editDept['mission'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Head of Department (HOD) Name *</label>
                            <input type="text" name="hod_name" class="form-control" value="<?= e($editDept['hod_name'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">HOD Profile &amp; Qualifications</label>
                            <input type="text" name="hod_profile" class="form-control" value="<?= e($editDept['hod_profile'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-navy small">Faculty Coordinators (Comma-separated)</label>
                        <input type="text" name="faculty_coordinators" class="form-control" value="<?= e($editDept['faculty_coordinators'] ?? '') ?>">
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Contact Email</label>
                            <input type="email" name="contact_email" class="form-control" value="<?= e($editDept['contact_email'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Contact Phone</label>
                            <input type="text" name="contact_phone" class="form-control" value="<?= e($editDept['contact_phone'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Office Location</label>
                            <input type="text" name="office_location" class="form-control" value="<?= e($editDept['office_location'] ?? '') ?>" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-navy small">Department Achievements &amp; Grants</label>
                        <textarea name="achievements" class="form-control" rows="3"><?= e($editDept['achievements'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-akal py-2.5 px-4 fw-bold">
                        <i class="fa-solid fa-floppy-disk me-2"></i> Save Department
                    </button>
                </form>
            </div>
        <?php else: ?>
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold text-navy mb-0">
                        <i class="fa-solid fa-sitemap text-royal me-2"></i>Academic Departments (<?= count($departments) ?>)
                    </h5>
                    <a href="<?= url('admin/departments.php?action=create') ?>" class="btn btn-akal btn-sm">
                        <i class="fa-solid fa-plus me-1"></i> New Department
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light text-muted">
                            <tr>
                                <th>Department</th>
                                <th>Code</th>
                                <th>HOD Name</th>
                                <th>Clubs</th>
                                <th>Contact Email</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($departments as $d): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="<?= e(upload_url($d['image'])) ?>" alt="" class="rounded-2 object-fit-cover shadow-sm" style="width: 38px; height: 38px;">
                                            <span class="fw-bold text-navy"><?= e($d['name']) ?></span>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-royal-light text-royal"><?= e($d['code']) ?></span></td>
                                    <td><?= e($d['hod_name']) ?></td>
                                    <td><span class="badge bg-light text-dark border"><?= $d['club_count'] ?> Clubs</span></td>
                                    <td><?= e($d['contact_email']) ?></td>
                                    <td class="text-end">
                                        <a href="<?= url('departments/view.php?id=' . $d['id']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary py-1 px-2" title="View Public Page">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                        <a href="<?= url('admin/departments.php?action=edit&id=' . $d['id']) ?>" class="btn btn-sm btn-outline-primary py-1 px-2" title="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <a href="<?= url('admin/departments.php?action=delete&id=' . $d['id']) ?>" class="btn btn-sm btn-outline-danger py-1 px-2" title="Delete" onclick="return confirm('Delete this department?')">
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
