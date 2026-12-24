<?php
/**
 * AKAL CAMPUS CONNECT - Contact & Help Desk
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

$pageTitle = 'Contact Us - AKAL CAMPUS CONNECT | Akal University';
$submitted = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (verify_csrf()) {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if ($name && $email && $message) {
            // Save in notifications or flash message
            set_flash('success', 'Thank you, ' . e($name) . '! Your enquiry has been received by the University Student Welfare Office. We will get back to you shortly.');
            $submitted = true;
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="py-5 bg-soft">
    <div class="container py-3">
        <div class="text-center max-w-700 mx-auto mb-5">
            <span class="section-subtitle justify-content-center"><i class="fa-solid fa-headset text-royal"></i> Get In Touch</span>
            <h1 class="display-5 fw-bold text-navy mb-2">Campus Help Desk &amp; Contact</h1>
            <p class="text-muted">Have a query regarding club registrations, departmental events, or portal access? Our team is here to assist you.</p>
        </div>

        <div class="row g-4">
            <!-- Contact Details Card -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-navy text-white h-100">
                    <h4 class="fw-bold mb-4 text-white">University Campus Office</h4>

                    <div class="d-flex align-items-start gap-3 mb-4">
                        <div class="stat-icon bg-white bg-opacity-10 text-gold flex-shrink-0" style="width: 44px; height: 44px;">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1 text-white">Campus Location</h6>
                            <p class="small text-light opacity-75 mb-0">
                                Akal University Campus, Raman Road, Talwandi Sabo, Bathinda, Punjab 151302, India
                            </p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3 mb-4">
                        <div class="stat-icon bg-white bg-opacity-10 text-coral flex-shrink-0" style="width: 44px; height: 44px;">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1 text-white">Telephones &amp; Helplines</h6>
                            <p class="small text-light opacity-75 mb-0">
                                24x7 Toll Free: 1800-2020-100<br>
                                Campus Helpline: +91-9875987455 / +91-7087775533<br>
                                WhatsApp: +91-8283922577
                            </p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3 mb-4">
                        <div class="stat-icon bg-white bg-opacity-10 text-coral flex-shrink-0" style="width: 44px; height: 44px;">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1 text-white">Official Emails &amp; Web</h6>
                            <p class="small text-light opacity-75 mb-0">
                                General Info: info@auts.ac.in<br>
                                Admissions: admission@auts.ac.in<br>
                                Official Portal: <a href="https://auts.ac.in" target="_blank" class="text-coral text-decoration-none">https://auts.ac.in/</a>
                            </p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3">
                        <div class="stat-icon bg-white bg-opacity-10 text-gold flex-shrink-0" style="width: 44px; height: 44px;">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1 text-white">Office Hours</h6>
                            <p class="small text-light opacity-75 mb-0">
                                Monday – Saturday: 9:00 AM – 5:00 PM<br>
                                Sunday: Closed
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Inquiry Form -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white h-100">
                    <h4 class="fw-bold text-navy mb-4">Send Us a Direct Message</h4>

                    <form method="POST" action="<?= url('contact.php') ?>">
                        <?= csrf_field() ?>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-navy small">Your Full Name</label>
                                <input type="text" name="name" class="form-control" placeholder="Gurpreet Singh" required value="<?= e($loggedInUser['name'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-navy small">Email Address</label>
                                <input type="email" name="email" class="form-control" placeholder="name@akal.edu.in" required value="<?= e($loggedInUser['email'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-navy small">Subject</label>
                            <input type="text" name="subject" class="form-control" placeholder="e.g. Query regarding CodeAkal Hackathon registration" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-navy small">Your Message / Feedback</label>
                            <textarea name="message" class="form-control" rows="5" placeholder="Write your enquiry here..." required></textarea>
                        </div>

                        <button type="submit" class="btn btn-akal py-2.5 px-4 fw-bold">
                            <i class="fa-solid fa-paper-plane me-2"></i> Submit Inquiry
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
