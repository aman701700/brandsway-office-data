<?php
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
</style>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                <div class="iq-card-header d-flex justify-content-between bg-primary">
                    <div class="iq-header-title">
                        <h4 class="card-title text-white fw-bolder">Gallery</h4>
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
                        <!-- Upload Image Card -->
                        <div class="col-md-12 mb-4">
                            <div class="card border shadow-sm" style="background-color: #f9f9f9;">
                                <div class="card-body">
                                    <h5 class="card-title">Upload Image</h5>
                                    <form action="gallery-upload.php" method="post" enctype="multipart/form-data" id="uploadForm" onsubmit="return confirmUpload()">
                                        <input type="file" name="images[]" id="imageInput" accept="image/jpeg, image/jpg, image/png, image/webp" multiple class="form-control mb-3">
                                        <button type="submit" class="btn btn-info text-white">Upload</button>
                                        <div id="previewContainer" class="d-flex flex-wrap gap-2"></div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- Uploaded Images Card -->
                        <?php
                        $sql = "SELECT id, gallery as image_path FROM gallery ORDER BY id desc";
                        $result = $conn->query($sql);
                        ?>
                        <div class="col-md-12">
                            <div class="card border shadow-sm" style="background-color: #f9f9f9;">
                                <div class="card-body">
                                    <h5 class="card-title">Uploaded Images</h5>
                                    <div id="uploadedImages" class="d-flex flex-wrap gap-2">
                                        <?php
                                        if ($result->num_rows > 0) {
                                            
                                            while ($row = $result->fetch_assoc()) {
                                                $imagePath = $row['image_path'];
                                                $imageId = $row['id'];
                                                echo '<div class="position-relative">';
                                                echo '<a href="assets/img/' . $imagePath . '" data-fancybox="gallery" data-caption="Image ID: ' . $imageId . '">';
                                                echo '<img src="assets/img/' . $imagePath . '" width="100" class="border rounded shadow-sm">';
                                                echo '</a>';
                                                echo '<a href="gallery-delete.php?ref=' . encryption($imageId) . '" class="btn btn-danger btn-sm position-absolute" style="top: 0px; right:0px;" onclick="return confirm(\'Are you sure you want to delete this image?\')">';
                                                echo '<i class="ri-delete-bin-5-line"></i>';
                                                echo '</a>';
                                                echo '</div>';
                                            }
                                        } else {
                                            echo 'No images found';
                                        }
                                        ?>
                                    </div>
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
            const imageInput = document.getElementById('imageInput');
            const previewContainer = document.getElementById('previewContainer');

            let selectedFiles = [];

            imageInput.addEventListener('change', function() {
                previewContainer.innerHTML = '';
                selectedFiles = Array.from(this.files);

                selectedFiles.forEach((file, index) => {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const div = document.createElement('div');
                        div.className = 'm-2 position-relative';
                        div.innerHTML = `<img src="${e.target.result}" width="100" class="border rounded"><button class="btn btn-danger btn-sm position-absolute top-0 end-0" onclick="removeImage(${index})">X</button>`;
                        previewContainer.appendChild(div);
                    };
                    reader.readAsDataURL(file);
                });
            });

            function removeImage(index) {
                selectedFiles.splice(index, 1);
                const dataTransfer = new DataTransfer();
                selectedFiles.forEach(file => dataTransfer.items.add(file));
                imageInput.files = dataTransfer.files;
                imageInput.dispatchEvent(new Event('change'));
            }

            function confirmUpload() {
                return confirm('Are you sure you want to upload selected images?');
            }

        </script>