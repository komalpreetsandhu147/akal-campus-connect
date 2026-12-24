<?php
/**
 * AKAL CAMPUS CONNECT - Student Registration Portal
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect('student/index.php');
}

$pageTitle = 'Student Registration - AKAL CAMPUS CONNECT';
$departments = db_fetch_all("SELECT id, name, code FROM departments ORDER BY name ASC");
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Invalid or expired session token. Please try again.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $regNo = strtoupper(trim($_POST['reg_no'] ?? ''));
        $departmentId = (int)($_POST['department_id'] ?? 0);
        $semester = trim($_POST['semester'] ?? '');
        $skills = trim($_POST['skills'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        // Validation
        if (empty($name) || empty($email) || empty($regNo) || empty($departmentId) || empty($semester) || empty($password)) {
            $errors[] = 'Please fill in all required fields marked with an asterisk (*).';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please provide a valid email address.';
        }

        if (strlen($password) < 6) {
            $errors[] = 'Password must be at least 6 characters in length.';
        }

        if ($password !== $confirmPassword) {
            $errors[] = 'Password confirmation does not match.';
        }

        // Check if email already exists
        $existingEmail = db_fetch("SELECT id FROM users WHERE email = ?", [$email]);
        if ($existingEmail) {
            $errors[] = 'This email address is already registered. Please sign in instead.';
        }

        // Check if reg_no already exists
        $existingReg = db_fetch("SELECT id FROM students WHERE reg_no = ?", [$regNo]);
        if ($existingReg) {
            $errors[] = 'This University Registration Number is already associated with another student.';
        }

        if (empty($errors)) {
            try {
                $pdo = get_db();
                $pdo->beginTransaction();

                // 1. Insert into users
                $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
                $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, phone, avatar, status) VALUES (?, ?, ?, 'student', ?, 'assets/images/default-avatar.png', 'active')");
                $stmt->execute([$name, $email, $hashedPassword, $phone]);
                $userId = $pdo->lastInsertId();

                // 2. Insert into students
                $stmt2 = $pdo->prepare("INSERT INTO students (user_id, reg_no, department_id, semester, skills) VALUES (?, ?, ?, ?, ?)");
                $stmt2->execute([$userId, $regNo, $departmentId, $semester, $skills]);

                // 3. Welcome Notification
                $stmt3 = $pdo->prepare("INSERT INTO notifications (user_id, title, message, link) VALUES (?, ?, ?, ?)");
                $stmt3->execute([
                    $userId,
                    'Welcome to Akal Campus Connect!',
                    'Your student account is now active. Explore academic clubs, view upcoming hackathons, and apply for memberships.',
                    'clubs/index.php'
                ]);

                $pdo->commit();

                // Auto login
                $newUser = db_fetch("SELECT * FROM users WHERE id = ?", [$userId]);
                login_user($newUser);

                set_flash('success', 'Registration successful! Welcome to the Akal Campus Connect community, ' . e($name) . '.');
                redirect('student/index.php');
            } catch (Exception $e) {
                if (isset($pdo) && $pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $errors[] = 'An error occurred during registration: ' . $e->getMessage();
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="py-5 bg-soft">
    <div class="container py-3">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-10">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="bg-navy p-4 text-center text-white">
                        <div class="brand-badge mx-auto mb-3" style="width: 52px; height: 52px; font-size: 1.5rem;">
                            <i class="fa-solid fa-user-graduate"></i>
                        </div>
                        <h4 class="fw-bold mb-1">Student Account Registration</h4>
                        <p class="text-light opacity-75 small mb-0">Join the official Akal University club &amp; department ecosystem</p>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger rounded-3 small mb-4">
                                <ul class="mb-0 ps-3">
                                    <?php foreach ($errors as $err): ?>
                                        <li><?= e($err) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="<?= url('register.php') ?>" class="needs-validation">
                            <?= csrf_field() ?>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-navy small">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" value="<?= e($_POST['name'] ?? '') ?>" placeholder="e.g. Jaspreet Kaur" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-navy small">University Reg. Number <span class="text-danger">*</span></label>
                                    <input type="text" name="reg_no" class="form-control" value="<?= e($_POST['reg_no'] ?? '') ?>" placeholder="e.g. AU2024CSE021" required>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-navy small">Institutional Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control" value="<?= e($_POST['email'] ?? '') ?>" placeholder="name@akal.edu.in" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-navy small">Contact Phone Number</label>
                                    <input type="tel" name="phone" class="form-control" value="<?= e($_POST['phone'] ?? '') ?>" placeholder="+91 98765 43210">
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-navy small">Academic Department <span class="text-danger">*</span></label>
                                    <select name="department_id" class="form-select" required>
                                        <option value="">Select your Department</option>
                                        <?php foreach ($departments as $dept): ?>
                                            <option value="<?= $dept['id'] ?>" <?= (isset($_POST['department_id']) && $_POST['department_id'] == $dept['id']) ? 'selected' : '' ?>>
                                                <?= e($dept['name']) ?> (<?= e($dept['code']) ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-navy small">Current Semester <span class="text-danger">*</span></label>
                                    <select name="semester" class="form-select" required>
                                        <option value="">Select Semester</option>
                                        <option value="1st Semester" <?= (($_POST['semester'] ?? '') === '1st Semester') ? 'selected' : '' ?>>1st Semester</option>
                                        <option value="2nd Semester" <?= (($_POST['semester'] ?? '') === '2nd Semester') ? 'selected' : '' ?>>2nd Semester</option>
                                        <option value="3rd Semester" <?= (($_POST['semester'] ?? '') === '3rd Semester') ? 'selected' : '' ?>>3rd Semester</option>
                                        <option value="4th Semester" <?= (($_POST['semester'] ?? '') === '4th Semester') ? 'selected' : '' ?>>4th Semester</option>
                                        <option value="5th Semester" <?= (($_POST['semester'] ?? '') === '5th Semester') ? 'selected' : '' ?>>5th Semester</option>
                                        <option value="6th Semester" <?= (($_POST['semester'] ?? '') === '6th Semester') ? 'selected' : '' ?>>6th Semester</option>
                                        <option value="7th Semester" <?= (($_POST['semester'] ?? '') === '7th Semester') ? 'selected' : '' ?>>7th Semester</option>
                                        <option value="8th Semester" <?= (($_POST['semester'] ?? '') === '8th Semester') ? 'selected' : '' ?>>8th Semester</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold text-navy small">Key Skills &amp; Creative Interests</label>
                                <textarea name="skills" class="form-control" rows="2" placeholder="e.g. Web Development, Robotics, Photography, Folk Dance, Financial Modeling"><?= e($_POST['skills'] ?? '') ?></textarea>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-navy small">Password <span class="text-danger">*</span></label>
                                    <input type="password" name="password" class="form-control" placeholder="Min. 6 characters" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-navy small">Confirm Password <span class="text-danger">*</span></label>
                                    <input type="password" name="confirm_password" class="form-control" placeholder="Re-enter password" required>
                                </div>
                            </div>

                            <div class="form-check mb-4 small text-secondary">
                                <input class="form-check-input" type="checkbox" id="agreeTerms" required checked>
                                <label class="form-check-label" for="agreeTerms">
                                    I certify that I am a bonafide student of Akal University and agree to the portal code of conduct.
                                </label>
                            </div>

                            <button type="submit" class="btn btn-akal w-100 py-2.5 fw-bold mb-3">
                                <i class="fa-solid fa-id-card me-2"></i> Complete Registration &amp; Enter Portal
                            </button>

                            <div class="text-center small text-muted">
                                Already have an account? 
                                <a href="<?= url('login.php') ?>" class="text-royal fw-bold text-decoration-none">Sign In Here</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
