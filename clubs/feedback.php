<?php
/**
 * AKAL CAMPUS CONNECT - Club Feedback & Star Rating Handler
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('clubs/index.php');
}

if (!verify_csrf()) {
    set_flash('danger', 'Invalid security token.');
    redirect($_SERVER['HTTP_REFERER'] ?? 'clubs/index.php');
}

$clubId = (int)($_POST['club_id'] ?? 0);
$studentName = trim($_POST['student_name'] ?? '');
$rating = (int)($_POST['rating'] ?? 5);
$review = trim($_POST['review'] ?? '');
$userId = current_user_id();

if ($clubId <= 0 || empty($studentName) || empty($review)) {
    set_flash('danger', 'Please provide your name and review message.');
    redirect('clubs/view.php?id=' . $clubId);
}

if ($rating < 1 || $rating > 5) {
    $rating = 5;
}

db_query("INSERT INTO club_feedback (club_id, user_id, student_name, rating, review) VALUES (?, ?, ?, ?, ?)", [
    $clubId, $userId, $studentName, $rating, $review
]);

set_flash('success', 'Thank you! Your feedback has been posted.');
redirect('clubs/view.php?id=' . $clubId);
