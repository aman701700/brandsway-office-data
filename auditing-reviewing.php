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
                <h1 class="breadcrumbs-title white-color mb-0">Auditing & Reviewing</h1>
            </div>
        </div>
    </div>
    <div id="rs-services" class="rs-services single pt-100  md-pt-80 ">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 pr-40 md-pr-15 md-mb-50">
                    <img class="mb-39" src="assets/images/services/auditing-reviewing.jpg" alt="Auditing & Reviewing">

                    <h2>Comprehensive Auditing & Financial Reviews</h2>

                    <p class="desc mb-31">
                        Auditing and reviewing services are essential for maintaining financial transparency, boosting stakeholder confidence, and ensuring regulatory compliance. Our expert auditors conduct thorough financial evaluations to detect errors, prevent fraud, and provide valuable business insights.
                    </p>

                    <p class="desc mb-31">
                        We offer both statutory audits and internal audits, adhering to the International Financial Reporting Standards (IFRS) and local regulations in the UAE. Our audit process is designed to be efficient, minimally disruptive, and highly informative for business owners and management.
                    </p>

                    <ul class="listing-style regular2 pl-10 sm-pl-0 mb-3">
                        <li>Statutory and internal audits for SMEs and corporations</li>
                        <li>Financial statement reviews and analysis</li>
                        <li>Operational audits to identify inefficiencies and risks</li>
                        <li>Fraud detection and forensic accounting services</li>
                        <li>Assistance with audit readiness and documentation</li>
                    </ul>

                    <p class="desc mb-31">
                        Our team utilizes advanced auditing tools to assess your internal controls, business processes, and compliance frameworks. We deliver comprehensive audit reports that not only highlight findings but also include actionable recommendations for improvement.
                    </p>

                    <div class="rs-skillbar style3 pt-52 pb-55">
                        <div class="row gutter-20">
                            <div class="col-md-4 sm-mb-30">
                                <div class="content-part">
                                    <div class="rs-pie-content">
                                        <div class="rs-pie2" data-percent="92">
                                            <span class="rspie-value"></span>
                                        </div>
                                    </div>
                                    <div class="pie-title">Accuracy</div>
                                </div>
                            </div>
                            <div class="col-md-4 sm-mb-30">
                                <div class="content-part">
                                    <div class="rs-pie-content">
                                        <div class="rs-pie2" data-percent="90">
                                            <span class="rspie-value"></span>
                                        </div>
                                    </div>
                                    <div class="pie-title">Compliance</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="content-part">
                                    <div class="rs-pie-content">
                                        <div class="rs-pie2" data-percent="95">
                                            <span class="rspie-value"></span>
                                        </div>
                                    </div>
                                    <div class="pie-title">Risk Reduction</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <p class="desc mb-53">
                        Our auditing services empower you to strengthen your internal control environment, meet legal obligations, and make smarter strategic decisions. Whether for compliance, investment, or performance optimization, our audits drive your business forward.
                    </p>
                </div>
                <div class="col-lg-4">
                    <ul class="page-nav-vertical mb-50">
                        <?php foreach ($services_list as $key => $item): ?>
                            <li class="<?= $key === 2 ? 'active' : ''; ?>">
                                <a href="<?= $item['link']; ?>"><?= $item['title']; ?></a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="brochures">
                        <?php
                        require_once __DIR__ . "/partials/form-fields.php";
                        ?>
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
                        <div class="desc">Here are some common questions regarding our auditing and review services:</div>
                    </div>
                    <div id="accordion" class="accordion">
                        <div class="card">
                            <div class="card-header">
                                <a class="card-link" data-toggle="collapse" href="#collapseOne">Why do I need an audit for my business?</a>
                            </div>
                            <div id="collapseOne" class="collapse show" data-parent="#accordion">
                                <div class="card-body">
                                    Audits ensure your financial statements are accurate and reliable, help detect fraud, and ensure compliance with legal and tax requirements.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <a class="collapsed card-link" data-toggle="collapse" href="#collapseTwo">How long does the audit process take?</a>
                            </div>
                            <div id="collapseTwo" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    Depending on the size and complexity of your business, audits may take from a few weeks to a couple of months.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <a class="collapsed card-link" data-toggle="collapse" href="#collapseThree">Do you offer internal audits?</a>
                            </div>
                            <div id="collapseThree" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    Yes, we conduct internal audits to assess internal controls, improve operational efficiency, and identify risks.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <a class="collapsed card-link" data-toggle="collapse" href="#collapseFour">Can you help us prepare for external audits?</a>
                            </div>
                            <div id="collapseFour" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    Absolutely! We provide audit readiness services, ensuring your documentation and processes are in order before external audits.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <a class="collapsed card-link" data-toggle="collapse" href="#collapseFive">Are your audit services confidential?</a>
                            </div>
                            <div id="collapseFive" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    Yes, we maintain strict confidentiality protocols to protect your sensitive business information throughout the audit process.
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