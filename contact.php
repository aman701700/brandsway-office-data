<?php
require_once(__DIR__ . "/common/header.php");
$sql = "SELECT * FROM website_settings LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_object();
    $phone = $row->phone;
    $phone2 = $row->phone2;
    $email = $row->email;
    $email2 = $row->email2;
    $address = $row->address;
    $address2 = $row->address2;
    $logo_header = $row->logo_header;
    $logo_footer = $row->logo_footer;
    $favicon = $row->favicon;
} else {
    $phone = $phone2 = $email = $email2 = $address = $address2 = $logo_header = $logo_footer = $favicon = "";
}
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
                        <h4 class="card-title text-white fw-bolder">Webite Contact Details</h4>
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
                        <form action="contact-update-website.php" method="POST" class="p-4 rounded mb-4">
                            <div class="row">
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Phone</label>
                                    <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($phone) ?>" placeholder="Enter phone number">
                                </div>

                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Phone (alt)</label>
                                    <input type="text" name="phone2" class="form-control" value="<?= htmlspecialchars($phone2) ?>" placeholder="Enter second phone number">
                                </div>

                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($email) ?>" placeholder="Enter email address">
                                </div>

                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Email 2</label>
                                    <input type="email" name="email2" class="form-control" value="<?= htmlspecialchars($email2) ?>" placeholder="Enter second email address">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Address</label>
                                    <textarea name="address" class="form-control" placeholder="Enter address"><?= htmlspecialchars($address) ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Address 2</label>
                                    <textarea name="address2" class="form-control" placeholder="Enter second address"><?= htmlspecialchars($address2) ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <button name="save-website-contact-details" type="submit" class="btn btn-primary">Save Contact Info</button>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
        <?php
        require_once(__DIR__ . "/common/footer.php");
        ?>