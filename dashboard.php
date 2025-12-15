<?php
require_once(__DIR__ . "/common/header.php");
?>
<?php
function getDashboardDataContact($conn)
{
    $todayStart = date('Y-m-d 00:00:00');
    $monthStart = date('Y-m-01 00:00:00');

    // Total count today
    $queryToday = "SELECT COUNT(*) AS total_today FROM form_data WHERE date_time >= '$todayStart' AND status = 0";
    $resultToday = mysqli_query($conn, $queryToday);
    $totalToday = ($resultToday && mysqli_num_rows($resultToday)) ? mysqli_fetch_assoc($resultToday)['total_today'] : 0;

    // Total count this month
    $queryMonth = "SELECT COUNT(*) AS total_month FROM form_data WHERE date_time >= '$monthStart' AND status = 0";
    $resultMonth = mysqli_query($conn, $queryMonth);
    $totalMonth = ($resultMonth && mysqli_num_rows($resultMonth)) ? mysqli_fetch_assoc($resultMonth)['total_month'] : 0;

    // Total count where status = 0
    $queryStatus = "SELECT COUNT(*) AS total_status_0 FROM form_data WHERE status = 0";
    $resultStatus = mysqli_query($conn, $queryStatus);
    $totalStatus0 = ($resultStatus && mysqli_num_rows($resultStatus)) ? mysqli_fetch_assoc($resultStatus)['total_status_0'] : 0;

    // Recent data where status = 0 (limit 15)
    $queryRecent = "SELECT * FROM form_data WHERE status = 0 ORDER BY id DESC LIMIT 15";
    $resultRecent = mysqli_query($conn, $queryRecent);
    $recentData = [];
    if ($resultRecent && mysqli_num_rows($resultRecent) > 0) {
        while ($row = mysqli_fetch_assoc($resultRecent)) {
            $recentData[] = $row;
        }
    }

    return [
        'total_today' => $totalToday,
        'total_month' => $totalMonth,
        'total_status' => $totalStatus0,
        'recent_data' => $recentData
    ];
}

function getDashboardDatavisitedUser($conn)
{
    $todayStart = date('Y-m-d 00:00:00');
    $monthStart = date('Y-m-01 00:00:00');

    $queryToday = "SELECT COUNT(*) AS total_today FROM user_data WHERE timestamp >= '$todayStart'";
    $resultToday = mysqli_query($conn, $queryToday);
    $totalToday = ($resultToday && mysqli_num_rows($resultToday)) ? mysqli_fetch_assoc($resultToday)['total_today'] : 0;

    $queryMonth = "SELECT COUNT(*) AS total_month FROM user_data WHERE timestamp >= '$monthStart'";
    $resultMonth = mysqli_query($conn, $queryMonth);
    $totalMonth = ($resultMonth && mysqli_num_rows($resultMonth)) ? mysqli_fetch_assoc($resultMonth)['total_month'] : 0;

    $queryStatus = "SELECT COUNT(*) AS total_status_0 FROM user_data";
    $resultStatus = mysqli_query($conn, $queryStatus);
    $totalStatus0 = ($resultStatus && mysqli_num_rows($resultStatus)) ? mysqli_fetch_assoc($resultStatus)['total_status_0'] : 0;

    return [
        'total_today' => $totalToday,
        'total_month' => $totalMonth,
        'total_status' => $totalStatus0
    ];
}

function whatsappAndCallCount($conn)
{
    $todayStart = date('Y-m-d 00:00:00');
    $monthStart = date('Y-m-01 00:00:00');

    $sql = "
        SELECT 
            type,
            SUM(CASE WHEN created_at >= ? THEN 1 ELSE 0 END) AS todays_use,
            SUM(CASE WHEN created_at >= ? THEN 1 ELSE 0 END) AS monthly_use,
            COUNT(*) AS total
        FROM call_and_whatsapp_tracking
        WHERE type IN ('whatsapp', 'call')
        GROUP BY type
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $todayStart, $monthStart);
    $stmt->execute();
    $result = $stmt->get_result();

    $data = [
        'whatsapp' => ['todays_use' => 0, 'monthly_use' => 0, 'total' => 0],
        'call' => ['todays_use' => 0, 'monthly_use' => 0, 'total' => 0]
    ];

    while ($row = $result->fetch_assoc()) {
        $type = $row['type'];
        $data[$type] = [
            'todays_use' => (int)$row['todays_use'],
            'monthly_use' => (int)$row['monthly_use'],
            'total' => (int)$row['total']
        ];
    }

    return $data;
}



$contactData  = getDashboardDataContact($conn);
$visitedUser  = getDashboardDatavisitedUser($conn);
$wpCallClicks = whatsappAndCallCount($conn);

$whatsappClicks = $wpCallClicks['whatsapp'];
$callClicks = $wpCallClicks['call'];
?>

<style>
    tr th {
        background: rgba(8, 155, 171, 1) !important;
        color: #fff !important;
    }

    .card-title {
        font-size: 1.2rem;
    }

    .graph-paper {
        background: repeating-linear-gradient(0deg, #fff, #fff 24px, #e6e6e6 24px, #e6e6e6 25px), repeating-linear-gradient(90deg, #fff, #fff 24px, #e6e6e6 24px, #e6e6e6 25px);
        background-color: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    canvas {
        max-width: 400px;
        max-height: 300px;
    }
</style>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                <div class="iq-card-header d-flex justify-content-between">
                    <div class="iq-header-title">
                        <h4 class="card-title">Dashboard</h4>
                    </div>
                </div>
                <div class="iq-card-body">

                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger">
                            <?= $_SESSION['error'] ?>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="alert alert-success">
                            <?= $_SESSION['success'] ?>
                        </div>
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-lg-4 col-md-6">
                            <div class="card text-white bg-primary mb-3">
                                <div class="card-body">
                                    <h5 class="card-title">Enquiries Received Today</h5>
                                    <h3><?= $contactData['total_today'] ?></h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="card text-dark bg-warning mb-3">
                                <div class="card-body">
                                    <h5 class="card-title">Enquiries This Month</h5>
                                    <h3><?= $contactData['total_month'] ?></h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="card text-white bg-danger mb-3">
                                <div class="card-body">
                                    <h5 class="card-title">Total Enquiries</h5>
                                    <h3><?= $contactData['total_status'] ?></h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6">
                            <div class="card text-white bg-success mb-3">
                                <div class="card-body">
                                    <h5 class="card-title">User Visits Today</h5>
                                    <h3><?= $visitedUser['total_today'] ?></h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="card text-dark bg-info mb-3">
                                <div class="card-body">
                                    <h5 class="card-title">User Visits This Month</h5>
                                    <h3><?= $visitedUser['total_month'] ?></h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="card text-white bg-indigo mb-3" style="background-color: #ff7e14d1;">
                                <div class="card-body">
                                    <h5 class="card-title">Total User Visits</h5>
                                    <h3><?= $visitedUser['total_status'] ?></h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="card text-white" style="background-color:rgb(255 182 76);">
                                <div class="card-body"  style="color: #3f496c !important;">
                                    <h5 class="card-title">WhatsApp Button Clicks</h5>
                                    <div class="d-flex justify-content-between">
                                        <div style="font-size: 18px;"><strong>Today Clicks:</strong> <?= $whatsappClicks['todays_use'] ?></div>
                                        <div style="font-size: 18px;"><strong>Monthly Clicks:</strong> <?= $whatsappClicks['monthly_use'] ?></div>
                                        <div style="font-size: 18px;"><strong>Total Clicks:</strong> <?= $whatsappClicks['total'] ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="card text-white" style="background-color:rgb(255 131 131);">
                                <div class="card-body"  style="color: #3f496c !important;">
                                    <h5 class="card-title">Call Button Clicks</h5>
                                    <div class="d-flex justify-content-between">
                                        <div style="font-size: 18px;"><strong>Today Clicks:</strong> <?= $callClicks['todays_use'] ?></div>
                                        <div style="font-size: 18px;"><strong>Monthly Clicks:</strong> <?= $callClicks['monthly_use'] ?></div>
                                        <div style="font-size: 18px;"><strong>Total Clicks:</strong> <?= $callClicks['total'] ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="card mb-3 graph-paper">
                                <div class="card-body d-flex justify-content-center align-items-center flex-column">
                                    <h5 class="card-title text-center">Form Submission Trends</h5>
                                    <canvas id="contactQueries"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="card mb-3 graph-paper">
                                <div class="card-body d-flex justify-content-center align-items-center flex-column">
                                    <h5 class="card-title text-center">Visited User Stats</h5>
                                    <canvas id="UserVisitDetails"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Leads -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card mb-3">
                                <div class="card-body">
                                    <h5 class="card-title">Recent Enquiry</h5>
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Name</th>
                                                <th>Phone</th>
                                                <th>Email</th>
                                                <th>Date</th>
                                                <th>Message</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $loop = 0;
                                            foreach ($contactData['recent_data'] as $row) {
                                                $loop++;
                                            ?>
                                                <tr>
                                                    <td><?= $loop ?></td>
                                                    <td><?= $row['name'] ?></td>
                                                    <td><?= $row['phone'] ?></td>
                                                    <td><?= $row['email'] ?></td>
                                                    <td><?= date('F j, Y g:i A', strtotime($row['date_time'])) ?></td>
                                                    <td>
                                                        <a href="view-message.php?ref=<?= encryption($row['id']) ?>" class="btn btn-sm btn-primary">
                                                            <i class="ri-eye-line"></i> View
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div> <!-- end row -->
                </div> <!-- end card body -->
            </div> <!-- end card -->
        </div> <!-- end col -->

        <?php
        require_once(__DIR__ . "/common/footer.php");

        ?>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script>
            const leadSourceLabels = [
                'Enquiries Received Today (' + <?= $contactData['total_today'] ?> + ')',
                'Enquiries This Month (' + <?= $contactData['total_month'] ?> + ')',
                'Total Enquiries to Date (' + <?= $contactData['total_status'] ?> + ')'
            ];

            const leadSourceData = [
                <?= $contactData['total_today'] ?>,
                <?= $contactData['total_month'] ?>,
                <?= $contactData['total_status'] ?>
            ];

            var ctx = document.getElementById('contactQueries').getContext('2d');
            var leadSourceChart = new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: leadSourceLabels,
                    datasets: [{
                        data: leadSourceData,
                        backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e'],
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            const leadStatusLabels = [
                'Visited Today (' + <?= $visitedUser['total_today'] ?> + ')',
                'Visited This Month (' + <?= $visitedUser['total_month'] ?> + ')',
                'Total User Visited (' + <?= $visitedUser['total_status'] ?> + ')'
            ];

            const leadStatusData = [
                <?= $visitedUser['total_today'] ?>,
                <?= $visitedUser['total_month'] ?>,
                <?= $visitedUser['total_status'] ?>
            ];
            var ctx2 = document.getElementById('UserVisitDetails').getContext('2d');
            var leadStatusChart = new Chart(ctx2, {
                type: 'doughnut',
                data: {
                    labels: leadStatusLabels,
                    datasets: [{
                        data: leadStatusData,
                        backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#e74a3b'],
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        </script>