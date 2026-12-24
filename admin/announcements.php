<?php
/**
 * AKAL CAMPUS CONNECT - Admin: Announcements & Circulars Management
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$pageTitle = 'Manage Announcements - AKAL CAMPUS CONNECT';
$action = $_GET['action'] ?? 'list';
$noticeId = (int)($_GET['id'] ?? 0);
$errors = [];

// Handle Delete
if ($action === 'delete' && $noticeId > 0) {
    db_query("DELETE FROM announcements WHERE id = ?", [$noticeId]);
    set_flash('success', 'Notice removed.');
    redirect('admin/announcements.php');
}

// Handle Form POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Security token invalid.';
    } else {
        $title = trim($_POST['title'] ?? '');
        $category = trim($_POST['category'] ?? 'Important university updates');
        $deptId = !empty($_POST['department_id']) ? (int)$_POST['department_id'] : null;
        $content = trim($_POST['content'] ?? '');
        $isPinned = isset($_POST['is_pinned']) ? 1 : 0;
        $publishedDate = trim($_POST['published_date'] ?? date('Y-m-d'));
        $status = trim($_POST['status'] ?? 'published');

        if (empty($title) || empty($content)) {
            $errors[] = 'Please fill in the title and content.';
        } else {
            if ($noticeId > 0) {
                db_query("UPDATE announcements SET title = ?, category = ?, department_id = ?, content = ?, is_pinned = ?, published_date = ?, status = ? WHERE id = ?", [
                    $title, $category, $deptId, $content, $isPinned, $publishedDate, $status, $noticeId
                ]);
                set_flash('success', 'Announcement updated successfully!');
            } else {
                db_query("INSERT INTO announcements (title, category, department_id, content, is_pinned, published_date, status) VALUES (?, ?, ?, ?, ?, ?, ?)", [
                    $title, $category, $deptId, $content, $isPinned, $publishedDate, $status
                ]);
                set_flash('success', 'New announcement published on campus board!');
            }
            redirect('admin/announcements.php');
        }
    }
}

$editNotice = null;
if ($action === 'edit' && $noticeId > 0) {
    $editNotice = db_fetch("SELECT * FROM announcements WHERE id = ?", [$noticeId]);
}

$announcements = db_fetch_all("SELECT a.*, d.name AS department_name 
                               FROM announcements a 
                               LEFT JOIN departments d ON a.department_id = d.id 
                               ORDER BY a.is_pinned DESC, a.published_date DESC");

$departments = db_fetch_all("SELECT id, name FROM departments ORDER BY name ASC");
$categories = [
    'Upcoming registrations', 'New club openings', 'Event announcements',
    'Meeting notices', 'Results', 'Important university updates'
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
            <a href="<?= url('admin/announcements.php') ?>" class="sidebar-link active"><i class="fa-solid fa-bullhorn"></i> Announcements</a>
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
                        <?= ($action === 'edit') ? 'Edit Announcement' : 'Publish University Notice' ?>
                    </h4>
                    <a href="<?= url('admin/announcements.php') ?>" class="btn btn-outline-secondary btn-sm">Cancel</a>
                </div>

                <form method="POST" action="<?= url('admin/announcements.php' . ($action === 'edit' ? '?action=edit&id=' . $noticeId : '?action=create')) ?>">
                    <?= csrf_field() ?>

                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold text-navy small">Notice Title *</label>
                            <input type="text" name="title" class="form-control" value="<?= e($editNotice['title'] ?? '') ?>" placeholder="e.g. Registrations Live for Annual Hackathon" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-navy small">Category *</label>
                            <select name="category" class="form-select" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= e($cat) ?>" <?= (isset($editNotice) && $editNotice['category'] === $cat) ? 'selected' : '' ?>><?= e($cat) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-navy small">Department (Optional)</label>
                            <select name="department_id" class="form-select">
                                <option value="">-- Central University Board --</option>
                                <?php foreach ($departments as $d): ?>
                                    <option value="<?= $d['id'] ?>" <?= (isset($editNotice) && $editNotice['department_id'] == $d['id']) ? 'selected' : '' ?>><?= e($d['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-navy small">Published Date</label>
                            <input type="date" name="published_date" class="form-control" value="<?= e($editNotice['published_date'] ?? date('Y-m-d')) ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-navy small">Status</label>
                            <select name="status" class="form-select">
                                <option value="published" <?= (isset($editNotice) && $editNotice['status'] === 'published') ? 'selected' : '' ?>>Published</option>
                                <option value="draft" <?= (isset($editNotice) && $editNotice['status'] === 'draft') ? 'selected' : '' ?>>Draft</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-navy small">Announcement Content *</label>
                        <textarea name="content" class="form-control" rows="5" required placeholder="Write the full circular / notification text..."><?= e($editNotice['content'] ?? '') ?></textarea>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="is_pinned" id="pinNotice" value="1" <?= (isset($editNotice) && $editNotice['is_pinned']) ? 'checked' : '' ?>>
                        <label class="form-check-label fw-semibold text-navy small" for="pinNotice">
                            <i class="fa-solid fa-thumbtack text-gold me-1"></i> Pin this notice to the top of the campus bulletin board &amp; home ticker
                        </label>
                    </div>

                    <button type="submit" class="btn btn-akal py-2.5 px-4 fw-bold">
                        <i class="fa-solid fa-bullhorn me-2"></i> Publish Announcement
                    </button>
                </form>
            </div>
        <?php else: ?>
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold text-navy mb-0">
                        <i class="fa-solid fa-bullhorn text-royal me-2"></i>Campus Notices &amp; Bulletins (<?= count($announcements) ?>)
                    </h5>
                    <a href="<?= url('admin/announcements.php?action=create') ?>" class="btn btn-akal btn-sm">
                        <i class="fa-solid fa-plus me-1"></i> New Notice
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light text-muted">
                            <tr>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Date</th>
                                <th>Pinned</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($announcements as $a): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold text-navy"><?= e($a['title']) ?></div>
                                    </td>
                                    <td><span class="badge bg-royal-light text-royal"><?= e($a['category']) ?></span></td>
                                    <td><?= format_date($a['published_date']) ?></td>
                                    <td>
                                        <?php if ($a['is_pinned']): ?>
                                            <span class="badge bg-warning text-dark"><i class="fa-solid fa-thumbtack"></i> Pinned</span>
                                        <?php else: ?>
                                            <span class="text-muted">No</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><span class="badge bg-success"><?= ucfirst($a['status']) ?></span></td>
                                    <td class="text-end">
                                        <a href="<?= url('admin/announcements.php?action=edit&id=' . $a['id']) ?>" class="btn btn-sm btn-outline-primary py-1 px-2" title="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <a href="<?= url('admin/announcements.php?action=delete&id=' . $a['id']) ?>" class="btn btn-sm btn-outline-danger py-1 px-2" title="Delete" onclick="return confirm('Delete this announcement?')">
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
