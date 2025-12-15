<?php
require_once(__DIR__ . "/common/header.php");
$blogs = $conn->query("SELECT * FROM blogs where deleted = 0 ORDER BY id DESC ");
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

    .iq-card-body {
        padding: 0px;
    }
</style>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                <div class="iq-card-header d-flex justify-content-between bg-primary">
                    <div class="iq-header-title">
                        <h4 class="card-title text-white fw-bolder">Manage Blogs</h4>
                    </div>
                </div>
                <div class="iq-card-body">
                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger m-0">
                            <?= $_SESSION['error'] ?>
                        </div>
                        <?php unset($_SESSION['error']);
                        ?>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="alert alert-success m-0">
                            <?= $_SESSION['success'] ?>
                        </div>
                        <?php unset($_SESSION['success']);
                        ?>
                    <?php endif; ?>
                    <div class="row p-0 m-0">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Slug</th>
                                    <th>Image</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $loop = 0;
                                while ($blog = $blogs->fetch_assoc()) {
                                    $loop++;
                                ?>
                                    <tr>
                                        <td><?= $loop ?></td>
                                        <td><?= htmlspecialchars($blog['blog_title']) ?></td>
                                        <td><?= htmlspecialchars($blog['slug']) ?></td>
                                        <td>
                                            <?php if ($blog['image']) { ?>
                                                <img src="assets/blog/<?= $blog['image'] ?>" alt="<?= htmlspecialchars($blog['image_alt']) ?>" style="width: 100px;">
                                            <?php } else { ?>
                                                <span>No Image</span>
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <a href="edit-blog.php?ref=<?= encryption($blog['id']) ?>" class="btn btn-warning">
                                                <i class="remixicon-edit-line"></i> Edit
                                            </a>
                                            <a href="delete-blog.php?ref=<?= encryption($blog['id']) ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this blog?');">
                                                <i class="remixicon-delete-bin-line"></i> Delete
                                            </a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <?php
        require_once(__DIR__ . "/common/footer.php");
        ?>