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
<?php
// hr-consultancy.php
?>
<div class="main-content">
    <div class="rs-breadcrumbs bg-3">
        <div class="container">
            <div class="content-part text-center pt-160 pb-160">
                <h1 class="breadcrumbs-title white-color mb-0">Human Resources Consultancy</h1>
            </div>
        </div>
    </div>
    <div id="rs-services" class="rs-services single pt-100  md-pt-80 ">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 pr-40 md-pr-15 md-mb-50">
                    <img class="mb-39" src="assets/images/services/hr-consultancy.jpg" alt="Human Resources Consultancy">

                    <h2>Professional Human Resources Consultancy Solutions</h2>

                    <p class="desc mb-31">
                        Human resources are the backbone of any organization. Our Human Resources Consultancy services in the UAE help businesses unlock the full potential of their workforce through strategic HR planning, compliance management, and talent optimization.
                    </p>

                    <p class="desc mb-31">
                        From recruitment strategy to employee retention, we work closely with your management team to build a robust HR framework. Our consultants bring deep expertise in UAE labor laws, helping you avoid disputes and maintain regulatory compliance.
                    </p>

                    <p class="desc mb-31">
                        Whether you are establishing a new HR department or optimizing an existing one, we provide personalized support to streamline your human capital operations and align them with your business goals.
                    </p>

                    <ul class="listing-style regular2 pl-10 sm-pl-0 mb-4">
                        <li>HR policy development and compliance audits</li>
                        <li>Recruitment and onboarding solutions</li>
                        <li>Employee performance management systems</li>
                        <li>Compensation and benefits advisory</li>
                        <li>Workforce planning and organizational restructuring</li>
                    </ul>

                    <p class="desc mb-31">
                        Our consultants offer practical solutions that enhance employee engagement, improve productivity, and minimize turnover. We assess your current HR practices and deliver recommendations to help you attract and retain top talent.
                    </p>

                    <p class="desc mb-31">
                        By partnering with us, you gain access to cutting-edge HR tools and customized strategies designed to meet the evolving needs of your business in today’s dynamic market environment.
                    </p>

                    <p class="desc mb-53">
                        Whether you require full HR outsourcing or assistance with specific projects, our Human Resources Consultancy services help you create a thriving workplace culture and drive long-term business success.
                    </p>
                </div>
                <div class="col-lg-4">
                    <ul class="page-nav-vertical mb-50">
                        <?php foreach ($services_list as $key => $item): ?>
                            <li class="<?= $key === 4 ? 'active' : ''; ?>">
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
                        <div class="desc">Answers to common HR consultancy queries:</div>
                    </div>
                    <div id="accordion" class="accordion">
                        <div class="card">
                            <div class="card-header">
                                <a class="card-link" data-toggle="collapse" href="#collapseOne">What types of companies need HR consultancy?</a>
                            </div>
                            <div id="collapseOne" class="collapse show" data-parent="#accordion">
                                <div class="card-body">
                                    Our HR consultancy services cater to startups, SMEs, and large enterprises seeking expert support for compliance, recruitment, and workforce development.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <a class="collapsed card-link" data-toggle="collapse" href="#collapseTwo">Can you help with employee handbooks and policies?</a>
                            </div>
                            <div id="collapseTwo" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    Yes, we develop customized employee handbooks, HR policies, and guidelines in line with UAE labor laws and best practices.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <a class="collapsed card-link" data-toggle="collapse" href="#collapseThree">Do you offer recruitment services?</a>
                            </div>
                            <div id="collapseThree" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    Absolutely. We assist with talent acquisition, screening, onboarding, and creating effective recruitment strategies tailored to your needs.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <a class="collapsed card-link" data-toggle="collapse" href="#collapseFour">Is your HR consultancy service compliant with UAE laws?</a>
                            </div>
                            <div id="collapseFour" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    Yes, all our HR services are fully compliant with UAE labor regulations, ensuring legal protection for your business.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <a class="collapsed card-link" data-toggle="collapse" href="#collapseFive">How do you ensure confidentiality in HR consulting?</a>
                            </div>
                            <div id="collapseFive" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    We prioritize data privacy and sign strict confidentiality agreements to protect all sensitive HR information we manage.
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