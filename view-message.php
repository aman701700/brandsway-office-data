<?php
if (!isset($_GET["ref"])) {
    header("Location: contact-enquiry.php");
    exit();
}
if (isset($_GET["ref"]) && empty($_GET['ref'])) {
    header("Location: contact-enquiry.php");
    exit();
}
require_once(__DIR__ . "/common/header.php");

$decryption = decryption($_GET['ref']);
if (!$decryption) {
    echo "<script>
        window.location.href = 'contact-enquiry.php';
    </script>";
    exit();
}


$reference = $decryption;
$query = $db->prepare("SELECT * FROM form_data WHERE id = ?");
$query->bind_param("i", $reference);
$query->execute();
$result = $query->get_result();
$data = $result->fetch_assoc();


if (!$data) {
    header("Location: contact-enquiry.php");
    exit;
}
$rawMessage = $data['message'];
$processedMessage = str_replace("nn", "\n", stripslashes($rawMessage));
$formattedText = nl2br(str_replace("\\'", "'", $processedMessage));


?>
<style>
    tr th {
        background: rgba(8, 155, 171, 1) !important;
        color: #fff !important;
    }

    tr td {
        font-size: 12px;
    }

    .card-title {
        font-size: 1.2rem;
    }

    .preview-card {
        padding: 20px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        border-radius: 10px;
    }
</style>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                <div class="iq-card-header d-flex justify-content-between bg-primary">
                    <div class="iq-header-title">
                        <h4 class="card-title text-white fw-bolder">Contact Enquiry</h4>
                    </div>
                    <div class="iq-header-title">
                        <a href="contact-enquiry.php" class="btn btn-sm btn-light">
                            <i class="ri-arrow-left-line"></i> Go Back
                        </a>
                    </div>
                </div>


                <div class="iq-card-body">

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

                    <div class="row">
                        <div class="col-sm-12 text-black" style="color: #000;">
                            <div class="d-flex mb-2">
                                <strong style="min-width: 120px;"><i class='bx bx-user'></i> Name</strong>:
                                <span class="ms-2"><?= htmlspecialchars($data['name']) ?></span>
                            </div>
                            <div class="d-flex mb-2">
                                <strong style="min-width: 120px;"><i class='bx bx-envelope'></i> Email</strong>:
                                <span class="ms-2"><?= htmlspecialchars($data['email']) ?></span>
                            </div>
                            <div class="d-flex mb-2">
                                <strong style="min-width: 120px;"><i class='bx bx-phone'></i> Phone</strong>:
                                <span class="ms-2"><?= htmlspecialchars($data['phone']) ?></span>
                            </div>
                            <div class="d-flex mb-2">
                                <strong style="min-width: 120px;"><i class='bx bx-bookmark'></i> Subject</strong>:
                                <span class="ms-2"><?= htmlspecialchars($data['service']) ?></span>
                            </div>
                            <div class="d-flex mb-2">
                                <strong style="min-width: 120px;"><i class='bx bx-calendar'></i> Date</strong>:
                                <span class="ms-2"><?= date('d-m-Y H:i A', strtotime($data['date_time'])) ?></span>
                            </div>
                            <div class="d-flex mb-2">
                                <strong style="min-width: 120px;"><i class='bx bx-calendar'></i> Page</strong>:
                                <span class="ms-2"><?= htmlspecialchars($data['page_url']??"") ?></span>
                            </div>
                            <div class="mb-2">
                                <strong><i class='bx bx-message-square-dots'></i> Message</strong>
                                <p class="border p-2 bg-light mt-1" style="color: #000;"> <?= $formattedText; ?></p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <?php
        require_once(__DIR__ . "/common/footer.php");
        ?>