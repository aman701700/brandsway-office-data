<?php
require_once __DIR__ . "/common/header.php";
?>
<style>
    button.btn-default.cta-submit {
        border-radius: 0px;
    }

    .sub-title.white-color.form-input-field-subtitle {
        color: #444 !important;
    }

    h2.title.white-color.mb-0.form-input-field-title {
        color: #444 !important;
    }

    .form-input-field-wrapper {
        flex-direction: column;

    }

    .form-input-field-wrapper .col-md-6 {
        width: 100% !important;
        max-width: 100% !important;
    }

    .form-input-field-wrapper input,
    .form-input-field-wrapper textarea {
        width: 100% !important;
        border: none;
        outline: none;
        margin-bottom: 30px;
        color: black;
        box-shadow: 0px 0px 10px 0px rgba(0, 0, 0, 0.35);
        font-size: 16px;
        padding: 15px 20px;
    }


    .sec-title.mb-53 {
        margin-bottom: 15px;
    }
</style>
<div class="main-content">
    <div class="rs-breadcrumbs bg-3">
        <div class="container">
            <div class="content-part text-center pt-160 pb-160">
                <h1 class="breadcrumbs-title white-color mb-0">Information Technology Consultancy, Digital Marketing</h1>
            </div>
        </div>
    </div>
    <div id="rs-services" class="rs-services single pt-100  md-pt-80 ">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 pr-40 md-pr-15 md-mb-50">
                    <img class="mb-39" src="assets/images/services/digital-marketing.jpg" alt="digital marketing">

                    <h2>Information Technology Consultancy</h2>

                    <p class="desc mb-31">
                        We provide expert IT consultancy to help streamline your business operations in Dubai. From system integration to software solutions, we guide you in choosing the right technology that enhances your business performance and ensures long-term growth.

                    </p>
                    <h2>Digital Marketing</h2>
                    <p class="desc mb-31">
                        Boost your brand presence with our strategic digital marketing services. We help you reach the right audience through SEO, social media, content marketing, and paid ads—designed to grow your business online in the competitive UAE market.

                    </p>

                    <ul class="listing-style regular2 pl-10 sm-pl-0">
                        <li><strong>Social Media Marketing:</strong> Amplify your brand’s presence across platforms, engaging local and global audiences.</li>
                        <li><strong>SEO & Content Marketing:</strong> Boost your visibility with optimized content and strategies tailored for search engines.</li>
                        <li><strong>CRM & Online Advertising:</strong> Maximize ROI with targeted ad campaigns designed for rapid growth and conversions.</li>
                        <li>Comprehensive analytics, campaign management, and performance tracking for measurable results.</li>
                    </ul>

                    <div class="rs-skillbar style3 pt-52 pb-55">
                        <div class="row gutter-20">
                            <div class="col-md-4 sm-mb-30">
                                <div class="content-part">
                                    <div class="rs-pie-content">
                                        <div class="rs-pie2" data-percent="93">
                                            <span class="rspie-value"></span>
                                        </div>
                                    </div>
                                    <div class="pie-title">Audience Engagement</div>
                                </div>
                            </div>
                            <div class="col-md-4 sm-mb-30">
                                <div class="content-part">
                                    <div class="rs-pie-content">
                                        <div class="rs-pie2" data-percent="88">
                                            <span class="rspie-value"></span>
                                        </div>
                                    </div>
                                    <div class="pie-title">Brand Visibility</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="content-part">
                                    <div class="rs-pie-content">
                                        <div class="rs-pie2" data-percent="96">
                                            <span class="rspie-value"></span>
                                        </div>
                                    </div>
                                    <div class="pie-title">Conversion Optimization</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <p class="desc mb-53">
                        Whether you aim to boost local engagement with targeted social media campaigns, leverage SEO and content marketing for broader visibility, or optimize global reach with strategic PPC advertising, our digital marketing experts deliver fast, cost-effective, and results-driven solutions tailored to your business goals.
                    </p>
                </div>
                <?php 
                $current_page = basename($_SERVER['PHP_SELF']); // current page name e.g. "management-consultancy.php"
                ?>
                
                <div class="col-lg-4">
                    <ul class="page-nav-vertical mb-50">
                        <?php foreach ($services_list as $item): ?>
                            <?php 
                                $isActive = (basename($item['link']) === $current_page) ? 'active' : '';
                            ?>
                            <li class="<?= $isActive ?>">
                                <a href="<?= $item['link']; ?>"><?= $item['title']; ?></a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                
                    <div class="brochures">
                        <?php require_once __DIR__ . "/partials/form-fields.php"; ?>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="rs-faq inner md-pt-72 pb-100 md-pb-80">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 pr-55 md-pr-15 md-mb-30">
                    <div class="sec-title mb-43">
                        <div class="sub-title primary">Have Questions?</div>
                        <h2 class="title mb-16">Frequently Asked Questions</h2>
                        <div class="desc">Find answers to common queries about Digital Marketing</div>
                    </div>
                    <div id="accordion" class="accordion">
                        <div class="card">
                            <div class="card-header">
                                <a class="card-link" data-toggle="collapse" href="#collapseOne">What kind of IT consultancy services does ETC offer?</a>
                            </div>
                            <div id="collapseOne" class="collapse show" data-parent="#accordion">
                                <div class="card-body">
                                    We provide customized IT solutions including software development guidance, cloud solutions, cybersecurity consultations, ERP implementation, and tech infrastructure setup for businesses of all sizes.

                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <a class="collapsed card-link" data-toggle="collapse" href="#collapseTwo">How can your digital marketing services help my business grow?</a>
                            </div>
                            <div id="collapseTwo" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    Our digital marketing services are designed to boost your online presence through SEO, social media management, content creation, paid advertising, and performance tracking to increase reach, leads, and conversions.

                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <a class="collapsed card-link" data-toggle="collapse" href="#collapseThree"> Is digital marketing suitable for startups and small businesses?</a>
                            </div>
                            <div id="collapseThree" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    Absolutely. We create tailored, cost-effective digital strategies specifically suited for startups and SMEs to help them grow efficiently in competitive markets.

                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <a class="collapsed card-link" data-toggle="collapse" href="#collapseFour">Do you also design websites and mobile applications?
</a>
                            </div>
                            <div id="collapseFour" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    Yes, we assist with website and app design by collaborating with top developers and tech partners to deliver user-friendly and responsive digital platforms.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <a class="collapsed card-link" data-toggle="collapse" href="#collapseFive">Can you manage our digital presence on an ongoing basis?
</a>
                            </div>
                            <div id="collapseFive" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    Yes, we offer monthly packages that include content planning, social media management, SEO maintenance, and analytics reporting to ensure consistent growth and engagement.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<?php
require_once __DIR__ . "/common/footer.php";
?>