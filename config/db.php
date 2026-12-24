<?php
/**
 * AKAL CAMPUS CONNECT - Database Connection & Abstraction Layer
 * Uses PDO Prepared Statements for high security and performance
 */

require_once __DIR__ . '/config.php';

$pdo = null;

$portsToTry = [defined('DB_PORT') ? DB_PORT : 3307, 3307, 3306];
$portsToTry = array_unique($portsToTry);

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
];

$lastError = null;
foreach ($portsToTry as $port) {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";port=" . $port . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        $lastError = null;
        break;
    } catch (PDOException $e) {
        $lastError = $e;
        // Check if error is database unknown (code 1049)
        if ($e->getCode() == 1049) {
            try {
                // Attempt auto-creation of database
                $rootDsn = "mysql:host=" . DB_HOST . ";port=" . $port . ";charset=utf8mb4";
                $rootPdo = new PDO($rootDsn, DB_USER, DB_PASS);
                $rootPdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                
                // Connect to newly created database
                $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
                
                // Auto seed if database.sql exists
                $sqlFile = ROOT_PATH . DIRECTORY_SEPARATOR . 'database.sql';
                if (file_exists($sqlFile)) {
                    $sqlContent = file_get_contents($sqlFile);
                    $pdo->exec($sqlContent);
                }
                $lastError = null;
                break;
            } catch (Exception $installEx) {
                $lastError = $installEx;
            }
        }
    }
}

if (!$pdo && $lastError) {
    handle_db_error($lastError->getMessage());
}

function handle_db_error($errorMessage) {
    // If not a CLI call, render a helpful UI setup guide
    if (php_sapi_name() !== 'cli') {
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Database Setup Required - Akal Campus Connect</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
            <style>
                body { background-color: #f1f5f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
                .setup-card { max-width: 650px; margin: 80px auto; border-radius: 16px; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.08); }
                .btn-primary-akal { background: #0f2b5c; border-color: #0f2b5c; }
                .btn-primary-akal:hover { background: #1a56db; border-color: #1a56db; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="card setup-card p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning rounded-circle mb-3" style="width: 70px; height: 70px;">
                            <i class="fa-solid fa-database fa-2x"></i>
                        </div>
                        <h2 class="fw-bold text-navy">Akal Campus Connect</h2>
                        <p class="text-muted">Database Initialization & Setup Assistant</p>
                    </div>

                    <div class="alert alert-warning d-flex align-items-start">
                        <i class="fa-solid fa-triangle-exclamation mt-1 me-2 flex-shrink-0"></i>
                        <div>
                            <strong>Database Connection Notice:</strong><br>
                            <code><?= htmlspecialchars($errorMessage) ?></code>
                        </div>
                    </div>

                    <p class="text-secondary">
                        Please ensure that <strong>MySQL / Apache</strong> is started in your <strong>XAMPP Control Panel</strong>.
                    </p>

                    <ol class="text-secondary small mb-4">
                        <li class="mb-2">Open <strong>XAMPP Control Panel</strong> and click <strong>Start</strong> next to <strong>MySQL</strong>.</li>
                        <li class="mb-2">Click the button below to automatically initialize the <code>akal_campus_connect</code> database and all sample demonstration records.</li>
                        <li>Alternatively, you can import <code>database.sql</code> using <strong>phpMyAdmin</strong> (<a href="http://localhost/phpmyadmin" target="_blank">http://localhost/phpmyadmin</a>).</li>
                    </ol>

                    <div class="d-grid gap-2">
                        <a href="install.php" class="btn btn-primary btn-primary-akal py-2.5 fw-semibold">
                            <i class="fa-solid fa-wand-magic-sparkles me-2"></i> Launch One-Click Auto Installer
                        </a>
                        <a href="index.php" class="btn btn-outline-secondary py-2">
                            <i class="fa-solid fa-rotate-right me-1"></i> Retry Connection
                        </a>
                    </div>
                </div>
            </div>
        </body>
        </html>
        <?php
        exit;
    } else {
        // In CLI mode, provide warning but do not crash immediately so scripts can run
        echo "Database connection notice: " . $errorMessage . PHP_EOL;
    }
}

/**
 * Return global PDO instance
 */
function get_db() {
    global $pdo;
    return $pdo;
}

/**
 * Execute query and return PDOStatement
 */
function db_query($sql, $params = []) {
    global $pdo;
    if (!$pdo) return false;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

/**
 * Fetch a single row
 */
function db_fetch($sql, $params = []) {
    $stmt = db_query($sql, $params);
    return $stmt ? $stmt->fetch() : null;
}

/**
 * Fetch all rows
 */
function db_fetch_all($sql, $params = []) {
    $stmt = db_query($sql, $params);
    return $stmt ? $stmt->fetchAll() : [];
}

/**
 * Get last insert ID
 */
function db_last_id() {
    global $pdo;
    return $pdo ? $pdo->lastInsertId() : 0;
}

/**
 * Fetch a single scalar value (e.g. COUNT(*))
 */
function db_count($sql, $params = []) {
    $stmt = db_query($sql, $params);
    return $stmt ? (int)$stmt->fetchColumn() : 0;
}

