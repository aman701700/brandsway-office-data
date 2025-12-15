<?php
$errors = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once __DIR__ . "/common/config.php";
    $title = trim($_POST['blog_title']);
    $slug = trim($_POST['slug']);
    $image_alt = trim($_POST['image_alt']);
    $seo_title = trim($_POST['seo_title']);
    $seo_keywords = trim($_POST['seo_keywords']);
    $seo_description = trim($_POST['seo_description']);
    $canonical = trim($_POST['canonical']);
    $content = trim($_POST['content']);

    if (!$title || !$slug) {
        $errors[] = "Blog title & slug are required.";
    }

    $imagePath = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        if (in_array($_FILES['image']['type'], $allowedTypes)) {
            $fileExtension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
            $uniqueName = uniqid(time() . '_', true) . '.' . $fileExtension;

            $target = "assets/blog/" . $uniqueName;
            move_uploaded_file($_FILES["image"]["tmp_name"], $target);

            $imagePath = $uniqueName;
        } else {
            $errors[] = "Only JPG, PNG, JPEG, and WEBP formats are allowed.";
        }
    }


    if (empty($errors)) {
        $created_at = date('Y-m-d H:i:s');
        $stmt = $conn->prepare("INSERT INTO blogs (blog_title, slug, image, image_alt, seo_title, seo_keywords, seo_description, canonical, content, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssssss", $title, $slug, $imagePath, $image_alt, $seo_title, $seo_keywords, $seo_description, $canonical, $content, $created_at);
        $stmt->execute();
        $_SESSION['success'] =  "Blog added successfully.";
        header("Location: blog-create.php");
        exit();
    }
    $_SESSION['error'] =  $errors[0];
    header("Location:blog-create.php");
    exit();
}
require_once(__DIR__ . "/common/header.php");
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

    .tox-toolbar__primary {
        background: #0c343f !important;
    }

    .tox-editor-header {
        background: #0c343f !important;
    }

    .tox-editor-container {
        border: 2px solid #0c343f !important;
    }
</style>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                <div class="iq-card-header d-flex justify-content-between bg-primary">
                    <div class="iq-header-title">
                        <h4 class="card-title text-white fw-bolder">Create Blog</h4>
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
                        <form method="POST" enctype="multipart/form-data" onsubmit="return confirm('Are you sure? You want to create Blog..');">
                            <div class="row">
                                <div class="form-group mb-3 col-md-6">
                                    <label for="blog_title">Blog Title</label>
                                    <input type="text" class="form-control" name="blog_title" id="blog_title" required>
                                </div>

                                <div class="form-group mb-3 col-md-6">
                                    <label for="slug">Slug</label>
                                    <input type="text" class="form-control" name="slug" id="slug" required>
                                </div>

                                <div class="form-group mb-3 col-md-6">
                                    <label for="image">Upload Image</label>
                                    <input type="file" class="form-control" name="image" id="image" accept=".jpg,.jpeg,.png,.webp" required>
                                </div>

                                <div class="form-group mb-3 col-md-6">
                                    <label for="image_alt">Image Alt Text</label>
                                    <input type="text" class="form-control" name="image_alt" id="image_alt" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="content">Blog Content</label>
                                    <textarea class="form-control" name="content" id="content" rows="6"></textarea>
                                </div>

                                <h4>SEO Fields</h4>
                                <div class="form-group mb-3">
                                    <label for="seo_title">SEO Title</label>
                                    <input type="text" class="form-control" name="seo_title" id="seo_title">
                                </div>

                                <div class="form-group mb-3">
                                    <label for="seo_keywords">SEO Keywords</label>
                                    <input type="text" class="form-control" name="seo_keywords" id="seo_keywords">
                                </div>

                                <div class="form-group mb-3">
                                    <label for="seo_description">SEO Description</label>
                                    <textarea class="form-control" name="seo_description" id="seo_description"></textarea>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="canonical">Canonical URL</label>
                                    <input type="text" class="form-control" name="canonical" id="canonical">
                                </div>

                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php
        require_once(__DIR__ . "/common/footer.php");
        ?>
        <script src="assets/tinymce/js/tinymce/tinymce.min.js"></script>
        <script>
            tinymce.init({
                selector: '#content',
                height: 500,
                menubar: false,
                plugins: 'link lists', // Added 'lists' plugin
                toolbar: 'undo redo | blocks | bold italic | alignleft aligncenter alignright | fontsize | forecolor backcolor | link | bullist', // Added 'bullist' button
                block_formats: 'Paragraph=p; Heading 1=h1; Heading 2=h2; Heading 3=h3; Heading 4=h4; Heading 5=h5; Heading 6=h6',
                fontsize_formats: "8pt 10pt 12pt 14pt 16pt 18pt 24pt 36pt",
                branding: false,
                content_style: "body { font-family: inherit; font-size:14px; } p, h1, h2, h3, h4, h5, h6 { font-size: 16px !important; }"
            });
        </script>