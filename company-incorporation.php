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
                <h1 class="breadcrumbs-title white-color mb-0">Mainland, Freezone & Offshore Incorporation</h1>
            </div>
        </div>
    </div>
    <div id="rs-services" class="rs-services single pt-100  md-pt-80 ">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 pr-40 md-pr-15 md-mb-50">
                    <img class="mb-39" src="assets/images/services/company-incorporation.jpg" alt="Company Incorporation">

                    <h2>Company Incorporation Made Easy</h2>

                    <p class="desc mb-31">
                        We specialize in setting up Mainland, Freezone, and Offshore companies in the UAE. Our experts guide you through every step of the incorporation process, ensuring compliance with the UAE's latest regulations and making your business setup smooth and hassle-free.
                    </p>

                    <ul class="listing-style regular2 pl-10 sm-pl-0">
                        <li><strong>Mainland Company:</strong> Full access to the UAE market, ideal for businesses targeting local trade and government contracts.</li>
                        <li><strong>Freezone Company:</strong> 100% foreign ownership, tax exemptions, and simplified import/export processes.</li>
                        <li><strong>Offshore Company:</strong> Best for international business operations, asset protection, and confidentiality.</li>
                        <li>Comprehensive support for licensing, documentation, and legal procedures.</li>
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
                                    <div class="pie-title">Market Reach</div>
                                </div>
                            </div>
                            <div class="col-md-4 sm-mb-30">
                                <div class="content-part">
                                    <div class="rs-pie-content">
                                        <div class="rs-pie2" data-percent="88">
                                            <span class="rspie-value"></span>
                                        </div>
                                    </div>
                                    <div class="pie-title">Ownership Flexibility</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="content-part">
                                    <div class="rs-pie-content">
                                        <div class="rs-pie2" data-percent="96">
                                            <span class="rspie-value"></span>
                                        </div>
                                    </div>
                                    <div class="pie-title">Tax Efficiency</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <p class="desc mb-53">
                        Whether you are looking to enter the local market with a Mainland company, take advantage of Freezone benefits, or set up an Offshore entity for global operations, our consultants ensure a fast, affordable, and compliant incorporation process tailored to your business needs.
                    </p>
                </div>
                <div class="col-lg-4">
                    <ul class="page-nav-vertical mb-50">
                        <?php foreach ($services_list as $key => $item): ?>
                            <li class="<?= $key === 5 ? 'active' : ''; ?>">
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
                        <div class="desc">Find answers to common queries about company incorporation in the UAE:</div>
                    </div>
                    <div id="accordion" class="accordion">
                        <div class="card">
                            <div class="card-header">
                                <a class="card-link" data-toggle="collapse" href="#collapseOne">Which type of company is right for me?</a>
                            </div>
                            <div id="collapseOne" class="collapse show" data-parent="#accordion">
                                <div class="card-body">
                                    It depends on your business goals. Mainland companies offer local trading benefits, Freezone provides tax advantages, and Offshore is great for international operations.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <a class="collapsed card-link" data-toggle="collapse" href="#collapseTwo">What are the ownership options available?</a>
                            </div>
                            <div id="collapseTwo" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    Freezone and Offshore companies allow 100% foreign ownership. Mainland companies may require a local partner in some cases.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <a class="collapsed card-link" data-toggle="collapse" href="#collapseThree">How long does incorporation take?</a>
                            </div>
                            <div id="collapseThree" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    The timeline typically ranges from 5 to 15 working days, depending on the business type and approval process.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <a class="collapsed card-link" data-toggle="collapse" href="#collapseFour">Do I need a physical office space?</a>
                            </div>
                            <div id="collapseFour" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    Yes, some Freezones and all Mainland companies require a physical office, while Offshore companies generally do not.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <a class="collapsed card-link" data-toggle="collapse" href="#collapseFive">What documents are needed for company registration?</a>
                            </div>
                            <div id="collapseFive" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    Usually, you need passport copies, business plans, NOCs (if applicable), and tenancy contracts for Mainland and some Freezone setups.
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