<?php
/**
 * AKAL CAMPUS CONNECT - Comprehensive Club Profile Page
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

$id = (int)($_GET['id'] ?? 0);
$slug = trim($_GET['slug'] ?? '');

if ($id > 0) {
    $club = db_fetch("SELECT c.*, d.name AS department_name, d.code AS dept_code 
                     FROM clubs c 
                     JOIN departments d ON c.department_id = d.id 
                     WHERE c.id = ?", [$id]);
} elseif (!empty($slug)) {
    $club = db_fetch("SELECT c.*, d.name AS department_name, d.code AS dept_code 
                     FROM clubs c 
                     JOIN departments d ON c.department_id = d.id 
                     WHERE c.slug = ?", [$slug]);
} else {
    redirect('clubs/index.php');
}

if (!$club) {
    set_flash('danger', 'Club not found.');
    redirect('clubs/index.php');
}

$clubId = $club['id'];
$pageTitle = e($club['name']) . ' - AKAL CAMPUS CONNECT';

// Logged in student info if available (for autofilling join form)
$studentProfile = is_logged_in() && has_role('student') ? get_student_profile() : null;

// Fetch Club Members
$members = db_fetch_all("SELECT cm.*, u.name, u.avatar, u.email 
                         FROM club_members cm 
                         JOIN users u ON cm.user_id = u.id 
                         WHERE cm.club_id = ? AND cm.status = 'active' 
                         ORDER BY cm.joined_at ASC", [$clubId]);

// Fetch Upcoming Events
$upcomingEvents = db_fetch_all("SELECT * FROM events 
                                WHERE club_id = ? AND status = 'upcoming' 
                                ORDER BY event_date ASC", [$clubId]);

// Fetch Completed Events
$completedEvents = db_fetch_all("SELECT * FROM events 
                                 WHERE club_id = ? AND status = 'completed' 
                                 ORDER BY event_date DESC", [$clubId]);

// Fetch Meetings
$meetings = db_fetch_all("SELECT * FROM meetings 
                          WHERE club_id = ? 
                          ORDER BY meeting_date DESC", [$clubId]);

// Fetch Achievements
$achievements = db_fetch_all("SELECT * FROM achievements 
                              WHERE club_id = ? 
                              ORDER BY achievement_date DESC", [$clubId]);

// Fetch Gallery
$galleryPhotos = db_fetch_all("SELECT * FROM gallery 
                               WHERE club_id = ? 
                               ORDER BY id DESC LIMIT 8", [$clubId]);

// Fetch Feedback & Star Ratings
$feedbackList = db_fetch_all("SELECT f.*, u.avatar 
                              FROM club_feedback f 
                              LEFT JOIN users u ON f.user_id = u.id 
                              WHERE f.club_id = ? 
                              ORDER BY f.id DESC", [$clubId]);

$avgRating = 0;
if (!empty($feedbackList)) {
    $sum = array_sum(array_column($feedbackList, 'rating'));
    $avgRating = round($sum / count($feedbackList), 1);
}

// Check if current logged in user already applied or joined
$membershipStatus = null;
if (is_logged_in() && has_role('student')) {
    $checkMember = db_fetch("SELECT * FROM club_members WHERE club_id = ? AND user_id = ?", [$clubId, current_user_id()]);
    if ($checkMember) {
        $membershipStatus = 'active';
    } else {
        $checkReg = db_fetch("SELECT * FROM club_registrations WHERE club_id = ? AND user_id = ? ORDER BY id DESC LIMIT 1", [$clubId, current_user_id()]);
        if ($checkReg) {
            $membershipStatus = $checkReg['status']; // pending, approved, rejected
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Club Banner Header -->
<section class="position-relative text-white py-5" style="background: linear-gradient(135deg, rgba(7, 19, 38, 0.94) 0%, rgba(15, 43, 92, 0.88) 100%), url('<?= e(upload_url($club['banner'] ?? $club['logo'])) ?>') center/cover no-repeat;">
    <div class="container py-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb text-light mb-0" style="font-size: 0.85rem;">
                        <li class="breadcrumb-item"><a href="<?= url('index.php') ?>" class="text-light text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?= url('clubs/index.php') ?>" class="text-light text-decoration-none">Clubs</a></li>
                        <li class="breadcrumb-item active text-warning" aria-current="page"><?= e($club['name']) ?></li>
                    </ol>
                </nav>

                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="badge bg-gold text-dark fw-bold text-uppercase"><?= e($club['category']) ?></span>
                    <span class="badge bg-white bg-opacity-20 text-white"><?= e($club['dept_code']) ?> &bull; <?= e($club['department_name']) ?></span>
                    <?php if ($avgRating > 0): ?>
                        <span class="badge bg-warning text-dark"><i class="fa-solid fa-star"></i> <?= $avgRating ?>/5.0 (<?= count($feedbackList) ?> reviews)</span>
                    <?php endif; ?>
                </div>

                <h1 class="display-4 fw-extrabold mb-3 text-white"><?= e($club['name']) ?></h1>
                <p class="lead text-light opacity-90 mb-4" style="max-width: 680px; font-size: 1.05rem;">
                    <?= e($club['introduction']) ?>
                </p>

                <div class="d-flex flex-wrap gap-3">
                    <?php if ($membershipStatus === 'active'): ?>
                        <button class="btn btn-success px-4 py-2 fw-bold" disabled>
                            <i class="fa-solid fa-circle-check me-2"></i> You are an Active Member
                        </button>
                    <?php elseif ($membershipStatus === 'pending'): ?>
                        <button class="btn btn-warning text-dark px-4 py-2 fw-bold" disabled>
                            <i class="fa-solid fa-clock-rotate-left me-2"></i> Application Under Review
                        </button>
                    <?php else: ?>
                        <a href="#join-section" class="btn btn-gold px-4 py-2.5 fw-bold shadow">
                            <i class="fa-solid fa-user-plus me-2"></i> Join This Club
                        </a>
                    <?php endif; ?>
                    <a href="#events-section" class="btn btn-outline-light px-4 py-2.5">
                        <i class="fa-solid fa-calendar-days me-2"></i> Club Events
                    </a>
                </div>
            </div>

            <!-- Club Performance Card -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white text-navy p-4 text-center">
                    <img src="<?= e(upload_url($club['logo'] ?? '')) ?>" alt="<?= e($club['name']) ?>" class="rounded-circle mx-auto object-fit-cover shadow-sm mb-3 border border-4 border-warning" style="width: 100px; height: 100px;">
                    
                    <div class="points-pill mb-3 fs-6 py-1.5 px-3 align-self-center">
                        <i class="fa-solid fa-trophy"></i> <?= $club['points'] ?> Activity Points
                    </div>

                    <div class="row g-2 text-center border-top border-bottom py-3 mb-3">
                        <div class="col-4">
                            <div class="fw-extrabold text-navy fs-5"><?= count($members) ?></div>
                            <div class="text-muted" style="font-size: 0.75rem;">Members</div>
                        </div>
                        <div class="col-4 border-start border-end">
                            <div class="fw-extrabold text-navy fs-5"><?= count($upcomingEvents) + count($completedEvents) ?></div>
                            <div class="text-muted" style="font-size: 0.75rem;">Events</div>
                        </div>
                        <div class="col-4">
                            <div class="fw-extrabold text-navy fs-5"><?= count($achievements) ?></div>
                            <div class="text-muted" style="font-size: 0.75rem;">Awards</div>
                        </div>
                    </div>

                    <div class="text-start small text-secondary">
                        <div class="mb-1.5"><i class="fa-regular fa-clock text-gold me-2"></i><strong>Meets:</strong> <?= e($club['meeting_schedule']) ?></div>
                        <div><i class="fa-solid fa-location-dot text-gold me-2"></i><strong>Room:</strong> <?= e($club['room_location']) ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Main Details -->
<div class="py-5 bg-soft">
    <div class="container">
        <div class="row g-4">
            <!-- Left Column -->
            <div class="col-lg-8">
                <!-- Objectives & Goals -->
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-4 bg-white">
                    <h3 class="fw-bold text-navy mb-3 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-bullseye text-royal"></i> Objectives &amp; Mission
                    </h3>
                    <div class="p-3.5 rounded-3 bg-light border-start border-4 border-primary leading-relaxed text-secondary">
                        <?= nl2br(e($club['objectives'])) ?>
                    </div>
                </div>

                <!-- Leadership & Coordinators -->
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-4 bg-white">
                    <h3 class="fw-bold text-navy mb-4 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-user-tie text-royal"></i> Club Leadership &amp; Mentors
                    </h3>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 bg-soft border text-center h-100">
                                <div class="stat-icon bg-gold text-white mx-auto mb-2" style="width: 48px; height: 48px;">
                                    <i class="fa-solid fa-crown"></i>
                                </div>
                                <h6 class="fw-bold text-navy mb-0"><?= e($club['president_name']) ?></h6>
                                <span class="badge bg-warning text-dark small mt-1">President</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 bg-soft border text-center h-100">
                                <div class="stat-icon bg-royal text-white mx-auto mb-2" style="width: 48px; height: 48px;">
                                    <i class="fa-solid fa-user-check"></i>
                                </div>
                                <h6 class="fw-bold text-navy mb-0"><?= e($club['vice_president_name']) ?></h6>
                                <span class="badge bg-royal-light text-royal small mt-1">Vice President</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 bg-soft border text-center h-100">
                                <div class="stat-icon bg-navy text-white mx-auto mb-2" style="width: 48px; height: 48px;">
                                    <i class="fa-solid fa-chalkboard-user"></i>
                                </div>
                                <h6 class="fw-bold text-navy mb-0"><?= e($club['faculty_coordinator']) ?></h6>
                                <span class="badge bg-secondary small mt-1">Faculty Mentor</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Club Members List -->
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-4 bg-white">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="fw-bold text-navy mb-0 d-flex align-items-center gap-2">
                            <i class="fa-solid fa-users text-royal"></i> Active Club Members (<?= count($members) ?>)
                        </h3>
                    </div>
                    <?php if (!empty($members)): ?>
                        <div class="row g-3">
                            <?php foreach ($members as $m): ?>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center gap-3 p-2.5 rounded-3 bg-light border">
                                        <img src="<?= e(upload_url($m['avatar'])) ?>" alt="<?= e($m['name']) ?>" class="rounded-circle object-fit-cover" style="width: 44px; height: 44px;">
                                        <div class="min-w-0">
                                            <h6 class="fw-bold text-navy mb-0 text-truncate" style="font-size: 0.9rem;"><?= e($m['name']) ?></h6>
                                            <div class="small text-royal text-truncate" style="font-size: 0.78rem;"><?= e($m['role_in_club']) ?></div>
                                            <div class="text-muted" style="font-size: 0.72rem;">Joined: <?= format_date($m['joined_at'], 'M Y') ?></div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted small mb-0">No other core members listed currently.</p>
                    <?php endif; ?>
                </div>

                <!-- Events Section (Upcoming & Completed) -->
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-4 bg-white" id="events-section">
                    <h3 class="fw-bold text-navy mb-4 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-calendar-days text-royal"></i> Club Events &amp; Workshops
                    </h3>

                    <!-- Upcoming -->
                    <h5 class="fw-bold text-navy mb-3"><i class="fa-solid fa-clock text-sky me-2"></i>Upcoming Events</h5>
                    <?php if (!empty($upcomingEvents)): ?>
                        <div class="row g-3 mb-4">
                            <?php foreach ($upcomingEvents as $uev): ?>
                                <div class="col-12">
                                    <div class="p-3 rounded-3 border d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 hover-shadow transition">
                                        <div>
                                            <span class="badge bg-sky-light text-sky mb-1"><?= e($uev['category']) ?></span>
                                            <h6 class="fw-bold text-navy mb-1">
                                                <a href="<?= url('events/view.php?id=' . $uev['id']) ?>" class="text-navy text-decoration-none hover-royal">
                                                    <?= e($uev['title']) ?>
                                                </a>
                                            </h6>
                                            <div class="small text-muted">
                                                <i class="fa-regular fa-calendar text-gold me-1"></i> <?= format_date($uev['event_date']) ?> &bull; <?= e($uev['venue']) ?>
                                            </div>
                                        </div>
                                        <a href="<?= url('events/view.php?id=' . $uev['id']) ?>" class="btn btn-sm btn-akal flex-shrink-0">
                                            Register Seat &rarr;
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted small mb-4">No upcoming events scheduled right now.</p>
                    <?php endif; ?>

                    <!-- Completed -->
                    <h5 class="fw-bold text-navy mb-3 pt-3 border-top"><i class="fa-solid fa-circle-check text-success me-2"></i>Completed Events</h5>
                    <?php if (!empty($completedEvents)): ?>
                        <div class="row g-3">
                            <?php foreach ($completedEvents as $cev): ?>
                                <div class="col-md-6">
                                    <div class="p-3 rounded-3 border h-100 d-flex flex-column">
                                        <span class="badge bg-secondary mb-1 align-self-start" style="font-size: 0.7rem;"><?= e($cev['category']) ?></span>
                                        <h6 class="fw-bold text-navy mb-1 line-clamp-1">
                                            <a href="<?= url('events/view.php?id=' . $cev['id']) ?>" class="text-navy text-decoration-none hover-royal">
                                                <?= e($cev['title']) ?>
                                            </a>
                                        </h6>
                                        <div class="small text-muted mb-2"><?= format_date($cev['event_date']) ?></div>
                                        <a href="<?= url('events/view.php?id=' . $cev['id']) ?>" class="small text-royal fw-bold text-decoration-none mt-auto">
                                            Read Report &rarr;
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted small mb-0">No past events recorded yet.</p>
                    <?php endif; ?>
                </div>

                <!-- Club Meetings -->
                <?php if (!empty($meetings)): ?>
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-4 bg-white">
                    <h3 class="fw-bold text-navy mb-4 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-handshake text-royal"></i> Club Meetings &amp; Deliberations
                    </h3>
                    <div class="d-grid gap-3">
                        <?php foreach ($meetings as $m): ?>
                            <div class="p-3 rounded-3 bg-light border">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <span class="badge bg-royal-light text-royal mb-1"><?= e($m['meeting_type']) ?></span>
                                        <h6 class="fw-bold text-navy mb-0"><?= e($m['title']) ?></h6>
                                    </div>
                                    <span class="badge bg-white border text-muted small"><?= format_date($m['meeting_date']) ?></span>
                                </div>
                                <div class="small text-secondary mb-2">
                                    <strong>Chaired By:</strong> <?= e($m['chaired_by']) ?> &bull; <strong>Venue:</strong> <?= e($m['venue']) ?>
                                </div>
                                <div class="small text-muted">
                                    <strong>Agenda:</strong> <?= e($m['agenda']) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Club Photo Gallery -->
                <?php if (!empty($galleryPhotos)): ?>
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-4 bg-white">
                    <h3 class="fw-bold text-navy mb-4 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-images text-royal"></i> Club Photo Gallery
                    </h3>
                    <div class="row g-2">
                        <?php foreach ($galleryPhotos as $gp): ?>
                            <div class="col-6 col-md-3">
                                <div class="rounded-3 overflow-hidden shadow-sm" style="height: 110px;">
                                    <img src="<?= e(upload_url($gp['image_path'])) ?>" alt="<?= e($gp['title']) ?>" class="w-100 h-100 object-fit-cover gallery-thumb-trigger" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#galleryPreviewModal" data-img-src="<?= e(upload_url($gp['image_path'])) ?>" data-img-title="<?= e($gp['title']) ?>" data-img-caption="<?= e($gp['caption']) ?>">
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Feedback & Reviews Section -->
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-4 bg-white">
                    <h3 class="fw-bold text-navy mb-4 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-comments text-royal"></i> Student Reviews &amp; Feedback
                    </h3>

                    <?php if (!empty($feedbackList)): ?>
                        <div class="d-grid gap-3 mb-4">
                            <?php foreach ($feedbackList as $fb): ?>
                                <div class="p-3 rounded-3 bg-light border">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="<?= e(upload_url($fb['avatar'] ?? '')) ?>" alt="<?= e($fb['student_name']) ?>" class="rounded-circle object-fit-cover" style="width: 32px; height: 32px;">
                                            <span class="fw-bold text-navy small"><?= e($fb['student_name']) ?></span>
                                        </div>
                                        <div class="text-warning small">
                                            <?php for ($i = 0; $i < $fb['rating']; $i++): ?>
                                                <i class="fa-solid fa-star"></i>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <p class="text-secondary small mb-1">"<?= e($fb['review']) ?>"</p>
                                    <span class="text-muted" style="font-size: 0.72rem;"><?= format_date($fb['created_at']) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted small mb-4">No reviews submitted yet. Be the first to review this club!</p>
                    <?php endif; ?>

                    <!-- Submit Feedback Form -->
                    <div class="p-3.5 rounded-3 bg-soft border">
                        <h6 class="fw-bold text-navy mb-2">Share Your Experience with this Club</h6>
                        <form method="POST" action="<?= url('clubs/feedback.php') ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="club_id" value="<?= $clubId ?>">

                            <div class="row g-2 mb-2">
                                <div class="col-md-6">
                                    <input type="text" name="student_name" class="form-control form-control-sm" placeholder="Your Name" required value="<?= e($loggedInUser['name'] ?? '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <select name="rating" class="form-select form-select-sm" required>
                                        <option value="5">★★★★★ (5 Stars - Excellent)</option>
                                        <option value="4">★★★★☆ (4 Stars - Very Good)</option>
                                        <option value="3">★★★☆☆ (3 Stars - Good)</option>
                                        <option value="2">★★☆☆☆ (2 Stars - Fair)</option>
                                        <option value="1">★☆☆☆☆ (1 Star - Needs Improvement)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-2">
                                <textarea name="review" class="form-control form-control-sm" rows="2" placeholder="Write your feedback..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-sm btn-akal">Submit Feedback</button>
                        </form>
                    </div>
                </div>

                <!-- "JOIN THIS CLUB" WORKING REGISTRATION FORM -->
                <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5 bg-white" id="join-section">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="stat-icon bg-gold text-white" style="width: 52px; height: 52px;">
                            <i class="fa-solid fa-id-card"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold text-navy mb-0">Join <?= e($club['name']) ?></h3>
                            <p class="text-muted small mb-0">Submit your membership application directly to the club executive committee</p>
                        </div>
                    </div>

                    <?php if ($membershipStatus === 'active'): ?>
                        <div class="alert alert-success d-flex align-items-center rounded-3">
                            <i class="fa-solid fa-circle-check fs-4 me-3"></i>
                            <div>
                                <strong>Active Member!</strong> You are already an approved member of this club. Check your dashboard for member updates.
                            </div>
                        </div>
                    <?php elseif ($membershipStatus === 'pending'): ?>
                        <div class="alert alert-warning d-flex align-items-center rounded-3">
                            <i class="fa-solid fa-clock-rotate-left fs-4 me-3"></i>
                            <div>
                                <strong>Application Submitted:</strong> Your membership request for this club is currently under review by the Club President and Faculty Coordinator.
                            </div>
                        </div>
                    <?php else: ?>
                        <form method="POST" action="<?= url('clubs/register.php') ?>" class="needs-validation">
                            <?= csrf_field() ?>
                            <input type="hidden" name="club_id" value="<?= $clubId ?>">

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-navy small">Student Full Name <span class="text-danger">*</span></label>
                                    <input type="text" name="student_name" class="form-control" required value="<?= e($studentProfile['name'] ?? ($loggedInUser['name'] ?? '')) ?>" placeholder="e.g. Navjot Singh">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-navy small">University Reg. Number <span class="text-danger">*</span></label>
                                    <input type="text" name="reg_no" class="form-control" required value="<?= e($studentProfile['reg_no'] ?? '') ?>" placeholder="e.g. AU2024CSE015">
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-navy small">Department <span class="text-danger">*</span></label>
                                    <input type="text" name="department_name" class="form-control" required value="<?= e($studentProfile['department_name'] ?? $club['department_name']) ?>" placeholder="e.g. Computer Science & Engineering">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-navy small">Semester <span class="text-danger">*</span></label>
                                    <select name="semester" class="form-select" required>
                                        <?php 
                                        $currentSem = $studentProfile['semester'] ?? '4th Semester';
                                        $semesters = ['1st Semester', '2nd Semester', '3rd Semester', '4th Semester', '5th Semester', '6th Semester', '7th Semester', '8th Semester'];
                                        foreach ($semesters as $sem): ?>
                                            <option value="<?= $sem ?>" <?= ($currentSem === $sem) ? 'selected' : '' ?>><?= $sem ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-navy small">Institutional Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control" required value="<?= e($studentProfile['email'] ?? ($loggedInUser['email'] ?? '')) ?>" placeholder="name@akal.edu.in">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-navy small">Phone / WhatsApp Number <span class="text-danger">*</span></label>
                                    <input type="tel" name="phone" class="form-control" required value="<?= e($studentProfile['phone'] ?? ($loggedInUser['phone'] ?? '')) ?>" placeholder="+91 98765 43210">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold text-navy small">Relevant Skills &amp; Creative Interests</label>
                                <textarea name="skills_interests" class="form-control" rows="2" placeholder="e.g. Python coding, graphic design, stage acting, public speaking..."><?= e($studentProfile['skills'] ?? '') ?></textarea>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold text-navy small">Reason for Joining this Club <span class="text-danger">*</span></label>
                                <textarea name="reason_for_joining" class="form-control" rows="3" placeholder="Tell the club committee why you want to join and what you hope to achieve..." required></textarea>
                            </div>

                            <button type="submit" class="btn btn-akal btn-lg w-100 fw-bold py-3 shadow">
                                <i class="fa-solid fa-paper-plane me-2"></i> Submit Club Membership Application
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right Column Sidebar -->
            <div class="col-lg-4">
                <!-- Club Contact & Meeting Schedule -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-navy text-white mb-4">
                    <h5 class="fw-bold text-white mb-3 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-id-badge text-gold"></i> Club Contact
                    </h5>
                    <ul class="list-unstyled small mb-0">
                        <li class="d-flex align-items-start gap-2 mb-3">
                            <i class="fa-solid fa-envelope text-gold mt-1"></i>
                            <div>
                                <strong>Official Club Email:</strong><br>
                                <a href="mailto:<?= e($club['contact_email']) ?>" class="text-light opacity-75 text-decoration-none"><?= e($club['contact_email']) ?></a>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-2 mb-3">
                            <i class="fa-solid fa-phone text-gold mt-1"></i>
                            <div>
                                <strong>Helpline Phone:</strong><br>
                                <a href="tel:<?= e($club['contact_phone']) ?>" class="text-light opacity-75 text-decoration-none"><?= e($club['contact_phone']) ?></a>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-2 mb-3">
                            <i class="fa-regular fa-clock text-gold mt-1"></i>
                            <div>
                                <strong>Regular Meetings:</strong><br>
                                <span class="text-light opacity-75"><?= e($club['meeting_schedule']) ?></span>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="fa-solid fa-location-dot text-gold mt-1"></i>
                            <div>
                                <strong>Room Location:</strong><br>
                                <span class="text-light opacity-75"><?= e($club['room_location']) ?></span>
                            </div>
                        </li>
                    </ul>
                </div>

                <!-- Club Achievements -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                    <h5 class="fw-bold text-navy mb-3 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-trophy text-gold"></i> Club Trophies &amp; Laurels
                    </h5>
                    <?php if (!empty($achievements)): ?>
                        <div class="d-grid gap-2.5">
                            <?php foreach ($achievements as $ach): ?>
                                <div class="p-2.5 rounded-3 bg-light border">
                                    <span class="badge bg-gold text-dark small mb-1"><?= e($ach['award_position']) ?></span>
                                    <h6 class="fw-bold text-navy mb-1" style="font-size: 0.88rem;"><?= e($ach['title']) ?></h6>
                                    <div class="small text-muted" style="font-size: 0.75rem;"><?= format_date($ach['achievement_date']) ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted small mb-0">No awards recorded yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Gallery Lightbox -->
<div class="modal fade" id="galleryPreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 bg-navy text-white">
                <h5 class="modal-title fw-bold" id="modalPreviewTitle">Gallery Preview</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 text-center bg-dark">
                <img id="modalPreviewImg" src="" alt="Preview" class="img-fluid" style="max-height: 500px; object-fit: contain;">
            </div>
            <div class="modal-footer border-0 bg-white">
                <p id="modalPreviewCaption" class="small text-muted mb-0"></p>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
