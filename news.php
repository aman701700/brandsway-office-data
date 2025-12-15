<?php
require_once __DIR__ . "/common/header.php";
?>
<div class="main-content">
    <div class="rs-breadcrumbs bg-8">
        <div class="container">
            <div class="content-part text-center pt-160 pb-160">
                <h1 class="breadcrumbs-title white-color mb-0">Blog</h1>
            </div>
        </div>
    </div>
    <?php
    $recentBLog = recentBlogs(0);
    if ($recentBLog):
    ?>
        <section class="rs-blog style1 modify2 green shape-bg5 mt-92 md-mt-72 sm-mt-0 sm-pt-72 pb-70 md-pb-50">
            <div class="container">
                <div class="sec-title text-center mb-60">
                    <div class="sub-title gray-color">News</div>
                    <h2 class="title mb-0">
                        Read More About Latest Jobs <span class="d-block blue-color">& Training Updates</span>
                    </h2>
                </div>
                <div class="row">
                    <?php foreach ($recentBLog as $row):
                        $title = $row['title'];
                        $titles = explode(' ', $title);
                        if (count($titles) > 4) {
                            $titles = implode(' ', array_slice($titles, 0, 4)) . '...';
                        } else {
                            $titles = $title;
                        }

                        $content = strip_tags($row['content']);
                        $words = preg_split('/\s+/', $content);
                        if (count($words) > 15) {
                            $content = implode(' ', array_slice($words, 0, 15)) . '...';
                        }
                    ?>
                        <div class="col-md-4 mb-4">
                            <div class="blog-wrap h-100 d-flex flex-column">
                                <div class="img-part">
                                    <img src="<?= ADMIN . "assets/blog/" . $row['image'] ?>" alt="">
                                    <div class="fly-btn">
                                        <a href="<?= ROOT . "blog/" . $row['slug'] ?>"><i class="flaticon-right-arrow"></i></a>
                                    </div>
                                </div>
                                <div class="content-part flex-grow-1 d-flex flex-column">
                                    <a class="categories" href="<?= ROOT . "blog/" . $row['slug'] ?>">Strategy</a>
                                    <h3 class="title">
                                        <a href="<?= ROOT . "blog/" . $row['slug'] ?>"><?= $titles ?></a>
                                    </h3>
                                    <p class="desc"><?= $content ?></p>
                                    <div class="blog-meta mt-auto">
                                        <div class="date">
                                            <i class="fa fa-clock-o"></i> <?= $row['created_at'] ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

</div>
<!-- Main content End -->

<?php
require_once __DIR__ . "/common/footer.php";
?>