<?php
/**
 * AKAL CAMPUS CONNECT - Unified University Footer
 * Styled to seamlessly integrate with Akal University (https://auts.ac.in/)
 */
?>
    <!-- Akal University (auts.ac.in) Footer -->
    <footer class="akal-footer mt-auto no-print">
        <div class="container">
            <div class="row g-4 mb-5">
                <!-- Col 1: University Identity -->
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <img src="https://auts.ac.in/wp-content/uploads/2023/06/webpage-auts-logo-1June23.png" alt="Akal University" style="height: 48px; background: #fff; padding: 4px 8px; border-radius: 6px;">
                    </div>
                    <p class="text-secondary small pe-lg-3">
                        <strong>Akal Campus Connect</strong> is the centralized student activities, academic societies, and departmental governance ecosystem of <strong>Akal University, Talwandi Sabo</strong>.
                    </p>
                    <div class="d-flex gap-2 mt-3">
                        <a href="https://www.facebook.com/AkalUniversity/" target="_blank" class="social-icon-btn" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="https://twitter.com/UniversityAkal" target="_blank" class="social-icon-btn" title="Twitter"><i class="fa-brands fa-x-twitter"></i></a>
                        <a href="https://www.instagram.com/akaluniversity/" target="_blank" class="social-icon-btn" title="Instagram"><i class="fa-brands fa-instagram"></i></a>
                        <a href="https://www.youtube.com/akaluniversityts" target="_blank" class="social-icon-btn" title="YouTube"><i class="fa-brands fa-youtube"></i></a>
                        <a href="https://auts.ac.in/" target="_blank" class="social-icon-btn" title="Official Website auts.ac.in"><i class="fa-solid fa-globe"></i></a>
                    </div>
                </div>

                <!-- Col 2: Quick Links -->
                <div class="col-lg-2 col-md-6 col-6">
                    <h5>Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="<?= url('index.php') ?>">Home Portal</a></li>
                        <li><a href="<?= url('departments/index.php') ?>">Departments</a></li>
                        <li><a href="<?= url('clubs/index.php') ?>">University Clubs</a></li>
                        <li><a href="<?= url('events/index.php') ?>">Campus Events</a></li>
                        <li><a href="<?= url('meetings/index.php') ?>">Official Meetings</a></li>
                        <li><a href="<?= url('clubs/leaderboard.php') ?>">Club Leaderboard</a></li>
                    </ul>
                </div>

                <!-- Col 3: Student Hub -->
                <div class="col-lg-2 col-md-6 col-6">
                    <h5>Student Hub</h5>
                    <ul class="footer-links">
                        <li><a href="<?= url('register.php') ?>">Student Registration</a></li>
                        <li><a href="<?= url('login.php') ?>">Sign In</a></li>
                        <li><a href="<?= url('achievements/index.php') ?>">Achievements &amp; Awards</a></li>
                        <li><a href="<?= url('gallery/index.php') ?>">Photo Gallery</a></li>
                        <li><a href="<?= url('announcements/index.php') ?>">Notices &amp; Bulletins</a></li>
                        <li><a href="https://auts.ac.in/" target="_blank">auts.ac.in Portal</a></li>
                    </ul>
                </div>

                <!-- Col 4: auts.ac.in Admission & Campus Helpline -->
                <div class="col-lg-4 col-md-6">
                    <h5>Admission Helpline</h5>
                    <ul class="list-unstyled text-secondary small mb-3">
                        <li class="d-flex align-items-start gap-2 mb-2">
                            <i class="fa-solid fa-location-dot text-coral mt-1"></i>
                            <span><?= UNIVERSITY_NAME ?>, Raman Road, Talwandi Sabo, Bathinda, Punjab 151302, India</span>
                        </li>
                        <li class="d-flex align-items-center gap-2 mb-2">
                            <i class="fa-solid fa-phone text-coral"></i>
                            <span>24x7 Toll Free: <a href="tel:1800-2020-100" class="text-white fw-bold text-decoration-none">1800-2020-100</a></span>
                        </li>
                        <li class="d-flex align-items-center gap-2 mb-2">
                            <i class="fa-solid fa-mobile-screen text-coral"></i>
                            <span>Campus Admissions: <a href="tel:+919875987455" class="text-secondary text-decoration-none">+91-9875987455</a> / <a href="tel:+917087775533" class="text-secondary text-decoration-none">+91-7087775533</a></span>
                        </li>
                        <li class="d-flex align-items-center gap-2 mb-2">
                            <i class="fa-brands fa-whatsapp text-coral"></i>
                            <span>WhatsApp Helpline: <a href="https://wa.me/918283922577" target="_blank" class="text-secondary text-decoration-none">+91-8283922577</a></span>
                        </li>
                        <li class="d-flex align-items-center gap-2 mb-2">
                            <i class="fa-solid fa-envelope text-coral"></i>
                            <span>Official Email: <a href="mailto:admission@auts.ac.in" class="text-secondary text-decoration-none">admission@auts.ac.in</a> / <a href="mailto:info@auts.ac.in" class="text-secondary text-decoration-none">info@auts.ac.in</a></span>
                        </li>
                    </ul>
                    <div class="p-2.5 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-10">
                        <span class="small text-white fw-semibold d-block mb-1"><i class="fa-solid fa-shield-halved text-coral me-1"></i> Institutional Recognition</span>
                        <span class="text-secondary" style="font-size: 0.78rem;">Established by The Kalgidhar Trust, Baru Sahib. Recognized by University Grants Commission (UGC) under Section 2(f).</span>
                    </div>
                </div>
            </div>

            <!-- Bottom Row -->
            <div class="border-top border-secondary border-opacity-25 pt-4 d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 text-secondary small">
                <div>
                    &copy; <?= date('Y') ?> <strong><?= APP_NAME ?></strong> &bull; <a href="https://auts.ac.in/" target="_blank" class="text-white text-decoration-none">Akal University (auts.ac.in)</a>. All Rights Reserved.
                </div>
                <div class="d-flex gap-3">
                    <a href="https://auts.ac.in/" target="_blank" class="text-secondary text-decoration-none">Akal University Home</a>
                    <span>&bull;</span>
                    <a href="<?= url('about.php') ?>" class="text-secondary text-decoration-none">About Us</a>
                    <span>&bull;</span>
                    <a href="<?= url('contact.php') ?>" class="text-secondary text-decoration-none">Contact &amp; Feedback</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5.3 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom Application JS -->
    <script src="<?= asset('js/main.js') ?>"></script>
</body>
</html>
