<?php
/**
 * AKAL CAMPUS CONNECT - About Akal University
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

$pageTitle = 'About Us - AKAL CAMPUS CONNECT | Akal University';

require_once __DIR__ . '/includes/header.php';
?>

<!-- About Hero -->
<section class="hero-gradient py-5 text-white">
    <div class="container py-4">
        <div class="max-w-700">
            <span class="hero-badge mb-3"><i class="fa-solid fa-building-columns me-2 text-warning"></i> Akal University Profile</span>
            <h1 class="display-4 fw-extrabold mb-3">Excellence in Education, Rooted in Values</h1>
            <p class="lead text-light opacity-90 mb-0">
                Established by The Kalgidhar Trust, Baru Sahib, Akal University blends modern scientific inquiry and technical prowess with timeless ethical principles.
            </p>
        </div>
    </div>
</section>

<!-- Vision & Mission -->
<section class="py-5 bg-white">
    <div class="container py-3">
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="p-4 p-md-5 rounded-4 bg-soft border h-100">
                    <div class="d-inline-flex p-3 rounded-3 bg-royal text-white mb-3 fs-3">
                        <i class="fa-solid fa-eye"></i>
                    </div>
                    <h3 class="fw-bold text-navy mb-3">Our Vision</h3>
                    <p class="text-secondary leading-relaxed">
                        To be an internationally recognized seat of higher learning and research, creating global leaders imbued with high moral values, humanitarian ethics, scientific spirit, and commitment to rural and global upliftment.
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-4 p-md-5 rounded-4 bg-soft border h-100">
                    <div class="d-inline-flex p-3 rounded-3 bg-gold text-white mb-3 fs-3">
                        <i class="fa-solid fa-bullseye"></i>
                    </div>
                    <h3 class="fw-bold text-navy mb-3">Our Mission</h3>
                    <ul class="text-secondary leading-relaxed ps-3 mb-0">
                        <li class="mb-2">To impart value-based education combining spiritual consciousness with modern science and technology.</li>
                        <li class="mb-2">To provide state-of-the-art research laboratories, computing centers, and incubation facilities.</li>
                        <li class="mb-2">To foster student-led clubs, hackathons, and creative societies empowering every student to excel.</li>
                        <li>To serve underprivileged communities through inclusive education, scholarships, and technological outreach.</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Institutional Pillars -->
        <div class="text-center mb-5">
            <span class="section-subtitle justify-content-center">Core Pillars</span>
            <h2 class="display-6 fw-bold text-navy">Why Akal University?</h2>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="stat-icon bg-royal text-white mx-auto mb-3" style="width: 64px; height: 64px; font-size: 1.75rem;">
                        <i class="fa-solid fa-microchip"></i>
                    </div>
                    <h5 class="fw-bold text-navy mb-2">Modern Technical Infrastructure</h5>
                    <p class="text-muted small">High-performance AI/ML compute labs, robotics workshops, and fiber-optic networked smart classrooms.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="stat-icon bg-gold text-white mx-auto mb-3" style="width: 64px; height: 64px; font-size: 1.75rem;">
                        <i class="fa-solid fa-scale-balanced"></i>
                    </div>
                    <h5 class="fw-bold text-navy mb-2">Value-Based Holistic Living</h5>
                    <p class="text-muted small">An environment fostering universal brotherhood, selfless service (Seva), and character formation alongside academic rigor.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="stat-icon bg-sky text-white mx-auto mb-3" style="width: 64px; height: 64px; font-size: 1.75rem;">
                        <i class="fa-solid fa-handshake-angle"></i>
                    </div>
                    <h5 class="fw-bold text-navy mb-2">Dynamic Student Clubs</h5>
                    <p class="text-muted small">Over 15+ student-run clubs across coding, astronomy, fintech, traditional folk arts, and community service.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Vice Chancellor / Leadership Message -->
<section class="py-5 bg-soft border-top">
    <div class="container py-3">
        <div class="row align-items-center g-5">
            <div class="col-lg-4 text-center">
                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=600&auto=format&fit=crop" alt="Dean Student Welfare" class="img-fluid rounded-4 shadow-lg object-fit-cover" style="height: 380px; width: 100%;">
                <h5 class="fw-bold text-navy mt-3 mb-0">Prof. Baljit Singh</h5>
                <span class="text-muted small">Dean Student Welfare, Akal University</span>
            </div>
            <div class="col-lg-8">
                <span class="section-subtitle">Leadership Message</span>
                <h2 class="display-6 fw-bold text-navy mb-3">Welcome to Akal Campus Connect</h2>
                <div class="fst-italic text-secondary fs-5 mb-4 border-start border-4 border-primary ps-3">
                    "True education does not merely train the intellect to solve engineering equations; it inspires the heart to serve society and build a compassionate world."
                </div>
                <p class="text-secondary leading-relaxed">
                    The <strong>Akal Campus Connect</strong> portal is our university's dedicated digital platform to streamline and celebrate every dimension of student co-curricular vitality. Whether you are passionate about building quantum neural networks in CodeAkal, stargazing through astronomical telescopes, or representing Punjab's timeless heritage on national stages, this portal is your launchpad.
                </p>
                <div class="d-flex gap-3 mt-4">
                    <a href="<?= url('departments/index.php') ?>" class="btn btn-akal">Explore Departments</a>
                    <a href="<?= url('clubs/index.php') ?>" class="btn btn-outline-akal">Discover Clubs</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
