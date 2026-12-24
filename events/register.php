<?php
/**
 * AKAL CAMPUS CONNECT - Event Registration Action
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('events/index.php');
}

if (!verify_csrf()) {
    set_flash('danger', 'Security verification failed. Please try again.');
    redirect($_SERVER['HTTP_REFERER'] ?? 'events/index.php');
}

$eventId = (int)($_POST['event_id'] ?? 0);
$studentName = trim($_POST['student_name'] ?? '');
$regNo = strtoupper(trim($_POST['reg_no'] ?? ''));
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$department = trim($_POST['department'] ?? '');
$userId = current_user_id();

$event = db_fetch("SELECT * FROM events WHERE id = ?", [$eventId]);
if (!$event) {
    set_flash('danger', 'Event not found.');
    redirect('events/index.php');
}

if (empty($studentName) || empty($regNo) || empty($email) || empty($phone)) {
    set_flash('danger', 'Please fill in all mandatory fields.');
    redirect('events/view.php?id=' . $eventId . '#register-section');
}

// Check capacity
if ($event['registered_count'] >= $event['max_participants']) {
    set_flash('warning', 'Sorry, registration capacity for this event has already been reached.');
    redirect('events/view.php?id=' . $eventId);
}

// Check duplicate registration
$existing = db_fetch("SELECT id FROM event_registrations WHERE event_id = ? AND (reg_no = ? OR email = ?)", [$eventId, $regNo, $email]);
if ($existing) {
    set_flash('info', 'You are already registered for this event!');
    redirect('events/view.php?id=' . $eventId);
}

// Insert into event_registrations
db_query("INSERT INTO event_registrations (event_id, user_id, student_name, reg_no, email, phone, department, status) 
          VALUES (?, ?, ?, ?, ?, ?, ?, 'confirmed')", 
          [$eventId, $userId, $studentName, $regNo, $email, $phone, $department]);

// Increment registered count
db_query("UPDATE events SET registered_count = registered_count + 1 WHERE id = ?", [$eventId]);

// Add student notification
if ($userId) {
    db_query("INSERT INTO notifications (user_id, title, message, link) VALUES (?, ?, ?, ?)", [
        $userId,
        'Event Seat Confirmed!',
        'You have successfully registered for ' . $event['title'] . ' on ' . format_date($event['event_date']) . '.',
        'events/view.php?id=' . $eventId
    ]);
}

set_flash('success', 'Congratulations ' . e($studentName) . '! Your seat has been reserved for ' . e($event['title']) . '. We look forward to seeing you at ' . e($event['venue']) . '.');
redirect('events/view.php?id=' . $eventId);
