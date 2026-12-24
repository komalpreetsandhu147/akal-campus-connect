<?php
/**
 * AKAL CAMPUS CONNECT - Club Leaderboard & Activity Comparison
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Club Leaderboard & Rankings - AKAL CAMPUS CONNECT';

$deptFilter = (int)($_GET['department'] ?? 0);

// Fetch departments for filter
$departments = db_fetch_all("SELECT id, name, code FROM departments ORDER BY name ASC");

// Fetch overall rankings
$sql = "SELECT c.*, d.name AS department_name, d.code AS dept_code,
        (SELECT COUNT(*) FROM club_members cm WHERE cm.club_id = c.id) AS member_count,
        (SELECT COUNT(*) FROM events ev WHERE ev.club_id = c.id) AS total_events,
        (SELECT COUNT(*) FROM events ev WHERE ev.club_id = c.id AND ev.category = 'Workshops') AS workshop_count,
        (SELECT COUNT(*) FROM achievements ach WHERE ach.club_id = c.id) AS achievement_count,
        (SELECT IFNULL(SUM(points), 0) FROM leaderboard_points lp WHERE lp.club_id = c.id) AS verified_points
        FROM clubs c 
        JOIN departments d ON c.department_id = d.id 
        WHERE c.status = 'active'";

$params = [];
if ($deptFilter > 0) {
    $sql .= " AND c.department_id = ?";
    $params[] = $deptFilter;
}

$sql .= " ORDER BY c.points DESC, verified_points DESC";
$rankedClubs = db_fetch_all($sql, $params);

// Fetch recent points activity log
$recentPoints = db_fetch_all("SELECT lp.*, c.name AS club_name 
                              FROM leaderboard_points lp 
                              JOIN clubs c ON lp.club_id = c.id 
                              ORDER BY lp.awarded_date DESC, lp.id DESC LIMIT 10");

// Data for Chart.js
$chartLabels = [];
$chartPoints = [];
foreach (array_slice($rankedClubs, 0, 7) as $rc) {
    $chartLabels[] = $rc['name'];
    $chartPoints[] = (int)$rc['points'];
}

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Leaderboard Hero -->
<section class="hero-gradient py-5 text-white">
    <div class="container py-3">
        <div class="max-w-700">
            <span class="hero-badge mb-3"><i class="fa-solid fa-trophy me-2 text-warning"></i> Objective Activity Merit System</span>
            <h1 class="display-5 fw-extrabold mb-2">University Club Leaderboard</h1>
            <p class="lead text-light opacity-90 mb-0">
                Transparent rankings based on verified hackathons organized, workshop outreach, student participation, and state/national championship trophies.
            </p>
        </div>
    </div>
</section>

<!-- Filter & Metrics Explanation -->
<section class="py-4 bg-white border-bottom">
    <div class="container">
        <div class="row align-items-center g-3">
            <div class="col-md-6 col-lg-4">
                <form method="GET" action="<?= url('clubs/leaderboard.php') ?>" class="d-flex align-items-center gap-2">
                    <label class="fw-bold text-navy small text-nowrap">Department:</label>
                    <select name="department" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All University Departments</option>
                        <?php foreach ($departments as $d): ?>
                            <option value="<?= $d['id'] ?>" <?= ($deptFilter == $d['id']) ? 'selected' : '' ?>>
                                <?= e($d['name']) ?> (<?= e($d['code']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>
            <div class="col-md-6 col-lg-8 text-md-end text-muted small">
                <span class="badge bg-gold-light text-dark me-2"><i class="fa-solid fa-calculator text-warning me-1"></i> Transparent Point Rules</span>
                <span>Hackathon: <strong>+100 pts</strong> &bull; Workshop: <strong>+75 pts</strong> &bull; State Award: <strong>+80 pts</strong> &bull; Active Member: <strong>+1 pt</strong></span>
            </div>
        </div>
    </div>
</section>

<!-- Leaderboard Content -->
<section class="py-5 bg-soft">
    <div class="container">
        
        <!-- TOP 3 TROPHY PODIUM (If >= 3 clubs) -->
        <?php if (count($rankedClubs) >= 3): ?>
            <div class="trophy-podium mb-5">
                <!-- Rank 2 -->
                <div class="trophy-card rank-2 text-center" style="width: 320px;">
                    <div class="trophy-icon-glow">
                        <i class="fa-solid fa-medal"></i>
                    </div>
                    <span class="badge bg-secondary mb-2 px-3 py-1 text-uppercase fw-bold">Rank #2 &bull; Silver</span>
                    <h4 class="fw-bold text-navy mb-1 text-truncate"><?= e($rankedClubs[1]['name']) ?></h4>
                    <p class="text-muted small mb-3"><?= e($rankedClubs[1]['department_name']) ?></p>
                    <div class="points-pill mb-3">
                        <i class="fa-solid fa-star"></i> <?= $rankedClubs[1]['points'] ?> Points
                    </div>
                    <div class="d-flex justify-content-center gap-3 small text-muted border-top pt-2">
                        <span><strong><?= $rankedClubs[1]['member_count'] ?></strong> Members</span>
                        <span>&bull;</span>
                        <span><strong><?= $rankedClubs[1]['total_events'] ?></strong> Events</span>
                    </div>
                    <a href="<?= url('clubs/view.php?id=' . $rankedClubs[1]['id']) ?>" class="btn btn-outline-akal btn-sm w-100 mt-3">
                        View Club Profile
                    </a>
                </div>

                <!-- Rank 1 (Gold Winner) -->
                <div class="trophy-card rank-1 text-center" style="width: 360px;">
                    <div class="position-absolute top-0 end-0 m-3">
                        <span class="badge bg-warning text-dark fw-bold px-2 py-1"><i class="fa-solid fa-crown me-1"></i> Champion</span>
                    </div>
                    <div class="trophy-icon-glow">
                        <i class="fa-solid fa-trophy"></i>
                    </div>
                    <span class="badge bg-warning text-dark mb-2 px-3 py-1.5 text-uppercase fw-extrabold">Rank #1 &bull; Gold Cup</span>
                    <h3 class="fw-extrabold text-navy mb-1 text-truncate"><?= e($rankedClubs[0]['name']) ?></h3>
                    <p class="text-muted small mb-3"><?= e($rankedClubs[0]['department_name']) ?></p>
                    <div class="points-pill mb-3 fs-6 py-1.5 px-3">
                        <i class="fa-solid fa-star"></i> <?= $rankedClubs[0]['points'] ?> Points
                    </div>
                    <div class="d-flex justify-content-center gap-4 text-muted border-top pt-2">
                        <span><strong><?= $rankedClubs[0]['member_count'] ?></strong> Members</span>
                        <span>&bull;</span>
                        <span><strong><?= $rankedClubs[0]['total_events'] ?></strong> Events</span>
                    </div>
                    <a href="<?= url('clubs/view.php?id=' . $rankedClubs[0]['id']) ?>" class="btn btn-gold btn-sm w-100 mt-3 py-2 fw-bold">
                        <i class="fa-solid fa-crown me-1"></i> Visit Top Club
                    </a>
                </div>

                <!-- Rank 3 -->
                <div class="trophy-card rank-3 text-center" style="width: 320px;">
                    <div class="trophy-icon-glow">
                        <i class="fa-solid fa-award"></i>
                    </div>
                    <span class="badge mb-2 px-3 py-1 text-uppercase fw-bold" style="background: #ffedd5; color: #ea580c;">Rank #3 &bull; Bronze</span>
                    <h4 class="fw-bold text-navy mb-1 text-truncate"><?= e($rankedClubs[2]['name']) ?></h4>
                    <p class="text-muted small mb-3"><?= e($rankedClubs[2]['department_name']) ?></p>
                    <div class="points-pill mb-3">
                        <i class="fa-solid fa-star"></i> <?= $rankedClubs[2]['points'] ?> Points
                    </div>
                    <div class="d-flex justify-content-center gap-3 small text-muted border-top pt-2">
                        <span><strong><?= $rankedClubs[2]['member_count'] ?></strong> Members</span>
                        <span>&bull;</span>
                        <span><strong><?= $rankedClubs[2]['total_events'] ?></strong> Events</span>
                    </div>
                    <a href="<?= url('clubs/view.php?id=' . $rankedClubs[2]['id']) ?>" class="btn btn-outline-akal btn-sm w-100 mt-3">
                        View Club Profile
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <!-- Visual Analytics: Chart.js -->
        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white mb-5">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
                <div>
                    <h4 class="fw-bold text-navy mb-1"><i class="fa-solid fa-chart-simple text-royal me-2"></i>Performance Points Distribution</h4>
                    <p class="text-muted small mb-0">Visual comparison of top student societies and active engagement metrics</p>
                </div>
                <span class="badge bg-soft text-navy border px-3 py-2 fw-bold align-self-start mt-2 mt-md-0">Live Dynamic Chart</span>
            </div>
            <div style="height: 320px;">
                <canvas id="leaderboardChart"></canvas>
            </div>
        </div>

        <!-- Full Leaderboard Table -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white mb-5">
            <div class="card-header bg-navy text-white p-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-white"><i class="fa-solid fa-list-ol text-gold me-2"></i>Detailed Club Standings</h5>
                <span class="badge bg-white bg-opacity-20 text-white"><?= count($rankedClubs) ?> Registered Clubs</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-muted small text-uppercase">
                        <tr>
                            <th class="ps-4">Rank</th>
                            <th>Club / Society</th>
                            <th>Department</th>
                            <th class="text-center">Members</th>
                            <th class="text-center">Events</th>
                            <th class="text-center">Workshops</th>
                            <th class="text-center">Awards</th>
                            <th class="text-end pe-4">Total Points</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rankedClubs as $index => $c): ?>
                            <?php $rank = $index + 1; ?>
                            <tr>
                                <td class="ps-4">
                                    <?php if ($rank === 1): ?>
                                        <span class="badge bg-warning text-dark fw-bold px-2.5 py-1.5"><i class="fa-solid fa-crown text-warning-dark me-1"></i> #1</span>
                                    <?php elseif ($rank === 2): ?>
                                        <span class="badge bg-secondary fw-bold px-2.5 py-1.5">#2</span>
                                    <?php elseif ($rank === 3): ?>
                                        <span class="badge bg-danger fw-bold px-2.5 py-1.5" style="background-color: #ea580c !important;">#3</span>
                                    <?php else: ?>
                                        <span class="fw-bold text-muted ps-2">#<?= $rank ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="<?= e(upload_url($c['logo'])) ?>" alt="" class="rounded-circle object-fit-cover shadow-sm" style="width: 38px; height: 38px;">
                                        <div>
                                            <a href="<?= url('clubs/view.php?id=' . $c['id']) ?>" class="fw-bold text-navy text-decoration-none hover-royal">
                                                <?= e($c['name']) ?>
                                            </a>
                                            <div class="small text-muted"><?= e($c['category']) ?> &bull; Pres: <?= e($c['president_name']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-navy border"><?= e($c['dept_code']) ?></span>
                                    <span class="small text-secondary d-none d-sm-inline ms-1"><?= e($c['department_name']) ?></span>
                                </td>
                                <td class="text-center fw-semibold text-secondary"><?= $c['member_count'] ?></td>
                                <td class="text-center fw-semibold text-secondary"><?= $c['total_events'] ?></td>
                                <td class="text-center fw-semibold text-secondary"><?= $c['workshop_count'] ?></td>
                                <td class="text-center fw-semibold text-secondary"><?= $c['achievement_count'] ?></td>
                                <td class="text-end pe-4">
                                    <span class="points-pill fs-6 py-1 px-3">
                                        <i class="fa-solid fa-star"></i> <?= $c['points'] ?> pts
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Points Log (Audit Trail) -->
        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
            <h5 class="fw-bold text-navy mb-3 d-flex align-items-center gap-2">
                <i class="fa-solid fa-clock-rotate-left text-royal"></i> Verified Points Activity Log
            </h5>
            <p class="text-muted small mb-4">Every point added to a club's standing is logged and linked to verified events and admin reviews.</p>
            
            <div class="table-responsive">
                <table class="table table-sm table-borderless align-middle mb-0">
                    <thead class="text-muted small border-bottom">
                        <tr>
                            <th>Date</th>
                            <th>Club</th>
                            <th>Activity / Milestone</th>
                            <th>Points Awarded</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        <?php foreach ($recentPoints as $rp): ?>
                            <tr class="border-bottom">
                                <td class="text-muted py-2"><?= format_date($rp['awarded_date']) ?></td>
                                <td class="fw-bold text-navy py-2"><?= e($rp['club_name']) ?></td>
                                <td class="text-secondary py-2">
                                    <span class="badge bg-light text-navy border me-1"><?= e($rp['activity_type']) ?></span>
                                    <?= e($rp['description']) ?>
                                </td>
                                <td class="py-2">
                                    <span class="badge bg-success bg-opacity-10 text-success fw-bold">+<?= $rp['points'] ?> pts</span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</section>

<!-- Chart.js Initialization -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('leaderboardChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($chartLabels) ?>,
                datasets: [{
                    label: 'Merit Activity Points',
                    data: <?= json_encode($chartPoints) ?>,
                    backgroundColor: [
                        '#e7a503', // Akal Gold (Rank 1)
                        '#125875', // Akal Teal (Rank 2)
                        '#1d3461', // Akal Navy (Rank 3)
                        '#207297', // Teal Accent
                        '#4ea9b4', // Sky Blue
                        '#10b981', // Emerald
                        '#64748b'  // Slate
                    ],
                    borderRadius: 8,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        padding: 12,
                        cornerRadius: 8
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f1f5f9' },
                        title: { display: true, text: 'Total Activity Points' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
