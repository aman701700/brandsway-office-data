<?php
if (isset($_POST["save-logo-details"])) {
    require_once(__DIR__ . "/common/config.php");

    function uploadImage($field) {
        if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== 0) return null;
        $ext = pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION);
        $name = preg_replace('/[^a-z0-9]+/i', '-', pathinfo($_FILES[$field]['name'], PATHINFO_FILENAME));
        $newName = "assets/logo/" . strtolower($name) . '-' . time() . '.' . $ext;
        move_uploaded_file($_FILES[$field]['tmp_name'], $newName);
        return $newName;
    }

    $logo_header = uploadImage('logo_header');
    $logo_footer = uploadImage('logo_footer');
    $favicon     = uploadImage('favicon');

    if (!$logo_header && !$logo_footer && !$favicon) {
        $_SESSION['error'] = "Please upload at least one image.";
        header("Location: logo-settings.php");
        exit;
    }

    $existing = $conn->query("SELECT id FROM website_settings LIMIT 1")->fetch_assoc();

    $sql = $existing ? "UPDATE website_settings SET " : "INSERT INTO website_settings SET ";
    $updates = [];

    if ($logo_header) $updates[] = "logo_header='$logo_header'";
    if ($logo_footer) $updates[] = "logo_footer='$logo_footer'";
    if ($favicon)     $updates[] = "favicon='$favicon'";

    if ($existing) {
        $sql .= implode(", ", $updates);
    } else {
        $sql .= implode(", ", $updates) . ", created_at=NOW()";
    }

    if ($conn->query($sql)) {
        $_SESSION['success'] = "Logo details saved successfully.";
    } else {
        $_SESSION['error'] = "Failed to save logo details.";
    }

    header("Location: logo-settings.php");
    exit;
}

require_once(__DIR__ . "/common/header.php");

$sql = "SELECT * FROM website_settings LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_object();
    $logo_header = $row->logo_header;
    $logo_footer = $row->logo_footer;
    $favicon = $row->favicon;
    $created_at = $row->created_at;
} else {
    $logo_header = $logo_footer = $favicon = $created_at = "";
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

    .preview-img {
        width: 100%;
        max-height: 100px;
        object-fit: contain;
    }

    .icon-preview {
        font-size: 24px;
        color: #089bab;
    }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                <div class="iq-card-header d-flex justify-content-between bg-primary">
                    <div class="iq-header-title">
                        <h4 class="card-title text-white fw-bolder">Website Logo & Branding Settings</h4>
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

                    <form method="POST" enctype="multipart/form-data" class="p-4 rounded mb-4">
                        <div class="row">

                            <!-- Logo Header -->
                            <div class="mb-3 col-md-4">
                                <label class="form-label"><i class="ri-image-line icon-preview"></i> Header Logo</label>
                                <input type="file" name="logo_header" class="form-control" onchange="previewImage(this, 'preview-logo-header')">
                                <img id="preview-logo-header" src="<?= $logo_header ?>" class="preview-img mt-2" alt="Header Logo">
                            </div>

                            <!-- Logo Footer -->
                            <div class="mb-3 col-md-4">
                                <label class="form-label"><i class="ri-image-line icon-preview"></i> Footer Logo</label>
                                <input type="file" name="logo_footer" class="form-control" onchange="previewImage(this, 'preview-logo-footer')">
                                <img id="preview-logo-footer" src="<?= $logo_footer ?>" class="preview-img mt-2" alt="Footer Logo">
                            </div>

                            <!-- Favicon -->
                            <div class="mb-3 col-md-4">
                                <label class="form-label"><i class="ri-star-line icon-preview"></i> Favicon</label>
                                <input type="file" name="favicon" class="form-control" onchange="previewImage(this, 'preview-favicon')">
                                <img id="preview-favicon" src="<?= $favicon ?>" class="preview-img mt-2" alt="Favicon">
                            </div>

                            <!-- Submit Button -->
                            <div class="mb-3">
                                <button name="save-logo-details" type="submit" class="btn btn-primary">
                                    Save Branding Info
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

<script>
    function previewImage(input, previewId) {
        const file = input.files[0];
        const preview = document.getElementById(previewId);

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    }
</script>