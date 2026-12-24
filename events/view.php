<?php
/**
 * AKAL CAMPUS CONNECT - Detailed Event View & Registration
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

$id = (int)($_GET['id'] ?? 0);
$slug = trim($_GET['slug'] ?? '');

if ($id > 0) {
    $event = db_fetch("SELECT e.*, d.name AS department_name, d.code AS dept_code, c.name AS club_name, c.logo AS club_logo 
                       FROM events e 
                       JOIN departments d ON e.department_id = d.id 
                       LEFT JOIN clubs c ON e.club_id = c.id 
                       WHERE e.id = ?", [$id]);
} elseif (!empty($slug)) {
    $event = db_fetch("SELECT e.*, d.name AS department_name, d.code AS dept_code, c.name AS club_name, c.logo AS club_logo 
                       FROM events e 
                       JOIN departments d ON e.department_id = d.id 
                       LEFT JOIN clubs c ON e.club_id = c.id 
                       WHERE e.slug = ?", [$slug]);
} else {
    redirect('events/index.php');
}

if (!$event) {
    set_flash('danger', 'Event not found.');
    redirect('events/index.php');
}

$eventId = $event['id'];
$pageTitle = e($event['title']) . ' - AKAL CAMPUS CONNECT';

// Check registration status for current student
$isRegistered = false;
$userRegistration = null;
if (is_logged_in() && has_role('student')) {
    $userRegistration = db_fetch("SELECT * FROM event_registrations WHERE event_id = ? AND user_id = ?", [$eventId, current_user_id()]);
    if ($userRegistration) {
        $isRegistered = true;
    }
}

// Student profile for autofill
$studentProfile = is_logged_in() && has_role('student') ? get_student_profile() : null;

// Event gallery photos
$gallery = db_fetch_all("SELECT * FROM gallery WHERE event_id = ? ORDER BY id DESC", [$eventId]);

// Registered attendees list (limit 12)
$attendees = db_fetch_all("SELECT student_name, department, status, attended FROM event_registrations WHERE event_id = ? ORDER BY id DESC LIMIT 12", [$eventId]);

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Event Hero Banner -->
<section class="position-relative text-white py-5" style="background: linear-gradient(135deg, rgba(7, 19, 38, 0.94) 0%, rgba(15, 43, 92, 0.9) 100%), url('<?= e(upload_url($event['poster'])) ?>') center/cover no-repeat;">
    <div class="container py-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb text-light mb-0" style="font-size: 0.85rem;">
                        <li class="breadcrumb-item"><a href="<?= url('index.php') ?>" class="text-light text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?= url('events/index.php') ?>" class="text-light text-decoration-none">Events</a></li>
                        <li class="breadcrumb-item active text-warning" aria-current="page"><?= e($event['category']) ?></li>
                    </ol>
                </nav>

                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <span class="badge bg-gold text-dark fw-bold text-uppercase"><?= e($event['category']) ?></span>
                    <span class="badge bg-white bg-opacity-20 text-white"><?= e($event['dept_code']) ?> &bull; <?= e($event['department_name']) ?></span>
                    <?php if (!empty($event['club_name'])): ?>
                        <span class="badge bg-primary text-white"><i class="fa-solid fa-users me-1"></i> <?= e($event['club_name']) ?></span>
                    <?php endif; ?>
                    <span class="badge-status badge-<?= e($event['status']) ?>"><?= ucfirst($event['status']) ?></span>
                </div>

                <h1 class="display-4 fw-extrabold mb-3 text-white"><?= e($event['title']) ?></h1>

                <div class="d-flex flex-wrap gap-4 text-light opacity-90 small mb-4">
                    <div><i class="fa-regular fa-calendar-days text-warning me-1.5"></i> <?= format_date($event['event_date'], 'l, F j, Y') ?></div>
                    <div><i class="fa-regular fa-clock text-warning me-1.5"></i> <?= format_time($event['start_time']) ?> – <?= format_time($event['end_time']) ?></div>
                    <div><i class="fa-solid fa-location-dot text-warning me-1.5"></i> <?= e($event['venue']) ?></div>
                </div>

                <div class="d-flex flex-wrap gap-3">
                    <?php if ($event['status'] === 'completed'): ?>
                        <a href="<?= url('events/report.php?id=' . $event['id']) ?>" target="_blank" class="btn btn-gold px-4 py-2.5 fw-bold">
                            <i class="fa-solid fa-file-pdf me-2"></i> Download Official Event Report
                        </a>
                    <?php elseif ($isRegistered): ?>
                        <button class="btn btn-success px-4 py-2.5 fw-bold" disabled>
                            <i class="fa-solid fa-circle-check me-2"></i> You are Registered (Seat Confirmed)
                        </button>
                    <?php else: ?>
                        <a href="#register-section" class="btn btn-gold px-4 py-2.5 fw-bold shadow">
                            <i class="fa-solid fa-ticket me-2"></i> Register for Event
                        </a>
                    <?php endif; ?>
                    <a href="<?= url('events/calendar.php') ?>" class="btn btn-outline-light px-4 py-2.5">
                        <i class="fa-solid fa-calendar-plus me-1.5"></i> Add to Calendar
                    </a>
                </div>
            </div>

            <!-- Event Quick Stats / QR Token Card -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white text-navy p-4 text-center">
                    <img src="<?= e(upload_url($event['poster'])) ?>" alt="<?= e($event['title']) ?>" class="img-fluid rounded-3 mb-3 shadow-sm object-fit-cover" style="max-height: 180px; width: 100%;">
                    
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                        <span class="small text-muted">Participation Capacity:</span>
                        <span class="fw-bold text-navy"><?= $event['registered_count'] ?> / <?= $event['max_participants'] ?> seats</span>
                    </div>

                    <!-- Progress bar -->
                    <?php 
                        $pct = $event['max_participants'] > 0 ? min(100, round(($event['registered_count'] / $event['max_participants']) * 100)) : 0;
                    ?>
                    <div class="progress mb-3" style="height: 8px;">
                        <div class="progress-bar bg-royal" role="progressbar" style="width: <?= $pct ?>%;" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>

                    <div class="text-start small text-secondary">
                        <div class="mb-1.5"><i class="fa-solid fa-user-tie text-royal me-2"></i><strong>Faculty Coordinator:</strong> <?= e($event['faculty_coordinator']) ?></div>
                        <?php if (!empty($event['chief_guest'])): ?>
                            <div class="mb-1.5"><i class="fa-solid fa-star text-gold me-2"></i><strong>Chief Guest:</strong> <?= e($event['chief_guest']) ?></div>
                        <?php endif; ?>
                        <div><i class="fa-solid fa-qrcode text-navy me-2"></i><strong>Event Token:</strong> <code><?= e($event['qr_code_token'] ?? 'AU-EV-' . $event['id']) ?></code></div>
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
            <!-- Left Main Column -->
            <div class="col-lg-8">
                <!-- Description -->
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-4 bg-white">
                    <h3 class="fw-bold text-navy mb-3 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-align-left text-royal"></i> About the Event
                    </h3>
                    <div class="leading-relaxed text-secondary mb-4">
                        <?= nl2br(e($event['description'])) ?>
                    </div>

                    <?php if (!empty($event['activities_conducted'])): ?>
                        <h5 class="fw-bold text-navy mb-2 pt-3 border-top"><i class="fa-solid fa-list-check text-royal me-2"></i>Activities &amp; Sessions Conducted</h5>
                        <div class="p-3.5 rounded-3 bg-light border text-secondary small leading-relaxed mb-4">
                            <?= nl2br(e($event['activities_conducted'])) ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($event['learning_outcomes'])): ?>
                        <h5 class="fw-bold text-navy mb-2"><i class="fa-solid fa-graduation-cap text-sky me-2"></i>Expected Learning Outcomes</h5>
                        <div class="p-3.5 rounded-3 bg-sky-light border text-dark small leading-relaxed mb-4">
                            <?= nl2br(e($event['learning_outcomes'])) ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($event['skills_developed'])): ?>
                        <h5 class="fw-bold text-navy mb-2"><i class="fa-solid fa-wrench text-gold me-2"></i>Key Skills Developed</h5>
                        <p class="text-muted small mb-0"><?= e($event['skills_developed']) ?></p>
                    <?php endif; ?>
                </div>

                <!-- Winners & Rewards (If Completed) -->
                <?php if ($event['status'] === 'completed' && (!empty($event['winners']) || !empty($event['rewards_certificates']))): ?>
                    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-4 bg-white">
                        <h3 class="fw-bold text-navy mb-4 d-flex align-items-center gap-2">
                            <i class="fa-solid fa-trophy text-gold"></i> Winners &amp; Honors Distributed
                        </h3>

                        <?php if (!empty($event['winners'])): ?>
                            <div class="p-3.5 rounded-3 bg-warning bg-opacity-10 border border-warning border-opacity-25 mb-4">
                                <h6 class="fw-bold text-dark mb-2"><i class="fa-solid fa-crown text-warning me-2"></i>Competition Winners &amp; Positions:</h6>
                                <div class="text-secondary small leading-relaxed">
                                    <?= nl2br(e($event['winners'])) ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($event['rewards_certificates'])): ?>
                            <div class="small text-secondary">
                                <strong>Rewards &amp; Merit Awards:</strong><br>
                                <?= e($event['rewards_certificates']) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <!-- Event Gallery -->
                <?php if (!empty($gallery)): ?>
                    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-4 bg-white">
                        <h3 class="fw-bold text-navy mb-4 d-flex align-items-center gap-2">
                            <i class="fa-solid fa-images text-royal"></i> Event Photographs &amp; Moments
                        </h3>
                        <div class="row g-2">
                            <?php foreach ($gallery as $photo): ?>
                                <div class="col-6 col-md-4">
                                    <div class="rounded-3 overflow-hidden shadow-sm" style="height: 140px;">
                                        <img src="<?= e(upload_url($photo['image_path'])) ?>" alt="<?= e($photo['title']) ?>" class="w-100 h-100 object-fit-cover gallery-thumb-trigger" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#galleryPreviewModal" data-img-src="<?= e(upload_url($photo['image_path'])) ?>" data-img-title="<?= e($photo['title']) ?>" data-img-caption="<?= e($photo['caption']) ?>">
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- WORKING EVENT REGISTRATION FORM -->
                <?php if ($event['status'] !== 'completed'): ?>
                    <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5 bg-white" id="register-section">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="stat-icon bg-royal text-white" style="width: 52px; height: 52px;">
                                <i class="fa-solid fa-ticket"></i>
                            </div>
                            <div>
                                <h3 class="fw-bold text-navy mb-0">Register for this Event</h3>
                                <p class="text-muted small mb-0">Confirm your seat to participate and receive an official certificate</p>
                            </div>
                        </div>

                        <?php if ($isRegistered): ?>
                            <div class="alert alert-success d-flex align-items-center rounded-3 p-3">
                                <i class="fa-solid fa-circle-check fs-3 me-3 text-success"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">Registration Confirmed!</h6>
                                    <div class="small text-secondary">
                                        You are officially registered for <strong><?= e($event['title']) ?></strong>.
                                        Present your University ID or registration number at the venue entrance.
                                    </div>
                                </div>
                            </div>
                        <?php elseif ($event['registered_count'] >= $event['max_participants']): ?>
                            <div class="alert alert-warning d-flex align-items-center rounded-3 p-3">
                                <i class="fa-solid fa-circle-exclamation fs-3 me-3 text-warning"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">House Full (Seats Filled)</h6>
                                    <div class="small text-secondary">
                                        Maximum capacity of <?= $event['max_participants'] ?> seats has been reached for this event. You may check with the faculty coordinator for spot entry permissions.
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <form method="POST" action="<?= url('events/register.php') ?>" class="needs-validation">
                                <?= csrf_field() ?>
                                <input type="hidden" name="event_id" value="<?= $eventId ?>">

                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-navy small">Full Name <span class="text-danger">*</span></label>
                                        <input type="text" name="student_name" class="form-control" required value="<?= e($studentProfile['name'] ?? ($loggedInUser['name'] ?? '')) ?>" placeholder="e.g. Navjot Singh">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-navy small">University Reg. Number <span class="text-danger">*</span></label>
                                        <input type="text" name="reg_no" class="form-control" required value="<?= e($studentProfile['reg_no'] ?? '') ?>" placeholder="e.g. AU2024CSE015">
                                    </div>
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-navy small">Institutional Email <span class="text-danger">*</span></label>
                                        <input type="email" name="email" class="form-control" required value="<?= e($studentProfile['email'] ?? ($loggedInUser['email'] ?? '')) ?>" placeholder="name@akal.edu.in">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-navy small">Contact Phone Number <span class="text-danger">*</span></label>
                                        <input type="tel" name="phone" class="form-control" required value="<?= e($studentProfile['phone'] ?? ($loggedInUser['phone'] ?? '')) ?>" placeholder="+91 98765 43210">
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold text-navy small">Department / Semester</label>
                                    <input type="text" name="department" class="form-control" value="<?= e($studentProfile['department_name'] ?? '') ?>" placeholder="e.g. Department of Computer Science & Engineering">
                                </div>

                                <button type="submit" class="btn btn-akal btn-lg w-100 fw-bold py-3 shadow">
                                    <i class="fa-solid fa-ticket me-2"></i> Confirm My Free Registration
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Right Sidebar -->
            <div class="col-lg-4">
                <!-- Event Schedule & Venue -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-navy text-white mb-4">
                    <h5 class="fw-bold text-white mb-3 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-clock text-gold"></i> Date &amp; Location
                    </h5>
                    <ul class="list-unstyled small mb-0">
                        <li class="d-flex align-items-start gap-2 mb-3">
                            <i class="fa-regular fa-calendar text-gold mt-1"></i>
                            <div>
                                <strong>Date:</strong><br>
                                <span class="text-light opacity-75"><?= format_date($event['event_date'], 'l, M d, Y') ?></span>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-2 mb-3">
                            <i class="fa-regular fa-clock text-gold mt-1"></i>
                            <div>
                                <strong>Timing:</strong><br>
                                <span class="text-light opacity-75"><?= format_time($event['start_time']) ?> to <?= format_time($event['end_time']) ?></span>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-2 mb-3">
                            <i class="fa-solid fa-location-dot text-gold mt-1"></i>
                            <div>
                                <strong>Venue:</strong><br>
                                <span class="text-light opacity-75"><?= e($event['venue']) ?></span>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="fa-solid fa-envelope text-gold mt-1"></i>
                            <div>
                                <strong>Faculty Coordinator:</strong><br>
                                <span class="text-light opacity-75"><?= e($event['faculty_coordinator']) ?></span>
                            </div>
                        </li>
                    </ul>
                </div>

                <!-- Recent Registered Attendees Teaser -->
                <?php if (!empty($attendees)): ?>
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                        <h6 class="fw-bold text-navy mb-3 d-flex align-items-center gap-2">
                            <i class="fa-solid fa-users text-royal"></i> Registered Students (<?= count($attendees) ?>)
                        </h6>
                        <div class="d-grid gap-2">
                            <?php foreach ($attendees as $att): ?>
                                <div class="d-flex justify-content-between align-items-center p-2 rounded-2 bg-light small">
                                    <span class="fw-semibold text-navy text-truncate" style="max-width: 170px;"><?= e($att['student_name']) ?></span>
                                    <span class="badge bg-success bg-opacity-10 text-success" style="font-size: 0.7rem;">Confirmed</span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- PDF Event Report Download Button -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white text-center">
                    <div class="stat-icon bg-danger bg-opacity-10 text-danger mx-auto mb-2" style="width: 48px; height: 48px;">
                        <i class="fa-solid fa-file-pdf"></i>
                    </div>
                    <h6 class="fw-bold text-navy mb-1">Official Event Document</h6>
                    <p class="text-muted small mb-3">Print or archive complete post-event activities and committee proceedings.</p>
                    <a href="<?= url('events/report.php?id=' . $event['id']) ?>" target="_blank" class="btn btn-outline-danger btn-sm w-100 py-2">
                        <i class="fa-solid fa-print me-1"></i> View / Print Event Report
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
