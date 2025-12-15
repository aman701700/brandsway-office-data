<?php
require_once __DIR__ . "/common/header.php";
?>
<style>
    .row.gutter-16 {
        display: flex;
        flex-wrap: wrap;
    }

    .row.gutter-16>[class*="col-"] {
        display: flex;
    }

    .info-item {
        background: #f9f9f9;
        padding: 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .pl-65,
    .md-pl-15 {
        padding-left: 0px;
        padding: 20px;
    }

    .rs-contact.inner .g-map {
        padding: unset;
    }

    .rs-freequote.style1 .quote-form input,
    .rs-freequote.style1 .quote-form textarea {

        color: black;

    }
</style>
<div class="main-content">
    <div class="rs-breadcrumbs bg-6">
        <div class="container">
            <div class="content-part text-center">
                <h1 class="breadcrumbs-title white-color mb-0">Contact Us</h1>
            </div>
        </div>
    </div>
    <div id="rs-contact" class="rs-contact inner pt-100 md-pt-80 mb-5">
        <div class="container">
            <div class="content-info-part mb-60">
                <div class="row gutter-16">
                    <div class="col-lg-4 md-mb-30">
                        <div class="info-item">
                            <div class="icon-part">
                                <i class="fa fa-at"></i>
                            </div>
                            <div class="content-part">
                                <h4 class="title">Phone Number</h4>
                                <a href="javascript:void(0);"><?= $phone ?></a><br>
                                <a href="javascript:void(0);"><?= $phone_alt ?></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 md-mb-30">
                        <div class="info-item">
                            <div class="icon-part">
                                <i class="fa fa-envelope-o"></i>
                            </div>
                            <div class="content-part">
                                <h4 class="title">Email Address</h4>
                                <a href="mailto:<?= $email ?>"><?= $email ?></a>
                                <a href="mailto:<?= $email2 ?>"><?= $email2 ?></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="info-item">
                            <div class="icon-part">
                                <i class="fa fa-map-o"></i>
                            </div>
                            <div class="content-part">
                                <h4 class="title">Office Address</h4>
                                <p><?= $address ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            require_once __DIR__ . "/partials/call-to-action.php";
            ?>
        </div>
        <!-- <div class="g-map mt-100 md-mt-80">
            <iframe src="https://maps.google.com/maps?q=37.803467%2C%20-122.472369&amp;t=&amp;z=13&amp;ie=UTF8&amp;iwloc=&amp;output=embed"></iframe>
        </div> -->
    </div>
</div>
<?php
require_once __DIR__ . "/common/footer.php";
?>