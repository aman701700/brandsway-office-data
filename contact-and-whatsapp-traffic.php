<?php
require_once(__DIR__ . "/common/header.php");
$start_date = $_GET['start_date'] ?? '';
$end_date = $_GET['end_date'] ?? '';

function isValidDate($date)
{
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}

function getDatesBetweenDesc($start, $end)
{
    $startDate = new DateTime($start);
    $endDate = new DateTime($end);

    if ($startDate > $endDate) {
        [$startDate, $endDate] = [$endDate, $startDate];
    }

    $dates = [];
    while ($endDate >= $startDate) {
        $dates[] = $endDate->format('Y-m-d');
        $endDate->modify('-1 day');
    }

    return $dates;
}

$parameter = false;
if (!empty($start_date) && !empty($end_date)) {
    if (isValidDate($start_date) && isValidDate($end_date)) {
        $parameter = true;
    }
}

if ($parameter) {
    $dates = getDatesBetweenDesc($start_date, $end_date);
    $safe_start = mysqli_real_escape_string($conn, $start_date);
    $safe_end = mysqli_real_escape_string($conn, $end_date);

    $formAnalysis = "
    SELECT 
        page,
        DATE(created_at) AS date_time,
        SUM(CASE WHEN type = 'call' THEN 1 ELSE 0 END) AS call_count,
        SUM(CASE WHEN type = 'whatsapp' THEN 1 ELSE 0 END) AS whatsapp_count
    FROM call_and_whatsapp_tracking
    WHERE DATE(created_at) BETWEEN '$safe_start' AND '$safe_end'
    GROUP BY date_time, page
    ORDER BY created_at DESC,page DESC
";
} else {
    $formAnalysis = "
    SELECT 
        page,DATE(created_at) AS date_time,
        SUM(CASE WHEN type = 'call' THEN 1 ELSE 0 END) AS call_count,
        SUM(CASE WHEN type = 'whatsapp' THEN 1 ELSE 0 END) AS whatsapp_count
    FROM call_and_whatsapp_tracking
    GROUP BY date_time, page
    ORDER BY created_at DESC,page DESC";
}

$formAnalysisRequest = mysqli_query($conn, $formAnalysis);

if ($formAnalysisRequest && $formAnalysisRequest->num_rows > 0) {
    $formAnalysisResponse = mysqli_fetch_all($formAnalysisRequest, MYSQLI_ASSOC);
} else {
    $formAnalysisResponse = false;
}

?>

<style>
    tr th {
        background: rgba(8, 155, 171, 1) !important;
        color: #fff !important;
    }

    tr td {
        font-size: 16px;
    }

    .card-title {
        font-size: 1.2rem;
    }

    .preview-card {
        padding: 20px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        border-radius: 10px;
    }

    .form-control {
        height: 32px !important;
        border-radius: 6px;
    }

    input#start_date,
    input#end_date {
        background-color: white;
        color: black !important;
    }
</style>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                <div class="iq-card-header d-flex justify-content-between bg-primary">
                    <div class="iq-header-title">
                        <h4 class="card-title text-white fw-bolder">Forms Analytics</h4>
                    </div>
                </div>
                <form action="" autocomplete="off" method="GET">
                    <div style="border-radius: 0px;" class="iq-card-header row m-0 p-0 bg-primary">
                        <div class="col-md-3">
                            <input value="<?= $parameter ? $_GET['start_date'] : "" ?>" required type="text" name="start_date" id="start_date" class="form-control" placeholder="Start Date">
                        </div>
                        <div class="col-md-3">
                            <input value="<?= $parameter ? $_GET['end_date'] : "" ?>" required type="text" name="end_date" id="end_date" class="form-control" placeholder="End Date">
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-danger w-100">Apply Filter</button>
                        </div>
                        <?php
                        if ($parameter) {
                            echo '<div class="col-md-3">
                            <a href="contact-and-whatsapp-traffic.php" class="btn btn-dark w-50">Reset <i class="ri-refresh-line"></i>
                            </a>
                        </div>';
                        }
                        ?>
                    </div>
                </form>
                <div class="iq-card-body p-0">
                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger">
                            <?= $_SESSION['error'] ?>
                        </div>
                        <?php unset($_SESSION['error']);
                        ?>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="alert alert-success">
                            <?= $_SESSION['success'] ?>
                        </div>
                        <?php unset($_SESSION['success']);
                        ?>
                    <?php endif; ?>
                    <div class="">
                        <div class="col-md-12 mb-4">
                            <div class="card p-0" style="background-color: #f9f9f9;">
                                <div class="card-body p-0">
                                    <table class="table table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Page</th>
                                                <th>Call Visitor</th>
                                                <th>Whatsapp Visitor</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $loop = 0;
                                            $temp_date = "";
                                            $temp_row = "";

                                            if ($formAnalysisResponse):
                                                foreach ($formAnalysisResponse as $row):
                                                    $loop++;

                                                    if ($row['date_time'] !== $temp_date) {
                                                        $temp_date = $row['date_time'];
                                                        $temp_row = "<tr><td colspan='4' class='text-center bg-primary text-white fw-bold fs-6'>" . date('F j, Y', strtotime($temp_date)) . "</td></tr>";
                                                    }
                                            ?>

                                                    <?= $temp_row ?>
                                                    <?php $temp_row = ""; ?>

                                                    <tr>
                                                        <td><?= $loop ?></td>
                                                        <td><?= $row['page'] ?></td>
                                                        <td>
                                                            <span class="badge bg-light text-black fw-semibold px-3 py-2 rounded-pill">
                                                                <?= $row['call_count'] ?>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-light text-black fw-semibold px-3 py-2 rounded-pill">
                                                                <?= $row['whatsapp_count'] ?>
                                                            </span>
                                                        </td>

                                                    </tr>
                                            <?php
                                                endforeach;
                                            endif;
                                            ?>
                                        </tbody>

                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        require_once(__DIR__ . "/common/footer.php");
        ?>
        <script>
            new Pikaday({
                field: document.getElementById('start_date'),
                maxDate: new Date(),
                toString(date, format) {
                    const day = ("0" + date.getDate()).slice(-2);
                    const month = ("0" + (date.getMonth() + 1)).slice(-2);
                    const year = date.getFullYear();
                    return `${year}-${month}-${day}`;
                }
            });

            new Pikaday({
                field: document.getElementById('end_date'),
                maxDate: new Date(),
                toString(date, format) {
                    const day = ("0" + date.getDate()).slice(-2);
                    const month = ("0" + (date.getMonth() + 1)).slice(-2);
                    const year = date.getFullYear();
                    return `${year}-${month}-${day}`;
                }
            });
        </script>