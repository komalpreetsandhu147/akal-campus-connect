<?php
/**
 * AKAL CAMPUS CONNECT - One-Click Database Installer & Setup Wizard
 * Akal University, Talwandi Sabo, Bathinda, Punjab
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/db.php';

$message = '';
$messageType = '';
$step = isset($_GET['step']) ? (int)$_GET['step'] : 1;
$action = $_GET['action'] ?? '';

// Check if already installed
$alreadyInstalled = false;
$tableCount = 0;
try {
    $dbInstance = get_db();
    if ($dbInstance) {
        $tableCount = (int)$dbInstance->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = '" . DB_NAME . "'")->fetchColumn();
        if ($tableCount >= 15 && $action !== 'reset' && !isset($_POST['install_db'])) {
            $alreadyInstalled = true;
        }
    }
} catch (Exception $e) {
    // If not connected yet, proceed to normal installer
}

// CLI Support for Automated Testing / Setup
if (php_sapi_name() === 'cli') {
    echo "======================================================" . PHP_EOL;
    echo "  AKAL CAMPUS CONNECT - CLI Database Installer Wizard" . PHP_EOL;
    echo "======================================================" . PHP_EOL;
    try {
        $portsToTry = [DB_PORT, 3307, 3306];
        $portsToTry = array_unique($portsToTry);
        $testPdo = null;

        foreach ($portsToTry as $port) {
            try {
                $dsn = "mysql:host=" . DB_HOST . ";port=" . $port . ";charset=utf8mb4";
                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
                ];
                $testPdo = new PDO($dsn, DB_USER, DB_PASS, $options);
                break;
            } catch (Exception $ex) {}
        }

        if (!$testPdo) {
            throw new Exception("Could not connect to MySQL on ports " . implode(', ', $portsToTry));
        }

        $testPdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $testPdo->exec("USE `" . DB_NAME . "`");

        $sqlPath = __DIR__ . '/database.sql';
        $sql = file_get_contents($sqlPath);
        $queries = explode(";\n", $sql);
        foreach ($queries as $q) {
            $trimmed = trim($q);
            if (!empty($trimmed)) {
                $testPdo->exec($trimmed);
            }
        }

        // Seed requested .test demo accounts
        $hashAdmin = password_hash('Admin@123', PASSWORD_BCRYPT);
        $stmt = $testPdo->prepare("INSERT INTO users (name, email, password, role, status) VALUES ('System Administrator', 'admin@akal.test', ?, 'admin', 'active') ON DUPLICATE KEY UPDATE password = ?");
        $stmt->execute([$hashAdmin, $hashAdmin]);

        $hashPres = password_hash('President@123', PASSWORD_BCRYPT);
        $stmt = $testPdo->prepare("INSERT INTO users (name, email, password, role, status) VALUES ('Amanpreet Kaur (President)', 'president@akal.test', ?, 'president', 'active') ON DUPLICATE KEY UPDATE password = ?");
        $stmt->execute([$hashPres, $hashPres]);
        $presId = $testPdo->query("SELECT id FROM users WHERE email='president@akal.test'")->fetchColumn();
        $testPdo->exec("UPDATE clubs SET president_user_id = $presId WHERE id = 1");

        $hashStud = password_hash('Student@123', PASSWORD_BCRYPT);
        $stmt = $testPdo->prepare("INSERT INTO users (name, email, password, role, status) VALUES ('Gurpreet Singh', 'student@akal.test', ?, 'student', 'active') ON DUPLICATE KEY UPDATE password = ?");
        $stmt->execute([$hashStud, $hashStud]);
        $studUserId = $testPdo->query("SELECT id FROM users WHERE email='student@akal.test'")->fetchColumn();
        $stmtStud = $testPdo->prepare("INSERT INTO students (user_id, reg_no, department_id, semester, batch_year, cgpa) VALUES (?, 'AU/2023/CSE/042', 1, '6th Semester', '2023-2027', 8.92) ON DUPLICATE KEY UPDATE semester = '6th Semester'");
        $stmtStud->execute([$studUserId]);

        echo "[SUCCESS] Database '" . DB_NAME . "' and demonstration tables created and seeded successfully!" . PHP_EOL;
        exit(0);
    } catch (Exception $cliEx) {
        echo "[NOTICE] " . $cliEx->getMessage() . PHP_EOL;
        exit(1);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['install_db'])) {
    $dbHost = trim($_POST['db_host'] ?? DB_HOST);
    $dbPort = (int)($_POST['db_port'] ?? DB_PORT);
    $dbUser = trim($_POST['db_user'] ?? DB_USER);
    $dbPass = $_POST['db_pass'] ?? DB_PASS;
    $dbName = trim($_POST['db_name'] ?? DB_NAME);

    try {
        $portsToTry = [$dbPort, 3307, 3306];
        $portsToTry = array_unique($portsToTry);
        $testPdo = null;

        foreach ($portsToTry as $port) {
            try {
                $dsn = "mysql:host={$dbHost};port={$port};charset=utf8mb4";
                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
                ];
                $testPdo = new PDO($dsn, $dbUser, $dbPass, $options);
                break;
            } catch (Exception $ex) {}
        }

        if (!$testPdo) {
            throw new Exception("Could not connect to MySQL server. Please verify MySQL is started in XAMPP.");
        }

        // Create database if not exists
        $testPdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $testPdo->exec("USE `{$dbName}`");

        // Execute database.sql
        $sqlPath = __DIR__ . '/database.sql';
        if (!file_exists($sqlPath)) {
            throw new Exception("database.sql file was not found at " . $sqlPath);
        }

        $sql = file_get_contents($sqlPath);
        $queries = explode(";\n", $sql);
        foreach ($queries as $q) {
            $trimmed = trim($q);
            if (!empty($trimmed)) {
                $testPdo->exec($trimmed);
            }
        }

        // Ensure requested demo accounts are seeded
        $hashAdmin = password_hash('Admin@123', PASSWORD_BCRYPT);
        $stmt = $testPdo->prepare("INSERT INTO users (name, email, password, role, status) VALUES ('System Administrator', 'admin@akal.test', ?, 'admin', 'active') ON DUPLICATE KEY UPDATE password = ?");
        $stmt->execute([$hashAdmin, $hashAdmin]);

        $hashPres = password_hash('President@123', PASSWORD_BCRYPT);
        $stmt = $testPdo->prepare("INSERT INTO users (name, email, password, role, status) VALUES ('Amanpreet Kaur (President)', 'president@akal.test', ?, 'president', 'active') ON DUPLICATE KEY UPDATE password = ?");
        $stmt->execute([$hashPres, $hashPres]);
        $presId = $testPdo->query("SELECT id FROM users WHERE email='president@akal.test'")->fetchColumn();
        $testPdo->exec("UPDATE clubs SET president_user_id = $presId WHERE id = 1");

        $hashStud = password_hash('Student@123', PASSWORD_BCRYPT);
        $stmt = $testPdo->prepare("INSERT INTO users (name, email, password, role, status) VALUES ('Gurpreet Singh', 'student@akal.test', ?, 'student', 'active') ON DUPLICATE KEY UPDATE password = ?");
        $stmt->execute([$hashStud, $hashStud]);
        $studUserId = $testPdo->query("SELECT id FROM users WHERE email='student@akal.test'")->fetchColumn();
        $stmtStud = $testPdo->prepare("INSERT INTO students (user_id, reg_no, department_id, semester, batch_year, cgpa) VALUES (?, 'AU/2023/CSE/042', 1, '6th Semester', '2023-2027', 8.92) ON DUPLICATE KEY UPDATE semester = '6th Semester'");
        $stmtStud->execute([$studUserId]);

        // Ensure upload directories exist
        $dirs = [
            __DIR__ . '/uploads/departments',
            __DIR__ . '/uploads/clubs',
            __DIR__ . '/uploads/events',
            __DIR__ . '/uploads/meetings',
            __DIR__ . '/uploads/achievements',
            __DIR__ . '/uploads/gallery',
            __DIR__ . '/uploads/avatars',
        ];
        foreach ($dirs as $d) {
            if (!is_dir($d)) {
                @mkdir($d, 0777, true);
            }
        }

        $step = 2;
        $alreadyInstalled = false;
        $message = "Database '{$dbName}' and all demo records installed successfully!";
        $messageType = "success";
    } catch (Exception $e) {
        $message = "Installation Error: " . $e->getMessage();
        $messageType = "danger";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup & Installer - Akal Campus Connect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #0c1116 0%, #141b22 50%, #125875 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }
        .installer-card {
            max-width: 680px;
            width: 100%;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
            overflow: hidden;
            border: 1px solid #e4e8ec;
        }
        .installer-header {
            background: #141b22;
            color: #ffffff;
            padding: 2rem;
            text-align: center;
            position: relative;
        }
        .installer-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #ff7350, #f8a11e, #125875);
        }
        .credential-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.25rem;
            margin-bottom: 1rem;
        }
        .btn-akal {
            background-color: #125875;
            color: #fff;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            border: none;
            transition: all 0.2s ease;
        }
        .btn-akal:hover {
            background-color: #ff7350;
            color: #fff;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<div class="installer-card">
    <div class="installer-header">
        <div class="mb-3">
            <img src="https://auts.ac.in/wp-content/uploads/2023/06/webpage-auts-logo-1June23.png" alt="Akal University Talwandi Sabo" style="height: 45px; background: #ffffff; padding: 4px 10px; border-radius: 8px;">
        </div>
        <h3 class="fw-bold mb-1">Akal Campus Connect</h3>
        <p class="mb-0 text-white-50">Akal University (auts.ac.in) &bull; Database Setup &amp; Deployment Wizard</p>
    </div>

    <div class="p-4 p-md-5">
        <?php if ($message): ?>
            <div class="alert alert-<?= $messageType ?> d-flex align-items-center" role="alert">
                <i class="fa-solid <?= $messageType === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation' ?> me-2 fs-5"></i>
                <div><?= e($message) ?></div>
            </div>
        <?php endif; ?>

        <?php if ($alreadyInstalled): ?>
            <!-- Already Installed View -->
            <div class="text-center py-2 mb-4">
                <div class="d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-circle mb-3" style="width: 72px; height: 72px;">
                    <i class="fa-solid fa-circle-check fa-3x"></i>
                </div>
                <h4 class="fw-bold text-dark">Portal is Already Installed!</h4>
                <p class="text-muted small">
                    Database <code><?= e(DB_NAME) ?></code> is initialized with <strong><?= $tableCount ?> active tables</strong> and verified demonstration data.
                </p>
            </div>

            <h6 class="fw-bold text-navy mb-3"><i class="fa-solid fa-key me-2 text-warning"></i> Ready Demo Accounts:</h6>

            <div class="credential-box">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="badge bg-danger text-uppercase px-2 py-1">Administrator</span>
                    <a href="login.php" class="small text-decoration-none">Auto-fill on login</a>
                </div>
                <div class="small"><strong>Email:</strong> <code>admin@akal.test</code></div>
                <div class="small"><strong>Password:</strong> <code>Admin@123</code></div>
            </div>

            <div class="credential-box">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="badge bg-warning text-dark text-uppercase px-2 py-1">Club President</span>
                    <span class="small text-muted">CodeAkal Tech Club</span>
                </div>
                <div class="small"><strong>Email:</strong> <code>president@akal.test</code></div>
                <div class="small"><strong>Password:</strong> <code>President@123</code></div>
            </div>

            <div class="credential-box">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="badge bg-primary text-uppercase px-2 py-1">Student Account</span>
                    <span class="small text-muted">Gurpreet Singh (CSE)</span>
                </div>
                <div class="small"><strong>Email:</strong> <code>student@akal.test</code></div>
                <div class="small"><strong>Password:</strong> <code>Student@123</code></div>
            </div>

            <div class="d-grid gap-2 mt-4">
                <a href="index.php" class="btn btn-akal py-2.5 rounded-3">
                    <i class="fa-solid fa-house me-2"></i> Launch Akal Campus Connect Portal
                </a>
                <a href="login.php" class="btn btn-outline-primary py-2 rounded-3">
                    <i class="fa-solid fa-arrow-right-to-bracket me-2"></i> Open Sign In Screen
                </a>
                <a href="install.php?action=reset" class="btn btn-outline-danger btn-sm py-2 rounded-3 mt-2" onclick="return confirm('Reset and reinstall all demonstration data? Any custom records will be refreshed.');">
                    <i class="fa-solid fa-rotate-left me-1"></i> Reinstall / Reset Database
                </a>
            </div>

        <?php elseif ($step === 1): ?>
            <div class="mb-4">
                <h5 class="fw-bold text-dark">One-Click Database Setup &amp; Installation</h5>
                <p class="text-muted small">
                    This wizard initializes the MySQL database, creates all 19 required tables, and seeds realistic Akal University demonstration departments, clubs, events, meetings, and student profiles.
                </p>
            </div>

            <form method="POST" action="install.php">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Database Host</label>
                        <input type="text" name="db_host" class="form-control" value="<?= DB_HOST ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Port</label>
                        <input type="number" name="db_port" class="form-control" value="<?= DB_PORT ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Database Username</label>
                        <input type="text" name="db_user" class="form-control" value="<?= DB_USER ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Database Password</label>
                        <input type="password" name="db_pass" class="form-control" value="<?= DB_PASS ?>" placeholder="(Default empty for XAMPP)">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Database Name</label>
                        <input type="text" name="db_name" class="form-control" value="<?= DB_NAME ?>" required>
                        <div class="form-text">Will be created automatically if it doesn't exist.</div>
                    </div>
                </div>

                <div class="mt-4 pt-2">
                    <button type="submit" name="install_db" class="btn btn-akal w-100 rounded-3">
                        <i class="fa-solid fa-bolt me-2"></i> Run Automated Installation & Seed Data
                    </button>
                </div>
            </form>

        <?php elseif ($step === 2): ?>
            <div class="text-center py-3">
                <div class="text-success mb-3">
                    <i class="fa-solid fa-circle-check fa-4x"></i>
                </div>
                <h4 class="fw-bold text-dark">Installation Complete!</h4>
                <p class="text-muted">Akal Campus Connect is fully initialized and connected to MySQL.</p>
            </div>

            <h6 class="fw-bold text-dark mt-4 mb-3">Demo Accounts Ready for Testing:</h6>

            <div class="credential-box">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="badge bg-danger text-uppercase px-2 py-1">Administrator</span>
                    <span class="small text-muted">Full University Control</span>
                </div>
                <div class="small"><strong>Email:</strong> <code>admin@akal.test</code></div>
                <div class="small"><strong>Password:</strong> <code>Admin@123</code></div>
            </div>

            <div class="credential-box">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="badge bg-warning text-dark text-uppercase px-2 py-1">Club President</span>
                    <span class="small text-muted">CodeAkal Tech Club</span>
                </div>
                <div class="small"><strong>Email:</strong> <code>president@akal.test</code></div>
                <div class="small"><strong>Password:</strong> <code>President@123</code></div>
            </div>

            <div class="credential-box">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="badge bg-primary text-uppercase px-2 py-1">Student Account</span>
                    <span class="small text-muted">Gurpreet Singh (CSE)</span>
                </div>
                <div class="small"><strong>Email:</strong> <code>student@akal.test</code></div>
                <div class="small"><strong>Password:</strong> <code>Student@123</code></div>
            </div>

            <div class="d-grid gap-2 mt-4">
                <a href="index.php" class="btn btn-akal py-2.5 rounded-3">
                    <i class="fa-solid fa-house me-2"></i> Launch Akal Campus Connect Portal
                </a>
                <a href="login.php" class="btn btn-outline-secondary py-2 rounded-3">
                    <i class="fa-solid fa-arrow-right-to-bracket me-2"></i> Go to Login Screen
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
