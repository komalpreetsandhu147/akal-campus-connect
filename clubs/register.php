<?php
/**
 * AKAL CAMPUS CONNECT - Club Membership Registration Submission Handler
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('clubs/index.php');
}

if (!verify_csrf()) {
    set_flash('danger', 'Security token expired. Please try submitting again.');
    redirect($_SERVER['HTTP_REFERER'] ?? 'clubs/index.php');
}

$clubId = (int)($_POST['club_id'] ?? 0);
$studentName = trim($_POST['student_name'] ?? '');
$regNo = strtoupper(trim($_POST['reg_no'] ?? ''));
$departmentName = trim($_POST['department_name'] ?? '');
$semester = trim($_POST['semester'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$skillsInterests = trim($_POST['skills_interests'] ?? '');
$reason = trim($_POST['reason_for_joining'] ?? '');

$club = db_fetch("SELECT * FROM clubs WHERE id = ?", [$clubId]);
if (!$club) {
    set_flash('danger', 'Selected club not found.');
    redirect('clubs/index.php');
}

if (empty($studentName) || empty($regNo) || empty($departmentName) || empty($semester) || empty($email) || empty($reason)) {
    set_flash('danger', 'Please complete all required fields on the membership registration form.');
    redirect('clubs/view.php?id=' . $clubId . '#join-section');
}

// Check if already applied
$userId = current_user_id();
$existing = db_fetch("SELECT id, status FROM club_registrations WHERE club_id = ? AND reg_no = ? AND status IN ('pending', 'approved')", [$clubId, $regNo]);

if ($existing) {
    if ($existing['status'] === 'approved') {
        set_flash('info', 'You are already an approved member of this club.');
    } else {
        set_flash('warning', 'Your registration request is already submitted and is currently pending review.');
    }
    redirect('clubs/view.php?id=' . $clubId);
}

// Insert into club_registrations
$stmt = db_query("INSERT INTO club_registrations (club_id, user_id, student_name, reg_no, department_name, semester, email, phone, skills_interests, reason_for_joining, status) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')", 
                 [$clubId, $userId, $studentName, $regNo, $departmentName, $semester, $email, $phone, $skillsInterests, $reason]);

if ($userId) {
    // Add student notification
    db_query("INSERT INTO notifications (user_id, title, message, link) VALUES (?, ?, ?, ?)", [
        $userId,
        'Membership Application Submitted',
        'Your application to join ' . $club['name'] . ' was received and is under review.',
        'student/my-clubs.php'
    ]);
}

set_flash('success', 'Your application to join ' . e($club['name']) . ' has been successfully submitted! The Club President and Faculty Coordinator will review your request.');
redirect('clubs/view.php?id=' . $clubId);
