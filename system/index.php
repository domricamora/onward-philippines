<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

$currentUser = Auth::requireLogin(3.0);
$dashboardRepository = new DashboardRepository($conn);
$today = date('m/d/Y');
$totalDueToday = $dashboardRepository->dueTodayCount($today);
$totalRegistrations = $dashboardRepository->registrationCount();
$availableYears = $dashboardRepository->listAvailableYears();
$selectedYear = isset($_GET['year']) ? (int) $_GET['year'] : (int) date('Y');

if (!in_array($selectedYear, $availableYears, true)) {
    $selectedYear = (int) ($availableYears[0] ?? date('Y'));
}

$chartOverview = $dashboardRepository->monthlyOverview($selectedYear, $today);
$collectiblesQuota = $dashboardRepository->currentMonthCollectiblesQuota($today);
?>
<!DOCTYPE html>
<html lang="en">
<?php include_once 'head.php'; ?>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        <?php include_once 'header.php'; ?>
        <?php include_once 'sidebar.php'; ?>

        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Dashboard</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <div class="row g-4">
                        <div class="col-lg-3 col-6">
                            <div class="small-box dashboard-tile dashboard-tile-due">
                                <div class="inner">
                                    <h3><?php echo $totalDueToday; ?></h3>
                                    <p>Payments Due Today</p>
                                </div>
                                <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M2.25 2.25a.75.75 0 000 1.5h1.386c.17 0 .318.114.362.278l2.558 9.592a3.752 3.752 0 00-2.806 3.63c0 .414.336.75.75.75h15.75a.75.75 0 000-1.5H5.378A2.25 2.25 0 017.5 15h11.218a.75.75 0 00.674-.421 60.358 60.358 0 002.96-7.228.75.75 0 00-.525-.965A60.864 60.864 0 005.68 4.509l-.232-.867A1.875 1.875 0 003.636 2.25H2.25zM3.75 20.25a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0zM16.5 20.25a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0z"></path>
                                </svg>
                                <a href="paymentdue.php" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                    More info <i class="bi bi-link-45deg"></i>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-3 col-6">
                            <div class="small-box dashboard-tile dashboard-tile-pastdue">
                                <div class="inner">
                                    <h3>Past Due</h3>
                                    <p>Lapse Payment (One Month Onwards)</p>
                                </div>
                                <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M18.375 2.25c-1.035 0-1.875.84-1.875 1.875v15.75c0 1.035.84 1.875 1.875 1.875h.75c1.035 0 1.875-.84 1.875-1.875V4.125c0-1.036-.84-1.875-1.875-1.875h-.75zM9.75 8.625c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-.75a1.875 1.875 0 01-1.875-1.875V8.625zM3 13.125c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v6.75c0 1.035-.84-1.875-1.875 1.875h-.75A1.875 1.875 0 013 19.875v-6.75z"></path>
                                </svg>
                                <a href="pastduecollectibles.php" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                    More info <i class="bi bi-link-45deg"></i>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-3 col-6">
                            <div class="small-box dashboard-tile dashboard-tile-dormant">
                                <div class="inner">
                                    <h3>Dormant Accounts</h3>
                                    <p>3 Months / Forfeited</p>
                                </div>
                                <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path clip-rule="evenodd" fill-rule="evenodd" d="M2.25 13.5a8.25 8.25 0 018.25-8.25.75.75 0 01.75.75v6.75H18a.75.75 0 01.75.75 8.25 8.25 0 01-16.5 0z"></path>
                                    <path clip-rule="evenodd" fill-rule="evenodd" d="M12.75 3a.75.75 0 01.75-.75 8.25 8.25 0 018.25 8.25.75.75 0 01-.75.75h-7.5a.75.75 0 01-.75-.75V3z"></path>
                                </svg>
                                <a href="dormantaccounts.php" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                    More info <i class="bi bi-link-45deg"></i>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-3 col-6">
                            <div class="small-box dashboard-tile dashboard-tile-registrations">
                                <div class="inner">
                                    <h3><?php echo $totalRegistrations; ?></h3>
                                    <p>User Registrations</p>
                                </div>
                                <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M6.25 6.375a4.125 4.125 0 118.25 0 4.125 4.125 0 01-8.25 0zM3.25 19.125a7.125 7.125 0 0114.25 0v.003l-.001.119a.75.75 0 01-.363.63 13.067 13.067 0 01-6.761 1.873c-2.472 0-4.786-.684-6.76-1.873a.75.75 0 01-.364-.63l-.001-.122zM19.75 7.5a.75.75 0 00-1.5 0v2.25H16a.75.75 0 000 1.5h2.25v2.25a.75.75 0 001.5 0v-2.25H22a.75.75 0 000-1.5h-2.25V7.5z"></path>
                                </svg>
                                <a href="membertable.php" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                    More info <i class="bi bi-link-45deg"></i>
                                </a>
                            </div>
                        </div>

                        <?php if ((float) $currentUser['userLevel'] === 1.0) { ?>
                        <div class="col-lg-3 col-6">
                            <div class="small-box dashboard-tile dashboard-tile-collectibles">
                                <div class="inner">
                                    <h3>Coordinator</h3>
                                    <p>Collectibles</p>
                                </div>
                                <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path clip-rule="evenodd" fill-rule="evenodd" d="M2.25 13.5a8.25 8.25 0 018.25-8.25.75.75 0 01.75.75v6.75H18a.75.75 0 01.75.75 8.25 8.25 0 01-16.5 0z"></path>
                                    <path clip-rule="evenodd" fill-rule="evenodd" d="M12.75 3a.75.75 0 01.75-.75 8.25 8.25 0 018.25 8.25.75.75 0 01-.75.75h-7.5a.75.75 0 01-.75-.75V3z"></path>
                                </svg>
                                <a href="coordinatoraccounts.php" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                    More info <i class="bi bi-link-45deg"></i>
                                </a>
                            </div>
                        </div>
                        <?php } ?>

                        <div class="col-lg-3 col-6">
                            <div class="small-box dashboard-tile dashboard-tile-matured">
                                <div class="inner">
                                    <h3>Matured</h3>
                                    <p>Member Accounts</p>
                                </div>
                                <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M18.375 2.25c-1.035 0-1.875.84-1.875 1.875v15.75c0 1.035.84 1.875 1.875 1.875h.75c1.035 0 1.875-.84 1.875-1.875V4.125c0-1.036-.84-1.875-1.875-1.875h-.75zM9.75 8.625c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-.75a1.875 1.875 0 01-1.875-1.875V8.625zM3 13.125c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v6.75c0 1.035-.84-1.875-1.875 1.875h-.75A1.875 1.875 0 013 19.875v-6.75z"></path>
                                </svg>
                                <a href="maturedaccounts.php" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                    More info <i class="bi bi-link-45deg"></i>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-3 col-6">
                            <div class="small-box dashboard-tile dashboard-tile-used">
                                <div class="inner">
                                    <h3>Used Membership</h3>
                                    <p>Members with Used Status</p>
                                </div>
                                <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M2.25 2.25a.75.75 0 000 1.5h1.386c.17 0 .318.114.362.278l2.558 9.592a3.752 3.752 0 00-2.806 3.63c0 .414.336.75.75.75h15.75a.75.75 0 000-1.5H5.378A2.25 2.25 0 017.5 15h11.218a.75.75 0 00.674-.421 60.358 60.358 0 002.96-7.228.75.75 0 00-.525-.965A60.864 60.864 0 005.68 4.509l-.232-.867A1.875 1.875 0 003.636 2.25H2.25zM3.75 20.25a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0zM16.5 20.25a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0z"></path>
                                </svg>
                                <a href="membertableused.php" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                    More info <i class="bi bi-link-45deg"></i>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-3 col-6">
                            <div class="small-box dashboard-tile dashboard-tile-active">
                                <div class="inner">
                                    <h3>Active Members</h3>
                                    <p>Updated Payments / Unused Status</p>
                                </div>
                                <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M2.25 2.25a.75.75 0 000 1.5h1.386c.17 0 .318.114.362.278l2.558 9.592a3.752 3.752 0 00-2.806 3.63c0 .414.336.75.75.75h15.75a.75.75 0 000-1.5H5.378A2.25 2.25 0 017.5 15h11.218a.75.75 0 00.674-.421 60.358 60.358 0 002.96-7.228.75.75 0 00-.525-.965A60.864 60.864 0 005.68 4.509l-.232-.867A1.875 1.875 0 003.636 2.25H2.25zM3.75 20.25a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0zM16.5 20.25a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0z"></path>
                                </svg>
                                <a href="membertableactive.php" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                    More info <i class="bi bi-link-45deg"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4 mt-1">
                        <div class="col-12 col-xl-8">
                            <div class="card dashboard-chart-card h-100">
                                <div class="card-header dashboard-chart-header">
                                    <div>
                                        <p class="dashboard-chart-kicker mb-1">Dashboard Analytics</p>
                                        <h4 class="card-title mb-0">Registrations, Payments, and Late Payments</h4>
                                    </div>
                                    <form method="get" class="dashboard-year-form">
                                        <label for="dashboardYear" class="form-label mb-1">Year</label>
                                        <select id="dashboardYear" name="year" class="form-select" onchange="this.form.submit()">
                                            <?php foreach ($availableYears as $yearOption) { ?>
                                                <option value="<?php echo (int) $yearOption; ?>" <?php echo (int) $yearOption === $selectedYear ? 'selected' : ''; ?>>
                                                    <?php echo (int) $yearOption; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </form>
                                </div>
                                <div class="card-body">
                                    <div class="dashboard-chart-highlights">
                                        <div class="dashboard-highlight dashboard-highlight-registrations">
                                            <span class="dashboard-highlight-label">Registrations</span>
                                            <strong><?php echo array_sum($chartOverview['registrations']); ?></strong>
                                        </div>
                                        <div class="dashboard-highlight dashboard-highlight-payments">
                                            <span class="dashboard-highlight-label">Paid Payments</span>
                                            <strong><?php echo array_sum($chartOverview['payments']); ?></strong>
                                        </div>
                                        <div class="dashboard-highlight dashboard-highlight-late">
                                            <span class="dashboard-highlight-label">Late Payments</span>
                                            <strong><?php echo array_sum($chartOverview['latePayments']); ?></strong>
                                        </div>
                                    </div>
                                    <div class="dashboard-chart-wrap">
                                        <canvas id="dashboardOverviewChart" height="140"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-xl-4">
                            <div class="card dashboard-chart-card h-100">
                                <div class="card-header dashboard-chart-header">
                                    <div>
                                        <p class="dashboard-chart-kicker mb-1">Collectibles Quota</p>
                                        <h4 class="card-title mb-0">Current Month Collection Rate</h4>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="dashboard-status-grid">
                                        <div class="dashboard-highlight dashboard-highlight-target">
                                            <span class="dashboard-highlight-label">Target</span>
                                            <strong><?php echo number_format((float) $collectiblesQuota['target'], 2); ?></strong>
                                        </div>
                                        <div class="dashboard-highlight dashboard-highlight-payments">
                                            <span class="dashboard-highlight-label">Collected</span>
                                            <strong><?php echo number_format((float) $collectiblesQuota['collected'], 2); ?></strong>
                                        </div>
                                        <div class="dashboard-highlight dashboard-highlight-late">
                                            <span class="dashboard-highlight-label">Remaining</span>
                                            <strong><?php echo number_format((float) $collectiblesQuota['remaining'], 2); ?></strong>
                                        </div>
                                    </div>
                                    <div class="dashboard-chart-wrap dashboard-chart-wrap-sm">
                                        <div class="dashboard-donut-wrap">
                                            <canvas id="dashboardQuotaChart" height="220"></canvas>
                                            <div class="dashboard-donut-center">
                                                <strong><?php echo number_format((float) $collectiblesQuota['percentage'], 1); ?>%</strong>
                                                <span><?php echo htmlspecialchars((string) $collectiblesQuota['monthLabel']); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <?php include_once 'footer.php'; ?>
    </div>
    <?php renderFooterScripts(); ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Chart === 'undefined') {
                return;
            }

            Chart.defaults.color = '#dce8ff';
            Chart.defaults.borderColor = 'rgba(255, 255, 255, 0.08)';
            Chart.defaults.font.family = 'Source Sans 3, sans-serif';

            var overviewCanvas = document.getElementById('dashboardOverviewChart');
            if (overviewCanvas) {
                new Chart(overviewCanvas, {
                    type: 'line',
                    data: {
                        labels: <?php echo json_encode($chartOverview['labels']); ?>,
                        datasets: [
                            {
                                label: 'Registrations',
                                data: <?php echo json_encode($chartOverview['registrations']); ?>,
                                borderColor: '#f6c85f',
                                backgroundColor: 'rgba(246, 200, 95, 0.18)',
                                tension: 0.35,
                                fill: true,
                                pointRadius: 3,
                                pointHoverRadius: 5
                            },
                            {
                                label: 'Paid Payments',
                                data: <?php echo json_encode($chartOverview['payments']); ?>,
                                borderColor: '#4fc3f7',
                                backgroundColor: 'rgba(79, 195, 247, 0.16)',
                                tension: 0.35,
                                fill: true,
                                pointRadius: 3,
                                pointHoverRadius: 5
                            },
                            {
                                label: 'Late Payments',
                                data: <?php echo json_encode($chartOverview['latePayments']); ?>,
                                borderColor: '#ff7a7a',
                                backgroundColor: 'rgba(255, 122, 122, 0.14)',
                                tension: 0.35,
                                fill: true,
                                pointRadius: 3,
                                pointHoverRadius: 5
                            }
                        ]
                    },
                    options: {
                        maintainAspectRatio: false,
                        interaction: {
                            mode: 'index',
                            intersect: false
                        },
                        plugins: {
                            legend: {
                                position: 'top',
                                align: 'start',
                                labels: {
                                    usePointStyle: true,
                                    boxWidth: 10,
                                    padding: 18
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: {
                                    display: false
                                }
                            },
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0
                                }
                            }
                        }
                    }
                });
            }

            var quotaCanvas = document.getElementById('dashboardQuotaChart');
            if (quotaCanvas) {
                new Chart(quotaCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: ['Collected', 'Remaining'],
                        datasets: [{
                            data: [
                                <?php echo json_encode((float) $collectiblesQuota['collected']); ?>,
                                <?php echo json_encode((float) $collectiblesQuota['remaining']); ?>
                            ],
                            backgroundColor: ['#4fc3f7', 'rgba(255,255,255,0.12)'],
                            borderColor: ['rgba(79, 195, 247, 0.15)', 'rgba(255,255,255,0.04)'],
                            borderWidth: 2,
                            hoverOffset: 6
                        }]
                    },
                    options: {
                        maintainAspectRatio: false,
                        cutout: '72%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    usePointStyle: true,
                                    boxWidth: 10,
                                    padding: 16
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
</body>
</html>
