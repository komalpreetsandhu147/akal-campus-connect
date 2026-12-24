<?php
/**
 * AKAL CAMPUS CONNECT - Unified Login Portal
 * Supports Admin, Club President, and Student roles
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

// If already logged in, redirect to respective dashboard
if (is_logged_in()) {
    $role = current_user_role();
    if ($role === 'admin') redirect('admin/index.php');
    if ($role === 'president') redirect('president/index.php');
    redirect('student/index.php');
}

$pageTitle = 'Sign In - AKAL CAMPUS CONNECT';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Security token expired or invalid. Please try again.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $errors[] = 'Please enter both your institutional email and password.';
        } else {
            // Find user by email
            $user = db_fetch("SELECT * FROM users WHERE email = ?", [$email]);

            if ($user && password_verify($password, $user['password'])) {
                if ($user['status'] !== 'active') {
                    $errors[] = 'Your account has been deactivated or suspended. Please contact the administrator.';
                } else {
                    // Login user
                    login_user($user);
                    set_flash('success', 'Welcome back, ' . e($user['name']) . '!');

                    // Redirect based on role
                    if ($user['role'] === 'admin') {
                        redirect('admin/index.php');
                    } elseif ($user['role'] === 'president') {
                        redirect('president/index.php');
                    } else {
                        redirect('student/index.php');
                    }
                }
            } else {
                $errors[] = 'Invalid email address or password. Please check your credentials.';
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="py-5 bg-soft" style="min-height: calc(100vh - 180px);">
    <div class="container py-3">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-8">
                <!-- Login Card -->
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="bg-navy p-4 text-center text-white position-relative">
                        <div class="brand-badge mx-auto mb-3" style="width: 52px; height: 52px; font-size: 1.5rem;">
                            <i class="fa-solid fa-lock"></i>
                        </div>
                        <h4 class="fw-bold mb-1">Campus Portal Sign In</h4>
                        <p class="text-light opacity-75 small mb-0">Access student, president, or administrator workspace</p>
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

                        <form method="POST" action="<?= url('login.php') ?>" class="needs-validation" novalidate>
                            <?= csrf_field() ?>

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold text-navy small">Institutional Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted border-end-0"><i class="fa-regular fa-envelope"></i></span>
                                    <input type="email" class="form-control border-start-0 ps-2" id="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" placeholder="name@akal.edu.in" required autofocus>
                                </div>
                            </div>

                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label for="password" class="form-label fw-semibold text-navy small mb-0">Password</label>
                                    <a href="#" class="text-royal small text-decoration-none" onclick="alert('For demo accounts, use the quick fill buttons below. To reset, contact Dean Student Welfare.'); return false;">Forgot?</a>
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted border-end-0"><i class="fa-solid fa-key"></i></span>
                                    <input type="password" class="form-control border-start-0 ps-2" id="password" name="password" placeholder="Enter your password" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-akal w-100 py-2.5 fw-bold mb-3">
                                <i class="fa-solid fa-arrow-right-to-bracket me-2"></i> Sign In to Account
                            </button>

                            <div class="text-center small text-muted">
                                Don't have a student account yet? 
                                <a href="<?= url('register.php') ?>" class="text-royal fw-bold text-decoration-none">Register as Student</a>
                            </div>
                        </form>

                        <!-- Quick Demo Credentials Selector for Seamless Evaluation -->
                        <div class="mt-4 pt-4 border-top">
                            <span class="d-block small text-muted fw-bold text-uppercase mb-2 text-center" style="font-size: 0.72rem; letter-spacing: 0.5px;">
                                One-Click Demo Login
                            </span>
                            <div class="d-grid gap-2">
                                <button type="button" class="btn btn-sm btn-outline-danger text-start d-flex justify-content-between align-items-center py-2 px-3" onclick="fillLogin('admin@akal.test', 'Admin@123')">
                                    <span><i class="fa-solid fa-user-shield me-2"></i> <strong>Admin</strong> (admin@akal.test)</span>
                                    <span class="badge bg-danger">Admin@123</span>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-warning text-dark text-start d-flex justify-content-between align-items-center py-2 px-3" onclick="fillLogin('president@akal.test', 'President@123')">
                                    <span><i class="fa-solid fa-crown me-2 text-warning"></i> <strong>President</strong> (president@akal.test)</span>
                                    <span class="badge bg-warning text-dark">President@123</span>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-primary text-start d-flex justify-content-between align-items-center py-2 px-3" onclick="fillLogin('student@akal.test', 'Student@123')">
                                    <span><i class="fa-solid fa-user-graduate me-2 text-primary"></i> <strong>Student</strong> (student@akal.test)</span>
                                    <span class="badge bg-primary">Student@123</span>
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function fillLogin(email, password) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = password;
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
