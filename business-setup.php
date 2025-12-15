<?php
$pageTitle = "Business Setup in UAE | Mainland, Freezone & Offshore | Experts Tax Consultants";
$pageDescription = "Complete business setup services in UAE, including Mainland, Freezone, and Offshore company formation.";
$pageCanonical = "https://www.expertstaxconsultants.com/business-setup.php";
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
                <h1 class="breadcrumbs-title white-color mb-0">Business Set-Up in UAE</h1>
            </div>
        </div>
    </div>
    <div id="rs-services" class="rs-services single pt-100  md-pt-80 ">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 pr-40 md-pr-15 md-mb-50">
                    <img class="mb-39" src="<?= ROOT . 'assets/images/services/business-setup.jpg'; ?>" alt="Business Set-Up">
                    <h2>Complete Business Setup Solutions</h2>
                    <p class="desc mb-31">
                        Setting up a business in the UAE offers numerous benefits including tax advantages, strategic location, and global market access. Our experienced consultants assist in every step of the business formation process to ensure smooth and hassle-free incorporation.
                    </p>

                    <ul class="listing-style regular2 pl-10 sm-pl-0">
                        <li>Guidance on choosing the right business structure</li>
                        <li>Documentation preparation & approvals</li>
                        <li>Trade license & permits assistance</li>
                        <li>PRO services for visa & government clearances</li>
                    </ul>

                    <div class="rs-skillbar style3 pt-52 pb-55">
                        <div class="row gutter-20">
                            <div class="col-md-4 sm-mb-30">
                                <div class="content-part">
                                    <div class="rs-pie-content">
                                        <div class="rs-pie2" data-percent="95">
                                            <span class="rspie-value"></span>
                                        </div>
                                    </div>
                                    <div class="pie-title">Expertise</div>
                                </div>
                            </div>
                            <div class="col-md-4 sm-mb-30">
                                <div class="content-part">
                                    <div class="rs-pie-content">
                                        <div class="rs-pie2" data-percent="90">
                                            <span class="rspie-value"></span>
                                        </div>
                                    </div>
                                    <div class="pie-title">Reliability</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="content-part">
                                    <div class="rs-pie-content">
                                        <div class="rs-pie2" data-percent="92">
                                            <span class="rspie-value"></span>
                                        </div>
                                    </div>
                                    <div class="pie-title">Customer Satisfaction</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <p class="desc mb-53">
                        Whether you're launching a mainland company, free zone enterprise, or offshore entity, we ensure your business setup journey in the UAE is seamless and compliant with local regulations.
                    </p>
                </div>
                <div class="col-lg-4">
                    <ul class="page-nav-vertical mb-50">
                        <?php foreach ($services_list as $key => $item): ?>
                            <li class="<?= $key === 0 ? 'active' : ''; ?>">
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
                        <div class="sub-title primary">Need Assistance?</div>
                        <h2 class="title mb-16">Frequently Asked Questions</h2>
                        <div class="desc">Here are some common questions about setting up a business in the UAE:</div>
                    </div>
                    <div id="accordion" class="accordion">
                        <div class="card">
                            <div class="card-header">
                                <a class="card-link" data-toggle="collapse" href="#collapseOne">What are the types of company structures in UAE?</a>
                            </div>
                            <div id="collapseOne" class="collapse show" data-parent="#accordion">
                                <div class="card-body">
                                    UAE offers Mainland, Freezone, and Offshore company setups. Each has its own rules, benefits, and limitations based on your business activities and goals.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <a class="collapsed card-link" data-toggle="collapse" href="#collapseTwo">How long does it take to set up a business?</a>
                            </div>
                            <div id="collapseTwo" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    The business setup process usually takes between 5 to 15 working days, depending on the business activity and approvals required.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <a class="collapsed card-link" data-toggle="collapse" href="#collapseThree">Do I need a local sponsor?</a>
                            </div>
                            <div id="collapseThree" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    Local sponsorship is required for certain Mainland businesses, but Freezones and Offshore companies do not need a local sponsor.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <a class="collapsed card-link" data-toggle="collapse" href="#collapseFour">Can I have 100% foreign ownership?</a>
                            </div>
                            <div id="collapseFour" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    Yes, many Freezones and certain Mainland sectors allow 100% foreign ownership under the latest UAE laws.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <a class="collapsed card-link" data-toggle="collapse" href="#collapseFive">Do you assist with visas?</a>
                            </div>
                            <div id="collapseFive" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    Yes, we provide complete PRO services including visa processing for investors, employees, and dependents.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <a class="collapsed card-link" data-toggle="collapse" href="#collapseSix">What documents are required?</a>
                            </div>
                            <div id="collapseSix" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    Typically, documents include passport copies, business plan, NOC (if required), and other approvals based on business activity.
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