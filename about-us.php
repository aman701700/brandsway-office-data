
<?php
$pageTitle = "About Experts Tax Consultants | UAE Business & Tax Consultancy";
$pageDescription = "About  - Experts Tax Consultants, your trusted partner for business setup, accounting, and tax consultancy in the UAE.";
$pageCanonical = "https://www.expertstaxconsultants.com/about-us.php";
$pageRobots = "index, follow";
require_once __DIR__ . "/common/header.php";
?>

<link rel="stylesheet" href="<?= ROOT ?>assets/css/about.css">
<div class="main-content">
    <section class="rs-breadcrumbs bg-1">
        <div class="container">
            <div class="content-part text-center">
                <h1 class="breadcrumbs-title white-color mb-0">About Us</h1>
            </div>
        </div>
    </section>
    <section class="about-us" style="background: linear-gradient(to bottom, #ffffff 0%, #fafafa 100%);">
        <div class="page-about-us pb-2">
            <div class="container">
                <div class="row align-items-center">
                    <!-- Left Image -->
                    <div class="col-lg-7">
                        <div class="about-us-image">
                            <div class="about-img-1">
                                <figure class="image-anime reveal" style="transform: translate(0px, 0px); opacity: 1; visibility: inherit;">
                                    <img src="https://img.freepik.com/free-photo/happy-group-businesspeople_1098-1396.jpg?uid=R97624799&ga=GA1.1.1344556823.1744260053&semt=ais_hybrid&w=740" alt="" style="transform: translate(0px, 0px);">
                                </figure>
                            </div>
                            <div class="about-img-2">
                                <figure class="image-anime reveal" style="transform: translate(0px, 0px); opacity: 1; visibility: inherit;">
                                    <img src="<?= ROOT ?>assets/images/about/about-us-2nd-image.png" alt="" style="transform: translate(0px, 0px);">
                                </figure>
                            </div>
                        </div>
                    </div>

                    <!-- Right Content -->
                    <div class="col-lg-5">
                        <div class="about-story-content">
                            <div class="section-title">
                                <h3>Our Story</h3>
                                <h2 class="text-anime-style mb-0">Your Trusted Business & Tax Consultancy Partner in the UAE</h2>
                            </div>
                            <div class="about-story-body">
                                <p class="text-theme">
                                    Established with a vision to empower entrepreneurs and businesses in the UAE, we specialize in Business Setup, Tax Consultation, and Human Resources Advisory. Over the years, we’ve guided numerous companies—both local and international—in navigating the complex UAE business landscape with ease and confidence.
                                </p>
                            </div>
                            <div class="about-company-quality">
                                <div class="company-quality-item">
                                    <div class="icon-box">
                                        <img style="filter: brightness(0) invert(1);" src="assets/images/about/icon-company-quality-1.svg" alt="">
                                    </div>
                                    <div class="company-quality-content">
                                        <h3>Building Trusted Standards</h3>
                                    </div>
                                </div>
                                <div class="company-quality-item">
                                    <div class="icon-box">
                                        <img style="filter: brightness(0) invert(1);" src="assets/images/about/icon-company-quality-2.svg" alt="">
                                    </div>
                                    <div class="company-quality-content">
                                        <h3>Certified Professional Team</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="about-story-footer">
                                <ul>
                                    <li>Proven Industry Expertise</li>
                                    <li>Accurate Compliance & Reporting</li>
                                    <li>Tailored Business Solutions</li>
                                    <li>Commitment to Ethical Practices</li>
                                </ul>
                            </div>
                            <div class="about-story-btn mt-4">
                                <a href="#more-about-us"
                                    onclick="event.preventDefault(); 
                                    this.classList.add('d-none'); 
                                    const target = document.getElementById('more-about-us');
                                    target.classList.remove('d-none'); 
                                    const yOffset = -120; // 20px less scroll
                                    const y = target.getBoundingClientRect().top + window.pageYOffset + yOffset;
                                    window.scrollTo({ top: y, behavior: 'smooth' });"
                                    class="btn-default">
                                    Read More
                                </a>
                            </div>

                        </div>
                    </div>

                    <!-- Additional Full-Width Section (After Current Section) -->
                    <div class="col-12 mt-5 d-none" id="more-about-us">
                        <h2 class="text-center">More about us</h2>
                        <h6>Deep Roots in the UAE Market</h6>
                        <p>
                            Our journey began with a strong commitment to support the UAE’s thriving entrepreneurial ecosystem. We’ve worked with clients from diverse sectors, helping them align with the country’s evolving regulations while seizing new opportunities.
                        </p>

                        <h6>Dedicated To Business Growth</h6>
                        <p>
                            We go beyond compliance to actively assist businesses in driving operational success. Through strategic financial planning, human capital optimization, and streamlined business setup services, we empower clients to reach their full potential in the UAE market.
                        </p>

                        <h6>Advisory Backed By Local Expertise</h6>
                        <p>
                            Our team of UAE-based consultants brings invaluable local insights to the table. We understand the unique dynamics of the region, ensuring your business strategies are practical, compliant, and future-ready.
                        </p>

                        <h6>Client-Centric Approach</h6>
                        <p>
                            Every client is at the heart of our operations. We build lasting relationships through transparency, responsiveness, and delivering measurable outcomes across every service vertical we offer.
                        </p>

                        <h6>Committed To A Sustainable Future</h6>
                        <p>
                            We believe in responsible business practices. Our vision is to help companies grow sustainably by adhering to ethical standards, supporting community initiatives, and embracing eco-friendly operations wherever possible.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="rs-whychooseus style4 pt-100 md-pt-72 md-pt-80 pb-100 lg-pb-93 md-pb-70">
        <div class="container">
            <div class="row md-col-padding">
                <div class="col-lg-6 pr-110 lg-pr-30">
                    <div class="sec-title mb-40">
                        <div class="sub-title blue-color">Why Choose Us</div>
                        <h2 class="title mb-18">Trusted Experts in UAE Business Solutions</h2>
                        <div class="desc">
                            With years of experience in business consultancy, we specialize in guiding companies through UAE's legal, tax, and regulatory environment. Our goal is to simplify your business journey with professional, reliable, and compliant solutions.
                        </div>
                    </div>
                    <div class="content-part mb-20">
                        <div class="icon-part">
                            <img src="<?= ROOT ?>assets/images/whychooseus/style4/icons/1.png" alt="Business Setup Experts">
                        </div>
                        <div class="text-part">
                            <h4 class="title">Comprehensive Business Services</h4>
                            <div class="desc">
                                We offer complete support in business setup, accounting, VAT compliance, and HR consultancy—ensuring smooth operations from day one.
                            </div>
                        </div>
                    </div>
                    <div class="content-part">
                        <div class="icon-part">
                            <img src="<?= ROOT ?>assets/images/whychooseus/style4/icons/2.png" alt="Trusted Consultants">
                        </div>
                        <div class="text-part">
                            <h4 class="title">Experienced & Reliable Team</h4>
                            <div class="desc">
                                Our qualified professionals bring deep local market knowledge and global best practices, providing tailored advice to help you grow and succeed in the UAE.
                            </div>
                        </div>
                    </div>

                </div>
                <div class="col-lg-6 pl-0 md-mb-30 md-order-first">
                    <div class="image-part">
                        <img src="<?= ROOT ?>assets/images/whychooseus/style4/right-img.jpg" alt="Why Choose Us - Business Consultancy UAE">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="rs-counter style1 modify bgx pt-92 pb-100 md-pt-72 md-pb-80">
        <div class="container">
            <div class="sec-title text-center mb-52 md-mb-29">
                <div class="sub-title white-color">Company Milestones</div>
                <h2 class="title mb-0 white-color">Our Achievements & Track Record</h2>
            </div>
            <div class="row">

                <div class="col-lg-3 col-md-6 col-sm-6 mb-30">
                    <div class="couter-part plus">
                        <div class="rs-count">50</div>
                        <h5 class="title">Happy Clients</h5>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 mb-30">
                    <div class="couter-part plus">
                        <div class="rs-count">100</div>
                        <h5 class="title">Projects Done</h5>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 xs-mb-30">
                    <div class="couter-part plus">
                        <div class="rs-count">30</div>
                        <h5 class="title">Expert People</h5>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="couter-part plus">
                        <div class="rs-count">20</div>
                        <h5 class="title">Awards Won</h5>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="rs-faq inner pt-92 md-pt-72 pb-100 md-pb-80">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 pr-55 md-pr-15 md-mb-30">
                    <div class="sec-title mb-43">
                        <div class="sub-title primary">Feel Free to Ask</div>
                        <h2 class="title mb-16">Frequently Asked Questions</h2>
                        <div class="desc">
                            Here are answers to some of the common queries we receive from our clients regarding business setup, accounting, and tax services in the UAE.
                        </div>
                    </div>
                    <div id="accordion" class="accordion">

                        <!-- FAQ 1 -->
                        <div class="card">
                            <div class="card-header">
                                <a class="card-link" data-toggle="collapse" href="#collapseOne">
                                    Where should I incorporate my business in the UAE?
                                </a>
                            </div>
                            <div id="collapseOne" class="collapse show" data-parent="#accordion">
                                <div class="card-body">
                                    It depends on your business activity and goals. Options include Mainland, Free Zone, and Offshore jurisdictions—each with specific regulations, costs, and benefits. Our experts can help you choose the ideal structure.
                                </div>
                            </div>
                        </div>

                        <!-- FAQ 2 -->
                        <div class="card">
                            <div class="card-header">
                                <a class="collapsed card-link" data-toggle="collapse" href="#collapseTwo">
                                    Do I need a local sponsor for Mainland company formation?
                                </a>
                            </div>
                            <div id="collapseTwo" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    For certain business activities under Mainland licensing, a UAE national sponsor or service agent may be required. However, recent legal changes allow 100% foreign ownership in many sectors.
                                </div>
                            </div>
                        </div>

                        <!-- FAQ 3 -->
                        <div class="card">
                            <div class="card-header">
                                <a class="collapsed card-link" data-toggle="collapse" href="#collapseThree">
                                    What are the VAT registration requirements in the UAE?
                                </a>
                            </div>
                            <div id="collapseThree" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    Businesses exceeding AED 375,000 in taxable turnover must register for VAT. We assist clients in VAT registration, filing returns, and ensuring full compliance with UAE Federal Tax Authority regulations.
                                </div>
                            </div>
                        </div>

                        <!-- FAQ 4 -->
                        <div class="card">
                            <div class="card-header">
                                <a class="collapsed card-link" data-toggle="collapse" href="#collapseFour">
                                    How do I maintain proper accounting records in the UAE?
                                </a>
                            </div>
                            <div id="collapseFour" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    UAE law mandates businesses to maintain accurate financial records for at least five years. Our team offers bookkeeping and accounting solutions that align with legal requirements and international standards.
                                </div>
                            </div>
                        </div>

                        <!-- FAQ 5 -->
                        <div class="card">
                            <div class="card-header">
                                <a class="collapsed card-link" data-toggle="collapse" href="#collapseFive">
                                    Can I get assistance for HR & payroll compliance in the UAE?
                                </a>
                            </div>
                            <div id="collapseFive" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    Yes, we provide HR consultancy services including payroll processing, labor law compliance, and employment contract drafting, ensuring your workforce operations meet UAE regulatory standards.
                                </div>
                            </div>
                        </div>

                        <!-- FAQ 6 -->
                        <div class="card">
                            <div class="card-header">
                                <a class="collapsed card-link" data-toggle="collapse" href="#collapseSix">
                                    How long does it take to set up a business in the UAE?
                                </a>
                            </div>
                            <div id="collapseSix" class="collapse" data-parent="#accordion">
                                <div class="card-body">
                                    The timeline depends on the business type, location, and required approvals. In many cases, the process can take from a few days to a few weeks. We expedite the process through our strong relationships with licensing authorities.
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <?php
    require_once __DIR__ . "/partials/call-to-action.php";
    ?>
</div>
<?php
require_once __DIR__ . "/common/footer.php";
?>