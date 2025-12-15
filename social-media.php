<?php
if (isset($_POST["save-social-media"])) {
    require_once(__DIR__ . "/common/config.php");

    $facebook   = !empty($_POST['facebook']) ? $_POST['facebook'] : "";
    $instagram  = !empty($_POST['instagram']) ? $_POST['instagram'] : "";
    $youtube    = !empty($_POST['youtube']) ? $_POST['youtube'] : "";
    $twitter    = !empty($_POST['twitter']) ? $_POST['twitter'] : "";
    $linkedin   = !empty($_POST['linkedin']) ? $_POST['linkedin'] : "";

    if (empty($facebook) && empty($instagram) && empty($youtube) && empty($twitter) && empty($linkedin)) {
        $_SESSION['error'] = "Please provide at least one social media URL.";
        header("Location: social-media.php");
        exit;
    }

    $existing = $conn->query("SELECT id FROM social_media LIMIT 1")->fetch_assoc();

    $sql = $existing ? "UPDATE social_media SET " : "INSERT INTO social_media SET ";
    $updates = [];

    $updates[] = "facebook='" . ($facebook ? $facebook : "") . "'";
    $updates[] = "instagram='" . ($instagram ? $instagram : "") . "'";
    $updates[] = "youtube='" . ($youtube ? $youtube : "") . "'";
    $updates[] = "twitter='" . ($twitter ? $twitter : "") . "'";
    $updates[] = "linkedin='" . ($linkedin ? $linkedin : "") . "'";

    if ($existing) {
        $sql .= implode(", ", $updates);
    } else {
        $sql .= implode(", ", $updates) . ", created_at=NOW()";
    }

    if ($conn->query($sql)) {
        $_SESSION['success'] = "Social media URLs saved successfully.";
    } else {
        $_SESSION['error'] = "Failed to save social media URLs.";
    }

    header("Location: social-media.php");
    exit;
}

require_once(__DIR__ . "/common/header.php");

$sql = "SELECT * FROM social_media LIMIT 1";
$result = $conn->query($sql);

$row = $result->fetch_object();
$facebook = $row->facebook;
$instagram = $row->instagram;
$youtube = $row->youtube;
$twitter = $row->twitter;
$linkedin = $row->linkedin;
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

    .form-group {
        margin-bottom: 15px;
    }

    .form-label {
        font-weight: bold;
    }

    .social-icon {
        font-size: 30px;
        color: #089bab;
    }

    .input-field {
        display: flex;
        align-items: center;
    }

    .input-field input {
        width: 100%;
        padding: 10px;
        margin-left: 10px;
    }

    .form-control {
        height: 56px !important;

    }

    .input-group .input-group-text {
        height: 56px;
        background: #0b252f;
        border: 0px solid #d7dbda;
    }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                <div class="iq-card-header d-flex justify-content-between bg-primary">
                    <div class="iq-header-title">
                        <h4 class="card-title text-white fw-bolder">Social Media Settings</h4>
                    </div>
                </div>
                <div class="iq-card-body">
                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger"><?= $_SESSION['error'];
                                                        unset($_SESSION['error']); ?></div>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="alert alert-success"><?= $_SESSION['success'];
                                                            unset($_SESSION['success']); ?></div>
                    <?php endif; ?>

                    <form method="POST" class="p-4 rounded mb-4">
                        <div class="row">

                            <!-- Facebook -->
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Facebook</label>
                                <div class="input-field">
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="ri-facebook-circle-fill social-icon"></i></span>
                                        <input type="url" name="facebook" class="form-control" value="<?= $facebook ?>" placeholder="Enter Facebook URL">
                                    </div>
                                </div>
                            </div>

                            <!-- Instagram -->
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Instagram</label>
                                <div class="input-field">
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="ri-instagram-fill social-icon"></i></span>
                                        <input type="url" name="instagram" class="form-control" value="<?= $instagram ?>" placeholder="Enter Instagram URL">
                                    </div>
                                </div>
                            </div>

                            <!-- YouTube -->
                            <div class="mb-3 col-md-6">
                                <label class="form-label">YouTube</label>
                                <div class="input-field">
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="ri-youtube-fill social-icon"></i></span>
                                        <input type="url" name="youtube" class="form-control" value="<?= $youtube ?>" placeholder="Enter YouTube URL">
                                    </div>
                                </div>
                            </div>

                            <!-- Twitter -->
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Twitter</label>
                                <div class="input-field">
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="ri-twitter-fill social-icon"></i></span>
                                        <input type="url" name="twitter" class="form-control" value="<?= $twitter ?>" placeholder="Enter Twitter URL">
                                    </div>
                                </div>
                            </div>

                            <!-- LinkedIn -->
                            <div class="mb-3 col-md-6">
                                <label class="form-label">LinkedIn</label>
                                <div class="input-field">
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="ri-linkedin-fill social-icon"></i></span>
                                        <input type="url" name="linkedin" class="form-control" value="<?= $linkedin ?>" placeholder="Enter LinkedIn URL">
                                    </div>
                                </div>
                            </div>


                            <!-- Submit Button -->
                            <div class="mb-3">
                                <button name="save-social-media" type="submit" class="btn btn-primary">
                                    Save Social Media Info
                                </button>
                            </div>

                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once(__DIR__ . "/common/footer.php"); ?>