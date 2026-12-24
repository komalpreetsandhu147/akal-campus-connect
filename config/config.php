<?php
/**
 * AKAL CAMPUS CONNECT - Core Configuration
 * Akal University, Talwandi Sabo, Punjab, India
 */

// Start session securely if not already started
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    session_start();
}

// System Information
define('APP_NAME', 'Akal Campus Connect');
define('APP_TAGLINE', 'University Department & Club Management Portal');
define('UNIVERSITY_NAME', 'Akal University');
define('UNIVERSITY_LOCATION', 'Talwandi Sabo, Bathinda, Punjab 151302, India');
define('UNIVERSITY_AFFILIATION', 'Established by The Kalgidhar Trust, Baru Sahib | UGC Recognized');
define('UNIVERSITY_EMAIL', 'info@auts.ac.in');
define('UNIVERSITY_PHONE', '1800-2020-100');
define('UNIVERSITY_HELPLINE', '+91 98759 87455');
define('UNIVERSITY_WEBSITE', 'https://auts.ac.in');

// Database Configuration
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'akal_campus_connect');
define('DB_PORT', 3307);

// Base URL Auto-detection
if (!defined('BASE_URL')) {
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $hostOnly = strtolower(preg_replace('/:\d+$/', '', $host));
    $isTunnelHttps = (bool)preg_match('/\.(lhr\.life|localhost\.run|trycloudflare\.com|ngrok-free\.app|ngrok\.io)$/i', $hostOnly);
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https')
        || $isTunnelHttps;
    $protocol = $isHttps ? "https://" : "http://";
    
    // Calculate folder path relative to document root
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $docRoot = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT'] ?? '');
    
    // Check if aublog is in path
    if (strpos($scriptName, '/aublog') !== false) {
        $baseUrl = $protocol . $host . '/aublog';
    } else {
        // Fallback or root path
        $dir = dirname($scriptName);
        $baseUrl = rtrim($protocol . $host . ($dir === '/' || $dir === '\\' ? '' : $dir), '/');
        // Clean any subfolder like /admin, /clubs, etc. if inside
        $parts = explode('/', trim($scriptName, '/'));
        if (count($parts) > 1 && in_array($parts[0], ['aublog', 'akal-campus-connect'])) {
            $baseUrl = $protocol . $host . '/' . $parts[0];
        } else {
            // Find root where index.php lives
            $currentDir = __DIR__;
            $projectRoot = dirname($currentDir);
            $rel = str_replace(rtrim($docRoot, '/'), '', str_replace('\\', '/', $projectRoot));
            $baseUrl = $protocol . $host . rtrim($rel, '/');
        }
    }
    define('BASE_URL', rtrim($baseUrl, '/'));
}

// Uploads physical and web paths
define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_DIR', ROOT_PATH . DIRECTORY_SEPARATOR . 'uploads');

// Global Helper Functions
function url($path = '') {
    $path = ltrim($path, '/');
    return BASE_URL . ($path ? '/' . $path : '');
}

function asset($path = '') {
    return url('assets/' . ltrim($path, '/'));
}

function upload_url($path = '') {
    if (!$path) {
        return asset('images/placeholder.jpg');
    }
    if (filter_var($path, FILTER_VALIDATE_URL)) {
        return $path;
    }
    return url('uploads/' . ltrim($path, '/'));
}

function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(trim((string)$data), ENT_QUOTES, 'UTF-8');
}

function e($string) {
    return htmlspecialchars((string)$string, ENT_QUOTES, 'UTF-8');
}

function redirect($path) {
    if (!filter_var($path, FILTER_VALIDATE_URL)) {
        $path = url($path);
    }
    header("Location: $path");
    exit;
}

// CSRF Protection
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

function verify_csrf($token = null) {
    if ($token === null) {
        $token = $_POST['csrf_token'] ?? '';
    }
    return !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Flash Messages
function set_flash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type, // success, danger, warning, info
        'message' => $message
    ];
}

function get_flash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function render_flash() {
    $flash = get_flash();
    if ($flash) {
        $icon = match($flash['type']) {
            'success' => 'fa-circle-check',
            'danger' => 'fa-circle-exclamation',
            'warning' => 'fa-triangle-exclamation',
            default => 'fa-circle-info'
        };
        echo '<div class="alert alert-' . e($flash['type']) . ' alert-dismissible fade show d-flex align-items-center shadow-sm rounded-3 my-3" role="alert">
                <i class="fa-solid ' . $icon . ' me-2 fs-5"></i>
                <div class="flex-grow-1">' . $flash['message'] . '</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
    }
}

// Date & Time formatting
function format_date($date, $format = 'M d, Y') {
    if (!$date) return 'N/A';
    $timestamp = strtotime($date);
    return $timestamp ? date($format, $timestamp) : 'N/A';
}

function format_time($time, $format = 'h:i A') {
    if (!$time) return 'N/A';
    $timestamp = strtotime($time);
    return $timestamp ? date($format, $timestamp) : 'N/A';
}

function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    return empty($text) ? 'item-' . time() : $text;
}

// Secure File Upload Helper
function upload_media($fileInputName, $subfolder = 'uploads') {
    if (!isset($_FILES[$fileInputName]) || $_FILES[$fileInputName]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $file = $_FILES[$fileInputName];
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf', 'doc', 'docx'];
    $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($extension, $allowedExtensions) || !in_array($mimeType, $allowedMimes)) {
        return false;
    }

    // Limit size to 10MB
    if ($file['size'] > 10 * 1024 * 1024) {
        return false;
    }

    $targetDir = ROOT_PATH . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . trim($subfolder, '/\\');
    if (!is_dir($targetDir)) {
        @mkdir($targetDir, 0777, true);
    }

    $filename = time() . '_' . bin2hex(random_bytes(4)) . '.' . $extension;
    $destination = $targetDir . DIRECTORY_SEPARATOR . $filename;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return 'uploads/' . trim($subfolder, '/\\') . '/' . $filename;
    }

    return null;
}

