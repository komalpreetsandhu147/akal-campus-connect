<?php
/**
 * AKAL CAMPUS CONNECT - Authentication & Authorization Layer
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';

function is_logged_in() {
    return !empty($_SESSION['user_id']) && !empty($_SESSION['user_role']);
}

function current_user_id() {
    return $_SESSION['user_id'] ?? null;
}

function current_user_role() {
    return $_SESSION['user_role'] ?? null;
}

function current_user() {
    if (!is_logged_in()) {
        return null;
    }
    static $user = null;
    if ($user === null) {
        $user = db_fetch("SELECT * FROM users WHERE id = ? AND status = 'active'", [current_user_id()]);
    }
    return $user;
}

function has_role($roles) {
    if (!is_logged_in()) {
        return false;
    }
    if (!is_array($roles)) {
        $roles = [$roles];
    }
    return in_array(current_user_role(), $roles, true);
}

function require_login($redirect = 'login.php') {
    if (!is_logged_in()) {
        set_flash('warning', 'Please sign in to access this page.');
        redirect($redirect);
    }
}

function require_role($roles, $redirect = 'login.php') {
    require_login($redirect);
    if (!has_role($roles)) {
        set_flash('danger', 'Access denied. You do not have permission to view that page.');
        
        // Redirect to their respective dashboard
        if (has_role('admin')) {
            redirect('admin/index.php');
        } elseif (has_role('president')) {
            redirect('president/index.php');
        } else {
            redirect('student/index.php');
        }
    }
}

function login_user($user) {
    // Regenerate session id to protect against fixation
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['user_avatar'] = $user['avatar'] ?? 'assets/images/default-avatar.png';
}

function logout_user() {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}

/**
 * For president users, get their assigned club
 */
function get_president_club($userId = null) {
    if ($userId === null) {
        $userId = current_user_id();
    }
    if (!$userId) return null;

    return db_fetch("SELECT c.*, d.name AS department_name FROM clubs c JOIN departments d ON c.department_id = d.id WHERE c.president_user_id = ?", [$userId]);
}

/**
 * Get student profile details for current user
 */
function get_student_profile($userId = null) {
    if ($userId === null) {
        $userId = current_user_id();
    }
    if (!$userId) return null;

    return db_fetch("SELECT s.*, u.name, u.email, u.phone, u.avatar, d.name AS department_name, d.code AS department_code 
                     FROM students s 
                     JOIN users u ON s.user_id = u.id 
                     JOIN departments d ON s.department_id = d.id 
                     WHERE s.user_id = ?", [$userId]);
}
