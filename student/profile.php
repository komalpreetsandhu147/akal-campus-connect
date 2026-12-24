<?php
/**
 * AKAL CAMPUS CONNECT - Student Profile Settings
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('student');

$pageTitle = 'Profile Settings - AKAL CAMPUS CONNECT';
$userId = current_user_id();
$student = get_student_profile($userId);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Security token invalid.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $semester = trim($_POST['semester'] ?? '');
        $skills = trim($_POST['skills'] ?? '');
        $bio = trim($_POST['bio'] ?? '');
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (empty($name)) {
            $errors[] = 'Name is required.';
        }

        // Handle Avatar Upload
        $avatarPath = null;
        if (!empty($_FILES['avatar']['name'])) {
            $uploaded = upload_media('avatar', 'avatars');
            if ($uploaded) {
                $avatarPath = $uploaded;
                $_SESSION['user_avatar'] = $avatarPath;
            }
        }

        if (empty($errors)) {
            // Update users table
            if ($avatarPath) {
                db_query("UPDATE users SET name = ?, phone = ?, avatar = ? WHERE id = ?", [$name, $phone, $avatarPath, $userId]);
            } else {
                db_query("UPDATE users SET name = ?, phone = ? WHERE id = ?", [$name, $phone, $userId]);
            }
            $_SESSION['user_name'] = $name;

            // Update students table
            db_query("UPDATE students SET semester = ?, skills = ?, bio = ? WHERE user_id = ?", [$semester, $skills, $bio, $userId]);

            // Password update if filled
            if (!empty($newPassword)) {
                if (strlen($newPassword) < 6) {
                    $errors[] = 'New password must be at least 6 characters.';
                } elseif ($newPassword !== $confirmPassword) {
                    $errors[] = 'Passwords do not match.';
                } else {
                    $hash = password_hash($newPassword, PASSWORD_BCRYPT);
                    db_query("UPDATE users SET password = ? WHERE id = ?", [$hash, $userId]);
                }
            }

            if (empty($errors)) {
                set_flash('success', 'Your student profile has been successfully updated.');
                redirect('student/profile.php');
            }
        }
    }
}

// Refresh student profile data
$student = get_student_profile($userId);

require_once __DIR__ . '/../includes/header.php';
?>

<div class="py-5 bg-soft">
    <div class="container py-2">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                    <h4 class="fw-bold text-navy mb-4 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-user-gear text-royal"></i> Student Profile Settings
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

                    <form method="POST" action="<?= url('student/profile.php') ?>" enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <div class="d-flex align-items-center gap-4 mb-4 pb-4 border-bottom">
                            <img src="<?= e(upload_url($student['avatar'])) ?>" alt="Avatar" class="rounded-circle object-fit-cover shadow-sm border border-2 border-primary" style="width: 80px; height: 80px;">
                            <div>
                                <label class="form-label fw-semibold text-navy small mb-1">Update Profile Picture</label>
                                <input type="file" name="avatar" class="form-control form-control-sm" accept="image/*">
                                <span class="text-muted" style="font-size: 0.75rem;">JPG, PNG or WEBP (Max 5MB)</span>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-navy small">Full Name</label>
                                <input type="text" name="name" class="form-control" value="<?= e($student['name']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-navy small">University Reg. Number</label>
                                <input type="text" class="form-control bg-light" value="<?= e($student['reg_no']) ?>" readonly>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-navy small">Institutional Email</label>
                                <input type="email" class="form-control bg-light" value="<?= e($student['email']) ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-navy small">Phone / WhatsApp</label>
                                <input type="tel" name="phone" class="form-control" value="<?= e($student['phone']) ?>">
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-navy small">Academic Department</label>
                                <input type="text" class="form-control bg-light" value="<?= e($student['department_name']) ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-navy small">Semester</label>
                                <select name="semester" class="form-select">
                                    <?php 
                                    $semesters = ['1st Semester', '2nd Semester', '3rd Semester', '4th Semester', '5th Semester', '6th Semester', '7th Semester', '8th Semester'];
                                    foreach ($semesters as $s): ?>
                                        <option value="<?= $s ?>" <?= ($student['semester'] === $s) ? 'selected' : '' ?>><?= $s ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-navy small">Skills &amp; Interests</label>
                            <input type="text" name="skills" class="form-control" value="<?= e($student['skills'] ?? '') ?>" placeholder="e.g. React, Python, Public Speaking, Photography">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-navy small">Student Bio / Summary</label>
                            <textarea name="bio" class="form-control" rows="3"><?= e($student['bio'] ?? '') ?></textarea>
                        </div>

                        <!-- Password Change Section -->
                        <div class="p-3.5 rounded-3 bg-light border mb-4">
                            <h6 class="fw-bold text-navy mb-2"><i class="fa-solid fa-lock text-royal me-2"></i>Change Password (Optional)</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <input type="password" name="new_password" class="form-control form-control-sm" placeholder="New Password (min 6 chars)">
                                </div>
                                <div class="col-md-6">
                                    <input type="password" name="confirm_password" class="form-control form-control-sm" placeholder="Confirm New Password">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-akal py-2.5 px-4 fw-bold">
                            <i class="fa-solid fa-floppy-disk me-2"></i> Save Profile Changes
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
