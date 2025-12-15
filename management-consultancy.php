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
                <h1 class="breadcrumbs-title white-color mb-0">Management Consultancy</h1>
            </div>
        </div>
    </div>
    <div id="rs-services" class="rs-services single pt-100  md-pt-80 ">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 pr-40 md-pr-15 md-mb-50">
                    <img class="mb-39" src="assets/images/services/management-consultancy.jpg" alt="Management Consultancy">

                    <h2>Management Consultancy</h2>

                    <p class="desc mb-31">
                        We offer strategic management consultancy to help businesses operate efficiently and grow sustainably. From business planning to performance improvement, our expert guidance ensures smarter decision-making and stronger organizational success in the UAE market.
                    </p>

                    <ul class="listing-style regular2 pl-10 sm-pl-0">
                        <li><strong>UAE Market Access:</strong> Expert support for setting up a management consultancy in the UAE, enabling full access to local clients and government contracts.</li>
                        <li><strong>Local Market Integration:</strong> Comprehensive guidance for establishing a management consultancy in the UAE, ensuring seamless access to local clients and government opportunities.</li>
                        <li><strong>Global Business Structuring:</strong> Tailored solutions for international consultancy services, providing asset protection and confidentiality.</li>
                        <li>Complete assistance with licensing, documentation, and regulatory compliance for management consultancy businesses.</li>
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
                                    <div class="pie-title">Market Penetration Strategy</div>
                                </div>
                            </div>
                            <div class="col-md-4 sm-mb-30">
                                <div class="content-part">
                                    <div class="rs-pie-content">
                                        <div class="rs-pie2" data-percent="88">
                                            <span class="rspie-value"></span>
                                        </div>
                                    </div>
                                    <div class="pie-title">Equity Control Optionsy</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="content-part">
                                    <div class="rs-pie-content">
                                        <div class="rs-pie2" data-percent="96">
                                            <span class="rspie-value"></span>
                                        </div>
                                    </div>
                                    <div class="pie-title">Cost Structure Optimization</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <p class="desc mb-53">
                        Whether you aim to establish a local presence with a Mainland consultancy firm, leverage Freezone advantages for operational flexibility, or create an Offshore entity for international scalability, our management consultants deliver a swift, cost-effective, and compliant setup process customized to your strategic business objectives.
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
                        <div class="desc">Find answers to common queries about Management Consultancy:</div>
                    </div>
                    <div id="accordion" class="accordion">
                        <div class="card">
                            <div class="card-header">
                                <a class="card-link" data-toggle="collapse" href="#collapseOne">What types of management consultancy services do you offer?</a>
                            </div>
                            <div id="collapseOne" class="collapse show" data-parent="#accordion">
                                <div class="card-body">
                                    We provide tailored solutions including strategic planning, operational efficiency, organizational restructuring, change management, and leadership development to help businesses achieve sustainable growth.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <a class="collapsed card-link" data-toggle="collapse" href="#collapseTwo">How can your consultancy services benefit my business?</a>
                            </div>
                            <div id="collapseTwo" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    Our services enhance business performance by optimizing processes, improving decision-making, fostering innovation, and aligning strategies with your goals to drive profitability and competitive advantage.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <a class="collapsed card-link" data-toggle="collapse" href="#collapseThree">Are your consultancy services suitable for startups and small businesses?</a>
                            </div>
                            <div id="collapseThree" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    Yes, we design cost-effective, scalable strategies specifically for startups and SMEs to help them establish strong foundations, streamline operations, and compete effectively in their markets.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <a class="collapsed card-link" data-toggle="collapse" href="#collapseFour">Do you assist with business setup and expansion?</a>
                            </div>
                            <div id="collapseFour" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    Absolutely, we guide clients through business incorporation, market entry strategies, and expansion plans, ensuring compliance and alignment with local and global business objectives.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <a class="collapsed card-link" data-toggle="collapse" href="#collapseFive">Can you provide ongoing support for business management?</a>
                            </div>
                            <div id="collapseFive" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                   Yes, we offer flexible retainer packages that include regular strategy reviews, performance monitoring, process optimization, and advisory services to support long-term business success.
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