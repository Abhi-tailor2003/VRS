<?php
// Start the session to manage user authentication
session_start();

// Redirect to login page if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: pages-login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light" data-menu-color="brand" data-topbar-color="light">

<head>
    <meta charset="utf-8">
    <title>Dashboard | BCPL Lucky Draw</title>

    <!-- Responsive and SEO meta tags -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="BCPL Lucky Draw Dashboard - Manage and Track Lucky Draw Prizes">
    <meta name="author" content="Bubugao Technologies">

    <!-- Favicon -->
    <link rel="shortcut icon" href="assets/images/favicon.ico">

    <!-- CSS Dependencies -->
    <link href="assets/libs/morris.js/morris.css" rel="stylesheet">
    <link href="assets/css/style.min.css" rel="stylesheet">
    <link href="assets/css/icons.min.css" rel="stylesheet">
    <!-- Required ApexCharts CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.42.0/apexcharts.min.css">
    <!-- Required ApexCharts JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.42.0/apexcharts.min.js"></script>

    <style>
        .loader-overlay {
            display: none;
            position: fixed;
            top: 80px;
            left: 240px;
            width: calc(100% - 240px);
            height: calc(100% - 80px);
            background: rgba(255, 255, 255, 0.8);
            z-index: 1050;
            justify-content: center;
            align-items: center;
        }

        .loader {
            border: 6px solid #f3f3f3;
            border-top: 6px solid #3498db;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .table-responsive {
            scrollbar-width: thin;
            scrollbar-color: #7f8181 #f1f1f1;
        }

        .table-responsive::-webkit-scrollbar {
            width: 8px;
        }

        .table-responsive::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .table-responsive::-webkit-scrollbar-thumb {
            background: #7f8181;
            border-radius: 4px;
        }

        .table-responsive::-webkit-scrollbar-thumb:hover {
            background: #00acc1;
        }

        .table thead th {
            position: sticky;
            top: 0;
            background: white;
            z-index: 1;
            box-shadow: 0 1px 1px rgba(0, 0, 0, 0.1);
        }
    </style>

    <!-- External Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <!-- App Configuration -->
    <script src="assets/js/config.js"></script>
</head>

<body>
    <div id="loader-overlay" class="loader-overlay">
        <div class="loader"></div>
    </div>

    <!-- Main Layout Wrapper -->
    <div class="layout-wrapper">

        <!-- Side Navigation Include -->
        <?php include 'side_nav.php'; ?>

        <!-- Page Content Container -->
        <div class="page-content">

            <!-- Top Navigation Bar Include -->
            <?php include 'top_bar.php'; ?>

            <!-- Main Dashboard Container -->
            <div class="px-3">
                <div class="container-fluid">

                    <!-- Page Header -->
                    <div class="py-3 py-lg-4">
                        <div class="row">
                            <div class="col-lg-6">
                                <h4 class="page-title mb-0">Dashboard</h4>
                            </div>
                            <div class="col-lg-6">
                                <div class="d-none d-lg-block">
                                    <ol class="breadcrumb m-0 float-end">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Dashtrap</a></li>
                                        <li class="breadcrumb-item active">Dashboard</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Key Statistics Cards -->
                    <div class="row">
                        <!-- Daily Registration Card -->
                        <div class="col-md-6 col-xl-3">
                            <div class="card">
                                <div class="card-body">
                                    <div class="mb-4">
                                        <span class="badge badge-soft-primary float-end">Daily</span>
                                        <h5 class="card-title mb-0">Registration</h5>
                                    </div>
                                    <div class="row d-flex align-items-center mb-4">
                                        <div class="col-8">
                                            <h2 class="d-flex align-items-center mb-0" id="dailyRegistration">0</h2>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- All-Time Registration Card -->
                        <div class="col-md-6 col-xl-3">
                            <div class="card">
                                <div class="card-body">
                                    <div class="mb-4">
                                        <span class="badge badge-soft-primary float-end">All Time</span>
                                        <h5 class="card-title mb-0">Registration</h5>
                                    </div>
                                    <div class="row d-flex align-items-center mb-4">
                                        <div class="col-8">
                                            <h2 class="d-flex align-items-center mb-0" id="totalRegistration">0</h2>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Daily Claim Card -->
                        <div class="col-md-6 col-xl-3">
                            <div class="card">
                                <div class="card-body">
                                    <div class="mb-4">
                                        <span class="badge badge-soft-primary float-end">Daily</span>
                                        <h5 class="card-title mb-0">Claim</h5>
                                    </div>
                                    <div class="row d-flex align-items-center mb-4">
                                        <div class="col-8">
                                            <h2 class="d-flex align-items-center mb-0" id="dailyClaim">0</h2>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- All-Time Claim Card -->
                        <div class="col-md-6 col-xl-3">
                            <div class="card">
                                <div class="card-body">
                                    <div class="mb-4">
                                        <span class="badge badge-soft-primary float-end">All Time</span>
                                        <h5 class="card-title mb-0">Claim</h5>
                                    </div>
                                    <div class="row d-flex align-items-center mb-4">
                                        <div class="col-8">
                                            <h2 class="d-flex align-items-center mb-0" id="totalClaim">0</h2>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Analytics and Budget Section -->
                    <!-- <div class="row">
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title d-inline-block text-center" style="width: 100%;">Registration and Claim Prizes Analysis</h4>

                                    <div class="d-flex justify-content-center mb-3">
                                        <div class="btn-group" role="group" aria-label="Time period selector">
                                            <input type="radio" class="btn-check" name="timePeriod" id="periodToday" value="today" autocomplete="off">
                                            <label class="btn btn-outline-primary btn-sm" for="periodToday">Today</label>

                                            <input type="radio" class="btn-check" name="timePeriod" id="periodWeek" value="week" autocomplete="off" checked>
                                            <label class="btn btn-outline-primary btn-sm" for="periodWeek">Week</label>

                                            <input type="radio" class="btn-check" name="timePeriod" id="periodMonth" value="month" autocomplete="off">
                                            <label class="btn btn-outline-primary btn-sm" for="periodMonth">Month</label>
                                        </div>
                                    </div>

                                    <div style="position: relative; height: 492px;">
                                        <canvas id="registrationClaimChart" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;"></canvas>
                                    </div>
                                    <div class="row text-center mt-4">
                                        <div class="col-6">
                                            <h4 id="totalRegistrationPrize">₹0.00</h4>
                                            <p class="text-muted mb-0">Total Registration Prizes</p>
                                        </div>
                                        <div class="col-6">
                                            <h4 id="totalClaimPrize">₹0.00</h4>
                                            <p class="text-muted mb-0">Total Claim Prizes</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="row">
                                <div class="col-md-6 col-xl-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="mb-4">
                                                <span class="badge badge-soft-primary float-end">All Time</span>
                                                <h5 class="card-title mb-0">Total Lucky Draw Budget</h5>
                                            </div>
                                            <div class="row d-flex align-items-center mb-4">
                                                <div class="col-8">
                                                    <h2 id="totalBudget" class="d-flex align-items-center mb-0">₹0.00</h2>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 col-xl-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="mb-4">
                                                <span class="badge badge-soft-primary float-end">Daily</span>
                                                <h5 class="card-title mb-0">Today's Budget</h5>
                                            </div>
                                            <div class="row d-flex align-items-center mb-4">
                                                <div class="col-8">
                                                    <h2 id="dailyBudget" class="d-flex align-items-center mb-0">₹0.00</h2>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card mt-3">
                                <div class="card-body">
                                   
                                    <h4 class="header-title mb-3 text-center">Budget Allocation Chart</h4>
                                    <div id="apex-radialbar-2" style="height: 350px;"></div>
                                    <div class="text-center mt-3">
                                        <p class="text-muted font-size-15 mb-0">
                                            <span class="mx-2">
                                                <i class="mdi mdi-checkbox-blank-circle" style="color: #ff6f61;"></i> Total Budget ₹<span id="totalBudgetLegend">0.00</span>
                                            </span>
                                            <span class="mx-2">
                                                <i class="mdi mdi-checkbox-blank-circle" style="color: #ffd700;"></i> Registration Prizes ₹<span id="registrationPrizesLegend">0.00</span>
                                            </span>
                                            <span class="mx-2">
                                                <i class="mdi mdi-checkbox-blank-circle" style="color: #00c9a7;"></i> Claim Prizes ₹<span id="claimPrizesLegend">0.00</span>
                                            </span>

                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->
                    <!-- Birthday and Anniversary Customers Section -->
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title text-center">Upcoming Birthday Customers</h4>
                                    <p class="card-subtitle mb-4 font-size-13 text-center">Customers with birthdays in the next 15 days</p>
                                    <div class="table-responsive" style="height: 350px; overflow-y: auto;">
                                        <table class="table table-centered table-striped table-nowrap mb-0">
                                            <thead style="position: sticky; top: 0; background: white; z-index: 1;">
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Mobile</th>
                                                    <th>Address</th>
                                                    <th>Birthday Date</th>
                                                    <th>Store</th>
                                                </tr>
                                            </thead>
                                            <tbody id="birthdayCustomersTableBody">
                                                <!-- Birthday customers will be dynamically populated here -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title text-center">Upcoming Anniversary Customers</h4>
                                    <p class="card-subtitle mb-4 font-size-13 text-center">Customers with anniversaries in the next 15 days</p>
                                    <div class="table-responsive" style="height: 350px; overflow-y: auto;">
                                        <table class="table table-centered table-striped table-nowrap mb-0">
                                            <thead style="position: sticky; top: 0; background: white; z-index: 1;">
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Mobile</th>
                                                    <th>Address</th>
                                                    <th>Anniversary Date</th>
                                                    <th>Store</th>
                                                </tr>
                                            </thead>
                                            <tbody id="anniversaryCustomersTableBody">
                                                <!-- Anniversary customers will be dynamically populated here -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-6">
                            <script>
                                document.write(new Date().getFullYear())
                            </script> © Dashtrap
                        </div>
                        <div class="col-md-6 text-end">
                            Design & Develop by <a href="#" target="_blank">Bubugao</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Vendor JS Dependencies -->
    <script src="assets/js/vendor.min.js"></script>
    <script src="assets/js/app.js"></script>
    <script src="assets/libs/jquery-knob/jquery.knob.min.js"></script>
    <script src="assets/libs/jquery-sparkline/jquery.sparkline.min.js"></script>
    <script src="assets/libs/morris.js/morris.min.js"></script>
    <script src="assets/libs/raphael/raphael.min.js"></script>
    <script src="assets/js/pages/dashboard.js"></script>

    <!-- Dashboard Data Fetch Script -->
    <script>
        // Loader functions
        function showLoader() {
            $('#loader-overlay').css('display', 'flex');
        }

        function hideLoader() {
            $('#loader-overlay').css('display', 'none');
        }

        // Helper function to format Indian currency
        function formatIndianCurrency(number) {
            return number.toLocaleString('en-IN', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        // Fetch registration data function
        function updateRegistrationData() {
            showLoader();
            fetch('./API/api_fetch_dashboard_data.php', {
                    method: 'GET',
                    headers: {
                        'Cache-Control': 'no-cache',
                        'Pragma': 'no-cache'
                    },
                    cache: 'no-store'
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(response => {
                    if (response.status === "success") {
                        const data = response.data;

                        // Update registration and claim statistics
                        $('#dailyRegistration').text(data.daily_registration.toLocaleString());
                        $('#totalRegistration').text(data.monthly_registration.toLocaleString());
                        $('#dailyClaim').text(data.weekly_registration.toLocaleString());
                        $('#totalClaim').text(data.total_claims.toLocaleString());

                        // Update budget values
                        $('#totalBudget').text('₹' + formatIndianCurrency(data.total_budget));
                        $('#dailyBudget').text('₹' + formatIndianCurrency(data.daily_budget));
                    } else {
                        console.error('Error in API response:', response.message);
                    }
                })
                .catch(error => {
                    console.error('Error fetching registration data:', error);
                })
                .finally(() => {
                    hideLoader();
                });
        }

        // Fetch top gifts function
        function fetchTopGifts() {
            showLoader();
            fetch('./API/api_get_gift_count.php', {
                    method: 'GET',
                    headers: {
                        'Cache-Control': 'no-cache',
                        'Pragma': 'no-cache'
                    },
                    cache: 'no-store'
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(gifts => {
                    const tableBody = document.getElementById('topGiftsTableBody');
                    if (!tableBody) {
                        throw new Error('Table body element not found');
                    }
                    tableBody.innerHTML = ''; // Clear existing rows

                    gifts.forEach((gift) => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                <td>${gift.gift_name}</td>
                <td>${gift.gift_list_count}</td>
                <td>${gift.registration_count}</td>
                <td>${gift.claim_count}</td>
            `;
                        tableBody.appendChild(row);
                    });
                })
                .catch(error => {
                    console.error('Error fetching top gifts:', error);
                    const tableBody = document.getElementById('topGiftsTableBody');
                    if (tableBody) {
                        tableBody.innerHTML = `
                <tr>
                    <td colspan="4" class="text-center text-danger">
                        Unable to load gifts. Please try again later.
                    </td>
                </tr>
            `;
                    }
                })
                .finally(() => {
                    hideLoader();
                });
        }

        function fetchTopWinners() {
            showLoader();
            fetch('./API/api_get_top_winners.php', {
                    method: 'GET',
                    headers: {
                        'Cache-Control': 'no-cache',
                        'Pragma': 'no-cache'
                    },
                    cache: 'no-store'
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(winners => {
                    const tableBody = document.getElementById('topWinnersName');
                    if (!tableBody) {
                        throw new Error('Winners table body element not found');
                    }
                    tableBody.innerHTML = ''; // Clear existing rows

                    winners.forEach((winner) => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                <td>${winner.gift_name}</td>
                <td>${winner.person_name}</td>
                <td>${winner.gift_price_display}</td>
            `;
                        tableBody.appendChild(row);
                    });
                })
                .catch(error => {
                    console.error('Error fetching winners:', error);
                    const tableBody = document.getElementById('topWinnersName');
                    if (tableBody) {
                        tableBody.innerHTML = `
                <tr>
                    <td colspan="3" class="text-center text-danger">
                        Unable to load winners. Please try again later.
                    </td>
                </tr>
            `;
                    }
                })
                .finally(() => {
                    hideLoader();
                });
        }

        // Fetch and update graph data function
        function updateGraphData(period = 'week') {
            showLoader();

            // Fetch total budget from database first
            fetch('./API/api_budget.php', {
                    method: 'GET',
                    headers: {
                        'Cache-Control': 'no-cache',
                        'Pragma': 'no-cache'
                    },
                    cache: 'no-store'
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok for budget fetch');
                    }
                    return response.json();
                })
                .then(budgetResponse => {
                    if (budgetResponse.status !== "success") {
                        throw new Error('Failed to fetch budget data');
                    }

                    const TOTAL_BUDGET = parseFloat(budgetResponse.data.total_budget) || 0;

                    // Now fetch graph data with period parameter
                    return fetch(`./API/api_fetch_graph_data.php?period=${period}`, {
                            method: 'GET',
                            headers: {
                                'Cache-Control': 'no-cache',
                                'Pragma': 'no-cache'
                            },
                            cache: 'no-store'
                        })
                        .then(response => {
                            if (!response.ok) {
                                throw new Error('Network response was not ok for graph data');
                            }
                            return response.json();
                        })
                        .then(graphResponse => {
                            return {
                                graphData: graphResponse,
                                totalBudget: TOTAL_BUDGET
                            };
                        });
                })
                .then(result => {
                    const response = result.graphData;
                    const TOTAL_BUDGET = result.totalBudget;

                    if (response.status === "success") {
                        const data = response.data;

                        // Prepare line chart data
                        const labels = data.registration_data.map(item => item.date);
                        const registrationData = data.registration_data.map(item => parseInt(item.total_registration_prize, 10));

                        // Aggregate daily claim prizes to match total
                        const dailyClaimTotals = {};
                        data.claim_data.forEach(item => {
                            const date = item.date;
                            const prize = parseInt(item.total_claim_prize, 10);
                            if (dailyClaimTotals[date]) {
                                dailyClaimTotals[date] += prize;
                            } else {
                                dailyClaimTotals[date] = prize;
                            }
                        });
                        const claimData = labels.map(date => dailyClaimTotals[date] || 0);

                        // Create Line Chart
                        const ctx = document.getElementById('registrationClaimChart');
                        if (!ctx) {
                            throw new Error('Chart canvas element not found');
                        }

                        if (window.registrationClaimChart instanceof Chart) {
                            window.registrationClaimChart.destroy();
                        }

                        window.registrationClaimChart = new Chart(ctx.getContext('2d'), {
                            type: 'line',
                            data: {
                                labels: labels,
                                datasets: [{
                                        label: 'Registration Prizes',
                                        data: registrationData,
                                        borderColor: '#28a745',
                                        backgroundColor: 'rgba(40, 167, 69, 0.1)',
                                        borderWidth: 3,
                                        fill: false,
                                        pointBackgroundColor: '#28a745',
                                        pointBorderColor: '#ffffff',
                                        pointBorderWidth: 2,
                                        pointRadius: 6,
                                        pointHoverRadius: 8,
                                        tension: 0.4,
                                    },
                                    {
                                        label: 'Claim Prizes',
                                        data: claimData,
                                        borderColor: '#dc3545',
                                        backgroundColor: 'rgba(220, 53, 69, 0.1)',
                                        borderWidth: 3,
                                        fill: false,
                                        pointBackgroundColor: '#dc3545',
                                        pointBorderColor: '#ffffff',
                                        pointBorderWidth: 2,
                                        pointRadius: 6,
                                        pointHoverRadius: 8,
                                        tension: 0.4,
                                    }
                                ]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        display: true,
                                        position: 'top',
                                        labels: {
                                            usePointStyle: true,
                                            padding: 20,
                                            font: {
                                                size: 12,
                                                weight: 'bold'
                                            }
                                        }
                                    },
                                    tooltip: {
                                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                                        titleColor: '#ffffff',
                                        bodyColor: '#ffffff',
                                        borderColor: '#ffffff',
                                        borderWidth: 1,
                                        cornerRadius: 8,
                                        displayColors: true,
                                        callbacks: {
                                            label: function(context) {
                                                return context.dataset.label + ': ₹' + formatIndianCurrency(context.parsed.y);
                                            }
                                        }
                                    }
                                },
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        min: 0,
                                        title: {
                                            display: true,
                                            text: 'Prize Value (₹)',
                                            font: {
                                                size: 14,
                                                weight: 'bold'
                                            }
                                        },
                                        ticks: {
                                            callback: function(value) {
                                                return '₹' + formatIndianCurrency(value);
                                            },
                                            font: {
                                                size: 11
                                            }
                                        },
                                        grid: {
                                            color: 'rgba(0, 0, 0, 0.1)',
                                            borderColor: 'rgba(0, 0, 0, 0.2)'
                                        }
                                    },
                                    x: {
                                        beginAtZero: false,
                                        title: {
                                            display: true,
                                            text: 'Date',
                                            font: {
                                                size: 14,
                                                weight: 'bold'
                                            }
                                        },
                                        ticks: {
                                            font: {
                                                size: 11
                                            }
                                        },
                                        grid: {
                                            color: 'rgba(0, 0, 0, 0.1)',
                                            borderColor: 'rgba(0, 0, 0, 0.2)'
                                        }
                                    }
                                },
                                elements: {
                                    line: {
                                        borderCapStyle: 'round',
                                        borderJoinStyle: 'round'
                                    }
                                },
                                interaction: {
                                    intersect: false,
                                    mode: 'index'
                                }
                            }
                        });

                        // Calculate prize values
                        const registrationPrizes = parseInt(data.total_registration_prize, 10);
                        const claimPrizes = parseInt(data.total_claim_prize, 10);

                        // Update total prize values
                        $('#totalRegistrationPrize').text('₹' + formatIndianCurrency(registrationPrizes));
                        $('#totalClaimPrize').text('₹' + formatIndianCurrency(claimPrizes));

                        // Update legend values
                        $('#totalBudgetLegend').text(formatIndianCurrency(TOTAL_BUDGET));
                        $('#registrationPrizesLegend').text(formatIndianCurrency(registrationPrizes));
                        $('#claimPrizesLegend').text(formatIndianCurrency(claimPrizes));

                        // Create Radial Bar Chart with improved configuration
                        const chartElement = document.querySelector("#apex-radialbar-2");
                        if (!chartElement) {
                            throw new Error('Radial bar chart element not found');
                        }

                        // Destroy existing chart if it exists
                        if (window.budgetChart) {
                            window.budgetChart.destroy();
                        }

                        // Ensure chart starts from zero by using proper percentage calculations
                        const registrationPercentage = TOTAL_BUDGET > 0 ? Math.min((registrationPrizes / TOTAL_BUDGET) * 100, 100) : 0;
                        const claimPercentage = TOTAL_BUDGET > 0 ? Math.min((claimPrizes / TOTAL_BUDGET) * 100, 100) : 0;

                        const options = {
                            series: [100, registrationPercentage, claimPercentage],
                            chart: {
                                height: 350,
                                type: 'radialBar',
                            },
                            plotOptions: {
                                radialBar: {
                                    startAngle: 0,
                                    endAngle: 360,
                                    hollow: {
                                        size: '55%',
                                        background: 'transparent',
                                    },
                                    track: {
                                        background: '#f2f2f2',
                                        strokeWidth: '75%',
                                        startAngle: 0,
                                        endAngle: 360,
                                        dropShadow: {
                                            enabled: false
                                        }
                                    },
                                    dataLabels: {
                                        showOn: "always",
                                        name: {
                                            show: true,
                                            fontSize: '14px',
                                            fontWeight: 600,
                                            color: '#f2f2f2',
                                            offsetY: -10,
                                        },
                                        value: {
                                            show: true,
                                            fontSize: '16px',
                                            fontWeight: 700,
                                            color: '#f2f2f2',
                                            offsetY: 10,
                                            formatter: function(val, opts) {
                                                if (opts.seriesIndex === 0) {
                                                    return '₹' + formatIndianCurrency(TOTAL_BUDGET);
                                                } else if (opts.seriesIndex === 1) {
                                                    const registrationAmount = (val * TOTAL_BUDGET) / 100;
                                                    return '₹' + formatIndianCurrency(registrationAmount);
                                                } else if (opts.seriesIndex === 2) {
                                                    const claimAmount = (val * TOTAL_BUDGET) / 100;
                                                    return '₹' + formatIndianCurrency(claimAmount);
                                                }
                                                return '';
                                            },
                                        },
                                        total: {
                                            show: true,
                                            label: "Total Budget",
                                            fontSize: "16px",
                                            fontWeight: 700,
                                            color: "#f2f2f2",
                                            formatter: function() {
                                                return "₹" + formatIndianCurrency(TOTAL_BUDGET);
                                            },
                                        },
                                    },
                                },
                            },
                            fill: {
                                colors: ['#ff6f61', '#ffd700', '#00c9a7'],
                            },
                            stroke: {
                                lineCap: 'round',
                            },
                            labels: [
                                `Total Budget\n₹${formatIndianCurrency(TOTAL_BUDGET)}`,
                                `Registration Prizes\n₹${formatIndianCurrency(registrationPrizes)}`,
                                `Claim Prizes\n₹${formatIndianCurrency(claimPrizes)}`
                            ],
                        };

                        // Render the chart
                        const chart = new ApexCharts(document.querySelector("#apex-radialbar-2"), options);
                        chart.render();

                    } else {
                        throw new Error(response.message || 'Unknown error in API response');
                    }
                })
                .catch(error => {
                    console.error('Error fetching graph data:', error);
                })
                .finally(() => {
                    hideLoader();
                });
        }

        // Fetch birthday customers function
        function fetchBirthdayCustomers() {
            showLoader();
            fetch('./API/get-birthday-customers.php?token=d9f3b8a7e45c4f1ab29ce84f7d1a92fb', {
                    method: 'GET',
                    headers: {
                        'Cache-Control': 'no-cache',
                        'Pragma': 'no-cache'
                    },
                    cache: 'no-store'
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(response => {
                    const tableBody = document.getElementById('birthdayCustomersTableBody');
                    if (!tableBody) {
                        throw new Error('Birthday customers table body element not found');
                    }
                    tableBody.innerHTML = ''; // Clear existing rows

                    if (response.success && response.data.length > 0) {
                        response.data.forEach((customer) => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                <td>${customer.name}</td>
                <td>${customer.mobile_no}</td>
                <td>${customer.address}</td>
                <td>${customer.next_birthday}</td>
                <td>${customer.store_name}</td>
            `;
                            tableBody.appendChild(row);
                        });
                    } else {
                        tableBody.innerHTML = `
                <tr>
                    <td colspan="4" class="text-center text-muted">
                        No upcoming birthday customers in the next 15 days
                    </td>
                </tr>
            `;
                    }
                })
                .catch(error => {
                    console.error('Error fetching birthday customers:', error);
                    const tableBody = document.getElementById('birthdayCustomersTableBody');
                    if (tableBody) {
                        tableBody.innerHTML = `
                <tr>
                    <td colspan="4" class="text-center text-danger">
                        Unable to load birthday customers. Please try again later.
                    </td>
                </tr>
            `;
                    }
                })
                .finally(() => {
                    hideLoader();
                });
        }

        // Fetch anniversary customers function
        function fetchAnniversaryCustomers() {
            showLoader();
            fetch('./API/get-anniversary-customers.php?token=d9f3b8a7e45c4f1ab29ce84f7d1a92fb', {
                    method: 'GET',
                    headers: {
                        'Cache-Control': 'no-cache',
                        'Pragma': 'no-cache'
                    },
                    cache: 'no-store'
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(response => {
                    const tableBody = document.getElementById('anniversaryCustomersTableBody');
                    if (!tableBody) {
                        throw new Error('Anniversary customers table body element not found');
                    }
                    tableBody.innerHTML = ''; // Clear existing rows

                    if (response.success && response.data.length > 0) {
                        response.data.forEach((customer) => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                <td>${customer.name}</td>
                <td>${customer.mobile_no}</td>
                <td>${customer.address}</td>
                <td>${customer.next_anniversary}</td>
                <td>${customer.store_name}</td>
            `;
                            tableBody.appendChild(row);
                        });
                    } else {
                        tableBody.innerHTML = `
                <tr>
                    <td colspan="5" class="text-center text-muted">
                        No anniversary customers in the next 15 days
                    </td>
                </tr>
            `;
                    }
                })
                .catch(error => {
                    console.error('Error fetching anniversary customers:', error);
                    const tableBody = document.getElementById('anniversaryCustomersTableBody');
                    if (tableBody) {
                        tableBody.innerHTML = `
                <tr>
                    <td colspan="4" class="text-center text-danger">
                        Unable to load anniversary customers. Please try again later.
                    </td>
                </tr>
            `;
                    }
                })
                .finally(() => {
                    hideLoader();
                });
        }

        // Initialize data on page load
        document.addEventListener('DOMContentLoaded', () => {
            updateRegistrationData();
            updateGraphData();
            fetchTopGifts();
            fetchTopWinners();
            fetchBirthdayCustomers();
            fetchAnniversaryCustomers();

            // Add event listeners for time period selector
            const timePeriodRadios = document.querySelectorAll('input[name="timePeriod"]');
            timePeriodRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    if (this.checked) {
                        updateGraphData(this.value);
                    }
                });
            });
        });
    </script>

</body>

</html>